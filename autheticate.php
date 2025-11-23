<?php
// authenticate.php
session_start();
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
header('Location: dashboard.php');
exit;
}

$identifier = trim($_POST['identifier'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($identifier) || empty($password)) {
header('Location: index.php?error=' . urlencode('Please enter both fields'));
exit;
}

// Find user by username OR email
$stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE username = :ident OR email = :ident LIMIT 1');
$stmt->execute([':ident' => $identifier]);
$user = $stmt->fetch();

if (!$user) {
header('Location: index.php?error=' . urlencode('Invalid credentials'));
exit;
}

if (!password_verify($password, $user['password'])) {
header('Location: index.php?error=' . urlencode('Invalid credentials'));
exit;
}

// Successful login
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];

header('Location: dashboard.php');
exit;