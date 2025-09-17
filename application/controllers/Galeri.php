<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Galeri extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_crud');

        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data = [
            'judul' => "Galeri"
        ];
        $data['galeri'] = $this->m_crud->get_data('id', 'galeri')->result();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/galeri/index', $data);
        $this->load->view('template_P/footer');
    }
}
