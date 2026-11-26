<div class="container-full bg-orange h-80">
	<div class="row">
		<?php if(isset($_GET['e'])){ ?>
			<div class="col-md-12 px-5 mt-4">			
				<?php
				$msg = $_GET['e'];
				if($msg==0){
					$alert = 'danger';
					$text = 'El correo ingresado no existe en el sistema.';
				} elseif($msg==1){
					$alert = 'success';
					$text = 'Recibiras un correo electrónico confirmando la restauración..';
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
				<div class="col-md-4 form-login mt-5"><h4 class="text-center s22 text-blue amsipro-bolduploaded_file">Ingresa tu nueva contraseña.</h4>
					<form method="post" action="<?php echo base_url(); ?>passrecovery/uppass">
						<input type="hidden" name="code" value="<?php echo base64_encode($code); ?>">
						<input type="hidden" name="email" value="<?php echo base64_encode($email); ?>">
						<div class="form-group">
							<input type="password" name="pass" class="form-control" placeholder="Contraseña" required>
						</div>
						<div class="form-group">
							<input type="password" name="pass-2" class="form-control" placeholder="Confirmar Contraseña" required>
						</div>
						<div class="form-group my-5">
							<button type="submit" class="btn-max py-2">Recuperar contraseña</button>
						</div>
					</form>
				</div>
			</div>
		</div>		
	</div>
</div>