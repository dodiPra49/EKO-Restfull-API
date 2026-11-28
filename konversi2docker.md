# Laporan Implementasi: Konversi Laravel RESTful API ke Docker

## 1. Ringkasan Eksekutif

Proyek **Laravel RESTful API** (Laravel 10, PHP 8.1+) sebelumnya dijalankan secara native di host (PHP, Composer, MySQL lokal). Implementasi ini memindahkan runtime aplikasi ke **Docker Compose** dengan tiga layanan utama: **PHP-FPM (app)**, **Nginx (web)**, dan **MySQL 8 (database)**.

Tujuan:

- Lingkungan development yang konsisten di Windows, macOS, dan Linux
- Isolasi dependensi sistem (ekstensi PHP, versi MySQL)
- Proses bootstrap otomatis (Composer, `APP_KEY`, migrasi database)
- Dokumentasi dan file env khusus Docker tanpa mengubah logika bisnis API

**Stack aplikasi (User, Contact, Address) tidak diubah**; hanya infrastruktur penjalanan dan file pendukung Docker yang ditambahkan.

---

## 2. Kondisi Awal

| Aspek | Kondisi sebelum konversi |
|--------|---------------------------|
| Framework | Laravel `^10.10` |
| PHP | `^8.1` (require `composer.json`) |
| Database default | MySQL via `DB_HOST=127.0.0.1` (`.env.example`) |
| Docker | Tidak ada `Dockerfile` / `docker-compose.yml` |
| Laravel Sail | Terdaftar di `require-dev`, belum dipublish ke proyek |

API diakses melalui `public/index.php` (pola front controller standar Laravel).

---

## 3. Arsitektur Docker

```mermaid
flowchart LR
    Client[Pengguna / Postman] -->|HTTP :8080| Nginx
    Nginx[Nginx alpine] -->|FastCGI :9000| App[PHP 8.2-FPM]
    App -->|PDO MySQL :3306| MySQL[(MySQL 8.0)]
    App --- Vol[(Bind mount kode sumber)]
    Nginx --- Vol
    MySQL --- Data[(Volume mysql_data)]
```

### Peran setiap layanan

| Service | Image / build | Fungsi |
|---------|----------------|--------|
| `app` | Build dari `Dockerfile` (`php:8.2-fpm`) | Menjalankan PHP-FPM, Composer, Artisan (migrasi, key) |
| `nginx` | `nginx:1.25-alpine` | Melayani file statis & meneruskan PHP ke `app:9000` |
| `mysql` | `mysql:8.0` | Database persisten dengan volume `mysql_data` |

### Port ke host (default)

| Layanan | Port host | Keterangan |
|---------|-----------|------------|
| HTTP API | `8081` | Variabel `APP_PORT` di `.env` |
| MySQL | `3308` | Variabel `MYSQL_PORT` (hindari bentrok dengan MySQL lokal dan port lama `3307`) |

---

## 4. File yang Dibuat

| File | Deskripsi |
|------|-----------|
| `Dockerfile` | Image PHP 8.2-FPM + ekstensi Laravel (`pdo_mysql`, `mbstring`, `gd`, `zip`, `opcache`, dll.) + Composer |
| `docker-compose.yml` | Orkestrasi `app`, `nginx`, `mysql`, network, volume |
| `docker/nginx/default.conf` | Virtual host Nginx, `root` = `public/`, FastCGI ke `app:9000` |
| `docker/php/php.ini` | Batas upload/memori dan konfigurasi OPcache ringan |
| `docker/entrypoint.sh` | Bootstrap: `composer install`, `key:generate`, izin `storage/`, tunggu DB, `migrate` |
| `.dockerignore` | Mengecualikan `vendor`, `node_modules`, cache, `.env` dari konteks build |
| `.env.docker.example` | Template `.env` dengan `DB_HOST=mysql` dan kredensial selaras `docker-compose.yml` |
| `konversi2docker.md` | Laporan implementasi ini |

---

## 5. File yang Dimodifikasi

| File | Perubahan |
|------|-----------|
| `.env.example` | Komentar singkat: host DB lokal vs Docker dan referensi ke `.env.docker.example` |

Tidak ada perubahan pada controller, model, route, atau middleware API.

---

## 6. Alur Bootstrap Container `app`

Saat container `app` start, `docker/entrypoint.sh` menjalankan urutan berikut:

1. **`composer install`** jika folder `vendor/` belum ada (bind mount dari host).
2. **`.env`**: jika tidak ada, salin dari `.env.docker.example`; jika `APP_KEY` kosong, jalankan `php artisan key:generate`.
3. **Izin**: `storage/` dan `bootstrap/cache/` diset agar PHP-FPM (`www-data`) dapat menulis log/cache.
4. **Database**: polling koneksi PDO ke host `mysql` hingga siap (healthcheck MySQL di Compose).
5. **`php artisan migrate --force`** jika `RUN_MIGRATIONS=true` (default).
6. **`exec php-fpm`** — proses utama container.

Variabel lingkungan di `docker-compose.yml` untuk service `app` meng-override `DB_HOST` menjadi `mysql` sehingga Laravel di dalam jaringan Docker tidak memakai `127.0.0.1`.

---

## 7. Cara Menjalankan

### Prasyarat

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (Windows) atau Docker Engine + Compose v2
- Git clone / salin proyek ini

### Langkah pertama kali

```powershell
cd "D:\path\ke\10.laravel-restful-api-main"

# Salin env khusus Docker (jika belum punya .env)
copy .env.docker.example .env

# Build dan jalankan
docker compose up -d --build
```

Jika `.env` sudah ada, pastikan konfigurasi database Docker memakai `DB_HOST=mysql`, `DB_USERNAME=laravel`, dan `DB_PASSWORD=secret`. Jangan gunakan `DB_USERNAME=root`: Compose meneruskan `DB_USERNAME` sebagai `MYSQL_USER`, sedangkan image MySQL tidak mengizinkan `root` sebagai pengguna biasa.

### Verifikasi

```powershell
# Status container
docker compose ps

# Log aplikasi
docker compose logs -f app

# Uji HTTP (welcome / API)
curl http://localhost:8081
```

Sesuaikan `APP_URL=http://localhost:8081` di `.env` agar URL generator Laravel benar.

### Perintah Artisan di dalam container

```powershell
docker compose exec app php artisan route:list
docker compose exec app php artisan db:seed
docker compose exec app php artisan test
```

### Menghentikan

```powershell
docker compose down
```

Data MySQL tetap ada di volume `mysql_data`. Untuk menghapus data:

```powershell
docker compose down -v
```

---

## 8. Konfigurasi Lingkungan

### Perbandingan DB host

| Mode | `DB_HOST` | Keterangan |
|------|-----------|------------|
| Native lokal | `127.0.0.1` | MySQL di mesin host |
| Docker Compose | `mysql` | Nama service di jaringan internal Compose |

Gunakan `.env.docker.example` sebagai basis saat development Docker.

### Variabel opsional

| Variabel | Default | Fungsi |
|----------|---------|--------|
| `APP_PORT` | `8081` | Port HTTP di host |
| `MYSQL_PORT` | `3308` | Port MySQL di host |
| `RUN_MIGRATIONS` | `true` | Nonaktifkan auto-migrate dengan `false` |
| `MYSQL_ROOT_PASSWORD` | `rootsecret` | Root MySQL (sinkron dengan healthcheck) |

---

## 9. Pengujian API

File `test.http` dan koleksi di `docs/*.json` tetap valid; ubah base URL menjadi:

```http
@baseUrl = http://localhost:8080/api
```

Jalankan feature test:

```powershell
docker compose exec app php artisan test
```

Catatan: `phpunit.xml` belum memakai SQLite in-memory; tes feature membutuhkan koneksi MySQL yang dikonfigurasi di `.env` container (sama seperti runtime).

---

## 10. Keputusan Desain

1. **PHP 8.2-FPM** (bukan 8.1) — masih kompatibel dengan constraint `^8.1` di `composer.json`, mendapat patch keamanan image resmi.
2. **Nginx terpisah** — pola produksi umum; `php artisan serve` tidak dipakai di container.
3. **Bind mount kode** — perubahan kode di host langsung terbaca; `vendor/` diisi lewat entrypoint atau `composer install` lokal.
4. **Tidak memakai Laravel Sail** — stack Compose eksplisit dan mudah dipelajari; Sail tetap bisa ditambahkan later dengan `php artisan sail:install` jika diinginkan.
5. **`.dockerignore` mengecualikan `vendor`** — mempercepat build; dependensi di-resolve saat runtime pertama.

---

## 11. Troubleshooting

| Gejala | Kemungkinan penyebab | Solusi |
|--------|----------------------|--------|
| `502 Bad Gateway` | PHP-FPM belum siap / crash | `docker compose logs app` |
| `SQLSTATE[HY000] [2002] Connection refused` | `DB_HOST` masih `127.0.0.1` di `.env` | Set `DB_HOST=mysql` atau salin `.env.docker.example` |
| `Permission denied` pada `storage/logs` | Izin Windows + bind mount | `docker compose exec app chmod -R ug+rwx storage bootstrap/cache` |
| Port 8080 sudah dipakai | Konflik port | Set `APP_PORT=8081` di `.env` lalu `docker compose up -d` |
| `APP_KEY` invalid | Key belum digenerate | `docker compose exec app php artisan key:generate` |
| Entrypoint gagal di Windows | CRLF pada `entrypoint.sh` | Dockerfile sudah menjalankan `sed` untuk menghapus `\r`; simpan file dengan line ending LF |

---

## 12. Langkah Lanjutan (Opsional)

- Menambahkan service **Redis** untuk cache/queue (`QUEUE_CONNECTION=redis`)
- **Multi-stage Dockerfile** untuk image produksi tanpa bind mount
- **CI/CD**: `docker compose run --rm app php artisan test` di pipeline
- **phpMyAdmin** atau **Adminer** sebagai service keempat untuk inspeksi DB

---

## 13. Kesimpulan

Aplikasi Laravel RESTful API telah **dikonversi ke lingkungan berbasis Docker** dengan stack **Nginx + PHP-FPM + MySQL**, bootstrap otomatis, dan dokumentasi env terpisah. Implementasi menjaga kode aplikasi tetap sama sambil menstandarkan cara menjalankan, menguji, dan berbagi lingkungan development.

---

*Dokumen: `konversi2docker.md` — implementasi konversi Docker untuk proyek Udemy Laravel RESTful API.*