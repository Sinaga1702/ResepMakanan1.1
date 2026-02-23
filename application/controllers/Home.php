<?php

class Home extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
    }

    public function index()
    {
        $this->load->view('template/header');
        $this->load->view('view_home');
        $this->load->view('template/footer');
    }
}
