<?php
require_once 'db.php';

$email = 'admin@qs.ru';
$password = 'admin52';

echo "<h2>Проверка администратора</h2>";

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    echo "<p style='color: green;'>Пользователь найден в базе данных</p>";
    echo "<p>ID: " . $user['id'] . "</p>";
    echo "<p>Email: " . htmlspecialchars($user['email']) . "</p>";
    echo "<p>Имя: " . htmlspecialchars($user['first_name']) . " " . htmlspecialchars($user['last_name']) . "</p>";
    echo "<p>Админ: " . ($user['is_admin'] == 1 ? 'Да' : 'Нет') . "</p>";
    
    if (password_verify($password, $user['password_hash'])) {
        echo "<p style='color: green;'>✓ Пароль правильный!</p>";
    } else {
        echo "<p style='color: red;'>✗ Пароль неверный! Обновляю...</p>";
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, is_admin = 1 WHERE email = ?");
        $stmt->execute([$passwordHash, $email]);
        echo "<p style='color: green;'>✓ Пароль обновлён!</p>";
    }
    
    if ($user['is_admin'] != 1) {
        echo "<p style='color: orange;'>Пользователь не является администратором. Обновляю...</p>";
        $stmt = $pdo->prepare("UPDATE users SET is_admin = 1 WHERE email = ?");
        $stmt->execute([$email]);
        echo "<p style='color: green;'>Права администратора установлены!</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Пользователь не найден. Создаю...</p>";
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, first_name, last_name, is_admin) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$email, $passwordHash, 'Администратор', 'QS']);
    echo "<p style='color: green;'>✓ Администратор создан!</p>";
}

echo "<hr>";
echo "<h3>Тестовый вход:</h3>";
echo "<p>Email: <strong>admin@qs.ru</strong></p>";
echo "<p>Пароль: <strong>admin123</strong></p>";
echo "<p><a href='login.html' style='display: inline-block; padding: 10px 20px; background: #e1a87a; color: white; text-decoration: none; border-radius: 4px; margin-top: 10px;'>Попробовать войти</a></p>";
?>

