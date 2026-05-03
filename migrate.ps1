# Jalankan dari folder proyek (Laragon): klik kanan > Run with PowerShell
# Atau: powershell -ExecutionPolicy Bypass -File .\migrate.ps1

$ErrorActionPreference = "Stop"
Set-Location $PSScriptRoot

function Find-Php {
    # Contoh: ...\laragon\www\asvcenter → naik ke folder laragon: ..\..\bin\php
    $candidates = @(
        (Join-Path $PSScriptRoot "..\..\bin\php"),
        "C:\laragon\bin\php",
        "D:\laragon\bin\php",
        "D:\development\laragon\bin\php"
    ) | Where-Object { $_ }

    foreach ($base in $candidates) {
        if (Test-Path $base) {
            $exe = Get-ChildItem -Path $base -Filter php.exe -Recurse -ErrorAction SilentlyContinue | Select-Object -First 1
            if ($exe) { return $exe.FullName }
        }
    }
    $cmd = Get-Command php -ErrorAction SilentlyContinue
    if ($cmd) { return $cmd.Source }
    return $null
}

$php = Find-Php
if (-not $php) {
    Write-Host "php.exe tidak ditemukan. Tambahkan PHP Laragon ke PATH, atau edit migrate.ps1 dengan path penuh ke php.exe." -ForegroundColor Red
    exit 1
}

Write-Host "Menggunakan PHP: $php" -ForegroundColor Cyan
# Tanpa prompt interaktif jika DB belum ada (Laravel menanyakan pembuatan DB)
"yes" | & $php artisan migrate --seed --force @args
