# REFLEKSI INDIVIDU - PERTEMUAN 5

**Identitas Mahasiswa**
* **Nama:** Arifan Ismail
* **NIM:** 24051130061
* **Mata Kuliah:** Praktik Aplikasi Web (INF60295)
* **Program Studi:** Teknologi Informasi - S1, Universitas Negeri Yogyakarta
* **Proyek:** UNY Lost and Found (Pengerjaan Perorangan)
* **Tanggal:** 21 November 2026

---

### 1. Apa perbedaan data statis pada Pertemuan 4 dengan data dinamis pada Pertemuan 5?
Pada Pertemuan 4, data antarmuka aplikasi masih bersifat statis dan sementara (*hardcoded* melalui kelas `DemoData`). Segala perubahan data (seperti menambah laporan barang atau mengirim klaim) hanya tersimpan di dalam *memory* sementara dan akan hilang atau kembali ke kondisi awal saat halaman dimuat ulang (*refresh*).

Pada Pertemuan 5, antarmuka aplikasi telah dihubungkan secara penuh ke basis data persisten (SQLite/MySQL). Data contoh dari `DemoData` telah dipindahkan ke *Database Seeder* (`ReportSeeder`). Segala operasi *Create, Read, Update,* dan *Delete* (CRUD) yang dilakukan oleh pengguna melalui form browser akan dieksekusi oleh Controller Laravel dan disimpan secara permanen ke dalam tabel `reports` dan `claims` di basis data.

---

### 2. Mengapa migration lebih baik daripada membuat tabel manual tanpa dokumentasi?
*Migration* bertindak sebagai *version control* untuk struktur basis data. Menggunakan *migration* jauh lebih baik daripada membuat tabel manual (misal lewat GUI phpMyAdmin) karena beberapa alasan:
* **Konsistensi Lingkungan:** Seluruh anggota tim atau pengembang lain dapat mereplikasi struktur basis data yang persis sama cukup dengan menjalankan perintah `php artisan migrate` atau `php artisan migrate:fresh --seed`.
* **Dokumentasi Terstruktur:** Setiap perubahan kolom, tipe data, serta *foreign key* tercatat dalam kode program berurut (*timestamped*), sehingga riwayat perubahan basis data dapat dilacak secara transparan melalui Git.
* **Otomatisasi & Pengujian:** Memudahkan pembuatan basis data *in-memory* (seperti SQLite `:memory:`) secara otomatis saat menjalankan *automated testing* (`php artisan test`).

---

### 3. Bagaimana relasi Room dan Booking (pada proyek ini: Report dan Claim) diterapkan pada aplikasi?
Studi kasus modul (Peminjaman Ruang) dipetakan ke dalam domain **UNY Lost and Found** sebagai entitas **Report** (Laporan Barang) dan **Claim** (Klaim Kepemilikan).

Relasi yang diterapkan adalah **One-to-Many ($1 \rightarrow N$)**:
* Satu laporan barang temuan (`Report`) dapat memiliki banyak pengajuan klaim (`Claim`).
* Implementasi pada Eloquent Model:
  * `Report.php` menggunakan method `claims()` yang mengembalikan `hasMany(Claim::class)`.
  * `Claim.php` menggunakan method `report()` yang mengembalikan `belongsTo(Report::class)`.
* Pada skema *migration*, kolom `report_id` pada tabel `claims` dikonfigurasi menggunakan `foreignId('report_id')->constrained()->cascadeOnDelete()`. Ini memastikan jika sebuah data laporan dihapus, maka seluruh data klaim terkait akan ikut terhapus secara otomatis (*cascade*).

---

### 4. Validasi apa yang paling penting untuk mencegah data tidak konsisten?
Terdapat dua tingkatan validasi penting yang diterapkan:

1. **Validasi Input/Format (Controller Level):**
   * Memastikan tanggal kejadian (`tanggal`) tidak boleh di masa depan (`before_or_equal:today`).
   * Memastikan kolom wajib seperti nama barang, kategori, lokasi, dan bukti pembuktian (minimal 10 karakter) diisi dengan benar.
   * Kolom `dititipkan_di` wajib diisi khusus untuk jenis laporan "Temuan".

2. **Validasi Aturan Bisnis & Transaksi Database (Business Rule Level):**
   * **Pencegahan Klaim Ganda:** Pengklaim yang sama tidak boleh mengajukan klaim berulang (berstatus "Menunggu") untuk barang temuan yang sama.
   * **Pencegahan Klaim pada Barang Terklaim:** Pengguna tidak dapat mengajukan klaim baru pada barang yang status klaimnya sudah "Disetujui" atau barang berstatus "Dikembalikan".
   * **Pencegahan *Race Condition* (Persetujuan Ganda):** Menggunakan transaksi basis data (`DB::transaction`) dan penguncian baris (`lockForUpdate()`) pada `PetugasController` saat menyetujui klaim, guna menjamin satu barang temuan hanya bisa disetujui untuk satu klaim kepemilikan.

---

### 5. Masalah apa yang ditemukan saat menghubungkan UI dengan database dan bagaimana perbaikannya?
* **Masalah 1 (Lingkungan MySQL):** MySQL belum terpasang di laptop pengembang saat pengerjaan.
  * *Solusi:* Menggunakan database SQLite (`database.sqlite`) secara lokal dan memanfaatkan SQLite `:memory:` untuk pengujian otomatis. Kode tetap dibuat *portable* sehingga siap beralih ke MySQL di `.env` kapan saja.
* **Masalah 2 (Autentikasi Pengguna Belum Ada):** Identitas pelapor/pengklaim masih berupa teks simpanan ("Dina") karena modul autentikasi baru dibuat pada Pertemuan 6.
  * *Solusi:* Memisahkan sementara hak akses melalui parameter simulasi `?petugas=1` serta menyiapkan kolom `pelapor` dan `pengklaim` agar nantinya mudah dimigrasikan menjadi `user_id` (foreign key ke `users`).
* **Masalah 3 (Penanganan Status Relasi pada UI):** Memastikan nama barang dari laporan terkait dapat tampil di tabel Riwayat Klaim.
  * *Solusi:* Menggunakan teknik *Eager Loading* Eloquent `Claim::with('report')` di Controller untuk menghindari masalah *N+1 Query*.

---

### 6. Apa kontribusi Anda pada kode dan apa bukti commit-nya?
Karena pengerjaan dilakukan secara **perorangan (mandiri)** oleh Arifan Ismail:
* **Kontribusi 100%:** Merancang skema tabel `reports` dan `claims`, membuat file *migration*, membuat *seeder* (`ReportSeeder`), menyusun *Eloquent Model* beserta relasinya, membangun *Resource Controller* (`ReportController`, `ClaimController`, `PetugasController`), serta menyesuaikan seluruh view Blade dari Pertemuan 4 ke database.
* **Hasil Automated Test:** Berhasil menyusun pengujian fitur (*Feature Test*) pada `CrudPertemuan5Test.php` dengan hasil **21 test lulus (89 assertions)**.
* **Bukti Commit / Repositori:** Seluruh perubahan dikelola di repositori proyek UNY Lost and Found dengan histori *commit* terstruktur (`feat: add report and claim database schema`, `feat: implement report CRUD`, `feat: implement claim business logic and verification`).