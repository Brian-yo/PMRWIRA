<?php
include 'koneksi.php';

// --- LOGIKA HAPUS DATA ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $hapus_query = "DELETE FROM pendaftaran WHERE id = '$id'";
    $eksekusi = mysqli_query($conn, $hapus_query);

    if ($eksekusi) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='admin.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data.');</script>";
    }
}

// Ambil semua data dari tabel pendaftaran
$query = "SELECT * FROM pendaftaran ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Database Anggota PMR</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* MENGHILANGKAN SCROLLBAR GLOBAL */
        html, body { 
            height: 100%; margin: 0; padding: 0; overflow: hidden; 
            font-family: 'Plus Jakarta Sans', sans-serif; background: #f1f5f9; 
        }

        .app-wrapper {
            display: flex; flex-direction: column; height: 100vh; padding: 25px; box-sizing: border-box;
        }

        .container-card { 
            background: white; border-radius: 24px; display: flex; flex-direction: column; 
            height: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-top: 6px solid #d90429;
            overflow: hidden;
        }

        /* Bagian Atas Tetap */
        .header-bar { 
            padding: 25px 35px; border-bottom: 1px solid #f1f5f9;
            display: flex; justify-content: space-between; align-items: center;
        }
        
        h2 { color: #d90429; margin: 0; font-size: 22px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        
        .btn-group { display: flex; gap: 12px; }
        .btn { padding: 12px 20px; border-radius: 12px; text-decoration: none; font-weight: 700; font-size: 13px; transition: 0.3s; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .btn-add { background: #d90429; color: white; }
        .btn-print { background: #1e293b; color: white; }
        .btn-add:hover { background: #ef233c; transform: translateY(-2px); }

        /* AREA TABEL DENGAN SCROLL INTERNAL */
        .table-container { flex: 1; overflow-y: auto; padding: 0 35px; }
        .table-container::-webkit-scrollbar { width: 6px; }
        .table-container::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th { 
            position: sticky; top: 0; background: white; z-index: 10;
            padding: 20px 15px; text-align: left; font-size: 11px; 
            text-transform: uppercase; letter-spacing: 1px; color: #94a3b8;
            border-bottom: 2px solid #f8fafc;
        }
        
        td { padding: 18px 15px; border-bottom: 1px solid #f8fafc; font-size: 14px; vertical-align: middle; }
        tr:hover { background-color: #fcfdfe; }

        /* Style per Kolom */
        .name-tag { color: #1e293b; font-weight: 700; text-decoration: none; }
        .sub-info { font-size: 12px; color: #64748b; margin-top: 4px; display: block; }
        .id-badge { background: #f1f5f9; padding: 4px 8px; border-radius: 6px; font-family: monospace; font-weight: bold; color: #475569; }
        .wa-link { color: #16a34a; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
        .bidang-tag { color: #d90429; font-weight: 700; font-size: 13px; }
        .btn-delete { color: #94a3b8; text-decoration: none; font-size: 20px; transition: 0.2s; }
        .btn-delete:hover { color: #d90429; }

        @media print {
            .app-wrapper { padding: 0; }
            .header-bar, .btn-delete, th:last-child, td:last-child { display: none; }
            body { overflow: visible; }
            .table-container { overflow: visible; }
        }
    </style>
</head>
<body>

<div class="app-wrapper">
    <div class="container-card">
        <div class="header-bar">
            <h2>📋 Database Calon Anggota PMR</h2>
            <div class="btn-group">
                <a href="Form.php" class="btn btn-add">✚ Tambah Anggota</a>
                <a href="javascript:window.print()" class="btn btn-print">🖨️ Cetak Laporan</a>
            </div>
        </div>
        
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama & JK</th>
                        <th>NIK & NISN</th>
                        <th>Kelas & WhatsApp</th>
                        <th>Bidang</th>
                        <th style="text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td><span class="id-badge"><?= $no++; ?></span></td>
                        <td>
                            <a href="detail.php?id=<?= $row['id']; ?>" class="name-tag">
                                <?= htmlspecialchars($row['nm_lengkap']); ?>
                            </a>
                            <span class="sub-info"><?= $row['jkel'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></span>
                        </td>
                        <td>
                            <div style="font-size: 12px; line-height: 1.6;">
                                <strong>NIK:</strong> <?= htmlspecialchars($row['nik']); ?><br>
                                <strong>NISN:</strong> <?= htmlspecialchars($row['nisn']); ?>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 13px;">
                                <span>Kelas: <?= htmlspecialchars($row['kelas']); ?></span><br>
                                <span><?= htmlspecialchars($row['no_telp']); ?></span>
                            </div>
                        </td>
                        <td>
                            <span class="bidang-tag"><?= htmlspecialchars($row['sks_bidang']); ?></span>
                        </td>
                        <td style="text-align: center;">
                            <a href="?hapus=<?= $row['id']; ?>" 
                               class="btn-delete" 
                               onclick="return confirm('Hapus data <?= $row['nm_lengkap']; ?>?')">
                               ×
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>