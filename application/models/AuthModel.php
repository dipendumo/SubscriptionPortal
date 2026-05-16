<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]

class AuthModel extends CI_Model {

     public function validate_password ($username,$password){
        $this->db->where('username', $username);
        $this->db->where('password', $password);
        $query = $this->db->get('users');

        return $query->row();
        

     }
}