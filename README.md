# Tugas Pertemuan 14 - Sistem Perpustakaan Laravel

## Identitas

**Nama:** Dwinta Vivian Acintya Syahda  
**NIM:** 60324053  

## Deskripsi Singkat

Project ini merupakan sistem perpustakaan berbasis Laravel. Pada pertemuan 14, saya menambahkan fitur transaksi seperti pengembalian buku, laporan transaksi, dan notifikasi buku terlambat.

## Fitur yang Dikerjakan

### 1. Pengembalian Buku
- Menambahkan tombol **Kembalikan Buku**
- Status transaksi berubah menjadi **Dikembalikan**
- Stok buku bertambah 1 setelah dikembalikan
- Denda otomatis dihitung jika terlambat

### 2. Laporan Transaksi
- Menampilkan data transaksi
- Filter berdasarkan tanggal, status, dan anggota
- Menampilkan total transaksi dan total denda
- Export laporan ke PDF

### 3. Notifikasi Terlambat
- Menampilkan card **Buku Terlambat** di dashboard
- Menampilkan daftar anggota yang terlambat
- Badge merah **Terlambat** di daftar transaksi
- Warning di detail transaksi jika buku belum dikembalikan melewati tanggal kembali

## Teknologi

- Laravel 10
- PHP
- MySQL
- Blade
- DomPDF

## Cara Menjalankan

```bash
php artisan serve
```

```bash
npm run dev
```

Buka di browser:

```text
http://localhost:8000
```

## Screenshot

### Dashboard Buku Terlambat

<img width="955" height="458" alt="dashboard-terlambat" src="https://github.com/user-attachments/assets/908185e3-4bbb-4455-8f62-fc7bc9580283" />

### Detail Pengembalian Buku

<img width="955" height="458" alt="dashboard-terlambat" src="https://github.com/user-attachments/assets/22d9b5a8-5d90-4aad-abe9-4af4ba6469ba" />

### Laporan Transaksi

<img width="960" height="459" alt="laporan-transaksi" src="https://github.com/user-attachments/assets/182aab22-68e8-41ae-82fc-2454bb16cce2" />



## Kesimpulan

Pada tugas ini, sistem perpustakaan berhasil ditambahkan fitur pengembalian buku, laporan transaksi, dan notifikasi keterlambatan.
