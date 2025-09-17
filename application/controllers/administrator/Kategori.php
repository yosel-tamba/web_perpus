<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Kategori extends CI_Controller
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
            'judul' => "Data Kategori"
        ];
        $data['kategori'] = $this->m_crud->get_data('id_kategori', 'kategori')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('kategori/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama_kategori = $this->input->post('nama_kategori');

            $data = [
                'nama_kategori' => $nama_kategori
            ];

            $this->m_crud->insert_data($data, 'kategori');
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/kategori');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama_kategori = $this->input->post('nama_kategori');
            $id_kategori = $this->input->post('id_kategori');

            $where = [
                'id_kategori' => $id_kategori
            ];

            $data = [
                'nama_kategori' => $nama_kategori
            ];

            $this->m_crud->update_data($where, $data, 'kategori');
            $this->session->set_flashdata('success', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/kategori');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/kategori');
        }
    }

    public function hapus($id_kategori)
    {
        $where = array(
            'id_kategori' => $id_kategori
        );

        $this->m_crud->delete_data($where, 'kategori');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/kategori');
    }
}
