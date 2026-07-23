# Bintanglima CMS Backend

## Setup

1. **Import database**: Buka phpMyAdmin → Import file `database/schema.sql`

2. **Akses Admin Panel**: `http://localhost/bintanglima/backend/admin/`
   - Username: `admin`
   - Password: `admin123`
   - **Ganti password di `config/auth.php` setelah deploy!**

3. **API Endpoint**: `http://localhost/bintanglima/backend/api/index.php?path=content&lang=id`

## API Endpoints

| Endpoint | Deskripsi |
|---|---|
| `?path=content&lang=id` | Semua konten (homepage, services, portfolio, dll) |
| `?path=services&lang=id` | Hanya layanan |
| `?path=portfolio&lang=id` | Hanya portfolio |

Ganti `lang=id` dengan `lang=en` untuk konten bahasa Inggris.

## Struktur File

```
backend/
├── api/
│   └── index.php          ← REST API untuk React
├── admin/
│   ├── index.php          ← Dashboard
│   ├── login.php          ← Login
│   ├── company.php        ← Edit company profile, hero, logo
│   ├── services.php       ← CRUD layanan
│   ├── portfolio.php      ← CRUD portfolio
│   ├── testimonials.php   ← CRUD testimonial
│   ├── team.php           ← CRUD anggota tim
│   ├── blog.php           ← CRUD artikel blog
│   └── partials/
│       └── navbar.php
├── config/
│   ├── database.php       ← Koneksi DB
│   └── auth.php           ← Login session
└── database/
    └── schema.sql         ← SQL untuk import ke phpMyAdmin
```
