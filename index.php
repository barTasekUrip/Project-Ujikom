<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Konter Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <section class="hero">
            <h1>Selamat Datang di Konter Online</h1>
            <p>Melayani kebutuhan digital Anda dengan cepat, aman, dan terpercaya. Temukan pulsa, token listrik, paket data, serta top-up game dalam satu platform.</p>
        </section>

        <section class="intro-block">
            <div class="intro-text">
                <h2>Apa yang Bisa Anda Dapatkan?</h2>
                <p>Konter Online hadir untuk memberikan pengalaman belanja digital yang mudah. Kami mendukung semua operator dan menyediakan pilihan layanan yang fleksibel untuk penggunaan harian maupun gaming.</p>
            </div>
        </section>

        <section class="services-container">
            <div class="card">
                <img src="https://img.icons8.com/fluency/96/phone.png" alt="Pulsa">
                <h3>Isi Pulsa & Data</h3>
                <p>Isi pulsa dan paket data untuk semua operator dengan proses cepat dan harga bersaing.</p>
                <a href="produk.php" class="btn-beli">Lihat Detail</a>
            </div>

            <div class="card">
                <img src="https://img.icons8.com/fluency/96/electricity.png" alt="Listrik">
                <h3>Token Listrik PLN</h3>
                <p>Isi token listrik prabayar kapan saja, 24 jam nonstop, tanpa ribet secara online.</p>
                <a href="produk.php" class="btn-beli">Lihat Detail</a>
            </div>

            <div class="card">
                <img src="https://img.icons8.com/fluency/96/controller.png" alt="Game">
                <h3>Top-Up Game</h3>
                <p>Top up voucher dan diamond dari game populer dengan harga terjangkau.</p>
                <a href="produk.php" class="btn-beli">Lihat Detail</a>
            </div>
        </section>

        <section class="benefits-grid">
            <div class="benefit-card">
                <h3>Mudah Digunakan</h3>
                <p>Antarmuka sederhana untuk pemesanan yang cepat tanpa proses panjang.</p>
            </div>
            <div class="benefit-card">
                <h3>Support 24/7</h3>
                <p>Tim kami siap membantu jika Anda punya pertanyaan atau butuh bantuan transaksi.</p>
            </div>
            <div class="benefit-card">
                <h3>Transaksi Aman</h3>
                <p>Semua pembayaran dan data pelanggan kami jaga dengan baik.</p>
            </div>
        </section>

        <section class="table-wrapper">
            <h2>Daftar Produk Unggulan</h2>
            <p class="table-description">Lihat pilihan layanan utama yang kami tawarkan dan harga mulai yang dapat Anda pilih.</p>
            <table class="product-table">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Deskripsi</th>
                        <th>Harga Mulai</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Pulsa</td>
                        <td>Pulsa semua operator dengan pengisian cepat.</td>
                        <td>Rp 5.000</td>
                    </tr>
                    <tr>
                        <td>Token Listrik</td>
                        <td>Token PLN prabayar 24 jam.</td>
                        <td>Rp 20.000</td>
                    </tr>
                    <tr>
                        <td>Top-Up Game</td>
                        <td>Diamond & voucher game populer.</td>
                        <td>Rp 10.000</td>
                    </tr>
                    <tr>
                        <td>Paket Data</td>
                        <td>Paket internet harian, mingguan, dan bulanan.</td>
                        <td>Rp 15.000</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>