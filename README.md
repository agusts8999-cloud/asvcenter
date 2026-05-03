# Aken Subscription & VPS Control Center (`asvcenter`)

Aplikasi Laravel untuk mengelola vendor VPS/SaaS, akun vendor (password & API key terenkripsi), layanan, langganan, transaksi (USD/IDR + kurs), **pool deposit IDR** (setoran per rekening bank + konversi ke USD), dasbor biaya, pengingat jatuh tempo, REST API v1 (Sanctum), serta RBAC peran (`superadmin`, `admin`, `user`) dengan **Spatie Permission** (peran kustom bisa ditambahkan di database).

## Prasyarat

- Windows + Laragon (atau stack setara): **PHP 8.2+**, **Composer**, **PostgreSQL**
- Ekstensi PHP umum Laravel (`openssl`, `pdo_pgsql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `bcmath`)

## Instalasi cepat

1. Buka terminal Laragon (pastikan `php` dan `composer` ada di PATH), lalu:

```bash
cd D:\development\laragon\www\asvcenter
composer install
composer dump-autoload
copy .env.example .env
php artisan key:generate
```

(`composer dump-autoload` memuat helper `app/helpers.php` untuk format mata uang di tampilan.)

2. Sesuaikan `.env` untuk PostgreSQL:

- `DB_CONNECTION=pgsql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`

3. Jalankan migrasi + seeder:

```bash
php artisan migrate --seed
```

4. Buat symlink storage (wajib untuk avatar publik):

```bash
php artisan storage:link
```

5. Tambahkan virtual host Laragon mengarah ke folder `public` (mis. `http://asvcenter.test`).

## Pusat pengaturan & `.env`

- **Pusat pengaturan** (`/settings/...`) membutuhkan izin `settings.manage` (setelah seed, umumnya hanya **superadmin**).
- Tab **Koneksi database** menulis variabel `DB_*` ke berkas **`.env`** dengan cadangan otomatis di `storage/app/backups/` dan **uji koneksi** sebelum menulis. Sandi database tidak ditampilkan lagi di formulir setelah tersimpan (kosongkan jika tidak ingin mengubah).
- Menulis `.env` dari aplikasi web membutuhkan **izin tulis** pada filesystem server. Di banyak lingkungan produksi berkas `.env` **sengaja hanya-baca**; fitur ini mungkin tidak tersedia atau harus dinonaktifkan kebijakan operasional Anda.
- Setelah mengubah database, Anda mungkin perlu memastikan cache konfigurasi bersih (tombol **Terapkan: bersihkan cache konfigurasi** di tab Sistem, atau `php artisan config:clear` / restart PHP-FPM).
- **Jangan** mencatat token WhatsApp/Telegram atau sandi database ke log aplikasi.

## Akun contoh (setelah `migrate --seed`)

| Peran       | Email                     | Password default      |
|------------|---------------------------|-----------------------|
| superadmin | `superadmin@asvcenter.test` | `ChangeMe!123` (ubah via `.env`: `SUPERADMIN_PASSWORD`) |
| admin      | `admin@asvcenter.test`      | `ADMIN_PASSWORD` / default `ChangeMe!123` |
| user       | `user@asvcenter.test`       | `USER_PASSWORD` / default `ChangeMe!123` |

## Bahasa (i18n)

- Default locale: **id** (`APP_LOCALE`), fallback **en**.
- Berkas terjemahan: `lang/id/*`, `lang/en/*`.
- Pengganti bahasa via form POST `POST /locale` (field `locale` = `id` atau `en`), disimpan di session.

## Penjadwalan (reminder)

Perintah:

```bash
php artisan subscriptions:check-reminders
```

Dijadwalkan harian pukul 06:00 lewat `routes/console.php`. Di Windows, pasang **Task Scheduler** memanggil:

```text
* * * * * php D:\development\laragon\www\asvcenter\artisan schedule:run
```

(setara: setiap menit agar scheduler Laravel berjalan)

## API (Flutter / mobile)

- Base URL: `/api/v1`
- Login: `POST /api/v1/auth/login` body JSON `{ "email": "...", "password": "..." }` → `data.token` Bearer.
- Endpoint CRUD: `/api/v1/vendors`, `/accounts`, `/services`, `/subscriptions`, `/transactions` (semua butuh header `Authorization: Bearer <token>`).
- **Deposit / kurs:** `GET /api/v1/deposit-balance` (butuh `deposits.view`), `GET|POST /api/v1/fx-rate` (GET butuh `deposits.view`, POST butuh `fx_rate.update`).
- Format respons: `{ "success": true|false, "data": ..., "message": "..." }`.

## Deposit IDR & kurs pusat

- **Rekening bank** (`/bank-accounts`): master rekening sumber setoran (izin `bank_accounts.*`).
- **Setoran & kurs** (`/deposits`): catat setoran **IDR** per rekening; nilai **USD** disimpan sebagai snapshot (`amount_idr ÷ kurs` saat setoran). **Kurs pusat** (IDR per 1 USD) diperbarui lewat tombol di halaman yang sama (izin `fx_rate.update`). Setoran baru memakai kurs terbaru saat disimpan.
- **Pool global:** saldo IDR tersedia = `sum(setoran IDR) − sum(amount_idr pada transaksi)`. Transaksi baru/ganti tidak boleh membuat saldo ini negatif.
- Setelah `migrate --seed`, jika belum ada baris di `fx_rates`, seeder mengisi kurs awal dari transaksi terakhir atau default **16000**.
- Transaksi berisi field opsional `bank_account_id` (jejak rekening). Form transaksi menampilkan saldo pool dan mengisi awal **exchange rate** dari kurs pusat (bisa diubah manual).

## Catatan teknis

- `accounts.password` & `accounts.api_key` memakai cast `encrypted` (butuh `APP_KEY` stabil).
- `users.password` memakai cast `hashed`.
- `amount_idr` pada transaksi dihitung otomatis dari `amount_usd` × `exchange_rate` memakai **bcmath** (tanpa float).
- Estimasi biaya bulanan: `monthly` penuh, `yearly` = harga/12, `usage` = 0.
- Kurs IDR untuk ringkasan dasbor: **kurs pusat** (`fx_rates` terbaru) jika ada, lalu fallback ke transaksi terakhir.

## Pengujian

```bash
php artisan test
```

## Lisensi

MIT (sesuaikan kebijakan organisasi Anda).
