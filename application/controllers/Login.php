<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('auth');
    }

    public function index()
    {
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('password','Password','required');

        if($this->form_validation->run()==false){
            $this->load->view('view_login');
        } else {
            $user = $this->input->post('email');
            $password = $this->input->post('password');
            $data = $this->auth->ambil_user($user);
            if($data['password'] == $password){
                if($data['status'] == 'user'){
                    redirect('menu');
                } else {
                    redirect('dashboard');
                }
            } else {
                redirect('login');
            }
        }
    } 

    public function process()
    {
        $this->form_validation->set_rules('username','Username','required');
        $this->form_validation->set_rules('email','Email','required');
        $this->form_validation->set_rules('password','Password','required');
        $this->auth->register();
        redirect('home');
    }

    public function logout()
    {
        //$this->session->unset_userdata
        redirect('login');
    }
}


