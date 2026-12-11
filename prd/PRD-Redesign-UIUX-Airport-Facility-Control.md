# PRD Redesign UI/UX: Airport Facility Control

Versi 1.0 · 11 Desember 2026 · Status: Draft untuk review

## 1. Ringkasan

Airport Facility Control adalah aplikasi web berbasis Laravel untuk mengelola peralatan bandara pada dua divisi, yaitu Technology dan Equipment. Aplikasi mencatat daftar alat, riwayat maintenance, dan riwayat kerusakan, serta menyediakan jadwal maintenance pintar berbasis AI dan asisten chat AI yang dapat menerima file dataset.

Fungsi inti sudah berjalan. Dokumen ini mendefinisikan redesign UI/UX agar status alat terbaca sekilas, pencatatan lebih cepat, dan aplikasi nyaman dipakai oleh dua jenis pengguna: admin di kantor dan teknisi di lapangan. Redesign tidak mengubah logika AI maupun struktur database, kecuali perubahan kecil yang dicatat di bagian Batasan Teknis.

## 2. Latar Belakang

- Aplikasi dibangun beberapa bulan lalu dengan fokus pada fungsi. Tampilan belum melalui proses desain yang terstruktur.
- Kondisi data pada tangkapan layar 11 Desember 2026: 689 alat terdaftar (46 aktif, 236 standby, 407 rusak) dengan target 25 alat maintenance per bulan.
- Modul yang ada: Dashboard, Manajemen Alat (termasuk Import Excel), Riwayat Maintenance, Riwayat Kerusakan, Predictive AI, Chat Assistant, dan Profil Saya.
- Dua divisi (Technology dan Equipment) adalah konsep inti, tetapi belum terasa di navigasi dan filter.

## 3. Pengguna

**Admin (kantor, desktop).** Memantau kondisi seluruh alat, melihat tren, mengelola data alat, menjalankan analisis AI, dan menyusun jadwal. Butuh gambaran menyeluruh, filter, ekspor, dan pengelolaan data massal.

**Teknisi (lapangan, kemungkinan HP atau tablet).** Mencatat maintenance, melaporkan kerusakan, melihat tugas hari ini, dan memotret kondisi alat. Butuh layar sederhana, tombol besar, input cepat, dan terbaca di bawah cahaya terang.

Keduanya memakai aplikasi yang sama. Beranda dan menu disesuaikan dengan peran.

## 4. Masalah Saat Ini (Hasil Audit)

Berdasarkan lima tangkapan layar: Dashboard, Manajemen Alat, Predictive AI, Chat Assistant, dan form Tambah Maintenance.

**Dashboard**

- M-01: Grafik Tren Technology dan Equipment kosong tampil sebagai garis datar di angka 0 tanpa penjelasan.
- M-02: Kartu Rekomendasi AI memakai teks abu di latar gelap (kontras rendah) dan ikon yang tidak mewakili AI.
- M-03: Kartu Alat Rusak (407 dari 689) berlabel Urgent tetapi tidak dapat ditelusuri ke daftar alat.
- M-04: Informasi berulang: Sistem Online muncul di header dan sidebar, breadcrumb mengulang judul halaman.
- M-05: Tombol utama adalah Tambah Alat, padahal aksi harian adalah mencatat maintenance dan melaporkan kerusakan.

**Manajemen Alat**

- M-06: Kolom Divisi dan Kategori berisi nilai yang sama.
- M-07: Status alat (aktif, standby, rusak), maintenance terakhir, dan jadwal berikutnya tidak tampil di tabel.
- M-08: Tombol Hapus merah tampil di setiap baris tanpa pengaman.
- M-09: Pemilih divisi ada dua (di atas dan di filter).

**Predictive AI**

- M-10: Total Alat menunjukkan 0 padahal ada 689 alat. Tidak konsisten dengan Dashboard.
- M-11: Tombol Refresh AI dan Generate Jadwal tidak jelas bedanya. Notifikasi loading memakai ikon peringatan.
- M-12: Kondisi kosong tidak mengarahkan pengguna ke langkah berikutnya.

**Chat Assistant**

- M-13: Upload dataset terpisah dari kolom chat, kartu Sesi Ini bernilai rendah, dan prompt cepat tersembunyi di bawah.

**Form Tambah Maintenance**

- M-14: Stepper tiga langkah tidak berfungsi sebagai langkah. Semua isian ada di satu halaman dan semua langkah tampak aktif.
- M-15: Pilihan alat berupa dropdown 689 item tanpa pencarian. Nama teknisi berupa teks bebas.

**Global**

- M-16: Grup sidebar Insights hanya berisi Profil Saya. Titik biru pada Predictive AI tidak jelas artinya.
- M-17: Tidak ada pengalih divisi global.
- M-18: Teks pendukung dan placeholder berkontras rendah.
- M-19: Tampilan mobile untuk teknisi lapangan belum diverifikasi.

## 5. Tujuan dan Metrik Sukses

Baseline diukur sebelum redesign (usability test pada UI lama). Target di bawah adalah usulan awal.

| Tujuan | Metrik | Baseline | Target |
|---|---|---|---|
| G1. Status alat terbaca sekilas | Klik dari Dashboard ke daftar alat rusak | Tidak bisa | 1 klik |
| G2. Pencatatan maintenance cepat | Waktu menyelesaikan form untuk satu alat | Diukur | ≤ 1 menit |
| G3. Mengurangi kesalahan | Penghapusan tidak sengaja; error validasi per pengisian | Diukur | 0; turun 50% |
| G4. Fitur AI mudah dipakai | Pengguna menjalankan analisis dan membuat jadwal tanpa bantuan | Diukur | ≥ 90% berhasil |
| G5. Nyaman di HP | Tugas inti selesai di HP; skor SUS | Belum ada | 100%; ≥ 75 |
| G6. Konsisten | Halaman yang memakai komponen design system | 0% | 100% |

## 6. Scope

**Dalam scope:** Dashboard, Manajemen Alat, detail alat, Riwayat Maintenance dan form Tambah Maintenance, Riwayat Kerusakan dan form lapor kerusakan, Predictive AI, Chat Assistant, Profil, notifikasi, navigasi, design system, tema terang dan gelap, tampilan responsif.

**Di luar scope:** logika dan model AI, struktur database inti, integrasi sistem eksternal, fitur baru yang tidak ada di modul saat ini (kecuali ditandai P2).

## 7. Arah Desain

### 7.1 Prinsip

1. **Status dulu.** Kondisi alat (rusak, perlu perhatian, aman) adalah informasi terpenting dan selalu terlihat.
2. **Aksi utama jelas.** Setiap halaman punya satu tombol utama yang sesuai tugas harian.
3. **Satu tugas, satu jalur.** Tidak ada kontrol ganda untuk hal yang sama.
4. **Kondisi kosong membantu.** Setiap tampilan kosong menjelaskan situasi dan menawarkan langkah berikutnya.
5. **Aksi berbahaya diberi pengaman.** Hapus selalu lewat konfirmasi.
6. **Konsisten.** Komponen yang sama dipakai di semua halaman.

### 7.2 Gaya Visual

Referensi: dashboard modern bertema gelap dengan panel bersih, angka besar, grafik garis halus, sidebar berkelompok, dan panel aksi yang disarankan. Referensi dipakai sebagai inspirasi, bukan ditiru persis.

- **Dua tema.** Terang dan gelap, dibangun dari design token yang sama. Terang menjadi default untuk teknisi di lapangan, gelap untuk ruang kontrol. Mengikuti pengaturan sistem jika pengguna belum memilih.
- **Satu warna aksen.** Biru atau cyan. Warna magenta pada referensi tidak dipakai karena dekat dengan merah yang bermakna rusak.
- **Warna status semantik.** Merah = rusak atau critical, kuning = warning, hijau = aktif atau aman, abu = standby. Status selalu disertai ikon dan label teks, tidak hanya warna.
- **Tipografi.** Satu keluarga font sans-serif. Teks isi minimal 14 px, angka tabel memakai angka rata (tabular).
- **Bentuk.** Sudut membulat konsisten, bayangan tipis, jarak antar elemen berskala 4 px.

### 7.3 Design Token

Warna (latar, permukaan, border, teks utama, teks sekunder, aksen, status), tipografi, jarak, radius, bayangan, dan durasi animasi didefinisikan sebagai CSS variable, sehingga pergantian tema hanya mengganti nilai token.

## 8. Arsitektur Informasi dan Navigasi

**Sidebar** dikelompokkan ulang:

- Utama: Dashboard, Manajemen Alat
- Operasional: Riwayat Maintenance, Riwayat Kerusakan
- AI: Predictive AI, Chat Assistant
- Akun: Profil Saya, Pengaturan

**Bar atas:** pencarian global, pengalih divisi (Semua, Technology, Equipment), notifikasi, status sistem (hanya satu tempat), pengalih tema, dan menu profil. Breadcrumb hanya di halaman level dua seperti detail alat.

**Pengalih divisi global** memengaruhi semua halaman. Pilihan tersimpan selama sesi.

**Mobile:** sidebar menjadi menu geser; navigasi bawah berisi Beranda, Alat, Catat, AI, dan Lainnya. Tombol Catat selalu mudah dijangkau.

**Perbedaan peran:**

- Admin: beranda berupa Dashboard penuh, semua menu tersedia.
- Teknisi: beranda berupa Tugas Hari Ini dengan tombol Catat Maintenance dan Lapor Kerusakan; menu dibatasi sesuai hak akses.

## 9. Kebutuhan per Halaman

Prioritas: P0 wajib, P1 penting, P2 jika waktu cukup.

### 9.1 Dashboard (admin)

- D1 [P0]: Empat kartu KPI (Total Alat, Alat Rusak, Maintenance Selesai terhadap target, Rekomendasi AI) dapat diklik menuju daftar terfilter. Menjawab M-03.
- D2 [P0]: Setiap kartu dan grafik punya kondisi kosong yang menjelaskan, bukan garis datar. Menjawab M-01.
- D3 [P0]: Kartu Rekomendasi AI diganti panel Aksi Disarankan berisi daftar alat prioritas dengan tombol Jadwalkan. Kontras memenuhi WCAG AA. Menjawab M-02.
- D4 [P1]: Dua grafik tren digabung menjadi satu grafik dengan pilihan Technology, Equipment, atau Keduanya, plus rentang waktu.
- D5 [P0]: Tombol utama menjadi Catat Maintenance. Tambah Alat dan Export menjadi aksi sekunder. Menjawab M-05.
- D6 [P1]: Aktivitas Terkini menampilkan lima aktivitas terakhir dan menyesuaikan tinggi dengan konten.
- D7 [P0]: Hapus duplikasi Sistem Online dan breadcrumb. Menjawab M-04.

### 9.2 Beranda Teknisi

- T1 [P0]: Daftar Tugas Hari Ini (jadwal maintenance jatuh tempo), diurutkan menurut prioritas.
- T2 [P0]: Dua tombol besar: Catat Maintenance dan Lapor Kerusakan.
- T3 [P1]: Pencarian alat cepat berdasarkan kode atau nama, termasuk pemindai kode jika data mendukung.

### 9.3 Manajemen Alat

- A1 [P0]: Kolom tabel: Alat (nama dan kode), Divisi (badge), Lokasi, Merek/Tipe, **Status**, **Maintenance Terakhir**, **Jadwal Berikutnya**, dan menu aksi. Menjawab M-07.
- A2 [P0]: Kolom Kategori hanya ditampilkan jika nilainya berbeda dari Divisi. Menjawab M-06.
- A3 [P0]: Edit dan Hapus dipindah ke menu ⋯. Hapus meminta konfirmasi dengan menyebut nama alat. Menjawab M-08.
- A4 [P0]: Filter: pencarian, lokasi, status. Divisi mengikuti pengalih global. Filter diterapkan otomatis dan filter aktif tampil sebagai chip. Menjawab M-09.
- A5 [P1]: Urutkan kolom, pilihan 10/25/50/100 baris per halaman, pilih banyak baris untuk aksi massal (ekspor, ubah status).
- A6 [P0]: Halaman atau panel detail alat: informasi alat, status, riwayat maintenance, riwayat kerusakan, rekomendasi AI, dan tombol Catat Maintenance.
- A7 [P1]: Import Excel dengan pratinjau dan laporan baris yang gagal.
- A8 [P2]: Tampilan kartu untuk mobile, tabel untuk desktop.

### 9.4 Maintenance

- F1 [P0]: Form Tambah Maintenance menjadi wizard tiga langkah sungguhan (Info Alat, Detail Teknis, Hasil dan Dokumentasi) dengan indikator langkah aktif dan selesai, validasi per langkah, dan ringkasan sebelum simpan. Menjawab M-14.
- F2 [P0]: Pilihan alat berupa combobox yang dapat dicari, dengan filter divisi dan lokasi. Menjawab M-15.
- F3 [P0]: Nama teknisi dipilih dari daftar pengguna, otomatis terisi untuk teknisi yang sedang login.
- F4 [P0]: Jenis maintenance (Preventif, Perbaikan, Inspeksi, Rutin) tetap berupa kartu pilihan. Durasi dalam menit dan biaya dalam Rupiah memakai input bertipe angka dengan format.
- F5 [P1]: Unggah foto langsung dari kamera di HP, dengan pratinjau.
- F6 [P1]: Simpan sebagai draf jika koneksi terputus atau form belum selesai.
- F7 [P0]: Riwayat Maintenance berupa daftar dengan filter (alat, jenis, teknisi, rentang tanggal) dan ekspor.

### 9.5 Kerusakan

- K1 [P0]: Form Lapor Kerusakan singkat: alat, deskripsi, tingkat keparahan, foto.
- K2 [P1]: Riwayat Kerusakan dengan filter dan status penanganan, bila data mendukung.
- K3 [P1]: Dari laporan kerusakan, tersedia pintasan Buat Maintenance Perbaikan.

### 9.6 Predictive AI

- P1 [P0]: Ringkasan (Total, Critical, Warning, Aman) selalu menampilkan Total Alat yang benar, juga sebelum analisis dijalankan. Menjawab M-10.
- P2 [P0]: Alur berurutan dengan satu aksi utama pada tiap tahap: Belum ada analisis (tombol Jalankan Analisis) → Menganalisis (indikator progres) → Hasil (tombol Buat Jadwal) → Gagal (pesan dan Coba Lagi). Buat Jadwal nonaktif beserta penjelasan sampai analisis ada. Menjawab M-11, M-12.
- P3 [P0]: Notifikasi proses memakai ikon spinner dan warna informasi, bukan ikon peringatan.
- P4 [P0]: Tabel hasil: Nama Alat, Status (Critical, Warning, Aman), Prioritas, Tanggal Maintenance, Rekomendasi AI, Aksi (Jadwalkan, Lihat Alat). Tab filter Semua, Critical, Warning, Aman.
- P5 [P2]: Tampilan kalender jadwal maintenance.
- P6 [P1]: Hapus titik biru tanpa makna pada menu, atau ganti dengan penanda yang dijelaskan (misalnya ada hasil baru). Menjawab M-16.

### 9.7 Chat Assistant

- C1 [P0]: Percakapan menjadi fokus layar. Unggah file lewat ikon klip di kolom input dan seret-lepas ke area chat. Format CSV, XLSX, JSON, maksimal 10 MB, dengan validasi dan pesan galat yang jelas. Menjawab M-13.
- C2 [P0]: File yang diunggah tampil sebagai chip dengan status (mengunggah, siap, gagal) dan dapat dihapus.
- C3 [P0]: Prompt cepat (Jadwal Maintenance, Alat Risiko Tinggi, dan lainnya) tampil di tengah kondisi kosong sebagai tombol.
- C4 [P1]: Panel dataset yang dapat dilipat berisi daftar file aktif. Kartu Sesi Ini dihapus atau diperkecil.
- C5 [P1]: Jawaban AI muncul bertahap, dapat disalin, dan dapat dibuat ulang. Tabel dan daftar dirender rapi.
- C6 [P1]: Penghitung karakter hanya muncul mendekati batas. Pesan kesalahan jaringan dan AI memiliki tombol coba lagi.
- C7 [P2]: Riwayat percakapan tersimpan dan dapat dicari.

### 9.8 Notifikasi, Profil, Pengaturan

- N1 [P1]: Pusat notifikasi berupa dropdown berisi alat rusak baru, jadwal jatuh tempo, dan hasil analisis AI, dengan tanda sudah dibaca.
- N2 [P0]: Pengalih tema (terang, gelap, ikuti sistem) di menu profil.
- N3 [P2]: Preferensi notifikasi dan ganti kata sandi di Pengaturan.

## 10. Komponen dan Keadaan

Komponen minimal: Button (primary, secondary, danger, ghost), Badge Status, Kartu KPI, Tabel Data, Filter Bar dan Chip, Combobox, Date Picker, Stepper, Toast, Dialog Konfirmasi, Empty State, Skeleton Loader, Chat Bubble, File Chip, Grafik, Menu Dropdown, Navigasi Bawah (mobile).

Setiap komponen mendefinisikan keadaan: default, hover, fokus, aktif, nonaktif, memuat, galat, dan kosong.

## 11. Responsif dan Aksesibilitas

**Titik henti:** mobile (di bawah 640 px), tablet (640–1024 px), desktop (di atas 1024 px).

**Mobile:** area sentuh minimal 44 px, teks minimal 14 px, tabel menjadi kartu, wizard satu kolom, navigasi bawah.

**Aksesibilitas (target WCAG 2.2 AA):**

- Kontras teks minimal 4,5:1 dan komponen antarmuka minimal 3:1. Menjawab M-18.
- Fokus keyboard terlihat dan seluruh alur dapat dioperasikan dengan keyboard.
- Semua input memiliki label. Placeholder bukan pengganti label.
- Status tidak hanya berupa warna.
- Grafik memiliki ringkasan teks untuk pembaca layar.
- Menghormati pengaturan sistem untuk tema dan pengurangan animasi.

## 12. Performa

- Tabel alat memakai pagination di sisi server (data 689 dan akan bertambah).
- Grafik dimuat setelah kerangka halaman, dengan skeleton selama memuat.
- Usulan target: Dashboard dapat dipakai dalam 2 detik pada jaringan lokal. Target final ditetapkan setelah pengukuran.

## 13. Batasan Teknis

- Backend Laravel dan logika AI tetap. Nama route, nama field form, dan kontrak ke layanan AI tidak boleh rusak.
- Frontend disarankan memakai Tailwind CSS dengan CSS variable untuk token, serta ApexCharts atau Chart.js untuk grafik. Teknologi tampilan yang dipakai saat ini (Blade, Livewire, atau Inertia) perlu dikonfirmasi.
- Perubahan backend kecil yang mungkin diperlukan dan harus disetujui: kolom atau relasi status alat, tanggal maintenance terakhir dan berikutnya, status penanganan kerusakan, penghapusan lunak (soft delete), dan hak akses per peran.
- Browser yang didukung: Chrome, Edge, Firefox versi terbaru, serta Safari dan Chrome di mobile.

## 14. Deliverable

1. Audit dan tangkapan layar kondisi awal (sudah ada untuk lima halaman).
2. Alur pengguna admin dan teknisi.
3. Wireframe low-fidelity.
4. Mockup high-fidelity di Figma: terang dan gelap, desktop dan mobile.
5. Design system: token dan pustaka komponen.
6. Prototipe klik untuk uji pengguna.
7. Spesifikasi handoff untuk implementasi.
8. Implementasi dan QA.

## 15. Rencana Rilis

Durasi bersifat estimasi dan menyesuaikan sumber daya.

| Fase | Isi | Estimasi |
|---|---|---|
| 0. Riset | Ukur baseline, wawancara 3 admin dan 3 teknisi, finalisasi PRD | 1 minggu |
| 1. Fondasi | Design system, token, tema, layout, sidebar, bar atas, pengalih divisi | 1–2 minggu |
| 2. Inti | Dashboard, Manajemen Alat, detail alat | 2 minggu |
| 3. Alur kerja | Form maintenance, riwayat, form lapor kerusakan, beranda teknisi | 2 minggu |
| 4. AI | Predictive AI, Chat Assistant | 1–2 minggu |
| 5. Penyelesaian | Mobile, aksesibilitas, QA, pilot satu divisi | 1–2 minggu |

Rilis bertahap per fase. Antarmuka lama dapat tetap tersedia sementara selama fase 2 dan 3 agar pengguna tidak terkejut.

## 16. Validasi dan Pengujian

**Uji kegunaan** pada prototipe dengan minimal 3 admin dan 3 teknisi. Tugas uji:

1. Temukan alat rusak di divisi Equipment dari Dashboard.
2. Catat maintenance untuk satu alat tertentu.
3. Laporkan kerusakan lengkap dengan foto (teknisi, di HP).
4. Jalankan analisis AI dan buat jadwal.
5. Unggah file dataset dan ajukan pertanyaan ke chat.
6. Hapus satu alat dengan aman.

**Diukur:** tingkat keberhasilan, waktu penyelesaian, jumlah salah klik, dan skor SUS. Bandingkan dengan baseline UI lama. Setelah rilis, kumpulkan umpan balik dari pilot sebelum rilis penuh.

## 17. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Pengguna terbiasa UI lama | Rilis bertahap, panduan singkat, kumpulkan umpan balik pilot |
| Tema gelap sulit dibaca di lapangan | Dua tema, terang sebagai default teknisi |
| Perubahan backend melebar | Daftar perubahan backend disetujui di awal, sisanya ditunda |
| Data tidak konsisten (misalnya Total Alat 0) | Perbaiki sumber data sebelum tampilan baru dirilis |
| Tabel besar melambat | Pagination server, skeleton, pengukuran performa |
| Proses AI lama atau gagal | Keadaan memuat, batas waktu, dan tombol coba lagi |
| Lingkup melebar | Pegang prioritas P0, P1, P2 dan tinjau di akhir tiap fase |

## 18. Pertanyaan Terbuka

1. Teknologi frontend yang dipakai saat ini (Blade, Livewire, Inertia)?
2. Apakah teknisi memiliki akun dan hak akses terpisah dari admin?
3. Apakah data alat sudah memiliki status dan tanggal maintenance berikutnya di database?
4. Apakah kerusakan memiliki status penanganan?
5. Perangkat apa yang dipakai teknisi di lapangan, dan bagaimana kondisi koneksinya?
6. Apakah diperlukan bahasa Inggris selain Indonesia?
7. Siapa pemangku kepentingan yang menyetujui desain akhir?

## 19. Pemetaan Masalah ke Kebutuhan

| Masalah | Kebutuhan |
|---|---|
| M-01, M-02 | D2, D3 |
| M-03 | D1 |
| M-04 | D7 |
| M-05 | D5, T2 |
| M-06, M-07 | A1, A2 |
| M-08, M-09 | A3, A4 |
| M-10 | P1 |
| M-11, M-12 | P2, P3 |
| M-13 | C1–C4 |
| M-14, M-15 | F1–F3 |
| M-16 | Bagian 8, P6 |
| M-17 | Bagian 8 |
| M-18 | Bagian 11 |
| M-19 | Bagian 8, 11, T1–T3 |
