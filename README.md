# Smart Home Alert 

## Tema Proyek Kolaboratif
**Tema:** IoT (Internet of Things) - Sistem Keamanan Rumah Cerdas

**Deskripsi Singkat:**
Proyek ini bertujuan untuk membangun platform sistem peringatan dini berbasis IoT yang membantu pengguna memantau keamanan rumah secara *real-time*. Landing page ini dirancang untuk memberikan kesan modern, aman, dan mudah digunakan oleh pengguna.

---

## Screenshot Antarmuka (UI)

Berikut adalah tampilan antarmuka dari proyek Smart Home Alert:

| Landing Page | Fitur |
| :---: | :---: |
| <img src="public/images/LandingPage.png" alt="Landing Page" width="400"/> | <img src="public/images/fitur.png" alt="Fitur" width="400"/> |

| Cara Kerja | Kontak |
| :---: | :---: |
| <img src="public/images/Cara_Kerja.png" alt="Cara Kerja" width="400"/> | <img src="public/images/Kontak.png" alt="Kontak" width="400"/> |

---

## Latar Belakang & Masalah

Pemilik rumah tidak selalu dapat memantau kondisi rumah secara langsung ketika sedang bepergian atau berada di luar. Risiko seperti kebakaran akibat kelalaian peralatan rumah tangga, peningkatan suhu, dan gerakan mencurigakan dapat terjadi tanpa segera diketahui. 

**Smart Home Alert** dirancang sebagai sistem peringatan dini berbasis IoT yang memanfaatkan sensor suhu dan sensor jarak untuk mendeteksi potensi bahaya, lalu memberikan notifikasi ke *smartphone* serta alarm di rumah.

### Masalah Utama yang Diselesaikan:
- **Sulit memantau rumah dari jauh:** Kondisi rumah tidak dapat dipantau secara langsung saat bepergian.
- **Terlambat mengetahui kondisi berbahaya:** Kebakaran, peningkatan suhu, atau gerakan mencurigakan diketahui saat sudah terlambat.
- **Kekhawatiran terhadap alarm palsu atau kerusakan alat:** Ragu terhadap keandalan sistem dapat mengurangi kepercayaan dan kenyamanan pengguna.

---

## Fitur Utama
- Pemantauan suhu ruangan secara *real-time*.
- Deteksi gerakan mencurigakan menggunakan sensor jarak.
- Notifikasi langsung ke *smartphone*.
- Alarm peringatan dini di rumah.

## Teknologi yang Digunakan
- **Backend:** Laravel (PHP)
- **Frontend:** HTML, CSS, JavaScript
- **Database:** PostgreSQL (Supabase)

## Tim Kolaborator ##
1. Cintya Siti Febrani (240160121016)
2. Firas Melani (240160121120)
3. Muhamad Turmuzi (240160121077) 
4. Muhammad Najriel Ramdhani (240160121084) 
5. Muhammad Zaky Rizqiansyah (240160121088)
6. Nida Nuraziza (240160121132)

## 📂 Cara Menjalankan Proyek
1. Clone repository ini: `git clone`
2. Masuk ke folder proyek: `cd SmartHomeAlert`
3. Install dependensi PHP: `composer install`
4. Copy file environment: `cp .env.example .env`
5. Generate application key: `php artisan key:generate`
6. Sesuaikan konfigurasi database Supabase di file `.env`
7. Jalankan migrasi database: `php artisan migrate`
8. Jalankan server lokal: `php artisan serve`
9. Buka `http://127.0.0.1:8000` di browser.

---
Dibuat untuk memenuhi tugas proyek kolaboratif.