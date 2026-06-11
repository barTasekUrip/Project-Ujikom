<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Register - Konter Online</title>
  <link rel="stylesheet" href="css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container">
    <section class="overview register-page">
      <div class="register-card">
        <h1>Daftar Sekarang</h1>
        <p>Buat akun baru untuk menikmati layanan pulsa, token listrik, dan top-up game lebih cepat.</p>

        <form method="POST" action="#" onsubmit="return false;">
          <div class="form-card">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" required>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn-beli">Daftar Sekarang</button>
          </div>
        </form>

        <p class="register-prompt">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
      </div>
    </section>
  </div>
  <?php include 'footer.php'; ?>
</body>
</html>
