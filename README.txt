Perpustakaan SMP - Prototype PHP + MySQL (Revisi)

Perubahan:
- Tidak ada tabel users, diganti tabel terpisah: admin, kepsek, members.
- Login membaca username/password dari tabel sesuai peran.
- Dashboard admin bisa menambah member lengkap (nama, username, password, kode, dll).
- Halaman daftar buku (index.php) ada fitur pencarian.
- Input password di form login punya tombol visible/unvisible.

Cara menjalankan:
1. Import file database.sql ke MySQL (phpMyAdmin atau CLI).
2. Salin semua file ini ke folder web server lokal (misal: htdocs/perpustakaan-smp-revisi).
3. Sesuaikan config.php jika user/password MySQL berbeda.
4. Akses di browser: http://localhost/perpustakaan-smp-revisi/index.php

Akun contoh:
- Admin  : admin / admin123
- Member : budi / member123
- Kepsek : kepsek / kepsek123
