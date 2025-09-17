<?php
defined('BASEPATH') or exit('No direct script access allowed');
class M_data extends CI_Model
{
    private $absensi; // Variabel untuk menyimpan koneksi database lain

    public function __construct()
    {
        parent::__construct();
        $this->absensi = $this->load->database('absensi', TRUE);
    }

    function filter_absensi($id_jurusan, $id_kelas)
    {
        if ($id_jurusan != 'kosong') {
            $this->absensi->where('id_jurusan', $id_jurusan);
        }

        if ($id_kelas != 'kosong') {
            $this->absensi->where('id_kelas', $id_kelas);
        }

        return $this->absensi->get('tb_siswa');
    }

    function get_data($sort, $table)
    {
        $this->absensi->order_by($sort, 'DESC');
        return $this->absensi->get($table);
    }

    public function viewByJurusan($id_jurusan)
    {
        $this->absensi->where('id_jurusan', $id_jurusan);
        $result = $this->absensi->get('tb_kelas')->result();

        return $result;
    }

    function edit_data($where, $table)
    {
        return $this->absensi->get_where($table, $where);
    }

    function insertGetId($data, $table)
    {
        $this->db->insert($table, $data);
        return $this->db->insert_id(); // return last insert id
    }

    function get_dataASC($sort, $table)
    {
        $this->db->order_by($sort, 'asc');
        return $this->db->get($table);
    }

    function get_dataDESC($sort, $table)
    {
        $this->db->order_by($sort, 'desc');
        return $this->db->get($table);
    }

    function edit_dataDESC($sort, $where, $table)
    {
        $this->db->order_by($sort, 'desc');
        return $this->db->get_where($table, $where);
    }

    function get_dataLimit($sort, $table, $limit)
    {
        $this->db->order_by($sort, 'DESC');
        $this->db->limit($limit);
        return $this->db->get($table);
    }

    function get_dataLimitASC($sort, $table, $limit)
    {
        $this->db->order_by($sort, 'ASC');
        $this->db->limit($limit);
        return $this->db->get($table);
    }

    public function get_top_5_produk()
    {
        $this->db->select('id_buku, COUNT(id_buku) AS jumlah_kemunculan');
        $this->db->from('peminjaman');
        $this->db->group_by('id_buku');
        $this->db->order_by('jumlah_kemunculan', 'DESC');
        $this->db->limit(5);

        // Jalankan query dan ambil hasilnya
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_buku_by_id($id_buku)
    {
        $this->db->where('id_buku', $id_buku);
        $query = $this->db->get('buku_kategori');
        return $query->row_array();
    }

    public function get_buku_by_genre($genre, $id_buku)
    {
        $this->db->order_by('id_buku', 'DESC');
        $this->db->where('id_kategori', $genre);
        $this->db->where('id_buku !=', $id_buku); // Jangan tampilkan buku yang sedang dibuka
        $this->db->limit(4); // Ambil 5 buku terkait dengan genre yang sama
        $query = $this->db->get('buku_kategori');
        return $query->result_array();
    }

    public function buku_peminjaman($where)
    {
        $this->db->from('peminjaman');
        $this->db->join('buku', 'peminjaman.id_buku = buku.id_buku');
        $this->db->where('peminjaman.id_buku', $where);
        $this->db->order_by('id_peminjaman', 'DESC');
        return $this->db->get();
    }

    public function pembaca_terbaik($pinjam_awal = false, $pinjam_akhir = false)
    {
        $this->db->select('id_user, COUNT(id_user) AS jumlah_kemunculan');
        $this->db->from('peminjaman');
        $this->db->group_by('id_user');
        $this->db->order_by('jumlah_kemunculan', 'DESC');

        if ($pinjam_awal != false && $pinjam_akhir != false) {
            $this->db->where('tgl_pinjam >=', $pinjam_awal . ' 00:00:00');
            $this->db->where('tgl_pinjam <=', $pinjam_akhir.' 23:59:00');
        }

        // Jalankan query dan ambil hasilnya
        $query = $this->db->get();
        return $query->result_array();
    }
}
