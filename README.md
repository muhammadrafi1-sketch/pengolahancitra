# Identifikasi Daun Katuk & Kelor

Aplikasi web untuk identifikasi perbedaan visual daun katuk dan daun kelor berdasarkan ekstraksi ciri warna (RGB/HSV).

## Spesifikasi

- **Editor:** Visual Studio Code
- **Local Server:** Laragon
- **Database:** MySQL (localhost:3306, root, password kosong)
- **Bahasa:** PHP + HTML/CSS/JS

## Struktur File

```
pengolahancitra/
├── database.sql    # Schema database
├── config.php      # Koneksi MySQL
├── process.php     # Ekstraksi warna & klasifikasi
├── index.php       # Halaman utama (upload & hasil)
├── admin.php       # Kelola threshold warna
├── riwayat.php     # Lihat riwayat analisis
├── style.css       # Styling UI
└── uploads/        # Folder upload gambar
```

## Instalasi

1. Import `database.sql` ke phpMyAdmin
2. Buat folder `uploads` (atau biarkan otomatis dibuat)
3. Jalankan Laragon, akses folder di browser

## Cara Pakai

1. Buka `index.php` di browser
2. Upload foto daun (katuk/kelor) -支持 drag & drop
3. Klik "Analisis Warna"
4. Lihat hasil identifikasi dan nilai RGB/HSV
5. Akses `admin.php` untuk ubah threshold
6. Akses `riwayat.php` untuk lihat histori

## Tips Foto

- Gunakan latar belakang putih polos
- Pastikan pencahayaan均匀 (tidak terlalu terang/gelap)
- Foto dekat (± 30cm) agar daun terlihat jelas
- Format: JPG, PNG, GIF, WebP (max 5MB)

## Pengembangan Threshold

1. Siapkan 10-20 foto masing-masing daun (katuk & kelor)
2. Upload dan catat nilai rata-rata Green (G) dan Value (V)
3. Update threshold di `admin.php`
4.Contoh:
   - Katuk: G ≈ 130, V ≈ 51 (lebih gelap)
   - Kelor: G ≈ 165, V ≈ 65 (lebih terang)