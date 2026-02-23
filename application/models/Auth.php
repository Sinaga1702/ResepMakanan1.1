<?php

class Auth extends CI_Model
{

    function register()
    {
        $data_user = [

            'email' => $this->input->post('email'),
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'status' => 'user'
        ];
        $this->db->insert('user', $data_user);
    }
    
    function login($email, $password)
    {
        $query = $this->db->get_where('user', array('email' => $email));
        if ($query->num_rows() > 0) {
            $data_user = $query->row();
            if (password_verify($password, $data_user->password)) {
                //$this->session->set_userdata
                return TRUE;
            } else {
                return FALSE;
            }
        } else {
            return FALSE;
        }
    }

    public function ambil_user($user){
        $this->db->where('email',$user);
        $action = $this->db->get('user')->row_array();
        return $action;
    }

    public function ambil_alluser(){
        return $this->db->get('user')->result_array();
    }
    public function deleteUser($id){
        $this->db->where('id_user', $id);
        $aksi = $this->db->delete('user');
        return $aksi;
    }
}