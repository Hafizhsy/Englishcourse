<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "elearning";
$kursus = [
    "SMA" => [
        "title" => "Kursus SMA Umum",
        "courses" => ["Bahasa Inggris"]
    ],
    "UTBK-SNBT" => [
        "title" => "Persiapan UTBK-SNBT",
        "courses" => ["Latihan Soal UTBK", "Strategi Lulus UTBK", "Try Out UTBK"]
    ],
    "Kelas 10" => [
        "title" => "Kursus Kelas 10",
        "courses" => ["Bahasa Inggris"]
    ],
    "Kelas 11" => [
        "title" => "Kursus Kelas 11",
        "courses" => ["Bahasa Inggris"]
    ],
    "Kelas 12" => [
        "title" => "Kursus Kelas 12",
        "courses" => ["Bahasa Inggris"]
    ]
];

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
