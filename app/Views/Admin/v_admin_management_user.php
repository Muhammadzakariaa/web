<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-4" style="background-color: #f8f9fa; min-height: 100vh;">
    
    <div class="row mb-4">
        <div class="col">
            <h5 class="fw-bold mb-1">User Management</h5>
            <p class="text-muted small">Kelola data pengguna dan hak akses sistem.</p>
        </div>
        <div class="col-auto">
            <button class="btn btn-dark shadow-sm btn-sm px-3 py-2" onclick="openModalAdd()">
                <i class="bi bi-plus-lg me-1"></i> Add New User
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-body p-3">
            <div class="input-group input-group-sm" style="max-width: 350px;">
                <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" class="form-control bg-light border-0" placeholder="Search by username (min. 3 chars)...">
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted fw-semibold small">USER</th>
                        <th class="py-3 text-muted fw-semibold small">ROLE</th>
                        <th class="py-3 text-muted fw-semibold small text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <?php if(empty($users)): ?>
                        <tr><td colspan="3" class="text-center py-5 text-muted">No users found.</td></tr>
                    <?php endif; ?>

                    <?php foreach ($users as $u) : ?>
                    <tr class="user-row">
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <img src="<?= base_url('NiceAdmin/assets/img/' . ($u['foto_profil'] ?: 'profile-img.jpg')) ?>" 
                                     class="rounded-circle border" width="35" height="35" style="object-fit: cover;">
                                <div class="ms-3">
                                    <div class="fw-bold text-dark small search-target"><?= esc($u['username']) ?></div>
                                    <div class="text-muted" style="font-size: 11px;">ID: #<?= $u['id'] ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <?php if($u['role'] == 'admin'): ?>
                                <span class="badge bg-dark-subtle text-dark border-0 fw-medium px-2 py-1" style="font-size: 10px;">ADMINISTRATOR</span>
                            <?php else: ?>
                                <span class="badge bg-light text-muted border fw-medium px-2 py-1" style="font-size: 10px;">CONTRIBUTOR</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-link text-decoration-none p-1" onclick='openModalEdit(<?= json_encode($u) ?>)' title="Edit">
                                <i class="bi bi-pencil text-primary"></i>
                            </button>
                            <button class="btn btn-link text-decoration-none p-1" onclick="confirmDelete('<?= base_url('admin/users/delete/' . $u['id']) ?>')" title="Delete">
                                <i class="bi bi-trash text-danger"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    
                    <tr id="noDataRow" class="d-none">
                        <td colspan="3" class="text-center py-5 text-muted small">No matches found for your search.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm"> <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold" id="modalTitle">User Form</h6>
                <button type="button" class="btn-close small" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/users/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="userId">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Username</label>
                        <input type="text" name="username" id="username" class="form-control form-control-sm" placeholder="Input username" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Password</label>
                        <input type="password" name="password" id="password" class="form-control form-control-sm" placeholder="Input password">
                        <small id="passHint" class="text-muted" style="font-size: 10px;">*Leave blank if no change</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Role</label>
                        <select name="role" id="role" class="form-select form-select-sm">
                            <option value="admin">Admin</option>
                            <option value="kontributor">Kontributor</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Photo (Filename)</label>
                        <input type="text" name="foto_profil" id="foto_profil" class="form-control form-control-sm" placeholder="example.jpg">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-dark btn-sm w-100 py-2" style="border-radius: 8px;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const userModal = new bootstrap.Modal(document.getElementById('userModal'));

    function openModalAdd() {
        document.getElementById('userId').value = '';
        document.querySelector('form').reset();
        document.getElementById('modalTitle').innerText = 'Add User';
        document.getElementById('password').required = true;
        document.getElementById('passHint').classList.add('d-none');
        userModal.show();
    }

    function openModalEdit(data) {
        document.getElementById('modalTitle').innerText = 'Edit User';
        document.getElementById('userId').value = data.id;
        document.getElementById('username').value = data.username;
        document.getElementById('role').value = data.role;
        document.getElementById('foto_profil').value = data.foto_profil;
        document.getElementById('password').required = false;
        document.getElementById('passHint').classList.remove('d-none');
        userModal.show();
    }

    // SEARCH LOGIC: Minimal 3 Karakter
    document.getElementById('searchInput').addEventListener('input', function() {
        const keyword = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('.user-row');
        let foundCount = 0;

        if (keyword.length >= 3) {
            rows.forEach(row => {
                const username = row.querySelector('.search-target').innerText.toLowerCase();
                if (username.includes(keyword)) {
                    row.style.setProperty('display', '', 'important');
                    foundCount++;
                } else {
                    row.style.setProperty('display', 'none', 'important');
                }
            });
            document.getElementById('noDataRow').classList.toggle('d-none', foundCount > 0);
        } else {
            // Tampilkan semua jika kurang dari 3 karakter
            rows.forEach(row => row.style.setProperty('display', '', 'important'));
            document.getElementById('noDataRow').classList.add('d-none');
        }
    });

    function confirmDelete(url) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This user will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#000',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
    }

    <?php if (session()->getFlashdata('success')) : ?>
        Swal.fire({ icon: 'success', title: 'Success', text: '<?= session()->getFlashdata('success') ?>', showConfirmButton: false, timer: 1500 });
    <?php endif; ?>
</script>

<?= $this->endSection() ?>