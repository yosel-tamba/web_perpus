<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Informasi extends CI_Controller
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
            'judul' => "Informasi Penting"
        ];
        $data['informasi'] = $this->m_crud->get_data('id', 'informasi')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('informasi/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('judul', 'Judul Informasi', 'required');
        $this->form_validation->set_rules('isi', 'Isi Informasi', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $isi = $this->input->post('isi');

            $data = [
                'judul' => $judul,
                'isi' => $isi
            ];

            $this->m_crud->insert_data($data, 'informasi');
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/informasi');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $this->form_validation->set_rules('judul', 'Judul Informasi', 'required');
        $this->form_validation->set_rules('isi', 'Isi Informasi', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $isi = $this->input->post('isi');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];

            $data = [
                'judul' => $judul,
                'isi' => $isi
            ];

            $this->m_crud->update_data($where, $data, 'informasi');
            $this->session->set_flashdata('success', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/informasi');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/informasi');
        }
    }

    public function hapus($id)
    {
        $where = array(
            'id' => $id
        );

        $this->m_crud->delete_data($where, 'informasi');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/informasi');
    }
}
