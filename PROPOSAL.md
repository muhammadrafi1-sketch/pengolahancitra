# PROPOSAL
## Identifikasi Perbedaan Visual Daun Katuk dan Daun Kelor Berdasarkan Ekstraksi Ciri Warna

---

## BAB I. PENDAHULUAN

### 1.1 Latar Belakang

Daun katuk (*Sauropus androgynus*) dan daun kelor (*Moringa oleifera*) merupakan dua jenis tanaman yang sering dijumpai di Indonesia dan memiliki nilai nutrisi yang tinggi. Kedua daun ini memiliki bentuk yang relatif kecil dengan warna hijau yang mirip, sehingga masyarakat awam seringkali kesulitan membedakannya secara visual jika hanya melihat sekilas.

Secara visual, daun katuk memiliki warna hijau yang cenderung lebih gelap atau memiliki corak keputihan/keperakan pada permukaannya, sedangkan daun kelor memiliki warna hijau terang yang lebih merata (solid). Perbedaan karakteristik warna ini dapat dibuktikan secara kuantitatif melalui ekstraksi nilai warna menggunakan model warna RGB (*Red, Green, Blue*) atau HSV (*Hue, Saturation, Value*).

Beberapa penelitian telah dilakukan untuk mengidentifikasi tanaman berdasarkan citra digital, namun banyak di antaranya menggunakan metode *machine learning* yang membutuhkan komputasi tinggi dan waktu pemrosesan yang lama. Identifikasi berbasis ekstraksi warna merupakan alternatif yang lebih sederhana namun tetap efektif untuk membedakan dua objek dengan karakteristik warna yang kontras.

Berdasarkan uraian di atas, penulis tertarik untuk membangun sebuah aplikasi web yang mampu mengidentifikasi perbedaan visual antara daun katuk dan daun kelor berdasarkan ekstraksi ciri warna RGB dan HSV. Aplikasi ini diharapkan dapat menjadi media pembelajaran bahwa identifikasi citra digital tidak selalu harus menggunakan *machine learning* yang rumit, karena metode ekstraksi ciri dasar sudah cukup untuk membedakan dua objek dengan karakteristik warna yang berbeda.

### 1.2 Rumusan Masalah

Berdasarkan latar belakang yang telah diuraikan, dapat dirumuskan masalah sebagai berikut:

1. Bagaimana cara membedakan daun katuk dan daun kelor secara visual berdasarkan karakteristik warna?
2. Bagaimana menerapkan ekstraksi nilai warna RGB dan HSV untuk mengidentifikasi kedua jenis daun tersebut?
3. Bagaimana membangun aplikasi web yang mampu melakukan identifikasi daun secara otomatis berdasarkan threshold warna?

### 1.3 Tujuan Penelitian

Tujuan dari penelitian ini adalah:

1. Mengidentifikasi perbedaan karakteristik warna antara daun katuk dan daun kelor melalui ekstraksi nilai RGB dan HSV.
2. Mengembangkan sistem identifikasi berbasis web yang dapat membedakan daun katuk dan daun kelor secara otomatis.
3. Menentukan threshold (nilai ambang batas) warna yang optimal untuk klasifikasi kedua jenis daun.
4. Menyediakan media pembelajaran tentang teknik identifikasi citra digital berbasis warna yang sederhana.

### 1.4 Manfaat Penelitian

Manfaat yang diharapkan dari penelitian ini adalah:

**a. Manfaat Akademis:**
- Menjadi bahan pembelajaran tentang teknik ekstraksi ciri warna pada pemrosesan citra digital
- Menunjukkan bahwa identifikasi objek tidak selalu membutuhkan *machine learning* yang kompleks

**b. Manfaat Praktis:**
- Membantu masyarakat untuk membedakan daun katuk dan daun kelor secara mudah
- Menjadi dasar untuk pengembangan aplikasi identifikasi tanaman lainnya

### 1.5 Ruang Lingkup Penelitian

Ruang lingkup penelitian ini meliputi:

**a. Batasan Sistem:**
- Aplikasi berbasis web menggunakan PHP dan MySQL
- Metode ekstraksi warna menggunakan model RGB dan HSV
- Klasifikasi menggunakan teknik *threshold matching* (pencocokan nilai ambang)
- Input: gambar daun katuk/kelor format JPG, PNG, GIF, WebP (maksimal 5MB)

**b. Batasan Data:**
- Threshold warna默认值 diperoleh dari sampel daun katuk dan kelor
- Foto daun menggunakan latar belakang putih polos untuk akurasi ekstraksi warna

**c. Batasan Fitur:**
- Upload dan analisis gambar daun
- Menampilkan nilai RGB dan HSV
- Hasil identifikasi (Katuk/Kelor) beserta tingkat kepercayaan
- Kelola threshold (admin)
- Riwayat analisis

### 1.6 Sistematika Penulisan

Proposal ini disusun dengan sistematika sebagai berikut:

- **BAB I:** Pendahuluan (Latar Belakang, Rumusan Masalah, Tujuan, Manfaat, Ruang Lingkup)
- **BAB II:** Tinjauan Pustaka (Teori Pemrosesan Citra, Model Warna RGB & HSV, Klasifikasi Berbasis Threshold)
- **BAB III:** Metodologi Penelitian (Tahapan Penelitian, Perancangan Sistem, Teknik Pengumpulan Data, Teknik Analisis Data)
- **BAB IV:** Jadwal Penelitian

---

## BAB II. TINJAUAN PUSTAKA

### 2.1 Pemrosesan Citra Digital

Pemrosesan citra digital merupakan teknik untuk memanipulasi dan menganalisis citra digital menggunakan komputer. Salah satu operasi dasar dalam pemrosesan citra adalah ekstraksi ciri (*feature extraction*) yang bertujuan untuk mendapatkan informasi penting dari citra.

### 2.2 Model Warna RGB

Model warna RGB merupakan model warna yang paling umum digunakan dalam pemrograman komputer. Model ini menyatakan warna sebagai kombinasi dari tiga komponen: *Red* (merah), *Green* (hijau), dan *Blue* (biru). Setiap komponen memiliki nilai dari 0 hingga 255.

### 2.3 Model Warna HSV

Model warna HSV merupakan representasi alternatif dari model RGB. HSV terdiri dari:
- **Hue (H):** Warna murni yang diukur dalam derajat (0°-360°)
- **Saturation (S):** Kemurnian warna (0%-100%)
- **Value (V):** Kecerahan warna (0%-100%)

### 2.4 Ekstraksi Ciri Warna

Ekstraksi ciri warna dilakukan dengan menghitung nilai rata-rata setiap komponen warna dari seluruh piksel pada objek. Proses ini meliputi:
1. Membaca file gambar
2. Mengakses setiap piksel
3. Menghitung nilai rata-rata R, G, B
4. Mengkonversi ke HSV
5. Menyimpan nilai ciri

### 2.5 Klasifikasi Berbasis Threshold

Klasifikasi berbasis threshold merupakan metode paling sederhana dalam pengenalan pola. Metode ini membandingkan nilai ciri yang diekstrak dengan nilai threshold yang telah ditentukan. Setiap kelas memiliki threshold-nya masing-masing, dan objek diklasifikasikan ke kelas dengan threshold paling близький (dekat).

---

## BAB III. METODOLOGI PENELITIAN

### 3.1 Tahapan Penelitian

Penelitian ini dilakukan melalui tahapan-tahapan sebagai berikut:

1. **Studi Literatur:** Mempelajari teori pemrosesan citra, model warna RGB/HSV, dan teknik klasifikasi.
2. **Analisis Kebutuhan:** Menentukan fitur dan kebutuhan sistem.
3. **Perancangan Sistem:** Merancang database, arsitektur aplikasi, dan antarmuka.
4. **Implementasi:** Membuat kode program untuk ekstraksi warna dan klasifikasi.
5. **Pengujian:** Menguji aplikasi dengan berbagai sampel daun.
6. **Dokumentasi:** Membuat laporan dan panduan pengguna.

### 3.2 Perancangan Sistem

**a. Arsitektur Aplikasi:**
- *Frontend:* HTML, CSS, JavaScript (antarmuka pengguna)
- *Backend:* PHP (logika pemrosesan)
- *Database:* MySQL (penyimpanan threshold dan riwayat)

**b. Diagram Alir Proses Identifikasi:**
1. User upload gambar daun
2. Sistem membaca piksel gambar
3. Hitung rata-rata RGB (abaikan background putih)
4. Konversi RGB ke HSV
5. Bandingkan dengan threshold di database
6. Tampilkan hasil klasifikasi dan nilai warna
7. Simpan ke riwayat

### 3.3 Teknik Pengumpulan Data

Data diperoleh melalui:
1. **Data Primer:** Foto daun katuk dan kelor dengan latar belakang putih
2. **Data Sekunder:** Nilai threshold dari literatur dan eksperimen

### 3.4 Teknik Analisis Data

Analisis dilakukan dengan membandingkan nilai warna RGB/HSV dari kedua jenis daun untuk menentukan threshold yang optimal.

---

## BAB IV. JADWAL PENELITIAN

| No | Kegiatan | Bulan 1 | Bulan 2 | Bulan 3 |
|----|----------|---------|---------|---------|
| 1 | Studi Literatur | ✓ | | |
| 2 | Analisis Kebutuhan | ✓ | ✓ | |
| 3 | Perancangan Sistem | | ✓ | |
| 4 | Implementasi | | ✓ | ✓ |
| 5 | Pengujian | | | ✓ |
| 6 | Dokumentasi | | | ✓ |

---

## DAFTAR PUSTAKA

1. Gonzalez, R. C., & Woods, R. E. (2018). *Digital Image Processing*. Pearson.
2. Acharya, T., & Ray, A. K. (2005). *Image Processing: Principles and Applications*. Wiley-Interscience.
3. Jain, A. K. (1989). *Fundamentals of Digital Image Processing*. Prentice Hall.

---

*Proposal ini disusun sebagai gambaran umum penelitian. Detail akan disesuaikan dengan panduan dari dosen pembimbing.*