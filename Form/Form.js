document.getElementById('registrationForm').addEventListener('submit', function(e) {
    // 1. Hentikan pengiriman otomatis sebentar untuk animasi
    e.preventDefault();

    const btn = document.getElementById('btnSubmit');
    const nama = document.getElementById('nm_lengkap').value;
    
    // 2. Jalankan efek loading
    btn.disabled = true;
    btn.innerText = "Sedang Memproses...";

    // 3. Setelah 2 detik, kirim data secara nyata ke PHP
    setTimeout(() => {
        alert(`Terima kasih, ${nama}! Data kamu sedang dikirim.`);
        
        // Baris ini yang akan "memencet" tombol kirim ke proses.php secara otomatis
        this.submit(); 
    }, 2000);
});