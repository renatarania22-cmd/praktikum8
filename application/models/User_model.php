<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    private $table = 'users';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Ambil user berdasarkan email
     */
    public function get_by_email($email)
    {
        $this->db->where('email', $email);
        return $this->db->get($this->table)->row();
    }

    /**
     * Cek apakah email sudah terdaftar
     */
    public function email_exists($email)
    {
        $this->db->where('email', $email);
        return $this->db->get($this->table)->num_rows() > 0;
    }

    /**
     * Insert user baru (Register)
     */
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
}
