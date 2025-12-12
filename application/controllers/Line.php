<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Line Controller
 * 
 * Manages the settings and operations for production lines in the Andon system.
 * 
 * @package AndonSystem
 * @subpackage Controllers
 * @category User
 * @author Apparel One Indonesia
 * @version 1.0.0
 */
class Line extends CI_Controller
{
    /**
     * Class Constructor
     * 
     * Initializes the controller, sets timezone, and loads required models, libraries, and helpers.
     */
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Line_model');
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'form']);
    }

    /**
     * Display the list of production lines
     * 
     * Loads the view to display all production lines in the system.
     */
    public function index()
    {
        $data['title'] = 'Line Settings - Andon System';
        $data['lines'] = $this->Line_model->getLines();

        $this->load->view('templates/header', $data);
        $this->load->view('line/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Add a new production line
     * 
     * Validates the input and adds a new production line to the system.
     */
    public function add()
    {
        $this->form_validation->set_rules('name', 'Nama Line', 'required|trim|is_unique[as_line.name]', [
            'required' => 'Nama Line wajib diisi!',
            'is_unique' => 'Line ini sudah ada!'
        ]);

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Tambah Line';
            $this->load->view('templates/header', $data);
            $this->load->view('line/add', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Line_model->addLine();
            $this->session->set_flashdata('action', ['success', 'Line berhasil ditambahkan!']);
            redirect('line');
        }
    }

    /**
     * Delete a production line
     * 
     * Removes a production line from the system by its ID.
     * 
     * @param int $id The ID of the production line to delete
     */
    public function delete($id)
    {
        $this->Line_model->deleteLine($id);
        $this->session->set_flashdata('action', ['success', 'Line berhasil dihapus!']);
        redirect('line');
    }
}