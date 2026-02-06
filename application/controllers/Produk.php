<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->library('session');
        $this->load->database();
    }

    public function index()
    {
        $data['produk'] = $this->Produk_model->getProduk();
        $data['produk_bisa_dijual'] = $this->Produk_model->getProduk('bisa dijual');
        $data['produk_tidak_dijual'] = $this->Produk_model->getProduk('tidak bisa dijual');

        $this->load->view('produk/index', $data);
    }

    public function create()
    {
        $data['kategori'] = $this->db->get('kategori')->result();
        $data['status'] = $this->db->get('status')->result();

        $this->load->view('produk/create', $data);
    }

    public function store()
    {
        $newId = $this->Produk_model->getLastProdukId() + 1;

        $data = [
            'id_produk'   => $newId,
            'nama_produk' => $this->input->post('nama_produk'),
            'harga'       => $this->input->post('harga'),
            'kategori_id' => $this->input->post('kategori_id'),
            'status_id'   => $this->input->post('status_id')
        ];

        $this->Produk_model->saveProduk($data);

        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan');
        redirect('produk');
    }

    public function edit($id)
    {
        if (!$id) show_404();

        $produkList = $this->Produk_model->getProduk();
        $produk = null;

        foreach ($produkList as $p) {
            if ($p->id_produk == $id) {
                $produk = $p;
                break;
            }
        }

        if (!$produk) show_404();

        $data['kategori'] = $this->db->get('kategori')->result();
        $data['status'] = $this->db->get('status')->result();

        foreach ($data['kategori'] as $k) {
            if ($k->nama_kategori == $produk->nama_kategori) {
                $produk->kategori_id = $k->id_kategori;
            }
        }

        foreach ($data['status'] as $s) {
            if ($s->nama_status == $produk->nama_status) {
                $produk->status_id = $s->id_status;
            }
        }

        $data['produk'] = $produk;

        $this->load->view('produk/edit', $data);
    }

    public function update($id)
    {
        if (!$id) show_404();

        $data = [
            'nama_produk' => $this->input->post('nama_produk'),
            'harga'       => $this->input->post('harga'),
            'kategori_id' => $this->input->post('kategori_id'),
            'status_id'   => $this->input->post('status_id')
        ];

        $this->Produk_model->updateProduk($id, $data);

        $this->session->set_flashdata('success', 'Produk berhasil diupdate');
        redirect('produk');
    }

    public function delete($id)
    {
        if ($id) {
            $this->Produk_model->deleteProduk($id);
            $this->session->set_flashdata('success', 'Produk berhasil dihapus');
        }

        redirect('produk');
    }
}
