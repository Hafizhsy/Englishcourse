<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kursus</title>
    <link rel="stylesheet" href="kursus.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="modal">
        <div class="modal-content">
            <a href="index.php" class="close-btn">&times;<a/>
            <h2>Selamat datang di Platform Kursus</h2>
            <p>Ingin tahu produk untuk jenjang apa?</p>
            <div class="choices">
                <a href="kursus_detail.php?jenjang=SMA" class="choice-btn highlight">SMA</a>
                <a href="kursus_detail.php?jenjang=UTBK-SNBT" class="choice-btn special">UTBK-SNBT<span class="new-tag">Terbaru!</span></a>
            </div>
            <p>Pilih kelas</p>
            <div class="choices">
                <a href="kursus_detail.php?jenjang=Kelas+10" class="choice-btn">Kelas 10</a>
                <a href="kursus_detail.php?jenjang=Kelas+11" class="choice-btn">Kelas 11</a>
                <a href="kursus_detail.php?jenjang=Kelas+12" class="choice-btn">Kelas 12</a>
            </div>
        </div>
    </div>
</body>
</html>
