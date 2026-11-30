<?php

declare(strict_types=1);
?>
<div class="row">
    <div class="col-12">
        <div class="card shadow mb-4">
            <form method="get" action="">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>

                    <a href="/preparedStatement1/new" class="btn btn-sm btn-primary ml-auto" data-toggle="tooltip" data-placement="top" title="Añadir trabajador">
                        <i class="fa-solid fa-user-plus"></i>
                    </a>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <!--<form action="./?sec=formulario" method="post">-->
                    <!--                    <input type="hidden" name="order" value="--><?php //echo $order; ?><!--"/>-->
                    <div class="row">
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
                                <label for="coste">Coste:</label>
                                <input type="text" class="form-control" name="coste" id="coste" value="<?php echo $input['coste'] ?? ''; ?>"/>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="id_categoria">Categoría:</label>
                                <select name="id_categoria" id="id_categoria" class="form-control" >
                                    <option value=""selected>-</option>
                                    <?php foreach ($categorias as $categoria) {
                                        if ($input['id_categoria'] == $categoria['id_categoria']) { ?>
                                            <option value="<?php echo $categoria['id_categoria']; ?>" selected><?php echo $categoria['nombre_categoria']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $categoria['id_categoria']?>"><?php echo $categoria['nombre_categoria'];?></option>
                                        <?php }
                                    };?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="proveedor">Proveedor:</label>
                                <select name="proveedor" id="proveedor" class="form-control select2" data-placeholder="A10000xxZ">
                                    <?php foreach ($proveedores as $proveedor) {
                                        if (isset($input['proveedor']) && $proveedor['cif']==$input['proveedor']) { ?>
                                            <option value="<?php echo $proveedor['cif']; ?>" selected><?php echo $proveedor['cif']; ?></option>
                                        <?php } else { ?>
                                            <option value="<?php echo $proveedor['cif']?>"><?php echo $proveedor['cif'];?></option>
                                        <?php }
                                    };?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="margen">Margen:</label>
                                <input type="text" class="form-control" name="margen" id="margen" value="<?php echo $input['margen'] ?? ''; ?>"/>
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="mb-3">
                                <label for="stock">Stock:</label>
                                <input type="text" class="form-control" name="stock" id="stock" value="<?php echo $input['stock'] ?? ''; ?>"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="col-12 text-right">
                        <a href="/productos" value="" name="reiniciar" class="btn btn-danger">Cancelar</a>
                        <input type="submit" value="Aceptar" name="enviar" class="btn btn-primary ml-2"/>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
