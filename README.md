<img width="1351" height="635" alt="TAMPILAN" src="https://github.com/user-attachments/assets/40f6c632-d223-4e04-922c-c4c61e38b10d" />

# SPK COPRAS – Vendor Selection System

Aplikasi **Sistem Pendukung Keputusan (SPK)** berbasis **Laravel 10** yang digunakan untuk membantu pemilihan vendor proyek konstruksi menggunakan metode **COPRAS (Complex Proportional Assessment)**.  
Aplikasi ini mendukung input manual maupun import data dari Excel, melakukan perhitungan otomatis, menampilkan hasil ranking, serta dapat dijalankan sebagai aplikasi desktop (.exe) tanpa database.

---

## 🎯 Tujuan Aplikasi

Aplikasi ini dibuat untuk:
- Membantu pengambilan keputusan secara objektif
- Mengurangi subjektivitas dalam pemilihan vendor
- Menghasilkan peringkat vendor secara otomatis
- Menyediakan transparansi proses perhitungan
- Mempermudah analisis melalui visualisasi grafik

---

## ✨ Fitur Utama

- Input vendor dinamis (tambah & hapus vendor)
- Import data dari Excel
- Auto-fill data dari Excel
- Perhitungan otomatis metode COPRAS
- Ranking vendor otomatis
- Grafik visualisasi hasil
- Detail proses perhitungan (step-by-step)
- Halaman teori COPRAS
- Tanpa database
- Bisa dijadikan aplikasi desktop (.exe)

---

## 🧮 Metode COPRAS

COPRAS (Complex Proportional Assessment) adalah metode pengambilan keputusan multikriteria yang digunakan untuk menentukan alternatif terbaik berdasarkan bobot kriteria dan nilai tiap alternatif.

### Rumus yang digunakan:

**Skor Dasar:**
Skor = (Biaya × Bobot) + (Kualitas × Bobot) + (Waktu × Bobot) + (Reputasi × Bobot)

**Skor Akhir:**
Skor Akhir = Skor Dasar × Faktor Kompleksitas


---

## 🛠️ Teknologi yang Digunakan

- Laravel 10
- PHP 8+
- Bootstrap 5
- Chart.js
- Laravel Excel (maatwebsite/excel)
- PHP Desktop (untuk versi .exe)

---

## 📁 Struktur Folder Utama

app/

├── Http/Controllers/CoprasController.php

└── Imports/VendorImport.php

resources/views/

├── layout.blade.php

├── input.blade.php

├── result.blade.php

├── process.blade.php

└── about.blade.php

routes/web.php


---

## 📥 Format File Excel

Header wajib (huruf kecil, tanpa spasi):

| kode | nama_vendor | biaya | kualitas | waktu | reputasi | kompleksitas |

|------|-------------|--------|----------|--------|-----------|---------------|


Contoh isi:


| V001 | Vendor A | 7 | 8 | 6 | 9 | 1.0 |

| V002 | Vendor B | 9 | 9 | 9 | 9 | 1.2 |

| V003 | Vendor C | 6 | 8 | 7 | 8 | 1.0 |

---

## ▶️ Cara Menjalankan Aplikasi (Web)

1. Clone repository:
   ```bash
   git clone https://github.com/USERNAME/spk-copras-laravel.git
2. Masuk ke folder project:
    ```bash
    cd spk-copras-laravel
3. Install dependency:
    ```bash
    composer install
4. Jalankan server:
    ```bash
    php artisan serve
5. Buka browser:
    http://127.0.0.1:8000
    
## Author
Desmala

