<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Register extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model("Gen_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){
		if($this->session->userdata('logueado')!=true){
			$data = array(
				'msg' => '',
				'title' => 'Registro',
				'menu' => 'not',
				'type_pets' => $this->Gen_model->getTypePet(),
				'date' => date('Y-m-d')
			);
			$this->load->view('header_footer/header', $data);
			$this->load->view('register', $data);
			$this->load->view('header_footer/footer', $data);
		} else {
			redirect('packing');
		}
	}

	public function addRegister(){
		$type_pet = trim($this->input->post('type_pet'));
		$name = trim($this->input->post('name'));
		$email = filter_var(strtolower(trim($_POST['email'])), FILTER_VALIDATE_EMAIL);
		$phone = trim($this->input->post('phone'));
		$city = trim($this->input->post('city'));
		$name_pet = trim($this->input->post('name_pet'));
		$raza = trim($this->input->post('raza'));
		$alimento = trim($this->input->post('alimento'));
		$origin = trim($this->input->post('origin'));
		$terms = 'SI';
		$politic = 'SI';
		$dater = date('Y-m-d H:i:s');

		if($email && isValidTxt($type_pet) && isValidTxt($name) && isValidTxt($city) && isValidTxt($name_pet) && is_numeric($phone)){ 

			$ip = $_SERVER['REMOTE_ADDR'];
			if (!empty($_SERVER['HTTP_CLIENT_IP'])){ $ip = $_SERVER['HTTP_CLIENT_IP']; } 
			elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){ $ip = $_SERVER['HTTP_X_FORWARDED_FOR']; } 
			else { $ip = $_SERVER['REMOTE_ADDR']; }

			if($this->Gen_model->validateExistentMail($email)){
				if(empty($name) || empty($email) || empty($phone) || empty($city) || empty($type_pet) || empty($name_pet)) { redirect('?e=2'); } 
				else {
					
					$uid = rand(100000, 1000000).'_in';
					$path = "public/uploads/".$uid . "_" . basename($_FILES["fileToUpload"]["name"]);
					$nameFileU = $uid . "_" . basename($_FILES["fileToUpload"]["name"]);
					move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $path);

					$data = array(
						'name' => ucwords(strtolower($name)),
						'email' => $email,
						'phone' =>$phone,
						'city' => $city,
						'type_pet' => $type_pet,
						'name_pet' => ucwords(strtolower($name_pet)),
						'raza' => $raza,
						'alimento' => $alimento,
						'img' => $nameFileU,
						'origin' => $origin,
						'terms' => $terms,
						'politic' => $politic,
						'ip' => $ip,
						'dater' => $dater,
						'status'   => 1
					);
					$this->Gen_model->insertUser($data);

					/*$this->load->config('email');
					$this->load->library('email');
					$from = $this->config->item('smtp_user');
					$subject = "Max Huellas Ganadoras - Registro exitoso";
					$this->email->set_newline("\r\n");
					$this->email->from($from, "Max Huellas Ganadoras");
					$this->email->to($emailEnd);
					$this->email->subject($subject);
					$dataMail = array(
						'email' => $emailEnd,
					);
					$this->email->message($this->load->view('email/register', $dataMail, true));
					$this->email->send();*/

					redirect('https://www.instagram.com/maxtotalalimentosco/?hl=es-la');
				}

			} else { redirect('?e=3'); }

		} else { redirect('?e=6'); }

	}

}