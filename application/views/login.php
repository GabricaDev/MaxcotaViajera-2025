<div class="container-full bg-orange h-80">
	<div class="row">
		<?php if(isset($_GET['e'])){ ?>
			<div class="col-md-12 px-5 mt-4">			
				<?php
				$msg = $_GET['e'];
				if($msg==0){
					$alert = 'success';
					$text = 'Registro exitoso, Recibirás una confirmación vía correo electrónico.';
				} elseif($msg==1){
					$alert = 'danger';
					$text = 'Por favor valide los campos';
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
			<img src="<?php echo base_url(); ?>public/img/title6.png" alt="Max Huellas Ganadores" class="img-fluid d-block mx-auto mt-5">
			<div class="row">
					<div class="col-md-4"></div>
					<div class="col-md-4 form-login mt-5">
						<form method="post" action="<?php echo base_url(); ?>login/addLogin">
							<div class="form-group">
								<input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
							</div>
							<div class="form-group">
								<input type="password" name="pass" class="form-control" placeholder="Contraseña" required>
							</div>
							<div class="form-group my-5">
								<button type="submit" class="btn-max py-2">Iniciar sesión</button>
							</div>
						</form>
						<a href="<?php echo base_url(); ?>passrecovery" class="d-table mx-auto blue-link mb-4">¿Olvidaste tu contraseña?</a>
						<a href="<?php echo base_url(); ?>register" class="btn-max py-2 mt-4 mb-5">Todavía no me registro</a>
					</div>
				<?php } ?>
			</div>
		</div>		
	</div>
</div>