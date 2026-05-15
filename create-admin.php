<?php
require_once 'db.php';

$email = 'admin@qs.ru';
$password = 'admin123';
$firstName = 'Администратор';
$lastName = 'QS';

$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
$existing = $stmt->fetch();

if ($existing) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, is_admin = 1, first_name = ?, last_name = ? WHERE email = ?");
    $stmt->execute([$passwordHash, $firstName, $lastName, $email]);
    echo "Администратор обновлён!<br>";
} else {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password_hash, first_name, last_name, is_admin) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$email, $passwordHash, $firstName, $lastName]);
    echo "Администратор создан!<br>";
}

echo "<h2>Данные для входа:</h2>";
echo "Email: <strong>$email</strong><br>";
echo "Пароль: <strong>$password</strong><br>";
echo "<br>";
echo "<p><a href='login.html' style='display: inline-block; padding: 10px 20px; background: #e1a87a; color: white; text-decoration: none; border-radius: 4px;'>Войти через страницу входа</a></p>";
echo "<p><a href='admin-login.php' style='display: inline-block; padding: 10px 20px; background: #050505; color: white; text-decoration: none; border-radius: 4px;'>Войти в админ-панель напрямую</a></p>";
?>

