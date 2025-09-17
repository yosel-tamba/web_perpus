<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Berita extends CI_Controller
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
            'judul' => "Data Berita"
        ];
        $data['news'] = $this->m_crud->get_data('id', 'news')->result();
        $data['youtube'] = $this->m_crud->get_data('id', 'youtube')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('berita/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('judul', 'Judul Berita', 'required');
        $this->form_validation->set_rules('isi', 'Isi Berita', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $isi = $this->input->post('isi');

            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $config['upload_path'] = './assets/images/foto_berita/';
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
                    redirect(base_url() . 'administrator/berita');
                } else {
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }
            $data = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $foto,
                'tanggal' => date('Y-m-d H:i:s')
            ];

            $this->m_crud->insert_data($data, 'news');
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/berita');
    }

    public function ubah($id)
    {
        $where = array(
            'id' => $id,
        );

        $data = array(
            'judul' => "Data Berita"
        );

        $data['news'] = $this->m_crud->edit_data($where, 'news')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('berita/ubah', $data);
        $this->load->view('template/footer');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $this->form_validation->set_rules('judul', 'Judul Berita', 'required');
        $this->form_validation->set_rules('isi', 'Isi Berita', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $isi = $this->input->post('isi');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];
            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $config['upload_path'] = './assets/images/foto_berita/';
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
                    redirect(base_url() . 'administrator/berita/ubah/' . $id);
                } else {
                    $news = $this->m_crud->edit_data($where, 'news')->result();
                    foreach ($news as $row) {
                        $path_file = 'assets/images/foto_berita/'; // path file
                        $nama_file = $row->gambar; // nama file
                        if ($nama_file != 'berita.png') {
                            unlink($path_file . $nama_file); // hapus file
                        }
                    }
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }

            $data = [
                'judul' => $judul,
                'isi' => $isi,
                'gambar' => $foto
            ];

            $this->m_crud->update_data($where, $data, 'news');
            $this->session->set_flashdata('success', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/berita');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/berita/ubah/' . $this->input->post('id'));
        }
    }

    public function hapus($id)
    {
        $where = array(
            'id' => $id
        );

        $news = $this->m_crud->edit_data($where, 'news')->result();
        foreach ($news as $row) {
            $path_file = 'assets/images/foto_berita/'; // path file
            $nama_file = $row->gambar; // nama file
            if ($nama_file != 'berita.png') {
                unlink($path_file . $nama_file); // hapus file
            }
        }

        $this->m_crud->delete_data($where, 'news');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/berita');
    }


    public function tambah_yt()
    {
        // rules for form validation
        $this->form_validation->set_rules('link', 'Link Youtube', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $link = $this->input->post('link');

            $linkYT = explode("/", $link);

            $data = [
                'link' => $linkYT[3]
            ];

            $this->m_crud->insert_data($data, 'youtube');
            $this->session->set_flashdata('success_yt', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed_yt', validation_errors());
        }
        redirect(base_url() . 'administrator/berita');
    }

    public function ubah_yt()
    {
        // rules for form validation
        $this->form_validation->set_rules('link', 'Link Youtube', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $link = $this->input->post('link');
            $id = $this->input->post('id');

            $linkYT = explode("/", $link);

            $where = [
                'id' => $id
            ];

            $data = [
                'link' => $linkYT[3]
            ];

            $this->m_crud->update_data($where, $data, 'youtube');
            $this->session->set_flashdata('success_yt', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/berita');
        } else {
            $this->session->set_flashdata('failed_yt', validation_errors());
            redirect(base_url() . 'administrator/berita');
        }
    }

    public function hapus_yt($id)
    {
        $where = array(
            'id' => $id
        );


        $this->m_crud->delete_data($where, 'youtube');
        $this->session->set_flashdata('success_yt', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/berita');
    }
}
