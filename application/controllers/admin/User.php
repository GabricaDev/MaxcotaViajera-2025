<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Admin_model");
	}

	public function index(){
		if ($this->session->userdata('logueado') == TRUE) {
			$result = array(
				'class' => $this->router->fetch_class(),
				'title' => 'Usuarios Registrados',
				'users' => $this->Admin_model->getUsers()
			);

			$this->load->view('admin/headeradmin', $result);
			$this->load->view('admin/initial', $result);
			$this->load->view('admin/footeradmin');
		} else {
			redirect('admin/Login');
		}
	}

	public function validateUser(){
		$id = $_GET['id'];
		$data['status'] = $_GET['st'];
		$this->Admin_model->updateUser($data, $id);
		redirect('admin/user?e=1');
	}

	
	
}