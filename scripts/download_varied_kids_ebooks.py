#!/usr/bin/env python3
"""
Pengunduh khusus e-book dongeng, fabel, cerita rakyat Nusantara, dan cerita bergambar anak
berlisensi terbuka dari Repositori Kemendikdasmen RI (mematuhi robots.txt: hanya mengakses
/view/subjects/ dan halaman publik item, tidak mengakses /cgi/).

Menyaring dokumen non-cerita (pedoman guru, laporan, peraturan, kajian akademik) dan
mengacak distribusi kandidat dari beberapa subjek agar variasi cerita sangat beragam.
"""

from __future__ import annotations

import argparse
import concurrent.futures
import html
import json
import os
import random
import re
import threading
import time
from pathlib import Path
from typing import Any

import requests

BASE_URL = "https://repositori.kemendikdasmen.go.id"
USER_AGENT = "PerpustakaanDesaTamanBarang/1.0 (koleksi dongeng anak desa)"

STORY_SUBJECT_PAGES = [
    ("cerita_anak_paud", "PED007=2E16.html"),
    ("cerita_rakyat", "PED007=2E5.html"),
    ("bacaan_sd", "PED007=2E11.html"),
]

NON_STORY_PATTERNS = re.compile(
    r"\b("
    r"pedoman|panduan|petunjuk teknis|juknis|laporan|peraturan|undang|kurikulum|"
    r"modul ajar|modul pembelajaran|rencana pembelajaran|silabus|rpp|prosiding|"
    r"penelitian|kajian|analisis|survei|statistik|evaluasi|kebijakan repositori|"
    r"monograf|kamus|glosarium|ensiklopedi|tesaurus|naskah akademik|bimbingan teknis|"
    r"instrumen|standar kompetensi|akreditasi|tata kelola|manajemen sekolah|"
    r"pengawas|kepala sekolah|tenaga kependidikan|guru penggerak|model pembelajaran|"
    r"jurnal|pendekatan|kompetensi|kesiapan belajar|sinergitas|arsitektur|peta kompetensi|andragogi"
    r")\b",
    re.I,
)

FABEL_KEYWORDS = re.compile(
    r"\b("
    r"kancil|burung|ikan|kucing|anjing|gajah|semut|rusa|harimau|kelinci|penyu|"
    r"elang|monyet|kera|kelelawar|katak|kodok|bebek|ayam|kupu|lebah|buaya|ular|"
    r"naga|kura|beruang|kambing|kerbau|lumba|tupai|musang|belalang|gagak|bangau|"
    r"pipit|cendrawasih|cenderawasih|komodo|badak|orangutan|singa|serigala|tikus|"
    r"laba-laba|capung|kunang|merpati|rajawali|banteng|anoa|kasuari|maleo|enggang"
    r")\b",
    re.I,
)

DONGENG_NUSANTARA_KEYWORDS = re.compile(
    r"\b("
    r"cerita rakyat|dongeng|legenda|asal mula|asal-usul|hikayat|puteri|putri|"
    r"pangeran|raja|ratu|kerajaan|danau|gunung|pulau|raksasa|peri|sakti|ajaib|"
    r"keris|selendang|batu menangis|sangkuriang|timun|bawang|jaka|raden|prabu|"
    r"sulawesi|kalimantan|sumatera|papua|maluku|aceh|riau|jambi|bengkulu|lampung|"
    r"bali|lombok|flores|ntt|ntb|minangkabau|banjar|dayak|toraja|bugis|betawi|sunda|jawa"
    r")\b",
    re.I,
)


def normalize_title_key(title: str) -> str:
    return re.sub(r"[^a-z0-9]+", "", (title or "").lower())


def slugify_filename(eid: str, title: str, max_len: int = 80) -> str:
    slug = re.sub(r"[^a-zA-Z0-9]+", "-", title).strip("-").lower()
    slug = slug[:max_len].strip("-") or "dongeng"
    return f"kmd-{eid}-{slug}.pdf"


def parse_year(raw: str | None) -> int | None:
    match = re.search(r"\b(19\d{2}|20\d{2})\b", raw or "")
    return int(match.group(1)) if match else None


def clean_authors(creators: list[str], fallback: str = "Kemendikdasmen RI") -> str:
    cleaned = [re.sub(r"\s+", " ", c).strip() for c in creators if re.sub(r"\s+", " ", c).strip()]
    return (", ".join(cleaned))[:220] if cleaned else fallback


def clean_summary(abstract: str | None, title: str, author: str, eid: str) -> str:
    source_note = f"Sumber resmi: Repositori Kemendikdasmen RI ({BASE_URL}/{eid}/)."
    if abstract:
        text = re.sub(r"\s+", " ", abstract).strip()
        if len(text) > 700:
            text = text[:697].rsplit(" ", 1)[0] + "..."
        return f"{text}\n\n{source_note}"
    return f"Buku cerita & dongeng anak '{title}' oleh {author}. {source_note}"


def classify_story_category(title: str, abstract: str, source_tag: str) -> tuple[str, str]:
    combined = f"{title} {abstract[:300]}"
    if FABEL_KEYWORDS.search(title):
        return ("fabel-dan-cerita-hewan", "Fabel Dan Cerita Hewan")
    if DONGENG_NUSANTARA_KEYWORDS.search(combined) or source_tag == "cerita_rakyat":
        return ("dongeng-nusantara", "Dongeng Nusantara")
    if FABEL_KEYWORDS.search(combined):
        return ("fabel-dan-cerita-hewan", "Fabel Dan Cerita Hewan")
    return ("cerita-anak-bergambar", "Cerita Anak Bergambar")


def extract_subject_eprint_ids(session: requests.Session, page: str) -> list[str]:
    url = f"{BASE_URL}/view/subjects/{page}"
    resp = session.get(url, timeout=25)
    resp.raise_for_status()
    seen: set[str] = set()
    eids: list[str] = []
    for eid in re.findall(
        r'href="(?:https?://repositori\.kemendikdasmen\.go\.id)?(?:/id/eprint)?/(\d+)/?"',
        resp.text,
    ):
        if eid not in seen:
            seen.add(eid)
            eids.append(eid)
    return eids


def fetch_story_details(session: requests.Session, eid: str, source_tag: str) -> dict[str, Any] | None:
    url = f"{BASE_URL}/{eid}/"
    resp = session.get(url, timeout=20)
    if resp.status_code != 200:
        return None

    metas: dict[str, list[str]] = {}
    for k, v in re.findall(r'<meta\s+name="(eprints\.[^"]+)"\s+content="([^"]*)"', resp.text):
        metas.setdefault(k, []).append(html.unescape(v))

    item_type = (metas.get("eprints.type") or [""])[0].lower()
    if item_type and item_type not in {"book", "monograph", "other"}:
        return None

    title = re.sub(r"\s+", " ", (metas.get("eprints.title") or [""])[0]).strip()
    if not title or len(title) < 4:
        return None

    if NON_STORY_PATTERNS.search(title):
        return None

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
    folder, cat_label = classify_story_category(title, abstract, source_tag)

    return {
        "eid": eid,
        "title": title[:220],
        "author": author,
        "year": year,
        "summary": clean_summary(abstract, title, author, eid),
        "pdf_url": pdf_url,
        "folder": folder,
        "category_label": cat_label,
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
    parser = argparse.ArgumentParser(description="Unduh koleksi dongeng & cerita anak beragam dari Kemendikdasmen.")
    parser.add_argument(
        "--output-dir",
        default=str(Path(__file__).resolve().parents[1] / "storage" / "app" / "public" / "ebooks"),
    )
    parser.add_argument("--target", type=int, default=150, help="Target jumlah cerita anak & dongeng baru")
    parser.add_argument("--max-mb", type=float, default=12.0, help="Batas maksimal ukuran per PDF (MB)")
    parser.add_argument("--workers", type=int, default=6, help="Jumlah worker paralel")
    parser.add_argument("--existing-titles-json", default="", help="Path JSON daftar judul DB yang sudah ada")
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

    # Kumpulkan dan acak kandidat secara merata dari semua subjek cerita anak agar sangat variatif
    rng = random.Random(20261206)
    per_source: list[list[tuple[str, str]]] = []
    for tag, page in STORY_SUBJECT_PAGES:
        print(f"Mengambil daftar '{tag}' ({page})...")
        ids = [eid for eid in extract_subject_eprint_ids(session, page) if eid not in seen_eids]
        rng.shuffle(ids)
        per_source.append([(eid, tag) for eid in ids])
        print(f"  {len(ids)} kandidat baru tersedia.")

    # Interleave kandidat antar subjek secara bergantian
    interleaved: list[tuple[str, str]] = []
    scheduled_eids: set[str] = set(seen_eids)
    max_len = max((len(lst) for lst in per_source), default=0)
    for idx in range(max_len):
        for lst in per_source:
            if idx < len(lst):
                eid, tag = lst[idx]
                if eid not in scheduled_eids:
                    scheduled_eids.add(eid)
                    interleaved.append((eid, tag))

    print(f"\nTotal kandidat unik tercampur: {len(interleaved)}. Memulai pengunduhan target {args.target} dongeng baru...")

    min_bytes = 35 * 1024
    max_bytes = int(args.max_mb * 1024 * 1024)
    lock = threading.Lock()
    downloaded_total = 0
    category_counts: dict[str, int] = {}

    def process_candidate(pair: tuple[str, str]) -> dict[str, Any] | None:
        eid, tag = pair
        s = requests.Session()
        s.headers.update({"User-Agent": USER_AGENT})
        time.sleep(0.1)
        info = fetch_story_details(s, eid, tag)
        if not info:
            return None

        title_key = normalize_title_key(info["title"])
        with lock:
            if not title_key or title_key in seen_titles:
                return None
            seen_titles.add(title_key)

        folder = info["folder"]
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
        print(f"  [OK] ({folder}) {safe_name} ({size_mb:.2f} MB) | {info['title'][:58]}")
        return {
            "rel_path": rel_path,
            "folder": folder,
            "meta": {
                "judul": info["title"],
                "penulis": info["author"],
                "kategori": info["category_label"],
                "tahun_terbit": info["year"],
                "ringkasan": info["summary"],
            },
        }

    idx = 0
    batch_size = max(12, args.workers * 2)
    with concurrent.futures.ThreadPoolExecutor(max_workers=max(1, args.workers)) as pool:
        while idx < len(interleaved) and downloaded_total < args.target:
            batch = interleaved[idx : idx + batch_size]
            idx += batch_size
            results = list(pool.map(process_candidate, batch))
            for res in results:
                if not res:
                    continue
                if downloaded_total >= args.target:
                    break
                manifest[res["rel_path"]] = res["meta"]
                category_counts[res["folder"]] = category_counts.get(res["folder"], 0) + 1
                downloaded_total += 1
            manifest_path.write_text(json.dumps(manifest, ensure_ascii=False, indent=2), encoding="utf-8")

    print(f"\nSelesai: {downloaded_total} dongeng & cerita anak baru diunduh.")
    print("Rincian per kategori:", json.dumps(category_counts, ensure_ascii=False))


if __name__ == "__main__":
    main()
