<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palang Merah Remaja SMK Negeri Pasirian</title>
    <link rel="stylesheet" href="laman.css">
    <style>
        /* Responsive overrides for mobile */
        nav { display:flex; justify-content:space-between; align-items:center; padding:12px 18px; }
        nav .logo { font-weight:700; font-size:16px; }
        nav ul { display:flex; gap:14px; list-style:none; margin:0; padding:0; align-items:center; }
        nav ul li a { text-decoration:none; color:inherit; padding:8px 10px; display:block; }
        .hero { padding:48px 18px; }
        .hero .hero-content { max-width:760px; margin:0 auto; text-align:center; }
        .grid-container { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; }

        /* Mobile */
        @media (max-width: 768px) {
            nav ul { display:none; position:absolute; top:56px; right:12px; background:#fff; flex-direction:column; box-shadow:0 6px 18px rgba(0,0,0,0.08); border-radius:8px; padding:8px; }
            nav.open ul { display:flex; }
            .nav-toggle { display:block; background:transparent; border:0; width:36px; height:28px; padding:6px; cursor:pointer; }
            .nav-toggle .bar { display:block; height:3px; width:100%; background:#111; border-radius:3px; margin:4px 0; transition: transform 0.28s ease, opacity 0.28s ease; }
            nav.open .nav-toggle .bar:nth-child(1) { transform: translateY(7px) rotate(45deg); }
            nav.open .nav-toggle .bar:nth-child(2) { opacity: 0; }
            nav.open .nav-toggle .bar:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
            .hero { padding:36px 12px; }
            .hero .hero-content h1 { font-size:20px; }
            .hero .hero-content p { font-size:14px; }
            .grid-container { grid-template-columns: 1fr; padding:0 12px; }
            .card { padding:14px; }
            .logo span { display:block; font-size:12px; }
        }
        /* show nav toggle only on small screens */
        .nav-toggle { display:none; width:36px; height:28px; padding:6px; background:transparent; border:0; }

        /* --- CSS BARU UNTUK OPTIMASI HP --- */

/* Memastikan body tidak goyang saat menu dibuka */
body { overflow-x: hidden; }

/* Navbar Default (Desktop) */
nav { 
    display: flex; justify-content: space-between; align-items: center; 
    padding: 15px 5%; background: white; position: sticky; top: 0; z-index: 1000;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

nav .logo { font-weight: 800; color: #d90429; font-size: 18px; }

nav ul { display: flex; gap: 20px; list-style: none; margin: 0; padding: 0; }

nav ul li a { 
    text-decoration: none; color: #334155; font-weight: 600; font-size: 14px; 
    transition: 0.3s; 
}

/* Sembunyikan toggle di Desktop */
.nav-toggle { display: none; }

/* --- MOBILE RESPONSIVE (Max 768px) --- */
@media (max-width: 768px) {
    .nav-toggle { 
        display: block; /* Munculkan di HP */
        position: relative; z-index: 1100; cursor: pointer;
        background: none; border: none; padding: 10px;
    }

    nav ul { 
        position: fixed; top: 0; right: -100%; /* Sembunyi di kanan luar layar */
        width: 70%; height: 100vh; background: white;
        flex-direction: column; justify-content: center; align-items: center;
        transition: 0.4s ease-in-out; box-shadow: -10px 0 30px rgba(0,0,0,0.1);
    }

    /* Saat menu terbuka */
    nav.open ul { right: 0; }

    nav ul li { margin: 15px 0; }
    
    nav ul li a { font-size: 18px; }

    /* Penyesuaian Hero Content */
    .hero { padding: 80px 20px; }
    .hero h1 { font-size: 28px !important; line-height: 1.2; }
    
    /* Grid Program jadi 1 kolom */
    .grid-container { 
        grid-template-columns: 1fr !important; 
        padding: 0 20px; 
        gap: 20px;
    }
}
    </style>
</head>
<body>

   <nav>
    <div class="logo">Palang Merah Remaja <span>| SMK Negeri Pasirian</span></div> 
    <button class="nav-toggle" aria-label="Toggle navigation">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
    <ul>
        <li><a href="#home" class="nav-link">Beranda</a></li>
        <li><a href="#about" class="nav-link">Tentang</a></li>
        <li><a href="#programs" class="nav-link">Program</a></li>
        <li><a href="../Halaman/kontak.php" class="nav-link">Kontak</a></li>
        <li><a href="logp.php" class="nav-link" style="color: #d90429;">Admin</a></li>
    </ul>
</nav>
      <button class="nav-toggle" aria-label="Toggle navigation">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>

    <header id="home" class="hero">
        <div class="hero-content">
            <h1>Relawan Muda, Harapan Bangsa</h1>
            <p>Bergabunglah bersama Youth Red Cross untuk kemanusiaan dan masa depan yang lebih baik.</p>
            <a href="http://localhost/LAMAN%20PMR/New%20Folder/Form/Form.php" class="btn">Gabung Sekarang</a>
        </div>
    </header>

    <section id="about" class="bg-light">
        <h2>Tentang Kami</h2>
        <div class="container">
            <p>Youth Red Cross (PMR) adalah wadah pembinaan dan pengembangan anggota remaja PMI yang berpusat pada prinsip-prinsip dasar gerakan Palang Merah dan Bulan Sabit Merah Internasional.</p>
        </div>

    <section id="programs"class="bg-light">
        <h2>Program Unggulan</h2>
        <div class="grid-container">
            <div class="card">
                <h3>Pertolongan Pertama</h3>
                <p>Pelatihan dasar medis untuk menangani keadaan darurat di lingkungan sekolah dan rumah.</p>
            </div>
            <div class="card">
                <h3>Donor Darah</h3>
                <p>Mengedukasi masyarakat tentang pentingnya donor darah untuk menyelamatkan nyawa.</p>
            </div>
            <div class="card">
                <h3>Kesiagaan Bencana</h3>
                <p>Simulasi dan edukasi dini dalam menghadapi bencana alam.</p>
            </div>
        </div>

    </section>

    <footer>
        <p>&copy; 2026 Youth Red Cross Indonesia. Dibuat dengan semangat kemanusiaan.</p>
    </footer>
<script src="laman.js"></script>
<script>
// Mobile nav toggle
document.addEventListener('DOMContentLoaded', function(){
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.querySelector('nav');
    if (!toggle || !nav) return;
    toggle.addEventListener('click', function(){
        nav.classList.toggle('open');
    });
    // Close menu when clicking outside
    document.addEventListener('click', function(e){
        if (!nav.contains(e.target) && !toggle.contains(e.target)) nav.classList.remove('open');
    });
});
</script>
</body>
</html>