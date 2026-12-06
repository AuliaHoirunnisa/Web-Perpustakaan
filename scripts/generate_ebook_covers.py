#!/usr/bin/env python3
"""
Pembuat gambar sampul (cover thumbnail) otomatis untuk seluruh koleksi e-book:
- Untuk e-book yang memiliki file PDF: merender halaman 1 asli PDF menjadi gambar JPEG
  berkualitas tajam menggunakan `pypdfium2` + `Pillow`.
- Untuk e-book non-PDF (pratinjau teks / demo): membuat sampul ilustratif berdesain rapi
  berdasarkan kategori, warna aksen, judul, dan penulis.

Hasil disimpan di `storage/app/public/ebooks/covers/` dan ditautkan ke `_metadata.json`,
lalu didaftarkan ke database lewat `php artisan ebooks:sync-folder`.
"""

from __future__ import annotations

import json
import re
from pathlib import Path
from typing import Any

import pypdfium2 as pdfium
from PIL import Image, ImageDraw, ImageFont

BASE_DIR = Path(__file__).resolve().parents[1]
EBOOKS_DIR = BASE_DIR / "storage" / "app" / "public" / "ebooks"
COVERS_DIR = EBOOKS_DIR / "covers"
MANIFEST_PATH = EBOOKS_DIR / "_metadata.json"

TARGET_WIDTH = 440


def render_pdf_cover(pdf_path: Path, dest_jpg: Path) -> bool:
    try:
        pdf = pdfium.PdfDocument(str(pdf_path))
        if len(pdf) == 0:
            return False
        page = pdf[0]
        page_w, page_h = page.get_size()
        scale = max(0.5, min(2.5, TARGET_WIDTH / max(page_w, 1.0)))
        bitmap = page.render(scale=scale)
        pil_img = bitmap.to_pil().convert("RGB")
        # Rapikan rasio tinggi maksimum agar seragam di grid katalog (maks 1.65x lebar)
        max_h = int(pil_img.width * 1.65)
        if pil_img.height > max_h:
            pil_img = pil_img.crop((0, 0, pil_img.width, max_h))
        dest_jpg.parent.mkdir(parents=True, exist_ok=True)
        pil_img.save(dest_jpg, format="JPEG", quality=86, optimize=True)
        page.close()
        pdf.close()
        return True
    except Exception as exc:
        print(f"  [GAGAL PDF] {pdf_path.name}: {exc}")
        return False


def hex_to_rgb(hex_color: str, fallback: tuple[int, int, int] = (30, 122, 102)) -> tuple[int, int, int]:
    cleaned = hex_color.strip().lstrip("#")
    if len(cleaned) == 6:
        try:
            return tuple(int(cleaned[i : i + 2], 16) for i in (0, 2, 4))  # type: ignore[return-value]
        except ValueError:
            pass
    return fallback


def load_font(size: int, bold: bool = False) -> ImageFont.FreeTypeFont | ImageFont.ImageFont:
    candidates = [
        "C:/Windows/Fonts/georgiab.ttf" if bold else "C:/Windows/Fonts/georgia.ttf",
        "C:/Windows/Fonts/arialbd.ttf" if bold else "C:/Windows/Fonts/arial.ttf",
    ]
    for path in candidates:
        if Path(path).exists():
            try:
                return ImageFont.truetype(path, size=size)
            except Exception:
                pass
    return ImageFont.load_default()


def wrap_text(draw: ImageDraw.ImageDraw, text: str, font: ImageFont.ImageFont, max_width: int, max_lines: int) -> list[str]:
    words = text.split()
    lines: list[str] = []
    current = ""
    for word in words:
        candidate = f"{current} {word}".strip()
        bbox = draw.textbbox((0, 0), candidate, font=font)
        if bbox[2] - bbox[0] <= max_width:
            current = candidate
        else:
            if current:
                lines.append(current)
            current = word
            if len(lines) >= max_lines:
                break
    if current and len(lines) < max_lines:
        lines.append(current)
    return lines[:max_lines]


def render_fallback_cover(
    dest_jpg: Path,
    kode: str,
    judul: str,
    penulis: str,
    kategori: str,
    accent_hex: str,
) -> bool:
    width, height = 420, 588
    base_rgb = hex_to_rgb(accent_hex)
    dark_rgb = tuple(max(0, int(c * 0.68)) for c in base_rgb)
    light_rgb = tuple(min(255, int(c + (255 - c) * 0.22)) for c in base_rgb)

    img = Image.new("RGB", (width, height), base_rgb)
    draw = ImageDraw.Draw(img)

    # Efek punggung buku & ornamen geometris lembut
    draw.rectangle([(0, 0), (24, height)], fill=dark_rgb)
    draw.rectangle([(24, 0), (28, height)], fill=(255, 255, 255))
    draw.ellipse([(230, -50), (470, 190)], fill=light_rgb)
    draw.ellipse([(180, 410), (460, 660)], fill=dark_rgb)
    draw.rounded_rectangle([(46, 36), (388, 552)], radius=18, outline=(255, 255, 255), width=2)

    font_cat = load_font(17, bold=True)
    font_title = load_font(31, bold=True)
    font_author = load_font(19, bold=False)
    font_badge = load_font(16, bold=True)

    # Kategori pill
    cat_label = kategori.upper()[:28]
    draw.rounded_rectangle([(64, 58), (64 + len(cat_label) * 11 + 26, 94)], radius=10, fill=(255, 255, 255))
    draw.text((77, 67), cat_label, fill=dark_rgb, font=font_cat)

    # Judul utama
    y = 148
    for line in wrap_text(draw, judul, font_title, 292, 6):
        draw.text((64, y), line, fill=(255, 255, 255), font=font_title)
        y += 42

    # Garis pemisah & penulis
    draw.rectangle([(64, 446), (176, 450)], fill=(244, 166, 42))
    author_lines = wrap_text(draw, penulis, font_author, 292, 2)
    ay = 464
    for line in author_lines:
        draw.text((64, ay), line, fill=(248, 246, 240), font=font_author)
        ay += 26

    draw.text((64, 520), f"{kode}  •  KOLEKSI LITERASI DESA", fill=(244, 166, 42), font=font_badge)

    dest_jpg.parent.mkdir(parents=True, exist_ok=True)
    img.save(dest_jpg, format="JPEG", quality=88, optimize=True)
    return True


def main() -> None:
    COVERS_DIR.mkdir(parents=True, exist_ok=True)

    manifest: dict[str, dict[str, Any]] = {}
    if MANIFEST_PATH.exists():
        try:
            manifest = json.loads(MANIFEST_PATH.read_text(encoding="utf-8"))
        except Exception:
            manifest = {}

    generated_pdf = 0
    skipped_pdf = 0

    for pdf_path in sorted(EBOOKS_DIR.rglob("*.pdf")):
        if COVERS_DIR in pdf_path.parents:
            continue
        rel_pdf = pdf_path.relative_to(EBOOKS_DIR.parent).as_posix()
        cover_name = f"{pdf_path.stem}.jpg"
        dest_jpg = COVERS_DIR / cover_name
        rel_cover = f"ebooks/covers/{cover_name}"

        if rel_pdf in manifest and isinstance(manifest[rel_pdf], dict):
            manifest[rel_pdf]["cover_path"] = rel_cover

        if dest_jpg.exists() and dest_jpg.stat().st_size > 1500:
            skipped_pdf += 1
            continue

        if render_pdf_cover(pdf_path, dest_jpg):
            generated_pdf += 1

    # Sampul ilustratif untuk 5 koleksi pratinjau teks / belum unggah PDF jika diminta via DB JSON
    fallback_items = [
        ("eb-001", "EB-001", "Atlas Mini Tata Surya dan Planet", "Tim Edukasi Sains Desa", "Sains & Antariksa", "#48829E"),
        ("eb-002", "EB-002", "Mengenal Hewan di Sekitar Rumah dan Kebun", "Dwi Rahmawati", "Pengetahuan Alam & Hewan", "#648E4D"),
        ("eb-003", "EB-003", "Dasar-Dasar Mekanika dan Robot Sederhana", "Rizky Nugraha", "Sains & Teknologi", "#D56C50"),
        ("eb-004", "EB-004", "Kumpulan Cerita Pendek Anak Kampung", "Siti Nurhaliza", "Cerita Anak", "#A9691E"),
        ("eb-005", "EB-005", "Ringkasan Tokoh Pergerakan Nasional Indonesia", "Drs. Wahyu Santoso", "Sejarah & Budaya", "#2F6B5E"),
    ]
    generated_fallback = 0
    for slug_kode, kode, judul, penulis, kategori, accent in fallback_items:
        dest_jpg = COVERS_DIR / f"{slug_kode}.jpg"
        if not dest_jpg.exists():
            if render_fallback_cover(dest_jpg, kode, judul, penulis, kategori, accent):
                generated_fallback += 1

    MANIFEST_PATH.write_text(json.dumps(manifest, ensure_ascii=False, indent=2), encoding="utf-8")
    print(f"Selesai: {generated_pdf} cover PDF dibuat ({skipped_pdf} sudah ada), {generated_fallback} cover ilustratif dibuat.")


if __name__ == "__main__":
    main()
