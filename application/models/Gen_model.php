<?php defined('BASEPATH') or exit('No direct script access allowed');
class Gen_model extends CI_Model{

  function __construct(){
    parent::__construct();
    $this->load->database();
  }


  public function login($email,$pass){
    $getData = $this->db->query("SELECT * FROM registros WHERE email = '$email' AND pass = '$pass';");
    if ($getData->num_rows() > 0) { return $getData->result(); } 
    else { return false; }
  }

  public function validateMailer($email){
    $getData = $this->db->query("SELECT * FROM registros WHERE email = '$email' ;");
    if ($getData->num_rows() > 0){ return $getData->result();  } else { return false; }
  }

  public function insertUser($data){
    $this->db->insert('registros', $data);
    return true;
  }

  public function updateUser($data, $email){
    $this->db->where('email', $email);
    $this->db->update('registros', $data);
    return true;
  }

  public function validateExistentMail($email){
    $getData = $this->db->query("SELECT id FROM registros WHERE email = '$email' ;");
    if ($getData->num_rows() > 0) { return false; } 
    else { return true; }
  }

  public function insertInvoice($data){
    $this->db->insert('invoice', $data);
    return true;
  }

  public function getInvoice($idUser){
    $getData = $this->db->query("SELECT * FROM invoice WHERE id = $idUser  AND status = 1;");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }

  public function getTypePet(){
    $getData = $this->db->query("SELECT * FROM type_pet;");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }

  public function getBrand(){
    $getData = $this->db->query("SELECT * FROM brand;");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }

  public function getProduct($idb,$idtp){
    $getData = $this->db->query("SELECT DISTINCT(name) as name FROM product WHERE idb = $idb AND idtp = $idtp;");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }

  public function getProductByIdp($idb,$idtp,$name){
    $getData = $this->db->query("SELECT * FROM product WHERE name = '$name' AND idb = $idb AND idtp = $idtp ORDER BY weight ASC;");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }

  public function getInvoiceById($id){
    $getData = $this->db->query("SELECT *,
      (SELECT name FROM product WHERE idp = i.idp) AS name_product,
      (SELECT weight  FROM product WHERE idp = i.idp) AS weight_product,
      (SELECT points  FROM product WHERE idp = i.idp) AS point_product
      FROM invoice i WHERE i.id = $id ORDER BY i.idin DESC;");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }

  public function insertRecovery($data){
    $this->db->insert('recovery', $data);
    return true;
  }

  public function getRecovery($code){
    $getData = $this->db->query("SELECT * FROM recovery WHERE code = '$code';");
    if ($getData->num_rows() > 0){ return $getData->result()[0]; } 
    else { return false; }
  }

  public function getImgParc(){
    $getData = $this->db->query("SELECT * FROM registros WHERE status = 3 ORDER BY rand();");
    if ($getData->num_rows() > 0){ return $getData->result(); } 
    else { return false; }
  }



}
