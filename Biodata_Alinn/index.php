<?php
$nama_lengkap = "Valeria Alin Sasongko Putri";
$nama_panggilan = "Alin";
$Agama = "katolik";
$tempat_lahir = "Semarang";
$tanggal_lahir = "15 oktober 2010";
$tahun_sekarang = date("Y");
$umur = $tahun_sekarang - 2010;
$alamat = "Jl. Badak II No.61,Semarang";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$wa = "088980313837";
$email = "siosachideschve15@gmail.com";
$hobi = ["menyanyi","menari","menggambar","dan bermain game"];
$skills = ["Html","CSS","menggambar","bermain game"];
$makanan = ["bakso","ayam geprek","dan steak"];
$minuman = ["lemon tea","jus jeruk","dan air putih"];
$motto = "Apapun yang sudah kamu pilih, jangan pernah disesali.";
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;
$keinginan = "menjadi seorang programmer yang bisa berbagi ilmu kepada orang lain, dan menciptakan aplikasi yang bermanfaat bagi orang lain";
$rencana = "belajar lebih giat lagi, memperdalam ilmu pemrograman, dan membangun portofolio";
$foto = "Valeria Alin.jpeg";
?>


<!DOCTYPE html>
<html>
<head>
    <title>Biodata Alinn</title>
    <link rel="stylesheet" href="style.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />
</head>
<body>

<div class="card">
    <h1>Biodata <?= $nama_lengkap ?></h1>
    <img src="<?= $foto ?>" alt="Foto <?= $nama_panggilan ?>" class="foto">
    <p><b>Nama panggilan:</b> <?= $nama_panggilan ?></p>
    <p><b>Tanggal lahir:</b> <?= $tanggal_lahir ?></p>
    <p><b>Umur:</b> <?= $umur ?> tahun</p>
    <p><b>Agama:</b> <?= $Agama ?></p>
    <p><b>Tempat lahir:</b> <?= $tempat_lahir ?></p>
    <p><b>Alamat:</b> <?= $alamat ?></p>
    <p><b>Gender:</b> <?= $gender ?></p>
    <p><b>Kewarganegaraan:</b> <?= $kewarganegaraan ?></p>
    <p><b>WhatsApp:</b> <?= $wa ?></p>
    <p><b>Email:</b> <?= $email ?></p>
    <p><b>Makanan favorit:</b> <?= implode(", ", $makanan) ?></p>
    <p><b>Minuman favorit:</b> <?= implode(", ", $minuman) ?></p>
    <p>hai namaku<b> <?= $nama_panggilan ?></b>, saat ini tahun <?= $tahun_sekarang ?> aku berumur <b><?= $umur ?></b> tahun, nanti kalau sudah 10 tahun lagi umurku jadi <b><?= $umur_10_lagi ?></b>, 10 tahun lagi di tahun <b><?= $tahun_10_lagi ?></b>. Aku ingin <b><?= $keinginan ?></b>. Rencana yang akan ku tempuh adalah <b><?= $rencana ?></b></p>

    <h3>Hobi</h3>
    <ol>
        <?php foreach ($hobi as $h): ?>
            <li class="number"><?= $h ?></li>
        <?php endforeach; ?>
    </ol>

    
        <style>
.skill-bar {
  background-color: #f0f0f0; /* background track */
  border-radius: 8px;
  overflow: hidden;
  margin: 5px 0;
}

.skill-fill {
  height: 20px;
  width: 0;
  background-color: #4da3ff;
  text-align: right;
  padding-right: 5px;
  color: white;
  font-weight: bold;
  line-height: 20px;
  border-radius: 8px;
  animation: fillSkill 2s forwards;
}

@keyframes fillSkill {
  from { width: 0; }
  to { width: var(--skill); }
}
</style>
<h3>Skills</h3>
    <ul>    
<div>HTML</div>
<div class="skill-bar"><div class="skill-fill" style="--skill:90%;">90%</div></div>

<div>CSS</div>
<div class="skill-bar"><div class="skill-fill" style="--skill:40%;">40%</div></div>

<div>PHP</div>
<div class="skill-bar"><div class="skill-fill" style="--skill:50%;">50%</div></div>

<div>menggambar</div>
<div class="skill-bar"><div class="skill-fill" style="--skill:80%;">80%</div></div>
<div>bermain game</div>
<div class="skill-bar"><div class="skill-fill" style="--skill:90%;">90%</div></div>

    </ul>

        <style>
.motto {
  display: inline-block;
  white-space: nowrap;
  position: relative;
  animation: gerak 10s linear infinite;
}

@keyframes gerak {
  0% { left: 100%; }
  100% { left: -100%; }
}

.motto-container {
  width: 100%;
  overflow: hidden;
  border: 1px solid #000; /* optional */
}
</style>

<div class="motto-container">
    <p class="motto">"<?= $motto ?>"</p>
</div>


    <a href="jadwal.php" class="btn">Lihat Jadwal</a>
</div>

<script src="script.js"></script>
</body>
</html>