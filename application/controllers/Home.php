<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Home extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        $this->load->model('m_data');
        $this->load->model('m_crud');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data = [
            'judul' => "Home"
        ];
        $data['news'] = $this->m_data->get_dataLimit('id', 'news', 3)->result();
        $data['catalog'] = $this->m_data->get_dataLimit('id_buku', 'buku', 10)->result();
        $data['youtube'] = $this->m_crud->get_data('id', 'youtube')->result();
        $data['informasi'] = $this->m_crud->get_data('id', 'informasi')->result();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/home', $data);
        $this->load->view('template_P/footer');
    }
}
