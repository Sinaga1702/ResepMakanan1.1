<?php

class Resep8 extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
    }

    public function index()
    {
        $this->load->view('template/resep');
        $this->load->view('view_resep8');
        $this->load->view('template/footer');
    }
}