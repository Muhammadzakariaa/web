<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-dark">Konfirmasi Pesanan</h4>

                    <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3 border">
                        <img src="<?= base_url('NiceAdmin/assets/img/keripik singkong.jpg') ?>" 
                             class="rounded shadow-sm" 
                             style="width: 100px; height: 100px; object-fit: cover;"
                             alt="Produk">
                        <div class="ms-3">
                            <h5 class="fw-bold mb-1" id="nama_produk">Keripik Singkong</h5>
                            <p class="mb-0 text-muted">Varian: <span id="varian_produk" class="fw-semibold">Balado</span></p>
                            <p class="mb-0 text-muted">Jumlah: <span id="qty_produk" class="fw-semibold">2</span> Bungkus</p>
                            <h6 class="harga-produk fw-bold mt-1">Total: Rp 30.000</h6>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="penerima" class="form-control" placeholder="Masukkan nama Anda" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="number" id="nohp" class="form-control" placeholder="Contoh: 0822xxx" required>
                        </div>
                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold">Alamat Lengkap Pengiriman</label>
                            <textarea id="alamat" class="form-control" rows="3" placeholder="Nama jalan, Nomor rumah, RT/RW, Kecamatan" required></textarea>
                        </div>
                    </div>

                    <div class="text-center">
                        <button onclick="kirimKeWA()" class="btn btn-success btn-lg rounded-pill fw-bold px-5 shadow">
                            <i class="bi bi-whatsapp me-2"></i>Kirim Pesanan ke WhatsApp
                        </button>
                        <p class="text-muted mt-3 small">Klik tombol di atas untuk menyelesaikan pesanan via WhatsApp Admin.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function kirimKeWA() {
    // 1. Ambil data dari Form
    const nama    = document.getElementById('penerima').value.trim();
    const hp      = document.getElementById('nohp').value.trim();
    const alamat  = document.getElementById('alamat').value.trim();
    
    // 2. Ambil data dari Detail Produk
    const produk  = document.getElementById('nama_produk').innerText;
    const varian  = document.getElementById('varian_produk').innerText;
    const qty     = document.getElementById('qty_produk').innerText;

    // 3. Validasi Form
    if (!nama || !hp || !alamat) {
        alert("Harap lengkapi Nama, Nomor HP, dan Alamat sebelum memesan.");
        return;
    }

    // 4. Pengaturan Nomor Admin (Nomor yang kamu berikan)
    const nomorAdmin = "6282238565302"; 
    
    // 5. Susun Pesan
    const pesan = "*PESANAN BARU - KERIPIK*\n" +
                  "------------------------------------------\n" +
                  " *Detail Produk*\n" +
                  "• Produk : " + produk + "\n" +
                  "• Varian : " + varian + "\n" +
                  "• Jumlah : " + qty + " Bungkus\n\n" +
                  " *Data Penerima*\n" +
                  "• Nama   : " + nama + "\n" +
                  "• No HP  : " + hp + "\n" +
                  "• Alamat : " + alamat + "\n" +
                  "------------------------------------------\n" +
                  "Mohon diproses ya Admin, terima kasih!";

    // 6. Eksekusi Kirim
    const url = "https://wa.me/" + nomorAdmin + "?text=" + encodeURIComponent(pesan);
    window.open(url, '_blank');
}
</script>

<style>
    body { background-color: #f0f2f5; }
    .card { border-radius: 20px; transition: transform 0.3s ease; }
    .btn-success { 
        background-color: #25d366; 
        border: none; 
        padding: 12px 30px;
        transition: 0.3s;
    }
    .btn-success:hover { 
        background-color: #128c7e; 
        transform: scale(1.05);
    }
    .form-control { 
        border-radius: 12px; 
        background-color: #ffffff; 
        border: 1px solid #ced4da; 
        padding: 12px; 
    }
    .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(37, 211, 102, 0.25);
        border-color: #25d366;
    }

    .harga-produk{
    color:#2e7d32;
    }
</style>

<?= $this->endSection() ?>