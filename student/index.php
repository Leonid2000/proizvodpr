<?php
// На время отладки включаем ошибки, чтобы увидеть, если упадет подключение к БД
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php'; // Подключение к БД и старт сессии

$error = '';
$success = '';

// 1. ОБРАБОТКА ФОРМЫ АВТОРИЗАЦИИ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if (!empty($login) && !empty($password)) {
        // Проверка входа администратора (admin / admin)
        if ($login === 'admin' && $password === 'admin') {
            $_SESSION['user'] = [
                'id' => 0,
                'login' => 'admin',
                'full_name' => 'Администратор',
                'role' => 'admin'
            ];
            echo "<script>window.location.replace('admin.php');</script>";
            exit;
        } else {
            // Запрос к БД через подготовленные выражения
            $stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
            $stmt->bind_param("s", $login);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            // Проверка пароля (поддерживает и обычный текст, и MD5)
            if ($user && ($password === $user['password'] || md5($password) === $user['password'])) {
                
                // ЗАПИСЫВАЕМ СЕССИЮ В СТРУКТУРЕ ДЛЯ ИНТЕГРАЦИИ С INPUT.PHP
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'login' => $user['login'],
                    'full_name' => $user['full_name'],
                    'role' => $user['role']
                ];

                echo "<script>window.location.replace('student.php');</script>";
                exit;
            } else {
                $error = "Неверный логин или пароль!";
            }
            $stmt->close();
        }
    } else {
        $error = "Заполните все поля!";
    }
}

// 2. ОБРАБОТКА ФОРМЫ РЕГИСТРАЦИИ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $login = trim($_POST['login']);
    $password = $_POST['password']; 
    $full_name = trim($_POST['full_name']); 
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    if (!empty($login) && !empty($password) && !empty($full_name) && !empty($phone) && !empty($email)) {
        // Проверяем, не занят ли логин
        $check = $conn->prepare("SELECT id FROM users WHERE login = ?");
        $check->bind_param("s", $login);
        $check->execute();
        $check_result = $check->get_result();
        
        if ($check_result->num_rows > 0) {
            $error = "Пользователь с таким логином уже существует!";
        } else {
            $hashed_password = md5($password);

            // Записываем пользователя в БД
            $stmt = $conn->prepare("INSERT INTO users (login, password, full_name, phone, email) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $login, $hashed_password, $full_name, $phone, $email);
            
            if ($stmt->execute()) {
                $success = "Регистрация успешна! Теперь вы можете войти в левой форме.";
            } else {
                $error = "Ошибка при записи в базу данных.";
            }
            $stmt->close();
        }
        $check->close();
    } else {
        $error = "Заполните все поля для регистрации!";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ВебХимики — Разработка сайтов на 1С-Битрикс</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .forms-wrapper {
            display: flex;
            gap: 30px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        .form-block {
            width: 100%;
            max-width: 450px;
            flex: 1;
            min-width: 300px;
        }
        .welcome-text {
            text-align: center;
            color: #4a5568;
            margin-bottom: 30px;
            font-size: 1.1rem;
            line-height: 1.8;
        }
        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #4a5568;
            font-size: 14px;
        }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }
        input:focus {
            border-color: #008080;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.15);
        }
        .btn-register {
            background: #48bb78;
        }
        .btn-register:hover {
            background: #38a169;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #008080;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background: #006666;
        }
        .brand-header {
            text-align: center;
            color: #2d3748;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        .error { color: #d9534f; background: #f8d7da; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        .success { color: #2b543a; background: #d4edda; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="brand-header">💻 ВебХимики</h1>
        <p class="welcome-text">
            Компания <strong>«ВебХимики»</strong> занимается разработкой и сопровождением сайтов на платформе
            <strong>1С-Битрикс</strong>.
            <br><br>
            Для доступа к проектам и личному кабинету заказчика выполните вход или зарегистрируйтесь в системе.
        </p>

        <?php if($error): ?>
            <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success">✅ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="forms-wrapper">
            <div class="form-block card">
                <h2>🔐 Вход в личный кабинет</h2>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="login">
                    <div class="form-group">
                        <label>Логин</label>
                        <input type="text" name="login" placeholder="Введите логин" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" placeholder="Введите пароль" required>
                    </div>
                    <button type="submit">Войти в кабинет</button>
                </form>
            </div>

            <div class="form-block card">
                <h2>📝 Регистрация заказчика</h2>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="register">
                    <div class="form-group">
                        <label>Логин</label>
                        <input type="text" name="login" placeholder="Придумайте логин" required>
                    </div>
                    <div class="form-group">
                        <label>Пароль</label>
                        <input type="password" name="password" placeholder="Придумайте пароль" required>
                    </div>
                    <div class="form-group">
                        <label>Контактное лицо</label>
                        <input type="text" name="full_name" placeholder="Иван Иванов" required>
                    </div>
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" placeholder="+7 (999) 123-45-67" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="info@company.ru" required>
                    </div>
                    <button type="submit" class="btn-register">Создать аккаунт</button>
                </form>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // Изменили селектор с "fio" на "full_name"
        const nameInput = document.querySelector('input[name="full_name"]');
        const phoneInput = document.querySelector('input[name="phone"]');

        if (nameInput) {
            nameInput.addEventListener("input", function() {
                // Разрешаем только буквы, пробелы и дефисы
                this.value = this.value.replace(/[^a-zA-Zа-яА-ЯёЁ\s\-]/g, "");
                if (this.value.trim().length >= 3) {
                    this.classList.add("valid");
                } else {
                    this.classList.remove("valid");
                }
            });
        }

        if (phoneInput) {
            phoneInput.addEventListener("input", function() {
                // Разрешаем только цифры и знаки телефона
                this.value = this.value.replace(/[^0-9+\-\(\)\s]/g, "");
                if (this.value.trim().length >= 7) {
                    this.classList.add("valid");
                } else {
                    this.classList.remove("valid");
                }
            });
        }
    });
    </script>
</body>
</html>
</body>
</html>