document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal-detail');
    const span = document.getElementsByClassName('close')[0];
    const detailInfo = document.getElementById('detail-info');
    const pilihBtn = document.getElementById('pilih-kamar-btn');
    let currentKamarId = null;

    if(document.querySelectorAll('.detail-btn').length > 0) {
        document.querySelectorAll('.detail-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const kamarId = this.dataset.id;
                currentKamarId = kamarId;
                fetch(`ajax_detail_kamar.php?id=${kamarId}`)
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            detailInfo.innerHTML = `
                                <h3>${data.nomor_kamar}</h3>
                                <p>${data.deskripsi}</p>
                                <p>Harga: Rp ${data.harga_formatted}</p>
                                <img src="assets/images/${data.foto}" width="300" onerror="this.src='assets/images/default.jpg'">
                            `;
                            modal.style.display = 'block';
                        } else {
                            alert('Gagal mengambil detail');
                        }
                    });
            });
        });
    }

    if(span) {
        span.onclick = function() { modal.style.display = 'none'; }
    }
    window.onclick = function(event) { if(event.target == modal) modal.style.display = 'none'; }

    if(pilihBtn) {
        pilihBtn.addEventListener('click', function() {
            if(currentKamarId) {
                fetch('proses_pilih_kamar.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `kamar_id=${currentKamarId}`
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        alert('Kamar berhasil dipilih! Silakan lanjut pembayaran.');
                        window.location.href = 'dashboard_penghuni.php';
                    } else {
                        alert(data.message);
                    }
                });
            }
        });
    }
});