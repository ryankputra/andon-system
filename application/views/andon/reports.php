<?php if ($this->session->flashdata('action')) : ?>
    <div class="cust-notification m-3">
        <div class="alert alert-<?= $this->session->flashdata('action')[0]; ?> alert-dismissible fade show" id="notification" role="alert">
            <?= $this->session->flashdata('action')[1]; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<div class="card mx-auto rounded-5 shadow border-0 mb-5" style="margin-top: 5rem; width: 98%;">
    <div class="card-header bg-white border-bottom px-lg-5 px-4 py-4 rounded-top-5">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="text-dark m-0">Laporan Andon</h3>
                <p class="text-muted mb-0">Lane Sewing AOI 3 - Riwayat Panggilan & Perbaikan</p>
            </div>
            <a href="<?= site_url('andon'); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>

    <div class="card-body px-lg-5 px-4 py-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0">Filter & Laporan</h6>
            <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                <i class="fas fa-filter"></i> Toggle Filter
            </button>
        </div>

        <div class="row mb-5">
            <div class="col-12">
                <div class="card border rounded-4 collapse show" id="filterCollapse">
                    <div class="card-header">
                        <h6 class="mb-0">Filter Laporan</h6>
                    </div>
                    <div class="card-body">
                        <?= form_open('andon/reports', ['method' => 'GET', 'class' => 'row g-3']); ?>
                        
                        <div class="col-md-2">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="<?= isset($start_date) ? $start_date : ''; ?>">
                        </div>

                        <div class="col-md-2">
                            <label for="end_date" class="form-label">Tanggal Berakhir</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="<?= isset($end_date) ? $end_date : ''; ?>">
                        </div>

                        <div class="col-md-2">
                            <label for="line" class="form-label">Line</label>
                            <select class="form-select" id="line" name="line">
                                <option value="">Semua Line</option>
                                <?php for ($i = 1; $i <= 50; $i++): ?>
                                    <option value="<?= $i; ?>" <?= (isset($line) && $line == $i) ? 'selected' : ''; ?>>Line <?= $i; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="category" class="form-label">Jenis Panggilan</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Semua</option>
                                <option value="mechanic" <?= (isset($category) && $category == 'mechanic') ? 'selected' : ''; ?>>Mechanic</option>
                                <option value="electric" <?= (isset($category) && $category == 'electric') ? 'selected' : ''; ?>>Electric</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="technician" class="form-label">Nama Teknisi</label>
                            <select class="form-select" id="technician" name="technician">
                                <option value="">Semua Teknisi</option>
                                <?php if (!empty($technicians)): foreach ($technicians as $t): ?>
                                    <option value="<?= $t['technician_nik']; ?>" <?= (isset($_GET['technician']) && $_GET['technician'] == $t['technician_nik']) ? 'selected' : ''; ?>><?= $t['technician_name']; ?> (<?= $t['technician_nik']; ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="verifier" class="form-label">Verifikator GL</label>
                            <select class="form-select" id="verifier" name="verifier">
                                <option value="">Semua GL</option>
                                <?php if (!empty($verifiers)): foreach ($verifiers as $v): ?>
                                    <option value="<?= $v['verifier_id']; ?>" <?= (isset($_GET['verifier']) && $_GET['verifier'] == $v['verifier_id']) ? 'selected' : ''; ?>><?= $v['verifier_name']; ?> (<?= $v['verifier_id']; ?>)</option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            <a href="<?= site_url('andon/reports'); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                            <button type="button" class="btn btn-success" onclick="exportToCsv()">
                                <i class="fas fa-file-csv"></i> Export CSV
                            </button>
                            <button type="button" class="btn btn-danger" onclick="exportToPdf()">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </button>
                        </div>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>

            <?php if (!empty($reports)): ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="reportsTable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Line</th>
                                <th>Jenis Panggilan</th>
                                <th>Waktu Panggilan (ON)</th>
                                <th>Waktu Kedatangan (OFF)</th>
                                <th>Waktu Respon (Menit)</th>
                                <th>Waktu Perbaikan (Menit)</th>
                                <th>Nama Teknisi + NIK</th>
                                <th>Verifikator GL</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($reports as $report): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><strong>Line <?= $report['line']; ?></strong></td>
                                    <td>
                                        <span class="badge <?= ($report['category'] == 'mechanic') ? 'bg-warning' : 'bg-info'; ?>">
                                            <?= ucfirst($report['category']); ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i:s', strtotime($report['called_at'])); ?></td>
                                    <td><?= $report['arrived_at'] ? date('d/m/Y H:i:s', strtotime($report['arrived_at'])) : '-'; ?></td>
                                    <td>
                                        <?php if ($report['arrived_at']): ?>
                                            <strong><?= $report['response_time']; ?> menit</strong>
                                        <?php else: ?>
                                            <span class="text-danger">Belum datang</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($report['finished_at']): ?>
                                            <strong><?= $report['repair_time']; ?> menit</strong>
                                        <?php else: ?>
                                            <span class="text-warning">Sedang perbaikan</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $report['technician_name']; ?> (<?= $report['technician_nik']; ?>)</td>
                                    <td><?= $report['verifier_name']; ?></td>
                                    <td>
                                        <?php 
                                            if ($report['status'] == 'completed') {
                                                echo '<span class="badge bg-success">Selesai</span>';
                                            } elseif ($report['status'] == 'in_progress') {
                                                echo '<span class="badge bg-warning text-dark">Perbaikan</span>';
                                            } else {
                                                echo '<span class="badge bg-danger">Menunggu</span>';
                                            }
                                        ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (isset($pagination_links) && !empty($pagination_links)): ?>
                    <div class="card-footer bg-white border-0 px-lg-5 px-4 py-3">
                        <div class="d-flex justify-content-center">
                            <?= $pagination_links; ?>
                        </div>
                    </div>
                <?php endif; ?>

            <?php else: ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-inbox fa-3x mb-3"></i>
                    <h5>Tidak ada data laporan</h5>
                    <p>Tidak ada panggilan Andon yang sesuai dengan filter. Coba sesuaikan tanggal atau filter lainnya.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    // --- 1. DATA TRANSFER FROM PHP TO JS - rawReports will be populated below with the reports array from PHP
    const rawReports = <?= json_encode($reports ?? []); ?>;

    // --- 2. EXPORT to EXCEL ---
    function exportToExcel() {
        const table = document.getElementById('reportsTable');
        const ws = XLSX.utils.table_to_sheet(table);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Laporan Andon');
        XLSX.writeFile(wb, 'Laporan_Andon_' + new Date().toISOString().split('T')[0] + '.xlsx');
    }

    // --- 3. EXPORT KE PDF ---
    function exportToPdf() {
        const element = document.getElementById('reportsTable');
        if (!element) {
            alert("Tidak ada data untuk di-export!");
            return;
        }
        
        const opt = {
            margin: 5,
            filename: 'Laporan_Andon_' + new Date().toISOString().split('T')[0] + '.pdf',
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { orientation: 'landscape', unit: 'mm', format: 'a4' }
        };
        html2pdf().set(opt).from(element).save();
    }

    // --- 4. EXPORT KE CSV ---
    function exportToCsv() {
        if (!rawReports || rawReports.length === 0) {
            alert("Tidak ada data untuk diexport!");
            return;
        }

        // Define CSV headers
        const headers = ["No", "Line", "Jenis Panggilan", "Waktu Panggilan (ON)", "Waktu Kedatangan (OFF)", "Waktu Respon (Menit)", "Waktu Perbaikan (Menit)", "Nama Teknisi", "NIK Teknisi", "Verifikator GL", "Status"];
        
        // Map data from PHP to an array format for CSV
        const dataRows = rawReports.map((r, index) => {
            return [
                index + 1,
                "Line " + r.line,
                (r.category ? r.category.charAt(0).toUpperCase() + r.category.slice(1) : '-'),
                r.called_at,
                r.arrived_at || '-',
                r.response_time || 'Belum datang',
                r.repair_time || 'Sedang perbaikan',
                r.technician_name || '-',
                r.technician_nik || '-',
                r.verifier_name || '-',
                r.status
            ];
        });

        const allRows = [headers, ...dataRows];

        // Convert to CSV string
        const csvContent = allRows.map(row => {
            return row.map(cell => {
                let cellStr = String(cell); // Ensure string
                // Escape double quotes
                cellStr = cellStr.replace(/"/g, '""');
                // Wrap each cell with quotes
                return `"${cellStr}"`;
            }).join(","); 
        }).join("\n");

        // Add "sep=," in the first line
        const finalCsvContent = "sep=,\n" + csvContent;

        // Create Blob with BOM 
        const blob = new Blob(["\uFEFF" + finalCsvContent], { type: 'text/csv;charset=utf-8;' });
        
        // Trigger Download
        const link = document.createElement("a");
        const url = URL.createObjectURL(blob);
        link.setAttribute("href", url);
        link.setAttribute("download", "Laporan_Andon_" + new Date().toISOString().split('T')[0] + ".csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Auto-set end date when start date is selected
    document.getElementById('start_date')?.addEventListener('change', function() {
        const endDate = document.getElementById('end_date');
        if (!endDate.value && this.value) {
            endDate.value = this.value;
        }
    });
</script>