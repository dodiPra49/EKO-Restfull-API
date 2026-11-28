# Cara Menjalankan dan Menggunakan Laravel RESTful API

Aplikasi ini adalah RESTful API Laravel untuk mengelola User, Contact, dan Address.

## 1. Menjalankan aplikasi dengan Docker

Buka PowerShell di folder proyek, kemudian jalankan:

```powershell
docker compose up -d --build
```

Pastikan Docker Desktop sudah berjalan.

Setelah selesai, aplikasi dapat diakses melalui:

- API: http://localhost:8081
- phpMyAdmin: http://localhost:8089
- MySQL bawaan Docker: `localhost:3308`

Cek status dan log container:

```powershell
docker compose ps
docker compose logs -f app
```

## 2. Konfigurasi database

Default Docker Compose menggunakan database MySQL di dalam container:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
PMA_HOST=mysql
PMA_PORT_DB=3306
```

Template lengkap terdapat di `.env.docker.example`.

Jika `.env` saat ini memakai database eksternal, misalnya MariaDB/MySQL pada port `3309`, pastikan database tersebut aktif:

```env
DB_CONNECTION=mysql
DB_HOST=host.docker.internal
DB_PORT=3309
DB_DATABASE=Api10_Eko
DB_USERNAME=root
DB_PASSWORD=root
PMA_HOST=host.docker.internal
PMA_PORT_DB=3309
PMA_PORT=8089
```

Untuk menerapkan perubahan `.env` pada container:

```powershell
docker compose up -d --force-recreate
```

## 3. Alur penggunaan API

```text
Registrasi
  ↓
Login → dapatkan token
  ↓
Buat atau cari contact
  ↓
Tambahkan address pada contact
  ↓
Logout untuk menghapus token
```

Base URL aplikasi Docker:

```text
http://localhost:8081/api
```

File `test.http` dan file OpenAPI di folder `docs` masih memakai port `8000`. Saat menggunakan Docker, ganti port tersebut menjadi `8080`.

## 4. Registrasi user

```http
POST http://localhost:8081/api/users
Content-Type: application/json
Accept: application/json

{
  "username": "testuser",
  "password": "rahasia",
  "name": "Test User"
}
```

Username minimal memiliki 6 karakter.

## 5. Login

```http
POST http://localhost:8081/api/users/login
Content-Type: application/json
Accept: application/json

{
  "username": "testuser",
  "password": "rahasia"
}
```

Respons login berisi `token`. Simpan token tersebut dan gunakan nilainya pada header `Authorization` untuk endpoint yang dilindungi.

Contoh:

```http
Authorization: TOKEN_HASIL_LOGIN
Accept: application/json
```

Aplikasi ini menggunakan token langsung pada header `Authorization`, bukan format `Bearer TOKEN`.

## 6. Endpoint API

| Fungsi | Method | URL |
|---|---|---|
| Registrasi user | `POST` | `/api/users` |
| Login | `POST` | `/api/users/login` |
| Ambil user saat ini | `GET` | `/api/users/current` |
| Update user saat ini | `PATCH` | `/api/users/current` |
| Logout | `DELETE` | `/api/users/logout` |
| Buat contact | `POST` | `/api/contacts` |
| Cari contact | `GET` | `/api/contacts?name=Budi&email=joko&page=1&size=10` |
| Ambil contact | `GET` | `/api/contacts/{id}` |
| Update contact | `PUT` | `/api/contacts/{id}` |
| Hapus contact | `DELETE` | `/api/contacts/{id}` |
| Buat address | `POST` | `/api/contacts/{contactId}/addresses` |
| Daftar address | `GET` | `/api/contacts/{contactId}/addresses` |
| Ambil address | `GET` | `/api/contacts/{contactId}/addresses/{addressId}` |
| Update address | `PUT` | `/api/contacts/{contactId}/addresses/{addressId}` |
| Hapus address | `DELETE` | `/api/contacts/{contactId}/addresses/{addressId}` |

## 7. Contoh membuat contact

```http
POST http://localhost:8081/api/contacts
Content-Type: application/json
Accept: application/json
Authorization: TOKEN_HASIL_LOGIN

{
  "first_name": "Budi",
  "last_name": "Santoso",
  "email": "budi@example.com",
  "phone": "081234567890"
}
```

## 8. Contoh membuat address

Ganti `{contactId}` dengan ID contact yang berhasil dibuat:

```http
POST http://localhost:8081/api/contacts/{contactId}/addresses
Content-Type: application/json
Accept: application/json
Authorization: TOKEN_HASIL_LOGIN

{
  "street": "Jalan Melati 10",
  "city": "Jakarta",
  "province": "DKI Jakarta",
  "country": "Indonesia",
  "postal_code": "12345"
}
```

## 9. Menggunakan API dengan Postman

1. Buat request baru.
2. Pilih method `POST`, `GET`, `PATCH`, `PUT`, atau `DELETE`.
3. Masukkan URL dari tabel endpoint di atas.
4. Untuk endpoint yang dilindungi, buka tab **Headers**.
5. Tambahkan header `Authorization` dengan nilai token hasil login.
6. Untuk request JSON, tambahkan header `Content-Type: application/json`.
7. Pada tab **Body**, pilih **raw** dan **JSON**, kemudian masukkan data.
8. Tekan **Send**.

## 10. Menggunakan API dengan VS Code REST Client

File `test.http` dapat dijalankan menggunakan ekstensi REST Client:

1. Install ekstensi REST Client di VS Code.
2. Buka `test.http`.
3. Ubah semua URL dari port `8000` menjadi `8081`.
4. Ganti token Authorization dengan token hasil login.
5. Klik `Send Request` di atas request yang ingin dijalankan.

Dokumentasi OpenAPI tersedia di folder `docs`:

- `docs/user-api.json`
- `docs/contact-api.json`
- `docs/address-api.json`

## 11. Perintah Artisan

```powershell
# Melihat route API
docker compose exec app php artisan route:list

# Menjalankan migrasi
docker compose exec app php artisan migrate

# Menjalankan seeder
docker compose exec app php artisan db:seed

# Menjalankan pengujian
docker compose exec app php artisan test

# Membuka shell aplikasi
docker compose exec app sh
```

## 12. Menghentikan aplikasi

Hentikan container tetapi pertahankan data database Docker:

```powershell
docker compose down
```

Hentikan container dan hapus volume database Docker beserta datanya:

```powershell
docker compose down -v
```

## 13. Troubleshooting

### Port 8080 sudah digunakan

Set port lain melalui `.env`, misalnya:

```env
APP_PORT=8082
```

Kemudian jalankan:

```powershell
docker compose up -d --force-recreate
```

API akan tersedia di `http://localhost:8082`.

### 502 Bad Gateway

Periksa log PHP-FPM:

```powershell
docker compose logs app
docker compose restart app nginx
```

### Database tidak dapat terhubung

Pastikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` sudah benar.

Untuk database bawaan Docker, gunakan:

```env
DB_HOST=mysql
DB_PORT=3306
DB_USERNAME=laravel
DB_PASSWORD=secret
```

Kemudian:

```powershell
docker compose up -d --force-recreate
```
