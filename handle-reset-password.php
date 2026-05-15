<?php
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Метод не поддерживается.';
    exit;
}

$email = trim($_POST['email'] ?? '');

if ($email === '') {
    echo 'Введите email.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo 'Некорректный email.';
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = bin2hex(random_bytes(16));
        $stmt = $pdo->prepare(
            'INSERT INTO password_resets (user_id, email, token, created_at) 
             VALUES (:user_id, :email, :token, NOW())'
        );
        $stmt->execute([
            'user_id' => $user['id'],
            'email'   => $email,
            'token'   => $token,
        ]);
    }

    echo 'Если такой email зарегистрирован, ссылка для сброса будет отправлена.';
} catch (PDOException $e) {
    echo 'Ошибка при создании запроса на сброс пароля.';
}


