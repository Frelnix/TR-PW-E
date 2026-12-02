KESELURUHAN
Proyek ini menggunakan struktur MVC dengan PHP Native.

PEMBAGIAN TUGAS FOLDER:
1. /app       = Folder utama untuk logika Backend & Frontend PHP.
2. /assets    = Folder untuk file statis (CSS, JavaScript, Gambar).
3. /config    = Folder untuk pengaturan koneksi ke database.

ATURAN KERJA:
- Jangan pernah melakukan 'echo' HTML di dalam folder /app/models atau /config.
- Gunakan method POST untuk mengirim data sensitif (seperti NIK).
- Selalu lakukan 'git pull' sebelum mulai ngoding, dan 'git push' setelah selesai.