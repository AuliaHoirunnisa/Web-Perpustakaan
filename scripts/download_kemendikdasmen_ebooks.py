#!/usr/bin/env python3
"""
Pengunduh koleksi e-book resmi berlisensi terbuka dari Repositori Kemendikdasmen RI
(https://repositori.kemendikdasmen.go.id/) dengan mematuhi robots.txt (hanya mengakses
indeks /view/subjects/ dan halaman publik eprint, tidak mengakses /cgi/).

Hasil unduhan disimpan per kategori di `storage/app/public/ebooks/` beserta manifes
`_metadata.json` agar siap didaftarkan ke database via:
    php artisan ebooks:sync-folder
"""

from __future__ import annotations

import argparse
import concurrent.futures
import html
import json
import os
import re
import threading
import time
from pathlib import Path
from typing import Any

import requests

BASE_URL = "https://repositori.kemendikdasmen.go.id"
USER_AGENT = "PerpustakaanDesaTamanBarang/1.0 (repositori literasi desa)"

# Target per kategori agar seimbang untuk bacaan anak-anak dan masyarakat umum.
# Format: (subfolder_kategori, daftar_halaman_subject, kuota_target)
SUBJECT_PLANS: list[tuple[str, list[str], int]] = [
    ("cerita-anak", ["PED007=2E16.html"], 36),
    ("cerita-rakyat", ["PED007=2E5.html"], 26),
    ("bacaan-anak-sd", ["PED007=2E11.html"], 26),
    ("keluarga-dan-masyarakat", ["PED002=2E1.html", "PED005=2E7.html"], 16),
    ("pertanian-dan-kesehatan", ["PED003=2E3=2E27.html", "PED003=2E3=2E21.html", "PED004=2E18.html"], 12),
    ("literasi-dan-bahasa", ["Literasi.html", "PED007=2E6.html"], 12),
]


def normalize_title_key(title: str) -> str:
    return re.sub(r"[^a-z0-9]+", "", (title or "").lower())


def slugify_filename(eid: str, title: str, max_len: int = 80) -> str:
    slug = re.sub(r"[^a-zA-Z0-9]+", "-", title).strip("-").lower()
    slug = slug[:max_len].strip("-") or "ebook"
    return f"kmd-{eid}-{slug}.pdf"


def category_display(folder: str) -> str:
    return " ".join(w.capitalize() for w in folder.replace("_", "-").split("-") if w)


def parse_year(raw: str | None) -> int | None:
    match = re.search(r"\b(19\d{2}|20\d{2})\b", raw or "")
    return int(match.group(1)) if match else None


def clean_authors(creators: list[str], fallback: str = "Kemendikdasmen RI") -> str:
    cleaned = []
    for c in creators:
        c = re.sub(r"\s+", " ", c).strip()
        if c:
            cleaned.append(c)
    return (", ".join(cleaned))[:220] if cleaned else fallback


def clean_summary(abstract: str | None, title: str, author: str, eid: str) -> str:
    source_note = f"Sumber resmi: Repositori Kemendikdasmen RI ({BASE_URL}/{eid}/)."
    if abstract:
        text = re.sub(r"\s+", " ", abstract).strip()
        if len(text) > 700:
            text = text[:697].rsplit(" ", 1)[0] + "..."
        return f"{text}\n\n{source_note}"
    return f"E-book '{title}' oleh {author}. {source_note}"


def extract_subject_eprint_ids(session: requests.Session, subject_pages: list[str]) -> list[str]:
    eids: list[str] = []
    seen: set[str] = set()
    for page in subject_pages:
        url = f"{BASE_URL}/view/subjects/{page}"
        resp = session.get(url, timeout=25)
        resp.raise_for_status()
        matches = re.findall(
            r'href="(?:https?://repositori\.kemendikdasmen\.go\.id)?(?:/id/eprint)?/(\d+)/?"',
            resp.text,
        )
        for eid in matches:
            if eid not in seen:
                seen.add(eid)
                eids.append(eid)
    return eids


def fetch_item_details(session: requests.Session, eid: str) -> dict[str, Any] | None:
    url = f"{BASE_URL}/{eid}/"
    resp = session.get(url, timeout=20)
    if resp.status_code != 200:
        return None

    metas: dict[str, list[str]] = {}
    for k, v in re.findall(r'<meta\s+name="(eprints\.[^"]+)"\s+content="([^"]*)"', resp.text):
        metas.setdefault(k, []).append(html.unescape(v))

    item_type = (metas.get("eprints.type") or [""])[0].lower()
    if item_type and item_type not in {"book", "monograph", "other", "teaching_resource"}:
        return None

    title = re.sub(r"\s+", " ", (metas.get("eprints.title") or [""])[0]).strip()
    if not title or "kebijakan repositori" in title.lower():
        return None

    # Ambil tautan PDF milik eprint ini saja (bukan tautan footer eprint lain)
    pdf_links = re.findall(
        rf'href="(https?://repositori\.kemendikdasmen\.go\.id/{eid}/\d+/[^"]+\.pdf)"',
        resp.text,
        flags=re.I,
    )
    if not pdf_links:
        rel_pdfs = re.findall(rf'href="(/{eid}/\d+/[^"]+\.pdf)"', resp.text, flags=re.I)
        pdf_links = [f"{BASE_URL}{p}" for p in rel_pdfs]

    if not pdf_links:
        return None

    pdf_url = pdf_links[0].replace("http://", "https://", 1)
    creators = metas.get("eprints.creators_name") or []
    author = clean_authors(creators)
    year = parse_year((metas.get("eprints.date") or [""])[0])
    abstract = (metas.get("eprints.abstract") or [""])[0]

    return {
        "eid": eid,
        "title": title[:220],
        "author": author,
        "year": year,
        "summary": clean_summary(abstract, title, author, eid),
        "pdf_url": pdf_url,
    }


def download_pdf(session: requests.Session, url: str, dest: Path, min_bytes: int, max_bytes: int) -> bool:
    tmp = dest.with_suffix(".pdf.part")
    try:
        with session.get(url, stream=True, timeout=(15, 90)) as resp:
            resp.raise_for_status()
            cl = resp.headers.get("Content-Length")
            if cl and cl.isdigit():
                size_est = int(cl)
                if size_est < min_bytes or size_est > max_bytes:
                    return False

            first_chunk = b""
            written = 0
            with open(tmp, "wb") as fh:
                for chunk in resp.iter_content(chunk_size=65536):
                    if not chunk:
                        continue
                    if not first_chunk:
                        first_chunk = chunk[:5]
                        if not first_chunk.startswith(b"%PDF-"):
                            return False
                    written += len(chunk)
                    if written > max_bytes:
                        return False
                    fh.write(chunk)

            if written < min_bytes:
                return False

        os.replace(tmp, dest)
        return True
    except Exception:
        return False
    finally:
        if tmp.exists():
            tmp.unlink(missing_ok=True)


def main() -> None:
    parser = argparse.ArgumentParser(description="Unduh e-book legal Kemendikdasmen ke storage/app/public/ebooks.")
    parser.add_argument(
        "--output-dir",
        default=str(Path(__file__).resolve().parents[1] / "storage" / "app" / "public" / "ebooks"),
    )
    parser.add_argument("--target", type=int, default=115, help="Target minimal buku baru yang berhasil diunduh")
    parser.add_argument("--max-mb", type=float, default=15.0, help="Batas maksimal ukuran per PDF (MB)")
    parser.add_argument("--workers", type=int, default=5, help="Jumlah worker paralel")
    parser.add_argument("--existing-titles-json", default="", help="Path JSON daftar judul yang sudah ada di DB")
    args = parser.parse_args()

    out_root = Path(args.output_dir)
    out_root.mkdir(parents=True, exist_ok=True)
    manifest_path = out_root / "_metadata.json"

    manifest: dict[str, dict[str, Any]] = {}
    if manifest_path.exists():
        try:
            manifest = json.loads(manifest_path.read_text(encoding="utf-8"))
        except Exception:
            manifest = {}

    seen_titles: set[str] = {normalize_title_key(m.get("judul", "")) for m in manifest.values()}
    if args.existing_titles_json and Path(args.existing_titles_json).exists():
        for t in json.loads(Path(args.existing_titles_json).read_text(encoding="utf-8")):
            seen_titles.add(normalize_title_key(str(t)))
    seen_titles.discard("")

    seen_eids: set[str] = set()
    for p in out_root.rglob("kmd-*.pdf"):
        m = re.match(r"kmd-(\d+)-", p.name)
        if m:
            seen_eids.add(m.group(1))

    session = requests.Session()
    session.headers.update({"User-Agent": USER_AGENT})

    # Tahap 1: Kumpulkan daftar eprint ID per kategori
    pools: list[tuple[str, list[str], int]] = []
    for folder, pages, quota in SUBJECT_PLANS:
        print(f"Mengambil indeks subjek untuk '{folder}'...")
        ids = extract_subject_eprint_ids(session, pages)
        # Ambil kandidat lebih banyak (3x kuota) agar tetap tercukupi bila ada duplikat / ukuran > max_mb
        pools.append((folder, ids, quota))
        print(f"  Ditemukan {len(ids)} item kandidat.")

    min_bytes = 30 * 1024
    max_bytes = int(args.max_mb * 1024 * 1024)
    lock = threading.Lock()
    downloaded_total = 0

    def process_item(folder: str, eid: str) -> dict[str, Any] | None:
        s = requests.Session()
        s.headers.update({"User-Agent": USER_AGENT})
        time.sleep(0.15)
        info = fetch_item_details(s, eid)
        if not info:
            return None

        title_key = normalize_title_key(info["title"])
        with lock:
            if not title_key or title_key in seen_titles:
                return None
            seen_titles.add(title_key)

        safe_name = slugify_filename(eid, info["title"])
        cat_dir = out_root / folder
        cat_dir.mkdir(parents=True, exist_ok=True)
        dest = cat_dir / safe_name
        rel_path = f"ebooks/{folder}/{safe_name}"

        if dest.exists() and dest.stat().st_size >= min_bytes:
            return None

        ok = download_pdf(s, info["pdf_url"], dest, min_bytes, max_bytes)
        if not ok:
            with lock:
                seen_titles.discard(title_key)
            return None

        size_mb = dest.stat().st_size / (1024 * 1024)
        print(f"  [OK] ({folder}) {safe_name} ({size_mb:.2f} MB) | {info['title'][:55]}")
        return {
            "rel_path": rel_path,
            "meta": {
                "judul": info["title"],
                "penulis": info["author"],
                "kategori": category_display(folder),
                "tahun_terbit": info["year"],
                "ringkasan": info["summary"],
            },
        }

    # Tahap 2: Proses kategori satu per satu hingga mencapai target keseluruhan
    for folder, ids, quota in pools:
        if downloaded_total >= args.target:
            break

        category_count = 0
        # Tambahan buffer kuota di kategori terakhir agar total tetap menembus --target
        remaining_needed = args.target - downloaded_total
        effective_quota = min(max(quota, 1), remaining_needed + 8)
        candidates = [eid for eid in ids if eid not in seen_eids]

        print(f"\nMemproses kategori '{folder}' (target ~{effective_quota} buku dari {len(candidates)} kandidat)...")
        idx = 0
        batch_size = max(8, args.workers * 2)

        with concurrent.futures.ThreadPoolExecutor(max_workers=max(1, args.workers)) as pool:
            while idx < len(candidates) and category_count < effective_quota and downloaded_total < args.target:
                batch = [eid for eid in candidates[idx : idx + batch_size] if eid not in seen_eids]
                for eid in batch:
                    seen_eids.add(eid)
                idx += batch_size
                if not batch:
                    continue
                results = list(pool.map(lambda eid: process_item(folder, eid), batch))
                for res in results:
                    if not res:
                        continue
                    manifest[res["rel_path"]] = res["meta"]
                    category_count += 1
                    downloaded_total += 1
                manifest_path.write_text(json.dumps(manifest, ensure_ascii=False, indent=2), encoding="utf-8")

    print(f"\nSelesai: {downloaded_total} e-book PDF baru diunduh. Manifes diperbarui di {manifest_path}")


if __name__ == "__main__":
    main()
