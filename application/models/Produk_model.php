<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    public function getKategoriId($nama)
    {
        $row = $this->db
            ->get_where('kategori', ['nama_kategori' => $nama])
            ->row();

        if ($row) {
            return $row->id_kategori;
        }

        $this->db->insert('kategori', [
            'nama_kategori' => $nama
        ]);

        return $this->db->insert_id();
    }

    public function getStatusId($nama)
    {
        $row = $this->db
            ->get_where('status', ['nama_status' => $nama])
            ->row();

        if ($row) {
            return $row->id_status;
        }

        $this->db->insert('status', [
            'nama_status' => $nama
        ]);

        return $this->db->insert_id();
    }

    public function saveProduk($data)
    {
        $exists = $this->db
            ->get_where('produk', ['id_produk' => $data['id_produk']])
            ->row();

        if ($exists) {
            return $this->db
                ->where('id_produk', $data['id_produk'])
                ->update('produk', $data);
        }

        return $this->db->insert('produk', $data);
    }

    public function getProduk($status = null)
    {
        $this->db->select('
            p.id_produk,
            p.nama_produk,
            p.harga,
            k.nama_kategori,
            s.nama_status
        ');
        $this->db->from('produk p');
        $this->db->join('kategori k', 'k.id_kategori = p.kategori_id');
        $this->db->join('status s', 's.id_status = p.status_id');

        if ($status) {
            $this->db->where('s.nama_status', $status);
        }

        return $this->db
            ->order_by('p.nama_produk', 'ASC')
            ->get()
            ->result();
    }

    public function updateProduk($id, $data)
    {
        return $this->db
            ->where('id_produk', $id)
            ->update('produk', $data);
    }

    public function deleteProduk($id)
    {
        return $this->db
            ->where('id_produk', $id)
            ->delete('produk');
    }

    public function getLastProdukId()
    {
        $this->db->select_max('id_produk');
        $row = $this->db->get('produk')->row();

        return $row->id_produk ?? 0;
    }

    public function truncateProduk()
    {
        return $this->db->truncate('produk');
    }
}
