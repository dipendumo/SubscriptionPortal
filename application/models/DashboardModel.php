<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#[\AllowDynamicProperties]

class DashboardModel extends CI_Model {
    public function get_user_details($user_id) {
        return $this->db->where('id', $user_id)->get('users')->row();
    }

    public function get_subscription_details($user_id) {
        return $this->db->where('user_id', $user_id)->get('subscriptions')->row();
    }

   
}
