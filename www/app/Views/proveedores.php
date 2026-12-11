<?php

declare(strict_types=1);
?>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="get" action="">
                <!--                INICIO CABECERA CON LOS FILTROS-->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
                    <?php if (str_contains($_SESSION['permisos']['usuarios-sistema'], 'w')): ?>
                        <a href="/usuariosSistema/new" class="btn btn-sm btn-primary ml-auto" data-toggle="tooltip" data-placement="top" title="Nuevo">
                            <i class="fa-solid fa-user-plus"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <!--<form action="./?sec=formulario" method="post">-->
                    <!--                //En value: --><?php //echo $order; ?>
                    <input type="hidden" name="order" value="1"/>
                    <div class="row">
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="cif">CIF:(NA)</label>
                                <input type="text" class="form-control" name="cif" id="cif" value="<?php echo $input['cif'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="nombre">Nombre:(NA)</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo $input['nombre'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="email">Email:(NA)</label>
                                <input type="text" class="form-control" name="email" id="email" value="<?php echo $input['email'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="telefono">Telefono:(NA)</label>
                                <input type="text" class="form-control" name="telefono" id="telefono" value="<?php echo $input['email'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="id_country">País:</label>
                                <select name="id_country[]" id="id_country" class="form-control select2" data-placeholder="Afghanistan,Albania,..." multiple>
                                    <?php foreach ($countries as $country) {
                                        if (isset($input['id_country']) && in_array($country['id'], $input['id_country'])) { ?>
                                            <option value="<?php echo $country['id']; ?>" selected><?php echo $country['country_name']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $country['id']?>"><?php echo $country['country_name'];?></option>
                                        <?php }
                                    };?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="id_rol">Rol:</label>
                                <select name="id_rol[]" id="id_rol" class="form-control select2" data-placeholder="Administrador,Staff..." multiple>
                                    <?php foreach ($roles as $rol) {
                                        if (isset($input['id_rol']) && in_array($rol['id_rol'], $input['id_rol'])) { ?>
                                            <option value="<?php echo $rol['id_rol']; ?>" selected><?php echo $rol['rol']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $rol['id_rol']?>"><?php echo $rol['rol'];?></option>
                                        <?php }
                                    };?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="last_date">Último acceso (NA):</label>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-group date" id="last_date_min" data-target-input="nearest">
                                            <input type="text" class="form-control datetimepicker-input" name="last_date_min" data-target="#last_date_min" value="<?php echo $input['retencionIRPFMin'] ?? ''; ?>" placeholder="Desde..." />
                                            <div class="input-group-append" data-target="#last_date_from" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" name="last_date_max" id="last_date_max" value="<?php echo $input['retencionIRPFMax'] ?? ''; ?>" placeholder="Hasta..." />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="/usuariosSistema" value="" name="reiniciar" class="btn btn-danger">Reiniciar filtros</a>
                        <input type="submit" value="Aplicar filtros" name="enviar" class="btn btn-primary ml-2"/>
                    </div>
                </div>
                <!--                //FIN CABECERA CON FILTROS-->
            </form>
        </div>
        <!--        //INICIO TABLA CON RESULTADOS-->
    </div>
    <?php
    if (!empty($proveedores)) {
    ?>
    <div class="col-12">
        <table class="table table-striped">
<!--            --><?php
//            require_once '../app/Helpers/formulario_helper.php';
//            echo printTableHeader(
//                ['Nombre', 'Email', 'Idioma', 'Rol', 'Último acceso','Acciones'],
//                $order,
//                $input['sentido'] ?? null,
//                $queryParams
//            );
//            ?>
            <tbody>
            <?php
            foreach ($proveedores as  $datos) {
                ?><tr>
                <td><?php echo $datos['cif']?></td>
                <td><?php echo $datos['codigo']?></td>
                <td><?php echo $datos['telefono'] ?? '-'?></td>
                <td><?php echo $datos['id_country']?></td>
                <td><?php echo $datos['num_productos'] ?? 'nose'?></td>
                <?php if (str_contains($_SESSION['permisos']['proveedores'], 'w')): ?>
                    <td>
                        <a href="/proveedores/edit/<?php echo $datos['cif'] ?>" class="btn btn-sm btn-primary" title="Editar">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </a>
                        <a href="mailto:<?php echo $datos['email']?>" class="btn btn-sm btn-info" title="Enviar correo">
                            <i class="fa-solid fa-square-envelope"></i>
                        </a>

                        <a href="/proveedores/delete/<?php echo $datos['cif'] ?>" class="btn btn-sm btn-danger" title="Eliminar">
                            <i class="fa-solid fa-trash-can"></i>
                        </a>
                    </tr>
                <?php endif; ?>
            <?php } ?>
            </tbody>
        </table>
        <?php } else { ?>
            <div>
                <p class="text-danger">
                    No se encontraron coincidencias.
                </p>
            </div>
        <?php }; ?>
        <!--        //FIN TABLA CON RESULTADOS-->
        <!--        //INICIO NAVEGACIÓN POR PAGINAS-->
<!--        <div class="card-footer">-->
<!--            <nav aria-label="Navegacion por paginas">-->
<!--                --><?php
//
//                require_once '../app/Helpers/formulario_helper.php';
//                echo paginado(
//                    $lastPage,
//                    $page,
//                    $queryParamsPages
//                );
//                ?>
<!---->
<!--            </nav>-->
<!--        </div>-->
        <!--        //FIN NAVEGACIÓN POR PAGINAS-->
    </div>
