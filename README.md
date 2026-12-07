# Web Service API — Tugas 1 dan Tugas 2

## Identitas Mahasiswa

- **Nama:** FARIZ HIDAYATULLAH
- **NIM:** 24010110061
- **Framework:** Laravel 13
- **Database:** MariaDB

## Perhitungan Provinsi

Penentuan provinsi berdasarkan NIM:

- NIM: `24010110061`
- Dua digit terakhir NIM: `61`
- Perhitungan: `(61 mod 38) + 1 = 24`
- Nomor provinsi: `24`
- Provinsi: **Kalimantan Utara**
- Kode provinsi: `65`

## Deskripsi Proyek

Proyek ini merupakan implementasi REST API menggunakan Laravel untuk pengelolaan data:

1. Province (Provinsi)
2. City (Kabupaten/Kota)
3. District (Kecamatan)

API menggunakan JSON, validasi request, relasi Eloquent, pagination, dan soft delete.

## Endpoint API

Base URL:

`http://127.0.0.1:8000/api`

### Province

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/provinces` | Daftar provinsi |
| GET | `/provinces/{province}` | Detail provinsi |
| POST | `/provinces` | Tambah provinsi |
| PUT/PATCH | `/provinces/{province}` | Ubah provinsi |
| DELETE | `/provinces/{province}` | Hapus provinsi |

### City

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/cities` | Daftar kabupaten/kota |
| GET | `/cities/{city}` | Detail kabupaten/kota |
| GET | `/provinces/{province}/cities` | Daftar kota berdasarkan provinsi |
| POST | `/cities` | Tambah kabupaten/kota |
| PUT/PATCH | `/cities/{city}` | Ubah kabupaten/kota |
| DELETE | `/cities/{city}` | Hapus kabupaten/kota |

### District

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/districts` | Daftar kecamatan |
| GET | `/districts/{district}` | Detail kecamatan |
| GET | `/cities/{city}/districts` | Daftar kecamatan berdasarkan kota |
| POST | `/districts` | Tambah kecamatan |
| PUT/PATCH | `/districts/{district}` | Ubah kecamatan |
| DELETE | `/districts/{district}` | Hapus kecamatan |

## Menjalankan Proyek

1. Install dependency:

   `composer install`

2. Salin `.env.example` menjadi `.env` dan sesuaikan konfigurasi database.

3. Generate application key:

   `php artisan key:generate`

4. Jalankan migration:

   `php artisan migrate`

5. Jalankan seeder secara berurutan:

   `php artisan db:seed --class=ProvinceSeeder`

   `php artisan db:seed --class=CitySeeder`

   `php artisan db:seed --class=DistrictSeeder`

6. Jalankan server:

   `php artisan serve`

## Teknologi

- PHP
- Laravel
- MariaDB
- REST API
- Postman
