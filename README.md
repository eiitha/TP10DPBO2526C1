# TP10

## Janji

Saya Jillena Surbakti dengan NIM 2501485 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## 1. Tema

**Ruang Baca** adalah aplikasi administrasi perpustakaan sederhana. Aplikasi ini mengelola data anggota, koleksi buku, transaksi peminjaman, dan buku-buku yang tercatat di setiap transaksi.

## 2. Desain Database (`project/database/perpustakaan.sql`)

| Tabel | Kolom utama | Keterangan |
|---|---|---|
| `anggota` | `id_anggota` (PK), `nama`, `email`, `telepon`, `tanggal_daftar` | Data anggota perpustakaan |
| `buku` | `id_buku` (PK), `judul`, `penulis`, `kategori`, `tahun_terbit`, `stok` | Katalog koleksi buku |
| `peminjaman` | `id_peminjaman` (PK), `id_anggota` (FK), `tanggal_pinjam`, `tanggal_jatuh_tempo`, `status` | Transaksi peminjaman oleh anggota |
| `detail_peminjaman` | `id_detail` (PK), `id_peminjaman` (FK), `id_buku` (FK), `jumlah`, `denda` | Buku dan jumlahnya pada suatu transaksi |

Relasi database:

- `anggota 1 - N peminjaman`
- `peminjaman 1 - N detail_peminjaman`
- `buku 1 - N detail_peminjaman`

Semua relasi menggunakan foreign key dengan `ON DELETE RESTRICT`. Data induk yang masih digunakan transaksi tidak dapat dihapus sebelum data terkait dihapus.

## 3. Struktur Folder

```text
project/
|-- assets/style.css
|-- config/Database.php
|-- database/perpustakaan.sql
|-- Models/PerpustakaanModel.php
|-- ViewModels/PerpustakaanViewModel.php
|-- Views/                   # Template HTML murni, tanpa tag PHP
`-- index.php                # Entry point dan router
dokumentasi/                 # Simpan screenshot atau screen recording
README.md
```

## 4. Alur MVVM

1. Browser membuka `index.php?entity=anggota` atau memilih bagian lain dari navigasi.
2. `index.php` bertindak sebagai router dan membuat Model serta ViewModel.
3. ViewModel meminta data melalui Model. Model menjalankan query database menggunakan PDO prepared statements.
4. ViewModel menyiapkan data tabel, pilihan relasi, dan formulir. Nilai yang ditampilkan disanitasi memakai `htmlspecialchars()`.
5. ViewModel membaca template menggunakan `file_get_contents()` dan mengikat placeholder `{{...}}` dengan `str_replace()`.
6. File `Views/*.html` hanya berisi HTML dan placeholder, tanpa tag PHP.
7. Operasi tambah, ubah, dan hapus dikirim menggunakan POST. Setelah berhasil, aplikasi mengarahkan kembali ke halaman entitas dengan pesan hasil operasi.

## 5. Fitur CRUD

| Entitas | Create | Read | Update | Delete |
|---|---:|---:|---:|---:|
| Anggota | Ya | Ya | Ya | Ya |
| Buku | Ya | Ya | Ya | Ya |
| Peminjaman | Ya | Ya | Ya | Ya |
| Detail peminjaman | Ya | Ya | Ya | Ya |

Form peminjaman menyediakan pilihan anggota dari database. Form detail peminjaman menyediakan pilihan transaksi dan buku dari database. Validasi memeriksa kolom wajib, nilai angka, pilihan status, dan keberadaan data relasi.

## 6. Cara Menjalankan

### Menggunakan XAMPP

1. Salin folder tugas ke `C:\xampp\htdocs\`, misalnya menjadi `C:\xampp\htdocs\TP10DPBO2526C1\`.
2. Buka XAMPP Control Panel, lalu nyalakan Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`, pilih **Import**, lalu pilih `project/database/perpustakaan.sql`.
4. Buka `http://localhost/TP10DPBO2526C1/project/` di browser. Sesuaikan URL jika nama folder berbeda.

Konfigurasi database bawaan menggunakan host `127.0.0.1`, database `perpus_mvvm`, user `root`, dan password kosong. Jika konfigurasi MySQL berbeda, atur environment variable `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.

### Menggunakan PHP Built-in Server

Dari folder utama tugas, jalankan:

```bash
php -S localhost:8000 -t project
```

Pastikan MySQL tetap aktif dan database sudah diimpor. Kemudian buka `http://localhost:8000`.

Jika memakai PHP dari XAMPP dan perintah `php` tidak dikenali, jalankan dari PowerShell:

```powershell
& 'C:\xampp\php\php.exe' -S localhost:8000 -t project
```

## 7. Dokumentasi

https://youtu.be/uXbG1KIbE8E?si=VR6Rp_IZwOZTFWEM


