<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Andon Controller
 * 
 * Manages the Andon system functionalities such as dashboard, API endpoints, and reporting.
 * 
 * @package AndonSystem
 * @subpackage Controllers
 * @category User
 * @author Apparel One Indonesia
 * @version 1.0.0
 */
class Andon extends CI_Controller
{
    /**
     * Class Constructor
     * 
     * Initializes the controller, checks user authentication,
     * and loads required models, libraries, and helpers.
     */
    public function __construct()
    {
        parent::__construct();

        // Set timezone to ensure timer synchronization
        date_default_timezone_set('Asia/Jakarta');

        // Load database and set timezone for database queries
        $this->load->database();
        $this->db->query("SET time_zone = '+07:00'");

        // Load required models
        $this->load->model('Andon_model');
        $this->load->model('User_model', 'user_m');

        // Load helpers and libraries
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    /**
     * Display the Andon Dashboard
     * 
     * Provides lane status data and recent calls to be displayed on the dashboard interface.
     */
    public function index()
    {
        $data = [
            'title' => 'Andon Dashboard - Lane Sewing AOI 3',
            'lines' => $this->Andon_model->get_dashboard_status(),
            'recent' => $this->Andon_model->get_recent_calls(10),
            'is_gl' => true
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('andon/dashboard', $data);
        $this->load->view('templates/footer');
    }

    /**
     * API to fetch active dashboard data
     * 
     * Returns lane status data and recent calls in JSON format.
     */
    public function active_api()
    {
        $lines = $this->Andon_model->get_dashboard_status();
        $recent = $this->Andon_model->get_recent_calls(10);
        $this->json_output(['lines' => $lines, 'recent' => $recent]);
    }

    /**
     * Update the status of an Andon call
     * 
     * Rules:
     * - GL/Superuser is not allowed to start repairs.
     */
    public function update_status()
    {
        $input = json_decode($this->input->raw_input_stream, true);
        $csrf_hash = $this->security->get_csrf_hash();

        if (!$input) {
            // Mengubah semua teks alert ke dalam Bahasa Indonesia
            $this->json_output(['success' => false, 'message' => 'Input tidak boleh kosong', 'csrf_hash' => $csrf_hash]);
            return;
        }

        $call_id = $input['call_id'] ?? null;
        $status = $input['status'] ?? null;
        $technician_nik = $input['technician_nik'] ?? null;

        if ($call_id && $status && $technician_nik) {
            // Validate technician NIK
            $technician = $this->user_m->getByNik($technician_nik);
            if (!$technician) {
                $this->json_output(['success' => false, 'message' => 'NIK Teknisi tidak ditemukan', 'csrf_hash' => $csrf_hash]);
                return;
            }

            // Block GL/Superuser roles from starting repairs
            $role = strtolower($technician['role'] ?? '');
            $leader_roles = ['super_user', 'admin', 'gl', 'superuser', 'power_user'];

            if (in_array($role, $leader_roles)) {
                $msg = "AKSES DITOLAK!\n\n";
                $msg .= "Anda terdaftar sebagai: " . strtoupper($role) . ".\n";
                $msg .= "Tugas Anda adalah untuk VERIFIKASI (ACC), bukan untuk memperbaiki mesin.\n";
                $msg .= "Silakan minta Teknisi (Mekanik/Elektrik) untuk memindai NIK mereka.";

                $this->json_output(['success' => false, 'message' => $msg, 'csrf_hash' => $csrf_hash]);
                return;
            }

            // Validate technician expertise
            $call = $this->db->get_where('andon_calls', ['id' => $call_id])->row_array();

            if ($call) {
                $category = strtolower($call['category'] ?? '');
                $is_allowed = false;

                // Check for electrical expertise
                if ((strpos($category, 'electr') !== false || strpos($category, 'elektr') !== false || strpos($category, 'listri') !== false) &&
                    (strpos($role, 'electr') !== false || strpos($role, 'elektr') !== false || strpos($role, 'listri') !== false)) {
                    $is_allowed = true;
                }
                // Check for mechanical expertise
                else if ((strpos($category, 'mechan') !== false || strpos($category, 'mekan') !== false || strpos($category, 'mesin') !== false) &&
                         (strpos($role, 'mechan') !== false || strpos($role, 'mekan') !== false || strpos($role, 'mesin') !== false)) {
                    $is_allowed = true;
                }
                // General technician role
                else if ($role == 'technician') {
                    $is_allowed = true;
                }

                if (!$is_allowed) {
                    // Mengubah semua teks alert ke dalam Bahasa Indonesia
                    $msg = "AKSES DITOLAK!\n\nJenis Kerusakan: " . strtoupper($category) . "\nPeran Anda: " . strtoupper($role) . "\n\nKeahlian tidak sesuai.";
                    $this->json_output(['success' => false, 'message' => $msg, 'csrf_hash' => $csrf_hash]);
                    return;
                }
            }

            // Update status and start timer
            $success = $this->Andon_model->update_status($call_id, $status, $technician_nik, $technician['name'] ?? 'Unknown');
            $this->json_output(['success' => $success, 'csrf_hash' => $csrf_hash]);
        } else {
            $this->json_output(['success' => false, 'message' => 'Parameter tidak valid', 'csrf_hash' => $csrf_hash]);
        }
    }

    /**
     * Close an Andon call
     * 
     * Validates technician and verifier data before closing the call.
     */
    public function close_call()
    {
        try {
            $post = $this->input->post();
            $id = isset($post['id']) ? intval($post['id']) : 0;
            $technician_nik = $post['technician_nik'] ?? null;
            $technician_name = $post['technician_name'] ?? null;
            $verifier_nik = $post['verifier_nik'] ?? null;

            if (!$id || !$verifier_nik || !$technician_nik) {
                $this->json_output(['success' => false, 'message' => 'Data tidak lengkap']);
                return;
            }

            // Validate NIK consistency
            $call = $this->db->get_where('andon_calls', ['id' => $id])->row_array();
            $starter_nik = $call['technician_nik'];

            if ($starter_nik && $technician_nik != $starter_nik) {
                $this->json_output(['success' => false, 'message' => "NIK TIDAK COCOK!\nPerbaikan dimulai oleh: $starter_nik\nNamun diselesaikan oleh: $technician_nik"]);
                return;
            }

            // Validate technician name
            $tech_data = $this->user_m->getByNik($technician_nik);
            if (!$tech_data) {
                $this->json_output(['success' => false, 'message' => 'NIK Teknisi tidak terdaftar']);
                return;
            }
            if (strtolower(trim($technician_name)) !== strtolower(trim($tech_data['name']))) {
                $this->json_output(['success' => false, 'message' => "NAMA TIDAK VALID!\nNIK $technician_nik dimiliki oleh " . strtoupper($tech_data['name'])]);
                return;
            }

            // Validate verifier role
            $ver = $this->user_m->getByNik($verifier_nik);
            if (!$ver) {
                $this->json_output(['success' => false, 'message' => 'NIK Verifikator tidak ditemukan']);
                return;
            }

            $role = strtolower($ver['role'] ?? '');
            $leader_roles = ['gl', 'admin', 'administrator', 'super', 'superuser', 'super_user', 'power_user'];

            if (!in_array($role, $leader_roles)) {
                $this->json_output(['success' => false, 'message' => 'GAGAL: NIK ' . $verifier_nik . ' bukan GL/Superuser. Tidak berwenang untuk memverifikasi.']);
                return;
            }

            // Save completion data
            $data = [
                'technician_name' => $tech_data['name'],
                'technician_nik' => $technician_nik,
                'verifier_name' => $ver['name'] ?? null,
                'verifier_id' => $verifier_nik,
                'finished_at' => date('Y-m-d H:i:s')
            ];

            $ok = $this->Andon_model->finish_call($id, $data);

            if ($ok === true) {
                $this->json_output(['success' => true]);
            } else {
                $this->json_output(['success' => false, 'message' => 'Gagal memperbarui database.']);
            }
        } catch (Exception $e) {
            $this->json_output(['success' => false, 'message' => 'Kesalahan Sistem: ' . $e->getMessage()]);
        }
    }

    /**
     * API for physical button calls
     * 
     * Handles incoming calls from physical buttons based on lane and category.
     */
    public function call_endpoint()
    {
        $payload = $this->input->post() ?: $this->input->get();
        $lane = isset($payload['lane']) ? intval($payload['lane']) : null;
        $category = isset($payload['category']) ? $payload['category'] : null;
        $state = isset($payload['state']) ? strtoupper($payload['state']) : null;

        if (!$lane || !$category || !in_array($state, ['ON', 'OFF'])) {
            $this->output->set_status_header(400)->set_output(json_encode(['status' => 'error', 'message' => 'Parameter Hilang']));
            return;
        }

        // Check if the line exists in the master line
        $is_registered = $this->Andon_model->check_line_exists($lane);

        if (!$is_registered) {
            $this->output->set_status_header(404)->set_output(json_encode(['status' => 'error', 'message' => "Line $lane tidak terdaftar dalam sistem. Silakan tambahkan di menu Pengaturan Line."]));
            return;
        }

        if ($state == 'ON') {
            $id = $this->Andon_model->create_call([
                'line' => $lane,
                'category' => $category,
                'called_at' => date('Y-m-d H:i:s'),
                'status' => 'waiting'
            ]);
            $this->json_output(['status' => 'ok', 'id' => $id]);
            return;
        }

        $latest = $this->Andon_model->get_latest_call_by_line($lane, $category);
        if ($latest && $latest['status'] == 'waiting') {
            $this->Andon_model->mark_arrived($latest['id']);
            $this->json_output(['status' => 'ok', 'action' => 'arrived']);
            return;
        }

        $this->json_output(['status' => 'ok', 'message' => 'Ignored']);
    }

    /**
     * Generate reports for Andon calls
     * 
     * Provides report data based on date, technician, and verifier filters.
     */
    public function reports()
    {
        $data = [
            'title' => 'Reports',
            'reports' => $this->Andon_model->get_reports($this->input->get()),
            'start_date' => $this->input->get('start_date'),
            'end_date' => $this->input->get('end_date'),
            'technicians' => $this->Andon_model->get_distinct_technicians(),
            'verifiers' => $this->Andon_model->get_distinct_verifiers()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('andon/reports', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Output JSON response
     * 
     * Helps in setting headers and formatting JSON responses.
     */
    private function json_output($data)
    {
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }
}