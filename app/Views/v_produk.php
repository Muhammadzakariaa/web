<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

<div class="container-fluid py-4" style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fcfcfc;">
    <div class="row g-4">
        <?php 
        $produk_umkm = [
            ['id' => 1, 'nama' => 'Keripik Singkong', 'harga' => '15.000', 'foto' => 'keripik singkong.jpg'],
            ['id' => 2, 'nama' => 'Keripik Pisang', 'harga' => '22.000', 'foto' => 'keripik pisang.jpg'],
            ['id' => 3, 'nama' => 'Keripik Tempe', 'harga' => '18.000', 'foto' => 'keripik tempe.jpg'],
            ['id' => 4, 'nama' => 'Emping melinjo', 'harga' => '20.000', 'foto' => 'keripik melinjo.jpg'],
            ['id' => 5, 'nama' => 'Keripik Sukun', 'harga' => '17.000', 'foto' => 'keripik sukun.jpg'],
            ['id' => 6, 'nama' => 'Basreng', 'harga' => '15.000', 'foto' => 'keripik basreng.jpg'],
        ];
        
        foreach ($produk_umkm as $p) : 
        ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-shadow rounded-4 overflow-hidden">

                <div class="ratio ratio-4x3 border-bottom">
                    <img src="<?= base_url('NiceAdmin/assets/img/' . $p['foto']) ?>" 
                         class="card-img-top object-fit-cover" 
                         alt="<?= $p['nama'] ?>">
                </div>

                <div class="card-body d-flex flex-column p-4">
                    <h5 class="fw-bold text-dark mb-1"><?= $p['nama'] ?></h5>
                    <p class="harga-produk fw-bold fs-5 mb-3">Rp <?= $p['harga'] ?></p>

                    <p class="card-text text-muted small mb-4">
                        Keripik pilihan berkualitas tinggi yang diproses higienis.
                    </p>

                    <div class="mt-auto">
                        <button type="button" 
                                class="btn btn-warning text-white btn-beli w-100 py-2 rounded-3 fw-semibold shadow-sm"
                                data-bs-toggle="modal" 
                                data-bs-target="#modalBeli<?= $p['id'] ?>">
                            Beli Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modalBeli<?= $p['id'] ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-bold text-dark">Pilihan Pesanan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4 pt-2">

                        <div class="bg-light p-3 rounded-4 mb-4 d-flex align-items-center">
                            <img src="<?= base_url('NiceAdmin/assets/img/' . $p['foto']) ?>" 
                                 class="rounded-3 border"
                                 style="width:60px;height:60px;object-fit:cover;">
                            <div class="ms-3">
                                <h6 class="fw-bold mb-0"><?= $p['nama'] ?></h6>
                                <small class="text-muted">Rp <?= $p['harga'] ?></small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold text-muted mb-3 d-block text-center text-uppercase">
                                Pilih Varian Rasa
                            </label>

                            <div class="d-flex justify-content-center gap-2 flex-wrap">

                                <input type="radio" class="btn-check" name="rasa<?= $p['id'] ?>" id="p<?= $p['id'] ?>" checked>
                                <label class="btn btn-outline-rasa rounded-pill px-4 py-2 fw-semibold" for="p<?= $p['id'] ?>">
                                    Pedas
                                </label>

                                <input type="radio" class="btn-check" name="rasa<?= $p['id'] ?>" id="j<?= $p['id'] ?>">
                                <label class="btn btn-outline-rasa rounded-pill px-4 py-2 fw-semibold" for="j<?= $p['id'] ?>">
                                    Manis
                                </label>

                                <input type="radio" class="btn-check" name="rasa<?= $p['id'] ?>" id="b<?= $p['id'] ?>">
                                <label class="btn btn-outline-rasa rounded-pill px-4 py-2 fw-semibold" for="b<?= $p['id'] ?>">
                                    Asin
                                </label>

                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="small fw-bold text-muted mb-2 d-block text-center text-uppercase">
                                Jumlah Beli
                            </label>

                            <div class="d-flex justify-content-center">
                                <input type="number"
                                       class="form-control w-50 border-0 bg-light rounded-3 text-center py-2 fw-bold fs-5"
                                       value="1" min="1">
                            </div>
                        </div>

                        <a href="<?= base_url('keranjang') ?>" 
                           class="btn btn-warning text-white btn-beli w-100 py-3 rounded-3 fw-bold shadow">
                            Konfirmasi Pembelian
                        </a>

                    </div>
                </div>
            </div>
        </div>

        <?php endforeach; ?>
    </div>
</div>

<style>
.hover-shadow{
    transition:0.3s;
}
.hover-shadow:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 30px rgba(0,0,0,.08)!important;
}

.object-fit-cover{
    object-fit:cover;
}

.ratio-4x3{
    --bs-aspect-ratio:75%;
}

.harga-produk{
    color:#2e7d32;
}

/* tombol beli */
.btn-beli{
    transition:0.3s;
}

.btn-beli:hover{
    background:#000 !important;
    border-color:#000 !important;
    color:#fff !important;
}

/* tombol pilihan rasa */
.btn-outline-rasa{
    background-color:#ffc107;   /* kuning bootstrap warning */
    border:2px solid #ffc107;
    color:#fff;
    transition:0.3s;
}

.btn-outline-rasa:hover{
    background-color:#000 !important;
    border-color:#000 !important;
    color:#fff !important;
}

/* saat dipilih */
.btn-check:checked + .btn-outline-rasa{
    background-color:#000 !important;
    border-color:#000 !important;
    color:#fff !important;
}
</style>

<?= $this->endSection() ?>