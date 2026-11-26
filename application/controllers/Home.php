<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Gen_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){
		$data = array(
			'msg' => '',
			'title' => 'Inicio',
			'menu' => 'ok',
			'date' => date('Y-m-d'),
			'testimonials' => $this->Gen_model->getImgParc()
		);
		$this->load->view('header_footer/header', $data);
		$this->load->view('home', $data);
		//$this->load->view('register', $data);
		$this->load->view('home3', $data);
		$this->load->view('header_footer/footer', $data);
	}	
}