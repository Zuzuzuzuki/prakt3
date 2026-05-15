<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

$response = ['loggedIn' => false];

if (!isset($_SESSION['user_id'])) {
    echo json_encode($response);
    exit;
}

require __DIR__ . '/db.php';

try {
    $stmt = $pdo->prepare('SELECT first_name, last_name, email FROM users WHERE id = :id LIMIT 1');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        $response = [
            'loggedIn'  => true,
            'firstName' => $user['first_name'],
            'lastName'  => $user['last_name'],
            'email'     => $user['email'],
        ];
    }
} catch (PDOException $e) {
}

echo json_encode($response);

