<?php
session_start();

if (!empty($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['logout'])) {
        session_destroy();
        header('Location: login.php');
        exit();
    }

    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === '12345') {
        $_SESSION['user'] = $username;
        header('Location: index.php');
        exit();
    }

    $error = 'Username atau password salah!';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container">
    <section class="overview login-page">
      <?php if (!empty($_SESSION['user'])): ?>
        <div class="logged-in-card">
          <h2>Anda sudah masuk</h2>
          <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>. Anda dapat kembali ke halaman utama atau keluar dari sesi ini.</p>
          <div class="button-group">
            <a href="index.php" class="btn-beli">Kembali ke Home</a>
            <form method="POST" class="inline-form">
              <button type="submit" name="logout" class="btn-secondary">Keluar</button>
            </form>
          </div>
        </div>
      <?php else: ?>
        <div class="login-card">
          <h2>Masuk ke Konter Online</h2>
          <p>Gunakan akun Anda untuk mendapatkan akses cepat ke layanan pulsa, token listrik, dan top-up game.</p>

          <form method="POST" action="">
            <div class="form-card">
              <label for="username">Username</label>
              <input type="text" id="username" name="username" required>

              <label for="password">Password</label>
              <input type="password" id="password" name="password" required>

              <button type="submit" class="btn-beli">Login</button>
            </div>
          </form>

          <?php if (isset($error)): ?>
            <p class="error-message"><?php echo $error; ?></p>
          <?php endif; ?>

          <p class="register-prompt">Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
        </div>
      <?php endif; ?>
    </section>
  </div>
  <?php include 'footer.php'; ?>
</body>
</html>
