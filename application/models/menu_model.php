<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class menu_model extends CI_Model {
    public function getAll(){
        $this->db->select('*');
        $this->db->from('menu_resep');
        $this->db->join('kategori', 'menu_resep.id_kategori = kategori.id_kategori', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get($id){
        $this->db->select('*');
        $this->db->from('kategori');
        $this->db->join('menu_resep', 'kategori.id_kategori = menu_resep.id_kategori');
        $this->db->where('kategori.id_kategori', $id);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_menu(){
        return $this->db->get('menu_resep')->result_array();
    }

    public function get_rekomendasi(){
        $this->db->limit(4);
        return $this->db->get('menu_resep')->result_array();
    }

    public function add(){
        $data = [
            'nama_menu' => $this->input->post('nama'),
            'gambar' => $this->input->post('gambar'),
            'menu_url' => $this->input->post('url'),
            'id_kategori' => $this->input->post('kategori')
        ];

        $this->db->insert('menu_resep', $data);
    }

    public function update_menu(){
        $this->db->where('id_menu', $this->input->post('id'));
        $data = [
            'nama_menu' => $this->input->post('nama'),
            'gambar' => $this->input->post('gambar'),
            'menu_url' => $this->input->post('url')
        ];
        $this->db->update('menu_resep', $data);
    }

    public function delete($id){
        $this->db->where('id_menu', $id);
        $aksi = $this->db->delete('menu_resep');
        return $aksi;
    }
// kategori
    public function acc(){
        $data = [
            'nama' => $this->input->post('nama'),
            'gambar' => $this->input->post('gambar'),
            'kategori_url' => $this->input->post('url')
        ];

        $this->db->insert('kategori', $data);
    }

    public function update_kategori(){
        $this->db->where('id_kategori', $this->input->post('id'));
        $data = [
            'nama' => $this->input->post('nama'),
            'gambar' => $this->input->post('gambar'),
            'kategori_url' => $this->input->post('url')
        ];
        $this->db->update('kategori', $data);
    }

    public function hapus($id){
        $this->db->where('id_kategori', $id);
        $aksi = $this->db->delete('kategori');
        return $aksi;
    }

    public function getAll_kategori(){
        return $this->db->get('kategori')->result_array();
    }
    // akhir kategori


    // public function acc(){
    //     $data = [
    //         'gambar' => $this->input->post('gambar'),
    //         'deskripsi' => $this->input->post('deskripsi'),
    //         'lokasi' => $this->input->post('nama')
    //     ];

    //     $this->db->insert('tb_destinasi', $data);
    // }

    // public function ubah(){
    //     $this->db->where('id_destinasi', $this->input->post('id'));
    //     $data = [
    //         'gambar' => $this->input->post('gambar'),
    //         'deskripsi' => $this->input->post('deskripsi'),
    //         'lokasi' => $this->input->post('nama')
    //     ];
    //     $this->db->update('tb_destinasi', $data);
    // }

    // public function hapus($id){
    //     $this->db->where('id_destinasi', $id);
    //     $aksi = $this->db->delete('tb_destinasi');
    //     return $aksi;
    // }

    // public function desti(){
    //     return $this->db->get('tb_destinasi')->result_array();
    // }

    // public function tambah_artikel(){
    //     $data = [
    //         'sub_judul' => $this->input->post('sub'),
    //         'artikel1' => $this->input->post('artikel1'),
    //         'artikel2' => $this->input->post('artikel2'),
    //         'gambar' => $this->input->post('gambar'),
    //         'alamat' => $this->input->post('alamat'),
    //         'id_destinasi' => $this->input->post('id_destinasi')
    //     ];

    //     $this->db->insert('tb_artikel', $data);
    // }
    // public function artikel(){
    //     return $this->db->get('tb_artikel')->result_array();
    // }
}