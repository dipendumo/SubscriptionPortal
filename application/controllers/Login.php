<?php 
class Login extends CI_Controller{

    public function __construct(){
        parent::__construct();
        $this->load->model('Loginmodel');

    }
    public function index()
	{
		$this->load->view('headar/head');
		$this->load->view('Auth/login');
		$this->load->view('footer/footer');
		
		
	}
    public function login_user(){
        $username =trim($this->input->post('username'));
        $password = trim($this->input->post('password'));

        if(empty($username)|| empty($password)){
            $this->session->set_flashdata('error','All fields are required');
            redirect('Login');
        
        }
        $user =$this->Loginmodel->check_login($username);
        if ($user){

            if(password_verify($password, $user->password)){
                $userdata = array(
                    'user_id'  => $user->id,
                    'username' => $user->username,
                    'email'    => $user->email,
                    'logged_in'=> true
                );

                $this->session->set_userdata($userdata);

                redirect('dashboard');

            }else{
                $this->session->set_flashdata('error','Wrong Password');
                redirect('Login');

            }

        }
        else {

            $this->session->set_flashdata('error','User Not Found');
            redirect('Login');

        }


    }




}
















?>