<?php
require __DIR__ . '/config.php';
start_session();

if (current_user()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';
$registered = isset($_GET['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registered = false;
    if (!csrf_valid()) {
        $error = 'The form expired. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $stmt = db()->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Invalid email or password.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
            ];
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | BrightPath</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
  <header class="header">
    <div class="container nav">
      <a href="index.html" class="logo">Bright<span>Path</span></a>
      <nav class="nav-links open-static">
        <a href="register.php">Register</a>
      </nav>
    </div>
  </header>
  <main class="auth-page">
    <form class="form auth-card" method="post" action="login.php">
      <h1>Welcome back</h1>
      <p class="auth-note">Log in to your BrightPath account.</p>
      <?php if ($registered): ?>
        <p class="form-status ok">Account created. You can log in now.</p>
      <?php endif; ?>
      <?php if ($error): ?>
        <p class="form-status err"><?= e($error) ?></p>
      <?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <label>Email
        <input type="email" name="email" required value="<?= e($email) ?>" autocomplete="username">
      </label>
      <label>Password
        <input type="password" name="password" required autocomplete="current-password">
      </label>
      <button type="submit" class="btn btn-block">Log in</button>
      <p class="auth-switch">New here? <a href="register.php">Create an account</a></p>
    </form>
  </main>
</body>
</html>
