<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Galeri extends CI_Controller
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
            'judul' => "Data Galeri"
        ];
        $data['galeri'] = $this->m_crud->get_data('id', 'galeri')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('galeri/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('keterangan', 'Keterangan Gambar', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $keterangan = $this->input->post('keterangan');

            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $config['upload_path'] = './assets/images/foto_galeri/';
                $config['allowed_types'] = 'jpeg|jpg|png';
                $config['max_size'] = 3000;
                $config['max_width'] = 3000;
                $config['max_height'] = 3000;
                $config['file_name'] = $foto;

                $this->load->library('upload', $config);
                if (!$this->upload->do_upload('foto')) //jika gagal upload
                {
                    $error = $this->upload->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed', $error);
                    redirect(base_url() . 'administrator/galeri');
                } else {
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }
            $data = [
                'keterangan' => $keterangan,
                'gambar' => $foto,
                'tanggal' => date('Y-m-d H:i:s')
            ];

            $this->m_crud->insert_data($data, 'galeri');
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/galeri');
    }

    public function ubah($id)
    {
        $where = array(
            'id' => $id,
        );

        $data = array(
            'judul' => "Data Galeri"
        );

        $data['galeri'] = $this->m_crud->edit_data($where, 'galeri')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('galeri/ubah', $data);
        $this->load->view('template/footer');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $this->form_validation->set_rules('keterangan', 'Keterangan Gambar', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $keterangan = $this->input->post('keterangan');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];
            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $config['upload_path'] = './assets/images/foto_galeri/';
                $config['allowed_types'] = 'jpeg|jpg|png';
                $config['max_size'] = 3000;
                $config['max_width'] = 2000;
                $config['max_height'] = 2000;
                $config['file_name'] = $foto;

                $this->load->library('upload', $config);
                if (!$this->upload->do_upload('foto')) //jika gagal upload
                {
                    $error = $this->upload->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed', $error);
                    redirect(base_url() . 'administrator/galeri/ubah/' . $id);
                } else {
                    $galeri = $this->m_crud->edit_data($where, 'galeri')->result();
                    foreach ($galeri as $row) {
                        $path_file = 'assets/images/foto_galeri/'; // path file
                        $nama_file = $row->gambar; // nama file
                        if ($nama_file != 'galeri.png') {
                            unlink($path_file . $nama_file); // hapus file
                        }
                    }
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }

            $data = [
                'keterangan' => $keterangan,
                'gambar' => $foto
            ];

            $this->m_crud->update_data($where, $data, 'galeri');
            $this->session->set_flashdata('success', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/galeri');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/galeri/ubah/' . $this->input->post('id'));
        }
    }

    public function hapus($id)
    {
        $where = array(
            'id' => $id
        );

        $galeri = $this->m_crud->edit_data($where, 'galeri')->result();
        foreach ($galeri as $row) {
            $path_file = 'assets/images/foto_galeri/'; // path file
            $nama_file = $row->gambar; // nama file
            if ($nama_file != 'galeri.png') {
                unlink($path_file . $nama_file); // hapus file
            }
        }

        $this->m_crud->delete_data($where, 'galeri');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/galeri');
    }
}
