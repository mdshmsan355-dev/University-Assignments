<?php
$host = "localhost";
$dbname = "lab5php";
$userName = "root";
$password = "";
try {
    $conn = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $userName,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("تعذر الاتصال بقاعدة البيانات. تحقق من تشغيل MySQL وإعدادات الاتصال.");
}
