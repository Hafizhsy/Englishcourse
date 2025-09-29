
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Edukasi</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">Website Edukasi</div>
            <nav>
                <ul>
                    <li><a href="#beranda">Beranda</a></li>
                    <li><a href="#kursus">Kursus</a></li>
                    <li><a href="#tentang">Tentang Kami</a></li>
                    <li><a href="#kontak">Kontak</a></li>
                </ul>
            </nav>
            <div class="auth-buttons">
    <a href="login.php">
        <button type="button">Login</button>
    </a>
    <a href="register.php">
        <button type="button">Daftar</button>
    </a>
</div>

    </header>

    <!-- Hero Section -->
    <section id="beranda" class="hero">
        <div class="container">
            <h1>Belajar di mana saja, kapan saja</h1>
            <p>Gabung bersama kami untuk pengalaman belajar yang menyenangkan dan interaktif.</p>
            <button class="cta">Mulai Belajar</button>
        </div>
    </section>

    <!-- Kursus Populer -->
    <section id="kursus" class="popular-courses">
        <div class="container">
            <h2>Kursus Populer</h2>
            <div class="course-list">
<div class="course-card">
    <img src="inggris.jpg" alt="Kursus 1">
    <h3>Bahasa Inggris Kelas 10</h3>
    <p>Belajar Bahasa Inggris Dasar.</p>
    <a href="kursus_detail.php?jenjang=Kelas+10">
        <button class="">Lihat Detail</button>
    </a>
</div>
<div class="course-card">
    <img src="inggris.jpg" alt="Kursus 2">
    <h3>Bahasa Inggris Kelas 11</h3>
    <p>Tingkatkan kemampuan Bahasa Inggris Anda.</p>
    <a href="kursus_detail.php?jenjang=Kelas+11">
        <button class="">Lihat Detail</button></a>
</div>
<div class="course-card">
    <img src="inggris.jpg" alt="Kursus 3">
    <h3>Bahasa Inggris Kelas 12</h3>
    <p>No English No Party.</p>
    <a href="kursus_detail.php?jenjang=Kelas+12">
        <button class="">Lihat Detail</button></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Kami -->
    <section id="tentang" class="about-us">
        <div class="container">
            <h2>Tentang Kami</h2>
            <p>Kami adalah platform edukasi yang bertujuan memberikan pengalaman belajar terbaik untuk semua orang.</p>
        </div>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="contact">
        <div class="container">
            <h2>Kontak Kami</h2>
            <p>Email: info@websiteedukasi.com</p>
            <p>Telepon: 123-456-789</p>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2025 Website Edukasi. Semua Hak Dilindungi.</p>
        </div>
    </footer>
</body>
</html>
