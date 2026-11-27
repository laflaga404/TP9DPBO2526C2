# TP9DPBO2526C2
KANG MAAP GAPAKE VIDEOOO WIFINYA MATOTT UDAH SEMINGGU ASAJNJKSAKTHJADFKASJFAFJAJNDSA

## Deskripsi Program

Program ini merupakan aplikasi **Recruitment Management System** yang dikembangkan menggunakan PHP Native dan MySQL/MariaDB. Project menerapkan arsitektur **Model–View–Presenter (MVP)** dengan pendekatan **Strict Passive View** untuk mengelola data kandidat karyawan dan lowongan pekerjaan.

Aplikasi memiliki dua modul utama, yaitu **Kandidat** dan **Lowongan**. Modul Kandidat digunakan untuk mengelola data pelamar, seperti nama, posisi yang dilamar, domisili, skor tes, dan pengalaman kerja. Modul Lowongan digunakan untuk mengelola informasi posisi pekerjaan yang tersedia, termasuk departemen, deskripsi pekerjaan, kualifikasi, status, dan tanggal penutupan.

Navigasi kedua modul ditempatkan di sebelah judul halaman. Pada halaman **Daftar Kandidat Karyawan**, tersedia navigasi **Lowongan** untuk membuka halaman **Daftar Lowongan Tersedia**. Pada halaman Lowongan, tersedia navigasi **Kandidat** untuk kembali ke daftar kandidat.

## Teknologi yang Digunakan

- PHP Native dengan PDO.
- MySQL/MariaDB sebagai DBMS.
- Prepared Statement PDO untuk menjalankan query database.
- HTML dan CSS untuk struktur serta tampilan antarmuka.
- XAMPP sebagai web server dan lingkungan database lokal.
- Visual Studio Code sebagai editor kode.

## Desain Program

Program menggunakan pola arsitektur **Model–View–Presenter (MVP)**. Setiap komponen memiliki tanggung jawab yang terpisah. Komunikasi antarkomponen mengikuti kontrak/interface yang disediakan untuk masing-masing modul.

1. **Model (`models/`)**
   - `DB.php` menjadi kelas dasar untuk koneksi database menggunakan PDO, menyiapkan prepared statement, menjalankan query, dan mengambil hasil query.
   - `Kandidat.php` merupakan entity yang merepresentasikan data kandidat beserta atribut dan getter/setter-nya.
   - `lowongan.php` merupakan entity yang merepresentasikan data lowongan beserta atribut dan getter/setter-nya.
   - `TabelKandidat.php` mengelola operasi database untuk tabel `kandidat`, meliputi mengambil seluruh data, mengambil data berdasarkan ID, menambah, mengubah, dan menghapus kandidat.
   - `TabelLowongan.php` mengelola operasi database untuk tabel `lowongan`, meliputi mengambil seluruh data, mengambil data berdasarkan ID, menambah, mengubah, dan menghapus lowongan.
   - `KontrakModel.php` mendefinisikan method yang harus disediakan oleh Model Kandidat.
   - `KontrakModelLowongan.php` mendefinisikan method yang harus disediakan oleh Model Lowongan.

2. **View (`views/`)**
   - `KontrakView.php` mendefinisikan kontrak method untuk merender daftar dan form Kandidat.
   - `ViewKandidat.php` membaca template Kandidat dan mengganti placeholder dengan data siap tampil yang diterima dari Presenter.
   - `KontrakViewLowongan.php` mendefinisikan kontrak method untuk merender daftar dan form Lowongan.
   - `ViewLowongan.php` membaca template Lowongan dan mengganti placeholder dengan data siap tampil yang diterima dari Presenter.
   - View menerapkan prinsip **Strict Passive View**: tidak mengakses Model atau entity secara langsung, tidak melakukan `foreach()` maupun `count()`, dan hanya menangani pembacaan template serta penggantian placeholder.

3. **Presenter (`presenters/`)**
   - `KontrakPresenter.php` mendefinisikan method yang disediakan oleh Presenter Kandidat.
   - `PresenterKandidat.php` menjadi penghubung Model dan View untuk modul Kandidat. Presenter mengambil data dari Model, menghitung jumlah data, menyusun baris tabel, menyiapkan data form, memanggil operasi CRUD pada Model, dan mengarahkan pengguna kembali ke halaman daftar setelah operasi.
   - `KontrakPresenterLowongan.php` mendefinisikan method yang disediakan oleh Presenter Lowongan.
   - `PresenterLowongan.php` menjadi penghubung Model dan View untuk modul Lowongan. Presenter mengambil data dari Model, menghitung jumlah data, menyusun baris tabel, menyiapkan data form, memanggil operasi CRUD pada Model, dan mengarahkan pengguna kembali ke halaman Lowongan setelah operasi.
   - Proses `foreach()`, `count()`, dan perakitan HTML baris tabel dilakukan di Presenter, bukan di View. Hal ini mengikuti pendekatan Strict Passive View pada modul praktikum.

4. **Template (`template/`)**
   - `skin.html` berisi template halaman daftar Kandidat.
   - `form.html` berisi template form tambah dan ubah Kandidat.
   - `lowongan_skin.html` berisi template halaman daftar Lowongan.
   - `lowongan_form.html` berisi template form tambah dan ubah Lowongan.
   - Template menggunakan placeholder seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, dan placeholder field form yang kemudian diganti oleh View.

5. **Koneksi Database (`models/DB.php`)**
   - Koneksi database menggunakan PDO dengan driver MySQL.
   - Pengaturan koneksi menggunakan host `localhost`, database `mvp_kandidat_db`, username `root`, dan password kosong sesuai konfigurasi bawaan XAMPP.
   - Character set koneksi menggunakan `utf8mb4`.
   - Query dijalankan melalui prepared statement dengan parameter, termasuk named placeholder seperti `:id` dan `:nama`.

6. **Entry Point dan Routing (`index.php`)**
   - `index.php` menjadi entry point aplikasi, memuat Model, View, dan Presenter untuk kedua modul.
   - Request GET menggunakan parameter `screen` untuk menentukan halaman atau form yang ditampilkan.
   - Request POST menggunakan parameter `action` untuk menentukan operasi Create, Update, atau Delete pada modul Kandidat maupun Lowongan.

## Desain Database

Database yang digunakan bernama `mvp_kandidat_db` dan terdiri dari dua tabel utama.

### 1. Tabel `kandidat`

Tabel `kandidat` menyimpan data pelamar atau kandidat karyawan dengan atribut berikut:

| Atribut | Keterangan |
|---|---|
| `id` | Primary Key dan auto increment. |
| `nama` | Nama kandidat. |
| `posisi` | Posisi pekerjaan yang dilamar. |
| `domisili` | Domisili kandidat. |
| `skorTes` | Skor hasil tes kandidat. |
| `pengalamanTahun` | Lama pengalaman kerja kandidat dalam tahun. |

### 2. Tabel `lowongan`

Tabel `lowongan` menyimpan informasi posisi pekerjaan yang dibuka oleh perusahaan dengan atribut berikut:

| Atribut | Keterangan |
|---|---|
| `lowonganId` | Primary Key dan auto increment. |
| `posisi` | Nama posisi pekerjaan yang dibuka. |
| `departemen` | Departemen atau divisi yang membuka lowongan. |
| `deskripsi` | Deskripsi pekerjaan. |
| `kualifikasi` | Persyaratan atau kualifikasi kandidat. |
| `status` | Status lowongan, yaitu `Dibuka` atau `Ditutup`. |
| `tanggalTutup` | Tanggal penutupan lowongan dengan tipe data MySQL `DATE`. |

### Relasi Antar Tabel

Tabel `kandidat` dan `lowongan` **tidak memiliki relasi foreign key**. Keduanya merupakan modul yang berdiri sendiri di dalam database `mvp_kandidat_db`. Pemisahan ini sesuai dengan ketentuan praktikum yang memperbolehkan tabel tambahan dibuat tanpa relasi dengan tabel Kandidat.

## Alur Program

1. **Inisialisasi aplikasi:** Pengguna membuka project melalui `index.php`. Entry point memuat file Model, View, dan Presenter untuk modul Kandidat serta Lowongan.
2. **Koneksi database:** Masing-masing Model menggunakan kelas `DB` untuk terhubung ke database `mvp_kandidat_db` melalui PDO.
3. **Inisialisasi MVP:** `index.php` membuat objek `TabelKandidat`, `ViewKandidat`, dan `PresenterKandidat`, serta objek `TabelLowongan`, `ViewLowongan`, dan `PresenterLowongan`.
4. **Routing halaman:** Parameter GET `screen` menentukan halaman yang ditampilkan. Nilai default menampilkan daftar Kandidat. Nilai `lowongan` menampilkan daftar Lowongan.
5. **Read:** Presenter meminta data kepada Model. Model menjalankan query SELECT dan mengubah baris database menjadi objek Entity. Presenter kemudian menyusun baris tabel dan mengirimkan HTML siap tampil ke View untuk mengganti placeholder template.
6. **Create:** Pengguna mengisi form dan mengirim data menggunakan metode POST. `index.php` membaca nilai `action`, lalu memanggil method tambah pada Presenter. Presenter meneruskan data ke Model untuk menjalankan query INSERT, kemudian melakukan redirect ke halaman daftar modul terkait.
7. **Update:** Pengguna memilih data dan membuka form edit. Presenter meminta data berdasarkan ID melalui Model, menyiapkan nilai awal form, lalu View menampilkan form dengan data tersebut. Setelah form dikirim, Model menjalankan query UPDATE berdasarkan ID.
8. **Delete:** Pengguna menekan tombol Hapus. Form mengirim ID melalui metode POST, `index.php` meneruskan request ke Presenter, lalu Model menjalankan query DELETE berdasarkan ID.
9. **Navigasi modul:** Pengguna dapat berpindah dari halaman Kandidat ke Lowongan melalui tautan **Lowongan**, dan kembali ke halaman Kandidat melalui tautan **Kandidat**.

## Fitur Program

### A. Manajemen Kandidat

1. **Read:** Menampilkan daftar kandidat beserta nama, posisi yang dilamar, domisili, skor tes, dan pengalaman kerja.
2. **Create:** Menambahkan data kandidat melalui form yang berisi Nama Kandidat, Posisi Dilamar, Domisili, Skor Tes, dan Pengalaman Kerja.
3. **Update:** Mengubah data kandidat berdasarkan ID. Form edit menampilkan data sebelumnya sebagai nilai awal.
4. **Delete:** Menghapus data kandidat berdasarkan ID melalui tombol Hapus.

### B. Manajemen Lowongan

1. **Read:** Menampilkan daftar lowongan beserta posisi, departemen, deskripsi, kualifikasi, status, dan tanggal tutup.
2. **Create:** Menambahkan lowongan melalui form yang berisi Posisi, Departemen, Deskripsi Pekerjaan, Kualifikasi, Status, dan Tanggal Tutup.
3. **Update:** Mengubah informasi lowongan berdasarkan `lowonganId`. Form edit menampilkan data sebelumnya sebagai nilai awal.
4. **Delete:** Menghapus data lowongan berdasarkan `lowonganId` melalui tombol Hapus.
5. **Navigasi:** Tautan **Kandidat** pada halaman Lowongan mengarahkan pengguna kembali ke daftar Kandidat.

## Urutan Data dan Tampilan

Query untuk menampilkan daftar Kandidat menggunakan `ORDER BY skorTes DESC, id ASC`. Dengan demikian, kandidat ditampilkan berdasarkan skor tes tertinggi terlebih dahulu. Jika terdapat skor yang sama, data dengan ID lebih kecil ditampilkan lebih dahulu.

Query untuk menampilkan daftar Lowongan menggunakan `ORDER BY tanggalTutup ASC, lowonganId DESC`. Dengan demikian, lowongan ditampilkan berdasarkan tanggal penutupan paling awal. Jika tanggal penutupan sama, data dengan ID lebih besar ditampilkan lebih dahulu.

View tidak melakukan pengurutan, looping, maupun penghitungan total data. Data yang sudah disiapkan oleh Presenter dimasukkan ke template melalui placeholder.

## Cara Menjalankan Program

1. Salin atau extract folder `MPV_Kandidat` ke dalam direktori `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. **Untuk database baru:** import file `mvp_db.sql`. File tersebut membuat database `mvp_kandidat_db`, tabel `kandidat`, data contoh Kandidat, dan tabel `lowongan`.
5. **Jika database Kandidat dari praktikum sebelumnya sudah tersedia:** jangan import ulang seluruh `mvp_db.sql` karena file tersebut juga memasukkan data contoh Kandidat dengan ID tertentu. Pilih database `mvp_kandidat_db` di phpMyAdmin, kemudian jalankan/import file `create_lowongan_table.sql` untuk membuat tabel Lowongan saja.
6. Pastikan konfigurasi koneksi di `index.php` sesuai dengan konfigurasi MySQL lokal. Konfigurasi bawaan project menggunakan host `localhost`, username `root`, dan password kosong.
7. Buka `http://localhost/MPV_Kandidat` melalui browser.

## Struktur Direktori

```text
MPV_Kandidat/
├── index.php
├── README.md
├── mvp_db.sql
├── create_lowongan_table.sql
├── dokumentasi/
│   ├── .gitkeep
│   ├── kandidat-interface.png
│   ├── kandidat-create.png
│   ├── kandidat-edit.png
│   ├── kandidat-result.png
│   ├── lowongan-interface.png
│   ├── lowongan-create.png
│   ├── lowongan-edit.png
│   ├── lowongan-result.png
│   ├── kandidat-delete.png
│   └── lowongan-delete.png
├── models/
│   ├── DB.php
│   ├── Kandidat.php
│   ├── lowongan.php
│   ├── KontrakModel.php
│   ├── KontrakModelLowongan.php
│   ├── TabelKandidat.php
│   └── TabelLowongan.php
├── presenters/
│   ├── KontrakPresenter.php
│   ├── KontrakPresenterLowongan.php
│   ├── PresenterKandidat.php
│   └── PresenterLowongan.php
├── views/
│   ├── KontrakView.php
│   ├── KontrakViewLowongan.php
│   ├── ViewKandidat.php
│   └── ViewLowongan.php
└── template/
    ├── form.html
    ├── skin.html
    ├── lowongan_form.html
    └── lowongan_skin.html
```

## Dokumentasi

Screenshot program disimpan di dalam folder `dokumentasi/` pada root project. Gunakan nama file sesuai referensi di bawah agar gambar dapat ditampilkan langsung pada README setelah screenshot dimasukkan ke folder tersebut.

**1. Tampilan utama halaman Kandidat**

![Tampilan utama halaman Kandidat](dokumentasi/kandidat-interface.png)

**2. Form tambah Kandidat**

![Form tambah Kandidat](dokumentasi/kandidat-create.png)

**3. Form ubah Kandidat**

![Form ubah Kandidat](dokumentasi/kandidat-edit.png)

**4. Hasil pengelolaan data Kandidat**

![Hasil pengelolaan data Kandidat](dokumentasi/kandidat-result.png)

**5. Tampilan utama halaman Lowongan**

![Tampilan utama halaman Lowongan](dokumentasi/lowongan-interface.png)

**6. Form tambah Lowongan**

![Form tambah Lowongan](dokumentasi/lowongan-create.png)

**7. Form ubah Lowongan**

![Form ubah Lowongan](dokumentasi/lowongan-edit.png)

**8. Hasil pengelolaan data Lowongan**

![Hasil pengelolaan data Lowongan](dokumentasi/lowongan-result.png)

**9. Contoh penerapan Delete pada Kandidat**

![Delete Kandidat](dokumentasi/kandidat-delete.png)

**10. Contoh penerapan Delete pada Lowongan**

![Delete Lowongan](dokumentasi/lowongan-delete.png)
