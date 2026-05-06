<?= $this->extend('User/layout') ?>

<?= $this->section('content') ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<section class="py-5 bg-navy text-white position-relative overflow-hidden" style="border-radius: 0 0 50px 50px;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="badge bg-yellow text-navy px-3 py-2 rounded-pill mb-3 fw-bold animate__animated animate__fadeInDown">
                    Selamat Datang Kembali, <?= session()->get('username') ?? 'Foodies'; ?>! 👋
                </span>
                <h1 class="display-4 fw-bold mb-3">Cari Kuliner Semarang <br><span class="text-yellow">Makin Mudah.</span></h1>
                <p class="lead opacity-75 mb-4">Mau makan apa hari ini? Temukan ribuan tempat makan legendaris hingga hits di kota Atlas.</p>
                
                <div class="bg-white p-2 rounded-pill shadow-lg d-flex align-items-center">
                    <i class="bi bi-search text-muted ms-3"></i>
                    <input type="text" class="form-control border-0 shadow-none" placeholder="Cari soto, lumpia, atau kafe...">
                    <button class="btn btn-yellow rounded-pill px-4 fw-bold">Cari</button>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-end">
                <img src="https://img.freepik.com/free-vector/indonesian-food-concept-illustration_114360-15904.jpg" class="img-fluid" style="max-height: 350px; filter: drop-shadow(10px 10px 20px rgba(0,0,0,0.3));" alt="Food Illustration">
            </div>
        </div>
    </div>
</section>

<div class="container mt-n4 position-relative" style="z-index: 5;">
    <div class="row g-3 justify-content-center">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                <div class="fs-1 text-navy mb-2"><i class="bi bi-cup-hot"></i></div>
                <h6 class="fw-bold mb-0 text-navy">Kafe</h6>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                <div class="fs-1 text-navy mb-2"><i class="bi bi-egg-fried"></i></div>
                <h6 class="fw-bold mb-0 text-navy">Street Food</h6>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                <div class="fs-1 text-navy mb-2"><i class="bi bi-building"></i></div>
                <h6 class="fw-bold mb-0 text-navy">Restoran</h6>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 text-center p-3 card-hover">
                <div class="fs-1 text-navy mb-2"><i class="bi bi-clock-history"></i></div>
                <h6 class="fw-bold mb-0 text-navy">Legendaris</h6>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="fw-bold text-navy mb-1">Rekomendasi Terpopuler</h3>
            <p class="text-muted mb-0">Berdasarkan rating dan ulasan terbanyak minggu ini.</p>
        </div>
        <a href="<?= base_url('kontributor/jelajah'); ?>" class="text-navy fw-bold text-decoration-none">
    Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-kuliner">
                <img src="https://images.unsplash.com/photo-1563379091339-03b21bc4a4f8?q=80&w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Kuliner">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-light-navy text-navy px-2 py-1">Restoran</span>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i> 4.9</div>
                    </div>
                    <h5 class="fw-bold text-navy">Pesta Keboen Restoran</h5>
                    <p class="text-muted small mb-0 text-truncate"><i class="bi bi-geo-alt me-1"></i> Jl. Veteran No.29, Semarang</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-kuliner">
                <img src="https://images.unsplash.com/photo-1555126634-323283e090fa?q=80&w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Kuliner">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-light-navy text-navy px-2 py-1">Street Food</span>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i> 4.8</div>
                    </div>
                    <h5 class="fw-bold text-navy">Lumpia Cik Me Me</h5>
                    <p class="text-muted small mb-0 text-truncate"><i class="bi bi-geo-alt me-1"></i> Jl. Gajahmada No.107, Semarang</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100 card-kuliner">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?q=80&w=500" class="card-img-top" style="height: 200px; object-fit: cover;" alt="Kuliner">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-light-navy text-navy px-2 py-1">Kafe</span>
                        <div class="text-warning small"><i class="bi bi-star-fill"></i> 4.7</div>
                    </div>
                    <h5 class="fw-bold text-navy">Spiegel Bar & Bistro</h5>
                    <p class="text-muted small mb-0 text-truncate"><i class="bi bi-geo-alt me-1"></i> Kota Lama Semarang</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --navy: #003366;
        --yellow: #ffcc00;
        --light-navy: #e6ebf0;
    }
    .bg-navy { background-color: var(--navy) !important; }
    .text-navy { color: var(--navy) !important; }
    .bg-yellow { background-color: var(--yellow) !important; }
    .text-yellow { color: var(--yellow) !important; }
    .btn-yellow { background-color: var(--yellow); color: var(--navy); border: none; transition: 0.3s; }
    .btn-yellow:hover { background-color: #e6b800; color: var(--navy); }
    
    .mt-n4 { margin-top: -3rem !important; }

    .card-hover {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .card-hover:hover {
        transform: translateY(-10px);
        background-color: var(--yellow) !important;
    }
    .card-hover:hover .text-navy {
        color: var(--navy) !important;
    }

    .card-kuliner {
        transition: 0.3s;
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .card-kuliner:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 30px rgba(0,51,102,0.1) !important;
    }
</style>
<?= $this->endSection() ?>