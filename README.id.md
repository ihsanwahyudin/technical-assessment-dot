# E-Commerce App

[English](README.md) | **Bahasa Indonesia**

Panel admin dengan login dan CRUD lengkap untuk **produk** dan **kategori**. Aplikasi ini memakai [relasi](#relasi-database) one-to-one, one-to-many, dan many-to-many.

Dibuat dengan Laravel 13, MySQL, Blade, dan HTML/CSS biasa. Tidak ada proses build frontend, jadi Node.js tidak diperlukan.

## Fitur

- Login dan logout berbasis session, dengan "remember me" dan batas 10 percobaan per menit
- CRUD produk: daftar, detail, tambah, edit, dan hapus dengan dialog konfirmasi, termasuk kategori dan spesifikasi
- CRUD kategori: daftar beserta jumlah produk, tambah, edit, dan hapus; kategori yang masih memiliki produk tidak bisa dihapus
- Pencarian produk berdasarkan nama atau SKU, filter kategori, dan pagination
- Dashboard berisi jumlah total, produk per kategori, produk per pembuat, dan produk dengan stok menipis
- Validasi di server dengan pesan yang jelas di setiap kolom
- Tampilan responsif untuk desktop dan mobile

## Instalasi

Ambil kodenya terlebih dahulu:

```bash
git clone https://github.com/ihsanwahyudin/technical-assessment-dot.git
cd technical-assessment-dot
```

Lalu pilih salah satu dari dua cara berikut. Data demo awalnya sama.

<table>
<tr>
<th width="50%">Cara 1: Docker</th>
<th width="50%">Cara 2: Manual</th>
</tr>
<tr valign="top">
<td>

**Yang dibutuhkan**

- Docker dengan Compose v2
- Ruang disk kosong sekitar 3 GB

</td>
<td>

**Yang dibutuhkan**

- PHP 8.3 atau lebih baru dengan `pdo_mysql`, `mbstring`, dan `openssl`
- Composer 2
- MySQL 8 atau lebih baru

</td>
</tr>
<tr valign="top">
<td>

**Langkah 1.** Build dan jalankan semuanya

```bash
docker compose up -d --build --wait
```

Perintah ini juga menjalankan MySQL, membuat application key dan tabel, serta mengisi data demo. File `.env` tidak diperlukan.

**Langkah 2.** Buka <http://localhost:8080> dan masuk dengan [akun demo](#akun-demo)

</td>
<td>

**Langkah 1.** Pasang dependency

```bash
composer install
```

**Langkah 2.** Buat database di MySQL

```sql
CREATE DATABASE dot_ecommerce_db;
```

**Langkah 3.** Buat file environment dan key

```bash
cp .env.example .env
php artisan key:generate
```

Nilai bawaannya adalah user `root` dengan password kosong di `127.0.0.1:3306`. Jika berbeda, ubah nilai `DB_*` di `.env`.

**Langkah 4.** Buat tabel dan isi data demo

```bash
php artisan migrate --seed
```

**Langkah 5.** Jalankan aplikasi

```bash
php artisan serve
```

**Langkah 6.** Buka <http://localhost:8000> dan masuk dengan [akun demo](#akun-demo)

</td>
</tr>
</table>

### Perintah Docker lainnya

| Keperluan | Perintah |
|---|---|
| Memakai port lain jika 8080 sudah terpakai | `DOCKER_APP_PORT=8090 docker compose up -d --build --wait` |
| Melihat log | `docker compose logs -f app` |
| Menjalankan test | `docker compose exec app php artisan test` |
| Menghentikan aplikasi tanpa menghapus data | `docker compose down` |
| Menghentikan aplikasi dan menghapus data | `docker compose down -v` |

## Akun demo

| Email | Password |
|---|---|
| `admin@example.com` | `password` |
| `staff@example.com` | `password` |

Kedua akun hanya untuk penggunaan lokal dan memiliki akses yang sama. Pakai keduanya untuk melihat nama pembuat produk berubah sesuai akun yang dipakai.

## Data dummy

Seeder membuat 2 user, 6 kategori, dan 25 produk. Beberapa produk memiliki lebih dari satu kategori. Nilai stok, status, dan spesifikasi dibuat dengan Faker. Menjalankan `php artisan db:seed` lagi tidak membuat data ganda.

## Relasi database

Form produk memakai ketiga jenis relasi.

```text
users (1) ───< (many) products (1) ─── (1) product_specifications
                       (many)
                         │
               product_has_categories
                         │
                       (many)
                     categories
```

| Jenis | Relasi | Cara penyimpanan | Eloquent |
|---|---|---|---|
| One to one | Satu produk memiliki satu spesifikasi | `product_specifications.product_id`, unik | `Product::specification()` dengan `hasOne`, `ProductSpecification::product()` dengan `belongsTo` |
| One to many | Satu user membuat banyak produk; satu produk memiliki satu pembuat | `products.created_by` | `User::products()` dengan `hasMany`, `Product::creator()` dengan `belongsTo` |
| Many to many | Satu produk memiliki banyak kategori; satu kategori memiliki banyak produk | Tabel pivot `product_has_categories`, model `ProductHasCategory` | `Product::categories()` dan `Category::products()` dengan `belongsToMany` |

| Tabel | Kolom utama |
|---|---|
| `products` | `id`, `created_by`, `sku` (unik), `name`, `description`, `price`, `stock`, `is_active` |
| `product_specifications` | `id`, `product_id` (unik), `brand`, `weight_grams`, `warranty_months` |
| `categories` | `id`, `name` (unik) |
| `product_has_categories` | `product_id`, `category_id` (keduanya menjadi primary key) |

- `created_by` selalu diambil dari user yang login, bukan dari form, dan tidak berubah saat produk diedit.
- Produk, kategorinya, dan spesifikasinya disimpan dalam satu transaksi di `ProductController`.
- Menghapus produk juga menghapus spesifikasi dan hubungan kategorinya, tetapi kategorinya tetap ada.
- Kategori yang masih dipakai produk tidak bisa dihapus. Controller mengeceknya dan menampilkan pesan, dan foreign key (`ON DELETE RESTRICT`) menjaganya di database.
- Harga disimpan dalam rupiah bulat, sehingga tidak ada kesalahan pembulatan.

## Struktur kode

| Path | Fungsi |
|---|---|
| `routes/web.php` | Semua route; semuanya memerlukan login kecuali halaman login |
| `app/Http/Controllers` | `AuthController`, `DashboardController`, `ProductController`, `CategoryController` |
| `app/Http/Requests` | Aturan validasi untuk setiap form |
| `app/Models` | `User`, `Product`, `ProductSpecification`, `Category`, dan model pivot `ProductHasCategory`, beserta relasinya |
| `database/migrations`, `database/factories`, `database/seeders` | Struktur database dan data dummy |
| `lang/en` | Pesan sukses dan validasi |
| `resources/views` | Layout, komponen, dan halaman Blade |
| `Dockerfile`, `compose.yaml`, `docker/` | Konfigurasi Docker |
| `public/css/app.css`, `public/js/app.js` | Tampilan dan konfirmasi hapus |

## Test

```bash
php artisan test
```

Test memakai database SQLite di memori (ekstensi PHP `pdo_sqlite`), jadi tidak pernah menyentuh data MySQL Anda. Test mencakup pembatasan akses, login, alur CRUD, validasi, filter, dan ketiga relasi.

## Layanan pihak ketiga

Tidak ada. Aplikasi ini tidak memerlukan kredensial eksternal.
