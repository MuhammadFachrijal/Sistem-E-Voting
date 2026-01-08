<?php

namespace App\Controllers;

use App\Models\VoteModel; // Pastikan baris ini ada!

class Voting extends BaseController
{
    private $keyPath;
    // Sesuaikan path ini dengan komputer kamu
    private $opensslConfig = "C:/xampp/php/extras/ssl/openssl.cnf"; 

    public function __construct()
    {
        // Setup Folder Kunci
        $this->keyPath = WRITEPATH . 'uploads/';
        if (!is_dir($this->keyPath)) {
            mkdir($this->keyPath, 0777, true);
        }

        // Generate Key jika belum ada
        if (!file_exists($this->keyPath . 'private.key')) {
            $this->generateKeys();
        }
    }

    private function generateKeys()
    {
        $config = [
            "digest_alg" => "sha256",
            "private_key_bits" => 2048,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
            "config" => $this->opensslConfig,
        ];

        $res = openssl_pkey_new($config);
        
        if (!$res) {
            die("Error OpenSSL Key Gen: " . openssl_error_string()); 
        }

        openssl_pkey_export($res, $privateKey, null, $config);
        file_put_contents($this->keyPath . 'private.key', $privateKey);

        $publicKeyDetails = openssl_pkey_get_details($res);
        $publicKey = $publicKeyDetails['key'];
        file_put_contents($this->keyPath . 'public.key', $publicKey);
    }

    public function index()
    {
        return view('voting_home');
    }

    // --- PROSES SUBMIT ---
    public function submit()
    {
        $pilihan = $this->request->getPost('kandidat');

        if (!$pilihan) {
            return redirect()->to('/')->with('error', 'Pilih kandidat dulu!');
        }

        // 1. Enkripsi
        $publicKey = file_get_contents($this->keyPath . 'public.key');
        if (!$publicKey) die("Public Key tidak ditemukan/kosong");

        $encryptSuccess = openssl_public_encrypt($pilihan, $encryptedData, $publicKey);
        
        if (!$encryptSuccess) {
            die("Gagal Enkripsi: " . openssl_error_string());
        }

        $base64Cipher = base64_encode($encryptedData);

        // 2. Simpan ke Database
        $voteModel = new VoteModel();
        
        try {
            $voteModel->insert([
                'ciphertext' => $base64Cipher
            ]);
        } catch (\Exception $e) {
            die("Gagal Simpan Database: " . $e->getMessage());
        }

        // 3. Tampilkan Sukses
        return view('vote_success', [
            'pilihan_awal' => $pilihan, // Hanya untuk demo
            'ciphertext' => $base64Cipher
        ]);
    }

    // --- HALAMAN ADMIN ---
    public function admin()
    {
        $voteModel = new VoteModel();
        $allVotes = $voteModel->findAll(); // Ambil data dari DB

        $stats = [];
        $raw_votes_mapped = [];
        
        $privateKey = file_get_contents($this->keyPath . 'private.key');

        foreach ($allVotes as $row) {
            $cipherString = $row['ciphertext'];
            
            // Dekripsi untuk hitung statistik
            $binaryCipher = base64_decode($cipherString);
            if (openssl_private_decrypt($binaryCipher, $decryptedData, $privateKey)) {
                if (isset($stats[$decryptedData])) {
                    $stats[$decryptedData]++;
                } else {
                    $stats[$decryptedData] = 1;
                }
            }

            // Siapkan data untuk View (Mapping nama kolom)
            $raw_votes_mapped[] = [
                'id' => $row['id'],
                'ciphertext' => $cipherString,
                // Pastikan view tidak error jika kolom waktu beda nama
                'waktu_vote' => $row['created_at'] ?? $row['waktu_vote'] ?? date('Y-m-d H:i:s') 
            ];
        }

        return view('admin_dashboard', [
            'stats' => $stats,
            'raw_votes' => $raw_votes_mapped
        ]);
    }
}