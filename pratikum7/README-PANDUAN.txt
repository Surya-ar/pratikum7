TECHSTORE - PRAKTIKUM PERTEMUAN 7
Aplikasi sederhana penjualan/pergudangan produk elektronik menggunakan PHP, MySQL, dan PDO.

FITUR
1. Menampilkan daftar produk dari database.
2. Menampilkan jumlah jenis produk dan total stok.
3. Menambahkan produk melalui form.
4. Validasi input sederhana.
5. Menggunakan PDO prepared statement untuk INSERT.
6. Menggunakan htmlspecialchars melalui fungsi e() saat menampilkan data.

CARA MENJALANKAN
1. Ekstrak folder TechStore_Pertemuan_7 ke:
   C:\xampp\htdocs\
2. Buka XAMPP Control Panel.
3. Jalankan Apache dan MySQL.
4. Buka http://localhost/phpmyadmin
5. Pilih tab Import, pilih file database.sql dari folder proyek, lalu klik Import/Go.
6. Pastikan database bernama techstore berhasil dibuat.
7. Buka browser:
   http://localhost/TechStore_Pertemuan_7/
8. Klik Tambah Produk untuk menguji form.

STRUKTUR FILE
TechStore_Pertemuan_7/
  assets/style.css   - tampilan aplikasi
  database.sql      - database, tabel, dan data contoh
  koneksi.php       - koneksi PHP PDO ke MySQL
  fungsi.php        - fungsi escape HTML dan format rupiah
  index.php         - halaman daftar produk (SELECT, fetchAll, foreach)
  tambah.php        - form tambah produk (POST, validasi, INSERT)
  README-PANDUAN.txt

CATATAN
- Konfigurasi bawaan memakai user MySQL root tanpa password, sesuai instalasi XAMPP standar.
- Jika akun MySQL kamu memakai password, ubah variabel $password di koneksi.php.
- Praktikum ini berfokus pada daftar dan tambah data sesuai materi Pertemuan 7.
- Fitur edit, hapus, dan pencarian dapat dikembangkan pada pertemuan berikutnya.
