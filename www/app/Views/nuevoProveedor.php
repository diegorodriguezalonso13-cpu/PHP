<?php

declare(strict_types=1);

?>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="post" action="">
                <div
                    class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Campos</h6>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <!--<form action="./?sec=formulario" method="post">-->
                    <div class="row">
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="cif">CIF:</label>
                                <input type="text" class="form-control" name="cif" id="cif" value="<?php echo $input['cif'] ?? ''; ?>" />
                                <p class="text-danger small">
                                    <?php echo $errors['cif'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="codigo">Código:</label>
                                <input type="text" class="form-control" name="codigo" id="codigo" value="<?php echo $input['codigo'] ?? ''; ?>" placeholder="PROV0000XX"/>
                                <p class="text-danger small">
                                    <?php echo $errors['codigo'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="nombre">Nombre:</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo $input['nombre'] ?? ''; ?>"/>
                                <p class="text-danger small">
                                    <?php echo $errors['nombre'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="direccion">Dirección:</label>
                                <input type="text" class="form-control" name="direccion" id="direccion" value="<?php echo $input['direccion'] ?? ''; ?>" placeholder="opcional" />
                                <p class="text-danger small">
                                    <?php echo $errors['direccion'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="email">Email:</label>
                                <input type="text" class="form-control" name="email" id="email" value="<?php echo $input['email'] ?? ''; ?>" placeholder="ejemplo@sitio.com" />
                                <p class="text-danger small">
                                    <?php echo $errors['email'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="telefono">Teléfono:</label>
                                <input type="text" class="form-control" name="telefono" id="telefono" value="<?php echo $input['telefono'] ?? ''; ?>" placeholder="123456789/+12 123456789" />
                                <p class="text-danger small">
                                    <?php echo $errors['telefono'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="id_country">País:</label>
                                <select name="id_country" id="id_country" class="form-control select2" data-placeholder="Afghanistan,Albania,...">
                                    <option value=""selected>-</option>
                                    <?php foreach ($countries as $country) {
                                        if (isset($input['id_country']) && $country['id']==$input['id_country']) { ?>
                                            <option value="<?php echo $country['id']; ?>" selected><?php echo $country['country_name']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $country['id']?>"><?php echo $country['country_name'];?></option>
                                        <?php }
                                    };?>
                                </select>
                                <p class="text-danger small">
                                    <?php echo $errors['id_country'] ?? ''; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="/proveedores" class="btn btn-danger">Cancelar</a>
                        <input type="submit" value="Añadir" class="btn btn-primary ml-2"/>
                        <input type="submit" name="insertar_otro" value="Guardar e insertar otro" class="btn btn-primary ml-2"/>
                    </div>
                </div>
            </form>
        </div>
    </div>
