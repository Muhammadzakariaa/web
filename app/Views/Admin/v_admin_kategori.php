<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <style>
    :root {
        --grab-green: #00b14f;
        --grab-bg: #f7f9fa;
        --grab-text-main: #1c1c1c;
        --grab-text-sub: #676767;
        --soft-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    /* Container utama agar tidak menempel ke pinggir sidebar */
    .content-wrapper-minimal {
        padding: 30px;
        background-color: var(--grab-bg);
        min-height: 100vh;
    }

    /* Card Styling */
    .grab-category-card {
        background: #ffffff;
        border: none;
        border-radius: 24px; /* Extra Rounded */
        padding: 30px 20px;
        text-align: center;
        box-shadow: var(--soft-shadow);
        transition: all 0.3s ease;
        position: relative;
        height: 100%;
    }

    .grab-category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    }

    /* Lingkaran Gambar Kategori */
    .category-icon-wrapper {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background-color: #f8f9fa;
        margin: 0 auto 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #f1f1f1;
    }

    .category-icon-wrapper img {
        width: 55px;
        height: 55px;
        object-fit: contain;
    }

    .category-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin-bottom: 0;
        color: var(--grab-text-main);
    }

    /* Tombol Aksi Minimalis (Pencil) */
    .action-float {
        position: absolute;
        top: 15px;
        right: 15px;
        width: 34px;
        height: 34px;
        background: #f8f9fa;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--grab-text-sub);
        text-decoration: none;
        transition: 0.2s;
    }

    .action-float:hover {
        background: #eeeeee;
        color: var(--grab-green);
    }

    /* Tombol Tambah Khas Super-App */
    .btn-grab-main {
        background-color: var(--grab-green);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 14px;
        font-weight: 700;
    }

    .btn-grab-main:hover {
        background-color: #009442;
        color: white;
    }
</style>

<div class="content-wrapper-minimal">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold m-0">Master Kategori</h3>
            <p class="text-muted m-0">Kelola jenis kuliner untuk mempermudah pencarian user.</p>
        </div>
        <button class="btn btn-grab-main shadow-sm">
            <i class="fa-solid fa-plus me-2"></i> Tambah Kategori
        </button>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4">
        
        <div class="col">
            <div class="grab-category-card">
                <a href="#" class="action-float shadow-sm" title="Edit Kategori">
                    <i class="fa-solid fa-pencil fa-sm"></i>
                </a>
                <div class="category-icon-wrapper">
                    <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" alt="Bakso">
                </div>
                <p class="category-title">Bakso</p>
            </div>
        </div>

        <div class="col">
            <div class="grab-category-card">
                <a href="#" class="action-float shadow-sm" title="Edit Kategori">
                    <i class="fa-solid fa-pencil fa-sm"></i>
                </a>
                <div class="category-icon-wrapper">
                    <img src="https://cdn-icons-png.flaticon.com/512/2738/2738730.png" alt="Kopi">
                </div>
                <p class="category-title">Kopi & Teh</p>
            </div>
        </div>

        <div class="col">
            <div class="grab-category-card">
                <a href="#" class="action-float shadow-sm" title="Edit Kategori">
                    <i class="fa-solid fa-pencil fa-sm"></i>
                </a>
                <div class="category-icon-wrapper">
                    <img src="https://cdn-icons-png.flaticon.com/512/3143/3143640.png" alt="Ayam">
                </div>
                <p class="category-title">Olahan Ayam</p>
            </div>
        </div>

        <div class="col">
            <div class="grab-category-card">
                <a href="#" class="action-float shadow-sm" title="Edit Kategori">
                    <i class="fa-solid fa-pencil fa-sm"></i>
                </a>
                <div class="category-icon-wrapper">
                    <img src="https://cdn-icons-png.flaticon.com/512/2437/2437701.png" alt="Dessert">
                </div>
                <p class="category-title">Dessert</p>
            </div>
        </div>

        <div class="col">
            <div class="grab-category-card">
                <a href="#" class="action-float shadow-sm" title="Edit Kategori">
                    <i class="fa-solid fa-pencil fa-sm"></i>
                </a>
                <div class="category-icon-wrapper">
                    <img src="https://cdn-icons-png.flaticon.com/512/737/737591.png" alt="Fast Food">
                </div>
                <p class="category-title">Cepat Saji</p>
            </div>
        </div>

    </div>
</div>
    
</body>
</html>

<?= $this->endSection() ?>