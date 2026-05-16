<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]

class Loginmodel extends CI_Model{

    public function check_login($username){
     
        return $this->db->where('username',$username)->get('users')->row();
    }

}


?>