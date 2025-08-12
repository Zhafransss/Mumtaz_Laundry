<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Seeder extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Load database
    }

    public function users() {
        // Data yang akan di-seed
        $data = [
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'scope' => 'admin'
            ],
            [
                'name' => 'Karyawan',
                'username' => 'karyawan',
                'password' => password_hash('karyawan123', PASSWORD_DEFAULT),
                'scope' => 'karyawan'
            ]
        ];

        // Insert data ke tabel users
        foreach ($data as $user) {
            $this->db->insert('users', $user);
        }

        echo "Seeder berhasil dijalankan!";

        //cara jalankan seeder
        //ketik http://localhost/Magang/laundry/seeder/users
    }
}