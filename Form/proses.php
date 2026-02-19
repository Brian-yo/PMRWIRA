<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    // 1. Ambil data dari form
    $nm_lengkap = $_POST['nm_lengkap'];
    $nik        = $_POST['nik'];
    $nisn       = $_POST['nisn'];
    $tmp_lahir  = $_POST['tmp_lahir'];
    $tgl_lahir  = $_POST['tgl_lahir'];
    $no_telp    = $_POST['no_telp'];
    $jkel       = $_POST['jkel'];
    $kelas      = $_POST['kelas'];
    $sks_bidang = $_POST['sks_bidang'];
    $motivasi   = $_POST['motivasi'];

    // 2. Logika Upload Foto
    $foto_nama = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $foto_size = $_FILES['foto']['size'];
    
    // Tentukan folder penyimpanan
    $folder = "uploads/"; 
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Buat nama file unik agar tidak bentrok di folder
    $ekstensi    = pathinfo($foto_nama, PATHINFO_EXTENSION);
    $nama_baru   = "PMR_" . uniqid() . "_" . $nisn . "." . $ekstensi;
    $target_file = $folder . $nama_baru;

    // Validasi Ukuran (Maks 2MB)
    if ($foto_size > 2000000) {
        echo "<script>alert('Gagal! Ukuran foto terlalu besar (Maks 2MB)'); window.history.back();</script>";
        exit;
    }

    // Proses pindah file ke folder 'uploads'
    if (move_uploaded_file($foto_tmp, $target_file)) {
        
        // 3. Masukkan ke Database
        // Sesuai screenshot kamu: Kolom foto diawali huruf besar 'Foto'
        $stmt = $conn->prepare("INSERT INTO pendaftaran (nm_lengkap, nik, nisn, tmp_lahir, tgl_lahir, no_telp, jkel, kelas, sks_bidang, motivasi, Foto) 
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Menggunakan "sssssssssss" karena semua kolom target sekarang adalah varchar/text/date
        $stmt->bind_param("sssssssssss", 
            $nm_lengkap, 
            $nik, 
            $nisn, 
            $tmp_lahir, 
            $tgl_lahir, 
            $no_telp, 
            $jkel, 
            $kelas, 
            $sks_bidang, 
            $motivasi, 
            $nama_baru // Nama file yang akan masuk ke kolom 'Foto'
        );

        if ($stmt->execute()) {
            echo "<script>
                    alert('Pendaftaran Berhasil Disimpan!');
                    window.location.href = 'admin.php';
                  </script>";
        } else {
            echo "Gagal menyimpan ke database: " . $stmt->error;
        }
        $stmt->close();

    } else {
        echo "Gagal mengupload foto. Pastikan folder 'uploads' sudah dibuat dan memiliki izin tulis.";
    }

} else {
    header("Location: Form.php");
}
?>