<?php
// config.php: Veritabanı ayarlarının bulunduğu tek dosya
date_default_timezone_set('Europe/Istanbul');

// Oturum başlatılmadıysa başlat (Tüm sayfalarda giriş kontrolü için)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site yerel bilgisayarda mı yoksa canlı sunucuda mı çalışıyor?
$is_local = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1']);

$host = $is_local ? 'localhost' : 'sqlXXX.infinityfree.com';
$name = $is_local ? 'e3_cinema' : 'if0_12345678_cinema';
$user = $is_local ? 'root'      : 'if0_12345678';
$pass = $is_local ? ''          : '***'; // Canlıya atarken paneldeki şifreyi yaz, GitHub'da *** kalsın

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$name;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    // Canlı sunucuda şifre veya sunucu bilgilerinin ekrana sızmasını önler
    die("Veritabanı bağlantısı kurulamadı. Lütfen ayarları kontrol edin.");
}