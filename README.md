# Aplikasi Peminjaman Buku SMA

Aplikasi perpustakaan digital untuk SMA yang memudahkan siswa dan admin dalam melakukan peminjaman dan pendataan buku.

## Fitur

### Fitur Admin
- **Login Admin**: Autentikasi admin dengan username dan password
- **Dashboard**: Statistik perpustakaan (total buku, anggota, transaksi aktif, terlambat)
- **Kelola Buku**: CRUD (Create, Read, Update, Delete) data buku
- **Kelola Anggota**: CRUD data anggota/siswa
- **Kelola Transaksi**: Kelola transaksi peminjaman dan pengembalian buku
- **Pencarian**: Pencarian buku dan anggota berdasarkan kriteria tertentu

### Fitur Siswa/Anggota
- **Login Siswa**: Autentikasi siswa dengan username dan password
- **Registrasi**: Pendaftaran anggota baru
- **Dashboard**: Informasi peminjaman dan statistik personal
- **Pinjam Buku**: Melihat katalog buku dan melakukan peminjaman
- **Kembalikan Buku**: Melihat buku yang dipinjam dan melakukan pengembalian
- **Pencarian Buku**: Mencari buku berdasarkan judul, pengarang, penerbit, atau kategori

## Teknologi
- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5, jQuery, DataTables
- **Database**: MySQL
- **Authentication**: Laravel Multi-Auth (Admin & Member)

## Instalasi

1. Clone repository
```bash
git clone <repository-url>
cd aplikasi-peminjaman-buku-sma
```

2. Install dependencies
```bash
composer install
npm install
```

3. Konfigurasi environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Konfigurasi database di `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan_sma
DB_USERNAME=root
DB_PASSWORD=
```

5. Jalankan migration dan seeder
```bash
php artisan migrate
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=MemberSeeder
php artisan db:seed --class=BookSeeder
```

6. Jalankan server
```bash
php artisan serve
npm run dev
```

## Akun Default

### Admin
- Username: `admin`
- Password: `admin123`

### Siswa/Anggota
- Username: `ahmad`
- Password: `123456`

- Username: `siti`
- Password: `123456`

- Username: `budi`
- Password: `123456`

## Struktur Database

### Tabel Books
- `kode_buku`: Kode unik buku
- `judul`: Judul buku
- `pengarang`: Nama pengarang
- `penerbit`: Nama penerbit
- `tahun_terbit`: Tahun terbit
- `isbn`: ISBN buku
- `deskripsi`: Deskripsi buku
- `stok`: Jumlah stok buku
- `kategori`: Kategori buku
- `lokasi_rak`: Lokasi rak penyimpanan
- `status`: Status buku (tersedia, dipinjam, rusak, hilang)

### Tabel Members
- `nisn`: NISN siswa
- `nama_lengkap`: Nama lengkap
- `username`: Username login
- `password`: Password terenkripsi
- `jenis_kelamin`: L/P
- `kelas`: Kelas siswa
- `jurusan`: Jurusan
- `no_telepon`: Nomor telepon
- `email`: Email
- `alamat`: Alamat
- `status`: Status anggota (aktif, tidak_aktif)
- `tanggal_lahir`: Tanggal lahir

### Tabel Transactions
- `kode_transaksi`: Kode unik transaksi
- `member_id`: Foreign key ke tabel members
- `book_id`: Foreign key ke tabel books
- `tanggal_pinjam`: Tanggal peminjaman
- `tanggal_kembali`: Tanggal pengembalian
- `batas_pengembalian`: Batas pengembalian (7 hari)
- `status`: Status transaksi (dipinjam, dikembalikan, terlambat)
- `denda`: Jumlah denda keterlambatan (Rp 1000/hari)

### Tabel Admins
- `nama_lengkap`: Nama lengkap admin
- `username`: Username login
- `password`: Password terenkripsi
- `email`: Email admin
- `no_telepon`: Nomor telepon
- `role`: Role admin (admin, super_admin)
- `status`: Status admin (aktif, tidak_aktif)

## Aturan Peminjaman
- Maksimal peminjaman: 3 buku per siswa
- Lama peminjaman: 7 hari
- Denda keterlambatan: Rp 1.000 per hari
- Siswa tidak bisa meminjam jika memiliki buku terlambat

## Screenshots

### Login Page
- Halaman login dengan pilihan jenis user (Admin/Siswa)
- Form registrasi untuk siswa baru

### Admin Dashboard
- Statistik perpustakaan
- Menu cepat untuk akses fitur
- Sidebar navigasi lengkap

### Member Dashboard
- Informasi peminjaman personal
- Daftar buku yang sedang dipinjam
- Menu pinjam dan kembalikan buku

## Kontributor
- Developer: [Nama Developer]
- Project: UKK Aplikasi Peminjaman Buku SMA

## Lisensi
MIT License
