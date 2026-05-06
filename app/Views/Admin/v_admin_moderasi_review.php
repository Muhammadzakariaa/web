<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>


<div class="review-moderation-wrapper">
    <div class="header-section">
        <h2>Moderasi Review & Rating</h2>
        <p>Tinjau ulasan terbaru dari pengguna Anda.</p>
    </div>

    <div class="review-feed">
        
        <div class="review-card">
            <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random" alt="Avatar" class="user-avatar">
            
            <div class="review-bubble">
                <div class="review-header">
                    <span class="user-name">Budi Santoso</span>
                    <div class="rating-stars">
                        ★★★★★ <span class="rating-num">5.0</span>
                    </div>
                </div>
                
                <div class="review-body">
                    Pelayanan sangat memuaskan! Kamar bersih dan staf sangat ramah. 
                    Proses check-in cepat tanpa kendala sama sekali. Pasti akan kembali lagi nanti.
                </div>
                
                <div class="review-footer">
                    <span class="review-date">12 Okt 2023, 14:20</span>
                    <button class="delete-btn" onclick="deleteReview(this)" title="Hapus Ulasan">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="review-card">
            <img src="https://ui-avatars.com/api/?name=Ani+Wijaya&background=random" alt="Avatar" class="user-avatar">
            
            <div class="review-bubble">
                <div class="review-header">
                    <span class="user-name">Ani Wijaya</span>
                    <div class="rating-stars">
                        ★★★☆☆ <span class="rating-num">3.0</span>
                    </div>
                </div>
                
                <div class="review-body">
                    Makanannya enak, tapi sayangnya AC di ruangan agak kurang dingin. 
                    Mohon untuk diperbaiki ke depannya agar pengunjung lebih nyaman.
                </div>
                
                <div class="review-footer">
                    <span class="review-date">10 Okt 2023, 09:15</span>
                    <button class="delete-btn" onclick="deleteReview(this)" title="Hapus Ulasan">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg>
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Google Fonts */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

    .review-moderation-wrapper {
        font-family: 'Inter', sans-serif;
        background-color: #f8f9fa;
        padding: 30px;
        border-radius: 15px;
    }

    .header-section {
        margin-bottom: 25px;
    }

    .header-section h2 { margin: 0; color: #1a1a1a; font-weight: 600; }
    .header-section p { color: #6c757d; margin-top: 5px; }

    /* Feed Layout */
    .review-feed {
        display: flex;
        flex-direction: column;
        gap: 20px;
        max-width: 800px;
    }

    .review-card {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    /* Avatar Sempurna */
    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        border: 2px solid white;
    }

    /* Bubble Chat Style */
    .review-bubble {
        background: white;
        padding: 16px 20px;
        border-radius: 4px 20px 20px 20px; /* Sudut kiri atas kotak, sisanya bulat */
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        flex: 1;
        position: relative;
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .user-name {
        font-weight: 600;
        color: #2d3436;
        font-size: 1rem;
    }

    /* Bintang Emas Cerah */
    .rating-stars {
        color: #ffcc00;
        font-size: 0.9rem;
        letter-spacing: 2px;
    }

    .rating-num {
        color: #636e72;
        font-weight: 500;
        margin-left: 5px;
        font-size: 0.8rem;
    }

    /* Body dengan Line Height Lega */
    .review-body {
        color: #4a4a4a;
        line-height: 1.6;
        font-size: 0.95rem;
        margin-bottom: 15px;
    }

    /* Footer Sederhana */
    .review-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-top: 1px solid #f1f1f1;
        padding-top: 10px;
    }

    .review-date {
        font-size: 0.75rem;
        color: #b2bec3;
    }

    /* Ikon Tong Sampah Kecil */
    .delete-btn {
        background: none;
        border: none;
        color: #d63031;
        cursor: pointer;
        padding: 5px;
        border-radius: 5px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        opacity: 0.6;
    }

    .delete-btn:hover {
        background-color: #fff5f5;
        opacity: 1;
        transform: scale(1.1);
    }
</style>

<script>
    function deleteReview(btn) {
        if(confirm('Hapus ulasan ini secara permanen?')) {
            const card = btn.closest('.review-card');
            card.style.opacity = '0';
            card.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                card.remove();
                // Tambahkan aksi AJAX hapus database di sini
            }, 300);
        }
    }
</script>
<?= $this->endSection() ?>