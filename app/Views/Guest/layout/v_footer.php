</main> 

<footer class="bg-white pt-5 pb-4 mt-5 border-top shadow-sm">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <h5 class="fw-bold text-navy mb-3">
                 <img src="<?= base_url('NiceAdmin/assets/img/logo-umkm.png'); ?>" alt="Logo JajananID" style="width: 38px; height: 38px; object-fit: contain;">
                    <span>JajananID</span>
                </h5>
                <p class="text-muted" style="font-size: 0.95rem; line-height: 1.6;">
                    Platform review jajanan dan kuliner terbaik di Semarang. Cari tempat makan enak berdasarkan lokasi, rating, dan review jujur dari komunitas kami.
                </p>
                <div class="social-links">
                    <a href="#" class="btn btn-social me-2"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="btn btn-social me-2"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-social me-2"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold text-navy mb-3">Jelajahi</h6>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="<?= base_url('welcome'); ?>">Home</a></li>
                    <li class="mb-2"><a href="<?= base_url('product'); ?>">Daftar Jajanan</a></li>
                    <li class="mb-2"><a href="<?= base_url('review'); ?>">Review Terbaru</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold text-navy mb-3">Kategori</h6>
                <ul class="list-unstyled footer-links">
                    <li class="mb-2"><a href="#">Street Food</a></li>
                    <li class="mb-2"><a href="#">Minuman</a></li>
                    <li class="mb-2"><a href="#">Restoran</a></li>
                    <li class="mb-2"><a href="#">Kafe</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <h6 class="fw-bold text-navy mb-3">Hubungi Kami</h6>
                <ul class="list-unstyled text-muted" style="font-size: 0.95rem;">
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-envelope text-warning me-2"></i> info@jajanan.id
                    </li>
                    <li class="mb-2 d-flex align-items-start">
                        <i class="bi bi-geo-alt text-warning me-2"></i> 
                        <span>Kota Semarang, Jawa Tengah,<br>Indonesia</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="my-4" style="opacity: 0.1;">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <small class="text-muted">&copy; <?= date('Y'); ?> <span class="text-navy fw-bold">JajananID</span>. All Rights Reserved.</small>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <small class="text-muted">Dibuat dengan <i class="bi bi-heart-fill text-warning"></i> untuk Pecinta Kuliner</small>
            </div>
        </div>
    </div>
</footer>

<style>
    .text-navy { color: #003366 !important; }
    
    /* Social Buttons */
    .btn-social {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        border: 1px solid #e6ebf0;
        color: #003366;
        transition: all 0.3s ease;
        background: white;
    }

    .btn-social:hover {
        background-color: #003366;
        color: #ffcc00;
        border-color: #003366;
        transform: translateY(-3px);
    }

    /* Link Hover Effect */
    .footer-links a {
        text-decoration: none;
        color: #6c757d;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }

    .footer-links a:hover {
        color: #003366;
        padding-left: 5px;
    }

    .text-warning { color: #ffcc00 !important; }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
    $(document).ready(function() {
        // Navbar Scroll Effect
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                $('.navbar').addClass('shadow-sm').css('padding', '10px 0');
            } else {
                $('.navbar').removeClass('shadow-sm').css('padding', '15px 0');
            }
        });

        // Inisialisasi Tooltips jika ada
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>

</body>
</html>