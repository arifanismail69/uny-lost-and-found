# Panduan Deploy UNY Lost and Found di Alwaysdata (Gratis)

Alwaysdata gratis selamanya (tanpa kartu kredit, tidak *sleep*, dan database MySQL/PostgreSQL tidak kedaluwarsa), cocok untuk proyek kuliah Laravel 13 ini.

> Catatan: Tampilan utama aplikasi memakai CSS statis di `aplikasi/public/css/`, sehingga **tidak perlu menjalankan `npm run build` di server** (hemat RAM pada paket gratis 256 MB).

---

## 1. Push Perubahan ke GitHub

Jalankan dari folder proyek (`UNY Lost and Found`) di komputer kamu:

```powershell
git add DEPLOY.md aplikasi/
git commit -m "chore: prepare production config and Alwaysdata deploy script"
git push origin main
```

---

## 2. Siapkan Akun, PHP, & Database di Panel Alwaysdata

1. Daftar / login ke [Alwaysdata Administration](https://admin.alwaysdata.com/) (pilih paket **Free 100 MB / 1 GB**).
   Catat **username** akunmu (misal: `arifan`), maka domain gratismu adalah `https://arifan.alwaysdata.net`.
2. **Aktifkan PHP 8.3 / 8.4**:
   - Buka menu **Environment > PHP**.
   - Pilih versi **PHP 8.4** (atau **8.3**).
3. **Buat Database MySQL** (atau PostgreSQL):
   - Buka menu **Databases > MySQL** -> **Add a database**.
   - Buat database baru (misal `arifan_lostfound`) dan user database dengan hak penuh.
   - Catat: `Host` (`mysql-arifan.alwaysdata.net`), `Database name`, `Username`, dan `Password`.
4. **Aktifkan SSH**:
   - Buka menu **Remote Access > SSH**, lalu aktifkan/atur kata sandi SSH (atau tempel SSH public key).

---

## 3. Clone & Setup di SSH Alwaysdata

Hubungkan lewat terminal lokal ke SSH Alwaysdata (ganti `USERNAME` dengan username Alwaysdata-mu):

```bash
ssh USERNAME@ssh-USERNAME.alwaysdata.net
```

Lalu jalankan di dalam SSH:

```bash
cd ~
git clone https://github.com/arifanismail69/uny-lost-and-found.git
cd uny-lost-and-found/aplikasi
cp .env.alwaysdata.example .env
nano .env
```

Di dalam `.env`, sesuaikan nilai berikut:
- `APP_URL=https://USERNAME.alwaysdata.net`
- `DB_HOST=mysql-USERNAME.alwaysdata.net` (atau `postgresql-USERNAME.alwaysdata.net` jika pakai PostgreSQL)
- `DB_DATABASE=...`
- `DB_USERNAME=...`
- `DB_PASSWORD=...`
- `MAIL_FROM_ADDRESS="noreply@USERNAME.alwaysdata.net"`

Simpan (`Ctrl+O`, `Enter`, `Ctrl+X`), lalu jalankan script deploy:

```bash
sed -i 's/\r$//' deploy-alwaysdata.sh
bash deploy-alwaysdata.sh
```

Script tersebut otomatis:
- Meng-generate `APP_KEY` jika belum ada
- Menjalankan `COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader`
- Membuat `storage:link`
- Menjalankan `php artisan migrate --force`
- Mengisi data demo (`UserSeeder` & `ReportSeeder`) pada boot pertama saat tabel `users` masih kosong
- Meng-cache config, route, dan view

---

## 4. Arahkan Web Root ke Folder `public`

1. Di panel Alwaysdata, buka menu **Web > Sites**.
2. Edit site default (`USERNAME.alwaysdata.net`).
3. Ubah **Root directory** menjadi:
   ```text
   /home/USERNAME/uny-lost-and-found/aplikasi/public
   ```
   *(atau `/uny-lost-and-found/aplikasi/public` jika path relatif terhadap `/home/USERNAME`, lihat petunjuk di form panel Alwaysdata).*
4. Pastikan **PHP version** pada site cocok (**8.3** atau **8.4**), dan aktifkan **Force HTTPS** jika tersedia.
5. Simpan, lalu buka `https://USERNAME.alwaysdata.net` di browser!

---

## 5. Cara Update Setelah Ada Perubahan Baru di GitHub

Login ke SSH Alwaysdata, lalu jalankan:

```bash
cd ~/uny-lost-and-found
git pull origin main
cd aplikasi
bash deploy-alwaysdata.sh
```

## Akun Uji Bawaan
- **Petugas (Admin):** `admin@lostfound.test` / `password`
- **Pengguna:** `dina@lostfound.test` / `password`

*(Segera ubah password admin setelah live jika website dipakai secara publik.)*
