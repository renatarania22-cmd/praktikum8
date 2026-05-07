<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crudjs extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
    }

    public function index()
    {
        $data['title'] = 'CRUD with JavaScript';
        $data['base_url'] = base_url();
        $this->load->view('crudjs/index', $data);
    }
}
