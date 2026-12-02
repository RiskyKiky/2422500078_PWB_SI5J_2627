<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{
    private $_table = "pesanan";

    // Menampilkan semua pesanan
    public function get_all()
    {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    // Mengambil detail pesanan berdasarkan id_pesanan
    public function get_by_id($id_pesanan)
    {
        $this->db->where('id_pesanan', $id_pesanan);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    // Mengambil semua pesanan berdasarkan id_pelanggan
    public function get_by_pelanggan($id_pelanggan)
    {
        $this->db->where('id_pelanggan', $id_pelanggan);
        $this->db->order_by('id_pesanan', 'DESC');
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    // tambah pesanan
    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        if ($this->db->affected_rows() == 1) {
            return $this->db->insert_id();
        }
        return false;
    }
}