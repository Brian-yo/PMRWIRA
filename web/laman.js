// 1. Navbar Scroll Effect
// Mengubah latar belakang navbar saat pengguna melakukan scroll
window.addEventListener('scroll', function() {
    const nav = document.querySelector('nav');
    if (window.scrollY > 50) {
        nav.style.background = '#ffffff';
        nav.style.boxShadow = '0 4px 10px rgba(0,0,0,0.1)';
    } else {
        nav.style.boxShadow = 'none';
    }
});

// 2. Simple Alert untuk Tombol Gabung
const joinBtn = document.querySelector('.btn');
joinBtn.addEventListener('click', function(e) {
    // Kita cek jika linknya hanya ke #contact (demo)
    if(this.getAttribute('href') === '#contact') {
        alert('Terima kasih atas semangatmu! Formulir pendaftaran akan segera dibuka.');
    }
});

// 3. Animasi Muncul saat Scroll (Reveal Effect)
const observerOptions = {
    threshold: 0.2
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Menerapkan animasi ke semua kartu program
document.querySelectorAll('.card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = 'all 0.6s ease-out';
    observer.observe(card);
});