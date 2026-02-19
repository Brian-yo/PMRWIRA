<?php
$pesan_status = "";

// Memeriksa apakah formulir telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengambil data dari input
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);

    // Logika sederhana untuk memberikan respon
    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        $pesan_status = "Terima kasih, $nama! Pesan Anda telah berhasil dikirim.";
    } else {
        $pesan_status = "Mohon lengkapi semua kolom formulir.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - PMR SMKN Pasirian</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 500px; background: white; padding: 30px; border-radius: 10px; margin: auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .status { padding: 10px; margin-bottom: 20px; border-radius: 5px; background: #e7f3fe; color: #31708f; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background-color: #d90429; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; width: 100%; }
        button:hover { background-color: #ef233c; }
    </style>
</head>
<body>

<div class="container">
    <h2>Hubungi Kami 📩</h2>
    
    <?php if ($pesan_status): ?>
        <div class="status"><?php echo $pesan_status; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" placeholder="Masukkan nama Anda" required>

        <label>Alamat Email</label>
        <input type="email" name="email" placeholder="email@contoh.com" required>

        <label>Pesan</label>
        <textarea name="pesan" rows="5" placeholder="Tuliskan pesan Anda di sini..." required></textarea>

        <button type="submit">Kirim Pesan</button>
    </form>
</div>

</body>
</html>

