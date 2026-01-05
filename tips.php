<?php
// kategori dari hasil diagnosa: depresi/cemas/stres/umum
$kategori = $_GET['kategori'] ?? '';
$kategori = in_array($kategori, ['depresi','cemas','stres','umum']) ? $kategori : '';

$judulKategori = [
  'depresi' => 'Depresi',
  'cemas' => 'Kecemasan',
  'stres' => 'Stres',
  'umum' => 'Keluhan Umum',
];

// mapping rekomendasi artikel (kamu bisa tambah/ubah link kapan saja)
$rekomendasi = [
  'depresi' => [
    ['Istirahat yang cukup untuk meminimalisir depresi', 'https://www.klikdokter.com/psikologi/kesehatan-mental/istirahat-untuk-meminimalisir-depresi'],
    ['Me time bisa menjaga kesehatan mental', 'https://www.halodoc.com/artikel/me-time-bisa-menjaga-kesehatan-mental-ini-faktanya?srsltid=AfmBOopzV1zhI0I-WRSSe1Cg8nd8GsHagF6GD_JSqeFoV9sylNsjtuzb'],
    ['Cari bantuan profesional', 'https://www.halodoc.com/artikel/mengenal-tugas-dan-peran-konselor-kesehatan-mental?srsltid=AfmBOorx1hgk5g1awhGrDidqYYMEVWlOyluujvioBRdzg2uxWD8dAvmy'],
  ],
  'cemas' => [
    ['Bercerita dengan orang terdekat', 'https://stekom.ac.id/artikel/manfaat-berbagi-cerita-untuk-menjaga-kesehatan-mental'],
    ['Me time bisa menjaga kesehatan mental', 'https://www.halodoc.com/artikel/me-time-bisa-menjaga-kesehatan-mental-ini-faktanya?srsltid=AfmBOopzV1zhI0I-WRSSe1Cg8nd8GsHagF6GD_JSqeFoV9sylNsjtuzb'],
    ['Cari bantuan profesional', 'https://www.halodoc.com/artikel/mengenal-tugas-dan-peran-konselor-kesehatan-mental?srsltid=AfmBOorx1hgk5g1awhGrDidqYYMEVWlOyluujvioBRdzg2uxWD8dAvmy'],
  ],
  'stres' => [
    ['Pola makan sehat & olahraga teratur', 'https://www.halodoc.com/artikel/pola-makan-dan-olahraga-yang-tepat-bantu-jaga-kesehatan-mental'],
    ['Bangun hubungan sosial positif', 'https://rsjrw.id/artikel/kesehatan-mental-dan-hubungan-sosial-bagaimana-menjaga-keseimbangan'],
    ['Cari bantuan profesional', 'https://www.halodoc.com/artikel/mengenal-tugas-dan-peran-konselor-kesehatan-mental?srsltid=AfmBOorx1hgk5g1awhGrDidqYYMEVWlOyluujvioBRdzg2uxWD8dAvmy'],
  ],
  'umum' => [
    ['Istirahat yang cukup', 'https://www.klikdokter.com/psikologi/kesehatan-mental/istirahat-untuk-meminimalisir-depresi'],
    ['Pola makan sehat & olahraga teratur', 'https://www.halodoc.com/artikel/pola-makan-dan-olahraga-yang-tepat-bantu-jaga-kesehatan-mental'],
    ['Bangun hubungan sosial positif', 'https://rsjrw.id/artikel/kesehatan-mental-dan-hubungan-sosial-bagaimana-menjaga-keseimbangan'],
  ],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tips Kesehatan Mental</title>
  <link rel="stylesheet" href="assets/landing.css" />
</head>

<body class="app tips-page">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand"><span class="logo-round">🧠</span> deteksi dini</div>
    <nav>
      <a href="index.php">Beranda</a>
      <a href="konsultasi.php">Konsultasi</a>
      <a href="dashboard.php">dashboard</a>
      <a href="riwayat.php">Riwayat</a>
      <a href="tips.php" class="active">Tips</a>
    </nav>
  </aside>

  <main class="content">

    <div class="tips-wrapper">

      <h1 class="title">💡 Tips Menjaga Kesehatan Mental</h1>
      <p class="subtitle">Langkah sederhana untuk menjaga keseimbangan emosi dan pikiran.</p>

      <!-- BLOK REKOMENDASI SESUAI HASIL -->
      <?php if ($kategori): ?>
        <div class="tip-card-new reveal" style="border-left:6px solid var(--nami-green);">
          <h3>📌 Rekomendasi untuk: <?= htmlspecialchars($judulKategori[$kategori]) ?></h3>
          <p>Berikut artikel yang relevan dengan hasil diagnosa kamu:</p>
          <ul style="margin-top:10px; padding-left:18px; line-height:1.8;">
            <?php foreach ($rekomendasi[$kategori] as $a): ?>
              <li>
                <a href="<?= htmlspecialchars($a[1]) ?>" target="_blank">
                  <?= htmlspecialchars($a[0]) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
        <div class="tip-card">
          <h3><a href="https://www.klikdokter.com/psikologi/kesehatan-mental/istirahat-untuk-meminimalisir-depresi" target="_blank">1. Istirahat yang Cukup 💤</a></h3>
          <p>Tidur 7–8 jam per malam agar tubuh dan pikiranmu segar.</p>
        </div>

        <div class="tip-card">
          <h3><a href="https://stekom.ac.id/artikel/manfaat-berbagi-cerita-untuk-menjaga-kesehatan-mental" target="_blank">2. Bercerita dengan Orang Terdekat 🗣️</a></h3>
          <p>Bercerita sebagai Salah Satu Solusi untuk Mencegah Gangguan Mental.
            Seseorang dapat dikatakan memiliki kondisi mental yang baik apabila memiliki ketenangan jiwa dalam menjalani hidupnya. Sebaliknya, seseorang yang kesehatan mentalnya terganggu akan merasa kesulitan dalam mengendalikan emosinya yang dapat memengaruhi hubungannya dengan orang lain, kemampuannya dalam berpikir, atau bahkan memicu munculnya keinginan untuk melukai diri sendiri.</p>
        </div>

        <div class="tip-card">
          <h3><a href="https://www.halodoc.com/artikel/pola-makan-dan-olahraga-yang-tepat-bantu-jaga-kesehatan-mental" target="_blank">3. Pola makan yang sehat, bergizi dan olahraga yang teratur</a></h3>
          <p>Pola Makan Sehat:
            Makanlah makanan yang mengandung nutrisi lengkap dan seimbang termasuk: 
            Karbohidrat: nasi, sereal, roti.
            Protein: hewani (daging, ikan, ayam, susu) dan nabati (kacang-kacangan, biji-bijian).
            Buah dan sayur. Karbohidrat dipercaya dapat meningkatkan serotonin, yang memiliki efek menenangkan suasana hati.
            Sayur dan buah juga mengandung nutrisi yang dapat mempengaruhi senyawa kimia otak dalam mengatur suasana hati.
            Sedangkan asam lemak omega-3 dalam protein hewani dan nabati, selain penting untuk pertumbuhan sel-sel tubuh,
            juga dapat meningkatkan fungsi kognitif otak dan suasana hati.
            Batasi minuman berkafein dan tinggi gula yang dapat mempengaruhi suasana hati dan kinerja otak.
            Minumlah cukup air putih untuk menjaga kadar air dalam organ-organ tubuh, termasuk otak.</p>
        </div>

        <div class="tip-card">
          <h3><a href="https://rsjrw.id/artikel/kesehatan-mental-dan-hubungan-sosial-bagaimana-menjaga-keseimbangan" target="_blank">4. Bangun hubungan sosial positif 🤝</a></h3>
          <p>Kesehatan mental dan hubungan sosial memiliki keterkaitan yang erat dalam kehidupan sehari-hari. 
            Interaksi sosial yang positif dapat meningkatkan kondisi psikologis seseorang, sedangkan kesehatan mental yang buruk dapat mempengaruhi kemampuan seseorang dalam menjalin hubungan sosial. 
            Artikel di atas membahas tentang bagaimana kita dapat menjaga keseimbangan antara kesehatan mental dan kehidupan sosial.
            Interaksi sosial yang sehat memiliki banyak manfaat bagi kesehatan mental. 
            Orang yang memiliki jaringan sosial yang kuat cenderung lebih bahagia dan memiliki tingkat stres yang lebih rendah.
            Berbagi cerita, bertukar pendapat, atau sekadar menghabiskan waktu dengan orang lain dapat membantu mengurangi perasaan kesepian dan meningkatkan rasa memiliki.
            Sebaliknya, isolasi sosial dapat menyebabkan perasaan kesepian, kecemasan, bahkan depresi.
            Hubungan interpersonal yang kurang baik juga dapat meningkatkan kadar hormon stres dalam tubuh, yang berkontribusi terhadap masalah kesehatan mental jangka panjang.</p>
        </div>

        <div class="tip-card">
          <h3><a href="https://www.halodoc.com/artikel/me-time-bisa-menjaga-kesehatan-mental-ini-faktanya?srsltid=AfmBOopzV1zhI0I-WRSSe1Cg8nd8GsHagF6GD_JSqeFoV9sylNsjtuzb" target="_blank">5. ME TIME 📱</a></h3>
          <p>Me time adalah sebuah istilah yang mengacu pada waktu seseorang yang ia luangkan untuk dirinya sendiri. 
            Tujuannya untuk terlepas dari segala gangguan dan tuntutan dari luar.
            Ini juga waktu yang tepat untuk merenung, merawat diri, dan mengisi kembali energi. 
            Bisa dibilang, me time adalah salah satu bentuk dari self care yang penting untuk menjaga kesehatan mental dan emosional.  
            Beri waktu buat diri sendiri untuk melakukan apa yang kamu suka.</p>
        </div>

        <div class="tip-card">
          <h3><a href="https://www.halodoc.com/artikel/mengenal-tugas-dan-peran-konselor-kesehatan-mental?srsltid=AfmBOorx1hgk5g1awhGrDidqYYMEVWlOyluujvioBRdzg2uxWD8dAvmy" target="_blank">6. Cari Bantuan Profesional 🤝</a></h3>
          <p>Jika beban perasaan yang Anda alami sudah terlalu berlebihan dan Anda tidak bisa menghadapinya sendirian, mintalah bantuan dengan cara:
            Bergabung dengan kelompok dukungan (support group) orang-orang yang dapat membantu Anda melakukan perubahan cara berpikir dan perilaku.
            Mencari tenaga ahli profesional, seperti psikolog atau konselor, untuk membantu mengelola perasaan dan memperbaiki mental Anda.
            Mendatangi layanan setempat terkait masalah yang sedang Anda hadapi, seperti bantuan hukum, keuangan, dan lain sebagainya.
            Jika stres berat, jangan ragu ke konselor.</p>
        </div>


      <div class="tips-page">
   <a href="index.php" class="back-btn-modern">← Kembali</a>
</div>

    </div>

  </main>

</body>
</html>
