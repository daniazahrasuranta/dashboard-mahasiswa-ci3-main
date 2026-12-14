# Panduan Login dan Session Mahasiswa (CI3)

## Menjalankan aplikasi
1. Ekstrak folder project ke folder web server (misalnya `htdocs`).
2. Jalankan Apache pada XAMPP.
3. Buka `http://localhost/nama-folder-project/index.php/login`.

Jika project dijalankan menggunakan PHP built-in server pada port 3000, arahkan document root ke folder project dan buka `http://localhost:3000/login`.

## Akun demo
- NIM: `20230001`
- Password: `123456`

Akun demo saat ini divalidasi langsung pada `application/controllers/Auth.php`, bukan melalui database.

## Alur pengujian
1. Buka halaman login dan masukkan akun demo.
2. Dashboard menampilkan nama dan status dari session.
3. Buka menu KRS, Nilai, dan Jadwal. Session tetap aktif sehingga tidak diminta login ulang.
4. Klik Logout. Controller menjalankan `$this->session->sess_destroy()`.
5. Coba buka `/dashboard`, `/krs`, `/nilai`, atau `/jadwal` setelah logout. Pengguna akan diarahkan kembali ke login.

## File utama
- `application/controllers/Auth.php`: login dan logout.
- `application/controllers/Dashboard.php`: dashboard dengan pemeriksaan session.
- `application/controllers/Akademik.php`: halaman KRS, Nilai, dan Jadwal dengan pemeriksaan session.
- `application/config/routes.php`: route login, logout, dashboard, dan halaman akademik.
- `application/config/autoload.php`: session dan helper URL dimuat otomatis.

Catatan: KRS, Nilai, dan Jadwal berisi data contoh untuk demonstrasi perpindahan halaman/session. Data mahasiswa dashboard yang sudah ada pada project tetap merupakan data dummy.
