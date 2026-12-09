# TP10

## Janji

Saya Jillena Surbakti dengan NIM 2501485 mengerjakan Tugas Praktikum 10 pada Mata Kuliah Desain dan Pemrograman Berorientasi Objek (DPBO) untuk keberkahan-Nya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

# TP10 DPBO - Ruang Baca

Aplikasi administrasi perpustakaan sederhana dengan PHP Native dan arsitektur Model-View-ViewModel (MVVM). Aplikasi ini mengelola anggota, koleksi buku, transaksi peminjaman, dan detail buku dalam transaksi.

## Fitur

- CRUD untuk empat tabel: anggota, buku, peminjaman, dan detail peminjaman.
- Relasi anggota ke peminjaman, serta peminjaman dan buku ke detail peminjaman.
- Pilihan anggota, transaksi, dan buku diambil dari database.
- PDO prepared statements untuk query database.
- Sanitasi output dengan `htmlspecialchars()`.
- Template View berupa file HTML murni di `project/Views/`.
- Tampilan responsif.

## Struktur Folder

```text
project/
|-- assets/style.css
|-- config/Database.php
|-- database/perpustakaan.sql
|-- Models/PerpustakaanModel.php
|-- ViewModels/PerpustakaanViewModel.php
|-- Views/                  # Template HTML murni
`-- index.php
dokumentasi/                 # Simpan screenshot atau screen recording di sini
README.md
```

## Relasi Database

- `peminjaman.id_anggota` mengacu ke `anggota.id_anggota`.
- `detail_peminjaman.id_peminjaman` mengacu ke `peminjaman.id_peminjaman`.
- `detail_peminjaman.id_buku` mengacu ke `buku.id_buku`.

Foreign key menggunakan `ON DELETE RESTRICT`. Hapus atau ubah data transaksi terkait sebelum menghapus data induk yang masih dipakai.

## Arsitektur MVVM

- **Model** mengatur tabel dan query PDO di `project/Models/PerpustakaanModel.php`.
- **ViewModel** mengambil data, memvalidasi input, membentuk pilihan relasi, menyanitasi nilai, serta mengikat placeholder dengan `file_get_contents()` dan `str_replace()` di `project/ViewModels/PerpustakaanViewModel.php`.
- **View** hanya berisi HTML dan placeholder `{{...}}` di `project/Views/*.html`; tidak ada tag PHP di template.
- **index.php** menjadi entry point dan router yang meneruskan request ke Model dan ViewModel.

## Dokumentasi
