# Panduan Deploy ke Production (aaPanel + GitHub)

> Stack: **React (Vite) + PHP 8.4 + Apache + MySQL** di server Linux via **aaPanel**

---

## Struktur Target di Server

```
/www/wwwroot/namadomain.com/
+-- index.html                  <- hasil build + prerender React
+-- layanan/index.html          <- prerendered
+-- produk/index.html           <- prerendered
+-- tentang/index.html          <- prerendered
+-- kontak/index.html           <- prerendered
+-- layanan/[slug]/index.html   <- prerendered per layanan
+-- assets/                     <- JS & CSS hasil build
+-- images/
¦   +-- logo/
¦   +-- favicon.jpg
+-- robots.txt
+-- sitemap.xml
+-- .htaccess                   <- SPA routing Apache
+-- .env                        <- RAHASIA - jangan di-commit ke GitHub!
+-- backend/
    +-- .htaccess
    +-- api/index.php
    +-- admin/
    +-- config/
    ¦   +-- database.php
    ¦   +-- auth.php
    +-- database/
    ¦   +-- schema.sql          <- jalankan PERTAMA KALI saja
    ¦   +-- update_v2.sql       <- jalankan setelah schema
    ¦   +-- fix_all_missing.sql <- jalankan terakhir
    +-- uploads/                <- chmod 755, milik www:www
```

---

## BAGIAN 1 — Persiapan di Lokal (Sebelum Deploy)

### Langkah 1.1 — Inisialisasi GitHub Repository

```bash
cd C:\laragon\www\bintanglima

git init
git branch -M main
git remote add origin https://github.com/USERNAMU/nama-repo.git
```

### Langkah 1.2 — Buat file `.gitignore`

```gitignore
# Dependencies
node_modules/

# Build output
dist/

# Environment files - JANGAN di-commit!
.env
.env.local
.env.production

# Uploads dari user
backend/uploads/*
!backend/uploads/.gitkeep

# OS files
.DS_Store
Thumbs.db
```

### Langkah 1.3 — Buat .gitkeep untuk folder uploads

```powershell
New-Item -ItemType File -Path "backend\uploads\.gitkeep"
```

### Langkah 1.4 — Commit dan push ke GitHub

```bash
git add .
git commit -m "Initial commit"
git push -u origin main
```

---

## BAGIAN 2 — Setup Server di aaPanel

### Langkah 2.1 — Install Software di aaPanel

- Apache
- PHP 8.4 (aktifkan ekstensi: pdo_mysql, json, mbstring, fileinfo, gd, openssl)
- MySQL 8.0+
- Git: `apt install git -y`
- Node.js 20+: `curl -fsSL https://deb.nodesource.com/setup_20.x | bash - && apt install nodejs -y`

### Langkah 2.2 — Buat Website di aaPanel

1. aaPanel -> Website -> Add Site
2. Domain: `namadomain.com`
3. Root Path: `/www/wwwroot/namadomain.com`
4. PHP: `8.4`
5. Database: Buat baru (catat nama db, username, password!)
6. Aktifkan SSL via Let's Encrypt

### Langkah 2.3 — Aktifkan mod_rewrite Apache

aaPanel -> Website -> nama domain -> Config, tambahkan:

```apache
<Directory "/www/wwwroot/namadomain.com">
    AllowOverride All
    Options -Indexes +FollowSymLinks
</Directory>
```

---

## BAGIAN 3 — Setup Database

### Langkah 3.1 — Buat Database

aaPanel -> Database -> Add Database:
- Database Name: `nama_db` (contoh: `klien1_db`)
- Username: `user_klien1`
- Password: (password kuat)
- Access: localhost

### Langkah 3.2 — Import Schema via SSH

```bash
ssh root@IP_SERVER -p 22

cd /www/wwwroot/namadomain.com/backend/database

# 1. Schema utama (WAJIB pertama)
mysql -u DBUSER -p DBNAME < schema.sql

# 2. Update struktur tabel
mysql -u DBUSER -p DBNAME < update_v2.sql

# 3. Data & key yang diperlukan
mysql -u DBUSER -p DBNAME < fix_all_missing.sql

# 4. Opsional: fix tambahan
mysql -u DBUSER -p DBNAME < fix_seo.sql
```

> Ganti DBUSER dan DBNAME dengan kredensial yang sudah dibuat.

### Langkah 3.3 — Import via phpMyAdmin (Alternatif)

1. aaPanel -> Database -> ikon phpMyAdmin
2. Pilih database -> tab Import
3. Import berurutan: schema.sql -> update_v2.sql -> fix_all_missing.sql

### Langkah 3.4 — Verifikasi Database

```bash
mysql -u DBUSER -p DBNAME -e "SHOW TABLES;"
```

Output yang diharapkan (10 tabel):
```
blog_posts, company_profile, company_values, products,
projects, sales_contacts, seo_settings, services,
team_members, testimonials
```

---

## BAGIAN 4 — Deploy Manual via GitHub

### Langkah 4.1 — Clone repo ke server

```bash
ssh root@IP_SERVER

# Clone repo baru
cd /www/wwwroot
git clone https://github.com/USERNAMU/nama-repo.git namadomain.com

# Atau jika folder sudah ada
cd /www/wwwroot/namadomain.com
git init
git remote add origin https://github.com/USERNAMU/nama-repo.git
git pull origin main
```

### Langkah 4.2 — Buat file `.env` di server

```bash
cd /www/wwwroot/namadomain.com
nano .env
```

Isi:
```env
DB_HOST=localhost
DB_USER=user_klien1
DB_PASS=PasswordDatabaseKuat!
DB_NAME=klien1_db

ADMIN_USER=admin
ADMIN_PASS=PasswordAdminSangatKuat2026!
```

Amankan file:
```bash
chmod 600 /www/wwwroot/namadomain.com/.env
chown www:www /www/wwwroot/namadomain.com/.env
```

### Langkah 4.3 — Build React di server

```bash
cd /www/wwwroot/namadomain.com
npm install

# Pastikan database sudah terisi sebelum build!
npm run build
```

> Build akan prerender semua halaman dengan data dari database (SEO otomatis sesuai brand klien).

### Langkah 4.4 — Copy hasil build ke root

```bash
cp -r /www/wwwroot/namadomain.com/dist/* /www/wwwroot/namadomain.com/
cp /www/wwwroot/namadomain.com/public/.htaccess /www/wwwroot/namadomain.com/.htaccess
```

### Langkah 4.5 — Set permission uploads

```bash
mkdir -p /www/wwwroot/namadomain.com/backend/uploads
chmod -R 755 /www/wwwroot/namadomain.com/backend/uploads
chown -R www:www /www/wwwroot/namadomain.com/backend/uploads
```

---

## BAGIAN 5 — GitHub Actions CI/CD (Auto Deploy)

Setiap push ke `main`, server otomatis pull dan rebuild.

### Langkah 5.1 — Buat SSH Key khusus untuk GitHub Actions

```bash
# Di server
ssh-keygen -t ed25519 -C "github-actions-deploy" -f ~/.ssh/github_deploy -N ""

# Tambahkan public key ke authorized_keys
cat ~/.ssh/github_deploy.pub >> ~/.ssh/authorized_keys

# Copy private key (untuk GitHub Secrets)
cat ~/.ssh/github_deploy
```

### Langkah 5.2 — Tambahkan GitHub Secrets

GitHub -> repo -> Settings -> Secrets -> Actions -> New repository secret:

| Secret Name       | Nilai                         |
|-------------------|-------------------------------|
| SSH_HOST          | IP address server             |
| SSH_USER          | root (atau user lain)         |
| SSH_PORT          | 22 (atau port SSH Anda)       |
| SSH_PRIVATE_KEY   | isi private key dari langkah 5.1 |
| DEPLOY_PATH       | /www/wwwroot/namadomain.com   |

### Langkah 5.3 — Buat file `.github/workflows/deploy.yml`

```yaml
name: Deploy to Production

on:
  push:
    branches: [ main ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - name: Checkout code
        uses: actions/checkout@v4

      - name: Deploy via SSH
        uses: appleboy/ssh-action@v1.0.3
        with:
          host: ${{ secrets.SSH_HOST }}
          username: ${{ secrets.SSH_USER }}
          port: ${{ secrets.SSH_PORT }}
          key: ${{ secrets.SSH_PRIVATE_KEY }}
          script: |
            set -e
            cd ${{ secrets.DEPLOY_PATH }}

            # Pull kode terbaru dari GitHub
            git pull origin main

            # Install/update dependencies jika ada perubahan
            npm ci

            # Build ulang di server (prerender pakai data dari database lokal)
            npm run build

            # Copy hasil build ke root domain
            cp -r dist/* .
            cp public/.htaccess .htaccess

            # Fix permissions
            chmod -R 755 backend/uploads/
            chown -R www:www backend/uploads/

            echo "Deploy selesai: $(date)"
```

> **Catatan penting**: Build dilakukan DI SERVER bukan di GitHub runner,
> agar prerender bisa mengakses API database lokal untuk generate SEO yang benar.

### Langkah 5.4 — Commit dan push workflow

```bash
git add .github/workflows/deploy.yml
git commit -m "ci: tambah GitHub Actions auto-deploy"
git push origin main
```

Pantau di GitHub -> tab Actions.

---

## BAGIAN 6 — Update Deploy Rutin

Setiap kali ada perubahan kode:

```bash
git add .
git commit -m "update: deskripsi perubahan"
git push origin main
```

GitHub Actions akan otomatis deploy ke server.

**Manual di server (jika CI/CD belum setup):**

```bash
ssh root@IP_SERVER
cd /www/wwwroot/namadomain.com
git pull origin main
npm run build
cp -r dist/* .
```

---

## BAGIAN 7 — Deploy untuk Klien Baru (Multi-Tenant)

Untuk setiap klien baru dengan brand berbeda:

**Di aaPanel:**
1. Buat website baru (domain klien)
2. Buat database baru (nama unik per klien)
3. Clone project ke folder domain baru
4. Buat `.env` baru dengan credential database klien tersebut
5. Import schema database (ikuti Bagian 3)
6. `npm run build` (prerender otomatis pakai brand dari database)
7. `cp -r dist/* .`

**Di Dashboard Admin klien:**
8. Login ke `https://namadomain.com/backend/admin/`
9. Isi Identitas Perusahaan: nama, logo, tagline, kontak
10. Isi SEO Settings: site URL, meta title, meta description
11. Tambahkan layanan dan konten
12. Jalankan ulang: `npm run build && cp -r dist/* .`

> Semua teks brand otomatis mengikuti settingan admin. Tidak ada hardcode!

---

## BAGIAN 8 — Verifikasi Setelah Deploy

### Test URL

| URL | Expected |
|-----|----------|
| `https://namadomain.com` | Halaman utama |
| `https://namadomain.com/layanan` | Daftar layanan |
| `https://namadomain.com/backend/admin/` | Login admin |
| `https://namadomain.com/backend/api/index.php?path=content&lang=id` | JSON API |

### Test SEO (via curl)

```bash
# Cek meta title & description
curl -s https://namadomain.com | grep -E "<title>|meta name=\"description\""

# Pastikan tidak ada "Menara Sentra"
curl -s https://namadomain.com | grep -i "menara"
```

### Test API

```bash
curl "https://namadomain.com/backend/api/index.php?path=content&lang=id" | python3 -m json.tool
```

---

## BAGIAN 9 — Keamanan

### Blokir akses file config

`backend/config/.htaccess`:
```apache
Order Allow,Deny
Deny from all
```

### Blokir PHP di folder uploads

`backend/uploads/.htaccess`:
```apache
<FilesMatch "\.(php|php3|php4|php5|phtml)$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
```

---

## Checklist Deploy per Klien

```
PERSIAPAN LOKAL
[ ] Kode terbaru sudah di-commit dan di-push ke GitHub

SETUP SERVER
[ ] Website baru dibuat di aaPanel
[ ] PHP 8.4 dipilih untuk domain ini
[ ] AllowOverride All aktif di Apache
[ ] SSL/HTTPS aktif via Let's Encrypt

DATABASE
[ ] Database & user baru dibuat di aaPanel
[ ] schema.sql diimport
[ ] update_v2.sql diimport
[ ] fix_all_missing.sql diimport
[ ] Verifikasi: SHOW TABLES; = 10 tabel

KONFIGURASI
[ ] File .env dibuat di root domain server
[ ] DB_HOST, DB_USER, DB_PASS, DB_NAME sudah diisi
[ ] ADMIN_USER dan ADMIN_PASS sudah diisi
[ ] chmod 600 .env dijalankan

BUILD & DEPLOY
[ ] git clone / git pull berhasil
[ ] npm install berhasil
[ ] npm run build berhasil
[ ] cp -r dist/* . dijalankan
[ ] cp public/.htaccess .htaccess dijalankan
[ ] chmod 755 backend/uploads/ dijalankan

KONTEN ADMIN
[ ] Login admin berhasil
[ ] Nama perusahaan / brand diisi
[ ] Logo diupload
[ ] SEO Settings diisi (site URL, meta title, keywords)
[ ] Minimal 1 layanan ditambahkan
[ ] npm run build dijalankan ulang setelah isi konten

VERIFIKASI FINAL
[ ] Website tampil normal
[ ] Meta title & description sesuai brand klien
[ ] Tidak ada teks brand lain yang bocor
[ ] Admin panel bisa login
[ ] API response berisi data yang benar
[ ] Upload gambar di admin berfungsi
[ ] SSL aktif (ikon gembok di browser)
```

---

## Troubleshooting

### 404 pada SPA routing

```bash
ls -la /www/wwwroot/namadomain.com/.htaccess
apache2ctl -M | grep rewrite
service apache2 restart
```

### Error koneksi database

```bash
mysql -h localhost -u DBUSER -p DBNAME -e "SELECT 1"
cat /www/wwwroot/namadomain.com/.env
```

### Uploads tidak bisa diwrite

```bash
chmod -R 755 /www/wwwroot/namadomain.com/backend/uploads/
chown -R www:www /www/wwwroot/namadomain.com/backend/uploads/
ps aux | grep apache
```

### Build/prerender gagal

```bash
# Cek API lokal
curl "http://localhost/namadomain.com/backend/api/index.php?path=content&lang=id"

# Cek log error PHP
tail -f /www/server/apache/logs/error.log
```

### PHP 8.4 belum aktif

aaPanel -> Website -> nama domain -> PHP Version -> pilih 8.4 -> Save
