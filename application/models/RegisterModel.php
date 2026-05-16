<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]

class RegisterModel extends CI_Model {

    public function insert_user($data){
      return $this->db->insert('users',$data);

    }
}


?>