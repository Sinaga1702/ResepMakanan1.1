<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Datamaster extends CI_Controller {
    public function __construct(){
        parent::__construct();
        $this->load->model('auth');
    }

    public function index(){
        $data['user'] = $this->auth->ambil_alluser();
        $this->load->view('templates/header');
        $this->load->view('templates/topbar');
        $this->load->view('templates/sidebar');
        $this->load->view('admin/user', $data);
        $this->load->view('templates/footer');
    }

    public function delete_user($id){
        $this->auth->deleteUser($id);
        redirect('Datamaster');
    }

    // Menu
    public function menu(){
        $data['menu_resep'] = $this->menu_model->getAll();
        $data['kategori'] = $this->menu_model->getAll_kategori();
        $this->form_validation->set_rules('nama','Nama','required');
        $this->form_validation->set_rules('gambar','Gambar','required');
        $this->form_validation->set_rules('url','Url','required');
        $this->form_validation->set_rules('kategori','Kategori','required');

        if($this->form_validation->run()==false){
            $this->load->view('templates/header');
            $this->load->view('templates/topbar');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/menu_resep',$data);
            $this->load->view('templates/footer');
        } else {
            $this->menu_model->add();
            redirect('datamaster/menu');
        }
    }

    public function update_menu(){
        $this->form_validation->set_rules('nama','Nama','required');
        $this->form_validation->set_rules('gambar','Gambar','required');
        $this->form_validation->set_rules('url','Url','required');
        $this->form_validation->set_rules('id','id','required');
        $this->menu_model->update_menu();
        redirect('Datamaster/menu');
    }

    public function delete_menu($id){
        $this->menu_model->delete($id);
        redirect('Datamaster/menu');
    }

    //Kategori
    public function kategori(){
        $data['kategori'] = $this->menu_model->getAll_kategori();
        $this->form_validation->set_rules('nama','Nama','required');
        $this->form_validation->set_rules('gambar','Gambar','required');
        $this->form_validation->set_rules('url','Url','required');

        if($this->form_validation->run()==false){
            $this->load->view('templates/header');
            $this->load->view('templates/topbar');
            $this->load->view('templates/sidebar');
            $this->load->view('admin/kategori',$data);
            $this->load->view('templates/footer');
        } else {
            $this->menu_model->acc();
            redirect('datamaster/kategori');
        }
    }
    public function update_kategori(){
        $this->form_validation->set_rules('nama','Nama','required');
        $this->form_validation->set_rules('gambar','Gambar','required');
        $this->form_validation->set_rules('url','Url','required');
        $this->form_validation->set_rules('id','id','required');
        $this->menu_model->update_kategori();
        redirect('Datamaster/kategori');
    }


    public function delete_kategori($id){
        $this->menu_model->hapus($id);
        redirect('Datamaster/kategori');
    }
}