<?php
session_start();
if (isset($_SESSION['user_id'])) {
// Already logged in — redirect to protected page or dashboard
header('Location: dashboard.php');
exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<main class="center">
<form class="card" method="post" action="autheticate.php" autocomplete="off">
<h2>Sign in</h2>

<?php if (!empty($_GET['error'])): ?>
<div class="error"><?=htmlspecialchars($_GET['error'])?></div>
<?php endif; ?>

<label for="username">Username or email</label>
<input id="username" name="identifier" type="text" required autofocus>

<label for="password">Password</label>
<input id="password" name="password" type="password" required>

<button type="submit">Login</button>

<div class="help">
<a href="register.php">Create account</a>
</div>
</form>
</main>
</body>
</html>