<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="">
	<meta name="author" content="">
	<title>ADMIN - <?php echo $title; ?></title>
	<link href="<?php echo base_url(); ?>public/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
	<link href="<?php echo base_url(); ?>public/css/sb-admin-2.min.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>public/css/app.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>public/css/sweetalert.css" rel="stylesheet">
	<link href="<?php echo base_url(); ?>public/css/lity.min.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/jszip-2.5.0/dt-1.10.23/b-1.6.5/b-colvis-1.6.5/b-flash-1.6.5/b-html5-1.6.5/datatables.min.css"/>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
		<a class="navbar-brand" href="<?php echo base_url(); ?>admin/user"><b>ADMIN <i class="fas fa-user"></i></b> | <span style="font-size:14px;"><?php echo $this->session->userdata('name'); ?></span></a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarText">
			<ul class="navbar-nav ml-auto">
				<li class="nav-item <?php echo ($class=='user') ? 'active' : ''?>">
					<a class="nav-link" href="<?php echo base_url(); ?>admin/user">Registrados <?php echo ($class=='user') ? '<span class="sr-only">(current)</span>' : ''?></a>
				</li>
				<li class="nav-item visibleDesktop">
					<a class="nav-link">&nbsp;|&nbsp;</a>
				</li>
				<li class="nav-item">
					<a class="nav-link text-danger" href="<?php echo base_url(); ?>admin/login/logout">Cerrar sesión <i class="fas fa-power-off"></i></a>
				</li>
			</ul>
		</div>
	</nav>
	<br/><br/>