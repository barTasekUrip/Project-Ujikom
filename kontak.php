<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kontak - Konter Online</title>
  <link rel="stylesheet" href="css/style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
  <?php include 'header.php'; ?>
  <div class="container">
    <section class="overview contact-layout">
      <div class="contact-info">
        <h1>Hubungi Kami</h1>
        <p>Butuh bantuan atau ingin menanyakan layanan kami? Tim Konter Online siap membantu kapan saja.</p>
        <div class="details-list">
          <div>
            <strong>Telepon:</strong>
            <p>0812-3456-7890</p>
          </div>
          <div>
            <strong>Email:</strong>
            <p>support@konteronline.com</p>
          </div>
          <div>
            <strong>Jam Operasional:</strong>
            <p>Senin - Minggu, 08:00 - 22:00</p>
          </div>
        </div>
      </div>
      <form action="#" method="post" onsubmit="return false;" class="contact-form">
        <div class="form-card">
          <label for="nama">Nama:</label>
          <input type="text" id="nama" name="nama" required>

          <label for="email">Email:</label>
          <input type="email" id="email" name="email" required>

          <label for="pesan">Pesan:</label>
          <textarea id="pesan" name="pesan" rows="5" required></textarea>

          <button type="submit">Kirim Pesan</button>
        </div>
      </form>
    </section>
  </div>
  <?php include 'footer.php'; ?>
</body>
</html>
