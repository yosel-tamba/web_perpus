<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Buku extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_crud');
        $this->load->model('m_data');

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
            'judul' => "Data Buku"
        ];
        $data['buku'] = $this->m_crud->get_data('id_buku', 'buku')->result();
        $data['kategori'] = $this->m_data->get_dataASC('nama_kategori', 'kategori')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('buku/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('judul', 'Judul Buku', 'required');
        $this->form_validation->set_rules('penulis', 'Penulis Buku', 'required');
        $this->form_validation->set_rules('penerbit', 'Penerbit Buku', 'required');
        $this->form_validation->set_rules('tahun_terbit', 'Tahun Terbit', 'required');
        $this->form_validation->set_rules('sinopsis', 'Sinopsis', 'required');
        $this->form_validation->set_rules('stok', 'Stok Buku', 'required');
        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $judul = $this->input->post('judul');
            $penulis = $this->input->post('penulis');
            $penerbit = $this->input->post('penerbit');
            $tahun_terbit = $this->input->post('tahun_terbit');
            $sinopsis = $this->input->post('sinopsis');
            $stok = $this->input->post('stok');

            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = 'foto_' . rand() . "_" . date('dmY') . ".jpg";
                $img_config['upload_path'] = './assets/images/sampul_buku/';
                $img_config['allowed_types'] = 'jpeg|jpg|png';
                $img_config['max_size'] = 3000;
                $img_config['max_width'] = 3000;
                $img_config['max_height'] = 3000;
                $img_config['file_name'] = $foto;

                $this->load->library('upload', $img_config, 'upload_image');
                if (!$this->upload_image->do_upload('foto')) //jika gagal upload
                {
                    $error = $this->upload_image->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed', $error);
                    redirect(base_url() . 'administrator/buku');
                } else {
                    $this->upload_image->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }

            if (isset($_FILES['file_buku']['name']) && $_FILES['file_buku']['name'] != '') {
                $file = 'file_' . rand() . "_" . date('dmY') . ".pdf";
                $pdf_confing['upload_path'] = './assets/buku/';
                $pdf_confing['allowed_types'] = 'pdf';
                $pdf_confing['max_size'] = 40960; // Maximum file size in kilobytes (40MB in this case)
                $pdf_confing['file_name'] = $file;

                $this->load->library('upload', $pdf_confing, 'upload_pdf');
                if (!$this->upload_pdf->do_upload('file_buku')) // Use correct input name: 'file_buku'
                {
                    $error = $this->upload_pdf->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed', $error);
                    redirect(base_url() . 'administrator/buku');
                } else {
                    $this->upload_pdf->data();
                }
            } else {
                $file = '';
            }

            $data = [
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun_terbit,
                'sinopsis' => $sinopsis,
                'stok' => $stok,
                'tgl_add' => date('Y-m-d H:i:s'),
                'gambar' => $foto,
                'file' => $file
            ];
            // mengirim data buku dan mengambil id buku tersebut
            $id_buku = $this->m_data->insertGetId($data, 'buku');

            // input kategori yg dimiliki buku
            $id_kategori = $this->input->post('id_kategori');

            for ($i = 0; $i < sizeof($id_kategori); $i++) {
                $data = [
                    'id_buku' => $id_buku,
                    'id_kategori' => $id_kategori[$i]
                ];
                $this->m_crud->insert_data($data, 'buku_kategori');
            }

            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/buku');
    }

    public function ubah($id)
    {
        $where = array(
            'id_buku' => $id,
        );

        $data = array(
            'judul' => "Data Buku"
        );

        $data['buku'] = $this->m_crud->edit_data($where, 'buku')->result();
        $data['buku_kategori'] = $this->m_crud->edit_data($where, 'buku_kategori')->result();
        $data['kategori'] = $this->m_data->get_dataASC('nama_kategori', 'kategori')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('buku/ubah', $data);
        $this->load->view('template/footer');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $this->form_validation->set_rules('judul', 'Judul Buku', 'required');
        $this->form_validation->set_rules('penulis', 'Penulis Buku', 'required');
        $this->form_validation->set_rules('penerbit', 'Penerbit Buku', 'required');
        $this->form_validation->set_rules('tahun_terbit', 'Tahun Terbit', 'required');
        $this->form_validation->set_rules('sinopsis', 'Sinopsis', 'required');
        $this->form_validation->set_rules('stok', 'Stok Buku', 'required');
        // jika validasi form gagal
        if ($this->form_validation->run() != false) {

            $judul = $this->input->post('judul');
            $penulis = $this->input->post('penulis');
            $penerbit = $this->input->post('penerbit');
            $tahun_terbit = $this->input->post('tahun_terbit');
            $sinopsis = $this->input->post('sinopsis');
            $stok = $this->input->post('stok');
            $id_buku = $this->input->post('id_buku');

            $where = [
                'id_buku' => $id_buku
            ];

            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $img_config['upload_path'] = './assets/images/sampul_buku/';
                $img_config['allowed_types'] = 'jpeg|jpg|png';
                $img_config['max_size'] = 3000;
                $img_config['max_width'] = 3000;
                $img_config['max_height'] = 3000;
                $img_config['file_name'] = $foto;

                $this->load->library('upload', $img_config, 'upload_image');
                if (!$this->upload_image->do_upload('foto')) //jika gagal upload
                {
                    $error = $this->upload_image->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed', $error);
                    redirect(base_url() . 'administrator/buku/ubah/' . $id_buku);
                } else {
                    $buku = $this->m_crud->edit_data($where, 'buku')->result();
                    foreach ($buku as $row) {
                        $path_file = 'assets/images/sampul_buku/'; // path file
                        $nama_file = $row->gambar; // nama file
                        if ($nama_file != 'cover.jpg') {
                            unlink($path_file . $nama_file); // hapus file
                        }
                    }
                    $this->upload_image->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }

            if (isset($_FILES['file_buku']['name']) && $_FILES['file_buku']['name'] != '') {
                $file = 'file_' . rand() . "_" . date('dmY') . ".pdf";
                $pdf_confing['upload_path'] = './assets/buku/';
                $pdf_confing['allowed_types'] = 'pdf';
                $pdf_confing['max_size'] = 4096; // Maximum file size in kilobytes (40MB in this case)
                $pdf_confing['file_name'] = $file;

                $this->load->library('upload', $pdf_confing, 'upload_pdf');
                if (!$this->upload_pdf->do_upload('file_buku')) // Use correct input name: 'file_buku'
                {
                    $error = $this->upload_pdf->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed', $error);
                    redirect(base_url() . 'administrator/buku/ubah/' . $id_buku);
                } else {
                    $buku = $this->m_crud->edit_data($where, 'buku')->result();
                    foreach ($buku as $row) {
                        $path_file = 'assets/buku/'; // path file
                        $nama_file = $row->file; // nama file
                        unlink($path_file . $nama_file); // hapus file
                    }
                    $this->upload_pdf->data();
                }
            } else {
                $file = $this->input->post('prev_book');
            }

            $data = [
                'judul' => $judul,
                'penulis' => $penulis,
                'penerbit' => $penerbit,
                'tahun_terbit' => $tahun_terbit,
                'sinopsis' => $sinopsis,
                'stok' => $stok,
                'gambar' => $foto,
                'file' => $file
            ];
            // insert data
            $this->m_crud->update_data($where, $data, 'buku');

            // menghapus semua kategori buku agar nanti ditimpa yg baru
            $this->m_crud->delete_data($where, 'buku_kategori');

            // input kategori yg dimiliki buku
            $id_kategori = $this->input->post('id_kategori');

            for ($i = 0; $i < sizeof($id_kategori); $i++) {
                $data = [
                    'id_buku' => $id_buku,
                    'id_kategori' => $id_kategori[$i]
                ];
                $this->m_crud->insert_data($data, 'buku_kategori');
            }


            $this->session->set_flashdata('success', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/buku');
        } else {

            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/buku/ubah/' . $this->input->post('id_buku'));
        }
    }

    public function hapus($id)
    {
        $where = array(
            'id_buku' => $id
        );

        $buku = $this->m_crud->edit_data($where, 'buku')->result();
        foreach ($buku as $row) {
            $path_file = 'assets/buku/'; // path file
            $nama_file = $row->file; // nama file
            unlink($path_file . $nama_file); // hapus file

            $path_file = 'assets/images/sampul_buku/'; // path gambar
            $nama_file = $row->gambar; // nama gambar
            if ($nama_file != 'cover.jpg') {
                unlink($path_file . $nama_file); // hapus gambar
            }
        }

        $this->m_crud->delete_data($where, 'buku');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/buku');
    }
}
