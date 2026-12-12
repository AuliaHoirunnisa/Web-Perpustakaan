param(
    [string]$Repo = "AuliaHoirunnisa/Web-Perpustakaan",
    [string]$Tag = "ebooks-v1"
)

$ErrorActionPreference = "Stop"
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12

$token = $env:GITHUB_TOKEN
if ([string]::IsNullOrWhiteSpace($token)) {
    $sec = Read-Host "Masukkan GitHub Personal Access Token (scope: repo/public_repo)" -AsSecureString
    $bstr = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($sec)
    $token = [Runtime.InteropServices.Marshal]::PtrToStringAuto($bstr)
    [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($bstr)
}

if ([string]::IsNullOrWhiteSpace($token)) {
    Write-Error "Token GitHub wajib diisi."
}

$headers = @{
    Authorization = "Bearer $token"
    Accept        = "application/vnd.github+json"
    "User-Agent"  = "Perpustakaan-Taman-Barang-Uploader"
}

$apiBase = "https://api.github.com/repos/$Repo"

# 1. Ambil atau buat GitHub Release
$release = $null
try {
    $release = Invoke-RestMethod -Uri "$apiBase/releases/tags/$Tag" -Headers $headers -Method Get
    Write-Host "Release '$Tag' ditemukan (ID: $($release.id))."
} catch {
    Write-Host "Membuat release baru '$Tag'..."
    $body = @{
        tag_name   = $Tag
        name       = "Koleksi PDF E-book Perpustakaan ($Tag)"
        body       = "Aset berkas PDF E-book untuk hosting Railway tanpa membebani batas Volume 500 MB."
        draft      = $false
        prerelease = $false
    } | ConvertTo-Json
    $release = Invoke-RestMethod -Uri "$apiBase/releases" -Headers $headers -Method Post -Body $body -ContentType "application/json"
    Write-Host "Release '$Tag' berhasil dibuat (ID: $($release.id))."
}

$uploadBase = ($release.upload_url -replace '\{\?name,label\}$', '')

# 2. Ambil daftar aset yang sudah terunggah (agar bisa dilanjutkan / resume)
$existingAssets = @{}
$page = 1
while ($true) {
    $assetsPage = Invoke-RestMethod -Uri "$apiBase/releases/$($release.id)/assets?per_page=100&page=$page" -Headers $headers -Method Get
    if (-not $assetsPage -or $assetsPage.Count -eq 0) { break }
    foreach ($a in $assetsPage) {
        $existingAssets[$a.name] = $a.size
    }
    if ($assetsPage.Count -lt 100) { break }
    $page++
}
Write-Host "Aset yang sudah ada di release: $($existingAssets.Count) file."

# 3. Kumpulkan seluruh PDF dari storage/app/public/ebooks
$rootDir = Resolve-Path (Join-Path $PSScriptRoot "..")
$ebooksDir = Join-Path $rootDir "storage\app\public\ebooks"
$pdfs = Get-ChildItem -Path $ebooksDir -Recurse -Filter *.pdf | Sort-Object Name

$total = $pdfs.Count
$idx = 0
$uploaded = 0
$skipped = 0

foreach ($pdf in $pdfs) {
    $idx++
    $name = $pdf.Name
    if ($existingAssets.ContainsKey($name) -and $existingAssets[$name] -eq $pdf.Length) {
        $skipped++
        continue
    }

    $encodedName = [Uri]::EscapeDataString($name)
    $targetUrl = "${uploadBase}?name=${encodedName}"
    Write-Host "[$idx/$total] Mengunggah $name ($([math]::Round($pdf.Length / 1MB, 2)) MB)..."

    $bytes = [System.IO.File]::ReadAllBytes($pdf.FullName)
    $resp = Invoke-RestMethod -Uri $targetUrl -Headers $headers -Method Post -Body $bytes -ContentType "application/pdf"
    $uploaded++
}

Write-Host ""
Write-Host "Selesai! Diunggah baru: $uploaded | Dilewati (sudah ada): $skipped | Total PDF: $total"
Write-Host "URL dasar di Railway: https://github.com/$Repo/releases/download/$Tag"
