# Sistem Layanan BK Digital

Aplikasi web PHP + MySQL dengan dua jenis akun: **Siswa** dan **Guru BK**. Antarmuka dibuat responsif dengan inspirasi susunan dashboard pada storyboard SRS (mood tracker, kartu sesi, layanan cepat, dan navigasi bawah). Prototype Figma menjadi referensi visual; karena file desain `.fig`/ekspor frame tidak disertakan, detail visual akhir perlu dicocokkan kembali saat dibandingkan langsung di Figma.

## Fitur Siswa
- Login dan dashboard siswa.
- Mood Tracker harian (Senang, Tenang, Cemas, Sedih, Kesal).
- Direktori Guru BK.
- Pengajuan janji temu (tatap muka, video call, obrolan) dengan kode booking.
- Riwayat dan status pengajuan.
- Chat privat dengan Guru BK.
- Curhat anonim dengan kode laporan.
- Profil dan notifikasi.

## Fitur Guru BK
- Login dan dashboard operasional.
- Melihat dan memproses pengajuan jadwal (setujui, tolak, jadwalkan ulang, selesai).
- Chat dengan siswa.
- Mengelola rekam jejak/catatan kasus (tambah, tampil, ubah, hapus).
- Melihat data siswa dan notifikasi.

## Persyaratan
- XAMPP (Apache dan MySQL) atau server PHP 8.0+ dengan PDO MySQL.
- Browser modern.

## Instalasi di XAMPP
1. Ekstrak folder `bk_digital` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih **Import**, lalu impor file `sql/database.sql`.
5. Buka `http://localhost/bk_digital/setup_demo.php` satu kali untuk membuat akun contoh.
6. Setelah pesan berhasil muncul, **hapus `setup_demo.php`** dari folder project.
7. Buka `http://localhost/bk_digital/login.php`.

## Akun Demo
| Peran | Username | Password |
|---|---|---|
| Siswa | `nofa` | `123456` |
| Guru BK | `ratna` | `123456` |
| Guru BK | `andi` | `123456` |

Ganti kata sandi akun demo sebelum digunakan dengan data sungguhan. Akun dan data contoh hanya untuk demonstrasi.

## Konfigurasi database
Pengaturan koneksi ada di `config/database.php`. Default XAMPP: host `localhost`, database `bk_digital`, user `root`, password kosong.

## Struktur folder
```text
bk_digital/
├── assets/       # CSS dan JavaScript
├── config/       # Koneksi database
├── includes/     # Fungsi umum dan layout
├── sql/          # Skema database
├── index.php     # Dashboard dan halaman fitur berbasis role
├── login.php
├── logout.php
└── setup_demo.php # Seeder akun demo (hapus setelah digunakan)
```

## Catatan implementasi dan keamanan
- Query database menggunakan PDO prepared statements.
- Password disimpan menggunakan `password_hash()` dan diverifikasi dengan `password_verify()`.
- Hak akses halaman dipisahkan berdasarkan role Siswa/Guru BK.
- Curhat anonim menyembunyikan nama/NISN pada tampilan laporan, tetapi identitas tetap ditautkan secara internal agar laporan dapat ditindaklanjuti. Akses database dan server tetap harus dibatasi.
- Chat diperbarui saat halaman dibuka/di-refresh; implementasi ini belum memakai WebSocket untuk real-time push.
- Untuk penggunaan sekolah sebenarnya, aktifkan HTTPS, ganti password demo, tambahkan perlindungan CSRF, audit akses catatan konseling, dan kebijakan retensi data.
