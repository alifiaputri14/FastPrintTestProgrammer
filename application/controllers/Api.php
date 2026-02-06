<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        date_default_timezone_set('Asia/Jakarta');

        $this->load->library('session');
        $this->load->database();
        $this->load->model('Produk_model');
    }

    private function generatePassword()
    {
        return md5('bisacoding-' . date('d-m-y'));
    }

    private function requestApi($username, $password)
    {
        $url = 'https://recruitment.fastprint.co.id/tes/api_tes_programmer';

        $payload = [
            'username' => $username,
            'password' => $password
        ];

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_HEADER => true,
            CURLOPT_COOKIEJAR => FCPATH . 'cookies.txt',
            CURLOPT_COOKIEFILE => FCPATH . 'cookies.txt',
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $body = substr($response, $headerSize);
        return json_decode($body, true);
    }

    private function fetchUsername()
    {
        $url = 'https://recruitment.fastprint.co.id/tes/api_tes_programmer';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        if (preg_match('/tesprogrammer[a-zA-Z0-9]+/', $response, $match)) {
            return $match[0];
        }

        return null;
    }

    public function syncProduk()
    {
        $password = $this->generatePassword();
        $username = $this->session->userdata('fastprint_username');
        $response = null;

        if (!$username) {
            $username = $this->fetchUsername();
        }

        if (!$username) {
            for ($i = 0; $i <= 24; $i++) {
                $suffix = str_pad($i, 2, '0', STR_PAD_LEFT);
                $username = 'tesprogrammer' . date('dmy') . 'C' . $suffix;

                $response = $this->requestApi($username, $password);

                if (isset($response['error']) && $response['error'] == 0) {
                    $this->session->set_userdata('fastprint_username', $username);
                    break;
                }
            }
        } else {
            $response = $this->requestApi($username, $password);
        }

        if (!isset($response['error']) || $response['error'] != 0) {
            echo 'Gagal mengambil data dari API';
            return;
        }

        if (empty($response['data'])) {
            echo 'Data produk kosong';
            return;
        }

        $this->db->trans_start();

        foreach ($response['data'] as $item) {
            $kategoriId = $this->Produk_model->getKategoriId($item['kategori']);
            $statusId   = $this->Produk_model->getStatusId($item['status']);

            $data = [
                'id_produk'   => $item['id_produk'],
                'nama_produk' => $item['nama_produk'],
                'harga'       => $item['harga'],
                'kategori_id' => $kategoriId,
                'status_id'   => $statusId
            ];

            $this->Produk_model->saveProduk($data);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            echo 'Gagal menyimpan data ke database';
            return;
        }

        echo 'Sinkronisasi data produk berhasil';
    }
}
