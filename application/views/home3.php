	<div class="container-full bg-orange">	
		<div class="row justify-content-center">			
			<div class="col-md-8 py-5">
				<img src="<?php echo base_url(); ?>public/img/title3.png" alt="MAXcota Viajera" class="img-fluid d-block mx-auto mt-5 mb-4">
				<div class="owl-carousel owl-cat w-100">
					<?php foreach($testimonials as $testimony){ ?>
						<div class="item">
							<img src="<?php echo base_url(); ?>public/uploads/<?php echo $testimony->img; ?>" alt="Tu MAXcota Viajera">
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</div>