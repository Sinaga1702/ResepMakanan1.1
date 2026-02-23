<?php

class Resep extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
        $this->load->model('menu_model');
    }

    public function index()
    {
        
        $this->load->view('template/resep');
        $this->load->view('view_resep1');
        $this->load->view('template/footer');
    }
}