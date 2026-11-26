<?php defined('BASEPATH') or exit('No direct script access allowed');
class Admin_model extends CI_Model{

  function __construct(){
    parent::__construct();
    $this->load->database();
  }

  public function login($email, $password){
    $getdata = $this->db->query("SELECT * FROM admin WHERE email = '$email' and pass = '$password';");
    if ($getdata->num_rows() > 0){
      return $getdata->result();
    } else {
      return false;
    }
  }

  public function getUsers(){
    /*$getdata = $this->db->query("SELECT *,
      (SELECT name FROM type_pet WHERE idtp=re.idtp) AS type_pet
      FROM registros re ORDER BY id DESC;");*/
      $getdata = $this->db->query("SELECT re.* FROM registros re ORDER BY re.id DESC;");
    if ($getdata->num_rows() > 0) {
      return $getdata->result();
    } else {
      return false;
    }
  }

  public function updateUser($data, $id){
    $this->db->where('id', $id);
    $this->db->update('registros', $data);
    return true;
  }

}
