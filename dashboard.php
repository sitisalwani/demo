<?php
require __DIR__ . '/config.php';
require_login();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | BrightPath</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
  <header class="header">
    <div class="container nav">
      <a href="index.html" class="logo">Bright<span>Path</span></a>
      <nav class="nav-links open-static">
        <a href="logout.php">Log out</a>
      </nav>
    </div>
  </header>
  <main class="auth-page">
    <section class="form auth-card">
      <h1>Hello, <?= e($user['name']) ?></h1>
      <p class="auth-note">You are logged in as <?= e($user['email']) ?>.</p>
      <p>Your account is saved in the <strong>brightpath</strong> database. Use this page as the starting point for class bookings and progress reports.</p>
      <a class="btn" href="logout.php">Log out</a>
    </section>
  </main>
</body>
</html>
