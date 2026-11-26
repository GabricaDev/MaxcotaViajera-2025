<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Terms extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Gen_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){
		$data = array(
			'msg' => '',
			'title' => 'Términos y Condiciones',
			'menu' => 'ok',
			'date' => date('Y-m-d')
		);
		$this->load->view('header_footer/header', $data);
		$this->load->view('terms', $data);
		$this->load->view('header_footer/footer', $data);
	}	
}