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
                        <a href="/proveedores/new" class="btn btn-sm btn-primary ml-auto" data-toggle="tooltip" data-placement="top" title="Nuevo">
                            <i class="fa-solid fa-user-plus"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <!--<form action="./?sec=formulario" method="post">-->
                    <input type="hidden" name="order" value="<?php echo $order; ?>"/>
                    <div class="row">
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="cif">CIF:</label>
                                <input type="text" class="form-control" name="cif" id="cif" value="<?php echo $input['cif'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="nombre">Nombre:</label>
                                <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo $input['nombre'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="codigo">Codigo:</label>
                                <input type="text" class="form-control" name="codigo" id="codigo" value="<?php echo $input['codigo'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="id_country">País:</label>
                                <select name="id_country" id="id_country" class="form-control select2" data-placeholder="Afghanistan,Albania,...">
                                    <option value="">-</option>
                                    <?php foreach ($countries as $country) {
                                        if (isset($input['id_country']) && $country['id']==$input['id_country']) { ?>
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
                                <label for="cantidad">Cantidad productos:</label>
                                <input type="text" class="form-control" name="min_cantidad" id="min_cantidad" value="<?php echo $input['min_cantidad'] ?? ''; ?>" placeholder="Mínimo" />
                                <input type="text" class="form-control" name="max_cantidad" id="max_cantidad" value="<?php echo $input['max_cantidad'] ?? ''; ?>" placeholder="Máximo"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="/proveedores" value="" name="reiniciar" class="btn btn-danger">Reiniciar filtros</a>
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
            <?php
            require_once '../app/Helpers/formulario_helper.php';
            echo printTableHeader(
                ['Cif', 'Codigo', 'Nombre', 'Teléfono ', 'País','Productos proveídos'],
                $order,
                $input['sentido'] ?? null,
                $queryParams
            );
            ?>
            <tbody>
            <?php
            foreach ($proveedores as  $datos) {
                ?><tr>
                <td><?php echo $datos['cif']?></td>
                <td><?php echo $datos['codigo']?></td>
                <td><?php echo $datos['nombre']?></td>
                <td><?php echo $datos['telefono'] ?? '-'?></td>
                <td><?php echo $datos['country_name']?></td>
                <td><?php echo $datos['num_productos'] ?? 'nose'?></td>
                    <td>
                        <a href="mailto:<?php echo $datos['email']?>" class="btn btn-sm btn-info" title="Enviar correo">
                            <i class="fa-solid fa-square-envelope"></i>
                        </a>
                        <a href="<?php echo $datos['website'] ?>" class="btn btn-sm btn-info" title="Eliminar">
                            <i class="fa-brands fa-sistrix"></i>
                        </a>
                        <?php if (str_contains($_SESSION['permisos']['proveedores'], 'w')): ?>
                            <a href="/proveedores/edit/<?php echo $datos['cif'] ?>" class="btn btn-sm btn-primary" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            <a href="/proveedores/delete/<?php echo $datos['cif'] ?>" class="btn btn-sm btn-danger" title="Eliminar">
                                <i class="fa-solid fa-trash-can"></i>
                            </a>
                        <?php endif; ?>
                    </tr>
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
        <div class="card-footer">
            <nav aria-label="Navegacion por paginas">
                <?php

                require_once '../app/Helpers/formulario_helper.php';
                echo paginado(
                    $lastPage,
                    $page,
                    $queryParamsPages
                );
                ?>

            </nav>
        </div>
        <!--        //FIN NAVEGACIÓN POR PAGINAS-->
    </div>
