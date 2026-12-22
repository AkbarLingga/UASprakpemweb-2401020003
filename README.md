# UAS Praktikum Pemrograman Web (INF11197) — Paket A: Reservasi Ruang Kampus

- NIM: 2401020003
- Paket: A — Reservasi Ruang Kampus
- Stack: Laravel 13, PHP 8.3, PostgreSQL

Pemohon mengajukan penggunaan ruang; admin fasilitas menyetujui atau menolak permintaan yang masih menunggu.

## Cara menjalankan secara lokal

1. Buat dua database kosong di pgAdmin:
   - `UASprakpemweb-2401020003` (aplikasi)
   - `UASprakpemweb-2401020003-test` (khusus pengujian, dikosongkan setiap tes berjalan)
2. Pasang dependensi dan siapkan `.env`:
   ```sh
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   Isi `DB_USERNAME` dan `DB_PASSWORD` di `.env` sesuai akun PostgreSQL.
3. Buat tabel dan data awal:
   ```sh
   php artisan migrate:fresh --seed
   ```
4. Jalankan server, lalu buka http://localhost:8000:
   ```sh
   php artisan serve
   ```
5. Jalankan pengujian:
   ```sh
   php artisan test
   ```

## Akun uji (kata sandi semua: `password`)

| Akun | Email | Peran |
|---|---|---|
| admin | admin@uas.test | admin |
| pemohon_1 | pemohon_1@uas.test | pemohon |
| pemohon_2 | pemohon_2@uas.test | pemohon |

Data awal: ruang RG01 Lab Komputer dan RG02 Ruang Seminar; permintaan RS01 (pemohon_1, RG01) dan RS02 (pemohon_2, RG02) berstatus menunggu.

## Pemetaan MVC

| Route | Controller | Model | Blade |
|---|---|---|---|
| `GET /permintaan` | `PermintaanController@index` | `Permintaan` + `user`, `ruang` | `permintaan/index` |
| `GET /permintaan/create`, `POST /permintaan` | `create`, `store` (`StorePermintaanRequest`) | `Ruang`, `User::permintaans()` | `permintaan/create` |
| `GET /permintaan/{kode}` | `show` | `Permintaan` | `permintaan/show` |
| `DELETE /permintaan/{kode}` | `destroy` (batal) | `Permintaan` | — |
| `PATCH /permintaan/{kode}/putusan` | `putuskan` (`PutuskanPermintaanRequest`) | `Permintaan` | `permintaan/show` |
| `GET/POST /login`, `POST /logout` | `Auth\LoginController` | `User` | `auth/login` |

Hak akses diperiksa di server oleh `app/Policies/PermintaanPolicy.php` (dipasang pada route dengan `->can(...)`):
`view` (admin atau pemilik), `create` (pemohon), `batal` (pemilik + status menunggu), `putuskan` (admin + status menunggu).
