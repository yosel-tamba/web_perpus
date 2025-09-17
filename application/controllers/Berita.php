<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Berita extends CI_Controller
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
            'judul' => "Berita"
        ];
        $data['news'] = $this->m_crud->get_data('id', 'news')->result();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/news/index', $data);
        $this->load->view('template_P/footer');
    }

    public function detail($id)
    {
        $where = [
            'id' => $id
        ];
        $data = [
            'judul' => "Berita"
        ];
        $data['news'] = $this->m_crud->edit_data($where, 'news')->result();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/news/detail', $data);
        $this->load->view('template_P/footer');
    }
}
