<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Keranjang_produk_model extends CI_Model
{
    private $_table = "keranjang_produk";

    // Ambil semua data keranjang_produk
    public function get_all()
    {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function get_by_produk_keranjang($id_keranjang, $id_produk)
    {
        return $this->db->get_where('keranjang_produk', [
            'id_keranjang' => $id_keranjang,
            'id_produk' => $id_produk
        ])->row_array();
    }

    // Tambah data keranjang_produk
    public function tambah($data)
    {
        $this->db->insert($this->_table, $data);
        return ($this->db->affected_rows() != 1) ? false : true;
    }
    // Ambil data berdasarkan id_keranjang_produk
    public function get_by_id($id)
    {
        $this->db->where('id_keranjang_produk', $id);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    // Ambil data berdasarkan id_keranjang
    public function get_by_keranjang($id_keranjang)
    {
        $this->db->where('id_keranjang', $id_keranjang);
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    // Update data keranjang_produk
    public function ubah($data, $id_keranjang_produk)
    {
        $this->db->where('id_keranjang_produk', $id_keranjang_produk);
        $this->db->update($this->_table, $data);

        return ($this->db->affected_rows() != 1) ? false : true;
    }

    // Hapus semua produk dalam satu keranjang (dipakai setelah checkout)
    public function hapus_by_keranjang($id_keranjang)
    {
        $this->db->delete($this->_table, array('id_keranjang' => $id_keranjang));
        return $this->db->affected_rows() > 0;
    }

    // Hapus data keranjang_produk
    public function hapus($id)
    {
        $this->db->delete($this->_table, array('id_keranjang_produk' => $id));
        return ($this->db->affected_rows() != 1) ? false : true;
    }
}