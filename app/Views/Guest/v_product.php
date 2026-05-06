<section class="bg-white border-bottom py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-1" style="color: var(--secondary-color);">Jajanan <span style="color: var(--primary-color);">Terdekat</span></h2>
                <p class="text-muted mb-0">Menampilkan kuliner lezat di sekitar lokasi Anda saat ini.</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <button onclick="getLocation()" class="btn btn-outline-navy rounded-pill px-4">
                    <i class="bi bi-geo-fill me-2"></i>Update Lokasi Saya
                </button>
            </div>
        </div>
    </div>
</section>

<div class="container my-5">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px; z-index: 10;">
                <h6 class="fw-bold mb-3" style="color: var(--secondary-color);">Filter Jajanan</h6>
                
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Radius Jarak</label>
                    <select class="form-select border-light bg-light shadow-none fw-medium">
                        <option value="1"> < 1 KM</option>
                        <option value="5" selected> < 5 KM</option>
                        <option value="10"> < 10 KM</option>
                        <option value="20"> < 20 KM</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Kategori</label>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat1" checked>
                        <label class="form-check-label small" for="cat1">Semua</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat2">
                        <label class="form-check-label small" for="cat2">Makanan Berat</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat3">
                        <label class="form-check-label small" for="cat3">Street Food / Snack</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="cat4">
                        <label class="form-check-label small" for="cat4">Minuman Segar</label>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label small fw-bold text-muted text-uppercase">Rating</label>
                    <div class="text-warning">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star"></i>
                        <span class="text-muted small ms-1">(4.0+)</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-5">
                <div id="map" style="height: 350px; width: 100%; background-color: #eee;"></div>
                <div class="card-body bg-white py-3 px-4 border-top d-flex align-items-center">
                    <div class="bg-warning rounded-circle p-2 me-3">
                        <i class="bi bi-info-circle-fill text-navy"></i>
                    </div>
                    <small class="text-muted fw-medium">Klik penanda biru pada peta untuk navigasi langsung ke lokasi penjual.</small>
                </div>
            </div>

            <div class="row g-4">
                
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 card-product overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1541544741938-0af808871cc0?auto=format&fit=crop&w=300&q=80" class="img-fluid h-100" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-navy">Bakso Mercon Pak De</h6>
                                        <span class="badge bg-green-soft text-success rounded-pill small">0.8 KM</span>
                                    </div>
                                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-warning"></i> Jl. Raya Serpong</p>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <span class="text-navy fw-bold">Rp 20.000</span>
                                        <a href="#" class="btn btn-sm btn-navy rounded-pill px-3 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 card-product overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=300&q=80" class="img-fluid h-100" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-navy">Es Doger Mang Ujang</h6>
                                        <span class="badge bg-green-soft text-success rounded-pill small">1.2 KM</span>
                                    </div>
                                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-warning"></i> Pasar Lama Tangerang</p>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <span class="text-navy fw-bold">Rp 12.000</span>
                                        <a href="#" class="btn btn-sm btn-navy rounded-pill px-3 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 card-product overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1621348160394-211bc1f5a8b0?auto=format&fit=crop&w=300&q=80" class="img-fluid h-100" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-navy">Cilok Bumbu Kacang</h6>
                                        <span class="badge bg-green-soft text-success rounded-pill small">0.5 KM</span>
                                    </div>
                                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-warning"></i> Depan SDN 01 Serpong</p>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <span class="text-navy fw-bold">Rp 5.000</span>
                                        <a href="#" class="btn btn-sm btn-navy rounded-pill px-3 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 card-product overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1606471191009-63994c53433b?auto=format&fit=crop&w=300&q=80" class="img-fluid h-100" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-navy">Martabak Manis 88</h6>
                                        <span class="badge bg-green-soft text-success rounded-pill small">2.1 KM</span>
                                    </div>
                                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-warning"></i> Simpang Tiga Gading</p>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <span class="text-navy fw-bold">Rp 35.000</span>
                                        <a href="#" class="btn btn-sm btn-navy rounded-pill px-3 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 card-product overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=300&q=80" class="img-fluid h-100" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-navy">Sate Ayam Madura</h6>
                                        <span class="badge bg-green-soft text-success rounded-pill small">1.5 KM</span>
                                    </div>
                                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-warning"></i> Dekat Stasiun Rawabuntu</p>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <span class="text-navy fw-bold">Rp 18.000</span>
                                        <a href="#" class="btn btn-sm btn-navy rounded-pill px-3 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm rounded-4 card-product overflow-hidden">
                        <div class="row g-0">
                            <div class="col-4">
                                <img src="https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=300&q=80" class="img-fluid h-100" style="object-fit: cover;">
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-navy">Soda Gembira Ria</h6>
                                        <span class="badge bg-green-soft text-success rounded-pill small">0.9 KM</span>
                                    </div>
                                    <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-warning"></i> Pujasera BSD</p>
                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <span class="text-navy fw-bold">Rp 15.000</span>
                                        <a href="#" class="btn btn-sm btn-navy rounded-pill px-3 shadow-sm">Detail</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div> </div> </div> </div>

<style>
    :root {
        --primary-color: #ffcc00;    /* Kuning */
        --secondary-color: #003366;  /* Biru Navy */
    }

    .text-navy { color: var(--secondary-color) !important; }
    
    /* Button Styling */
    .btn-navy {
        background-color: var(--secondary-color);
        color: white;
        transition: 0.3s;
        border: none;
    }
    .btn-navy:hover {
        background-color: #002244;
        color: var(--primary-color);
        transform: translateY(-2px);
    }

    .btn-outline-navy {
        border: 2px solid var(--secondary-color);
        color: var(--secondary-color);
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-outline-navy:hover {
        background-color: var(--secondary-color);
        color: white;
    }

    /* Card Styling */
    .card-product { 
        transition: 0.3s; 
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .card-product:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 25px rgba(0,51,102,0.15) !important; 
    }

    .bg-green-soft {
        background-color: #e8f5e9;
    }

    /* Peta */
    #map { z-index: 1; border-radius: 15px 15px 0 0; }
</style>

<script>
    // Inisialisasi Peta
    var map = L.map('map').setView([-6.3006, 106.6715], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Marker dengan warna biru navy (default)
    L.marker([-6.3006, 106.6715]).addTo(map).bindPopup("<b>Bakso Mercon Pak De</b>");
    L.marker([-6.3050, 106.6800]).addTo(map).bindPopup("<b>Es Doger Mang Ujang</b>");
    L.marker([-6.3100, 106.6750]).addTo(map).bindPopup("<b>Cilok Bumbu Kacang</b>");

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                map.setView([lat, lng], 15);
                L.circle([lat, lng], {radius: 200, color: '#003366'}).addTo(map).bindPopup("Lokasi Anda").openPopup();
            });
        }
    }
</script>