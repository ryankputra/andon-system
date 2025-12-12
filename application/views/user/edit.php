<div class="card mx-auto rounded-5 shadow border-0 mb-5 w-75" style="margin-top: 5rem;">
    <div class="card-header bg-transparent border-0 px-4 pt-4 pb-2">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="m-0 fw-bold text-primary">Edit Pengguna</h4>
            <a href="<?= site_url('user'); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card-body p-4 pt-3">
        
        <?php if(empty($user)): ?>
            <div class="alert alert-danger">Data User Kosong / Tidak Ditemukan.</div>
        <?php else: ?>

        <form action="" method="post">
            
            <div class="mb-3">
                <label for="nik" class="form-label fw-bold">NIK</label>
                <input id="nik" type="text" class="form-control rounded-pill bg-light text-muted" name="nik" 
                       value="<?= isset($user['nik']) ? $user['nik'] : ''; ?>" readonly>
                <small class="text-muted ms-3">*NIK tidak dapat diubah.</small>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                <input id="name" type="text" 
                       class="form-control rounded-pill py-2 <?= form_error('name') ? 'is-invalid' : '' ?>" 
                       name="name" 
                       value="<?= set_value('name') ? set_value('name') : (isset($user['name']) ? $user['name'] : ''); ?>" 
                       autocomplete="off">
                <?= form_error('name', "<div class='invalid-feedback ps-3'>", "</div>"); ?>
            </div>

            <div class="mb-4">
                <label for="role" class="form-label fw-bold">Jabatan / Role</label>
                <select name="role" id="role" class="form-select rounded-pill py-2 <?= form_error('role') ? 'is-invalid' : '' ?>">
                    <?php 
                        $currentRole = isset($user['role']) ? $user['role'] : ''; 
                    ?>
                    <option value="" disabled>-- Pilih Jabatan --</option>
                    
                    <option value="technician_electric" <?= $currentRole == 'technician_electric' ? 'selected' : '' ?>>Teknisi Elektrik</option>
                    <option value="technician_mechanic" <?= $currentRole == 'technician_mechanic' ? 'selected' : '' ?>>Teknisi Mekanik</option>
                    <option value="super_user" <?= $currentRole == 'super_user' ? 'selected' : '' ?>>Super User / GL</option>
                    <option value="admin" <?= $currentRole == 'admin' ? 'selected' : '' ?>>Administrator</option>
                    <option value="technician" <?= $currentRole == 'technician' ? 'selected' : '' ?>>Teknisi Umum</option>
                </select>
                <?= form_error('role', "<div class='invalid-feedback ps-3'>", "</div>"); ?>
            </div>

            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                    Simpan Perubahan
                </button>

                <?php if (isset($this->session->userdata('user_data')['nik']) && $this->session->userdata('user_data')['nik'] !== $user['nik']) : ?>
                    <a href="<?= site_url('user/delete/' . $user['nik']); ?>" 
                       onclick="return confirm('Yakin ingin menghapus pengguna ini secara permanen?')" 
                       class="btn btn-outline-danger rounded-pill px-4 py-2">
                       Hapus Pengguna
                    </a>
                <?php endif ?>
            </div>
        </form>
        
        <?php endif; ?>
    </div>
</div>