# FixFlow – IT Helpdesk & Ticketing System

**FixFlow** adalah aplikasi web **IT Helpdesk & Service Desk** modern yang dirancang untuk mempermudah pelaporan kendala teknis internal perusahaan serta pelacakan progres penyelesaiannya secara *real-time*.

Aplikasi ini mengadopsi arsitektur **Dual-Interface** bertema terang (*clean light UI*) yang menyeimbangkan kemudahan penggunaan bagi karyawan dengan panel manajemen yang terstruktur bagi tim IT.

---

## ✨ Fitur Utama

### 1. Portal Layanan Publik (Tanpa Perlu Login)
- **Pembuatan Tiket Cepat:** Karyawan dapat melaporkan kendala perangkat keras, jaringan/Wi-Fi, perangkat lunak, maupun akun dengan melampirkan foto bukti (*screenshot*).
- **Nomor Tiket Otomatis:** Sistem menghasilkan kode pelacakan unik secara berurutan (format: `HD-YYYY-001`).
- **Live Ticket Tracker:** Pelacakan status tiket (*Open*, *In Progress*, *Resolved*, *Closed*) lengkap dengan riwayat diskusi dua arah antara pelapor dan teknisi IT.
- **Informasi Target SLA:** Menampilkan standar waktu respons layanan berdasarkan kategori kendala.

### 2. Dashboard Admin & Teknisi (Filament Panel)
- **Statistik Operasional Real-Time:** Ringkasan jumlah tiket masuk (*Open*), sedang ditangani (*In Progress*), dan selesai (*Resolved*).
- **Manajemen Tiket & Penugasan:** Pengaturan tingkat prioritas (*Low*, *Medium*, *High*, *Urgent*), perubahan status penanganan, serta penugasan teknisi penanggung jawab.
- **Diskusi Terintegrasi:** Tim IT dapat membalas pesan pelapor langsung dari halaman pengelolaan tiket.
- **Master Data:** Pengelolaan data Divisi/Departemen dan Kategori Kendala beserta target SLA.

---

## 📸 Pratinjau Antarmuka

### 1. Portal Layanan Publik & Form Laporan
![Portal Layanan Publik](screenshots/portal-home.jpg)

### 2. Dashboard Statistik Operasional IT
![Dashboard Admin](screenshots/admin-dashboard.png)

### 3. Manajemen Daftar Tiket Kendala
![Daftar Tiket Kendala](screenshots/admin-tickets.png)

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.3+, Laravel 11
- **Admin Panel:** Filament v5 (Custom Light Theme)
- **Frontend Portal:** Blade, Tailwind CSS
- **Database:** SQLite

---

## 🚀 Panduan Instalasi Lokal

1. **Clone repositori ini**
   ```bash
   git clone [https://github.com/WahyuMaulana12/fixflow-helpdesk.git](https://github.com/WahyuMaulana12/fixflow-helpdesk.git)
   cd fixflow-helpdesk
