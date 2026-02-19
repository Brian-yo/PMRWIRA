<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran PMR SMKN Pasirian</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; margin: 0; padding: 40px 20px; color: #1e293b;
        }
        .registration-container { max-width: 750px; margin: auto; }
        .form-box { background: white; padding: 45px; border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.04); }
        
        .header { text-align: center; margin-bottom: 35px; }
        .form-logo { width: 80px; margin-bottom: 15px; }
        .header h1 { font-size: 26px; margin: 0; color: #d90429; font-weight: 800; }
        
        .section-title { 
            font-weight: 800; font-size: 13px; text-transform: uppercase; 
            letter-spacing: 1.5px; color: #94a3b8; margin: 40px 0 20px;
            display: flex; align-items: center; gap: 15px;
        }
        .section-title::after { content: ""; flex: 1; height: 1px; background: #e2e8f0; }

        .input-field { margin-bottom: 25px; }
        .input-field label { display: block; margin-bottom: 10px; font-weight: 600; font-size: 15px; color: #334155; }
        
        /* TEXTFIELD BESAR & LEGA */
        .input-field input, .input-field select, .input-field textarea {
            width: 100%; padding: 18px 22px; font-size: 16px; 
            border: 2px solid #e2e8f0; border-radius: 14px; box-sizing: border-box;
            font-family: inherit; transition: 0.3s; background: #fcfdfe; color: #1e293b;
        }
        
        .input-field input::placeholder { color: #cbd5e1; }
        .input-field input:focus { 
            border-color: #d90429; outline: none; background: white; 
            box-shadow: 0 0 0 4px rgba(217, 4, 41, 0.08); 
        }

        .row { display: flex; gap: 20px; }
        .row .input-field { flex: 1; }

        .submit-btn {
            width: 100%; padding: 20px; background: #d90429; color: white;
            border: none; border-radius: 14px; font-size: 17px; font-weight: 800;
            cursor: pointer; transition: 0.3s; margin-top: 15px; letter-spacing: 1px;
        }
        .submit-btn:hover { background: #ef233c; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(217, 4, 41, 0.2); }

        @media (max-width: 600px) { .row { flex-direction: column; gap: 0; } }

        /* Tombol Kembali Floating */
.back-to-home {
    position: absolute;
    top: 20px;
    left: 20px;
    text-decoration: none;
    color: #64748b;
    font-size: 14px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    transition: 0.3s;
    z-index: 100; /* Agar selalu di depan */
}

.back-to-home:hover {
    color: #d90429;
    transform: translateX(-5px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}
    </style>
</head>
<body>
<a href="../web/Laman.php" class="back-to-home">
    <span style="font-size: 18px;">←</span> Kembali ke Beranda
</a>
<div class="registration-container">
    <div class="form-box">
        <div class="header">
            <img src="../Logo/Palang Merah Indonesia.png" alt="Logo PMI" class="form-logo">
            <h1>Pendaftaran PMR</h1>
            <p style="color: #64748b;">Silakan lengkapi form di bawah ini dengan benar.</p>
        </div>

        <form id="registrationForm" method="POST" action="proses.php" enctype="multipart/form-data">
            <div class="section-title">Identitas Utama</div>
            <div class="input-field">
                <label>Nama Lengkap</label>
                <input type="text" name="nm_lengkap" placeholder="Contoh: Budi Santoso" required>
            </div>

            <div class="row">
                <div class="input-field">
                    <label>NIK (16 Digit)</label>
                    <input type="number" name="nik" placeholder="3508..." required>
                </div>
                <div class="input-field">
                    <label>NISN (10 Digit)</label>
                    <input type="number" name="nisn" placeholder="00..." required>
                </div>
            </div>

            <div class="section-title">Data Kelahiran & Kontak</div>
            <div class="row">
                <div class="input-field">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tmp_lahir" placeholder="Kota Lahir" required>
                </div>
                <div class="input-field">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" required>
                </div>
            </div>

            <div class="input-field">
                <label>Nomor WhatsApp</label>
                <input type="number" name="no_telp" placeholder="08..." required>
            </div>

            <div class="section-title">Informasi Sekolah</div>
            <div class="row">
                <div class="input-field">
                    <label>Kelas & Jurusan</label>
                    <input type="text" name="kelas" placeholder="XI RPL 1" required>
                </div>
                <div class="input-field">
                    <label>Jenis Kelamin</label>
                    <select name="jkel" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

           <div class="input-field">
                    <label>Seksi Bidang</label>
                    <select name="sks_bidang" required>
                        <option value="">-- Pilih Bidang Yang Diminati --</option>
                        <option value="Humas">Humas</option>
                        <option value="Obat-obatan">Obat-obatan</option>
                        <option value="TTD">TTD - Tablet Tambah Darah</option>
                        <option value="Kreatif">Kreatif & Dokumentasi</option>
                        <option value="Perkap">Perlengkapan</option>
                        <option value="PKM">PKM - Pengabdian Kepada Masyarakat</option>
                        <option value="POSBINDU">POSBINDU - Pos Binaan Terpadu</option>
                        <option value="PHBS">PHBS - Perilaku Hidup Bersih & Sehat</option>
                        <option value="UMUM">Umum</option>
                    </select>
                </div>

            <div class="input-field">
                <label>Foto Profil</label>
                <input type="file" name="foto" required>
            </div>

            <div class="input-field">
                <label>Motivasi</label>
                <textarea name="motivasi" rows="4" placeholder="Apa alasanmu bergabung?"></textarea>
            </div>

            <button type="submit" name="submit" class="submit-btn">KIRIM PENDAFTARAN</button>
        </form>
    </div>
</div>

</body>
</html>