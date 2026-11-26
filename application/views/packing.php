<div class="container-full bg-orange h-80">
    <div class="row">
        <?php if(isset($_GET['f'])){ ?>
            <div class="col-md-12 px-5 mt-4">            
                <?php
                $msg = $_GET['f'];
                if($msg==0){
                    $alert = 'success';
                    $text = 'Registro exitoso, gracias.';
                } elseif($msg==2){
                    $alert = 'warning';
                    $text = 'Por favor valide los campos';
                }
                ?>
                <div class="alert alert-<?php echo $alert; ?> text-center mt-4" role="alert"><?php echo $text; ?></div>                
            </div>
        <?php } ?>
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <img src="<?php echo base_url(); ?>public/img/title3.png" alt="Max Huellas Ganadores" class="img-fluid d-block mx-auto mt-5">
            <?php if($invoices!=false){ ?>
                <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-10 mt-3">
                        <table class="table table-white">
                            <thead>
                                <tr>
                                    <th>PRODUCTO</th>
                                    <th>PUNTOS</th>
                                    <th>FECHA</th>
                                    <th>VER</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $points=0; foreach($invoices as $invoice){ ?>
                                    <tr>
                                        <td><?php echo $invoice->name_product.' - '.$invoice->weight_product; ?></td>
                                        <td><?php echo $invoice->point_product; ?></td>
                                        <td><?php echo $invoice->date; ?></td>
                                        <td><a href="<?php echo base_url(); ?>public/uploads/<?php echo $invoice->img; ?>" data-lity><i class="fas fa-eye"></i></a></td>
                                    </tr>
                                    <?php $points = $points + $invoice->point_product; } ?> 
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <th>Total Puntos acumulados:</th>
                                        <th><?php echo $points; ?></th>
                                    </tr>
                                </tfoot>
                            </table> 
                        </div>
                    </div>                      
                <?php } ?>
                <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-10 form-login mt-5">
                        <form method="post" action="<?php echo base_url(); ?>packing/addInvoice" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-4 mb-4">
                                    <select name="idtp" class="form-control idtp" required>
                                        <option value="" selected>Tipo de mascota</option>
                                        <?php foreach ($type_pets as $type_pet){ ?>
                                            <option value="<?php echo $type_pet->idtp; ?>"><?php echo $type_pet->name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-4">
                                    <select name="idb" class="form-control idb" required disabled>
                                        <option value="" selected>Marca</option>
                                        <?php foreach ($brands as $brand){ ?>
                                            <option value="<?php echo $brand->idb; ?>"><?php echo $brand->name; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-4 content-reference">
                                    <input type="text" class="form-control pre-refe" value="Referencia" readonly>
                                </div>
                                <div class="col-md-6 mb-4 content-weight">
                                    <input type="text" class="form-control pre-weight" placeholder="Peso" readonly>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <input type="file" name="fileToUpload" class="form-control filer" multiple onchange="fNombreArchivoAdjuntoMultiple(this, 'filer-name')" required />
                                    <p class="help-block"></p>
                                    <div id="filer-name"></div>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="btn-max py-2 mt-4 mb-5">Ingresa tus empaques</button>
                                    <p class="text-center s22 text-blue amsipro-bolduploaded_file">Guarda tus empaques para reclamar el premio</p>
                                </div>
                            </div>
                        </form><br/><br/><br/>
                    </div>
                </div>      
            </div>
        </div>
    </div>
<?php if(isset($_GET['f']) || isset($_GET['e'])){ 
    $msg2 = (isset($_GET['e']))? $_GET['e'] : 1 ; 
    ?>
    <?php if($msg==0 || $msg2==0){ ?>
        <button type="button" class="btnmod d-none" data-toggle="modal" data-target="#modalgen"></button>
        <div class="modal fade" id="modalgen" tabindex="-1" role="dialog" aria-labelledby="modalgenLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <img src="<?php echo base_url(); ?>public/img/btnclose.png" alt="Max Huellas Ganadores">
                        </button>
                        <img src="<?php echo base_url(); ?>public/img/logo.png" alt="Max Huellas Ganadores" class="img-fluid d-block mx-auto">
                        <img src="<?php echo base_url(); ?>public/img/title9.png" alt="Max Huellas Ganadores" class="img-fluid d-block mx-auto mt-5">                        
                        <h4 class="text-center s22 text-blue amsipro-bolduploaded_file">Guarda tus empaques para reclamar el premio</h4>
                        <img src="<?php echo base_url(); ?>public/img/logo-gabrica.png" alt="Gabrica" class="img-fluid d-block mx-auto mt-5 w-25">
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>