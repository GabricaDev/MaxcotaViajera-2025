<div class="container-full">
	<div class="row">
		<div class="col-md-12 px-5">
			<h2>Usuarios registrados</h2><br/>
			<?php if (isset($_GET['e'])) { ?>
				<div class="alert alert-success" role="alert">
					<h3>Usuario actualizado</h3>
				</div>
			<?php }  ?>

			<div class="row mb-4">
				<div class="col-md-6">
					<label>Fecha Inicial:</label>
					<input type="datetime-local" name="minDat" id="minDat" class="form-control form-control-sm">
				</div>
				<div class="col-md-6">
					<label>Fecha Final:</label>
					<input type="datetime-local" name="maxDat" id="maxDat" class="form-control form-control-sm">			
				</div>
			</div>

			<div class="d-block over-x" style="overflow-x: auto;">
				<table id="admin-registers" class="table table-striped table-bordered" style="width:100%">
					<thead>
						<tr>
							<th>ID</th>
							<th>Nombre</th>
							<th>Email</th>
							<th>Teléfono</th>
							<th>Ciudad</th>
							<th>Tipo Mascota</th>
							<th>Nombre Mascota</th>
							<th>Raza</th>
							<th>Alimento</th>
							<th>Origen</th>
							<th>Ip</th>
							<th>Fecha registro</th>
							<th>Img</th>
							<th>Estado</th>
							<th>Cambiar estado</th>
						</tr>
					</thead>
					<tbody>

						<?php 
						if($users!=''){ foreach ($users as $key => $user) { 
							?>
							<tr>
								<td><?php echo $user->id; ?></td>
								<td><?php echo $user->name ?></td>
								<td><?php echo $user->email ?></td>
								<td><?php echo $user->phone ?></td>
								<td><?php echo $user->city ?></td>
								<td><?php echo $user->type_pet ?></td>
								<td><?php echo $user->name_pet ?></td>
								<td><?php echo $user->raza ?></td>
								<td><?php echo $user->alimento ?></td>
								<td><?php echo $user->origin; ?></td>
								<td><?php echo $user->ip; ?></td>
								<td><?php echo $user->dater; ?></td>
								<td><a href="<?php echo base_url() ?>public/uploads/<?php echo $user->img; ?>" target="_blank"><?php echo base_url() ?>public/uploads/<?php echo $user->img; ?></td>
									<td>
										<?php
										if($user->status==1){ echo '<span class="text-success">Activo</span>'; }
										else if($user->status==2){ echo '<span class="text-danger">Desactivado</span>'; }
										else if($user->status==3){ echo '<span class="text-warning">Ganador</span>'; }
										?>										
									</td>
									<td>
										<?php if($user->status==1){ ?>
											<a href="<?php echo base_url() ?>admin/user/validateuser/?id=<?php echo $user->id; ?>&st=2" class="btn text-danger btn-verify" title="Al dar clic desactivas Usuario"><i class="fas fa-times"></i></a>
											<a href="<?php echo base_url() ?>admin/user/validateuser/?id=<?php echo $user->id; ?>&st=3" class="btn text-warning btn-verify" title="Al dar clic das por ganador Usuario"><i class="fas fa-wine-glass"></i></a>
										<?php } else if($user->status==2) { ?>
											<a href="<?php echo base_url() ?>admin/user/validateuser/?id=<?php echo $user->id; ?>&st=1" class="btn text-success btn-verify" title="Al dar clic activas Usuario"><i class="fas fa-check"></i></a>
										<?php } else { ?>
											<span class="text-disabled d-table mx-auto btn"><i class="fas fa-ban"></i></span>
										<?php } ?>
									</td>
								</tr>
							<?php } } ?>

						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<br/><br/><br/><br/><br/>
	<script type="text/javascript">
		var cols = [0,1,2,3,4,5,6,7,8,9,11,12,13,14];
		var pageId = 11;
	</script>