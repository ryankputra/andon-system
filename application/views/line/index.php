<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">

<?php if ($this->session->flashdata('action')) : ?>
    <div class="cust-notification m-3">
        <div class="alert alert-<?= $this->session->flashdata('action')[0]; ?> alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('action')[1]; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<div class="card mx-auto rounded-5 shadow border-0 table-responsive mb-5" style="margin-top: 5rem; max-width: 95%;">
    <div class="card-header bg-white border-bottom px-lg-5 px-4 py-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="m-0">Master Line</h3>
                <p class="text-muted mb-0 small">Kelola daftar area produksi (Line Sewing)</p>
            </div>
            <a href="<?= site_url('line/add'); ?>" class="btn btn-primary rounded-pill px-4 text-nowrap">
                <i class="fas fa-plus me-1"></i> Tambah Line
            </a>
        </div>
    </div>

    <div class="card-body p-0 table-responsive">
        <?php if(empty($lines)): ?>
            <div class="text-center py-5">
                <div class="mb-3 opacity-50">
                    <i class="fas fa-layer-group fa-4x text-muted"></i>
                </div>
                <h6 class="fw-bold text-secondary">Data Line Kosong</h6>
                <p class="text-muted small">Belum ada line produksi yang terdaftar.<br>Silakan tambahkan line baru.</p>
            </div>
        <?php else: ?>
            <table class="table table-borderless table-hover table-striped mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center py-3 ps-4" width="10%">No</th>
                        <th class="py-3 ps-4">Nama Line / Area</th>
                        <th class="text-center py-3" width="20%">Status</th>
                        <th class="text-center py-3 pe-4" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($lines as $l): ?>
                    <tr>
                        <td class="text-center ps-4 fw-bold text-muted"><?= $i++; ?></td>
                        <td class="ps-4">
                            <span class="fw-bold text-primary">Line <?= $l['name']; ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success rounded-pill px-3 py-2">
                                <i class="fas fa-check-circle me-1"></i> Aktif
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <a href="<?= site_url('line/delete/'.$l['id']); ?>" 
                               onclick="return confirm('PERINGATAN: Menghapus Line ini akan mempengaruhi data laporan history. Lanjutkan?')" 
                               class="btn btn-sm btn-outline-danger border-0" 
                               data-bs-toggle="tooltip" title="Hapus Line">
                                <i class="fas fa-trash-alt fa-lg"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <div class="card-footer bg-white border-0 px-4 py-3 rounded-bottom-5">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Total Line Terdaftar: <strong><?= count($lines); ?></strong></small>
            <small class="text-muted fst-italic">Last Updated: Just Now</small>
        </div>
    </div>
</div>