<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    function __construct()
    {
        parent::__construct();

        $this->load->model('m_data');
        $this->load->model('m_crud');
        $this->absensi = $this->load->database('absensi', TRUE);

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
        $data = array(
            'judul' => "Dashboard"
        );
        $where_peminjam = [
            'level' => '1'
        ];
        $data['jml_user'] = $this->m_crud->get_data('id_user', 'users')->num_rows();
        $data['jml_peminjam'] = $this->m_crud->edit_data($where_peminjam, 'users')->num_rows();
        $data['jml_buku'] = $this->m_crud->get_data('id_buku', 'buku')->num_rows();
        $data['jml_kategori'] = $this->m_crud->get_data('id_kategori', 'kategori')->num_rows();

        $data['peminjaman'] = $this->m_crud->get_data('id_peminjaman', 'peminjaman')->result();
        // var_dump($this->m_crud->get_data('id_peminjaman', 'peminjaman')->result());die;
        $data['books'] = $this->m_data->get_dataASC('judul', 'buku')->result();
        $data['users'] = $this->m_data->get_dataASC('nama_user', 'users')->result();

        $data['pembaca_terbaik'] = $this->m_data->pembaca_terbaik();
        // var_dump($this->m_data->pembaca_terbaik());die;
        $data['jurusan'] = $this->m_data->get_data('id_jurusan', 'tb_jurusan')->result();
        $data['kelas'] = $this->absensi->get('tb_kelas')->result();
        $data['siswa'] = $this->absensi->get('tb_siswa')->result();

        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('dashboard', $data);
        $this->load->view('template/footer', $data);
    }

    public function aksi_filter()
    {
        // rules for form validation
        $this->form_validation->set_rules('dari_tgl', 'Dari Tanggal', 'required|trim');
        $this->form_validation->set_rules('sampai_tgl', 'Sampai Tanggal', 'required|trim');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            // tangkap setiap data yang dikirim
            $id_jurusan = $this->input->post('id_jurusan');
            $id_kelas = $this->input->post('id_kelas');
            $dari_tgl = $this->input->post('dari_tgl');
            $sampai_tgl = $this->input->post('sampai_tgl');

            if (empty($id_jurusan)) {
                $id_jurusan = 'kosong';
            }

            if (empty($id_kelas)) {
                $id_kelas = 'kosong';
            }

            redirect(base_url('administrator/dashboard/hasil_filter/'  . $id_jurusan . '/' . $id_kelas . '/' . $dari_tgl . '/' . $sampai_tgl));
        } else {
            $this->session->set_flashdata('failed', validation_errors());
            redirect(base_url() . 'administrator/dashboard');
        }
    }

    public function hasil_filter($id_jurusan, $id_kelas, $tgl_pinjam, $tgl_kembali)
    {
        $data = array(
            'judul' => "Dashboard",
            'pesan' => 'Data di Filter Dari Tanggal ' . $tgl_pinjam . ' Sampai Tanggal ' . $tgl_kembali,
            'id_jurusan' => $id_jurusan,
            'id_kelas' => $id_kelas,
            'tgl_pinjam' => $tgl_pinjam,
            'tgl_kembali' => $tgl_kembali,
        );

        $data['hadir'] = $this->m_data->filter_absensi($id_jurusan, $id_kelas)->result();
        $data['peminjaman'] = $this->m_data->pembaca_terbaik($tgl_pinjam, $tgl_kembali);
        $data['users'] = $this->m_data->get_dataASC('nama_user', 'users')->result();
        $data['jurusan'] = $this->absensi->get('tb_jurusan')->result();
        $data['kelas'] = $this->absensi->get('tb_kelas')->result();

        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('filter/peminjaman', $data);
        $this->load->view('template/footer');
    }
}
