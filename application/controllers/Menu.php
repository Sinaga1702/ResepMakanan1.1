<?php

class Menu extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
    }

    public function index()
    {
        $data['menu_resep'] = $this->menu_model->get_menu();
        $data['kategori'] =  $this->menu_model->getAll_kategori();
        $data['rekomendasi'] = $this->menu_model->get_rekomendasi();
        $this->load->view('template/header2');
        $this->load->view('view_menu',$data);
        $this->load->view('template/footer');
    }

    public function resep($id){
        $data['menu_resep'] = $this->menu_model->get($id);
        $this->load->view('template/resep');
        $this->load->view('view_panggang', $data);
        $this->load->view('template/footer');
    }
}
