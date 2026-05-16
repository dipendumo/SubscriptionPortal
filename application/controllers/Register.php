<?php
class Register extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('RegisterModel');
    }

    public function index(){
        $this->load->view('headar/head');
		$this->load->view('register/register');
		$this->load->view('footer/footer');
    }

    public function save_user(){
        $username = $this->input->post('username');
        $useremail =$this->input->post('email');
        $password = $this->input->post('password');

        $data = array (
            'username'=> $username,
            'email'=> $useremail,
            'password'=> password_hash($password, PASSWORD_DEFAULT)
        );

         $result =$this->RegisterModel->insert_user($data);

        if($result){
            redirect('Login');
        }else{
            echo"all filed requird ";
        }
    }


}
















?>