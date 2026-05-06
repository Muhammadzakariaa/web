<?= $this->extend('User/layout') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold text-navy mb-1"><i class="bi bi-heart-fill text-danger me-2"></i>Koleksi Favorit</h2>
            <p class="text-muted">Daftar tempat kuliner yang ingin kamu kunjungi kembali.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-light-navy text-navy rounded-pill px-3 py-2">
                Total: 3 Tempat
            </span>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden card-favorit">
                <div class="row g-0">
                    <div class="col-md-3">
                        <img src="https://images.unsplash.com/photo-1541544741938-0af808b77e40?q=80&w=400&auto=format&fit=crop" class="img-fluid h-100" alt="Lumpia" style="object-fit: cover; min-height: 150px;">
                    </div>
                    <div class="col-md-9">
                        <div class="card-body p-4 d-flex flex-column h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="badge bg-yellow text-navy mb-2">Street Food</span>
                                    <h5 class="card-title fw-bold text-navy mb-1">Lumpia Gang Lombok</h5>
                                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i> Gang Lombok No.11, Purwodinatan</p>
                                </div>
                                <button class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" title="Hapus dari Favorit">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div class="text-warning small">
                                    <i class="bi bi-star-fill"></i> 4.9 <span class="text-muted ms-1">(120 Review)</span>
                                </div>
                                <a href="#" class="btn btn-navy btn-sm rounded-pill px-4">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden card-favorit">
                <div class="row g-0">
                    <div class="col-md-3">
                        <img src="https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?q=80&w=400&auto=format&fit=crop" class="img-fluid h-100" alt="Toko Oen" style="object-fit: cover; min-height: 150px;">
                    </div>
                    <div class="col-md-9">
                        <div class="card-body p-4 d-flex flex-column h-100">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <span class="badge bg-yellow text-navy mb-2">Restoran & Kafe</span>
                                    <h5 class="card-title fw-bold text-navy mb-1">Toko Oen Semarang</h5>
                                    <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i> Jl. Pemuda No.52, Bangunharjo</p>
                                </div>
                                <button class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" title="Hapus dari Favorit">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <div class="text-warning small">
                                    <i class="bi bi-star-fill"></i> 4.7 <span class="text-muted ms-1">(85 Review)</span>
                                </div>
                                <a href="#" class="btn btn-navy btn-sm rounded-pill px-4">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Tambahan Style untuk Halaman Favorit */
    .card-favorit {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: 1px solid rgba(0,51,102,0.05) !important;
    }

    .card-favorit:hover {
        transform: translateX(10px);
        box-shadow: 0 10px 20px rgba(0,51,102,0.1) !important;
    }

    .bg-light-navy {
        background-color: #e6ebf0;
    }

    .text-navy {
        color: #003366 !important;
    }

    .btn-navy {
        background-color: #003366;
        color: white;
    }

    .btn-navy:hover {
        background-color: #002244;
        color: #ffcc00;
    }

    .bg-yellow {
        background-color: #ffcc00;
    }
</style>


<?= $this->endSection() ?>