<div class="card mx-auto rounded-5 shadow border-0 mb-5 w-75" style="margin-top: 5rem;">
    <div class="card-header bg-transparent border-0 px-4 pt-4 pb-2">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="m-0 fw-bold text-primary">Tambah Pengguna Baru</h4>
            <a href="<?= site_url('user'); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card-body p-4 pt-3">
        <form action="" method="post">
            
            <div class="mb-3">
                <label for="nik" class="form-label fw-bold">NIK (Nomor Induk Karyawan)</label>
                <div class="position-relative">
                    <input id="nik" type="text" 
                           class="form-control rounded-pill pe-5 py-2 <?= form_error('nik') ? 'is-invalid' : '' ?>" 
                           name="nik" 
                           placeholder="Contoh: 123456789" 
                           value="<?= set_value('nik'); ?>" 
                           autocomplete="off"
                           minlength="7" maxlength="10">
                    <?= form_error('nik', "<div class='invalid-feedback ps-3'>", "</div>"); ?>
                </div>
                <small class="text-muted ms-3">*Wajib angka, minimal 7 digit dan maksimal 9 digit.</small>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                <div class="position-relative">
                    <input id="name" type="text" 
                           class="form-control rounded-pill pe-5 py-2 <?= form_error('name') ? 'is-invalid' : '' ?>" 
                           name="name" 
                           placeholder="Contoh: John Doe" 
                           value="<?= set_value('name'); ?>" 
                           autocomplete="off">
                    <?= form_error('name', "<div class='invalid-feedback ps-3'>", "</div>"); ?>
                </div>
            </div>

            <div class="mb-4">
                <label for="role" class="form-label fw-bold">Jabatan / Role</label>
                <select name="role" id="role" class="form-select rounded-pill py-2 <?= form_error('role') ? 'is-invalid' : '' ?>">
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    
                    <option value="technician_electric" <?= set_select('role', 'technician_electric'); ?>>Teknisi Elektrik</option>
                    <option value="technician_mechanic" <?= set_select('role', 'technician_mechanic'); ?>>Teknisi Mekanik</option>
                    
                    <option value="super_user" <?= set_select('role', 'super_user'); ?>>Super User / GL (Bisa ACC)</option>
                </select>
                <?= form_error('role', "<div class='invalid-feedback ps-3'>", "</div>"); ?>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                    <i class="fas fa-save me-1"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>