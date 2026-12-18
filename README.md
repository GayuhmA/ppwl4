# Portfolio Project

Aplikasi portfolio berbasis Laravel 12 untuk menampilkan project secara publik dan mengelola konten melalui panel admin. Domain aplikasi adalah katalog project portfolio. Field domain yang ditonjolkan untuk demo adalah `project_date` (tanggal project).

## Fitur

- Halaman publik: beranda, tentang, pendidikan, daftar project, detail project, dan kontak.
- Daftar project mendukung pencarian, filter kategori dan teknologi, sorting, serta pagination dengan query string.
- Panel admin mengelola project, kategori, teknologi, skill, pengalaman, pendidikan, galeri gambar, dan pesan kontak.
- Upload thumbnail/galeri disimpan pada disk `public`; thumbnail lama dihapus saat diganti.
- API JSON untuk project, kategori, dan teknologi; API serta form kontak memiliki rate limit.
- Cache untuk konten portfolio dan notifikasi kontak melalui database queue.

## Persyaratan

- PHP 8.2 atau lebih baru dan Composer.
- Node.js 22 atau lebih baru dan npm.
- Database SQLite untuk penggunaan lokal, atau MariaDB/MySQL.
- Docker Compose untuk deployment.

## Instalasi lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate:fresh --seed
php artisan storage:link
```

> **Perhatian:** `migrate:fresh` menghapus seluruh tabel/data pada database yang dikonfigurasi. Gunakan hanya untuk database development/demo yang boleh direset.

Untuk menjalankan web dan worker, buka terminal terpisah:

```bash
php artisan serve
php artisan queue:work
```

Buka `http://127.0.0.1:8000`. Seeder menyiapkan 35 project publik, kategori, teknologi, dan akun admin demo berikut:

- Email: `admin@example.com`
- Password: `admin123`

Ganti password demo sebelum deployment yang dapat diakses publik.

## Endpoint API

Semua endpoint GET berikut memakai prefix `/api`:

| Method | Endpoint | Keterangan |
| --- | --- | --- |
| GET | `/api/projects` | Daftar project terbit; menerima `search`, `category`, dan `page` |
| GET | `/api/projects/{slug}` | Detail project berdasarkan slug |
| GET | `/api/categories` | Daftar kategori |
| GET | `/api/technologies` | Daftar teknologi (padanan tag pada domain aplikasi) |

API dibatasi 60 request per menit per IP. Form `POST /contact` dibatasi 3 request per menit per IP.

## ERD

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : groups
    PROJECTS ||--o{ PROJECT_IMAGES : has
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : uses
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : labels
    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        text description
        string short_description
        string thumbnail
        string status
        date project_date
        boolean is_featured
    }
    CATEGORIES {
        bigint id PK
        string name UK
        string slug UK
    }
    TECHNOLOGIES {
        bigint id PK
        string name UK
        string slug UK
    }
    PROJECT_TECHNOLOGY {
        bigint project_id PK, FK
        bigint technology_id PK, FK
    }
    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
    }
    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
    }
```

## Test

```bash
php artisan test
```

## Deployment dengan Docker Compose

Atur `.env` pada server dengan konfigurasi database MariaDB yang dipakai Compose:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=http://IP-SERVER:PORT
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=portfolio
DB_USERNAME=portfolio
DB_PASSWORD=GANTI_PASSWORD_DATABASE
DB_ROOT_PASSWORD=GANTI_PASSWORD_ROOT
QUEUE_CONNECTION=database
CACHE_STORE=database
FILESYSTEM_DISK=public
```

Pertahankan `APP_KEY` yang sudah dibuat dan jangan masukkan `.env` ke Git atau tampilkan dalam rekaman. Jalankan dari folder repository:

```bash
APP_PORT=PORT_DARI_DOSEN docker compose up -d --build
docker compose exec app php artisan migrate --seed --force
docker compose ps
```

Ganti `PORT_DARI_DOSEN` dan `APP_URL` sesuai detail server. Buka `http://IP-SERVER:PORT` untuk memastikan aplikasi merespons. Service `queue` menjalankan worker. Volume Compose menyimpan database dan file upload. Untuk melihat log: `docker compose logs -f app queue db`.

## Video UAS

Tambahkan link video yang sudah diunggah dan dapat dibuka oleh siapa saja yang memiliki link:

- Video UAS: **TODO — isi setelah video diunggah**
