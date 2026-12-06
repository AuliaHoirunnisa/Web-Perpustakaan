#!/usr/bin/env python3
"""
Pengunduh koleksi e-book Bahasa Indonesia berlisensi terbuka / resmi pemerintah
dari Internet Archive menggunakan pustaka open-source `internetarchive`.

Hasil unduhan disimpan rapi per kategori di `storage/app/public/ebooks/`
beserta manifes `_metadata.json` sehingga siap disinkronkan oleh perintah:
    php artisan ebooks:sync-folder
"""

from __future__ import annotations

import argparse
import concurrent.futures
import json
import os
import re
import threading
import time
from pathlib import Path
from typing import Any

import internetarchive as ia
import requests

USER_AGENT = "PerpustakaanDesaTamanBarang/1.0 (https://archive.org)"

# Daftar item terkurasi (legal, bebas akses / tidak dibatasi pinjam, relevan untuk anak & warga desa).
# Format tuple: (identifier, subfolder_kategori, daftar_nama_file_pdf_opsional, penulis_cadangan)
CURATED_ITEMS: list[tuple[str, str, list[str] | None, str]] = [
    # --- Cerita Anak & Dongeng ---
    ("kumpulan-buku-cerita-anak-kemendikbud", "cerita-anak", None, "Kemendikbud RI"),
    ("DongengTentangKaumAdigangadigungadiguna", "cerita-anak", None, "Damarurip"),
    ("ahmad-sudi-pratikno-dkk-cerita-rakyat-ratu-ibu-dan-bukit-geger-isbn-978-623-494-188-3", "cerita-anak", None, "Ahmad Sudi Pratikno dkk."),
    ("samudera-cinta-ilahi-2", "cerita-anak", None, "Digiterra"),
    ("KancilDanAppSigil", "cerita-anak", None, "Cerita Rakyat Nusantara"),
    ("15DONGENGDUNIASigil", "cerita-anak", None, "Saidah"),

    # --- Pelajaran Anak & Referensi Sekolah (Kemendikbud / BSE / Tematik SD) ---
    ("buku-murid-pendidikan-pancasila-fase-a-sd-mi-kelas-2", "pelajaran-anak", None, "Kemendikbudristek"),
    (
        "kelas-01-sd-tematik-siswa-2017",
        "pelajaran-anak",
        [
            "Kelas_01_SD_Tematik_1_Diriku_Siswa_2017.pdf",
            "Kelas_01_SD_Tematik_3_Kegiatanku_Siswa_2017.pdf",
            "Kelas_01_SD_Tematik_4_Keluargaku_Siswa_2017.pdf",
            "Kelas_01_SD_Tematik_6_Lingkungan_Bersih_Sehat_dan_Asri_Siswa_2017.pdf",
            "Kelas_01_SD_Tematik_7_Benda_Hewan_&_Tanaman_di_Sekitarku_Siswa_2017.pdf",
        ],
        "Kemendikbud RI",
    ),
    (
        "ebook-siswa-kelas-5-sd-tematik-2017",
        "pelajaran-anak",
        [
            "Kelas_05_SD_Tematik_1_Organ_Gerak_Hewan_dan_Manusia_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_2_Udara_Bersih_Bagi_Kesehatan_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_3_Makanan_Sehat_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_4_Sehat_Itu_Penting_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_5_Ekosistem_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_6_Panas_dan_Perpindahannya_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_7_Peristiawa_dalam_Kehidupan_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_8_Lingkungan_Sahabat_Kita_Siswa_2017.pdf",
            "Kelas_05_SD_Tematik_9_Benda-Benda_di_Sekitar_Kita_Siswa_2017.pdf",
        ],
        "Kemendikbud RI",
    ),
    (
        "ebook-siswa-kelas-4-tematik-2017",
        "pelajaran-anak",
        ["Kelas IV Tema 8 BS Daerah Tempat Tinggalku Semester 2_2017.pdf"],
        "Kemendikbud RI",
    ),

    # --- Bahasa & Budaya (Pusat Bahasa / Balai Bahasa) ---
    ("kamus-jawa-indonesia-sd-mi", "bahasa-dan-budaya", None, "Balai Bahasa Yogyakarta"),
    ("pusat-bahasa-2008-kamus-bahasa-indonesia-bse", "bahasa-dan-budaya", None, "Pusat Bahasa Depdiknas"),
    ("pusat-bahasa-2008-tesaurus-bahasa-indonesia-bse", "bahasa-dan-budaya", None, "Pusat Bahasa Depdiknas"),
    ("tembang-dolanan-sebuah-refleksi-filosofi-jawa", "bahasa-dan-budaya", None, "Balai Bahasa Yogyakarta"),
    ("peribahasa-dalam-bahasa-jawa", "bahasa-dan-budaya", None, "Balai Bahasa Yogyakarta"),
    ("kamus-jawa-indonesia-sd", "bahasa-dan-budaya", None, "Balai Bahasa Yogyakarta"),

    # --- Bacaan Umum (Kesehatan, Kuliner, Budidaya, Pertanian, Kewirausahaan) ---
    ("buku-penuntun-hidup-sehat", "bacaan-umum", None, "Kementerian Kesehatan RI"),
    ("Mustikarasa", "bacaan-umum", ["Mustikarasa_text.pdf"], "Kementerian Pertanian RI"),
    ("ebookgratisbudidayaikanitumudah", "bacaan-umum", None, "Panduan Budidaya Perikanan"),
    ("e-modul-kewirausahaan", "bacaan-umum", None, "Maemunah"),
    ("analisis-budidaya-melon-dengan-menggunakan-sistem-irigasi-tetes-infus-di-lahan-pasir", "bacaan-umum", None, "Budi Wijayanto & Anang Sucahyo"),
    ("programa-penyuluhan-pertanian-ntt-2024", "bacaan-umum", None, "Penyuluh Pertanian"),
    ("assets_upload_dir_519d41d8cd98f00_files_Buku-Saku-Nasional-PSG-2017_975", "bacaan-umum", None, "Kementerian Kesehatan RI"),
]


def slugify_filename(name: str, max_len: int = 85) -> str:
    stem = Path(name).stem
    slug = re.sub(r"[^a-zA-Z0-9]+", "-", stem).strip("-").lower()
    slug = slug[:max_len].strip("-") or "ebook"
    return f"{slug}.pdf"


def parse_year(raw: Any) -> int | None:
    if isinstance(raw, list) and raw:
        raw = raw[0]
    match = re.search(r"\b(19\d{2}|20\d{2})\b", str(raw or ""))
    return int(match.group(1)) if match else None


def normalize_creator(raw: Any, fallback: str) -> str:
    if isinstance(raw, list):
        cleaned = ", ".join(str(x).strip() for x in raw if str(x).strip())
        return cleaned[:200] if cleaned else fallback
    text = str(raw or "").strip()
    return text[:200] if text else fallback


def clean_title(item_title: Any, pdf_filename: str, multi_file: bool) -> str:
    if multi_file:
        stem = Path(pdf_filename).stem
        title = re.sub(r"[-_]+", " ", stem).strip()
        title = re.sub(r"\s+", " ", title)
        return title[:220]
    if isinstance(item_title, list) and item_title:
        item_title = item_title[0]
    text = str(item_title or "").strip()
    if text:
        return text[:220]
    return re.sub(r"[-_]+", " ", Path(pdf_filename).stem).strip()[:220]


def category_display(folder: str) -> str:
    return " ".join(w.capitalize() for w in folder.replace("_", "-").split("-") if w)


def pick_pdf_files(item: ia.Item, preferred: list[str] | None, max_bytes: int) -> list[dict[str, Any]]:
    pdfs = [
        f for f in item.files
        if str(f.get("name", "")).lower().endswith(".pdf")
    ]
    if preferred:
        wanted = set(preferred)
        pdfs = [f for f in pdfs if f.get("name") in wanted]
    else:
        # Hindari file turunan *_bw.pdf jika ada file asli; pilih PDF non-oversized pertama
        originals = [f for f in pdfs if f.get("source") == "original"] or pdfs
        originals.sort(key=lambda f: int(f.get("size", 0)))
        pdfs = originals[:1]

    valid: list[dict[str, Any]] = []
    for f in pdfs:
        size = int(f.get("size", 0))
        if 0 < size <= max_bytes:
            valid.append(f)
    return valid


def download_file(url: str, dest: Path, session: requests.Session) -> bool:
    tmp = dest.with_suffix(".pdf.part")
    try:
        with session.get(url, stream=True, timeout=(15, 90)) as resp:
            resp.raise_for_status()
            first_chunk = b""
            with open(tmp, "wb") as fh:
                for chunk in resp.iter_content(chunk_size=65536):
                    if not chunk:
                        continue
                    if not first_chunk:
                        first_chunk = chunk[:5]
                        if not first_chunk.startswith(b"%PDF-"):
                            raise ValueError("Respons bukan file PDF valid")
                    fh.write(chunk)
        os.replace(tmp, dest)
        return True
    except Exception as exc:
        if tmp.exists():
            tmp.unlink(missing_ok=True)
        print(f"  [GAGAL] {url}: {exc}")
        return False


def main() -> None:
    parser = argparse.ArgumentParser(description="Unduh koleksi PDF berbahasa Indonesia dari Internet Archive.")
    parser.add_argument(
        "--output-dir",
        default=str(Path(__file__).resolve().parents[1] / "storage" / "app" / "public" / "ebooks"),
        help="Folder tujuan di storage/app/public/ebooks",
    )
    parser.add_argument("--max-mb", type=float, default=10.0, help="Batas ukuran per PDF dalam MB")
    parser.add_argument("--limit", type=int, default=20, help="Jumlah maksimal PDF yang diproses")
    parser.add_argument("--workers", type=int, default=4, help="Jumlah unduhan paralel")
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

    session = requests.Session()
    session.headers.update({"User-Agent": USER_AGENT})
    max_bytes = int(args.max_mb * 1024 * 1024)

    downloaded = 0
    skipped = 0
    processed = 0
    jobs: list[tuple[str, Path, str, float]] = []

    for identifier, folder, preferred, fallback_author in CURATED_ITEMS:
        if processed >= args.limit:
            break

        print(f"Memeriksa item: {identifier}")
        try:
            item = ia.get_item(identifier)
        except Exception as exc:
            print(f"  [LEWATI] Gagal mengambil metadata {identifier}: {exc}")
            continue

        meta = item.metadata or {}
        if meta.get("access-restricted-item") == "true":
            print(f"  [LEWATI] Item dibatasi pinjam: {identifier}")
            continue

        selected_files = pick_pdf_files(item, preferred, max_bytes)
        if not selected_files:
            print(f"  [LEWATI] Tidak ada PDF <= {args.max_mb:.0f} MB di {identifier}")
            continue

        multi = len(selected_files) > 1 or bool(preferred)
        author = normalize_creator(meta.get("creator"), fallback_author)
        year = parse_year(meta.get("year") or meta.get("date"))
        license_info = str(meta.get("licenseurl") or "Akses Terbuka / Publik Internet Archive").strip()

        cat_dir = out_root / folder
        cat_dir.mkdir(parents=True, exist_ok=True)

        for f in selected_files:
            if processed >= args.limit:
                break
            processed += 1

            orig_name = str(f["name"])
            safe_name = slugify_filename(orig_name)
            dest = cat_dir / safe_name
            rel_path = f"ebooks/{folder}/{safe_name}"
            title = clean_title(meta.get("title"), orig_name, multi)
            size_mb = int(f.get("size", 0)) / (1024 * 1024)

            manifest[rel_path] = {
                "judul": title,
                "penulis": author,
                "kategori": category_display(folder),
                "tahun_terbit": year,
                "ringkasan": (
                    f"Koleksi e-book PDF '{title}' oleh {author}. "
                    f"Diarsipkan secara terbuka melalui Internet Archive (archive.org/details/{identifier}, lisensi: {license_info})."
                ),
            }

            if dest.exists() and dest.stat().st_size > 1024:
                print(f"  [ADA] {rel_path} ({size_mb:.2f} MB)")
                skipped += 1
                continue

            dl_url = f"https://archive.org/download/{identifier}/{requests.utils.quote(orig_name)}"
            jobs.append((dl_url, dest, rel_path, size_mb))

    manifest_path.write_text(json.dumps(manifest, ensure_ascii=False, indent=2), encoding="utf-8")

    lock = threading.Lock()

    def run_job(job: tuple[str, Path, str, float]) -> bool:
        dl_url, dest, rel_path, size_mb = job
        with lock:
            print(f"  [UNDUH] {rel_path} ({size_mb:.2f} MB)...")
        worker_session = requests.Session()
        worker_session.headers.update({"User-Agent": USER_AGENT})
        ok = download_file(dl_url, dest, worker_session)
        with lock:
            status = "OK" if ok else "GAGAL"
            print(f"  [{status}] {rel_path}")
        return ok

    if jobs:
        with concurrent.futures.ThreadPoolExecutor(max_workers=max(1, args.workers)) as pool:
            for ok in pool.map(run_job, jobs):
                if ok:
                    downloaded += 1

    print(f"\nSelesai: {downloaded} file baru diunduh, {skipped} sudah ada. Manifes tersimpan di {manifest_path}")


if __name__ == "__main__":
    main()
