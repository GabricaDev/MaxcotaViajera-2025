<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Gen_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){
		$data = array(
			'msg' => '',
			'title' => 'Iniciar sesión',
			'menu' => 'not',
			'date' => date('Y-m-d')
		);
		$this->load->view('header_footer/header', $data);
		$this->load->view('login', $data);
		$this->load->view('header_footer/footer', $data);
	}

	public function addLogin(){   
		$fechaRegistro = date('Y-m-d H:i:s');
		$email = $this->input->post('email');
		$pass = $this->input->post('pass');
		if (empty($email) || empty($pass)){ redirect('login?e=1');	} 
		else {
			$login = $this->Gen_model->login($email,$pass);
			if($login){
				if($login[0]->status == 1){
					$user_data = array(
						'logueado' => TRUE,
						'idUser' => $login[0]->id
					);
					$this->session->set_userdata($user_data);
					redirect('');
				} 

			} else { redirect('login?e=2');	}
		}
	}

	public function logout(){
		$user_data = array(
			'logueado' => FALSE,
		);
		$this->session->set_userdata($user_data);
		redirect('');
	}

}