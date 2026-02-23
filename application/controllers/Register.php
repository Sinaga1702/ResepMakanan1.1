<?php
class Register extends CI_Controller{
    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
    }

    public function index()
    {
        $this->load->view('view_register');
    }
    public function process()
    {
        $this->form_validation->set_rules('masukkan_nama', 'masukkan_nama', 'trim|required|min_length[1]|max_length[50]');
        $this->form_validation->set_rules('email', 'email', 'trim|required|min_length[1]|max_length[50]');
        $this->form_validation->set_rules('username', 'username', 'trim|required|min_length[1]|max_length[53]');
        $this->form_validation->set_rules('password', 'password', 'trim|required|min_length[1]|max_length[54]');

        if ($this->form_validation->run() == true) {
            $masukkan_nama = $this->input->post('masukkan_nama');
            $email = $this->input->post('email');
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $this->auth->register($masukkan_nama,$email, $username, $password);
            redirect('home');
            // echo "Register sukses dengan masukkan nama".$masukkan_nama."dan email". $email . " dan username " . $username;
        }
        else{
            echo "Gagal";
        }
    }
}