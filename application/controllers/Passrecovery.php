<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Passrecovery extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Gen_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){
		$data = array(
			'msg' => '',
			'title' => 'Recuperar Contraseña',
			'menu' => 'not',
		);
		$this->load->view('header_footer/header', $data);
		$this->load->view('passrecovery', $data);
		$this->load->view('header_footer/footer', $data);
	}

	public function addRecovery(){
		$dater = date('Y-m-d H:i:s');
		$email = trim($this->input->post('email'));
		$code = md5($dater.'-'.$email);
		if($this->Gen_model->validateExistentMail($email)){ 
			redirect('passrecovery?e=0');
		} else {
			$data = array(
				'email' => $email,
				'code' => $code,
				'dater' => $dater
			);

			$this->load->config('email');
			$this->load->library('email');
			$from = $this->config->item('smtp_user');
			$subject = "Max Huellas Ganadoras - Recuperar contraseña";
			$this->email->set_newline("\r\n");
			$this->email->from($from, "Max Huellas Ganadoras");
			$this->email->to($email);
			$this->email->subject($subject);
			$dataMail = array(
				'code' => $code,
			);
			$this->email->message($this->load->view('email/recoverypassword', $dataMail, true));
			$this->email->send();


			$this->Gen_model->insertRecovery($data);
			redirect('passrecovery/recovery');
		}
	}	

	public function recovery(){
		$data = array(
			'msg' => '',
			'title' => 'Recuperar Contraseña',
			'menu' => 'not',
		);
		$this->load->view('header_footer/header', $data);
		$this->load->view('recovery', $data);
		$this->load->view('header_footer/footer', $data);
	}

	public function getRecovery(){
		$code = strip_tags(trim($this->uri->segment(3)));
		$recovery = $this->Gen_model->getRecovery($code);
		if($recovery){
			$data = array(
				'msg' => '',
				'title' => 'Recuperar Contraseña',
				'menu' => 'not',
				'email' => $recovery->email,
				'code' => $code
			);
			$this->load->view('header_footer/header', $data);
			$this->load->view('changerecovery', $data);
			$this->load->view('header_footer/footer', $data);
		} else { redirect(''); }

	}

	public function upPass(){
		$code = base64_decode($this->input->post('code'));
		$email = base64_decode($this->input->post('email'));
		$pass = trim($this->input->post('pass'));
		$pass2 = trim($this->input->post('pass-2'));
		if($pass==$pass2){
			$data['pass'] = $pass;
			$this->Gen_model->updateUser($data, $email);
			redirect('?e=1');
		} else { redirect('passrecovery/getrecovery/'.$code.'/?e=0'); }
	}
}