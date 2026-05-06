<?= $this->extend('User/layout') ?>

<?= $this->section('content') ?>

<div class="container my-5">
    <div class="row mb-5 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold text-navy mb-1">Ulasan Pengguna</h2>
            <p class="text-muted">Berbagi pengalaman kuliner nyata dari komunitas Semarang.</p>
        </div>
        <div class="col-md-5 text-md-end">
            <button class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTulisReview">
                <i class="bi bi-pencil-square me-2"></i>Tulis Review Baru
            </button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden p-3 p-md-4">
                <div class="row g-4">
                    <div class="col-md-3 border-md-end text-center">
                        <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=003366&color=fff&size=80" class="rounded-circle mb-3 shadow-sm" alt="User">
                        <h6 class="fw-bold text-navy mb-0">Budi Santoso</h6>
                        <small class="text-muted">Reviewer Level 2</small>
                        <div class="mt-2 text-warning small">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Tahu Gimbal Pak Edy</h5>
                                <span class="badge bg-light-navy text-navy small mb-3">Street Food</span>
                            </div>
                            <small class="text-muted">12 April 2024</small>
                        </div>
                        <p class="text-muted fst-italic lead" style="font-size: 1rem;">
                            "Bumbu kacangnya juara! Kental dan udangnya benar-benar terasa di setiap gigitan gimbalnya. Antreannya lumayan tapi worth it banget kalau lagi di Semarang."
                        </p>
                        <div class="d-flex align-items-center mt-3 pt-3 border-top border-light">
                            <button class="btn btn-link text-decoration-none text-navy p-0 me-3 small">
                                <i class="bi bi-hand-thumbs-up me-1"></i> Bermanfaat (12)
                            </button>
                            <button class="btn btn-link text-decoration-none text-muted p-0 small">
                                <i class="bi bi-flag me-1"></i> Laporkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden p-3 p-md-4">
                <div class="row g-4">
                    <div class="col-md-3 border-md-end text-center">
                        <img src="https://ui-avatars.com/api/?name=Siska+Amelia&background=003366&color=fff&size=80" class="rounded-circle mb-3 shadow-sm" alt="User">
                        <h6 class="fw-bold text-navy mb-0">Siska Amelia</h6>
                        <small class="text-muted">Reviewer Level 1</small>
                        <div class="mt-2 text-warning small">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-half"></i>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold text-navy mb-1">Spiegel Bar & Bistro</h5>
                                <span class="badge bg-light-navy text-navy small mb-3">Kafe</span>
                            </div>
                            <small class="text-muted">10 April 2024</small>
                        </div>
                        <p class="text-muted fst-italic lead" style="font-size: 1rem;">
                            "Tempatnya sangat estetik di tengah Kota Lama. Cocok buat nongkrong sore. Kopinya enak, tapi harganya lumayan premium ya."
                        </p>
                        <div class="d-flex align-items-center mt-3 pt-3 border-top border-light">
                            <button class="btn btn-link text-decoration-none text-navy p-0 me-3 small">
                                <i class="bi bi-hand-thumbs-up-fill me-1"></i> Bermanfaat (5)
                            </button>
                            <button class="btn btn-link text-decoration-none text-muted p-0 small">
                                <i class="bi bi-flag me-1"></i> Laporkan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTulisReview" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 bg-navy text-white rounded-top-4">
                <h5 class="modal-title fw-bold">Tulis Ulasan Kamu</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-navy">Pilih Tempat</label>
                        <select class="form-select rounded-3">
                            <option selected>Pilih Kuliner...</option>
                            <option>Lumpia Gang Lombok</option>
                            <option>Soto Bangkong</option>
                            <option>Tahu Gimbal Pak Edy</option>
                        </select>
                    </div>
                    <div class="mb-3 text-center py-2">
                        <label class="form-label d-block fw-bold text-navy">Rating</label>
                        <div class="fs-3 text-warning">
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                            <i class="bi bi-star"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-navy">Ulasan Kamu</label>
                        <textarea class="form-control rounded-3" rows="4" placeholder="Ceritakan pengalamanmu..."></textarea>
                    </div>
                    <button type="button" class="btn btn-navy w-100 rounded-pill py-2 shadow mt-2">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-navy { background-color: #e6ebf0; }
    .border-md-end {
        border-right: 1px solid #dee2e6;
    }
    @media (max-width: 767.98px) {
        .border-md-end { border-right: none !important; border-bottom: 1px solid #dee2e6; padding-bottom: 1rem; }
    }
    .btn-link:hover { color: #ffcc00 !important; }
</style>
<?= $this->endSection() ?>