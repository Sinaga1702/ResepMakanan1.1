<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index(){

        // $data['user'] = $this-> Auth->login();
        // $data['menu_resep'] = $this-> menu_model->ambil_menu_resep();
        // $data['kategori'] = $this-> menu_model->ambil_kategori();



        $this->load->view('admin/dashboard');
        $this->load->view('templates/header');
        $this->load->view('templates/footer');
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
    }
}