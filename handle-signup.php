<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!DOCTYPE html>
    <html lang="ru">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Ошибка — QS</title>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Kurale&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body class="auth-page">
        <div class="auth-overlay"></div>
        <div class="auth-wrapper">
            <section class="auth-card">
                <h1 class="auth-title">Ошибка</h1>
                <p style="color: #d32f2f; margin-bottom: 1.5rem;">Метод не поддерживается.</p>
                <a href="signup.html" class="auth-button" style="text-align: center; display: block;">Вернуться к регистрации</a>
            </section>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$firstName = trim($_POST['first_name'] ?? '');
$lastName  = trim($_POST['last_name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';

$error = null;

if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
    $error = 'Пожалуйста, заполните все поля.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Некорректный email.';
} elseif ($password !== $passwordConfirm) {
    $error = 'Пароли не совпадают.';
} else {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким email уже существует.';
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO users (first_name, last_name, email, password_hash) 
                 VALUES (:first_name, :last_name, :email, :password_hash)'
            );
            $stmt->execute([
                'first_name'    => $firstName,
                'last_name'     => $lastName,
                'email'         => $email,
                'password_hash' => $passwordHash,
            ]);
        }
    } catch (PDOException $e) {
        $error = 'Ошибка при сохранении пользователя.';
    }
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $error ? 'Ошибка регистрации' : 'Регистрация успешна'; ?> — QS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Kurale&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="styles.css" />
</head>
<body class="auth-page">
    <div class="auth-overlay"></div>
    <div class="auth-wrapper">
        <section class="auth-card">
            <?php if ($error): ?>
                <h1 class="auth-title">Ошибка регистрации</h1>
                <p style="color: #d32f2f; margin-bottom: 1.5rem; text-align: left;"><?php echo htmlspecialchars($error); ?></p>
                <a href="signup.html" class="auth-button" style="text-align: center; display: block; text-decoration: none;">Вернуться к регистрации</a>
            <?php else: ?>
                <h1 class="auth-title">Регистрация успешна!</h1>
                <div style="text-align: center; margin-bottom: 1.5rem;">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#4CAF50" stroke-width="2" style="margin: 0 auto 1rem;">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                </div>
                <p style="color: #4d4a45; margin-bottom: 1.5rem; line-height: 1.6;">
                    Ваш аккаунт успешно создан! Теперь вы можете войти в систему.
                </p>
                <a href="login.html" class="auth-button" style="text-align: center; display: block; text-decoration: none;">Войти в систему</a>
                <p class="auth-footer" style="margin-top: 1.5rem;">
                    <a href="index.php">Вернуться на главную</a>
                </p>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>

