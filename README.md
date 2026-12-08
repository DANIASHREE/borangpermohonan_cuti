# BORANG PERMOHONAN

## Pengenalan
Projek ini merupakan sistem Borang Permohonan yang dibangunkan menggunakan PHP dan Bootstrap. Sistem ini membolehkan pengguna mengisi, menyimpan, melihat dan mengemaskini maklumat permohonan.

## Objektif
- Membina borang permohonan menggunakan PHP.
- Menggunakan Bootstrap untuk paparan antaramuka.
- Menyimpan data menggunakan Session, Cookies dan MySQL.
- Menggunakan kaedah INSERT dan UPDATE untuk pengurusan data.
- Melaksanakan pengesahan input menggunakan PHP tanpa JavaScript.

## Teknologi yang Digunakan
- PHP
- Bootstrap 5
- MySQL
- phpMyAdmin
- Laragon

## Struktur Fail
```text
borangpermohonan/
│
├── index.php
├── proses.php
└── README.md
```

## Fungsi Sistem

### 1. Session
Menyimpan data sementara sepanjang sesi pengguna.

### 2. Cookies
Menyimpan data dalam browser selama 2 minit.

### 3. MySQL
Menyimpan data secara kekal dalam database.

### 4. Submit
Menghantar maklumat borang untuk diproses dan disimpan.

### 5. Pengesahan Borang
Memastikan semua maklumat wajib diisi dengan betul menggunakan PHP.

### 6. INSERT dan UPDATE
- INSERT digunakan apabila data pertama kali disimpan.
- UPDATE digunakan apabila pengguna mengemaskini data sedia ada.

## Database
Nama database: `borangpermohonan`

Nama table: `permohonan`

## Cara Menjalankan Projek
1. Install dan buka Laragon.
2. Klik Start All.
3. Letakkan folder projek dalam `C:\laragon\www`.
4. Cipta database bernama `borangpermohonan` melalui phpMyAdmin.
5. Cipta table `permohonan` menggunakan SQL yang disediakan.
6. Buka browser.
7. Masukkan URL berikut:

`http://localhost/borangpermohonan/`

## Maklumat Projek
**Nama Projek:** Borang Permohonan

**Fasa:** Fasa 1

**Kursus:** DFP40443

**Commit Message:** Siap FASA 1