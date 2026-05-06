<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Manajemen Lokasi</h2>
            <p class="text-muted small">Kelola semua daftar tempat kuliner dan jajanan kamu di sini.</p>
        </div>
        <button class="btn btn-warning text-white fw-bold px-4 py-2 rounded-3 shadow-sm">
            <i class="fas fa-plus me-2"></i> Tambah Lokasi Baru
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="Cari nama lokasi...">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <select class="form-select bg-light">
                        <option selected>Semua Kategori</option>
                        <option>Makanan Pedas</option>
                        <option>Coffee Shop</option>
                        <option>Jajanan Pasar</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select class="form-select bg-light">
                        <option selected>Status: Semua</option>
                        <option>Verified</option>
                        <option>Pending</option>
                        <option>Tutup</option>
                    </select>
                </div>
                <div class="col-12 col-md-4 text-md-end">
                    <span class="badge bg-secondary-subtle text-secondary fw-bold px-3 py-2 uppercase">TOTAL: 1,248 DATA</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3 text-secondary small fw-bold text-uppercase" style="letter-spacing: 1px;">Foto & Nama Tempat</th>
                        <th class="py-3 text-secondary small fw-bold text-uppercase" style="letter-spacing: 1px;">Kategori</th>
                        <th class="py-3 text-secondary small fw-bold text-uppercase text-center" style="letter-spacing: 1px;">Rating Avg</th>
                        <th class="py-3 text-secondary small fw-bold text-uppercase" style="letter-spacing: 1px;">Status</th>
                        <th class="px-4 py-3 text-secondary small fw-bold text-uppercase text-end" style="letter-spacing: 1px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?w=100" class="rounded-3 object-fit-cover" style="width: 50px; height: 50px;" alt="Kuliner">
                                <div>
                                    <div class="fw-bold text-dark">Pizza Kayu Bakar</div>
                                    <div class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i> Jl. Sudirman No. 12</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary fw-semibold italic px-2 py-1">Western</span>
                        </td>
                        <td class="text-center">
                            <div class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i> 4.8</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                <i class="bi bi-patch-check-fill me-1"></i> Verified
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="btn-group shadow-sm rounded-2">
                                <button class="btn btn-white btn-sm border text-primary" title="Edit"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-white btn-sm border text-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="https://images.unsplash.com/photo-1555126634-323283e090fa?w=100" class="rounded-3 object-fit-cover" style="width: 50px; height: 50px;" alt="Kuliner">
                                <div>
                                    <div class="fw-bold text-dark">Bakso Mercon Beranak</div>
                                    <div class="text-muted small"><i class="bi bi-geo-alt-fill me-1"></i> Area Foodcourt Mall</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger fw-semibold italic px-2 py-1">Pedas</span>
                        </td>
                        <td class="text-center">
                            <div class="text-warning fw-bold"><i class="bi bi-star-fill me-1"></i> 4.5</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-warning-subtle text-warning border border-warning-subtle px-3 py-2">
                                <i class="bi bi-clock-history me-1"></i> Pending
                            </span>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="btn-group shadow-sm rounded-2">
                                <button class="btn btn-white btn-sm border text-primary"><i class="bi bi-pencil-square"></i></button>
                                <button class="btn btn-white btn-sm border text-danger"><i class="bi bi-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white px-4 py-3 border-top-0">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <span class="text-muted small italic">Showing 1 to 10 of 1,248 results</span>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link border-0 bg-light" href="#">Prev</a></li>
                        <li class="page-item active"><a class="page-link border-0 shadow-sm" href="#" style="background-color: #f97316;">1</a></li>
                        <li class="page-item"><a class="page-link border-0 text-dark" href="#">2</a></li>
                        <li class="page-item"><a class="page-link border-0 text-dark" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>