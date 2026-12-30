<?php
require_once "db.php";
$sql_users = "CREATE TABLE IF NOT EXISTS users (
    us_id INT AUTO_INCREMENT PRIMARY KEY,
    us_name VARCHAR(100) NOT NULL UNIQUE,
    us_passowrd VARCHAR(255) NOT NULL
)";
$conn->exec($sql_users);
$sql_products = "CREATE TABLE IF NOT EXISTS products (
    pro_id INT AUTO_INCREMENT PRIMARY KEY,
    pro_name VARCHAR(100) NOT NULL,
    pro_price DECIMAL(10,2) NOT NULL,
    pro_cobon DECIMAL(10,2) DEFAULT 0,
    pro_photo VARCHAR(255)
)";
$conn->exec($sql_products);
$checkStmt = $conn->prepare("SELECT us_id FROM users WHERE us_name = ?");
$checkStmt->execute(['mdshamsan']);
if (!$checkStmt->fetch()) {
    $insert = $conn->prepare("INSERT INTO users(us_name, us_passowrd) VALUES(?, ?)");
    $insert->execute(['mdshamsan', password_hash('md123123', PASSWORD_DEFAULT)]);
    echo "تم إنشاء الجداول وإضافة حساب المدير الافتراضي.";
} else {
    echo "الجداول موجودة بالفعل. لم يتم تغيير حساب المدير.";
}
echo '<br><a href="users_page.php">الانتقال إلى تسجيل الدخول</a>';
