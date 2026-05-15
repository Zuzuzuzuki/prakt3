<?php
session_start();
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: login.html?error=empty');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, first_name, last_name, password_hash, is_admin FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        header('Location: login.html?error=invalid');
        exit;
    }

    if (!password_verify($password, $user['password_hash'])) {
        header('Location: login.html?error=invalid');
        exit;
    }

    if ($user['is_admin'] == 1) {
        $_SESSION['admin_id'] = $user['id'];
        header('Location: admin/index.php');
        exit;
    }
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['first_name'];
    $_SESSION['user_last'] = $user['last_name'];
    $_SESSION['user_email'] = $email;
    header('Location: account.php?logged=1');
    exit;
} catch (PDOException $e) {
    header('Location: login.html?error=db');
    exit;
}

