<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Rak_buku extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_crud');
        $this->load->model('m_data');

        if ($this->session->userdata('status') != "telah_login") {
            $this->session->set_flashdata('failed', 'Anda Harus Login Terlebih Dahulu!');
            redirect(base_url('login'));
        }

        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $where = array(
            'id_user' => $this->session->userdata('id'),
            'status' => 'dipinjamkan'
        );

        $data = array(
            'judul' => "Rak Buku"
        );

        $data['dipinjam'] = $this->m_crud->edit_data($where, 'peminjaman')->result();
        $data['kategori'] = $this->m_data->get_dataASC('nama_kategori', 'kategori')->result();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/profile/lemari', $data);
        $this->load->view('template_P/footer');
    }
}
