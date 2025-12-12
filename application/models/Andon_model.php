<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Andon Model
 * 
 * Provides database operations for the Andon system, including dashboard data,
 * call management, status updates, and reporting functionalities.
 * 
 * @package AndonSystem
 * @subpackage Models
 * @category Model
 * @author Apparel One Indonesia
 * @version 1.0.0
 */
class Andon_model extends CI_Model
{
    /**
     * @var string The name of the database table used by this model
     */
    protected $table = 'andon_calls';

    /**
     * Class Constructor
     * 
     * Initializes the model and loads the database connection.
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Retrieve the dashboard status for all production lines
     * 
     * Fetches the latest call status for each production line dynamically
     * from the master line table.
     * 
     * @return array The status of all production lines
     */
    public function get_dashboard_status()
    {
        $linesStatus = [];
        
        // 1. Ambil daftar Master Line dari tabel as_line (agar dinamis)
        $all_lines = $this->db->order_by('sort_order', 'ASC')->get('as_line')->result_array();

        // 2. Loop setiap line untuk mencari panggilan aktif terakhir
        foreach ($all_lines as $lineData) {
            $lineName = $lineData['name']; 
            
            $latest = $this->db->where('line', $lineName)
                               ->order_by('called_at', 'DESC')
                               ->limit(1)
                               ->get($this->table)
                               ->row_array();
            
            $linesStatus[$lineName] = $latest ?: null;
        }
        
        return $linesStatus;
    }

    /**
     * Retrieve recent calls
     * 
     * Fetches the most recent Andon calls, limited by the specified number.
     * 
     * @param int $limit The maximum number of calls to retrieve
     * @return array The recent Andon calls
     */
    public function get_recent_calls($limit = 10)
    {
        return $this->db->order_by('called_at', 'DESC')
                        ->limit($limit)
                        ->get($this->table)
                        ->result_array();
    }

    /**
     * Update the status of an Andon call
     * 
     * Updates the status of a specific Andon call and calculates response time
     * if the status is changed to "in_progress".
     * 
     * @param int $call_id The ID of the Andon call
     * @param string $status The new status of the call
     * @param string $technician_nik The NIK of the technician handling the call
     * @param string|null $technician_name The name of the technician (optional)
     * @return bool True if the update was successful, false otherwise
     */
    public function update_status($call_id, $status, $technician_nik, $technician_name = null)
    {
        $call = $this->db->get_where($this->table, ['id' => $call_id])->row_array();
        
        $updateData = [
            'status' => $status,
            'technician_nik' => $technician_nik
        ];

        if ($technician_name) {
            $updateData['technician_name'] = $technician_name;
        }

        // LOGIKA TIMER: Simpan waktu kedatangan saat status berubah jadi in_progress
        if ($status === 'in_progress') {
            $arrived_at = date('Y-m-d H:i:s');
            $updateData['arrived_at'] = $arrived_at;

            // Hitung Response Time (Menit)
            if ($call && isset($call['called_at'])) {
                $start = strtotime($call['called_at']);
                $end = strtotime($arrived_at);
                $updateData['response_time'] = max(0, round(($end - $start) / 60));
            }
        }

        $this->db->where('id', $call_id);
        $this->db->update($this->table, $updateData);

        return $this->db->affected_rows() >= 0;
    }

    /**
     * Mark an Andon call as completed
     * 
     * Updates the status of an Andon call to "completed" and calculates repair time.
     * 
     * @param int $id The ID of the Andon call
     * @param array $data The data to update, including technician and verifier details
     * @return bool True if the update was successful, false otherwise
     */
    public function finish_call($id, $data)
    {
        $call = $this->db->get_where($this->table, ['id' => $id])->row_array();
        if (!$call) return false;

        $arrived_time_str = !empty($call['arrived_at']) ? $call['arrived_at'] : $call['called_at']; 
        $finished_at = $data['finished_at'] ?? date('Y-m-d H:i:s');
        
        // Hitung Repair Time (Menit)
        $repair_time = max(0, round((strtotime($finished_at) - strtotime($arrived_time_str)) / 60));

        $update = [
            'finished_at' => $finished_at,
            'status' => 'completed',
            'repair_time' => $repair_time,
            'technician_name' => $data['technician_name'] ?? null,
            'technician_nik' => $data['technician_nik'] ?? null,
            'verifier_name' => $data['verifier_name'] ?? null,
            'verifier_id' => $data['verifier_id'] ?? null,
            'note' => $data['note'] ?? null
        ];

        $this->db->where('id', $id)->update($this->table, $update);
        return true;
    }

    /**
     * Check if a production line exists
     * 
     * Verifies whether a given production line is registered in the master line table.
     * 
     * @param string $line_name The name of the production line
     * @return bool True if the line exists, false otherwise
     */
    public function check_line_exists($line_name)
    {
        $count = $this->db->where('name', $line_name)->count_all_results('as_line');
        return $count > 0;
    }

    /**
     * Create a new Andon call
     * 
     * Inserts a new Andon call into the database.
     * 
     * @param array $data The data for the new Andon call
     * @return int The ID of the newly created call
     */
    public function create_call($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Retrieve the latest call for a specific line and category
     * 
     * Fetches the most recent Andon call for a given production line and category.
     * 
     * @param string $line The name of the production line
     * @param string $category The category of the call
     * @return array|null The latest call data, or null if no call exists
     */
    public function get_latest_call_by_line($line, $category)
    {
        return $this->db->where(['line' => $line, 'category' => $category])
                        ->order_by('called_at', 'DESC')
                        ->limit(1)
                        ->get($this->table)
                        ->row_array();
    }

    /**
     * Mark an Andon call as "in_progress"
     * 
     * Updates the status of an Andon call to "in_progress" and calculates response time.
     * 
     * @param int $id The ID of the Andon call
     * @return bool True if the update was successful, false otherwise
     */
    public function mark_arrived($id)
    {
        $call = $this->db->get_where($this->table, ['id' => $id])->row_array();
        if (!$call) return false;

        $arrived_at = date('Y-m-d H:i:s');
        $response_time = max(0, round((strtotime($arrived_at) - strtotime($call['called_at'])) / 60));

        $this->db->where('id', $id)->update($this->table, [
            'arrived_at' => $arrived_at,
            'status' => 'in_progress',
            'response_time' => $response_time
        ]);
        return true;
    }

    /**
     * Generate reports for Andon calls
     * 
     * Retrieves Andon call data based on the provided filters.
     * 
     * @param array $filters The filters to apply to the report query
     * @return array The filtered Andon call data
     */
    public function get_reports($filters = [])
    {
        $this->db->from($this->table);

        if (!empty($filters['start_date'])) $this->db->where('DATE(called_at) >=', $filters['start_date']);
        if (!empty($filters['end_date'])) $this->db->where('DATE(called_at) <=', $filters['end_date']);
        if (!empty($filters['line'])) $this->db->where('line', $filters['line']);
        if (!empty($filters['category'])) $this->db->where('category', $filters['category']);
        if (!empty($filters['technician'])) $this->db->where('technician_nik', $filters['technician']);
        if (!empty($filters['verifier'])) $this->db->where('verifier_id', $filters['verifier']);

        $this->db->order_by('called_at', 'DESC');
        return $this->db->get()->result_array();
    }

    /**
     * Retrieve distinct technicians from Andon calls
     * 
     * Fetches a list of unique technicians who have handled Andon calls.
     * 
     * @return array The list of distinct technicians
     */
    public function get_distinct_technicians()
    {
        $this->db->select('technician_nik, technician_name');
        $this->db->from($this->table);
        $this->db->where("technician_nik != '' AND technician_nik IS NOT NULL");
        $this->db->group_by(['technician_nik', 'technician_name']);
        return $this->db->get()->result_array();
    }

    /**
     * Retrieve distinct verifiers from Andon calls
     * 
     * Fetches a list of unique verifiers who have verified Andon calls.
     * 
     * @return array The list of distinct verifiers
     */
    public function get_distinct_verifiers()
    {
        $this->db->select('verifier_id, verifier_name');
        $this->db->from($this->table);
        $this->db->where("verifier_id != '' AND verifier_id IS NOT NULL");
        $this->db->group_by(['verifier_id', 'verifier_name']);
        return $this->db->get()->result_array();
    }
}