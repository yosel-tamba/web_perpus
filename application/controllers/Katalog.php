<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Katalog extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('m_crud');
        $this->load->model('m_data');

        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $data = [
            'judul' => "Katalog"
        ];

        $data['buku'] = $this->m_data->get_dataDESC('tgl_add', 'buku')->result();
        $data['kategori'] = $this->m_data->get_dataASC('nama_kategori', 'kategori')->result();
        $data['top_score'] = $this->m_data->get_dataLimit('skor_total', 'buku', '5')->result();
        $data['most_popular'] = $this->m_data->get_top_5_produk();

        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/katalog/index', $data);
        $this->load->view('template_P/footer');
    }

    public function kategori($id)
    {
        $where = array(
            'id_kategori' => $id,
        );
        $kategori_chose = $this->m_crud->edit_data($where, 'kategori')->row();
        $data = [
            'judul' => "Data Buku",
            'kategori_chose' => $kategori_chose->nama_kategori
        ];

        $data['buku_kategori'] = $this->m_crud->edit_data($where, 'buku_kategori')->result();
        $data['kategori'] = $this->m_data->get_dataASC('nama_kategori', 'kategori')->result();
        $data['top_score'] = $this->m_data->get_dataLimit('skor_total', 'buku', '5')->result();
        $data['most_popular'] = $this->m_data->get_top_5_produk();
        $this->load->view('template_P/header', $data);
        $this->load->view('pengunjung/katalog/kategori', $data);
        $this->load->view('template_P/footer');
    }

    public function buku($id)
    {
        $where = array(
            'id_buku' => $id,
        );

        $cek_buku = $this->m_crud->edit_data($where, 'buku')->num_rows();
        if ($cek_buku > 0) {

            $data = array(
                'judul' => "Data Buku"
            );

            $data['buku'] = $this->m_crud->edit_data($where, 'buku')->result();
            $data['buku_kategori'] = $this->m_crud->edit_data($where, 'buku_kategori')->result();
            $data['kategori'] = $this->m_data->get_dataASC('nama_kategori', 'kategori')->result();
            $data['tanggapan'] = $this->m_data->edit_dataDESC('id_tanggapan', $where, 'tanggapan')->result();
            $data['total_tanggapan'] = $this->m_crud->edit_data($where, 'tanggapan')->num_rows();

            // buku terkait
            $data['buku_sedang_dibuka'] = $this->m_data->get_buku_by_id($id);
            $genre = $data['buku_sedang_dibuka']['id_kategori'];
            $data['buku_terkait'] = $this->m_data->get_buku_by_genre($genre, $id);

            // tanggapan user
            $where_tanggapan = array(
                'id_buku' => $id,
                'id_pengguna' => $this->session->userdata('id')
            );
            $data['cek_tanggapan_user'] = $this->m_crud->edit_data($where_tanggapan, 'tanggapan')->row();

            // top buku
            $data['top_score'] = $this->m_data->get_dataLimit('skor_total', 'buku', '5')->result();
            $data['most_popular'] = $this->m_data->get_top_5_produk();
            $this->load->view('template_P/header', $data);
            $this->load->view('pengunjung/katalog/detail', $data);
            $this->load->view('template_P/footer');
        } else {
            $this->session->set_flashdata('failed', 'Buku tidak ditemukan!');
            redirect(base_url('katalog'));
        }
    }

    public function aksi_pinjam($id)
    {
        // cek login
        if ($this->session->userdata('status') == "telah_login") {
            // cek kuota peminjam buku
            $where_peminjaman = array(
                'status' => 'dipinjamkan',
                'id_user' => $this->session->userdata('id')
            );
            $cek_kuota = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows();

            if ($cek_kuota < 10) {
                // cek apakah sudah dipinjam
                $where_peminjaman = array(
                    'status' => 'dipinjamkan',
                    'id_buku' => $id,
                    'id_user' => $this->session->userdata('id')
                );
                $cek_peminjaman = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows();

                if ($cek_peminjaman == 0) {
                    // cek apakah stok masih ada
                    $where_buku = array(
                        'id_buku' => $id
                    );
                    $cek_buku = $this->m_crud->edit_data($where_buku, 'buku')->row();

                    $where_peminjaman = array(
                        'status' => 'dipinjamkan',
                        'id_buku' => $id
                    );
                    $cek_sisa_buku = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows();

                    if ($cek_buku->stok - $cek_sisa_buku > 0) {
                        $data = [
                            'id_buku' => $id,
                            'id_user' => $this->session->userdata('id'),
                            'tgl_pinjam' => $tgl_pinjam = date('Y-m-d H:i:s'),
                            'tgl_kembali' => date('Y-m-d H:i:s', strtotime($tgl_pinjam . ' +10 day'))
                        ];
                        $this->m_crud->insert_data($data, 'peminjaman');
                        $this->session->set_flashdata('success', 'Buku berhasil di pinjam, silahkan cek di rak buku.');
                    } else {
                        $this->session->set_flashdata('failed', 'Buku sudah habis terpinjam!');
                    }
                } else {
                    $this->session->set_flashdata('failed', 'Anda sudah meminjam buku ini!');
                }
            } else {
                $this->session->set_flashdata('failed', 'Anda sudah menggunakan seluruh kuota meminjam buku anda!');
            }
            redirect($_SERVER['HTTP_REFERER']);
        } else {
            $this->session->set_flashdata('failed', 'Anda Harus Login Terlebih Dahulu!');
            redirect(base_url('login'));
        }
    }

    public function aksi_kembalikan($id)
    {
        $where = array(
            'id_buku' => $id,
            'id_user' => $this->session->userdata('id')
        );

        $data = [
            'status' => 'dikembalikan'
        ];

        $this->m_crud->update_data($where, $data, 'peminjaman');
        $this->session->set_flashdata('success', 'Buku berhasil dikembalikan.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function aksi_tanggapan($id)
    {
        // tambah tanggapan
        $skor = $this->input->post('skor');
        $komentar = $this->input->post('komentar');

        $data = [
            'id_buku' => $id,
            'id_pengguna' => $this->session->userdata('id'),
            'skor' => $skor,
            'komentar' => $komentar,
            'tgl' => date('Y-m-d H:i:s')
        ];
        $this->m_crud->insert_data($data, 'tanggapan');

        // update total skor
        $where_buku = array(
            'id_buku' => $id
        );

        $cek_buku = $this->m_crud->edit_data($where_buku, 'tanggapan')->result();
        $banyak_tanggapan = $this->m_crud->edit_data($where_buku, 'tanggapan')->num_rows();
        $skor = 0;
        foreach ($cek_buku as $row) {
            $skor += $row->skor;
        }

        $skor_total = $skor / $banyak_tanggapan;

        $where = array(
            'id_buku' => $id
        );

        $data = [
            'skor_total' => number_format($skor_total, 1)
        ];

        $this->m_crud->update_data($where, $data, 'buku');
        $this->session->set_flashdata('success', 'Komentar berhasil ditambahkan.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function ubah_tanggapan($id)
    {
        // ubah  tanggapan
        $skor = $this->input->post('skor');
        $komentar = $this->input->post('komentar');

        $data = [
            'skor' => $skor,
            'komentar' => $komentar
        ];

        $where = array(
            'id_buku' => $id,
            'id_pengguna' => $this->session->userdata('id')
        );
        $this->m_crud->update_data($where, $data, 'tanggapan');

        // update total skor
        $where_buku = array(
            'id_buku' => $id
        );

        $cek_buku = $this->m_crud->edit_data($where_buku, 'tanggapan')->result();
        $banyak_tanggapan = $this->m_crud->edit_data($where_buku, 'tanggapan')->num_rows();
        $skor = 0;
        foreach ($cek_buku as $row) {
            $skor += $row->skor;
        }

        $skor_total = $skor / $banyak_tanggapan;

        $where = array(
            'id_buku' => $id
        );

        $data = [
            'skor_total' => number_format($skor_total, 1)
        ];

        $this->m_crud->update_data($where, $data, 'buku');
        $this->session->set_flashdata('success', 'Komentar berhasil diperbarui.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function baca($id_buku)
    {
        $where = [
            'id_buku' => $id_buku
        ];
        $cek_buku = $this->m_crud->edit_data($where, 'buku')->num_rows();

        if ($cek_buku > 0) {
            $where = [
                'id_buku' => $id_buku,
                'id_user' => $this->session->userdata('id'),
                'status' => 'dipinjamkan'
            ];

            $cek_peminjam = $this->m_crud->edit_data($where, 'peminjaman')->num_rows();
            if ($cek_peminjam > 0) {
                $where = [
                    'id_buku' => $id_buku
                ];

                $data = [
                    'judul' => "Buku",
                    'book' => $this->m_crud->edit_data($where, 'buku')->row()
                ];

                $this->load->view('pengunjung/katalog/buku', $data);
            } else {
                $this->session->set_flashdata('failed', 'Anda belum meminjam buku ini!');
                redirect(base_url('katalog'));
            }
        } else {
            $this->session->set_flashdata('failed', 'Buku tidak ditemukan!');
            redirect(base_url('katalog'));
        }
    }
}
