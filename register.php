<?php
// register.php
require_once __DIR__ . '/includes/db.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

if (!$username || !$email || !$password) $errors[] = 'All fields are required.';
if ($password !== $password2) $errors[] = 'Passwords do not match.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email.';

if (empty($errors)) {
// Check existing
$stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
$stmt->execute([':u'=>$username, ':e'=>$email]);
if ($stmt->fetch()) {
$errors[] = 'Username or email already taken.';
} else {
$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (:u,:e,:p)');
$ins->execute([':u'=>$username, ':e'=>$email, ':p'=>$hash]);
header('Location: index.php?success=' . urlencode('Account created. Please log in.'));
exit;
}
}
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="css/styles.css">
<title>Register</title>
</head>
<body>
<main class="center">
<form class="card" method="post">
<h2>Create account</h2>
<?php if (!empty($errors)): ?>
<div class="error"><?php echo implode('<br>', array_map('htmlspecialchars',$errors)); ?></div>
<?php endif; ?>

<label>Username</label>
<input name="username" required>

<label>Email</label>
<input name="email" type="email" required>

<label>Password</label>
<input name="password" type="password" required>

<label>Confirm password</label>
<input name="password2" type="password" required>

<button type="submit">Register</button>
<div class="help"><a href="index.php">Back to login</a></div>
</form>
</main>
</body>
</html>