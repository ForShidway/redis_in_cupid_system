# Cupid Relationship Analytics & Prediction System

## 1. Gambaran Sistem

Sistem ini adalah aplikasi web berbasis **Laravel + MySQL** yang
digunakan untuk menganalisis data pasangan (dataset CUPID), melakukan
pencarian, analitik, dan prediksi menggunakan model Machine Learning.

Tahap pengembangan dilakukan dalam dua fase:

1.  **Versi 1 (Tanpa Redis)**: seluruh data dibaca langsung dari MySQL.
2.  **Versi 2 (Dengan Redis)**: Redis digunakan sebagai cache agar
    proses lebih cepat.

## 2. Tujuan

-   Mengelola dataset CUPID.
-   Menampilkan analitik.
-   Mencari pasangan berdasarkan filter.
-   Memprediksi tingkat kecocokan dan estimasi lama hubungan.
-   Membandingkan performa sebelum dan sesudah Redis.

## 3. Dataset

Dataset berisi sekitar 100.000 baris. Setiap baris merepresentasikan
**satu pasangan**.

Input utama: - Person A (umur, pendidikan, lokasi, karier, kepribadian,
love language, dll.) - Person B (atribut yang sama)

Target: - compatibility_score - compatible -
relationship_longevity_months

## 4. Teknologi

### Backend

-   Laravel 12
-   PHP 8.3

### Database

-   MySQL 8

### Machine Learning

-   Python
-   scikit-learn
-   FastAPI

### Frontend

-   Blade
-   Bootstrap 5
-   Chart.js

### Cache (Tahap 2)

-   Redis
-   Redis Insight

## 5. Fitur Sistem

### Admin

-   Login
-   Dashboard
-   Import Dataset
-   Browse Data
-   Search & Filter
-   Detail Pair
-   Analytics
-   Prediction
-   Benchmark

### Dashboard

-   Total pasangan
-   Compatible
-   Not Compatible
-   Rata-rata compatibility
-   Rata-rata lama hubungan
-   Distribusi pendidikan
-   Distribusi pekerjaan
-   Distribusi love language

### Search

Filter berdasarkan atribut Person A dan Person B.

### Detail Pair

Menampilkan seluruh atribut pasangan.

### Prediction

Input atribut pasangan lalu sistem memprediksi: - Compatibility Score -
Compatible (Ya/Tidak) - Estimasi lama hubungan.

## 6. Arsitektur

Versi 1:

User -\> Laravel -\> MySQL

Versi 2:

User -\> Laravel -\> Redis -\> MySQL

Jika cache tersedia maka Laravel mengambil data dari Redis.

## 7. Tahapan Pengembangan

### Fase 1

-   Analisis dataset
-   Desain database
-   ERD
-   Wireframe

### Fase 2 (Tanpa Redis)

-   Setup Laravel
-   Setup MySQL
-   Import dataset
-   Login
-   Dashboard
-   Browse
-   Search
-   Detail
-   Analytics
-   Machine Learning
-   Benchmark awal

### Fase 3 (Dengan Redis)

-   Install Redis
-   Konfigurasi Laravel
-   Cache Dashboard
-   Cache Search
-   Cache Detail
-   Cache Prediction
-   Redis Monitor
-   Benchmark akhir

## 8. Pengujian

Bandingkan: - Response Time - Query Database - CPU - Memory - Cache
Hit - Cache Miss

## 9. Target Akhir

Menghasilkan aplikasi yang dapat menunjukkan peningkatan performa
setelah implementasi Redis tanpa mengubah logika bisnis aplikasi.
