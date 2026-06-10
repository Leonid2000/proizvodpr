<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = '127.0.1.31';
$port = 3306;
$db   = 'webhimiki_users';
$user = 'root';
$pass = '';

// Подключаемся к серверу MySQL
$conn = new mysqli($host, $user, $pass, '', $port);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
// Создаем БД если её нет
$sql = "
CREATE DATABASE IF NOT EXISTS `$db`
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci
";

if (!$conn->query($sql)) {
    die("Ошибка создания БД: " . $conn->error);
}

// Выбираем БД
$conn->select_db($db);

// Создаем таблицу пользователей
$sql = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
";

if (!$conn->query($sql)) {
    die('Ошибка создания таблицы: ' . $conn->error);
}

$conn->set_charset('utf8mb4');

// ... существующий код подключения через $conn = new mysqli(...) ...

// ДОБАВЬТЕ ЭТОТ БЛОК В КОНЕЦ ФАЙЛА db.php:
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Ошибка подключения через PDO: " . $e->getMessage());
}
?>