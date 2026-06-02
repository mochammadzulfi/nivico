# NIVICO Electronic Mart

Toko online elektronik berbasis **Laravel 12 + MySQL**, hasil konversi dari prototype HTML ke aplikasi penuh: katalog, keranjang, checkout, autentikasi, dan panel admin. Styling memakai **Tailwind CSS v4 (via Vite)**.

## Fitur

- **Katalog**: beranda, listing produk + filter kategori/sort, pencarian, detail produk.
- **Keranjang** berbasis session (harga selalu divalidasi ulang dari DB).
- **Checkout** dengan ongkir **RajaOngkir (Komerce API v1)** — autocomplete tujuan + hitung ongkir realtime.
- **Pembayaran transfer manual** + kode unik 3 digit + upload bukti (disimpan di disk privat). *(Midtrans disiapkan sebagai placeholder, diaktifkan nanti.)*
- **Book stok anti race-condition**: kolom `stock` & `reserved` terpisah, `lockForUpdate()` dalam transaction. Stok di-hold saat order dibuat, dipotong permanen saat admin approve, dan otomatis dilepas jika order kedaluwarsa.
- **Panel admin**: dashboard, kelola produk + stok + gambar, kelola pesanan, verifikasi bukti pembayaran (approve/reject), update status & resi.
- **Keamanan**: CSRF, rate limiting (login/checkout/ongkir), bukti transfer non-publik, validasi server-side.

## Persyaratan

- PHP 8.2+
- Composer
- MySQL 8+ (atau MariaDB)
- Node.js 18+ & NPM

## Instalasi

```bash
# 1. Install dependency PHP
composer install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate

# 3. Isi konfigurasi DB di .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD)
#    Buat database kosong terlebih dulu, misal: CREATE DATABASE nivico;

# 4. Migrasi + data awal (admin, kategori, produk contoh)
php artisan migrate --seed

# 5. Symlink storage (agar gambar produk bisa diakses publik)
php artisan storage:link

# 6. Install & build asset frontend
npm install
npm run build      # atau: npm run dev (mode pengembangan)

# 7. Jalankan
php artisan serve
```

Buka `http://localhost:8000`.

## Akun Demo (dari seeder)

| Peran    | Email                | Password |
|----------|----------------------|----------|
| Admin    | admin@nivico.test    | password |
| Customer | customer@nivico.test | password |

Panel admin: `http://localhost:8000/admin`

## Konfigurasi RajaOngkir

Isi di `.env`:

```
RAJAONGKIR_API_KEY=xxxxxxxx          # API key dari dashboard Komerce
RAJAONGKIR_ORIGIN_ID=xxxx            # ID wilayah asal toko
RAJAONGKIR_COURIERS="jne:jnt:sicepat"
```

Untuk mencari `RAJAONGKIR_ORIGIN_ID`, gunakan endpoint pencarian wilayah Komerce (`/destination/domestic-destination?search=...`). Jika belum diisi, checkout tetap bisa jalan dengan ongkir Rp0 (mode fallback) supaya bisa dites lebih dulu.

## Konfigurasi Pembayaran Manual

```
STORE_BANK_NAME="BCA"
STORE_BANK_ACCOUNT="1234567890"
STORE_BANK_HOLDER="PT NIVICO ELECTRONIC MART"
STOCK_HOLD_MINUTES=120     # lama stok di-hold sebelum order pending dibatalkan
```

## Auto-Release Stok (Scheduler)

Order `pending` yang melewati batas waktu otomatis dibatalkan & stoknya dilepas. Aktifkan scheduler Laravel di server (cron):

```
* * * * * cd /path/to/nivico && php artisan schedule:run >> /dev/null 2>&1
```

Atau jalankan manual: `php artisan orders:release-expired`.

## Struktur Penting

```
app/Services/
  StockService.php      # book stok (reserve/release/commit) — anti oversell
  CartService.php       # keranjang session
  CheckoutService.php   # buat order + reservasi stok + kode unik
  RajaOngkirService.php # integrasi ongkir Komerce
app/Http/Controllers/   # katalog, cart, checkout, order, auth
app/Http/Controllers/Admin/  # dashboard, produk, pesanan
resources/views/        # Blade + Tailwind (hasil convert prototype)
```

## Catatan

- Gambar produk pada seeder memakai URL eksternal (Unsplash) untuk demo. Saat upload via admin, gambar disimpan ke `storage/app/public/products`.
- Bukti transfer disimpan di `storage/app/private/payments` (tidak dapat diakses publik; hanya admin via route streaming).
- Untuk produksi, disarankan `CACHE_STORE=redis` dan `SESSION_DRIVER=redis`.

## Pengembangan Lanjutan (roadmap)

- Integrasi Midtrans (placeholder sudah disiapkan di `config/services.php`).
- Notifikasi email/WhatsApp saat status order berubah.
- Tracking resi otomatis via API RajaOngkir.
