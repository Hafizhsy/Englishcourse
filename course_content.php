<?php
require_once 'db.php';

$course = isset($_GET['course']) ? $_GET['course'] : null;
$jenjang = isset($_GET['jenjang']) ? $_GET['jenjang'] : null;

$courseVideos = [
    'Kelas 10' => [
        'Bahasa Inggris' => [
            [
                'title' => 'Belajar Bahasa Inggris Dasar',
                'videoId' => 'https://www.youtube.com/watch?v=_AVFVkAj_CU&list=PLo_jmASJ9-CiSPBMby7Zvg2y6UBzSyagp&ab_channel=RitueliDaeli', 
                'description' => 'Learn basic English grammar concepts.',
            ],
            [
                'title' => 'English 2',
                'videoId' => 'https://www.youtube.com/watch?v=b9tWqz24k7o&list=PLo_jmASJ9-CiSPBMby7Zvg2y6UBzSyagp&index=2&ab_channel=RitueliDaeli',
                'description' => 'Learn basic English grammar concepts.',
            ],
            [
                'title' => 'English 3',
                'videoId' => 'https://www.youtube.com/watch?v=EbGA7gmsCsA&list=PLo_jmASJ9-CiSPBMby7Zvg2y6UBzSyagp&index=3&ab_channel=RitueliDaeli',
                'description' => 'Learn basic English grammar concepts.',
            ],
            [
                'title' => 'English 4',
                'videoId' => 'https://www.youtube.com/watch?v=5YFqolVFyt8&list=PLo_jmASJ9-CiSPBMby7Zvg2y6UBzSyagp&index=4&ab_channel=RitueliDaeli',
                'description' => 'Learn basic English grammar concepts.',
            ],
            [
                'title' => 'English 5',
                'videoId' => 'https://www.youtube.com/watch?v=3vDirvZ7hFs&list=PLo_jmASJ9-CiSPBMby7Zvg2y6UBzSyagp&index=5&ab_channel=RitueliDaeli',
                'description' => 'Learn basic English grammar concepts.',
            ],
            [
                'title' => 'English 6',
                'videoId' => 'https://www.youtube.com/watch?v=PwOl2qFWfwI&list=PLo_jmASJ9-CiSPBMby7Zvg2y6UBzSyagp&index=6&ab_channel=RitueliDaeli',
                'description' => 'Learn basic English grammar concepts.',
            ],
        ],
    ],
    'Kelas 11' => [
        'Bahasa Inggris' => [
            [
                'title' => 'Vocabulary English Grammar',
                'videoId' => 'https://www.youtube.com/watch?v=4bExkZ02U0w&list=PLhdv91JNAmtQirZlG8gOgmPUmDiuThKIL&ab_channel=KampungInggrisLC-LanguageCenter', 
                'description' => 'Vocabulary atau kosa kata yang harus kamu hafal.',
            ],
            [
                'title' => 'Langkah Awal',
                'videoId' => 'https://www.youtube.com/watch?v=rCwaqq1Jey8&list=PLhdv91JNAmtQirZlG8gOgmPUmDiuThKIL&index=2&ab_channel=KampungInggrisLC-LanguageCenter',
                'description' => 'Vocabulary atau kosa kata yang harus kamu hafal.',
            ],
            [
                'title' => 'Semudah Itu Vocabulary',
                'videoId' => 'https://www.youtube.com/watch?v=rYHfbTD-6B0&list=PLhdv91JNAmtQirZlG8gOgmPUmDiuThKIL&index=3&ab_channel=KampungInggrisLC-LanguageCenter',
                'description' => 'Vocabulary atau kosa kata yang harus kamu hafal.',
            ],
            [
                'title' => 'Vocabulary Part 4',
                'videoId' => 'https://www.youtube.com/watch?v=_hdXfgE7Vho&list=PLhdv91JNAmtQirZlG8gOgmPUmDiuThKIL&index=4&ab_channel=KampungInggrisLC-LanguageCenter',
                'description' => 'Vocabulary atau kosa kata yang harus kamu hafal.',
            ],
            [
                'title' => 'Vocabulary Part 5',
                'videoId' => 'https://www.youtube.com/watch?v=9fktVvR6SaA&list=PLhdv91JNAmtQirZlG8gOgmPUmDiuThKIL&index=5&ab_channel=KampungInggrisLC-LanguageCenter',
                'description' => 'Vocabulary atau kosa kata yang harus kamu hafal.',
            ],
            [
                'title' => 'Vocabulary Part 6',
                'videoId' => 'https://www.youtube.com/watch?v=0TCNyTC3EEQ&list=PLhdv91JNAmtQirZlG8gOgmPUmDiuThKIL&index=6&ab_channel=KampungInggrisLC-LanguageCenter',
                'description' => 'Vocabulary atau kosa kata yang harus kamu hafal.',
            ],
        ],
    ],
    'Kelas 12' => [
        'Bahasa Inggris' => [
            [
                'title' => 'IF clause & If Conditional',
                'videoId' => 'DS7fZ5c6JTM', 
                'description' => 'No Speak English No Life.',
            ],
            [
                'title' => 'Application Letter',
                'videoId' => 'bkIumnXFQNI',
                'description' => 'No Speak English No Party.',
            ],
            [
                'title' => 'Discussion Text',
                'videoId' => 'https://www.youtube.com/watch?v=ak4iRMHvIG4&list=PLHRdFxbVurO4rCD_IIlrDxVWqpAJFCiYa&index=8&ab_channel=GIAAcademy',
                'description' => 'fun and cool discussion.',
            ],
            [
                'title' => 'Caption',
                'videoId' => 'https://www.youtube.com/watch?v=1AfGsxUc-DQ&list=PLHRdFxbVurO4rCD_IIlrDxVWqpAJFCiYa&index=3&ab_channel=GIAAcademy',
                'description' => 'cool caption.',
            ],
            [
                'title' => 'Bahasa Inggris Gaul & Keren',
                'videoId' => 't96NqKUqljE',
                'description' => 'you are cool when you speak english.',
            ],
            [
                'title' => '.Feast - Nina',
                'videoId' => 'iQo-8wx0l0Y',
                'description' => 'Istirahat sejenak dan dengarkan musik.',
            ],
        ],
    ],
    
];

if (!$jenjang || !isset($courseVideos[$jenjang]) || !isset($courseVideos[$jenjang][$course])) {
    echo "<p>Materi tidak ditemukan. <a href='kursus_detail.php?jenjang=" . urlencode($jenjang) . "'>Kembali</a></p>";
    exit();
}

$videos = $courseVideos[$jenjang][$course];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($course); ?> - Materi Video</title>
    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-image: url('background.jpg');
            background-size: cover;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: #4CAF50;
            margin-bottom: 30px;
            text-align: center;
        }

        .video-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .video-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .video-card:hover {
            transform: translateY(-5px);
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .video-info {
            padding: 15px;
        }

        .video-title {
            font-size: 1.2em;
            color: #333;
            margin-bottom: 10px;
        }

        .video-description {
            color: #666;
            font-size: 0.9em;
            line-height: 1.4;
        }

        .back-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .back-btn:hover {
            background-color: #45a049;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($course); ?></h1>
        
        <div class="video-grid">
            <?php foreach ($videos as $video): ?>
                <div class="video-card">
                    <div class="video-container">
                        <iframe 
                            src="https://www.youtube.com/embed/<?php echo htmlspecialchars($video['videoId']); ?>"
                            title="<?php echo htmlspecialchars($video['title']); ?>"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="video-info">
                        <h3 class="video-title"><?php echo htmlspecialchars($video['title']); ?></h3>
                        <p class="video-description"><?php echo htmlspecialchars($video['description']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <a href="kursus_detail.php?jenjang=<?php echo urlencode($jenjang); ?>" class="back-btn">Kembali ke Daftar Kursus</a>
    </div>
</body>
</html>
