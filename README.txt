ETNOMATEMATIKA WEB - VERSI LANJUTAN

Isi folder:
- index.php : halaman utama, tiga materi, detail materi, dan latihan soal.
- style.css : desain responsif website.
- assets/peti-etnomatematika.jpg : gambar yang digunakan pada halaman.

Cara menjalankan di XAMPP:
1. Ekstrak folder EtnoMatematika_Lanjutan ke C:\xampp\htdocs\
2. Jalankan Apache di XAMPP Control Panel. Website ini tidak membutuhkan database/MySQL.
3. Buka browser: http://localhost/EtnoMatematika_Lanjutan/
4. Klik kartu Balok, Tabung, atau Prisma Segitiga untuk membuka detailnya.
5. Bagian Latihan menyediakan enam soal dengan nilai dan pembahasan.

Materi dirangkum berdasarkan dokumen RANGKUMAN MATERI BANGUN RUANG ETNOMATEMATIKA.docx yang diberikan pengguna. Untuk prisma segitiga, simbol a dan ts dijelaskan pada keterangan rumus.


VERSI DEPLOY VERCEL
- File PHP utama berada di api/index.php.
- vercel.json memakai runtime PHP komunitas vercel-php@0.9.0.
- Untuk deploy, unggah folder EtnoMatematika_Lanjutan ke repositori GitHub lalu import repositori itu ke Vercel.
- Pastikan folder api, style.css, assets, dan vercel.json berada di root proyek yang diimpor.
