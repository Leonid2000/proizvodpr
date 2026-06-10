<?php
session_start();

// Проверяем авторизацию. Если сессии нет — отправляем на страницу входа
// Замените 'login_page.php' на реальное имя файла вашей формы входа, если нужно
if (!isset($_SESSION['user'])) {
    header('Location: index.php'); 
    exit();
}

// Достаем имя авторизованного пользователя из сессионного массива
$userName = isset($_SESSION['user']['full_name']) ? $_SESSION['user']['full_name'] : 'Пользователь';

// Так как в таблице пользователей нет колонки компании, выводим значение по умолчанию
$companyName = "OOO СОЛНЦЕ";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | Вебхимики</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f9;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .cabinet-card {
            background: #ffffff;
            max-width: 600px;
            width: 100%;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #008080;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .logo span {
            color: #008080;
        }

        .subtitle {
            font-size: 14px;
            color: #777;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .welcome-block {
            background-color: #f8fafc;
            border-left: 4px solid #008080;
            padding: 15px 20px;
            margin-bottom: 30px;
            border-radius: 0 6px 6px 0;
        }

        .welcome-block p {
            margin: 5px 0;
        }

        h3 {
            color: #222;
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
        }

        .info-text {
            line-height: 1.6;
            color: #555;
            font-size: 15px;
        }

        .bitrix-tag {
            display: inline-block;
            background: #0072bc;
            color: white;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }

        .footer-links {
            margin-top: 30px;
            text-align: right;
        }

        .logout-link {
            color: #d9534f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .logout-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="cabinet-card">
    
    <div class="header">
        <div class="logo">ВЕБ<span>ХИМИКИ</span></div>
        <div class="subtitle">Создание и поддержка сайтов</div>
    </div>

    <div class="welcome-block">
        <p>Приветствуем, <strong><?php echo htmlspecialchars($userName); ?></strong>!</p>
        <p>Ваша компания: <strong><?php echo htmlspecialchars($companyName); ?></strong></p>
    </div>

    <div class="info-text">
        <h3>О компании</h3>
        <p>Мы — команда разработчиков, которая создаёт, развивает и берёт на техническую поддержку интернет-магазины, корпоративные сайты и корпоративные порталы.</p>
        
        <p>Наш основной профиль и ключевая специализация:</p>
        <span class="bitrix-tag">1С-Битрикс: Управление сайтом</span>
        
        <p style="margin-top: 15px;">Мы обеспечиваем высокую скорость работы, безопасность кода, интеграцию с 1С, складскими программами и внешними сервисами, чтобы ваш бизнес работал без сбоев.</p>
    </div>

    <div class="footer-links">
        <a href="logout.php" class="logout-link">Выйти из аккаунта</a>
    </div>

</div>

</body>
</html>