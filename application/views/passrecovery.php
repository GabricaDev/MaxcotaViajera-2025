<div class="container-full bg-orange h-80">
	<div class="row">
		<?php if(isset($_GET['e'])){ ?>
			<div class="col-md-12 px-5 mt-4">			
				<?php
				$msg = $_GET['e'];
				if($msg==0){
					$alert = 'danger';
					$text = 'Las contraseñas no coinciden.';
				} elseif($msg==1){
					$alert = 'success';
					$text = 'Contraseña actulizada.';
				} elseif($msg==2){
					$alert = 'warning';
					$text = 'Datos de accesos invalidos';
				}
				?>
				<div class="alert alert-<?php echo $alert; ?> text-center mt-4" role="alert"><?php echo $text; ?></div>
			</div>
		<?php } ?>
		<div class="col-md-2"></div>
		<div class="col-md-8">
			<img src="<?php echo base_url(); ?>public/img/title11.png" alt="Max Huellas Ganadores" class="img-fluid d-block mx-auto mt-5">
			<div class="row">
				<div class="col-md-4"></div>
				<div class="col-md-4 form-login mt-5"><h4 class="text-center s22 text-white amsipro-bolduploaded_file">Ingresa  tu correo electrónico para recuperar tu contraseña.</h4>
					<form method="post" action="<?php echo base_url(); ?>passrecovery/addRecovery">
						<div class="form-group">
							<input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
						</div>
						<div class="form-group my-5">
							<button type="submit" class="btn-max py-2">Recuperar contraseña</button>
						</div>
					</form>
					<a href="<?php echo base_url();  ?>register" class="d-table mx-auto blue-link mb-5">Todavía no me registro</a>
				</div>
			</div>
		</div>		
	</div>
</div>