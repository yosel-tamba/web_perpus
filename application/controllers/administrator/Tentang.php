<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Tentang extends CI_Controller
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
            'judul' => "Tentang Perpustakaan"
        ];
        $data['about'] = $this->m_crud->get_data('id', 'about')->result();
        $data['alamat'] = $this->m_crud->get_data('id', 'alamat')->result();
        $data['kontak'] = $this->m_crud->get_data('id', 'kontak')->result();
        $data['jam'] = $this->m_crud->get_data('id', 'jam_pelayanan')->row();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('tentang/index', $data);
        $this->load->view('template/footer');
    }

    // ubah profil
    public function ubah_profil()
    {
        // rules for form validation
        $this->form_validation->set_rules('nama', 'Nama Perpustakaan', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi Perpustakaan', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama = $this->input->post('nama');
            $deskripsi = $this->input->post('deskripsi');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];
            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . ".jpg";
                $config['upload_path'] = './assets/images/';
                $config['allowed_types'] = 'jpeg|jpg|png';
                $config['max_size'] = 3000;
                $config['max_width'] = 2000;
                $config['max_height'] = 2000;
                $config['file_name'] = $foto;

                $this->load->library('upload', $config);
                if (!$this->upload->do_upload('foto')) //jika gagal upload
                {
                    $error = $this->upload->display_errors(); //tampilkan error
                    $this->session->set_flashdata('failed_profil', $error);
                    redirect(base_url() . 'administrator/tentang/');
                } else {
                    $about = $this->m_crud->edit_data($where, 'about')->result();
                    foreach ($about as $row) {
                        $path_file = 'assets/images/'; // path file
                        $nama_file = $row->logo; // nama file
                        if ($nama_file != 'sekolah.png') {
                            unlink($path_file . $nama_file); // hapus file
                        }
                    }
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }
            $data = [
                'nama' => $nama,
                'deskripsi' => $deskripsi,
                'logo' => $foto
            ];

            $this->m_crud->update_data($where, $data, 'about');
            $this->session->set_flashdata('success_profil', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/tentang');
        } else {
            $this->session->set_flashdata('failed_profil', validation_errors());
            redirect(base_url() . 'administrator/tentang');
        }
    }

    // ubah alamat
    public function ubah_alamat()
    {
        // rules for form validation
        $this->form_validation->set_rules('alamat', 'Alamat Perpustakaan', 'required');
        $this->form_validation->set_rules('link', 'Link Kontak Perpustakaan', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $alamat = $this->input->post('alamat');
            $link = $this->input->post('link');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];

            $data = [
                'alamat' => $alamat,
                'link' => $link
            ];

            $this->m_crud->update_data($where, $data, 'alamat');
            $this->session->set_flashdata('success_alamat', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/tentang');
        } else {
            $this->session->set_flashdata('failed_alamat', validation_errors());
            redirect(base_url() . 'administrator/tentang');
        }
    }

    // tambah kontak
    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('nama', 'Nama Kontak', 'required');
        $this->form_validation->set_rules('link', 'Link Kontak', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama = $this->input->post('nama');
            $link = $this->input->post('link');

            $data = [
                'nama' => $nama,
                'link' => $link
            ];

            $this->m_crud->insert_data($data, 'kontak');
            $this->session->set_flashdata('success_kontak', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed_kontak', validation_errors());
        }
        redirect(base_url() . 'administrator/tentang');
    }

    // ubah kontak
    public function ubah_kontak()
    {
        // rules for form validation
        $this->form_validation->set_rules('nama', 'Nama Kontak', 'required');
        $this->form_validation->set_rules('link', 'Link Kontak', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama = $this->input->post('nama');
            $link = $this->input->post('link');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];

            $data = [
                'nama' => $nama,
                'link' => $link
            ];

            $this->m_crud->update_data($where, $data, 'kontak');
            $this->session->set_flashdata('success_kontak', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/tentang');
        } else {
            $this->session->set_flashdata('failed_kontak', validation_errors());
            redirect(base_url() . 'administrator/tentang');
        }
    }

    // ubah jam
    public function ubah_jam()
    {
        // rules for form validation
        $this->form_validation->set_rules('buka', 'Jam Buka', 'required');
        $this->form_validation->set_rules('tutup', 'Jam Tutup', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $buka = $this->input->post('buka');
            $tutup = $this->input->post('tutup');
            $id = $this->input->post('id');

            $where = [
                'id' => $id
            ];

            $data = [
                'buka' => $buka,
                'tutup' => $tutup
            ];

            $this->m_crud->update_data($where, $data, 'jam_pelayanan');
            $this->session->set_flashdata('success_kontak', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/tentang');
        } else {
            $this->session->set_flashdata('failed_kontak', validation_errors());
            redirect(base_url() . 'administrator/tentang');
        }
    }
}
