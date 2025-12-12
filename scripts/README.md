Skrip pengujian Andon (lokal)

File:
- scripts/andon_test.php  : skrip PHP CLI untuk mensimulasikan alur ON -> OFF -> close

Contoh penggunaan:

php scripts/andon_test.php --base=http://localhost/andon --lane=21 --category=electric --technician_nik=123456789 --technician_name="Budi" --verifier_nik=987654321

Penjelasan parameter:
- --base : base URL aplikasi (default: http://localhost/andon)
- --lane : nomor lane (wajib)
- --category : mechanic atau electric (wajib)
- --technician_nik : NIK teknisi yang memperbaiki (untuk close)
- --technician_name : Nama teknisi (untuk close)
- --verifier_nik : NIK verifikator GL (untuk close)
- --delay : jeda antar langkah dalam detik (opsional, default 2)

Catatan:
- Pastikan server (Apache/XAMPP) sedang berjalan dan endpoint Andon dapat diakses.
- Untuk menutup panggilan, verifier_nik harus ada di database dan berperan sebagai GL (sesuai implementasi server saat ini).
- Skrip ini menggunakan curl (PHP cURL) — pastikan ekstensi cURL PHP aktif.
