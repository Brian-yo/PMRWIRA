<?php 
include 'koneksi.php';  

if (isset($_GET['id'])) {     
    $id = $_GET['id'];     
    $safe_id = mysqli_real_escape_string($conn, $id);
    $query = mysqli_query($conn, "SELECT * FROM pendaftaran WHERE id = '$safe_id'");     
    $data  = mysqli_fetch_assoc($query);      
    
    if (!$data) {         
        echo "<script>alert('Data tidak ditemukan!'); window.location='admin.php';</script>";         
        exit;     
    } 
} else {     
    header("Location: admin.php");     
    exit; 
} 
?>  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KTA Minimalist Modern - <?= htmlspecialchars($data['nm_lengkap']); ?></title>
    <style>
        :root {
            --pvc-width: 53.98mm;
            --pvc-height: 85.6mm;
            --pmi-red: #E11A27;
            --dark: #121212;
            --gray: #666666;
            --light-bg: #F2F2F2;
        }

        * { box-sizing: border-box; }
        /* Ensure printed colors are preserved where supported */
        html, body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        body {
            background: #E0E0E0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Inter', -apple-system, sans-serif;
            color: var(--dark);
        }

        .id-card {
            width: var(--pvc-width);
            height: var(--pvc-height);
            background: #ffffff;
            border-radius: 4mm;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: relative;
        }

        /* Top Minimalist Header */
        .header {
            padding: 5mm 6mm 4mm;
            text-align: left;
        }

        .logo-pmi {
            height: 7mm;
            margin-bottom: 1mm;
        }

        .header h1 {
            margin: 0;
            font-size: 7pt;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .header p {
            margin: 0;
            font-size: 5.5pt;
            color: var(--pmi-red);
            font-weight: 600;
        }

        /* Foto Kecil & Modern (Mungil) */
        .photo-wrap {
            padding: 0 6mm;
            margin-bottom: 5mm;
        }

        .photo-box {
            width: 18mm; /* Ukuran sangat minimalis */
            height: 18mm;
            background: var(--light-bg);
            border-radius: 2mm; /* Square with rounded corners */
            overflow: hidden;
            border: 0.1mm solid #eee;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Detail Informasi */
        .details {
            padding: 0 6mm;
            flex: 1;
        }

        .info-group {
            margin-bottom: 4mm;
        }

        .label {
            font-size: 4.5pt;
            color: var(--gray);
            text-transform: uppercase;
            font-weight: 700;
            display: block;
            margin-bottom: 0.5mm;
        }

        .value-name {
            font-size: 9pt;
            font-weight: 800;
            line-height: 1.1;
            margin: 0;
        }

        .value-id {
            font-size: 6.5pt;
            color: var(--pmi-red);
            font-weight: 700;
            margin-top: 1mm;
        }

        .other-info {
            display: flex;
            gap: 4mm;
            margin-top: 5mm;
            border-top: 0.1mm solid #f0f0f0;
            padding-top: 4mm;
        }

        .info-sub {
            flex: 1;
        }

        .value-sub {
            font-size: 6pt;
            font-weight: 600;
            color: var(--dark);
        }

        /* Footer Polos */
        .footer {
            padding: 6mm;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .status-dot {
            display: flex;
            align-items: center;
            gap: 1.5mm;
            font-size: 5pt;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--gray);
        }

        .dot {
            width: 1.5mm;
            height: 1.5mm;
            background: #27ae60;
            border-radius: 50%;
        }

        .address {
            font-size: 4pt;
            color: #bbb;
            text-align: right;
            max-width: 50%;
        }

        /* Buttons */
        .no-print { margin-top: 20px; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer; font-weight: 700; text-decoration: none; font-size: 13px; transition: 0.2s; }
        .btn-back { background: #fff; color: #333; border: 1px solid #ddd; }
        .btn-print { background: var(--dark); color: white; }

      /* Aturan Khusus Cetak */
@media print {
    /* 1. Menghilangkan elemen yang tidak perlu dicetak */
    body { 
        background: none !important; 
        padding: 0 !important; 
        margin: 0 !important;
        display: block !important; /* Reset display flex agar tidak berantakan */
    }
    
    .no-print, header, footer { 
        display: none !important; 
    }

    /* 2. Mengatur ukuran kertas cetak agar pas seukuran kartu */
    @page {
        size: 53.98mm 85.6mm; /* Ukuran Standar PVC */
        margin: 0;
    }

    /* 3. Menghilangkan Shadow dan Border saat print agar bersih */
    .id-card {
        box-shadow: none !important;
        border: none !important;
        margin: 0 !important;
        border-radius: 0 !important; /* Opsional: kotak sempurna saat dipotong */
        width: 100%;
        height: 100%;
    }
}
    </style>
</head>
<body>

    <div class="id-card">
        <div class="header">
            <img src="../Logo/Palang Merah Indonesia.png" class="logo-pmi" alt="Logo">
            <h1>Palang Merah Indonesia</h1>
            <p>Unit SMKN Pasirian</p>
        </div>

        <div class="photo-wrap">
            <div class="photo-box">
                <?php 
                $path_foto = "uploads/" . $data['Foto'];
                if (!empty($data['Foto']) && file_exists($path_foto)): ?>
                    <img src="<?= $path_foto; ?>" alt="Member">
                <?php else: ?>
                    <div style="height:100%; display:flex; align-items:center; justify-content:center; color:#ddd; font-size:5pt;">3x4</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="details">
            <div class="info-group">
                <span class="label">Nama Lengkap</span>
                <h2 class="value-name"><?= htmlspecialchars($data['nm_lengkap']); ?></h2>
                <div class="value-id">NISN. <?= htmlspecialchars($data['nisn']); ?></div>
            </div>

            <div class="other-info">
                <div class="info-sub">
                    <span class="label">Divisi</span>
                    <span class="value-sub"><?= htmlspecialchars($data['sks_bidang']); ?></span>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="status-dot">
                <div class="dot"></div>
                Anggota Aktif
            </div>
            <div class="address">
                Pasirian, Lumajang
            </div>
        </div>
    </div>

    <div class="no-print">
        <a href="admin.php" class="btn btn-back">Kembali</a>
        <button onclick="window.print()" class="btn btn-print">Cetak Kartu</button>
    </div>

</body>
</html>