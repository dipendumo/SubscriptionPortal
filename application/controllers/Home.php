<?php

class Home extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('Loginmodel');

    }

    public function index(){
        $this->load->view('headar/head_after_login');
		$this->load->view('dashbord/dashbord');
		$this->load->view('footer/footer');
    }

}

?>