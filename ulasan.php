<?php
// Memanggil header agar menu navigasi tetap sama
include 'header.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan & Testimoni - Konter Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="hero">
        <h1>Testimoni Pelanggan</h1>
        <p>Apa kata mereka yang sudah bertransaksi di Konter Online? Yuk, lihat atau bagikan pengalamanmu!</p>
    </div>

    <div class="ulasan-container">
        
        <div class="form-ulasan">
            <h3>Kirim Ulasan Anda</h3>
            <form action="" method="POST">
                <div class="input-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                </div>
                
                <div class="input-group">
                    <label for="layanan">Layanan yang Dibeli</label>
                    <select id="layanan" name="layanan" required>
                        <option value="">-- Pilih Layanan --</option>
                        <option value="Pulsa & Data">Pulsa & Paket Data</option>
                        <option value="Token Listrik">Token Listrik PLN</option>
                        <option value="Top-Up Game">Top-Up Game</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="rating">Rating</label>
                    <div class="star-rating">
                        <select id="rating" name="rating" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Puas)</option>
                            <option value="4">⭐⭐⭐⭐ (4 - Puas)</option>
                            <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                            <option value="2">⭐⭐ (2 - Kurang)</option>
                            <option value="1">⭐ (1 - Kecewa)</option>
                        </select>
                    </div>
                </div>

                <div class="input-group">
                    <label for="pesan">Isi Ulasan</label>
                    <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pengalaman bertransaksi di sini..." required></textarea>
                </div>

                <button type="submit" class="btn-kirim">Kirim Ulasan</button>
            </form>
        </div>

        <div class="daftar-ulasan">
            <h3>Ulasan Terbaru</h3>

            <div class="card-ulasan">
                <div class="ulasan-header">
                    <h4>Budi Santoso</h4>
                    <span class="badge-layanan">Top-Up Game</span>
                </div>
                <div class="rating-display">⭐⭐⭐⭐⭐</div>
                <p class="ulasan-teks">"Prosesnya cepat banget! Baru bayar semenit, diamond ML langsung masuk ke akun. Mantap, bakal langganan di sini."</p>
                <small class="ulasan-waktu">10 Juni 2026</small>
            </div>

            <div class="card-ulasan">
                <div class="ulasan-header">
                    <h4>Siti Rahma</h4>
                    <span class="badge-layanan">Token Listrik</span>
                </div>
                <div class="rating-display">⭐⭐⭐⭐⭐</div>
                <p class="ulasan-teks">"Sangat membantu pas token listrik habis tengah malam. Respon sistem otomatisnya instan tanpa ribet."</p>
                <small class="ulasan-waktu">09 Juni 2026</small>
            </div>

            <div class="card-ulasan">
                <div class="ulasan-header">
                    <h4>Rian Wijaya</h4>
                    <span class="badge-layanan">Pulsa & Data</span>
                </div>
                <div class="rating-display">⭐⭐⭐⭐</div>
                <p class="ulasan-teks">"Harga pulsanya lebih murah dibanding konter sebelah. Aplikasi webnya juga ringan dibuka lewat HP."</p>
                <small class="ulasan-waktu">08 Juni 2026</small>
            </div>

        </div>

    </div>

</body>
</html>

<?php
// Memanggil footer di bagian bawah
include 'footer.php';
?>