# FlipPlay – Modul 5 Web Demo

FlipPlay adalah project Web API berbasis Laravel yang dikembangkan untuk memenuhi kegiatan DEMO Modul 5 Pemrograman Web.

Project ini menyediakan API untuk autentikasi pengguna menggunakan JWT, pengelolaan media Anime dan Manga, serta pembatasan hak akses berdasarkan role pengguna.

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 12
- MySQL
- Composer
- JWT Authentication
- Postman

## Fitur

- Register dan login pengguna
- Autentikasi menggunakan JWT
- Logout dan melihat profil pengguna
- Role-Based Access Control (RBAC)
- Pengelolaan data Anime dan Manga
- Upload dan pengelolaan thumbnail
- Validasi data menggunakan Laravel Form Request
- API Resource untuk format response
- Creator Studio khusus pengguna dengan role creator
- Katalog media dapat diakses secara publik

## Persyaratan

Pastikan perangkat sudah memiliki:

- PHP 8.3 atau versi yang kompatibel dengan project
- Composer
- MySQL
- Git
- Postman (untuk pengujian API)

## Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/ssopiislam/Modul5-webdemo.git
```

Masuk ke folder project:

```bash
cd Modul5-webdemo
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Buat File Environment

Salin file `.env.example` menjadi `.env`.

Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

### 4. Konfigurasi Database

Buat database baru di MySQL, misalnya:

```sql
CREATE DATABASE flipplay_db;
```

Kemudian buka file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flipplay_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL di perangkat masing-masing.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Generate JWT Secret

```bash
php artisan jwt:secret
```

### 7. Jalankan Migration dan Seeder

```bash
php artisan migrate --seed
```

Perintah ini akan membuat tabel database sekaligus memasukkan data awal yang dibutuhkan project.

### 8. Buat Storage Link

```bash
php artisan storage:link
```

Langkah ini diperlukan agar file thumbnail yang di-upload dapat diakses melalui public storage.

### 9. Jalankan Laravel

```bash
php artisan serve
```

Secara default, aplikasi berjalan pada:

```text
http://127.0.0.1:8000
```

Base URL API:

```text
http://127.0.0.1:8000/api
```

## Akun Demo

Akun Creator yang dibuat melalui seeder:

| Role | Email | Password |
|---|---|---|
| Creator | creator@flipplay.test | creator123 |

Catatan: Akun tersebut hanya untuk kebutuhan pengujian lokal.

## Role dan Hak Akses

| Fitur | Guest | User | Creator |
|---|---|---|---|
| Melihat katalog media | ✓ | ✓ | ✓ |
| Melihat detail media | ✓ | ✓ | ✓ |
| Register dan login | ✓ | ✓ | ✓ |
| Melihat profil sendiri | - | ✓ | ✓ |
| Logout | - | ✓ | ✓ |
| CRUD media | - | - | ✓ |

## API Endpoint

### Authentication

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/auth/register` | Registrasi pengguna |
| POST | `/api/auth/login` | Login pengguna |
| GET | `/api/auth/me` | Melihat profil pengguna |
| POST | `/api/auth/logout` | Logout pengguna |

### Media

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/media` | Melihat seluruh media |
| GET | `/api/media/{id}` | Melihat detail media |
| POST | `/api/media` | Menambahkan media (Creator) |
| PUT/PATCH | `/api/media/{id}` | Memperbarui media (Creator) |
| DELETE | `/api/media/{id}` | Menghapus media (Creator) |

Endpoint yang membutuhkan autentikasi harus menggunakan token JWT pada header:

```text
Authorization: Bearer TOKEN_JWT
```

## Pengujian API

Pengujian endpoint dapat dilakukan menggunakan Postman.

Untuk endpoint yang membutuhkan autentikasi:

1. Login menggunakan akun yang tersedia.
2. Salin token JWT dari response login.
3. Masukkan token pada Authorization.
4. Pilih tipe Bearer Token.
5. Jalankan endpoint yang ingin diuji.

## Catatan

- Pastikan konfigurasi database sudah benar sebelum menjalankan migration.
- Jangan membagikan file `.env` karena berisi konfigurasi dan informasi sensitif.
- Setiap pengguna yang melakukan clone harus membuat file `.env` sendiri.
- Akun demo hanya digunakan untuk pengujian lokal.

---

**Developed for Modul 5 – Pemrograman Web.**
