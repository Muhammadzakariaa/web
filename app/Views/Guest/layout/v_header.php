<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JajananID - Cari & Review Jajanan Favoritmu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #ffcc00;    /* Kuning */
            --secondary-color: #003366;  /* Biru Navy */
            --hover-blue: #004d99;      /* Biru lebih terang untuk hover menu */
            --text-dark: #2d3436;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* --- NAVBAR STYLING --- */
        .navbar {
            background-color: rgba(255, 255, 255, 0.98);
            padding: 12px 0;
            border-bottom: 3px solid var(--primary-color);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: var(--secondary-color) !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Nav Link Utama */
        .nav-link {
            font-weight: 500;
            color: var(--secondary-color) !important;
            padding: 8px 15px !important;
            transition: all 0.3s ease;
            position: relative;
        }

        /* Ikon Menu (Home, Review, Produk) */
        .nav-link i {
            color: var(--primary-color);
            transition: 0.3s;
        }

        /* HOVER EFFECT pada Menu Biasa */
        .nav-link:hover {
            color: var(--hover-blue) !important;
            transform: translateY(-2px);
        }

        /* Garis bawah tipis saat hover menu biasa */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background-color: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after {
            width: 70%;
        }

        /* --- TOMBOL LOGIN (STYLING KHUSUS) --- */
        .btn-login {
            background-color: var(--primary-color) !important;
            color: var(--secondary-color) !important;
            border-radius: 10px;
            padding: 10px 25px !important;
            font-weight: 700 !important;
            border: none;
            box-shadow: 0 4px 6px rgba(255, 204, 0, 0.2);
        }

        /* Ikon login warna biru di awal */
        .btn-login i {
            color: var(--secondary-color) !important;
        }

        /* Efek Hover Tombol Login */
        .btn-login:hover {
            background-color: var(--secondary-color) !important;
            color: #ffffff !important;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 51, 102, 0.3);
        }

        /* Ikon login jadi putih saat tombol dihover */
        .btn-login:hover i {
            color: #ffffff !important;
        }

        /* Garis bawah dihilangkan khusus untuk tombol login */
        .btn-login:hover::after {
            width: 0;
        }

        /* Mobile Fixes */
        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 20px 0;
            }
            .nav-link {
                padding: 12px 0 !important;
                border-bottom: 1px solid #eee;
            }
            .btn-login {
                margin-top: 15px;
                text-align: center;
                display: block;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('Welcome'); ?>">
                <img src="<?= base_url('NiceAdmin/assets/img/logo-umkm.png'); ?>" alt="Logo JajananID" style="width: 38px; height: 38px; object-fit: contain;">
                <span>JajananID</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/'); ?>">
                            <i class="bi bi-house-door-fill me-2"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('review'); ?>">
                            <i class="bi bi-star-fill me-2"></i>Review
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('produk'); ?>">
                            <i class="bi bi-bag-fill me-2"></i>Product
                        </a>
                    </li>
                    
                    <li class="nav-item ms-lg-4">
                        <a class="nav-link btn-login" href="<?= base_url('login'); ?>">
                            <i class="bi bi-person-circle me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>