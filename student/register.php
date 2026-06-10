<?php
session_start();
require_once 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$error = '';
$success = '';
var_dump($_POST);
die();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    $fio = trim($_POST['fio']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    if (!empty($login) && !empty($password) && !empty($fio) && !empty($phone) && !empty($email)) {

        $stmt = $conn->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->fetch_assoc()) {

            $error = "Этот логин уже занят!";

        } else {

            $stmt = $conn->prepare("
                INSERT INTO users
                (login, password, full_name, phone, email)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "sssss",
                $login,
                $password,
                $fio,
                $phone,
                $email
            );

if ($stmt->execute()) {
    die("ПОЛЬЗОВАТЕЛЬ ДОБАВЛЕН");
} else {
    die("ОШИБКА: " . $stmt->error);
}
        }

    } else {
        $error = "Заполните все поля!";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>ВебХимики — Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Регистрация клиента</h2>
        
        <?php if($error): ?> <div class="alert alert-danger"><?=$error?></div> <?php endif; ?>
        <?php if($success): ?> <div class="alert alert-success"><?=$success?></div> <?php endif; ?>
        
        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Логин</label>
                <input type="text" name="login" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="text" name="password" placeholder="Придумайте пароль" required>
            </div>
            <div class="form-group">
                <label>ФИО</label>
                <input type="text" name="fio" required>
            </div>
            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <div class="redirect-link">
            Уже есть аккаунт? <a href="index.php">Войти</a>
        </div>
    </div>
</body>
</html>