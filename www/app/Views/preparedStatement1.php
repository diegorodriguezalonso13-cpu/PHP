<?php

declare(strict_types=1);

?>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="get" action="">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
                    <?php if (str_contains($_SESSION['permisos']['trabajadores'], 'w')): ?>
                    <a href="/preparedStatement1/new" class="btn btn-sm btn-primary ml-auto" data-toggle="tooltip" data-placement="top" title="Añadir trabajador">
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
                                <label for="username">Username:</label>
                                <input type="text" class="form-control" name="username" id="username" value="<?php echo $input['username'] ?? ''; ?>" />
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="salarioBruto">Salario Bruto:</label>
                                <input type="text" class="form-control" name="salarioMax" id="salarioMax" value="<?php echo $input['salarioMax'] ?? ''; ?>" placeholder="Máximo"/><br/>
                                <input type="text" class="form-control" name="salarioMin" id="salarioMin" value="<?php echo $input['salarioMin'] ?? ''; ?>" placeholder="Mínimo"/>
                            </div>
                        </div>
                        <div class="col-12 col-lg-3">
                            <div class="mb-3">
                                <label for="id_rol">Rol:</label>
                                <select name="id_rol" id="id_rol" class="form-control" data-placeholder="Tipo proveedor">
                                    <option value=""selected>-</option>
                                    <?php foreach ($roles as $rol) {
                                        if ($input['id_rol'] == $rol['id_rol']) { ?>
                                            <option value="<?php echo $rol['id_rol']; ?>" selected><?php echo $rol['nombre_rol']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $rol['id_rol']?>"><?php echo $rol['nombre_rol'];?></option>
                                        <?php }
                                    };?>
                                </select>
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
                                <label for="retencionIRPF">Retención IRPF:</label>
                                <input type="text" class="form-control" name="retencionIRPFMax" id="retencionIRPFMax" value="<?php echo $input['retencionIRPFMax'] ?? ''; ?>" placeholder="Máximo" /><br/>
                                <input type="text" class="form-control" name="retencionIRPFMin" id="retencionIRPFMin" value="<?php echo $input['retencionIRPFMin'] ?? ''; ?>" placeholder="Mínimo" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="/preparedStatement1" value="" name="reiniciar" class="btn btn-danger">Reiniciar filtros</a>
                        <input type="submit" value="Aplicar filtros" name="enviar" class="btn btn-primary ml-2"/>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <?php
    if (!empty($trabajadores)) {
        ?>
    <div class="col-12">
        <table class="table table-striped">
            <?php
            require_once '../app/Helpers/formulario_helper.php';
            echo printTableHeader(
                ['Username', 'Salario Bruto', 'Retención', 'Rol', 'País'],
                $order,
                $input['sentido'] ?? null,
                $queryParams
            );
            ?>
            <tbody>
            <?php
            foreach ($trabajadores as $trabajador => $datos) {
                ?><tr class="<?php echo $datos['activo'] ? '' : 'bg-danger'; ?>">
                <td><?php echo $datos['username']?></td>
                <td><?php echo $datos['salarioBruto']?></td>
                <td><?php echo $datos['retencionIRPF']?></td>
                <td><?php echo $datos['nombre_rol']?></td>
                <td><?php echo $datos['country_name']?></td>
                <?php if (str_contains($_SESSION['permisos']['trabajadores'], 'w')): ?>
                <td>
                    <a href="/preparedStatement1/edit/<?php echo $datos['username'] ?>" class="btn btn-sm btn-primary" title="Editar">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <a href="/preparedStatement1/delete/<?php echo $datos['username'] ?>" class="btn btn-sm btn-danger" title="Eliminar">
                        <i class="fa-solid fa-trash-can"></i>
                    </a>
                </tr>
            <?php endif; ?>
                </tr>
            <?php } ?>
            </tbody>
        </table>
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
    <?php } else { ?>
        <div>
            <p class="text-danger">
                No se encontraron coincidencias.
            </p>
        </div>
    <?php }; ?>
    </div>

