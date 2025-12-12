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
        <div class="row g-3 align-items-center">
            <div class="col-12 col-lg-6">
                <h3 class="m-0">Data Pengguna</h3>
            </div>
            <div class="col-12 col-lg-6">
                <div class="d-flex gap-2 align-items-center">
                    <form action="" method="post" class="flex-grow-1 position-relative" id="search-form">
                        <div class="input-group">
                            <input type="text" class="form-control rounded-start-pill pe-5"
                                placeholder="Cari NIK atau Nama..." name="keyword"
                                value="<?= $this->session->userdata('keyword') ?>" id="search-bar" autocomplete="off">
                            <input type="hidden" name="find" value="1">
                            <button class="btn btn-secondary rounded-end-pill px-4" type="submit">Cari</button>
                        </div>
                        <?php if($this->session->userdata('keyword')): ?>
                            <a href="#" onclick="clearKeyword()" class="position-absolute top-50 translate-middle-y text-decoration-none text-muted" style="right: 5.5rem;">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </form>
                    <a href="<?= site_url('user/add'); ?>" class="btn btn-primary rounded-pill px-4 text-nowrap">
                        <i class="fas fa-plus me-1"></i> Tambah
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($users)) : ?>
        <div class="alert alert-warning m-4">Tidak ada data pengguna.</div>
    <?php else : ?>
        <div class="card-body p-0 table-responsive">
            <table class="table table-borderless table-hover table-striped mb-0 align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center ps-4 py-3">
                            NIK
                            <i class="fas fa-sort cursor-pointer ms-1" onclick="sortTable('nik-<?= ($sortKeyword[0]=='nik' && $sortKeyword[1]=='ASC')?'DESC':'ASC' ?>')"></i>
                        </th>
                        
                        <th class="text-center py-3">
                            Nama
                            <i class="fas fa-sort cursor-pointer ms-1" onclick="sortTable('name-<?= ($sortKeyword[0]=='name' && $sortKeyword[1]=='ASC')?'DESC':'ASC' ?>')"></i>
                        </th>

                        <th class="text-center py-3">Role / Jabatan</th>

                        <th class="text-center py-3">Edit</th>
                        <th class="text-center pe-4 py-3">Delete</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user) : ?>
                    <tr>
                        <td class="text-center ps-4 fw-bold"><?= $user['nik']; ?></td>
                        <td class="text-center"><?= $user['name']; ?></td>
                        
                        <td class="text-center">
                            <?php 
                                $badgeColor = 'bg-secondary';
                                $roleDisplay = $user['role'];
                                
                                if(strpos($user['role'], 'electric') !== false) {
                                    $badgeColor = 'bg-warning text-dark';
                                    $roleDisplay = 'Teknisi Elektrik';
                                } elseif(strpos($user['role'], 'mechanic') !== false) {
                                    $badgeColor = 'bg-info text-dark';
                                    $roleDisplay = 'Teknisi Mekanik';
                                } elseif($user['role'] == 'super_user' || $user['role'] == 'admin') {
                                    $badgeColor = 'bg-success';
                                    $roleDisplay = 'Super User (GL)';
                                }
                            ?>
                            <span class="badge rounded-pill <?= $badgeColor; ?> px-3 py-2">
                                <?= $roleDisplay; ?>
                            </span>
                        </td>

                        <td class="text-center">
                            <a href="<?= site_url('user/edit/' . $user['nik']); ?>" class="btn btn-sm btn-outline-warning border-0">
                                <i class="fas fa-edit fa-lg"></i>
                            </a>
                        </td>
                        <td class="text-center pe-4">
                            <a href="<?= site_url('user/delete/' . $user['nik']); ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Yakin hapus?');">
                                <i class="fas fa-trash-alt fa-lg"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card-footer bg-white border-0 px-4 py-3 rounded-bottom-5">
            <div class="d-flex justify-content-between align-items-center">
                <small class="text-muted">Menampilkan <?= $display; ?></small>
                <?= $this->pagination->create_links(); ?>
                <div class="btn-group">
                    <?php if($hasFilters): ?>
                        <form action="" method="post"><input type="hidden" name="reset" value="1"><button class="btn btn-outline-secondary">Reset</button></form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Import Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="uploadForm" action="<?= site_url('user/upload'); ?>" method="POST" enctype="multipart/form-data">
                    <input class="form-control" type="file" name="file" required>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="uploadForm" class="btn btn-primary">Upload</button>
            </div>
        </div>
    </div>
</div>

<script>
    function sortTable(order) {
        let form = document.getElementById('search-form');
        let input = document.createElement('input');
        input.type = 'hidden'; input.name = 'sort'; input.value = order;
        form.appendChild(input);
        form.submit();
    }
    function clearKeyword() {
        document.getElementById('search-bar').value = '';
        document.getElementById('search-form').submit();
    }
</script>