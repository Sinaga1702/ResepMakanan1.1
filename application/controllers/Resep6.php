<?php

class Resep6 extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
    }

    public function index()
    {
        $this->load->view('template/resep');
        $this->load->view('view_resep6');
        $this->load->view('template/footer');
    }
}