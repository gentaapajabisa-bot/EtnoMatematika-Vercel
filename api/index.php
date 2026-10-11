<?php
$bangun = $_GET['bangun'] ?? '';
$data = [
    'balok' => [
        'nama' => 'Balok', 'ikon' => '▰',
        'deskripsi' => 'Balok adalah bangun ruang tiga dimensi yang memiliki tiga pasang sisi berbentuk persegi panjang. Setiap pasangan sisi yang berhadapan memiliki bentuk dan ukuran yang sama.',
        'sifat' => ['Memiliki 6 sisi; sisi yang berhadapan sama bentuk dan ukurannya.', 'Memiliki 12 rusuk; rusuk sejajar sama panjang.', 'Memiliki 8 titik sudut.', 'Semua sudutnya siku-siku.'],
        'rumus' => ['Volume' => 'V = p × l × t', 'Luas permukaan' => 'L = 2(pl + pt + lt)'],
        'keterangan' => 'p = panjang, l = lebar, dan t = tinggi.',
        'budaya' => 'Dalam materi etnomatematika Keraton Yogyakarta, contoh benda yang diamati adalah peti penyimpanan dan kaca penyimpanan baju adat. Amati panjang, lebar, dan tinggi benda untuk memahami bentuk balok.'
    ],
    'kubus' => [
        'nama' => 'Kubus', 'ikon' => '⬜',
        'deskripsi' => 'Kubus adalah bangun ruang tiga dimensi yang memiliki enam sisi berbentuk persegi dengan ukuran sama besar. Kubus juga dikenal sebagai bidang enam beraturan.',
        'sifat' => ['Memiliki 6 sisi persegi yang sama besar.', 'Memiliki 12 rusuk yang sama panjang.', 'Memiliki 8 titik sudut.', 'Semua sudutnya siku-siku (90°).'],
        'rumus' => ['Volume' => 'V = s × s × s = s³', 'Luas permukaan' => 'L = 6 × s²'],
        'keterangan' => 's = panjang rusuk kubus.',
        'budaya' => 'Gunakan benda yang mendekati bentuk kubus, misalnya dadu atau kotak kecil yang panjang, lebar, dan tingginya sama. Ukur rusuknya untuk memperkirakan volume.'
    ],
    'tabung' => [
        'nama' => 'Tabung', 'ikon' => '▮',
        'deskripsi' => 'Tabung adalah bangun ruang tiga dimensi dengan dua bidang lingkaran yang sama besar dan sejajar, serta satu sisi lengkung yang disebut selimut tabung.',
        'sifat' => ['Memiliki 3 sisi: 2 sisi datar berbentuk lingkaran dan 1 sisi lengkung.', 'Memiliki 2 rusuk lengkung berbentuk lingkaran.', 'Tidak memiliki titik sudut.', 'Jika dibuka, selimut tabung berbentuk persegi panjang.'],
        'rumus' => ['Luas alas' => 'La = π × r²', 'Volume' => 'V = π × r² × t', 'Keliling alas' => 'K = 2 × π × r', 'Luas selimut' => 'Ls = 2 × π × r × t', 'Luas permukaan' => 'L = 2 × π × r² + 2 × π × r × t'],
        'keterangan' => 'π ≈ 3,14 atau 22/7; r = jari-jari; t = tinggi tabung.',
        'budaya' => 'Materi yang dikirim menggunakan kuluk, yaitu mahkota atau penutup kepala pengantin pria, sebagai contoh untuk diamati. Perhatikan apakah bentuk bendanya mendekati tabung; benda nyata dapat memiliki hiasan atau bentuk tambahan.'
    ],
    'prisma' => [
        'nama' => 'Prisma Segitiga', 'ikon' => '△',
        'deskripsi' => 'Prisma segitiga adalah bangun ruang dengan dua sisi berbentuk segitiga yang sama besar dan sejajar, serta tiga sisi tegak berbentuk persegi panjang.',
        'sifat' => ['Memiliki 5 sisi: 2 segitiga dan 3 persegi panjang.', 'Memiliki 9 rusuk.', 'Memiliki 6 titik sudut.', 'Bentuk alas dan tutupnya adalah segitiga yang sama besar dan sejajar.'],
        'rumus' => ['Luas alas' => 'La = ½ × a × ts', 'Volume' => 'V = luas alas × tinggi prisma', 'Luas permukaan' => 'L = 2 × luas alas + luas selimut'],
        'keterangan' => 'a = alas segitiga; ts = tinggi segitiga; tinggi prisma adalah jarak antara kedua alas segitiga.',
        'budaya' => 'Materi yang dikirim mencantumkan joli jempana atau tandu sebagai contoh pengamatan. Amati bagian-bagian tandu dan tentukan bagian mana yang bentuknya mendekati prisma segitiga; keseluruhan benda belum tentu berbentuk prisma.'
    ]
];
$questions = [
    ['q'=>'Berapa jumlah sisi pada balok?', 'opts'=>['4 sisi','6 sisi','8 sisi'], 'answer'=>1, 'why'=>'Balok memiliki 6 sisi.'],
    ['q'=>'Ciri utama kubus adalah...', 'opts'=>['Semua rusuk sama panjang','Memiliki alas lingkaran','Tidak memiliki titik sudut'], 'answer'=>0, 'why'=>'Kubus memiliki 12 rusuk yang sama panjang.'],
    ['q'=>'Rumus volume balok adalah...', 'opts'=>['π × r² × t','p × l × t','6 × s²'], 'answer'=>1, 'why'=>'Volume balok diperoleh dari panjang × lebar × tinggi.'],
    ['q'=>'Tabung memiliki berapa titik sudut?', 'opts'=>['0','2','8'], 'answer'=>0, 'why'=>'Tabung tidak memiliki titik sudut.'],
    ['q'=>'Rumus luas alas prisma segitiga adalah...', 'opts'=>['a × t','½ × a × ts','π × r²'], 'answer'=>1, 'why'=>'Luas segitiga adalah ½ × alas × tinggi segitiga.'],
    ['q'=>'Jika sisi kubus 3 cm, berapa volumenya?', 'opts'=>['9 cm³','18 cm³','27 cm³'], 'answer'=>2, 'why'=>'V = 3 × 3 × 3 = 27 cm³.']
];
$score = null; $feedback = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quiz'])) {
    $score = 0;
    foreach ($questions as $i => $question) {
        $chosen = isset($_POST['answer'][$i]) ? (string)$_POST['answer'][$i] : '';
        $correct = ((string)$question['answer'] === $chosen);
        if ($correct) $score++;
        $feedback[$i] = ['correct'=>$correct, 'chosen'=>$chosen, 'why'=>$question['why']];
    }
}
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Media pembelajaran etnomatematika untuk mengenal balok, kubus, tabung, dan prisma segitiga melalui budaya.">
    <title>EtnoMatematika | Belajar dari Budaya</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <a class="brand" href="index.php">Etno<span>Matematika</span></a>
    <nav aria-label="Navigasi utama">
        <a href="index.php#beranda">Beranda</a><a href="index.php#materi">Materi</a><a href="index.php#latihan">Latihan</a><a href="index.php#tentang">Tentang</a>
    </nav>
</header>
<main>
    <section class="hero" id="beranda">
        <div class="hero-copy">
            <span class="eyebrow">BELAJAR MATEMATIKA BERBASIS BUDAYA</span>
            <h1>Matematika dekat dengan <em>kehidupan kita.</em></h1>
            <p>Kenali bangun ruang melalui benda, kerajinan, dan budaya di sekitar. Pelajari pengertian, sifat, rumus, serta contoh pengamatannya.</p>
            <a class="btn" href="#materi">Mulai Belajar <span aria-hidden="true">→</span></a>
            <a class="text-link" href="#latihan">Coba latihan</a>
        </div>
        <div class="hero-card">
            <img src="assets/peti-etnomatematika.jpg" alt="Peti tradisional sebagai contoh benda yang mendekati bentuk balok">
            <div class="image-caption"><span class="caption-icon">▰</span><div><strong>Amati benda di sekitar</strong><p>Peti tradisional · Contoh bentuk balok</p></div></div>
        </div>
    </section>

    <section class="section" id="materi">
        <div class="section-heading"><span class="eyebrow">01 / MATERI</span><h2>Kenali empat bangun ruang</h2><p>Materi dirangkum dari dokumen yang kamu kirim. Pilih kartu untuk membaca pengertian, sifat, rumus, dan hubungan dengan budaya.</p></div>
        <div class="material-grid">
            <a class="material-card" href="?bangun=balok#detail"><div class="shape shape-balok">▰</div><span class="card-tag">BANGUN RUANG</span><h3>Balok</h3><p>Peti penyimpanan dan kaca penyimpanan baju adat.</p><span class="card-action">Pelajari balok ↗</span></a>
            <a class="material-card" href="?bangun=kubus#detail"><div class="shape shape-kubus">⬜</div><span class="card-tag">BANGUN RUANG</span><h3>Kubus</h3><p>Bangun dengan enam sisi persegi yang sama besar.</p><span class="card-action">Pelajari kubus ↗</span></a>
            <a class="material-card" href="?bangun=tabung#detail"><div class="shape shape-tabung">▮</div><span class="card-tag">BANGUN RUANG</span><h3>Tabung</h3><p>Kuluk atau mahkota penutup kepala pengantin pria.</p><span class="card-action">Pelajari tabung ↗</span></a>
            <a class="material-card" href="?bangun=prisma#detail"><div class="shape shape-prisma">△</div><span class="card-tag">BANGUN RUANG</span><h3>Prisma Segitiga</h3><p>Amati bentuk bagian pada joli jempana atau tandu.</p><span class="card-action">Pelajari prisma ↗</span></a>
        </div>
    </section>

    <?php if (isset($data[$bangun])): $item = $data[$bangun]; ?>
    <section class="detail-panel" id="detail">
        <div class="detail-visual"><img src="assets/peti-etnomatematika.jpg" alt="Contoh benda budaya untuk pengamatan bentuk geometri"><span>CONTOH PENGAMATAN ETNOMATEMATIKA</span></div>
        <div class="detail-copy">
            <span class="eyebrow">MATERI PILIHAN</span><h2><?=e($item['nama'])?></h2><p><?=e($item['deskripsi'])?></p>
            <h3>Sifat-sifat</h3><ul class="property-list"><?php foreach ($item['sifat'] as $sifat): ?><li><?=e($sifat)?></li><?php endforeach; ?></ul>
            <h3>Rumus penting</h3><div class="formula-list"><?php foreach ($item['rumus'] as $label=>$rumus): ?><div class="formula"><small><?=e($label)?></small><strong><?=e($rumus)?></strong></div><?php endforeach; ?></div>
            <p class="formula-note"><?=e($item['keterangan'])?></p>
            <h3>Hubungan dengan budaya sekitar</h3><p><?=e($item['budaya'])?></p>
            <a class="btn" href="index.php#materi">Pilih materi lain</a>
        </div>
    </section>
    <?php endif; ?>

    <section class="section quiz-section" id="latihan">
        <div class="section-heading"><span class="eyebrow">02 / LATIHAN</span><h2>Uji pemahamanmu</h2><p>Jawab enam pertanyaan. Setelah diperiksa, nilai dan pembahasan akan ditampilkan.</p></div>
        <?php if ($score !== null): ?><div class="score-card"><div class="score-number"><?=$score?>/<?=count($questions)?></div><div><h3><?=$score===count($questions)?'Hebat! Semua jawaban benar.':($score>=4?'Bagus, kamu sudah cukup memahami materi!':'Tetap semangat, baca lagi materi lalu coba kembali.')?></h3><p>Nilai latihan: <strong><?=round($score/count($questions)*100)?>/100</strong></p></div></div><?php endif; ?>
        <form class="quiz-form" method="post" action="index.php#latihan"><input type="hidden" name="quiz" value="1">
            <?php foreach ($questions as $i=>$question): ?><fieldset class="question"><legend><span class="question-number">SOAL <?=$i+1?></span><?=e($question['q'])?></legend><div class="options"><?php foreach ($question['opts'] as $j=>$option): ?><label class="option"><input type="radio" name="answer[<?=$i?>]" value="<?=$j?>" <?=isset($feedback[$i]) && $feedback[$i]['chosen']===(string)$j?'checked':''?>><span><?=e($option)?></span></label><?php endforeach; ?></div><?php if (isset($feedback[$i])): ?><div class="answer-note <?=$feedback[$i]['correct']?'correct':'incorrect'?>"><strong><?=$feedback[$i]['correct']?'✓ Benar!':'Belum tepat.'?></strong> <?=e($feedback[$i]['why'])?></div><?php endif; ?></fieldset><?php endforeach; ?>
            <button class="btn submit-btn" type="submit">Periksa Semua Jawaban →</button>
        </form>
    </section>
    <section class="about" id="tentang"><div><span class="eyebrow">03 / TENTANG</span><h2>Budaya bisa menjadi pintu masuk untuk belajar matematika.</h2></div><p>Etnomatematika menghubungkan konsep matematika dengan aktivitas dan benda dalam budaya. Contoh budaya pada halaman ini mengikuti rangkuman materi yang diberikan. Bentuk benda nyata dapat memiliki detail yang berbeda, sehingga contoh digunakan untuk pengamatan, bukan berarti seluruh benda pasti tepat menyerupai bangun ruang tersebut.</p></section>
</main>
<footer><a class="brand footer-brand" href="index.php">Etno<span>Matematika</span></a><p>Media pembelajaran bangun ruang berbasis budaya · 2026</p><a href="#beranda">Kembali ke atas ↑</a></footer>
</body>
</html>
