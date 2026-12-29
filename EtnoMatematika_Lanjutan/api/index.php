<?php
$bangun = $_GET['bangun'] ?? '';
$data = [
    'balok' => [
        'nama' => 'Balok', 'ikon' => '▰',
        'foto'=>'peti.jpg', 'alt'=>'Peti kayu berukir sebagai contoh bentuk balok',        'contoh' => [
            ['Sebuah peti gamelan memiliki panjang 100 cm, lebar 50 cm, dan tinggi 40 cm. Berapa volumenya?', ['Diketahui: p = 100 cm, l = 50 cm, t = 40 cm', 'V = p × l × t = 100 × 50 × 40', 'V = 200.000 cm³ (200 liter)']],
            ['Berapa luas permukaan peti tersebut?', ['L = 2(pl + pt + lt)', 'L = 2(5.000 + 4.000 + 2.000)', 'L = 22.000 cm²']]
        ],
        'deskripsi' => 'Balok adalah bangun ruang tiga dimensi yang memiliki tiga pasang sisi berbentuk persegi panjang. Setiap pasangan sisi yang berhadapan memiliki bentuk dan ukuran yang sama.',
        'sifat' => ['Memiliki 6 sisi; sisi yang berhadapan sama bentuk dan ukurannya.', 'Memiliki 12 rusuk; rusuk sejajar sama panjang.', 'Memiliki 8 titik sudut.', 'Semua sudutnya siku-siku.'],
        'rumus' => ['Volume' => 'V = p × l × t', 'Luas permukaan' => 'L = 2(pl + pt + lt)'],
        'keterangan' => 'p = panjang, l = lebar, dan t = tinggi.',
        'budaya' => 'Dalam materi etnomatematika Keraton Yogyakarta, contoh benda yang diamati adalah peti penyimpanan dan kaca penyimpanan baju adat. Amati panjang, lebar, dan tinggi benda untuk memahami bentuk balok.'
    ],
    'tabung' => [
        'nama' => 'Tabung', 'ikon' => '▮',
        'foto'=>'kuluk.jpg', 'alt'=>'Dua kuluk berwarna abu-abu dan biru',        'contoh' => [
            ['Sebuah kuluk dimodelkan sebagai tabung dengan jari-jari 10 cm dan tinggi 14 cm. Berapa volumenya? (π = 22/7)', ['Diketahui: r = 10 cm, t = 14 cm', 'V = π × r² × t = 22/7 × 100 × 14', 'V = 4.400 cm³']],
            ['Berapa luas kain yang menutup sisi lengkung kuluk itu?', ['Ls = 2 × π × r × t', 'Ls = 2 × 22/7 × 10 × 14', 'Ls = 880 cm²']]
        ],
        'deskripsi' => 'Tabung adalah bangun ruang tiga dimensi dengan dua bidang lingkaran yang sama besar dan sejajar, serta satu sisi lengkung yang disebut selimut tabung.',
        'sifat' => ['Memiliki 3 sisi: 2 sisi datar berbentuk lingkaran dan 1 sisi lengkung.', 'Memiliki 2 rusuk lengkung berbentuk lingkaran.', 'Tidak memiliki titik sudut.', 'Jika dibuka, selimut tabung berbentuk persegi panjang.'],
        'rumus' => ['Luas alas' => 'La = π × r²', 'Volume' => 'V = π × r² × t', 'Keliling alas' => 'K = 2 × π × r', 'Luas selimut' => 'Ls = 2 × π × r × t', 'Luas permukaan' => 'L = 2 × π × r² + 2 × π × r × t'],
        'keterangan' => 'π ≈ 3,14 atau 22/7; r = jari-jari; t = tinggi tabung.',
        'budaya' => 'Kuluk adalah penutup kepala dalam busana adat Jawa, antara lain dipakai pengantin pria. Bentuknya mendekati tabung. Coba amati: lingkaran atas kuluk lebih kecil daripada lingkaran bawahnya, sehingga lebih tepat disebut kerucut terpancung. Dalam perhitungan di sini kuluk dimodelkan sebagai tabung.'
    ],
    'prisma' => [
        'nama' => 'Prisma Segitiga', 'ikon' => '△',
        'foto'=>'joli.jpg', 'alt'=>'Atap joli jempana berbahan kayu',        'contoh' => [
            ['Atap sebuah miniatur joli dimodelkan sebagai prisma segitiga: alas segitiga 60 cm, tinggi segitiga 20 cm, panjang prisma 80 cm. Berapa volumenya?', ['Luas alas = ½ × 60 × 20 = 600 cm²', 'V = luas alas × tinggi prisma = 600 × 80', 'V = 48.000 cm³']]
        ],
        'deskripsi' => 'Prisma segitiga adalah bangun ruang dengan dua sisi berbentuk segitiga yang sama besar dan sejajar, serta tiga sisi tegak berbentuk persegi panjang.',
        'sifat' => ['Memiliki 5 sisi: 2 segitiga dan 3 persegi panjang.', 'Memiliki 9 rusuk.', 'Memiliki 6 titik sudut.', 'Bentuk alas dan tutupnya adalah segitiga yang sama besar dan sejajar.'],
        'rumus' => ['Luas alas' => 'La = ½ × a × ts', 'Volume' => 'V = luas alas × tinggi prisma', 'Luas permukaan' => 'L = 2 × luas alas + luas selimut'],
        'keterangan' => 'a = alas segitiga; ts = tinggi segitiga; tinggi prisma adalah jarak antara kedua alas segitiga.',
        'budaya' => 'Joli jempana adalah tandu yang digunakan dalam tradisi keraton. Atapnya yang miring mengingatkan pada prisma segitiga. Coba amati: ujung atap pada foto juga miring (bentuk limasan), jadi prisma segitiga hanyalah model pendekatannya.'
    ]
];
$questions = [
    ['img'=>'svg:balok', 'hint'=>'Hitung semua bidang: depan, belakang, kiri, kanan, atas, bawah.', 'q'=>'Berapa jumlah sisi pada balok?', 'opts'=>['4 sisi','6 sisi','8 sisi'], 'answer'=>1, 'why'=>'Balok memiliki 6 sisi.'],
    ['img'=>'svg:balok', 'hint'=>'Volume memakai tiga ukuran balok.', 'q'=>'Rumus volume balok adalah...', 'opts'=>['π × r² × t','p × l × t','6 × s²'], 'answer'=>1, 'why'=>'Volume balok diperoleh dari panjang × lebar × tinggi.'],
    ['img'=>'svg:tabung', 'hint'=>'Perhatikan: adakah ujung runcing pada tabung?', 'q'=>'Tabung memiliki berapa titik sudut?', 'opts'=>['0','2','8'], 'answer'=>0, 'why'=>'Tabung tidak memiliki titik sudut.'],
    ['img'=>'svg:prisma', 'hint'=>'Alasnya segitiga. Ingat rumus luas segitiga.', 'q'=>'Rumus luas alas prisma segitiga adalah...', 'opts'=>['a × t','½ × a × ts','π × r²'], 'answer'=>1, 'why'=>'Luas segitiga adalah ½ × alas × tinggi segitiga.'],
    ['img'=>'svg:balok:40 cm:30 cm:25 cm', 'hint'=>'Kalikan panjang, lebar, dan tinggi.', 'q'=>'Sebuah peti penyimpanan berbentuk balok memiliki panjang 40 cm, lebar 30 cm, dan tinggi 25 cm. Volume peti tersebut adalah ....', 'opts'=>['20.000 cm³','25.000 cm³','30.000 cm³','35.000 cm³'], 'answer'=>2, 'why'=>'Volume balok = p × l × t = 40 × 30 × 25 = 30.000 cm³.'],
    ['img'=>'svg:balok', 'hint'=>'Titik sudut adalah pertemuan rusuk. Hitung bagian atas lalu bawah.', 'q'=>'Berdasarkan sifat-sifatnya, balok memiliki jumlah titik sudut sebanyak ....', 'opts'=>['6','8','10','12'], 'answer'=>1, 'why'=>'Balok memiliki 8 titik sudut.'],
    ['img'=>'svg:tabung:r = 7 cm:t = 15 cm', 'hint'=>'V = π × r² × t. Angka 7 bisa dicoret dengan penyebut 22/7.', 'q'=>'Sebuah kuluk berbentuk menyerupai tabung memiliki jari-jari 7 cm dan tinggi 15 cm. Volume kuluk tersebut adalah .... Gunakan π = 22/7.', 'opts'=>['1.540 cm³','1.960 cm³','2.310 cm³','2.520 cm³'], 'answer'=>2, 'why'=>'Volume tabung = π × r² × t = 22/7 × 7 × 7 × 15 = 2.310 cm³.'],
    ['img'=>'svg:tabung', 'hint'=>'Hitung sisi datar dan sisi lengkungnya.', 'q'=>'Berdasarkan materi, tabung memiliki ....', 'opts'=>['3 sisi, 2 rusuk, dan tidak memiliki titik sudut','4 sisi, 4 rusuk, dan 2 titik sudut','6 sisi, 12 rusuk, dan 8 titik sudut','5 sisi, 9 rusuk, dan 6 titik sudut'], 'answer'=>0, 'why'=>'Tabung memiliki 3 sisi, 2 rusuk lengkung, dan tidak memiliki titik sudut.'],
    ['img'=>'svg:prisma:12 cm:8 cm:20 cm', 'hint'=>'Cari luas segitiga dahulu, lalu kalikan panjang prisma.', 'q'=>'Sebuah joli jempana berbentuk prisma segitiga memiliki alas segitiga dengan panjang 12 cm dan tinggi 8 cm. Jika panjang prisma 20 cm, volumenya adalah ....', 'opts'=>['640 cm³','720 cm³','960 cm³','1.120 cm³'], 'answer'=>2, 'why'=>'Luas alas = ½ × 12 × 8 = 48 cm². Volume prisma = 48 × 20 = 960 cm³.']
];
function ikon($n, $cls = '') {
    static $p = [
        'tugu' => '<path d="M32 3l3 8h-6zM28 13h8l2 30H26zM23 43h18v6H23zM19 49h26v6H19zM13 55h38v6H13z"/><circle cx="32" cy="12" r="3"/>',
        'gunungan' => '<path d="M32 2C27 14 10 26 10 42c0 8 6 13 14 13h5v7h6v-7h5c8 0 14-5 14-13C54 26 37 14 32 2zm0 14c4 8 13 16 14 25-5-4-9-3-11 1V30h-6v12c-2-4-6-5-11-1 1-9 10-17 14-25z"/>',
        'blangkon' => '<path d="M10 40c0-17 9-27 23-27 13 0 21 10 21 27-13-6-31-6-44 0zM8 43c14-7 34-7 48 0l-2 7c-13-6-31-6-44 0zM52 36c8-2 10 4 8 10l-6-3z"/>',
        'gong' => '<path d="M6 6h52v6H6zM8 12h5v48H8zM51 12h5v48h-5zM20 12h2v10h-2zM42 12h2v10h-2z"/><path d="M32 18a18 18 0 1 0 .1 0zm0 11a7 7 0 1 1-.1 0z" fill-rule="evenodd"/>',
        'joglo' => '<path d="M24 8h16l5 14H19zM17 23h30l15 13H2zM9 38h5v18H9zM23 38h5v18h-5zM36 38h5v18h-5zM50 38h5v18h-5zM4 56h56v5H4z"/>',
        'andong' => '<path d="M8 14h34v5H8zM11 19h3v14h-3zM36 19h3v14h-3zM8 33h38l6-8h8v4h-6l-6 12H8z"/><g fill="none" stroke="currentColor" stroke-width="4"><circle cx="17" cy="49" r="10"/><circle cx="43" cy="50" r="9"/></g>',
        'kawung' => '<ellipse cx="32" cy="16" rx="9" ry="14"/><ellipse cx="32" cy="48" rx="9" ry="14"/><ellipse cx="16" cy="32" rx="14" ry="9"/><ellipse cx="48" cy="32" rx="14" ry="9"/><circle cx="32" cy="32" r="4"/>',
    ];
    return '<svg class="ikon '.$cls.'" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">'.$p[$n].'</svg>';
}
function gambar($kode) {
    $a = explode(':', $kode);
    if ($a[0] !== 'svg') {
        $alt = $a[0] === 'kuluk' ? 'Foto kuluk' : 'Foto peti kayu berukir';
        return '<img src="assets/'.$a[0].'.jpg" alt="'.$alt.'" loading="lazy">';
    }
    $t = function ($x, $y, $s) { return '<text x="'.$x.'" y="'.$y.'" text-anchor="middle">'.$s.'</text>'; };
    $u = isset($a[2]);
    if ($a[1] === 'balok') {
        $g = '<path class="f1" d="M40 60h130v80H40z"/><path class="f2" d="M40 60l40-30h130l-40 30z"/><path class="f3" d="M170 60l40-30v80l-40 30z"/>'
           . $t(105, 160, $u ? $a[2] : 'p') . $t(215, 138, $u ? $a[3] : 'l') . $t(20, 105, $u ? $a[4] : 't');
    } elseif ($a[1] === 'tabung') {
        $g = '<path class="f1" d="M70 40v95c0 26 100 26 100 0V40z"/><ellipse class="f2" cx="120" cy="40" rx="50" ry="19"/><path d="M120 40h50"/>'
           . $t(146, 15, $u ? $a[2] : 'r') . $t($u ? 205 : 190, 95, $u ? $a[3] : 't');
    } else {
        $g = '<path class="f2" d="M75 35h115l45 95H120z"/><path class="f1" d="M30 130l45-95 45 95z"/><path class="f3" d="M30 130h90l115 0"/><path stroke-dasharray="4 4" d="M75 35v95"/>'
           . $t(75, 150, $u ? $a[2] : 'a') . $t($u ? 75 : 66, 108, $u ? $a[3] : 'ts') . $t(178, 150, $u ? $a[4] : 'tinggi prisma');
    }
    return '<svg class="diagram" viewBox="-10 0 260 170" role="img" aria-label="Diagram '.$a[1].'">'.$g.'</svg>';
}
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
    <meta name="description" content="Media pembelajaran etnomatematika untuk mengenal balok, tabung, dan prisma segitiga melalui budaya.">
    <title>Bangun Ruang Etnomatematika | Belajar dari Budaya</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>
<header>
    <a class="brand" href="index.php"><?=ikon('gunungan')?>Bangun Ruang <span>Etnomatematika</span></a>
    <nav aria-label="Navigasi utama">
        <a href="index.php#beranda">Beranda</a><a href="index.php#petunjuk">Petunjuk</a><a href="index.php#materi">Materi</a><a href="index.php#latihan">Latihan</a><a href="index.php#tentang">Tentang</a>
    </nav>
</header>
<nav class="stepper" id="stepper" aria-label="Langkah belajar" hidden></nav>
<main>
    <section class="hero" id="beranda" data-title="Beranda">
        <div class="hero-copy">
            <span class="eyebrow">SUGENG RAWUH · BELAJAR BERSAMA BUDAYA JOGJA</span>
            <h1>Bangun Ruang <em>Etnomatematika.</em></h1>
            <p>Kenali bangun ruang melalui benda, kerajinan, dan budaya di sekitar. Pelajari pengertian, sifat, rumus, serta contoh pengamatannya.</p>
            <a class="btn" href="#petunjuk">Mulai Belajar <span aria-hidden="true">→</span></a>
        </div>
        <div class="hero-card">
            <img src="assets/peti.jpg" alt="Peti kayu berukir sebagai contoh bentuk balok">
            <div class="image-caption"><span class="caption-icon"><?=ikon('joglo')?></span><div><strong>Amati benda di sekitar</strong><p>Peti kayu berukir · Contoh bentuk balok</p></div></div>
        </div>
    </section>

    <div class="ikon-strip" data-with="beranda"><?php foreach (['tugu'=>'Tugu Jogja','gunungan'=>'Gunungan','blangkon'=>'Blangkon','gong'=>'Gong','joglo'=>'Joglo','andong'=>'Andong','kawung'=>'Batik Kawung'] as $k=>$nama): ?><figure><?=ikon($k)?><figcaption><?=$nama?></figcaption></figure><?php endforeach; ?></div>

    <section class="section guide" id="petunjuk" data-title="Petunjuk">
        <div class="section-heading"><?=ikon('blangkon','heading-icon')?><span class="eyebrow">PETUNJUK PENGGUNAAN</span><h2>Cara belajar di web ini</h2></div>
        <ol class="steps">
            <li><?=ikon('tugu')?><h3>Ikuti urutannya</h3><p>Tekan “Lanjut” untuk membuka langkah berikutnya, satu per satu.</p></li>
            <li><?=ikon('joglo')?><h3>Pelajari materi</h3><p>Balok, lalu Tabung, lalu Prisma Segitiga. Amati foto, sifat, dan rumusnya.</p></li>
            <li><?=ikon('kawung')?><h3>Simak contoh soal</h3><p>Coba hitung sendiri, lalu buka pembahasannya.</p></li>
            <li><?=ikon('gong')?><h3>Kerjakan latihan</h3><p>Soal muncul satu per satu. Jawab dulu untuk membuka soal berikutnya.</p></li>
        </ol>
    </section>

    <?php $urut = 0; foreach ($data as $bangun => $item): $urut++; ?>
    <section class="detail-panel" id="<?=$bangun?>" data-title="<?=e($item['nama'])?>">
        <div class="detail-visual"><img src="assets/<?=e($item['foto'])?>" alt="<?=e($item['alt'])?>"><span>CONTOH PENGAMATAN ETNOMATEMATIKA</span><?=gambar('svg:'.$bangun)?><div class="side-icons"><?php foreach (['gunungan','tugu','blangkon','gong','joglo','andong'] as $k) echo ikon($k); ?></div></div>
        <div class="detail-copy">
            <span class="eyebrow">MATERI <?=$urut?> DARI <?=count($data)?></span><h2><?=e($item['nama'])?></h2><p><?=e($item['deskripsi'])?></p>
            <h3>Sifat-sifat</h3><ul class="property-list"><?php foreach ($item['sifat'] as $sifat): ?><li><?=e($sifat)?></li><?php endforeach; ?></ul>
            <h3>Rumus penting</h3><div class="formula-list"><?php foreach ($item['rumus'] as $label=>$rumus): ?><div class="formula"><small><?=e($label)?></small><strong><?=e($rumus)?></strong></div><?php endforeach; ?></div>
            <p class="formula-note"><?=e($item['keterangan'])?></p>
            <h3>Hubungan dengan budaya sekitar</h3><p><?=e($item['budaya'])?></p>
            <h3>Contoh soal</h3><?php foreach ($item['contoh'] as $n=>$c): ?><div class="example"><p><strong>Contoh <?=$n+1?>.</strong> <?=e($c[0])?></p><details><summary>Lihat pembahasan</summary><?php foreach ($c[1] as $baris): ?><div><?=e($baris)?></div><?php endforeach; ?></details></div><?php endforeach; ?>
        </div>
    </section>
    <?php endforeach; ?>

    <section class="section quiz-section" id="latihan" data-title="Latihan">
        <?php foreach (['left','right'] as $sisi): ?><div class="rail rail-<?=$sisi?>" aria-hidden="true"><?php foreach (['gunungan','tugu','kawung','blangkon','gong','andong','joglo','gunungan','tugu','kawung','blangkon','gong'] as $k) echo ikon($k); ?></div><?php endforeach; ?>
        <div class="section-heading"><?=ikon('gong','heading-icon')?><span class="eyebrow">LATIHAN</span><h2>Uji pemahamanmu</h2><p>Jawab sembilan pertanyaan tentang balok, tabung, dan prisma segitiga. Setiap jawaban langsung diberi umpan balik dan pembahasan.</p></div>
        <?php if ($score !== null): ?><div class="score-card"><div class="score-number"><?=$score?>/<?=count($questions)?></div><div><h3><?=$score===count($questions)?'Hebat! Semua jawaban benar.':($score>=6?'Bagus, kamu sudah cukup memahami materi!':'Tetap semangat, baca lagi materi lalu coba kembali.')?></h3><p>Nilai latihan: <strong><?=round($score/count($questions)*100)?>/100</strong></p></div></div><?php endif; ?>
        <div class="progress" id="progress" hidden><?=ikon('andong')?><div><strong id="progress-text">Terjawab 0 dari <?=count($questions)?></strong><div class="bar"><i id="bar"></i></div></div></div>
        <form class="quiz-form" method="post" action="index.php#latihan"><input type="hidden" name="quiz" value="1">
            <?php foreach ($questions as $i=>$question): ?><fieldset class="question" data-answer="<?=$question['answer']?>" data-why="<?=e($question['why'])?>"><legend><span class="question-number">SOAL <?=$i+1?></span><?=e($question['q'])?></legend><div class="q-figure"><?=gambar($question['img'])?></div><details class="hint"><summary>Butuh petunjuk?</summary><?=e($question['hint'])?></details><div class="options"><?php foreach ($question['opts'] as $j=>$option): ?><label class="option"><input type="radio" name="answer[<?=$i?>]" value="<?=$j?>" <?=isset($feedback[$i]) && $feedback[$i]['chosen']===(string)$j?'checked':''?>><span><?=e($option)?></span></label><?php endforeach; ?></div><?php if (isset($feedback[$i])): ?><div class="answer-note <?=$feedback[$i]['correct']?'correct':'incorrect'?>"><strong><?=$feedback[$i]['correct']?'✓ Benar!':'Belum tepat.'?></strong> <?=e($feedback[$i]['why'])?></div><?php endif; ?><div class="live" aria-live="polite"></div></fieldset><?php endforeach; ?>
            <div class="q-nav" id="q-nav" hidden><button type="button" class="btn alt" id="q-prev">← Soal sebelumnya</button><button type="button" class="btn" id="q-next">Soal berikutnya →</button></div>
            <div class="result" id="result" aria-live="polite" hidden></div>
            <button class="btn submit-btn" type="submit" id="submit">Periksa Semua Jawaban →</button>
            <a class="btn" id="retry" href="index.php#latihan">↻ Ulangi latihan</a>
        </form>
    </section>
    <section class="about" id="tentang" data-title="Tentang"><div><span class="eyebrow">TENTANG</span><h2>Budaya bisa menjadi pintu masuk untuk belajar matematika.</h2></div><p>Etnomatematika menghubungkan konsep matematika dengan aktivitas dan benda dalam budaya. Contoh budaya pada halaman ini diambil dari lingkungan budaya Yogyakarta. Bentuk benda nyata dapat memiliki detail yang berbeda, sehingga contoh digunakan untuk pengamatan, bukan berarti seluruh benda pasti tepat menyerupai bangun ruang tersebut.</p></section>
    <div class="pager" id="pager" hidden><button type="button" class="btn alt" id="prev">← Kembali</button><span id="pos"></span><button type="button" class="btn" id="next">Lanjut →</button><p id="lock-note"></p></div>
</main>
<div class="batik" aria-hidden="true"><?php for ($i=0;$i<24;$i++) echo ikon($i%2 ? 'gunungan' : 'kawung'); ?></div>
<footer><a class="brand footer-brand" href="index.php">Bangun Ruang <span>Etnomatematika</span></a><p>Media pembelajaran bangun ruang berbasis budaya · 2026 · <a href="https://commons.wikimedia.org/wiki/File:Kraton_Yogyakarta_Pagelaran.jpg" target="_blank" rel="noopener">Sumber foto latar: Wikimedia Commons</a></p><a href="#beranda">Kembali ke Beranda</a></footer>
<script>
(function () {
    var qs = [].slice.call(document.querySelectorAll('.question'));
    var done = 0, benar = 0;
    var pujian = ['Pinter tenan! 🎉', 'Mantap, tepat sekali! ⭐', 'Jos! Lanjutkan! 👏'];
    var semangat = ['Belum tepat, ora opo-opo. 💪', 'Hampir! Cermati lagi pembahasannya. 🔎'];
    var progress = document.getElementById('progress');
    var result = document.getElementById('result');
    progress.hidden = false;
    document.getElementById('submit').hidden = true;
    document.querySelectorAll('.answer-note, .score-card').forEach(function (n) { n.remove(); });
    var form = document.querySelector('.quiz-form');
    form.addEventListener('submit', function (ev) { ev.preventDefault(); });
    document.getElementById('retry').addEventListener('click', function (ev) {
        ev.preventDefault();
        done = benar = 0;
        form.reset();
        qs.forEach(function (q) {
            q.classList.remove('is-right', 'is-wrong');
            q.querySelector('.live').innerHTML = '';
            q.querySelectorAll('input').forEach(function (i) { i.disabled = false; i.checked = false; i.parentNode.classList.remove('right', 'wrong'); });
        });
        result.hidden = true;
        update();
        document.getElementById('latihan').scrollIntoView();
    });
    function update() {
        document.getElementById('progress-text').textContent = 'Terjawab ' + done + ' dari ' + qs.length + ' · Benar ' + benar;
        document.getElementById('bar').style.width = (done / qs.length * 100) + '%';
    }
    function answer(q, input) {
        var key = q.getAttribute('data-answer');
        var ok = input.value === key;
        var inputs = q.querySelectorAll('input');
        inputs.forEach(function (i) { i.disabled = true; if (i.value === key) i.parentNode.classList.add('right'); });
        if (!ok) input.parentNode.classList.add('wrong');
        q.classList.add(ok ? 'is-right' : 'is-wrong');
        var list = ok ? pujian : semangat;
        var note = document.createElement('div');
        note.className = 'answer-note ' + (ok ? 'correct' : 'incorrect');
        var head = document.createElement('strong');
        head.textContent = list[done % list.length];
        note.appendChild(head);
        note.appendChild(document.createTextNode(' ' + q.getAttribute('data-why')));
        q.querySelector('.live').appendChild(note);
        done++; if (ok) benar++;
        update();
        if (done === qs.length) {
            var nilai = Math.round(benar / qs.length * 100);
            var bintang = nilai === 100 ? 3 : nilai >= 70 ? 2 : nilai >= 40 ? 1 : 0;
            result.textContent = '⭐'.repeat(bintang) + ' Nilai kamu ' + nilai + '/100. ' + (nilai === 100 ? 'Sempurna!' : nilai >= 70 ? 'Bagus sekali, sedikit lagi sempurna.' : 'Baca lagi materinya, lalu coba ulang ya.');
            result.hidden = false;
        }
    }
    qs.forEach(function (q) {
        q.querySelectorAll('input').forEach(function (i) {
            i.checked = false;
            i.addEventListener('change', function () { answer(q, i); });
        });
    });
    update();
})();
</script>
<script>
(function () {
    var steps = [].slice.call(document.querySelectorAll('[data-title]'));
    var qs = [].slice.call(document.querySelectorAll('.question'));
    var stepper = document.getElementById('stepper'), pager = document.getElementById('pager');
    var prev = document.getElementById('prev'), next = document.getElementById('next');
    var quiz = steps.findIndex(function (s) { return s.id === 'latihan'; });
    var cur = 0, max = 0, q = 0;
    try { max = Math.min(+sessionStorage.getItem('langkah') || 0, quiz); } catch (e) {}

    document.body.classList.add('bertahap');
    stepper.hidden = pager.hidden = false;
    document.getElementById('q-nav').hidden = false;

    var tabs = steps.map(function (s, i) {
        var b = document.createElement('button');
        b.type = 'button';
        b.innerHTML = '<i>' + (i + 1) + '</i><span></span>';
        b.querySelector('span').textContent = s.getAttribute('data-title');
        b.addEventListener('click', function () { go(i, true); });
        stepper.appendChild(b);
        return b;
    });

    function answered(el) { return el.classList.contains('is-right') || el.classList.contains('is-wrong'); }
    function allDone() { return qs.every(answered); }

    function paint() {
        tabs.forEach(function (b, i) {
            b.disabled = i > max;
            b.className = i === cur ? 'aktif' : i < max ? 'selesai' : '';
            if (i === cur) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current');
        });
        var locked = cur === quiz && !allDone();
        prev.disabled = cur === 0;
        document.getElementById('retry').hidden = !allDone();
        next.disabled = locked;
        next.style.visibility = cur === steps.length - 1 ? 'hidden' : '';
        document.getElementById('pos').textContent = 'Langkah ' + (cur + 1) + ' dari ' + steps.length;
        document.getElementById('lock-note').textContent = locked ? 'Jawab semua soal untuk membuka langkah berikutnya.' : '';
        qs.forEach(function (el, i) { el.hidden = i !== q; });
        document.getElementById('q-prev').disabled = q === 0;
        var qn = document.getElementById('q-next');
        qn.hidden = q === qs.length - 1;
        qn.disabled = !answered(qs[q]);
    }

    function go(i, scroll) {
        if (i < 0 || i >= steps.length || i > max) return;
        cur = i;
        steps.forEach(function (s, k) { s.classList.toggle('sembunyi', k !== i); });
        document.querySelectorAll('[data-with]').forEach(function (el) {
            el.classList.toggle('sembunyi', el.getAttribute('data-with') !== steps[i].id);
        });
        paint();
        var tab = tabs[i];
        stepper.scrollLeft = tab.offsetLeft - stepper.clientWidth / 2 + tab.clientWidth / 2;
        if (scroll) window.scrollTo(0, 0);
    }

    function forward() {
        if (cur === quiz && !allDone()) return;
        max = Math.max(max, cur + 1);
        try { sessionStorage.setItem('langkah', max); } catch (e) {}
        go(cur + 1, true);
    }

    next.addEventListener('click', forward);
    prev.addEventListener('click', function () { go(cur - 1, true); });
    document.getElementById('q-next').addEventListener('click', function () { q++; paint(); });
    document.getElementById('q-prev').addEventListener('click', function () { q--; paint(); });
    qs.forEach(function (el) { el.addEventListener('change', paint); });
    document.getElementById('retry').addEventListener('click', function () { q = 0; paint(); });
    document.addEventListener('click', function (ev) {
        var a = ev.target.closest('a');
        if (!a || a.id === 'retry') return;
        var href = a.getAttribute('href') || '';
        if (a.classList.contains('brand') || href === '#beranda') { ev.preventDefault(); go(0, true); }
        else if (href === '#petunjuk') { ev.preventDefault(); forward(); }
    });
    go(0, false);
})();
</script>
</body>
</html>
