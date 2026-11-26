<?php
$origin = (isset($_GET['o']) )? $_GET['o'] : '---';
?>
<div class="container-full bg-orange">	

	<div class="row">
		<div class="col-md-2"></div>
		<div class="col-md-8">
			<img src="<?php echo base_url(); ?>public/img/title1.png" alt="MAXcota Viajera" class="img-fluid d-block mx-auto mt-5">
			<?php if(isset($_GET['e'])){ ?>
				<div class="col-md-12 px-5 mt-4">			
					<?php
					$msg = $_GET['e'];
					if($msg==0){
						$alert = 'success';
						$text = 'Registro exitoso, gracias.';
					} elseif ($msg==2){
						$alert = 'success';
						$text = 'Datos incompletos.';
					} elseif ($msg==3){
						$alert = 'success';
						$text = 'Correo previamente registrado.';
					} elseif ($msg==6){
						$alert = 'success';
						$text = 'Datos invalidos.';
					}
					?>
					<div class="alert alert-<?php echo $alert; ?> text-center mt-4" role="alert"><?php echo $text; ?></div>
				</div>
			<?php } ?>

			<div class="row">
				<div class="col-md-1"></div>
				<div class="col-md-10 form-login mt-4">
					<form method="post" action="<?php echo base_url(); ?>register/addRegister" enctype="multipart/form-data">
						<input type="hidden" name="origin" value="<?php echo $origin; ?>">
						<div class="row">
							<div class="col-md-12">
								<input type="text" name="name" class="form-control sm-fc letter" placeholder="Nombre Completo" required>
							</div>
							<div class="col-md-6">
								<input type="email" name="email" class="form-control sm-fc" placeholder="Correo electrónico" required>
							</div>
							<div class="col-md-6">
								<input type="text" name="phone" class="form-control sm-fc number" placeholder="Teléfono" required>
							</div>
							<div class="col-md-6">
								<select name="city" class="form-control sm-fc" required>
									<option value="" selected>Ciudad</option>
									<option value="Arauca">Arauca</option>
									<option value="Armenia">Armenia</option>
									<option value="Barrancabermeja">Barrancabermeja</option>
									<option value="Barranquilla">Barranquilla</option>
									<option value="Bogotá">Bogotá</option>
									<option value="Bucaramanga">Bucaramanga</option>
									<option value="Cali">Cali</option>
									<option value="Cartagena">Cartagena</option>
									<option value="Cúcuta">Cúcuta</option>
									<option value="Florencia">Florencia</option>
									<option value="Ibagué">Ibagué</option>
									<option value="Leticia">Leticia</option>
									<option value="Manizales">Manizales</option>
									<option value="Medellín">Medellín</option>
									<option value="Mitú">Mitú</option>
									<option value="Mocoa">Mocoa</option>
									<option value="Montería">Montería</option>
									<option value="Neiva">Neiva</option>
									<option value="Pasto">Pasto</option>
									<option value="Pereira">Pereira</option>
									<option value="Popayán">Popayán</option>
									<option value="Quibdó">Quibdó</option>
									<option value="Riohacha">Riohacha</option>
									<option value="Santa">Santa Marta</option>
									<option value="Sincelejo">Sincelejo</option>
									<option value="Tunja">Tunja</option>
									<option value="Valledupar">Valledupar</option>
									<option value="Villavicencio">Villavicencio</option>
									<option value="Yopal">Yopal</option>
								</select>
							</div>
							<div class="col-md-6">
								<select name="type_pet" class="form-control sm-fc type-pet" required>
									<option value="" selected>Tipo de mascota</option>
									<option value="Perro">Perro</option>
									<option value="Gato">Gato</option>
								</select>
							</div>
							<div class="col-md-12">
								<input type="text" name="name_pet" class="form-control sm-fc letter" placeholder="Nombre de mascota" required>
							</div>

							<div class="col-md-6 raza-prev-c">
								<input type="text" class="form-control sm-fc raza-prev letter" placeholder="Raza" readonly>
							</div>

							<div class="col-md-6 alimento-prev-c">
								<input type="text" class="form-control sm-fc alimento-prev letter" placeholder="Alimento" readonly>
							</div>

							<div class="col-md-12">
								<img src="<?php echo base_url(); ?>public/img/title2.png" alt="MAXcota Viajera" class="img-fluid d-block mx-auto my-4">
							</div>
							<div class="col-md-12 mb-4">
								<input type="file" name="fileToUpload" class="form-control filer" multiple onchange="fNombreArchivoAdjuntoMultiple(this, 'filer-name')" required />
								<p class="help-block"></p>
								<div id="filer-name"></div>
							</div>
							<div class="col-md-12">
								<label class="form-check-label" for="terms"> 
									Reconozco haber leído y entendido la <a href="https://www.gabrica.co/politicas-de-tratamiento-de-datos" target="_blank">política de privacidad</a> y acepto los <a href="<?php echo base_url() ?>terms" target="_blank">términos y condiciones de la promoción</a>.
									<input class=" " id="terms" name="terms" type="checkbox" checked="checked" required />
									<span class="checkmark"></span>
								</label>
							</div>
							<div class="col-md-12">							
								<label class="form-check-label" for="proteccion">
									Acepto y autorizo el <a href="https://www.gabrica.co/politicas-de-tratamiento-de-datos" target="_blank">tratamiento/uso de mis datos personales</a> conforme a esta autorización.		
									<input class=" " id="proteccion" name="proteccion" type="checkbox" checked="checked" required />
									<span class="checkmark"></span>
								</label>
							</div>
							<div class="col-md-12">
								<button type="submit" class="btn-max py-2 mt-4 mb-4">Regístrate</button>
							</div>
						</div>
					</form><br/><br/>
				</div>
			</div>		
		</div>
	</div>
</div>