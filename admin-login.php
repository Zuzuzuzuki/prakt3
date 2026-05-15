<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND is_admin = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['admin_id'] = $user['id'];
            header('Location: admin/index.php');
            exit;
        } else {
            $error = 'Неверный email или пароль';
        }
    } else {
        $error = 'Заполните все поля';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход в админ-панель — QS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kurale&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="auth-page">
    <div class="auth-overlay"></div>
    <div class="auth-wrapper">
        <section class="auth-card">
            <div style="text-align: center; margin-bottom: 1rem;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#e1a87a" stroke-width="2" style="margin: 0 auto;">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="9" y1="3" x2="9" y2="21"></line>
                    <line x1="3" y1="9" x2="21" y2="9"></line>
                </svg>
            </div>
            <h1 class="auth-title">Админ-панель QS</h1>
            <?php if ($error): ?>
                <div style="color: #d32f2f; margin-bottom: 1rem; text-align: center; padding: 0.75rem; background: #ffebee; border-radius: 4px; font-size: 0.9rem;"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form class="auth-form" method="post">
                <div class="auth-field">
                    <label class="auth-label" for="email">Email</label>
                    <input class="auth-input" type="email" id="email" name="email" placeholder="admin@example.com" required>
                </div>
                <div class="auth-field">
                    <label class="auth-label" for="password">Пароль</label>
                    <input class="auth-input" type="password" id="password" name="password" placeholder="Введите пароль" required>
                </div>
                <button type="submit" class="auth-button">Войти в админ-панель</button>
            </form>
            <p class="auth-footer" style="margin-top: 1.5rem;">
                <a href="index.php">Вернуться на главную</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    &nbsp;|&nbsp;
                    <a href="account.php">Личный кабинет</a>
                <?php endif; ?>
            </p>
        </section>
    </div>
</body>
</html>

