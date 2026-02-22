# Panduan Setup Data Kelas dan Jurusan

## Problem: Dropdown Kelas dan Jurusan Kosong

Jika Anda mengalami masalah dimana dropdown **Kelas** dan **Jurusan** di form tambah siswa tidak menampilkan data, ikuti langkah berikut:

## Solusi Otomatis:

Data kelas dan jurusan akan **otomatis diinisialisasi** saat Anda membuka form tambah siswa.

### Langkah-langkah:

1. Buka URL: `http://localhost/akademik/tambahsiswa.php`
2. Form akan otomatis memuat data:
   - **Kelas**: X RPL, XI RPL, XII RPL
   - **Jurusan**: Pengembangan Perangkat Lunak dan Gim, Teknik Pengelasan, Teknik Mesin

## Solusi Manual (Jika diperlukan):

Jika ingin manual import data:

1. Buka URL: `http://localhost/akademik/import_data.php`
2. Script akan otomatis:
   - Menghapus data lama (jika ada)
   - Menambahkan data baru
   - Menampilkan verifikasi data

## Alternatif: Import Melalui phpMyAdmin

Jika file `import_data.php` tidak bekerja:

1. Buka phpMyAdmin: `http://localhost/phpmyadmin`
2. Pilih database `sekolah`
3. Buka tab "Import"
4. Pilih file `sekolah.sql` dari folder `c:\xampp\htdocs\akademik\`
5. Klik "Import"

## File-File Terkait:

- **init_data.php** - Auto-initialize data ketika halaman diakses
- **import_data.php** - Script untuk manual import/update data
- **debug_kelas_jurusan.php** - Debug script untuk cek data di database
- **sekolah.sql** - SQL dump untuk setup database
- **tambahsiswa.php** - Form tambah siswa (otomatis cek data)
- **import_data.php** - Script untuk import/update data kelas dan jurusan
- **sekolah.sql** - SQL dump untuk setup database
- **debug_kelas_jurusan.php** - Debug script untuk cek data di database
- **tambahsiswa.php** - Form tambah siswa (akan menampilkan pesan jika data kosong)
