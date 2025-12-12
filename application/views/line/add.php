<div class="card mx-auto rounded-5 shadow border-0 mb-5 w-75" style="margin-top: 5rem;">
    <div class="card-header bg-transparent border-0 px-4 pt-4 pb-2">
        <div class="d-flex align-items-center justify-content-between">
            <h4 class="m-0 fw-bold text-primary">Tambah Line Baru</h4>
            <a href="<?= site_url('line'); ?>" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card-body p-4 pt-3">
        <form action="" method="post">
            
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nomor / Nama Line</label>
                <div class="position-relative">
                    <input id="name" type="number" 
                           class="form-control rounded-pill pe-5 py-2 <?= form_error('name') ? 'is-invalid' : '' ?>" 
                           name="name" 
                           placeholder="Contoh: 21" 
                           value="<?= set_value('name'); ?>" 
                           autofocus autocomplete="off">
                    <?= form_error('name', "<div class='invalid-feedback ps-3'>", "</div>"); ?>
                </div>
                <small class="text-muted ms-3">*Masukkan angka saja (Misal: 21, 22, 23).</small>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                    <i class="fas fa-save me-1"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>