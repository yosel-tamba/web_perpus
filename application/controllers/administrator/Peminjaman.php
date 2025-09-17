<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Peminjaman extends CI_Controller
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
            'judul' => "Data Peminjaman Buku"
        ];
        $data['peminjaman'] = $this->m_crud->get_data('id_peminjaman', 'peminjaman')->result();
        $data['books'] = $this->m_data->get_dataASC('judul', 'buku')->result();
        $data['users'] = $this->m_data->get_dataASC('nama_user', 'users')->result();
        // var_dump($data['buku']);die;
        $this->load->view('template/sidebar', $data);
        $this->load->view('template/header');
        $this->load->view('peminjaman/index', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        // rules for form validation
        $this->form_validation->set_rules('id_buku', 'Buku', 'required');
        $this->form_validation->set_rules('id_user', 'Peminjam', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $id_buku = $this->input->post('id_buku');
            $id_user = $this->input->post('id_user');

            $where_buku = [
                'id_user' => $id_user,
            ];
            $kuota_terpakai = $this->m_crud->edit_data($where_buku, 'peminjaman')->num_rows();
            $cek_kuota = 10 - $kuota_terpakai;
            if ($cek_kuota > 0) {
                $where_user = [
                    'id_buku' => $id_buku,
                    'id_user' => $id_user,
                    'status' => 'dipinjamkan'
                ];
                $cek_user = $this->m_crud->edit_data($where_user, 'peminjaman')->num_rows();
                if ($cek_user == 0) {
                    $where_buku = [
                        'id_buku' => $id_buku,
                    ];
                    $terpinjam = $this->m_crud->edit_data($where_buku, 'peminjaman')->num_rows();
                    $buku = $this->m_crud->edit_data($where_buku, 'buku')->row();
                    $cek_stok = $buku->stok - $terpinjam;
                    if ($cek_stok > 0) {
                        $data = [
                            'id_buku' => $id_buku,
                            'id_user' => $id_user,
                            'status' => 'dipinjamkan',
                            'tgl_pinjam' => $tgl_pinjam = date('Y-m-d H:i:s'),
                            'tgl_kembali' => date('Y-m-d H:i:s', strtotime($tgl_pinjam . ' +7 day'))
                        ];
                        $this->m_crud->insert_data($data, 'peminjaman');
                        $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
                    } else {
                        $this->session->set_flashdata('failed', 'Stok buku ini habis.');
                    }
                } else {
                    $this->session->set_flashdata('failed', 'Peminjam ini sedang meminjam buku tersebut.');
                }
            } else {
                $this->session->set_flashdata('failed', 'Kuota Peminjam sudah habis.');
            }
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/peminjaman');
    }

    public function aksi_ubah()
    {
        // rules for form validation
        $this->form_validation->set_rules('id_buku', 'Buku', 'required');
        $this->form_validation->set_rules('id_user', 'Peminjam', 'required');

        // jika validasi form gagal
        if ($this->form_validation->run() != false) {
            $id_buku = $this->input->post('id_buku');
            $id_user = $this->input->post('id_user');
            $id_peminjaman = $this->input->post('id_peminjaman');

            $where = [
                'id_peminjaman' => $id_peminjaman
            ];

            $data = [
                'id_buku' => $id_buku,
                'id_user' => $id_user,
            ];

            $this->m_crud->update_data($where, $data, 'peminjaman');
            $this->session->set_flashdata('success', 'Data berhasil diubah.');
        } else {
            $this->session->set_flashdata('failed', validation_errors());
        }
        redirect(base_url() . 'administrator/peminjaman');
    }

    public function hapus($id_peminjaman)
    {
        $where = array(
            'id_peminjaman' => $id_peminjaman
        );

        $this->m_crud->delete_data($where, 'peminjaman');
        $this->session->set_flashdata('success', 'Data berhasil dihapus.');
        redirect(base_url() . 'administrator/peminjaman');
    }
}
