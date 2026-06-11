<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
  <div class="nav-inner">
    <a class="brand" href="index.php">KonterOnline</a>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="produk.php">Produk</a></li>
      <li><a href="tentang.php">Tentang</a></li>
      <li><a href="ulasan.php">Ulasan</a></li>
      <li><a href="kontak.php">Kontak</a></li>
      <?php if (!empty($_SESSION['user'])): ?>
        <li><a href="logout.php">Keluar</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Daftar</a></li>
        <li><a href="logout.php">Logout</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
