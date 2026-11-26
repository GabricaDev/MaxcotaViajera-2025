<?php //echo md5('secret123*'); ?>
<div class="container-full bg-orange h-80">
    <div class="row mb-5">
        <div class="col-md-12 text-center mt-100">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="form-container mt-30"><br/><br/><br/><br/><br/>
                            <h2 class="colWhite s35 text-center text-white"><b>INGRESO ADMINISTRADOR</b></h2>
                            <form id="formEmpaque" method="post" action="<?php echo base_url(); ?>admin/login/login">
                                <div class="col-lg-12 text-center">
                                    <?php if($error){ ?>
                                        <div class="alert alert-danger" role="alert">
                                            <h3><?= $error ?></h3>
                                        </div>
                                    <?php }  ?>
                                    <div class="form-group col-md-12">
                                        <input type="email" name="email" class="form-control " id="" placeholder="Email" required>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <input type="password" name="pass" class="form-control " id="" placeholder="Contraseña" required>
                                    </div>
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-12 text-center">
                                                <input type="submit" class="btn btn-max" value="Ingresar">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>