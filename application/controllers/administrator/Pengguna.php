<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pengguna extends CI_Controller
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
            'judul' => "Data Pengguna"
        ];
        $data['pengguna'] = $this->m_crud->get_data('id_user', 'users')->result();

        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('pengguna/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required|matches[password]');
        $this->form_validation->set_rules('nama_user', 'Nama User', 'required');
        $this->form_validation->set_rules('level', 'Level', 'required');
        $this->form_validation->set_rules(
            'nis',
            'NIS',
            'required|trim|is_unique[users.nis]',
            ['is_unique' => 'NIS sudah terdaftar, gunakan NIS lain.']
        );

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama_user = $this->input->post('nama_user');
            $nis = $this->input->post('nis');
            $email = $this->input->post('email');
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $level = $this->input->post('level');

            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $config['upload_path'] = './assets/images/foto_profil/';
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
                    redirect(base_url() . 'administrator/pengguna');
                } else {
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }
            $data = [
                'nama_user' => $nama_user,
                'email' => $email,
                'nis' => $nis,
                'username' => $username,
                'password' => md5($password),
                'passconf' => $password,
                'gambar' => $foto,
                'level' => $level
            ];

            $id_user = $this->m_data->insertGetId($data, 'users');
            $data_bio = [
                'id_user' => $id_user
            ];
            $this->m_crud->insert_data($data_bio, 'biodata');
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/pengguna');
    }

    public function ubah($id_user)
    {
        $where = array(
            'id_user' => $id_user,
        );

        $data = array(
            'judul' => "Data Pengguna"
        );

        $data['users'] = $this->m_crud->edit_data($where, 'users')->result();
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('pengguna/ubah', $data);
        $this->load->view('template/footer');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $id_user = $this->input->post('id_user');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required|matches[password]');
        $this->form_validation->set_rules('nama_user', 'Nama User', 'required');
        $this->form_validation->set_rules('level', 'Level', 'required');
        $this->form_validation->set_rules('nis', 'NIS', 'required|trim|callback_check_nis_unique[' . $id_user . ']');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama_user = $this->input->post('nama_user');
            $email = $this->input->post('email');
            $nis = $this->input->post('nis');
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $level = $this->input->post('level');

            $where = [
                'id_user' => $id_user
            ];
            if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
                $foto = rand() . "_" . date('dmY') . ".jpg";
                $config['upload_path'] = './assets/images/foto_profil/';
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
                    redirect(base_url() . 'administrator/pengguna/ubah/' . $id_user);
                } else {
                    $users = $this->m_crud->edit_data($where, 'users')->result();
                    foreach ($users as $row) {
                        $path_file = 'assets/images/foto_profil/'; // path file
                        $nama_file = $row->gambar; // nama file
                        if ($nama_file != 'user.png') {
                            unlink($path_file . $nama_file); // hapus file
                        }
                    }
                    $this->upload->data();
                }
            } else {
                $foto = $this->input->post('foto_default');
            }

            $data = [
                'nama_user' => $nama_user,
                'email' => $email,
                'nis' => $nis,
                'username' => $username,
                'password' => md5($password),
                'passconf' => $password,
                'gambar' => $foto,
                'level' => $level
            ];
            $this->m_crud->update_data($where, $data, 'users');
            $this->session->set_flashdata('success', 'Data berhasil diubah.');
            redirect(base_url() . 'administrator/pengguna');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/pengguna/ubah/' . $this->input->post('id_user'));
        }
    }

    public function check_nis_unique($nis, $id_user)
    {
        $siswa = $this->db->get_where('users', ['nis' => $nis, 'id_user !=' => $id_user])->row();

        if ($siswa) {
            $this->form_validation->set_message('check_nis_unique', 'NIS sudah terdaftar, gunakan NIS lain.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    public function hapus($id_user)
    {
        $where = array(
            'id_user' => $id_user
        );

        $users = $this->m_crud->edit_data($where, 'users')->result();
        foreach ($users as $row) {
            $path_file = 'assets/images/foto_profil/'; // path file
            $nama_file = $row->gambar; // nama file
            if ($nama_file != 'user.png') {
                unlink($path_file . $nama_file); // hapus file
            }
        }

        $this->m_crud->delete_data($where, 'users');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/pengguna');
    }
}
