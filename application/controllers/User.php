<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * User Controller
 * 
 * Manages user data, including CRUD operations, Excel import/export, and pagination.
 * 
 * @package AndonSystem
 * @subpackage Controllers
 * @category User
 * @author Apparel One Indonesia
 * @version 1.0.0
 */
class User extends CI_Controller
{
    /**
     * Class Constructor
     * 
     * Initializes the controller, sets timezone, and loads required models, libraries, and helpers.
     */
    public function __construct()
    {
        parent::__construct();
        
        // 1. Set Timezone (Mandatory to ensure correct time recording)
        date_default_timezone_set('Asia/Jakarta');

        // 2. Load Model with Alias 'user_m' (Prevent Crashes on Linux)
        $this->load->model('User_model', 'user_m');
        
        // 3. Load Libraries & Helpers
        $this->load->library(['form_validation', 'session', 'pagination']);
        $this->load->helper(['url', 'form', 'date', 'file', 'download']);
    }

    /**
     * Display the list of users
     * 
     * Handles search, filter, and pagination for user data.
     */
    // --- MAIN PAGE (INDEX) ---
    public function index()
    {
        $data['title'] = 'Data Pengguna - Andon System';

        // A. Search & Filter Logic
        if ($this->input->post('find')) {
            $this->session->set_userdata('keyword', $this->input->post('keyword'));
            $this->session->set_userdata('sort', $this->input->post('sort'));
        }
        
        if ($this->input->post('reset')) {
            $this->session->unset_userdata('keyword');
            $this->session->unset_userdata('sort');
        }

        $searchKeyword = $this->session->userdata('keyword');
        $sortKeyword   = $this->session->userdata('sort') ?: 'updated_at-DESC'; 

        $data['hasFilters'] = !empty($searchKeyword);
        
        // Parsing Sort Key
        $data['sortKeyword'] = explode('-', $sortKeyword);
        if(count($data['sortKeyword']) < 2) $data['sortKeyword'] = ['updated_at', 'DESC'];

        // B. Pagination Configuration
        $config['base_url'] = site_url('user/index');
        $config['total_rows'] = $this->user_m->countUser($searchKeyword);
        $config['per_page'] = 10;
        
        // Styling Pagination Bootstrap 5
        $config['full_tag_open']    = '<nav><ul class="pagination justify-content-center mb-0">';
        $config['full_tag_close']   = '</ul></nav>';
        $config['first_tag_open']   = '<li class="page-item">';
        $config['first_tag_close']  = '</li>';
        $config['prev_tag_open']    = '<li class="page-item">';
        $config['prev_tag_close']   = '</li>';
        $config['next_tag_open']    = '<li class="page-item">';
        $config['next_tag_close']   = '</li>';
        $config['last_tag_open']    = '<li class="page-item">';
        $config['last_tag_close']   = '</li>';
        $config['cur_tag_open']     = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close']    = '</a></li>';
        $config['num_tag_open']     = '<li class="page-item">';
        $config['num_tag_close']    = '</li>';
        $config['attributes']       = array('class' => 'page-link');

        $this->pagination->initialize($config);

        $start = $this->uri->segment(3) ? (int)$this->uri->segment(3) : 0;

        // C. Fetch User Data
        $data['users'] = $this->user_m->getUser($config['per_page'], $start, $searchKeyword, null, $sortKeyword);

        // Info Display Data
        $count = count($data['users']);
        $end = ($start + $count);
        $startDisplay = $count > 0 ? ($start + 1) : 0;
        $data['display'] = "$startDisplay - $end dari " . $config['total_rows'];

        // D. Load View
        $this->load->view('templates/header', $data);
        $this->load->view('user/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Add a new user
     * 
     * Validates input and adds a new user to the system.
     */
    // --- ADD USER ---
    public function add()
    {
        // Form Validation
        $this->form_validation->set_rules('nik', 'NIK', 'required|numeric|min_length[7]|max_length[9]|is_unique[as_user.nik]', [
            'required' => '%s wajib diisi.',
            'numeric' => '%s harus berupa angka.',
            'min_length' => '%s harus berjumlah minimal 7 digit.',
            'max_length' => '%s harus berjumlah maksimal 9 digit.',
            'is_unique' => '%s sudah terdaftar di sistem.'
        ]);
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('role', 'Jabatan/Role', 'required', [
            'required' => 'Silakan pilih %s terlebih dahulu.'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Pengguna';
            $this->load->view('templates/header', $data);
            $this->load->view('user/add', $data);
            $this->load->view('templates/footer');
        } else {
            // Process Save to Database
            $this->user_m->addUser();
            $this->session->set_flashdata('action', ['success', 'Pengguna berhasil ditambahkan!']);
            redirect('user');
        }
    }

    /**
     * Edit an existing user
     * 
     * Updates user data based on the provided NIK.
     * 
     * @param string|null $nik The NIK of the user to edit
     */
    public function edit($nik = null)
    {
        // 1. Cek parameter NIK
        if ($nik === null) {
            $this->session->set_flashdata('action', ['danger', 'Parameter NIK tidak ditemukan!']);
            redirect('user');
        }

        // 2. Decode NIK jika di-encode (base64) atau pakai raw jika angka
        // Ini menangani kasus delete/edit yang terkadang pakai base64 di URL
        $realNik = (ctype_digit((string)$nik)) ? $nik : base64_decode(urldecode($nik));

        // 3. Ambil Data User
        $data['user'] = $this->user_m->getByNik($realNik);

        // 4. Validasi: Apakah user ada? (PENTING AGAR TIDAK ERROR NULL)
        if (empty($data['user'])) {
            $this->session->set_flashdata('action', ['danger', 'Data pengguna tidak ditemukan di database.']);
            redirect('user');
        }

        // 5. Validasi Form Update
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('role', 'Jabatan/Role', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Edit Pengguna';
            $this->load->view('templates/header', $data);
            $this->load->view('user/edit', $data);
            $this->load->view('templates/footer');
        } else {
            $this->user_m->editUser($realNik);
            $this->session->set_flashdata('action', ['success', 'Data pengguna berhasil diperbarui!']);
            redirect('user');
        }
    }

    /**
     * Delete a user
     * 
     * Removes a user from the system based on the provided NIK.
     * 
     * @param string|null $nik The NIK of the user to delete
     */
    // --- HAPUS USER ---
    public function delete($nik = null)
    {
        if (!$nik) redirect('user');

        // Decode NIK
        $realNik = (ctype_digit((string)$nik)) ? $nik : base64_decode(urldecode($nik));
        
        // Hapus dari DB
        $this->user_m->deleteUser($realNik);
        
        $this->session->set_flashdata('action', ['success', 'Pengguna berhasil dihapus!']);
        redirect('user');
    }

    /**
     * Export user data to Excel
     * 
     * Generates an Excel file containing user data for download.
     */
    // --- EXPORT EXCEL (DOWNLOAD) ---
    public function download()
    {
        $users = $this->user_m->getUser(10000, 0); // Limit besar untuk ambil semua
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'NIK')->setCellValue('B1', 'Nama')->setCellValue('C1', 'Jabatan / Role');
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        // Data
        $row = 2;
        foreach ($users as $user) {
            $sheet->setCellValue('A'.$row, $user['nik'])
                  ->setCellValue('B'.$row, $user['name'])
                  ->setCellValue('C'.$row, $user['role']);
            $row++;
        }
        
        // Auto Width
        foreach(range('A','C') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }

        $filename = 'Data_Pengguna.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');
        
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

    /**
     * Download Excel template for user import
     * 
     * Provides a template file for importing user data via Excel.
     */
    // --- DOWNLOAD TEMPLATE EXCEL ---
    public function template()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Header
        $sheet->setCellValue('A1', 'NIK')->setCellValue('B1', 'Nama');
        // Contoh Data
        $sheet->setCellValue('A2', '123456789')->setCellValue('B2', 'Contoh Nama Lengkap');
        
        $sheet->getStyle('A1:B1')->getFont()->setBold(true);
        foreach(range('A','B') as $col) { $sheet->getColumnDimension($col)->setAutoSize(true); }
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="template_import_user.xlsx"');
        
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
    }

    /**
     * Import user data from Excel
     * 
     * Reads an uploaded Excel file and inserts valid user data into the system.
     */
    // --- IMPORT EXCEL (UPLOAD) ---
    public function upload()
    {
        if (empty($_FILES['file']['name'])) {
            $this->session->set_flashdata('action', ['warning', 'Silakan pilih file Excel terlebih dahulu!']);
            redirect('user');
        }

        try {
            $file = $_FILES['file']['tmp_name'];
            $spreadsheet = IOFactory::load($file);
            $rows = $spreadsheet->getActiveSheet()->toArray();
            
            $dataInsert = [];
            $count = 0;
            $failCount = 0;

            // Loop mulai dari baris ke-2 (Baris 1 Header)
            for ($i=1; $i<count($rows); $i++) {
                $nik = trim($rows[$i][0] ?? '');
                $name = trim($rows[$i][1] ?? '');
                
                // Jika kolom Role ada di Excel (Kolom C), pakai itu. Jika tidak, default 'technician'
                $role = isset($rows[$i][2]) ? strtolower(trim($rows[$i][2])) : 'technician';

                // Validasi NIK Angka & 9 Digit
                if(!empty($nik) && !empty($name)) {
                    if(is_numeric($nik) && strlen($nik) == 9) {
                        // Cek apakah NIK sudah ada di DB?
                        if(!$this->user_m->isNikExists($nik)) {
                            $dataInsert[] = [
                                'nik' => $nik, 
                                'name' => ucwords(strtolower($name)), 
                                'role' => $role,
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s'),
                                'editor' => $this->session->userdata('user_data')['nik'] ?? 'system'
                            ];
                            $count++;
                        } else {
                            $failCount++; // NIK Duplikat
                        }
                    } else {
                        $failCount++; // Format Salah
                    }
                }
            }

            if(!empty($dataInsert)) {
                $this->user_m->insertBatch($dataInsert);
                $msg = "Berhasil mengupload $count data.";
                if($failCount > 0) $msg .= " ($failCount data gagal/duplikat)";
                
                $this->session->set_flashdata('action', ['success', $msg]);
            } else {
                $this->session->set_flashdata('action', ['warning', "Tidak ada data baru yang valid atau semua NIK sudah terdaftar."]);
            }

        } catch (Exception $e) {
            $this->session->set_flashdata('action', ['danger', 'Gagal membaca file: ' . $e->getMessage()]);
        }
        
        redirect('user');
    }
}