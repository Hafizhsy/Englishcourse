<?php
require_once 'db.php';

$jenjang = isset($_GET['jenjang']) ? $_GET['jenjang'] : null;

// Validasi jenjang
if (!$jenjang || !isset($kursus[$jenjang])) {
    echo "<p>Jenjang tidak ditemukan. <a href='kursus.php'>Kembali</a></p>";
    exit();
}

$daftarKursus = $kursus[$jenjang]['courses'];
$title = $kursus[$jenjang]['title'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <style>
        body, h1, h3, p, a {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background:#3f51b5; 
            color: #333; 
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #ffffff; 
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .title {
            text-align: center;
            font-size: 2.5rem;
            color: #3f51b5; /* Nice blue color */
            margin-bottom: 20px;
            font-weight: bold;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .card {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px); /* Hover effect */
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
            text-align: center;
        }

        .card-content h3 {
            font-size: 1.5rem;
            color: #3f51b5; 
            margin-bottom: 10px;
        }

        .card-content p {
            color: #666; 
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            background: #3f51b5;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background: #303f9f;
        }

        .btn-back {
            display: block;
            text-align: center;
            width: 150px;
            margin: 20px auto 0;
            background: #ff5252;
        }

        .btn-back:hover {
            background: #e53935;
        }

        @media (max-width: 768px) {
            .title {
                font-size: 2rem;
            }

            .card-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 class="title"><?php echo htmlspecialchars($title); ?></h1>
        <div class="card-container">
            <?php foreach ($daftarKursus as $namaKursus): ?>
                <div class="card">
                    <img src="sma.jpg" alt="Course Image" class="card-image">
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($namaKursus); ?></h3>
                        <p>Pelajari <?php echo htmlspecialchars($namaKursus); ?> lebih mendalam.</p>
                        <a href="course_content.php?course=<?php echo urlencode($namaKursus); ?>&jenjang=<?php echo urlencode($jenjang); ?>" class="btn btn-detail">Buka Kelas</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <a href="kursus.php" class="btn btn-back">Kembali</a>
    </div>
</body>
</html>
