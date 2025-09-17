<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Logout extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "telah_login") {
            $this->session->set_flashdata('failed', 'Anda Harus Login Terlebih Dahulu!');
            redirect(base_url('login'));
        }

        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $this->session->sess_destroy();
        redirect(base_url() . 'login');
    }
    public function admin()
    {
        $this->session->sess_destroy();
        redirect(base_url() . 'login/admin');
    }
}
