# Changelog

Semua perubahan penting pada proyek ini didokumentasikan di berkas ini.

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/), dan proyek ini memakai [Semantic Versioning](https://semver.org/lang/id/).

## [Unreleased]

## [0.2.0] - 2026-05-03

### Added

- Log aktivitas (login/logout, penyimpanan pengaturan sistem, bersihkan cache konfigurasi, pembaruan profil); panel di halaman **Pengaturan → Sistem**.
- Pengaturan sistem: logo aplikasi, kontak (telepon/email), kredit, changelog dari `CHANGELOG.md`, versi & build otomatis dari `composer.json` dan Git.
- Login: logo instansi (fallback nama aplikasi), toggle visibilitas kata sandi.
- Resize foto profil dan logo sistem (GD) untuk ukuran file dan tampilan yang konsisten.
- Helper `public_storage_url()` untuk URL `/storage/...` mengikuti host permintaan.

### Changed

- Versi aplikasi tidak lagi dari `APP_VERSION` manual; sumber kebenaran versi: **`composer.json`** (footer dan dashboard memakai label versi + hash Git singkat bila ada).

## [0.1.0]

Rilis awil aplikasi.
