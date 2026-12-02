FOLDER APP
Folder ini berisi inti dari aplikasi (Backend & Frontend).

Sub-folder di dalamnya:
- /controller : Logika penghubung (jika menggunakan metode render halaman PHP).
- /helpers    : Kumpulan fungsi bantuan (format tanggal, validasi, dll).
- /models     : Logika database (Query SQL, Insert, Update, Delete).
- /services   : API (Jembatan JSON untuk JavaScript).
- /view       : Tampilan (HTML, CSS, JS untuk UI).

=== Fungsi HELPERS ===
Tempat untuk fungsi-fungsi kecil yang dipakai berulang-ulang (Global Functions).

APA YANG HARUS DIMASUKKAN?
- File 'helpers.php' (sudah dibuat).
- Fungsi format tanggal (formatTanggalIndo).
- Fungsi validasi (bersihkanInput).
- Fungsi pembuat JSON (kirimJson).

Tujuannya agar kita tidak perlu menulis kode yang sama berkali-kali (Prinsip DRY).