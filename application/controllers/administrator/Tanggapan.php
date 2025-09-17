<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Tanggapan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_crud');

        if ($this->session->userdata('status') != "telah_login") {
            $this->session->set_flashdata('failed', 'Anda Harus Login Terlebih Dahulu!');
            redirect(base_url('login/admin'));
        } else if ($this->session->userdata('level') != "Administrator") {
            $this->session->set_flashdata('failed', 'Anda Bukan Administrator!');
            redirect(base_url('login'));
        }

        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data = [
            'judul' => "Data Tanggapan Buku"
        ];
        $data['tanggapan'] = $this->m_crud->get_data('id_tanggapan', 'tanggapan')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('tanggapan/index', $data);
        $this->load->view('template/footer');
    }

    public function hapus($id_tanggapan)
    {
        $where = array(
            'id_tanggapan' => $id_tanggapan
        );

        $this->m_crud->delete_data($where, 'tanggapan');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/tanggapan');
    }
}
