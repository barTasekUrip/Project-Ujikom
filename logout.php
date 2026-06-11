<?php
session_start();
$loggedOut = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    session_destroy();
    session_start();
    $loggedOut = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Logout - Konter Online</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container">
    <section class="overview logout-page">
      <div class="logout-card">
        <?php if ($loggedOut): ?>
          <h1>Berhasil Logout</h1>
          <p>Anda telah keluar dari akun. Terima kasih telah menggunakan Konter Online. Silakan kembali jika ingin masuk lagi.</p>
          <div class="button-group">
            <a href="login.php" class="btn-beli">Login Kembali</a>
            <a href="index.php" class="btn-secondary">Kembali ke Home</a>
          </div>
        <?php elseif (!empty($_SESSION['user'])): ?>
          <h1>Ingin Logout?</h1>
          <p>Klik tombol di bawah untuk keluar dari akun Anda. Semua sesi akan dihentikan dengan aman.</p>
          <form method="POST" class="logout-form">
            <button type="submit" class="btn-beli">Keluar Sekarang</button>
            <a href="index.php" class="btn-secondary">Batal</a>
          </form>
        <?php else: ?>
          <h1>Anda Belum Login</h1>
          <p>Sepertinya Anda belum masuk ke akun. Silakan login terlebih dahulu untuk menggunakan fitur lengkap kami.</p>
          <div class="button-group">
            <a href="login.php" class="btn-beli">Masuk</a>
            <a href="register.php" class="btn-secondary">Daftar Sekarang</a>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </div>
  <?php include 'footer.php'; ?>
</body>
</html>
