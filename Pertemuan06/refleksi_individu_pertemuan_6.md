# REFLEKSI INDIVIDU - PERTEMUAN 6

**Identitas Mahasiswa**

* **Nama:** Arifan Ismail
* **NIM:** 24051130061
* **Mata Kuliah:** Praktik Aplikasi Web (INF60295)
* **Program Studi:** Teknologi Informasi - S1, Universitas Negeri Yogyakarta
* **Proyek:** UNY Lost and Found (Pengerjaan Perorangan)
* **Tanggal:** 21 November 2026

---

### 1. Apa perbedaan autentikasi dan otorisasi? Berikan contohnya pada aplikasi ini.

* **Autentikasi (*Authentication*):** Memverifikasi identitas pengguna untuk menjawab pertanyaan **"Siapa Anda?"**.
  * *Contoh pada aplikasi:* Proses pengguna memasukkan email dan kata sandi pada halaman `/login`. Sistem memeriksa kredensial terhadap tabel `users`, lalu membuat sesi login yang sah untuk pengguna tersebut (misal login sebagai `dina@lostfound.test`).
* **Otorisasi (*Authorization*):** Memverifikasi hak akses pengguna yang sudah terautentikasi untuk menjawab pertanyaan **"Apa yang boleh Anda lakukan?"**.
  * *Contoh pada aplikasi:* Walaupun pengguna "Dina" dan "Pak Slamet" sama-sama sudah login (terautentikasi), hanya Pak Slamet (peran `admin`/petugas) yang diizinkan memverifikasi laporan barang temuan atau menyetujui klaim. Dina (peran `pengguna`) yang mencoba mengakses `/petugas` akan ditolak oleh sistem dengan status HTTP `403 Forbidden`.

---

### 2. Mengapa menyembunyikan tombol saja tidak cukup untuk mengamankan aplikasi?

Menyembunyikan tombol di antarmuka (misalnya menyembunyikan tombol "Setujui" dari tampilan pengguna biasa) hanyalah penyesuaian kenyamanan antarmuka (*User Experience*), **bukan mekanisme pengamanan aplikasi**.

Pengguna yang berniat buruk (*attacker*) atau paham teknis web tetap dapat:
1. Mengetikkan URL tertutup secara langsung di browser (misalnya membuka `/petugas` atau `/laporan/1/edit`).
2. Mengirimkan HTTP Request buatan secara langsung (misal menggunakan cURL, Postman, atau Console DevTools) ke *endpoint* `PATCH /petugas/klaim/1`.

Oleh karena itu, pengamanan sesungguhnya **wajib ada di sisi backend/server**, yaitu dengan memvalidasi setiap *request* yang masuk melalui **Middleware** pada Route dan **Policy/Gate** pada Controller. Jika pengamanan backend aktif, manipulasi URL atau request dari luar akan tetap ditolak dengan respons `403 Forbidden`.

---

### 3. Kapan sebaiknya memakai middleware dan kapan memakai policy?

* **Middleware (`EnsureUserHasRole` / `auth`):**
  * **Kapan digunakan:** Digunakan untuk otorisasi tingkat halaman atau grup URL (*route-level authorization*).
  * **Karakteristik:** Memeriksa kondisi umum pengguna sebelum *request* mencapai Controller, tanpa perlu melihat data/objek tertentu yang sedang diakses.
  * *Contoh:* Memeriksa apakah pengguna sudah login (`middleware('auth')`) atau memastikan pengguna memiliki peran admin (`middleware('role:admin')`) sebelum membuka seluruh grup route `/petugas/*`.

* **Policy (`ReportPolicy` / `ClaimPolicy`):**
  * **Kapan digunakan:** Digunakan untuk otorisasi tingkat data atau entitas spesifik (*resource/data-level authorization*).
  * **Karakteristik:** Memeriksa aturan bisnis pada objek data tertentu berdasarkan konteks pemilik data dan status data tersebut saat itu.
  * *Contoh:* Memeriksa apakah Klaim ID #3 milik `dina@lostfound.test` dan statusnya masih `"Menunggu"`. Jika klaim tersebut milik pengguna lain atau statusnya sudah `"Disetujui"`, maka method `update()` pada `ClaimPolicy` akan mengembalikan nilai `false` (ditolak).

---

### 4. Mengapa `user_id` pengajuan diambil dari pengguna yang login dan bukan dari input form?

Mengambil `user_id` langsung dari pengguna yang sedang terautentikasi (`$request->user()->id`) merupakan prinsip utama keamanan aplikasi (*Anti-Tampering*):

1. **Mencegah Pemalsuan Identitas (*Impersonation*):** Jika `user_id` diambil dari input form (misal `<input type="hidden" name="user_id" value="1">`), pengguna nakal dapat mengubah elemen HTML tersebut di browser dan membuat laporan/klaim atas nama pengguna lain.
2. **Menjamin Integritas Data:** Menghubungkan data secara otomatis dengan session server menjamin bahwa pemilik laporan/klaim 100% adalah akun yang sedang aktif bertransaksi.
3. **Pencegahan *Mass Assignment Vulnerability*:** Pada aplikasi ini, kolom `role` pada `users` serta `user_id` pada `reports` dan `claims` sengaja **TIDAK dimasukkan ke dalam `$fillable`** pada Model Eloquent. Ini mencegah pengguna menyisipkan payload `role=admin` atau `user_id=2` saat registrasi maupun pengisian form.

---

### 5. Masalah apa yang ditemukan saat memasang Breeze pada proyek yang sudah berjalan, dan bagaimana perbaikannya?

* **Masalah 1: Breeze Menimpa File Route & View.**
  * *Penyebab:* Perintah `php artisan breeze:install blade` secara otomatis menimpa file `routes/web.php` dan beberapa view bawaan.
  * *Solusi:* Melakukan commit pengaman (*git snapshot*) sebelum instalasi Breeze. Setelah instalasi, route Pertemuan 4–5 dikembalikan dan disusun ulang dengan meletakkan grup route khusus admin paling atas agar tidak terganggu oleh wildcard route publik.

* **Masalah 2: Ketiadaan Node.js / npm di Lingkungan Pengembang.**
  * *Penyebab:* Breeze bawaan membutuhkan Node.js/npm untuk mengompilasi Tailwind & Vite, namun terminal mengembalikan galat `'npm' is not recognized`.
  * *Solusi:* Mempertahankan seluruh arsitektur backend Breeze (seperti `Auth Controllers`, `LoginRequest`, `ProfileController`, `routes/auth.php`, serta unit test-nya), tetapi **menulis ulang tampilan Blade auth** (login, register, profile, dashboard) secara mandiri menggunakan *Design System UNY Lost and Found* tanpa ketergantungan pada Vite/npm.

* **Masalah 3: Error `$this->authorize()` pada Laravel 11+.**
  * *Penyebab:* Controller dasar di Laravel 11/13 tidak lagi mengimpor trait `AuthorizesRequests`.
  * *Solusi:* Mengubah pemanggilan otorisasi di Controller menjadi facade `Gate::authorize('namaMethod', $model)`.

---

### 6. Apa kontribusi Anda pada kode dan apa bukti commit-nya?

Karena pengerjaan proyek dilakukan secara **perorangan (mandiri)** oleh Arifan Ismail:

* **Kontribusi Kode (100%):**
  * Membuat migration penambahan kolom `users.role`, `reports.user_id`, dan `claims.user_id`.
  * Menyusun `UserSeeder` dengan `updateOrCreate()` dan `forceFill()` untuk akun uji `admin` dan `pengguna`.
  * Membuat middleware `EnsureUserHasRole` dan mengonfigurasi alias `role` pada `bootstrap/app.php`.
  * Membuat `ReportPolicy` dan `ClaimPolicy` untuk memproteksi hak akses data.
  * Menyesuaikan antarmuka Blade menggunakan Blade Directives (`@auth`, `@guest`, `@can`).
  * Menyusun pengujian otomatis `AksesPertemuan6Test.php` hingga mencapai total **58 test lulus (207 assertions)** bersama test bawaan Breeze.

* **Bukti Commit Repositori Git:**
  * `feat: install laravel breeze authentication`
  * `feat: add user role, booking owner, and user seeder`
  * `feat: add role middleware and route protection`
  * `feat: add booking policy and approval workflow`
  * `feat: role-based navigation and booking actions`