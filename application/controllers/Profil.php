<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Profil extends CI_Controller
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
        );

        $data = array(
            'judul' => "Biodata | Profil",
        );

        $data['user'] = $this->m_crud->edit_data($where, 'users')->row();
        $data['bio'] = $this->m_crud->edit_data($where, 'biodata')->row();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/profile/biodata', $data);
        $this->load->view('template_P/footer');
    }

    public function ubah_biodata()
    {
        // rules for form validation
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('nama_user', 'Nama User', 'required');
        $this->form_validation->set_rules('tlp', 'Nomor Telepon', 'max_length[15]');
        $this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir');
        $this->form_validation->set_rules('kelamin', 'Jenis Kelamin');
        $this->form_validation->set_rules('alamat', 'Alamat');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $nama_user = $this->input->post('nama_user');
            $email = $this->input->post('email');
            $tlp = $this->input->post('tlp');
            $tgl_lahir = $this->input->post('tgl_lahir');
            $kelamin = $this->input->post('kelamin');
            $alamat = $this->input->post('alamat');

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
            $where = [
                'id_user' => $this->session->userdata('id'),
            ];

            $data_user = [
                'nama_user' => $nama_user,
                'email' => $email,
                'gambar' => $foto,
            ];
            $biodata = [
                'tlp' => $tlp,
                'tgl_lahir' => $tgl_lahir,
                'kelamin' => $kelamin,
                'alamat' => $alamat
            ];

            $this->m_crud->update_data($where, $data_user, 'users');
            $this->m_crud->update_data($where, $biodata, 'biodata');
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');

            $data_session = array(
                'id' => $this->session->userdata('id'),
                'nama' => $nama_user,
                'username' => $this->session->userdata('username'),
                'password' => $this->session->userdata('password'),
                'gambar' => $foto,
                'level' => 'Pengunjung',
                'status' => 'telah_login'
            );
            $this->session->set_userdata($data_session);
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'profil');
    }

    public function password()
    {
        $where = array(
            'id_user' => $this->session->userdata('id'),
        );

        $data = array(
            'judul' => "Password | Profil",
        );

        $data['user'] = $this->m_crud->edit_data($where, 'users')->row();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/profile/password', $data);
        $this->load->view('template_P/footer');
    }

    public function ubah_password()
    {
        // rules for form validation
        $this->form_validation->set_rules('password', 'Password', 'required');
        $this->form_validation->set_rules('passconf', 'Password Confirmation', 'required|matches[password]');
        $this->form_validation->set_rules('new_password', 'Password Baru', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $password = $this->input->post('password');
            $new_password = $this->input->post('new_password');

            $where = [
                'id_user' => $this->session->userdata('id'),
                'password' => md5($password),
            ];

            $cek = $this->m_crud->edit_data($where, 'users')->num_rows();
            if ($cek > 0) {
                $data = [
                    'password' => md5($new_password),
                    'passconf' => $new_password,
                ];
                $this->m_crud->update_data($where, $data, 'users');
                $this->session->set_flashdata('success', 'Data berhasil diubah.');

                $data_session = array(
                    'id' => $this->session->userdata('id'),
                    'nama' => $this->session->userdata('nama'),
                    'username' => $this->session->userdata('username'),
                    'password' => $new_password,
                    'gambar' => $this->session->userdata('gambar'),
                    'level' => 'Pengunjung',
                    'status' => 'telah_login'
                );
                $this->session->set_userdata($data_session);
            } else {
                $this->session->set_flashdata('failed', 'Password lama anda salah!');
            }
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'profil/password');
    }
}
