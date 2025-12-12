<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Line Model
 * 
 * Provides database operations for managing production lines in the Andon system.
 * 
 * @package AndonSystem
 * @subpackage Models
 * @category Model
 * @author Apparel One Indonesia
 * @version 1.0.0
 */
class Line_model extends CI_Model
{
    /**
     * @var string The name of the database table used by this model
     */
    private $table = 'as_line';

    /**
     * Retrieve all production lines
     * 
     * Fetches all production lines from the database, ordered by sort order.
     * 
     * @return array The list of production lines
     */
    public function getLines()
    {
        return $this->db->order_by('sort_order', 'ASC')->get($this->table)->result_array();
    }

    /**
     * Add a new production line
     * 
     * Inserts a new production line into the database with the provided name and sort order.
     */
    public function addLine()
    {
        $name = $this->input->post('name', true);
        // Otomatis isi sort_order sama dengan nama jika angka, biar urut
        $order = is_numeric($name) ? $name : 99; 

        $data = [
            'name' => $name,
            'sort_order' => $order,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $this->db->insert($this->table, $data);
    }

    /**
     * Delete a production line
     * 
     * Removes a production line from the database by its ID.
     * 
     * @param int $id The ID of the production line to delete
     */
    public function deleteLine($id)
    {
        $this->db->where('id', $id)->delete($this->table);
    }
    
    /**
     * Check if a production line exists
     * 
     * Verifies whether a production line with the given name already exists in the database.
     * 
     * @param string $name The name of the production line to check
     * @return bool True if the line exists, false otherwise
     */
    public function isLineExists($name)
    {
        return $this->db->where('name', $name)->count_all_results($this->table) > 0;
    }
}