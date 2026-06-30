// Script Automatic Ganti Status Kartu menjadi LIVE saat pertandingan mulai
function cekJadwalLive() {
    const sekarang = new Date().getTime();
    const kartuPertandingan = document.querySelectorAll('.match-card');

    kartuPertandingan.forEach(card => {
        // Mengambil target waktu dari atribut data-waktu di HTML
        const waktuMulai = new Date(card.dataset.waktu).getTime();
        const statusBadge = card.querySelector('.status-badge');

        // Jika waktu sekarang sudah melewati atau pas dengan waktu tanding
        if (sekarang >= waktuMulai) {
            if (statusBadge && !card.classList.contains('live')) {
                card.classList.add('live');
                statusBadge.innerText = "• LIVE SEKARANG";
            }
        }
    });
}

// Cek setiap 3 detik secara background agar efisien dan responsif
setInterval(cekJadwalLive, 3000);
window.onload = cekJadwalLive;