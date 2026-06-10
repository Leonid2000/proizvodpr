<?php
session_start();
require_once 'db.php';

// Стало (правильная проверка роли):
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

// Переменные для редактирования ПОЛЬЗОВАТЕЛЕЙ
$user_edit_mode = false;
$u_edit_id = ''; $u_edit_login = ''; $u_edit_password = ''; $u_edit_email = ''; $u_edit_fio = ''; $u_edit_phone = '';

// --- CRUD: УДАЛЕНИЕ ПОЛЬЗОВАТЕЛЯ ---
if (isset($_GET['delete_user'])) {
    $id = (int)$_GET['delete_user'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

// --- CRUD: ВЫБОР ПОЛЬЗОВАТЕЛЯ ДЛЯ РЕДАКТИРОВАНИЯ ---
if (isset($_GET['edit_user'])) {
    $user_edit_mode = true;
    $id = (int)$_GET['edit_user'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user_data = $stmt->fetch();
    if ($user_data) {
        $u_edit_id = $user_data['id'];
        $u_edit_login = $user_data['login'];
        $u_edit_password = $user_data['password'];
        $u_edit_email = $user_data['email'];
        $u_edit_fio = $user_data['full_name'] ?? '';
        $u_edit_phone = $user_data['phone'];
    }
}

// --- ОБРАБОТКА ФОРМЫ (ОБНОВЛЕНИЕ ДАННЫХ) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action_save_user'])) {
        $id = (int)$_POST['user_id'];
        $login = trim($_POST['user_login']);
        $password = $_POST['user_password'];
        $email = trim($_POST['user_email']);
        $fio = trim($_POST['user_fio']);
        $phone = trim($_POST['user_phone']);

        if (!empty($login) && !empty($password) && !empty($email)) {
            // Проверяем, не занят ли логин кем-то другим
            $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? AND id != ?");
            $stmt->execute([$login, $id]);
            if ($stmt->fetch()) {
                $error = "Этот логин уже занят другим пользователем!";
                // Оставляем форму открытой, возвращая введенные данные
                $user_edit_mode = true;
                $u_edit_id = $id; $u_edit_login = $login; $u_edit_password = $password; 
                $u_edit_email = $email; $u_edit_fio = $fio; $u_edit_phone = $phone;
            } else {
                $stmt = $pdo->prepare("UPDATE users SET login=?, password=?, email=?, full_name=?, phone=? WHERE id=?"); 
                $stmt->execute([$login, $password, $email, $fio, $phone, $id]);
                $success = "Данные пользователя успешно обновлены!";
                $user_edit_mode = false;
            }
        } else {
            $error = "Логин, пароль и email обязательно должны быть заполнены!";
        }
    }
}

// Получаем только список пользователей из БД
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель управления — ВебХимики</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Дополнительные стили для фикса адаптивности формы */
        .edit-user-box {
            background: #fff; 
            padding: 20px; 
            border-radius: 8px; 
            margin-bottom: 30px; 
            border: 2px solid #f39c12;
            box-sizing: border-box;
            width: 100%;
        }
        .grid-form {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 15px; 
            margin-top: 15px;
        }
        .btn-group-admin {
            display: flex; 
            align-items: flex-end; 
            gap: 10px;
            margin-top: 5px;
        }
        .btn-group-admin button, .btn-group-admin a button {
            height: 40px;
            width: 100%;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            color: white;
            font-weight: 600;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="container large">
        <div class="admin-nav">
            <h2>Панель ВебХимики (Управление пользователями)</h2>
            <a href="logout.php"><button class="logout-btn" style="background:#7f8c8d; width:auto; padding:8px 15px; color:white; border:none; border-radius:4px; cursor:pointer;">Выйти (Admin)</button></a>
        </div>

        <?php if (!empty($error)) { echo '<div class="alert alert-danger">'.$error.'</div>'; } ?>
        <?php if (!empty($success)) { echo '<div class="alert alert-success">'.$success.'</div>'; } ?>

        <?php if ($user_edit_mode) { ?>
        <div class="edit-user-box">
            <h3 style="margin: 0; color: #333;">✏️ Изменение данных человека (ID: <?php echo $u_edit_id; ?>)</h3>
            <form action="admin.php" method="POST">
                <input type="hidden" name="user_id" value="<?php echo $u_edit_id; ?>">
                
                <div class="grid-form">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Логин</label>
                        <input type="text" name="user_login" value="<?php echo htmlspecialchars($u_edit_login); ?>" required style="width:100%; box-sizing:border-box;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Пароль (Оригинал)</label>
                        <input type="text" name="user_password" value="<?php echo htmlspecialchars($u_edit_password); ?>" required style="width:100%; box-sizing:border-box;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Email</label>
                        <input type="email" name="user_email" value="<?php echo htmlspecialchars($u_edit_email); ?>" required style="width:100%; box-sizing:border-box;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>ФИО</label>
                        <input type="text" name="user_fio" value="<?php echo htmlspecialchars($u_edit_fio); ?>" style="width:100%; box-sizing:border-box;">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Телефон</label>
                        <input type="text" name="user_phone" value="<?php echo htmlspecialchars($u_edit_phone); ?>" style="width:100%; box-sizing:border-box;">
                    </div>
                    <div class="btn-group-admin">
                        <button type="submit" name="action_save_user" style="background:#f39c12;">Сохранить</button>
                        <a href="admin.php" style="text-decoration:none; width: 100%;"><button type="button" style="background:#7f8c8d;">Отмена</button></a>
                    </div>
                </div>
            </form>
        </div>
        <?php } ?>

        <div class="table-wrapper table-responsive">
            <h3>База зарегистрированных клиентов</h3>
            <table style="margin-top: 15px; width: 100%;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Логин</th>
                        <th>Пароль (Текст)</th>
                        <th>Email</th>
                        <th>ФИО</th>
                        <th>Телефон</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)) { ?>
                    <tr>
                        <td colspan="7" style="text-align:center; color:#999;">В базе пока нет зарегистрированных людей.</td>
                    </tr>
                    <?php } else { 
                        foreach ($users as $u) { ?>
                        <tr>
                            <td><?php echo $u['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($u['login']); ?></strong></td>
                            <td style="font-family: monospace; color:#7f8c8d;"><?php echo htmlspecialchars($u['password']); ?></td>
                            <td><?php echo htmlspecialchars($u['email']); ?></td>
                            <td><?php echo htmlspecialchars($u['full_name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($u['phone']); ?></td>
                            <td class="actions">
                                <a href="admin.php?edit_user=<?php echo $u['id']; ?>"><button class="btn-edit" style="background:#f39c12; padding:6px 12px; width:auto; color:white; border:none; border-radius:4px; cursor:pointer; font-weight:600;">✏️ Изменить</button></a>
                                <a href="admin.php?delete_user=<?php echo $u['id']; ?>" onclick="return confirm('Вы уверены, что хотите удалить этого пользователя?')"><button class="btn-delete" style="background:#e74c3c; padding:6px 12px; width:auto; color:white; border:none; border-radius:4px; cursor:pointer; font-weight:600;">🗑️ Удалить</button></a>
                            </td>
                        </tr>
                    <?php } 
                    } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>