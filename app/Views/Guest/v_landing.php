<section class="position-relative text-white py-5" style="background: linear-gradient(rgba(0,51,102,0.7), rgba(0,51,102,0.7)), url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80'); background-size: cover; background-position: center; min-height: 500px; display: flex; align-items: center;">
    <div class="container text-center">
        <h1 class="display-3 fw-bold mb-3">Temukan Jajanan <span style="color: var(--primary-color);">Terbaik</span></h1>
        <p class="lead mb-5 fs-4">Cari, nikmati, dan bagikan pengalaman kulinermu dengan JajananID.</p>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card p-2 shadow-lg border-0 rounded-pill">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-5">
                            <div class="input-group px-3">
                                <span style="color: var(--secondary-color);"><i class="bi bi-search fs-5"></i></span>
                                <input type="text" id="searchInput" class="form-control border-0 shadow-none py-3" placeholder="Cari soto, bakso, atau alamat...">
                            </div>
                        </div>
                        <div class="col-md-3 border-start d-none d-md-block">
                            <select id="categorySelect" class="form-select border-0 shadow-none fw-bold" style="color: var(--secondary-color);">
                                <option value="">Semua Kategori</option>
                                <option value="makanan">Makanan Berat</option>
                                <option value="minuman">Minuman Segar</option>
                                <option value="cemilan">Cemilan/Snack</option>
                            </select>
                        </div>
                        <div class="col-md-2 border-start d-none d-md-block">
                            <select class="form-select border-0 shadow-none text-warning fw-bold">
                                <option value="" class="text-dark">Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐</option>
                                <option value="4">⭐⭐⭐⭐</option>
                            </select>
                        </div>
                        <div class="col-md-2 p-1">
                            <button type="button" onclick="filterJajanan()" class="btn btn-warning rounded-pill w-100 py-3 fw-bold text-navy" style="color: #003366;">CARI</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container my-5 py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color: var(--secondary-color);">Rekomendasi <span style="color: #d4a017;">Populer</span></h2>
            <p class="text-muted">Jajanan yang paling banyak di-review minggu ini.</p>
        </div>
        <a href="<?= base_url('produk'); ?>" class="btn btn-outline-primary rounded-pill px-4" style="border-color: var(--secondary-color); color: var(--secondary-color);">Lihat Semua</a>
    </div>

    <div class="row g-4" id="jajananContainer">
        
        <div class="col-md-4 col-sm-6 jajanan-item" data-nama="nasi goreng gila mas bro" data-kategori="makanan">
            <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4 card-kuliner">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1541544741938-0af808871cc0?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Menu" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm rounded-pill py-2 px-3">
                        <i class="bi bi-star-fill text-warning me-1"></i> 4.9
                    </span>
                </div>
                <div class="card-body p-4">
                    <small class="fw-bold text-uppercase" style="color: var(--secondary-color);">Makanan Berat</small>
                    <h5 class="card-title fw-bold my-2">Nasi Goreng Gila Mas Bro</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-warning"></i> Jl. Pahlawan No. 45, Jakarta Pusat</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0 fw-bold text-dark">Rp 25.000</span>
                        <a href="<?= base_url('product/detail/1'); ?>" class="btn btn-warning btn-sm rounded-circle shadow">
                            <i class="bi bi-arrow-right-short fs-4" style="color: var(--secondary-color);"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 jajanan-item" data-nama="es doger special mang ujang" data-kategori="minuman">
            <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4 card-kuliner">
                <div class="position-relative">
                    <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Menu" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm rounded-pill py-2 px-3">
                        <i class="bi bi-star-fill text-warning me-1"></i> 4.7
                    </span>
                </div>
                <div class="card-body p-4">
                    <small class="fw-bold text-uppercase" style="color: var(--secondary-color);">Minuman Segar</small>
                    <h5 class="card-title fw-bold my-2">Es Doger Special Mang Ujang</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-warning"></i> Pasar Lama Tangerang</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0 fw-bold text-dark">Rp 12.000</span>
                        <a href="<?= base_url('product/detail/2'); ?>" class="btn btn-warning btn-sm rounded-circle shadow">
                            <i class="bi bi-arrow-right-short fs-4" style="color: var(--secondary-color);"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6 jajanan-item" data-nama="cilok bumbu kacang pedas" data-kategori="cemilan">
            <div class="card border-0 shadow-sm h-100 overflow-hidden rounded-4 card-kuliner">
                <div class="position-relative">
                   <img src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=600&q=80" class="card-img-top" alt="Cookies" style="height: 220px; object-fit: cover;">
                    <span class="position-absolute top-0 end-0 m-3 badge bg-white text-dark shadow-sm rounded-pill py-2 px-3">
                        <i class="bi bi-star-fill text-warning me-1"></i> 4.5
                    </span>
                </div>
                <div class="card-body p-4">
                    <small class="fw-bold text-uppercase" style="color: var(--secondary-color);">Cemilan/Snack</small>
                    <h5 class="card-title fw-bold my-2">Cookies</h5>
                    <p class="text-muted small mb-3"><i class="bi bi-geo-alt-fill text-warning"></i> Depan SDN 01 Serpong</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 mb-0 fw-bold text-dark">Rp 10.000</span>
                        <a href="<?= base_url('product/detail/3'); ?>" class="btn btn-warning btn-sm rounded-circle shadow">
                            <i class="bi bi-arrow-right-short fs-4" style="color: var(--secondary-color);"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Menggunakan variabel warna dari navbar sebelumnya */
    :root {
        --primary-color: #ffcc00;
        --secondary-color: #003366;
    }

    .card-kuliner {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .card-kuliner:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,51,102,0.15) !important;
    }
    .text-navy {
        color: #003366 !important;
    }
    /* Mengubah warna fokus input ke biru navy */
    .form-control:focus {
        border-color: var(--secondary-color);
        box-shadow: none;
    }
</style>

<script>
function filterJajanan() {
    // 1. Ambil input dari user
    let input = document.getElementById('searchInput').value.toLowerCase();
    let category = document.getElementById('categorySelect').value.toLowerCase();
    
    // 2. Ambil semua elemen kartu jajanan
    let items = document.getElementsByClassName('jajanan-item');

    for (let i = 0; i < items.length; i++) {
        let namaJajanan = items[i].getAttribute('data-nama');
        let kategoriJajanan = items[i].getAttribute('data-kategori');

        // Logic: Jika nama cocok DAN kategori cocok (atau kategori kosong)
        if (namaJajanan.includes(input) && (category === "" || kategoriJajanan === category)) {
            items[i].style.display = ""; // Munculkan
        } else {
            items[i].style.display = "none"; // Sembunyikan
        }
    }
}

// Menjalankan fungsi saat user mengetik (Real-time search)
document.getElementById('searchInput').addEventListener('keyup', filterJajanan);
document.getElementById('categorySelect').addEventListener('change', filterJajanan);
</script>