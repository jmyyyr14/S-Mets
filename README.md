# S-mets (Airport Facility Control)

Aplikasi web berbasis Laravel untuk mengelola inventaris peralatan bandara, pencatatan pemeliharaan (maintenance), pelaporan kerusakan, serta penjadwalan prediktif berbasis AI pada **Bandar Udara Depati Amir (PGK)**.

Sistem ini dirancang untuk dua divisi operasional utama:
- **Technology**: X-Ray, WTMD/HHMD, CCTV, FIDS, PAS, Fire Alarm, PABX, Access Control, WiFi, Master Clock, MATV/IPTV, dan sistem informasi bandara lainnya.
- **Equipment**: Peralatan mekanikal, elektrikal, dan fasilitas pendukung bandara.

---

## Fitur Utama

1. **Dashboard Operasional**
   - Empat kartu KPI yang dapat diklik langsung ke daftar terfilter: **Total Alat**, **Alat Rusak** (1-klik telusuri alat rusak), **Maintenance Bulan Ini** (progres terhadap target bulanan), dan **Rekomendasi AI**.
   - Grafik tren maintenance dan kerusakan (rentang 6 atau 12 bulan) dengan filter divisi (**Keduanya**, **Technology**, **Equipment**).
   - Komposisi status alat (**Aktif**, **Standby / Maintenance**, **Rusak**) dan panel **Aksi Disarankan (AI)** serta **Aktivitas Terkini**.
2. **Manajemen Alat & Import Excel**
   - Daftar peralatan dengan pencarian cepat (`Ctrl+K`), filter lokasi, filter status, pengalih divisi global di topbar, dan pagination sisi server.
   - Halaman detail alat (`/alat/{id}`) yang menampilkan spesifikasi, hasil analisis AI, riwayat maintenance, dan riwayat kerusakan.
   - Import data alat massal dari berkas `.xlsx`/`.xls` per divisi (**Technology** atau **Equipment**).
3. **Riwayat & Pencatatan Maintenance**
   - Form wizard 3 langkah (**Info Alat**, **Detail Teknis**, **Hasil & Foto**) dengan combobox pencarian alat, pilihan teknisi dari daftar pengguna terdaftar, input durasi & biaya Rupiah, unggah foto lapangan, serta simpan draf otomatis di browser.
   - Filter riwayat berdasarkan alat, jenis maintenance, teknisi, dan rentang tanggal, lengkap dengan **Export PDF**.
4. **Riwayat & Pelaporan Kerusakan**
   - Pencatatan gejala kerusakan, tingkat keparahan (`ringan`, `sedang`, `berat`, `kritis`), status penanganan (`belum ditangani`, `diproses`, `selesai`), estimasi downtime/biaya, dan foto bukti.
   - Pintasan langsung **Buat Maintenance Perbaikan** dari setiap laporan kerusakan serta **Export PDF**.
5. **Predictive AI & Chat Assistant**
   - **Predictive AI** (`/ai-maintenance`): Menghitung prioritas (`high`, `medium`, `low`) dan status (`critical`, `warning`, `aman`) berdasarkan jarak hari sejak maintenance terakhir terhadap interval alat, lalu menghasilkan rekomendasi komponen spesifik via OpenRouter API.
   - **Chat Assistant** (`/ai/chat`): Asisten tanya-jawab maintenance berbasis konteks data alat terkini, mendukung unggah dataset logbook (`.csv`, `.xlsx`, `.xls`, `.json` maks. 10 MB) dan penyimpanan riwayat percakapan.
6. **Tema & Responsif Mobile**
   - Mendukung tema **Terang**, **Gelap**, dan **Ikuti Sistem** melalui CSS custom properties, serta navigasi bawah khusus layar mobile.

---

## Alur Kerja Aplikasi

```text
[Login]
   │
   ▼
[Dashboard] ──► Pilih Divisi Global (Semua / Technology / Equipment)
   │
   ├──► [Manajemen Alat] ──► Tambah / Edit / Import Excel / Detail Alat
   │
   ├──► [Catat Maintenance (Wizard 3 Langkah)] ──► [Riwayat Maintenance] ──► Export PDF
   │
   ├──► [Lapor Kerusakan] ──► [Riwayat Kerusakan] ──► Pintasan Maintenance Perbaikan / Export PDF
   │
   └──► [Predictive AI] ──► Jalankan Analisis ──► Jadwalkan Maintenance
          │
          └──► [Chat Assistant] ──► Unggah Logbook / Tanya Kondisi Alat
```

---

## Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel 12, Laravel Breeze (autentikasi)
- **Database**: MySQL
- **Frontend**: Blade Templates, Vanilla CSS Design System (`public/css/afc-design-system.css`), Vanilla JS (`public/js/afc-app.js`), Chart.js, Marked.js
- **Library Pendukung**:
  - `maatwebsite/excel` (^3.1) untuk import/parsing Excel
  - `barryvdh/laravel-dompdf` (^3.1) untuk ekspor laporan PDF
- **Layanan AI**:
  - Integrasi HTTP ke OpenRouter API (`AIDatasetController.php`)
  - Layanan opsional Python FastAPI (`python_ai/api.py`) untuk perhitungan skor risiko prediktif

---

## Struktur Direktori Penting

```text
├── app/
│   ├── Http/Controllers/
│   │   ├── API/AIDatasetController.php   # Predictive AI, Chat AI, Upload Logbook
│   │   ├── AlatController.php            # CRUD, filter, detail, import Excel alat
│   │   ├── DashboardController.php       # KPI, grafik tren, prioritas, aktivitas
│   │   ├── KerusakanController.php       # CRUD laporan kerusakan & export PDF
│   │   ├── MaintenanceController.php     # CRUD maintenance & export PDF
│   │   └── ProfileController.php         # Profil pengguna & ubah kata sandi
│   ├── Models/                           # Alat, Maintenance, Kerusakan, AIResult, User
│   └── Providers/AppServiceProvider.php  # Paginator & composer data notifikasi/sidebar
├── database/migrations/                  # Skema tabel alats, maintenances, kerusakans, ai_results, logbooks, chat
├── public/
│   ├── css/afc-design-system.css         # Token tema Terang/Gelap & komponen UI
│   └── js/afc-app.js                     # Pengelola tema, sidebar, modal konfirmasi, toast
├── python_ai/api.py                      # Endpoint FastAPI /predict (opsional)
├── resources/views/                      # Seluruh tampilan Blade (dashboard, alat, maintenance, kerusakan, ai, profile, auth)
└── routes/
    ├── web.php                           # Route halaman web & session divisi
    └── api.php                           # Endpoint API AI (/api/ai/*)
```

---

## Panduan Instalasi Lokal

### Prasyarat
- PHP >= 8.2 dan Composer
- Node.js & npm
- MySQL / MariaDB (misalnya via Laragon)

### Langkah Setup

1. **Clone repository dan masuk ke folder proyek**
   ```bash
   git clone https://github.com/jmyyyr14/S-Mets.git
   cd S-Mets
   ```

2. **Install dependensi PHP dan Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Salin dan atur file `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan koneksi database dan API key OpenRouter di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=maintenanceproject
   DB_USERNAME=root
   DB_PASSWORD=

   OPENROUTER_API_KEY=isi_api_key_openrouter_anda
   ```

4. **Jalankan migrasi database**
   ```bash
   php artisan migrate
   ```

5. **Build asset frontend dan jalankan server**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

6. **(Opsional) Menjalankan layanan Python FastAPI**
   ```bash
   cd python_ai
   python -m venv venv
   venv\Scripts\activate
   pip install fastapi uvicorn pydantic
   uvicorn api:app --reload --port 8001
   ```
