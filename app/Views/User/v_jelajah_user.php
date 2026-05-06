<?= $this->extend('User/layout') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold text-navy mb-1">Jelajah Kuliner</h2>
            <p class="text-muted">Temukan tempat makan terbaik di sudut kota Semarang.</p>
        </div>
        <div class="col-md-6">
            <div class="input-group shadow-sm rounded-pill overflow-hidden border">
                <span class="input-group-text bg-white border-0 ps-3">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" class="form-control border-0 py-2" placeholder="Cari nama tempat atau menu...">
                <button class="btn btn-navy px-4" type="button">Cari</button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 sticky-top" style="top: 90px;">
                <h6 class="fw-bold text-navy mb-3"><i class="bi bi-filter-left me-2"></i>Filter Kategori</h6>
                <div class="d-flex flex-column gap-2">
                    <div class="form-check custom-check">
                        <input class="form-check-input" type="checkbox" id="kat1" checked>
                        <label class="form-check-label" for="kat1">Semua Kategori</label>
                    </div>
                    <div class="form-check custom-check">
                        <input class="form-check-input" type="checkbox" id="kat2">
                        <label class="form-check-label" for="kat2">Street Food</label>
                    </div>
                    <div class="form-check custom-check">
                        <input class="form-check-input" type="checkbox" id="kat3">
                        <label class="form-check-label" for="kat3">Restoran</label>
                    </div>
                    <div class="form-check custom-check">
                        <input class="form-check-input" type="checkbox" id="kat4">
                        <label class="form-check-label" for="kat4">Kafe & Bistro</label>
                    </div>
                </div>

                <hr class="my-4 border-light">

                <h6 class="fw-bold text-navy mb-3"><i class="bi bi-tags me-2"></i>Tags Populer</h6>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-outline-light-navy btn-sm rounded-pill text-navy">#Legendaris</button>
                    <button class="btn btn-outline-light-navy btn-sm rounded-pill text-navy">#MurahMeriah</button>
                    <button class="btn btn-outline-light-navy btn-sm rounded-pill text-navy">#SpotFoto</button>
                    <button class="btn btn-outline-light-navy btn-sm rounded-pill text-navy">#Keluarga</button>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-explore">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?q=80&w=500&auto=format&fit=crop" class="card-img-top" alt="Kuliner" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-yellow text-navy fw-bold shadow">
                                <i class="bi bi-star-fill me-1"></i> 5.0
                            </span>
                            <button class="btn btn-white position-absolute bottom-0 end-0 m-3 rounded-circle shadow-sm">
                                <i class="bi bi-heart text-danger"></i>
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-2">
                                <span class="badge bg-light-navy text-navy px-2 py-1 small">Restoran</span>
                            </div>
                            <h5 class="fw-bold text-navy">Soto Bangkong</h5>
                            <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i> Jl. Brigjen Katamso No.1</p>
                            <div class="d-flex gap-1 mb-3">
                                <span class="text-xs text-muted">#Legendaris</span>
                                <span class="text-xs text-muted">#Soto</span>
                            </div>
                            <a href="#" class="btn btn-outline-navy w-100 rounded-pill mt-auto">Lihat Detail</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-explore">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1551024601-bec78aea704b?q=80&w=500&auto=format&fit=crop" class="card-img-top" alt="Kuliner" style="height: 200px; object-fit: cover;">
                            <span class="position-absolute top-0 end-0 m-3 badge bg-yellow text-navy fw-bold shadow">
                                <i class="bi bi-star-fill me-1"></i> 4.8
                            </span>
                            <button class="btn btn-white position-absolute bottom-0 end-0 m-3 rounded-circle shadow-sm">
                                <i class="bi bi-heart text-muted"></i>
                            </button>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-2">
                                <span class="badge bg-light-navy text-navy px-2 py-1 small">Street Food</span>
                            </div>
                            <h5 class="fw-bold text-navy">Leker Paimo</h5>
                            <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i> Jl. Karang Anyar No.37</p>
                            <div class="d-flex gap-1 mb-3">
                                <span class="text-xs text-muted">#Jajanan</span>
                                <span class="text-xs text-muted">#Hits</span>
                            </div>
                            <a href="#" class="btn btn-outline-navy w-100 rounded-pill mt-auto">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn btn-light-navy text-navy rounded-pill px-5 py-2 fw-600 shadow-sm">Tampilkan Lebih Banyak</button>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-outline-navy {
        border-color: var(--navy);
        color: var(--navy);
        transition: 0.3s;
    }
    .btn-outline-navy:hover {
        background-color: var(--navy);
        color: white;
    }
    .card-explore {
        transition: 0.3s;
    }
    .card-explore:hover {
        transform: translateY(-5px);
    }
    .text-xs {
        font-size: 0.75rem;
        background: #f8f9fa;
        padding: 2px 8px;
        border-radius: 4px;
    }
    .bg-yellow { background-color: #ffcc00; }
    .custom-check .form-check-input:checked {
        background-color: var(--navy);
        border-color: var(--navy);
    }
</style>
<?= $this->endSection() ?>