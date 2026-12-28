OVERVIEW FUNGSIONAL PROYEK: SKILLBRIDGE SMK
===========================================

A. WEB INI BUAT APA
-------------------
SkillBridge SMK adalah website persiapan kerja untuk siswa SMK dan
sekitarnya. Pengguna bisa:
  - mengukur kesiapan kerja lewat tes kompetensi,
  - melihat skill mana yang masih kurang,
  - belajar modul sesuai kekurangan itu,
  - berlatih menjawab pertanyaan interview,
  - memajang proyek dalam portofolio,
  - membuat CV siap-rekrutmen,
  - melamar lowongan kerja,
  - mengisi data alumni (tracer study) untuk sekolah.

Semuanya dalam satu akun dan satu alur: tes -> tahu gap -> belajar ->
latihan interview -> portofolio -> CV -> lamar kerja -> data alumni.

B. SIAPA PENGGUNANYA (4 PERAN)
------------------------------
1. Siswa (student)   : memakai semua fitur karir. Ini peran utama.
2. Sekolah (school)  : melihat statistik kesiapan & keterserapan
                       lulusan serta hasil tracer study.
3. Perusahaan (company): memasang lowongan dan melihat pelamar.
4. Admin             : peran terdaftar, belum punya dashboard khusus.

Saat daftar, pengguna memilih peran, lalu melengkapi profil:
  - Siswa    : nama, jurusan (RPL / TKJ), provinsi + kota asal.
  - Sekolah  : nama sekolah, provinsi + kota.
  - Perusahaan: nama perusahaan, bidang industri (8 pilihan: TI & Software,
               Telekomunikasi, Perbankan & Keuangan, Manufaktur, Otomotif,
               Konstruksi & Properti, Perdagangan & Ritel, Perhotelan &
               Pariwisata, Media Kreatif, Transportasi & Logistik),
               lokasi kantor.
Daftar provinsi & kota memakai data statis seluruh Indonesia (38 provinsi).
Login memakai email + kata sandi.

C. ISI HALAMAN & FUNGSINYA
--------------------------
1. Halaman Depan (Landing)
   6 kartu alur: Asesmen Kompetensi, Rekomendasi Belajar, Wawancara AI,
   Galeri Portofolio, Resume ATS Friendly, Portal Kerja. Ada tombol
   "Mulai Evaluasi Karir" (daftar kalau belum login, dashboard kalau sudah)
   dan tombol masuk/daftar. Ada juga bagian penjelasan manfaat dan
   testimoni/statistik pemasaran.

2. Dashboard
   Tampilannya berubah sesuai peran.
   - Siswa:
     * Readiness Score hasil tes terakhir (%), berwarna hijau >=80,
       biru >=60, kuning di bawahnya.
     * Grafik batang skor per skill (hijau = kompeten, kuning = perlu
       penguatan) + dua daftar: "Kompeten" dan "Perlu Penguatan".
     * Riwayat asesmen (bisa dibuka ulang laporannya).
     * Tombol "Mulai Uji Kompetensi" / "Uji Ulang Kompetensi".
     * Akses cepat ke Akademi Belajar dan Fitur Karir.
   - Sekolah:
     * Statistik keterserapan & kesiapan lulusan (grafik).
     * Daftar data alumni dari tracer study (nama, jurusan, tahun lulus,
       status kerja, perusahaan, jabatan, gaji, masukan untuk sekolah).
   - Perusahaan:
     * Talent pool / daftar pelamar yang masuk ke lowongan mereka.

3. Asesmen Kompetensi (tes)
   Dua paket tes, masing-masing 5 soal pilihan ganda, durasi 20 menit:
   - RPL: JavaScript Basics, OOP, Git & Version Control, Database & SQL,
     Web Architecture & API.
   - TKJ: Subnetting & IP Addressing, OSI Model Layers, Network Protocols,
     Network Devices, Network Troubleshooting.
   Alur: pilih paket -> baca instruksi -> jawab satu per satu (bisa
   sebelumnya/berikutnya, ada indikator soal terjawab) -> kirim.
   Hasil dihitung otomatis:
   - Skor total 0-100 (persentase jawaban benar).
   - Skor per skill; skill < 70% ditandai "gap", sisanya "kompeten".
   - Rekomendasi modul belajar dibuat khusus untuk setiap skill yang gap.

4. Laporan Hasil Tes (Report)
   Halaman "Analisis Kesiapan Industri": skor kesiapan, pemetaan
   kompetensi per skill, daftar gap, dan rekomendasi modul yang bisa
   langsung diklik menuju materi belajarnya.

5. Akademi Belajar (Learning Hub)
   Berisi 10 modul: 5 RPL dan 5 TKJ.
   - RPL : Dasar JavaScript Modern & Async; OOP dengan TypeScript;
           Git & GitHub; Desain Basis Data & SQL; Arsitektur Web & REST API.
   - TKJ : IP Subnetting & CIDR; 7 Layer OSI; Protokol Jaringan;
           Perangkat Jaringan; Troubleshooting Jaringan.
   Tiap modul berisi 2-3 misi (total XP 200-300), dan tiap misi punya:
   - materi bacaan berbentuk teks terformat (penjelasan + contoh kode),
   - kuis singkat di akhir materi.
   Fitur gamifikasi:
   - XP bertambah setiap misi selesai; level naik tiap 500 XP,
     ada progress bar level.
   - 4 lencana (badge): "Langkah Pertama" (selesai 1 asesmen),
     "Siap Industri" (skor >=80), "Pengejar Misi" (3 misi selesai),
     "Sempurna" (skor 100).
   - Riwayat aktivitas + XP yang didapat.

6. Simulasi Wawancara (Interview)
   Pengguna memilih mulai -> sistem memberi 3 pertanyaan sesuai jurusan.
   - RPL: state management React, debugging async JavaScript, alur Git tim.
   - TKJ: troubleshooting "no internet", Switch vs Router & layer OSI,
     pembagian subnet kelas C untuk 30 host.
   Jawaban diketik bebas, satu per satu. Setelah pertanyaan terakhir,
   sistem memberi umpan balik otomatis berisi:
   - skor per pertanyaan (jawaban kosong 0, jawaban <25 karakter 40-60,
     jawaban panjang 80-95),
   - skor keseluruhan,
   - analisis soft skill dan hard skill,
   - 3 saran perbaikan yang menyesuaikan skor.
   Menyelesaikan interview memberi 150 XP dan bisa memicu lencana.

7. Portofolio Kerja
   Galeri proyek siswa. Per proyek diisi: judul, deskripsi, tech stack,
   tautan demo/repo, dan gambar/media. Kosong -> tampil pesan
   "Portofolio Masih Kosong" dengan ajakan mengunggah karya.

8. CV ATS Generator (Resume)
   Formulir dua panel: kiri editor, kanan pratinjau CV langsung.
   Isian: nama lengkap, email, telepon/WhatsApp, alamat, ringkasan
   profesional, jurusan, daftar keahlian, pendidikan (sekolah, jurusan,
   tahun masuk/lulus), pengalaman magang/kerja (perusahaan, posisi,
   periode, deskripsi), dan proyek unggulan.
   Hasilnya dokumen rapi siap dicetak/disimpan PDF (tampilan cetak
   menyembunyikan navigasi).

9. Bursa Kerja (Job Portal)
   - Siswa: melihat daftar lowongan, filter berdasarkan jurusan
     (RPL/TKJ), membuka detail (deskripsi, kualifikasi, lokasi, gaji),
     lalu melamar memakai CV yang sudah dibuat. Ada daftar "lamaran saya"
     beserta status: submitted, reviewed, interviewing, hired, rejected,
     withdrawn.
   - Perusahaan: membuat lowongan (posisi, deskripsi, kualifikasi per
     baris, lokasi, rentang gaji, jurusan yang dibutuhkan), melihat
     daftar lowongan miliknya, dan melihat pelamar tiap lowongan lengkap
     dengan profil, pendidikan, pengalaman, dan proyek pelamar.
   Catatan: bursa kerja mulai dalam keadaan kosong; lowongan muncul
   setelah ada akun perusahaan yang memasangnya. Melamar butuh CV yang
   sudah dibuat (ada peringatan bila belum).

10. Tracer Study Alumni
    Kuesioner untuk lulusan: nama, jurusan, tahun kelulusan, status
    (bekerja / mencari kerja / lanjut kuliah / wirausaha), perusahaan,
    jabatan, gaji bulanan, dan masukan untuk sekolah/kurikulum.
    Setelah dikirim muncul konfirmasi "Umpan Balik Terkirim!".
    Data ini yang tampil di dashboard sekolah. Sudah ada beberapa contoh
    data alumni (mis. lulusan 2025 di PT Telkom, Tokopedia) sebagai
    gambaran tampilan.

D. MEKANIKA PENILAIAN & GAMIFIKASI (ringkas)
--------------------------------------------
- Skor tes       : (jawaban benar / total soal) x 100.
- Ambang gap     : skor skill < 70% => "gap" dan dapat rekomendasi modul.
- Readiness score: skor tes terakhir, dipakai sebagai indikator utama.
- XP             : 100 XP per misi, 150 XP per interview selesai.
- Level          : 1 level per 500 XP.
- Lencana        : 4 jenis, otomatis diberikan saat syarat terpenuhi.

E. BATASAN FUNGSIONAL YANG PERLU DIKETAHUI
------------------------------------------
- Semua data (akun, hasil tes, progres, lamaran, tracer) disimpan di
  browser pengguna (localStorage). Tidak ada server, tidak ada
  sinkronisasi antar perangkat, data hilang bila cache dibersihkan.
- "AI" pada interview masih berupa aturan penilaian sederhana
  (panjang jawaban + skor acak dalam rentang), bukan model AI sungguhan.
- Bank soal masih kecil dan statis: 2 paket x 5 soal, 3 pertanyaan
  interview per jurusan, 10 modul.
- Tidak ada unggah file sungguhan untuk portofolio/CV; data berupa teks
  dan tautan.
- Tidak ada notifikasi email, chat, atau verifikasi akun.
- Dashboard admin belum dibuat.

Intinya: ini aplikasi web satu halaman berbahasa Indonesia yang
membimbing siswa SMK dari "belum tahu kesiapannya" sampai "punya CV dan
melamar kerja", dengan sekolah dan perusahaan sebagai pemantau.
