<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Login extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Jakarta');

        $this->load->model('m_crud');
        $this->load->model('m_login');
    }

    public function index()
    {
        $this->load->view('login');
    }

    public function admin()
    {
        $this->load->view('login');
    }

    public function auth_admin()
    {
        // rules for form validation
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $where = array(
                'username' => $username,
                'password' => md5($password)
            );

            $cek = $this->m_login->cek_login('users', $where)->num_rows();
            if ($cek > 0) {
                $data = $this->m_login->cek_login('users', $where)->row();
                $level = $data->level;
                if ($level == '0') {
                    $data_session = array(
                        'id' => $data->id_user,
                        'nama' => $data->nama_user,
                        'username' => $data->username,
                        'password' => $data->passconf,
                        'gambar' => $data->gambar,
                        'level' => 'Administrator',
                        'status' => 'telah_login'
                    );
                    $this->session->set_userdata($data_session);
                    redirect(base_url() . 'administrator/dashboard');
                } else {
                    $this->session->set_flashdata('failed', 'Username dan Password Salah');
                }
            } else {
                $this->session->set_flashdata('failed', 'Username dan Password Salah');
            }
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url('login/admin'));
    }

    public function auth_pengunjung()
    {
        // rules for form validation
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $where = array(
                'username' => $username,
                'password' => md5($password)
            );

            $cek = $this->m_login->cek_login('users', $where)->num_rows();
            if ($cek > 0) {
                $data = $this->m_login->cek_login('users', $where)->row();
                $level = $data->level;
                if ($level == '1') {
                    $data_session = array(
                        'id' => $data->id_user,
                        'nama' => $data->nama_user,
                        'username' => $data->username,
                        'password' => $data->passconf,
                        'gambar' => $data->gambar,
                        'level' => 'Pengunjung',
                        'status' => 'telah_login'
                    );
                    $this->session->set_userdata($data_session);
                    redirect(base_url() . 'home');
                } else {
                    $this->session->set_flashdata('failed', 'Username dan Password Salah');
                }
            } else {
                $this->session->set_flashdata('failed', 'Username dan Password Salah');
            }
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url('login'));
    }
}
