<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfc; }
    .hero-section {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?= base_url("NiceAdmin/assets/img/hero-bg.jpg") ?>');
        background-size: cover;
        background-position: center;
        height: 500px;
        display: flex;
        align-items: center;
        border-radius: 30px;
        margin: 20px;
        color: white;
    }
    .feature-icon {
        width: 60px;
        height: 60px;
        background: #e7f1ff;
        color: hsl(40, 98%, 52%);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 15px;
        margin-bottom: 20px;
        font-size: 24px;
    }
    .card-produk {
        border: none;
        border-radius: 20px;
        transition: transform 0.3s ease;
    }
    .card-produk:hover {
        transform: translateY(-10px);
    }
    .floating-animation {
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translatey(0px) rotate(3deg); }
        50% { transform: translatey(-20px) rotate(5deg); }
        100% { transform: translatey(0px) rotate(3deg); }
    }

    .hero-section {
        border-bottom: 5px solid #ffe607;
        min-height: 500px;
        display: flex;
        align-items: center;
    }
</style>

<div class="hero-section shadow-lg position-relative overflow-hidden" style="
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
    url('<?= base_url('NiceAdmin/assets/img/keripik singkong.jpg') ?>'); 
    background-size: cover; 
    background-position: center; 
    padding: 100px 0; 
    color: white;">
    
    <div class="container">
        <div class="row align-items-center px-4">
            <div class="col-lg-10 text-center text-md-start">
                <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">
                    <i class="bi bi-star-fill me-1"></i> Camilan Tradisional No. 1
                </span>
                <h1 class="display-3 fw-bold mb-3" style="text-shadow: 2px 2px 10px rgba(0,0,0,0.5);">
                    Nikmati Kerenyahan <br><span class="text-warning">Keripik Pilihan</span> Terbaik!
                </h1>
                <p class="lead mb-4 opacity-90" style="max-width: 500px;">
                    Dibuat dari bahan alami tanpa pengawet. Gurihnya bikin nagih, renyahnya sampai ke hati.
                </p>
                <div class="d-grid d-md-flex gap-3">
                    <a href="<?= base_url('produk') ?>" class="btn btn-warning btn-lg px-5 rounded-pill fw-bold shadow">
                        Cek Produk Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="container py-5">
    <div class="row g-4 text-center mb-5">
        <div class="col-md-4">
            <div class="p-4">
                <div class="feature-icon mx-auto"><i class="bi bi-award"></i></div>
                <h5 class="fw-bold">Bahan Premium</h5>
                <p class="text-muted">Menggunakan singkong dan pisang pilihan langsung dari petani lokal.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border-start border-end">
                <div class="feature-icon mx-auto"><i class="bi bi-shield-check"></i></div>
                <h5 class="fw-bold">Higienis</h5>
                <p class="text-muted">Proses penggorengan bersih dengan minyak berkualitas demi kesehatanmu.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <div class="feature-icon mx-auto"><i class="bi bi-truck"></i></div>
                <h5 class="fw-bold">Pengiriman Cepat</h5>
                <p class="text-muted">Siap kirim ke seluruh Indonesia dengan pengemasan aman (anti remuk).</p>
            </div>
        </div>
    </div>

    <div class="row mb-4 align-items-center">
        <div class="col-8">
            <h3 class="fw-bold m-0">Produk Terbaik</h3>
        </div>
        <div class="col-4 text-end">
            <a href="<?= base_url('produk') ?>" class="text-decoration-none fw-bold">Lihat Semua <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="row g-4">
        <?php 
        $best_seller = [
            ['nama' => 'Keripik Singkong', 'harga' => '15.000', 'foto' => 'keripik singkong.jpg'],
            ['nama' => 'Basreng', 'harga' => '15.000', 'foto' => 'keripik basreng.jpg'],
            ['nama' => 'Keripik Tempe', 'harga' => '22.000', 'foto' => 'keripik tempe.jpg']
        ];
        foreach ($best_seller as $bs) : 
        ?>
        <div class="col-md-4">
            <div class="card card-produk shadow-sm overflow-hidden">
                <img src="<?= base_url('NiceAdmin/assets/img/'.$bs['foto']) ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="fw-bold mt-2 mb-1"><?= $bs['nama'] ?></h5>
                    <p class="text-warning fw-bold">Rp <?= $bs['harga'] ?></p>
                    <a href="<?= base_url('produk') ?>" class="btn btn-outline-warning btn-sm w-100 rounded-pill">Detail Produk</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

<?= $this->endSection() ?>