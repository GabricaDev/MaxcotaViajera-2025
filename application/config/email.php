<?php defined('BASEPATH') or exit('No direct script access allowed');

$config = array(
    'protocol' => 'smtp', // 'mail', 'sendmail', or 'smtp'
    'smtp_host' => 'smtp.googlemail.com',
    'smtp_port' => 587,
    'smtp_user' => 'solicitudes.digital@gabrica.com.co',
    'smtp_pass' => 'nivb ugbw jvhy wyrh', //BriefMDigital2022*
    'mailtype' => 'html', //plaintext 'text' mails or 'html'
    'smtp_timeout' => '4', //in seconds
    'charset' => 'utf-8',
    'smtp_crypto' => 'tls',
    'wordwrap' => TRUE,
    'validate' => TRUE,
    'newline' => "\r\n",
    'send_multipart' => TRUE,
    '_smtp_auth' => TRUE
);