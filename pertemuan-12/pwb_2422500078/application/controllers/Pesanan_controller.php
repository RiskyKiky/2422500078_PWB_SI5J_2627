<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            die;
        }
    }

    public function index()
    {
        // ambil id pelanggan dari session
        $id_pelanggan = $this->session->userdata('id');
        // cek apakah ada pesanan yang sudah dibuat oleh pelanggan tersebut
        $pesanan = $this->pesanan_model->get_by_pelanggan($id_pelanggan);
        if (!$pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-info">Anda belum memiliki pesanan.</div>');
            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];
        foreach ($pesanan as $item) {
            $id_pesanan = $item['id_pesanan'];
            $pesanan_produk = $this->pesanan_produk_model->get_by_id_pesanan($id_pesanan);
            $produk_data = [];
            foreach ($pesanan_produk as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['id_produk']);
                if ($produk) {
                    // ambil gambar produk
                    $gambar_produk = $this->produk_gambar_model->get_by_id_produk($produk_item['id_produk']);
                    $produk_item['harga'] = $produk['harga'];
                    $produk_item['nama_produk'] = $produk['nama'];
                    $produk_item['gambar'] = !empty($gambar_produk) ? base_url('uploads/produk/' . $gambar_produk[0]['nama_gambar']) : null;
                    $produk_data[] = $produk_item;
                }
            }
            $item['produk'] = $produk_data;
            $data['pesanan'][] = $item;
        }
        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah_pesanan()
    {
        $id_pelanggan = $this->session->userdata('id');
        $id_keranjang = $this->input->post('id_keranjang');
        // cek apakah ada id keranjang di table keranjang dan apakah id keranjang tersebut milik pelanggan yang login
        $keranjang = $this->keranjang_model->getKeranjangByIdAndPelanggan($id_keranjang, $id_pelanggan);
        if (!$keranjang) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Keranjang tidak ditemukan.</div>');
            redirect('keranjang');
            return;
            }
        // jika ada, ambil semau data keranjang produk berdasarkan id keranjang
        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($id_keranjang);
        // input data pesanan
        $data_pesanan = [
            'id_pelanggan' => $id_pelanggan,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan' => $keranjang['total'],
        ];

        $id_pesanan = $this->pesanan_model->tambah($data_pesanan);
        if (!$id_pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menambahkan pesanan.</div>');
            redirect('keranjang');
            return;
        }

        // data produk disini isinya id_pesanan, id_produk dan jumlah.
        // $data_produk = [];
        foreach ($keranjang_produk as $item) {
            $data_produk = [
                'id_pesanan' => $id_pesanan,
                'id_produk' => $item['id_produk'],
                'jumlah' => $item['jumlah'],
            ];
            // update stok produk
            $produk = $this->produk_model->get_by_id($item['id_produk']);
            if ($produk) {
                $stok_baru = $produk['stok'] - $item['jumlah'];
                if ($stok_baru < 0) {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">Stok produk tidak cukup.</div>');
                    redirect('keranjang');
                    return;
                }
                $this->produk_model->ubah(['stok' => $stok_baru], $item['id_produk']);
            }
            // input data pesanan produk
            $this->pesanan_produk_model->tambah($data_produk);
        }

        // hapus keranjang
        $this->keranjang_model->hapus($id_keranjang);
        // hapus juga keranjang produk
        $this->keranjang_produk_model->hapus_by_keranjang($id_keranjang);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan berhasil dibuat.</div>');
        redirect('pesanan');
    }
}