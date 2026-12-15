# Inventaris Lab UCIC

Aplikasi Manajemen Inventaris Laboratorium untuk Tugas Pertemuan 9 mata kuliah
Pemrograman Berorientasi Objek (TI033015). Proyek ini melanjutkan proyek
Pertemuan 8 (CRUD dasar dengan tabel `categories` dan `equipments`) dengan
menambahkan validasi Form Request, search, filter, pagination, dan error
handling.

Muhammad Arif Triyana, NIM 20251020011, Teknik Informatika, Universitas Catur
Insan Cendekia.

## Fitur

1. Form Request terpisah untuk tambah (`StoreEquipmentRequest`) dan ubah
   (`UpdateEquipmentRequest`), termasuk `prepareForValidation()` yang
   menyeragamkan kode alat menjadi huruf kapital.
2. Pesan kesalahan berbahasa Indonesia di bawah setiap kolom lewat `@error` dan
   isian lama tetap bertahan lewat `old()`.
3. Pencarian kode, nama, dan merek dengan `when()` dan closure grouping
   `where(function ($sub) { ... })`, filter kategori, filter kondisi.
4. Pagination 10 baris per halaman dengan `withQueryString()` sehingga filter
   tidak hilang saat pindah halaman.
5. Halaman 404 kustom untuk ID yang tidak ada.
6. Penanganan `QueryException` saat menghapus kategori yang masih dipakai
   peralatan, dengan `report()` tetap mencatat detailnya ke `laravel.log`.

## Kebutuhan

1. PHP 8.4 atau lebih baru dengan ekstensi `pdo_mysql`.
2. Composer 2.x.
3. MySQL atau MariaDB, database `pbo_inventaris`.

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Lalu buka `http://127.0.0.1:8000/equipments`.

## Route

| Method | URI | Nama | Aksi |
|---|---|---|---|
| GET | /equipments | equipments.index | daftar, search, filter, pagination |
| GET | /equipments/create | equipments.create | form tambah |
| POST | /equipments | equipments.store | simpan data |
| GET | /equipments/{equipment}/edit | equipments.edit | form ubah |
| PUT/PATCH | /equipments/{equipment} | equipments.update | perbarui data |
| DELETE | /equipments/{equipment} | equipments.destroy | hapus data |
| GET | /categories | categories.index | daftar kategori |
| DELETE | /categories/{category} | categories.destroy | hapus kategori |

## Berkas utama

1. `app/Http/Requests/StoreEquipmentRequest.php`
2. `app/Http/Requests/UpdateEquipmentRequest.php`
3. `app/Http/Controllers/EquipmentController.php`
4. `app/Http/Controllers/CategoryController.php`
5. `resources/views/equipments/index.blade.php`
6. `resources/views/equipments/_form.blade.php`
7. `resources/views/errors/404.blade.php`
8. `app/Providers/AppServiceProvider.php`

## Hasil pengujian delapan skenario

| No | Skenario | Status |
|---|---|---|
| 1 | Submit form kosong | Lulus, muncul tiga pesan error di bawah kolom wajib |
| 2 | Kode alat duplikat (lab-001) | Lulus, ditolak unique, nama dan merek tetap terisi |
| 3 | Edit tanpa mengubah kode | Lulus, tersimpan berkat `ignore($equipmentId)` |
| 4 | Tambah data valid LAB-016 | Lulus, banner hijau dan baris tampil paling atas |
| 5 | Search Laptop + kategori Jaringan | Lulus, daftar kosong tanpa membocorkan data kategori lain |
| 6 | Pagination dengan query string | Lulus, `?condition=baik&page=2` tetap terjaga |
| 7 | Akses `/equipments/99999/edit` | Lulus, halaman 404 kustom tampil |
| 8 | Hapus kategori Komputer | Lulus, alert merah dan error tercatat di log |

## Tangkapan layar

Gambar kode di bawah adalah potret jendela VS Code yang benar-benar dibuka. Berkas
yang lebih panjang dari satu layar digulir bertahap lalu potretnya disambung pada
baris yang sama, sehingga seluruh kode dari baris pertama sampai terakhir tampil
utuh. Gambar web dan terminal juga potret jendela sungguhan.

### Kode

![routes/web.php](docs/code-01-rute.png)

![StoreEquipmentRequest](docs/code-02-store-request.png)

![UpdateEquipmentRequest](docs/code-03-update-request.png)

![EquipmentController](docs/code-04-equipment-controller.png)

![CategoryController](docs/code-05-category-controller.png)

![Equipment model](docs/code-06-model-equipment.png)

![Category model](docs/code-07-model-category.png)

![Migrasi equipments](docs/code-08-migrasi-equipments.png)

![View index](docs/code-09-view-index.png)

![View form](docs/code-10-view-form.png)

![View kategori](docs/code-11-view-kategori.png)

![View 404](docs/code-12-view-404.png)

![AppServiceProvider](docs/code-13-app-provider.png)

### Terminal

![Daftar route](docs/term-01-rute.png)

![Status migrasi](docs/term-02-migrasi.png)

![Versi PHP dan Laravel](docs/term-03-versi.png)

### Aplikasi

![Halaman daftar](docs/web-01-daftar.png)

![Validasi form kosong](docs/web-02-validasi-kosong.png)

![Kode duplikat dengan old](docs/web-03-duplikat-old.png)

![Edit berhasil](docs/web-04-edit-berhasil.png)

![Tambah berhasil](docs/web-05-tambah-berhasil.png)

![Search dan filter kosong](docs/web-06-cari-filter-kosong.png)

![Halaman 2](docs/web-07-halaman-2.png)

![Filter kondisi halaman 2](docs/web-08-filter-halaman-2.png)

![Halaman 404 kustom](docs/web-09-404.png)

![Daftar kategori](docs/web-10-kategori.png)

![Hapus kategori ditolak](docs/web-11-kategori-ditolak.png)
