<link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">

<div class="container" style="margin-top:5.5rem;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="m-0 fw-bold text-uppercase">Andon Dashboard</h3>
            <!-- Displays a subtitle indicating the dashboard only shows lines requiring maintenance -->
            <small class="text-muted">Hanya menampilkan Line yang membutuhkan perbaikan</small>
        </div>
        <div>
            <!-- Button to navigate to the reports page -->
            <a href="<?= site_url('andon/reports'); ?>" class="btn btn-outline-primary rounded-pill px-4">
                <i class="fas fa-file-alt me-1"></i> Laporan
            </a>
        </div>
    </div>

    <div class="row g-2" id="active-lines-container">
        <div class="col-12 text-center py-5">
            <!-- Loading spinner displayed while connecting to the system -->
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Menghubungkan ke sistem...</p>
        </div>
    </div>

    <div class="card mt-5 mb-5 border shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-dark text-white py-3 px-4">
            <h5 class="m-0"><i class="fas fa-history me-2"></i>History Terbaru</h5>
        </div>
        <div class="card-body bg-light p-0">
            <ul class="list-group list-group-flush" id="recent-list">
                <li class="list-group-item text-center text-muted py-4">Memuat data...</li>
            </ul>
        </div>
    </div>
</div>

<div class="modal fade" id="closeModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered"> 
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-check-circle me-2"></i>Verifikasi Selesai</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="closeForm">
                    <input type="hidden" name="id" id="call_id_modal">
                    
                    <div class="alert alert-light border-start border-4 border-warning shadow-sm mb-3">
                        <small class="text-muted"><strong>Note:</strong> Pastikan teknisi yang mengerjakan sesuai dengan data awal.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">Teknisi</label>
                        <input class="form-control fw-bold bg-light" name="technician_name" id="technician_name_display" placeholder="Nama Teknisi" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small text-uppercase">NIK Teknisi</label>
                        <input class="form-control fw-bold bg-light" name="technician_nik" id="technician_nik_display" placeholder="NIK Teknisi" required>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label fw-bold text-danger">NIK GL / SUPERUSER</label>
                        <input type="number" class="form-control border-danger text-center fw-bold" name="verifier_nik" id="verifier_nik" placeholder="Masukkan NIK GL/Superuser" required autofocus>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="closeSubmit" class="btn btn-success rounded-pill px-4 fw-bold shadow">ACC SELESAI</button>
            </div>
        </div>
    </div>
</div>

<script>
    const POLL_INTERVAL = 2000; 
    let csrfName = '<?= $this->security->get_csrf_token_name(); ?>';
    let csrfHash = '<?= $this->security->get_csrf_hash(); ?>';

    // --- FETCH DATA FUNCTION 
    async function fetchStatus() {
        try {
            const url = '<?= site_url('andon/active_api'); ?>?_=' + new Date().getTime();
            
            const res = await fetch(url);
            if(res.ok) {
                const data = await res.json();
                updateDashboard(data); 
                updateHistory(data.recent);
            }
        } catch(e){
            console.error("Gagal koneksi:", e);
        }
    }

    // 1. START BUTTON 
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('btn-start-repair')) {
            const btn = e.target;
            const nik = prompt('Masukkan NIK Teknisi:');
            
            if (nik) {
                const originalText = btn.innerHTML;
                btn.textContent = '...'; btn.disabled = true;
                
                const payload = { call_id: btn.getAttribute('data-call-id'), status: 'in_progress', technician_nik: nik };
                payload[csrfName] = csrfHash;

                fetch('<?= site_url('andon/update_status'); ?>', {
                    method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(payload)
                })
                .then(res => res.json())
                .then(data => {
                    if(data.csrf_hash) csrfHash = data.csrf_hash;
                    if (data.success) { 
                        fetchStatus(); 
                    } else { 
                        alert(data.message); 
                        btn.innerHTML = originalText; 
                        btn.disabled = false; 
                    }
                })
                .catch(e => { alert('Kesalahan Jaringan'); btn.innerHTML = originalText; btn.disabled = false; });
            }
        }
    });

    // 2. FINISH BUTTON
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-finish-repair')) {
            const btn = e.target;
            document.getElementById('call_id_modal').value = btn.getAttribute('data-call-id');
            document.getElementById('technician_name_display').value = '';
            document.getElementById('technician_nik_display').value = '';
            document.getElementById('verifier_nik').value = '';
            
            const modalEl = document.getElementById('closeModal');
            const bsModal = new bootstrap.Modal(modalEl);
            bsModal.show();
            
            // Auto-focus the verifier input
            modalEl.addEventListener('shown.bs.modal', () => document.getElementById('verifier_nik').focus(), {once:true});
        }
    });

    // 3. SUBMIT ACC
    document.getElementById('closeSubmit')?.addEventListener('click', async function() {
        const btn = this; 
        const originalText = btn.innerHTML;
        btn.disabled = true; btn.textContent = '...';
        
        const form = document.getElementById('closeForm');
        const formData = new FormData(form);
        formData.append(csrfName, csrfHash);

        try {
            const res = await fetch('<?= site_url('andon/close_call'); ?>', { method: 'POST', body: formData });
            const j = await res.json();
            
            if (j.success) {
                bootstrap.Modal.getInstance(document.getElementById('closeModal')).hide();
                fetchStatus();
                alert('Berhasil! Perbaikan selesai.');
            } else {
                alert(j.message);
            }
        } catch (e) {
            alert('Kesalahan Server');
        } finally {
            btn.disabled = false; btn.innerHTML = originalText;
        }
    });
    
    // UPDATE DASHBOARD 
    function updateDashboard(payload) {
        const container = document.getElementById('active-lines-container');
        if(!container) return;
        
        let html = '';
        let hasActive = false;
        const lines = payload.lines || {};
        
        Object.keys(lines).forEach(k => {
            const c = lines[k];
            const status = (c && c.status) ? c.status.toLowerCase() : 'normal';
            
            // Filter only Waiting 
            if (!['waiting', 'in_progress'].includes(status)) return;

            hasActive = true;
            const callId = c.id;
            let bg='', txt='', time='', btnHtml='';
            
            // Capitalize Category
            const categoryName = c.category ? c.category.charAt(0).toUpperCase() + c.category.slice(1) : 'Unknown';

            if(status === 'waiting'){ 
                 bg='card-waiting shadow-lg'; txt='WAITING'; time=c.called_at;
                 btnHtml=`<button class="btn btn-warning btn-sm w-100 fw-bold btn-action btn-start-repair" style="color:#000;" data-call-id="${callId}" data-line="${k}">MULAI</button>`;
            } 
            else if(status === 'in_progress'){ 
                 bg='card-in-progress shadow-lg'; txt='PERBAIKAN'; time=c.arrived_at || c.called_at;
                 btnHtml=`<button class="btn btn-success btn-sm w-100 fw-bold btn-action btn-finish-repair" data-call-id="${callId}" data-line="${k}">SELESAI</button>`;
            }

            html += `
            <div class="col-6 col-md-3 col-lg-2">
                <div id="line-card-${k}" class="card ${bg} line-card rounded-4" data-line="${k}" data-call-id="${callId}">
                    <div class="card-body p-2 text-center">
                        <h4 class="m-0 fw-bold">Line ${k}</h4>
                        <div class="mb-2 badge bg-dark bg-opacity-25 px-2 py-1 rounded-pill" style="font-size: 0.7rem;">${txt}</div>
                        <div class="mb-2 text-white" style="font-size: 0.8rem;">${categoryName}</div>
                        ${btnHtml}
                        <div class="mt-2"><small class="timer-label fw-bold" data-start-time="${time}">00:00:00</small></div>
                    </div>
                </div>
            </div>`;
        });
        
        if (!hasActive) {
            container.innerHTML = `
            <div class="col-12 text-center py-5">
                <div class="text-muted opacity-50">
                    <i class="fas fa-check-circle fa-5x mb-3 text-success"></i>
                    <h3>Semua Line Normal</h3>
                    <p>Tidak ada panggilan aktif saat ini.</p>
                </div>
            </div>`;
        } else {
            container.innerHTML = html;
            startTimers(); 
        }
    }

    // UPDATE HISTORY
    function updateHistory(recentData) {
        const list = document.getElementById('recent-list');
        if (!list) return;

        if (!recentData || recentData.length === 0) {
            list.innerHTML = '<li class="list-group-item text-center text-muted py-4">Belum ada history</li>';
            return;
        }

        let html = '';
        recentData.forEach(r => {
            const category = r.category.charAt(0).toUpperCase() + r.category.slice(1);
            let badgeClass = 'bg-secondary';
            if (r.status === 'completed') badgeClass = 'bg-success';
            else if (r.status === 'in_progress') badgeClass = 'bg-warning text-dark';
            else if (r.status === 'waiting') badgeClass = 'bg-danger';

            let techInfo = r.technician_name ? `<div class="small text-muted mt-1 fst-italic">By: ${r.technician_name}</div>` : '';

            html += `<li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4">
                        <div>
                            <span class="badge bg-primary rounded-pill me-2">Line ${r.line}</span>
                            <span class="fw-bold text-dark">${category}</span><br>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> ${r.called_at}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge ${badgeClass} rounded-pill px-3">${r.status.toUpperCase()}</span>
                            ${techInfo}
                        </div>
                    </li>`;
        });
        list.innerHTML = html;
    }

    function startTimers() {
        document.querySelectorAll('.timer-label').forEach(el => {
            const t = el.getAttribute('data-start-time');
            if(!t) return;
            const start = new Date(t.replace(' ','T'));
            if(el.intv) clearInterval(el.intv);
            const tick = () => {
                const diff = Math.floor((new Date() - start)/1000);
                if(diff<0) {el.textContent='00:00:00'; return;}
                const h=Math.floor(diff/3600), m=Math.floor((diff%3600)/60), s=diff%60;
                el.textContent = (h<10?"0"+h:h) + ":" + (m<10?"0"+m:m) + ":" + (s<10?"0"+s:s);
            };
            el.intv = setInterval(tick, 1000); tick();
        });
    }
    // --- INITIALIZATION ---
    fetchStatus(); 
    setInterval(fetchStatus, POLL_INTERVAL);
</script>