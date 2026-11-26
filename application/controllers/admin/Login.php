<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Admin_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){

		$result = array(
			'class' => $this->router->fetch_class(),
			'error' =>'',
			'title' => 'Admin'
		);

		$this->load->view('header_footer/header', $result);
		$this->load->view('admin/login', $result);
		$this->load->view('admin/footeradmin');
	}

	public function login(){
		$fechaRegistro = date('Y-m-d H:i:s');

		$email = $this->input->post('email');
		$password = md5($this->input->post('pass'));		
		if (empty($email) || empty($password)) {
			$result['error'] = 'Por favor valide la información';
			$this->load->view('header_footer/header');
			$this->load->view('admin/login', $result);
			$this->load->view('header_footer/footer');
		} else {
			$login = $this->Admin_model->login($email,$password);
			if ($login) {
				$user_data = array(
					'logueado' => TRUE,
					'idUser' => $login[0]->id,
					'name' => $login[0]->name

				);
				$this->session->set_userdata($user_data);
				redirect('admin/user');
			} else {
				$msg['error'] = "Por favor valide su información";
				$this->load->view('header_footer/header');
				$this->load->view('admin/login', $msg);
				$this->load->view('admin/footeradmin');
			}
		}
	}

	public function logout(){
		$user_data = array(
			'logueado' => FALSE,
		);
		$this->session->set_userdata($user_data);
		redirect('admin/login');
	}

	
}
