<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Packing extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model("Gen_model");
		date_default_timezone_set("America/Bogota");
	}

	public function index(){
		if($this->session->userdata('logueado')==true){
			$data = array(
				'msg' => '',
				'title' => 'Registro de empaques',
				'menu' => 'not',
				'type_pets' => $this->Gen_model->getTypePet(),
				'brands' => $this->Gen_model->getBrand(),
				'invoices' => $this->Gen_model->getInvoiceById($this->session->userdata('idUser')),
				'date' => date('Y-m-d')
			);
			$this->load->view('header_footer/header', $data);
			$this->load->view('packing', $data);
			$this->load->view('header_footer/footer', $data);
		} else {
			redirect('login');
		}	
	}

	public function addInvoice(){
		$id= $this->session->userdata('idUser');
		$idtp = $this->input->post('idtp');
		$idb = $this->input->post('idb');
		$idp = $this->input->post('idp');
		$dater = date('Y-m-d H:i:s');

		if (!empty($idtp) && !empty($idb) && !empty($idp)){
			$uid = rand(100000, 1000000).'_in';
			$path = "public/uploads/".$uid . "_" . basename($_FILES["fileToUpload"]["name"]);
			$nameFileU = $uid . "_" . basename($_FILES["fileToUpload"]["name"]);
			if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $path)){
				$data = array(
					"id" => $id,
					"idtp" => $idtp,
					"idb" => $idb,
					"idp" => $idp,
					"img" => $nameFileU,						
					"date" => $dater,
					'status' => 1
				);
				$this->Gen_model->insertInvoice($data);
				redirect('packing?f=0');
			}
		} else { redirect('packing?f=2'); }
	}

	public function getReference(){
		$idb = $this->input->get('idb');
		$idtp = $this->input->get('idtp');
		$products = $this->Gen_model->getProduct($idb,$idtp);
		$data = array(
			'val' => true,
			'products' => $products
		);
		echo json_encode($data);
	}

	public function getReferenceWeight(){
		$idb = $this->input->get('idb');
		$idtp = $this->input->get('idtp');
		$name = $this->input->get('name');
		$products = $this->Gen_model->getProductByIdp($idb,$idtp,$name);
		$data = array(
			'val' => true,
			'products' => $products
		);
		echo json_encode($data);
	}

}