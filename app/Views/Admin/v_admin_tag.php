<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>
<div class="main-content-tags">
    
    <div class="tags-header">
        <h2 class="tags-title">Manajemen Fasilitas</h2>
        <p class="tags-subtitle">Klik pada label untuk mengedit, atau klik ikon (×) untuk menghapus.</p>
    </div>
    
    <div id="tag-container" class="chip-group">
        <?php if (!empty($tags)): ?>
            <?php foreach ($tags as $tag): ?>
            <div class="chip" data-id="<?= $tag['id'] ?>" onclick="editTag(this)">
                <span class="tag-text"><?= esc($tag['nama_tag']) ?></span>
                <span class="delete-icon" onclick="removeTag(event, this)">&times;</span>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <button class="add-tag-btn" onclick="addNewTag()">
            <span class="plus-icon">+</span> Tambah Fasilitas
        </button>
    </div>

</div>

<style>
    .main-content-tags {
        font-family: 'Inter', -apple-system, sans-serif;
        background-color: #ffffff;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        margin: 20px;
        animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .tags-header {
        margin-bottom: 25px;
        border-bottom: 2px solid #f8f9fa;
        padding-bottom: 15px;
    }

    .tags-title { margin: 0; font-size: 1.6rem; font-weight: 700; color: #1e293b; }
    .tags-subtitle { margin: 5px 0 0; font-size: 0.9rem; color: #64748b; }

    .chip-group {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        padding: 10px 20px;
        background-color: #f1f5f9;
        border-radius: 50px;
        font-size: 0.95rem;
        font-weight: 500;
        color: #334155;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e2e8f0;
        cursor: pointer;
        user-select: none;
        position: relative;
    }

    .chip:hover {
        background-color: #ffffff;
        border-color: #3b82f6;
        color: #3b82f6;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.12);
    }

    .tag-text { margin-right: 8px; }

    .delete-icon {
        width: 22px;
        height: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: rgba(0,0,0,0.05);
        transition: 0.2s;
        font-size: 18px;
        font-weight: bold;
    }

    .delete-icon:hover {
        background-color: #ef4444;
        color: white;
    }

    .add-tag-btn {
        padding: 10px 25px;
        background-color: #f0f7ff;
        border: 2px dashed #3b82f6;
        border-radius: 50px;
        color: #3b82f6;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .add-tag-btn:hover {
        background-color: #3b82f6;
        color: white;
        border-style: solid;
    }
</style>

<script>
    // Pastikan base_url sudah benar di konfigurasi CI4 kamu
    const apiPath = "<?= base_url('admin/tags') ?>";

    // Fungsi Tambah (Create)
    async function addNewTag() {
        const name = prompt("Masukkan nama fasilitas baru:");
        if (!name || name.trim() === "") return;

        try {
            const response = await fetch(`${apiPath}/save`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `nama_tag=${encodeURIComponent(name.trim())}`
            });
            const res = await response.json();
            
            if (res.success) {
                location.reload(); // Refresh untuk sinkron ID Database
            }
        } catch (err) {
            alert("Terjadi kesalahan sistem.");
        }
    }

    // Fungsi Edit (Update)
    async function editTag(chip) {
        const id = chip.getAttribute('data-id');
        const textElement = chip.querySelector('.tag-text');
        const oldName = textElement.innerText;
        
        const newName = prompt("Ubah nama fasilitas:", oldName);
        if (!newName || newName.trim() === "" || newName.trim() === oldName) return;

        try {
            const response = await fetch(`${apiPath}/edit/${id}`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `nama_tag=${encodeURIComponent(newName.trim())}`
            });
            const res = await response.json();
            
            if (res.success) {
                textElement.innerText = newName.trim();
            }
        } catch (err) {
            alert("Gagal memperbarui data.");
        }
    }

    // Fungsi Hapus (Delete)
    async function removeTag(event, icon) {
        event.stopPropagation(); // Mencegah fungsi edit terpanggil
        const chip = icon.parentElement;
        const id = chip.getAttribute('data-id');
        const name = chip.querySelector('.tag-text').innerText;

        if (!confirm(`Hapus fasilitas "${name}" secara permanen?`)) return;

        try {
            const response = await fetch(`${apiPath}/delete/${id}`, {
                method: 'DELETE',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const res = await response.json();
            
            if (res.success) {
                chip.style.opacity = '0';
                chip.style.transform = 'scale(0.8)';
                setTimeout(() => chip.remove(), 300);
            }
        } catch (err) {
            alert("Gagal menghapus data.");
        }
    }
</script>

<?= $this->endSection() ?>