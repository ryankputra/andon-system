<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * User Model
 * 
 * Handles database operations related to users, including authentication, profile management,
 * role management, and safe session handling.
 * 
 * @package AndonSystem
 * @subpackage Models
 * @category User
 * @version 1.1.0
 * @author Apparel One Indonesia
 */
class User_model extends CI_Model
{
    /**
     * @var string The name of the user database table used by this model.
     */
    private string $userTable = 'as_user';

    /**
     * Retrieves a list of users based on search, filter, and sort criteria.
     * 
     * @param int $limit The maximum number of users to retrieve
     * @param int $start The offset for pagination
     * @param string|null $searchKeyword The search keyword to filter users
     * @param array|null $filterKeyword Additional filters to apply
     * @param string|null $sortKeyword The sorting criteria
     * @return array The list of users
     */
    public function getUser(int $limit, int $start, ?string $searchKeyword = null, ?array $filterKeyword = null, ?string $sortKeyword = null): array
    {
        $this->userSearchAndFilters($searchKeyword, $filterKeyword);

        if ($sortKeyword && strpos($sortKeyword, '-') !== false) {
            [$field, $order] = explode('-', $sortKeyword, 2);
            $this->db->order_by($field, $order);
        } else {
            $this->db->order_by('updated_at', 'DESC');
        }

        return $this->db->get($this->userTable, $limit, $start)->result_array();
    }

    /**
     * Counts the number of user records matching search and filter criteria.
     * 
     * @param string|null $searchKeyword The search keyword to filter users
     * @param array|null $filterKeyword Additional filters to apply
     * @return int The total number of matching user records
     */
    public function countUser(?string $searchKeyword = null, ?array $filterKeyword = null): int
    {
        $this->userSearchAndFilters($searchKeyword, $filterKeyword);
        return $this->db->count_all_results($this->userTable);
    }

    /**
     * Retrieves distinct values of a specific field for filter dropdowns.
     * 
     * @param string $field The field to retrieve distinct values for
     * @param string|null $searchKeyword The search keyword to filter users
     * @param array|null $filterKeyword Additional filters to apply
     * @return array The distinct values of the specified field
     */
    public function getUserFilter(string $field, ?string $searchKeyword = null, ?array $filterKeyword = null): array
    {
        $this->db->select($field);
        $this->userSearchAndFilters($searchKeyword, $filterKeyword);
        $this->db->distinct()->order_by($field, 'ASC');
        $query = $this->db->get($this->userTable);
        return array_column($query->result_array(), $field);
    }

    /**
     * Inserts a new user record into the database.
     * 
     * @return void
     */
    public function addUser(): void
    {
        // Safe Session Handling (Prevent Array offset on null error)
        $session = $this->session->userdata('user_data');
        $editor = isset($session['nik']) ? $session['nik'] : 'system';

        $userData = [
            'nik'        => $this->input->post('nik', true),
            'name'       => ucwords(strtolower($this->input->post('name', true))),
            'role'       => $this->input->post('role', true), // Added Role
            'created_at' => date('Y-m-d H:i:s'), // Standard Date format
            'updated_at' => date('Y-m-d H:i:s'),
            'editor'     => $editor, // Fixed Editor
        ];
        $this->db->insert($this->userTable, $userData);
    }

    /**
     * Retrieves a single user record by their unique NIK.
     * 
     * @param string|int $nik The NIK of the user to retrieve
     * @return array|null The user record, or null if not found
     */
    public function getByNik($nik): ?array
    {
        $nik = trim((string)$nik);
        $result = $this->db->get_where($this->userTable, ['nik' => $nik])->row_array();
        return $result;
    }

    /**
     * Updates an existing user's details.
     * 
     * @param int $nik The NIK of the user to update
     * @return void
     */
    public function editUser(int $nik): void
    {
        // Safe Session Handling
        $session = $this->session->userdata('user_data');
        $editor = isset($session['nik']) ? $session['nik'] : 'system';

        $userData = [
            'name'       => ucwords(strtolower($this->input->post('name', true))),
            'role'       => $this->input->post('role', true), // Added Role update
            'updated_at' => date('Y-m-d H:i:s'),
            'editor'     => $editor, // Fixed Editor
        ];
        
        $this->db->where('nik', $nik);
        $this->db->update($this->userTable, $userData);
    }

    /**
     * Deletes a user record based on their NIK.
     * 
     * @param string|int $nik The NIK of the user to delete
     * @return void
     */
    public function deleteUser($nik): void
    {
        $this->db->where('nik', $nik)->delete($this->userTable);
    }

    /**
     * Checks if a given NIK already exists in the database.
     * 
     * @param int $nik The NIK to check for existence
     * @return bool True if the NIK exists, false otherwise
     */
    public function isNikExists(int $nik): bool
    {
        return $this->db->where('nik', $nik)->count_all_results($this->userTable) > 0;
    }

    /**
     * Inserts multiple user records in a single batch operation.
     * 
     * @param array $data The user data to insert
     * @return void
     */
    public function insertBatch(array $data): void
    {
        $this->db->insert_batch($this->userTable, $data);
    }

    /**
     * A private helper method to apply search and filter conditions.
     * 
     * @param string|null $searchKeyword The search keyword to filter users
     * @param array|null $filterKeyword Additional filters to apply
     * @return void
     */
    private function userSearchAndFilters(?string $searchKeyword, ?array $filterKeyword): void
    {
        if ($searchKeyword && trim($searchKeyword) !== '') {
            $this->db->group_start()
                ->like('nik', trim($searchKeyword))
                ->or_like('name', trim($searchKeyword))
                ->or_like('role', trim($searchKeyword)) // Added capability to search by role
                ->group_end();
        }
        if ($filterKeyword && is_array($filterKeyword)) {
            foreach ($filterKeyword as $key => $value) {
                if (is_array($value) && !empty($value)) {
                    $this->db->where_in($key, $value);
                }
            }
        }
    }
}