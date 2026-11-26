<?php

function getQuestionTextH($idquestion){
  $CI =& get_instance();
  $CI->load->model('Admin_model');
  return $CI->Admin_model->getQuestionText($idquestion);
}

function getAnswerDetH($idanswer){
  $CI =& get_instance();
  $CI->load->model('Admin_model');
  return $CI->Admin_model->getAnswerDet($idanswer);
}

function isValidTxt($text){
  $pattern = "/^[a-zA-Z\sñáéíóúÁÉÍÓÚ]+$/";
  return preg_match($pattern, $text);
}

?>