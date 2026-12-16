<?php

declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\AuxCountryModel;
use Com\Daw2\Models\ProveedorModel;

class ProveedorController extends BaseController
{
    public function prepStmt4()
    {
        $data = array(
            'titulo' => 'Filtrado de proveedores',
            'breadcrumb' => ['Inicio', 'Consultas simples'],

        );
        $modelo = new ProveedorModel();
        $auxModelo = new AuxCountryModel();
        $data['countries'] = $auxModelo->getAllCountries();
        $data['proveedores'] = $modelo->getFilterBy($_GET);
        $data['lastPage'] = $modelo->getLastPage($_GET);
        $data['page'] = $modelo->getPage($_GET);
        $data['order'] = $modelo->getOrderIndex($_GET);
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $data['input'] = $input;
        //No modificamos la superglobal, la copiamos
        $getPages = $_GET;
        unset($getPages['page']);
        $data['queryParamsPages'] = http_build_query($getPages);
        $getOrder = $_GET;
        unset($getOrder['order']);
        unset($getOrder['sentido']);
        $data['queryParams'] = http_build_query($getOrder);
        $this->view->showViews(array('templates/header.view.php', 'proveedores.php', 'templates/footer.view.php'), $data);
    }

    public function nuevoProveedor(array $input = [], array $errores = []): void
    {
        $data = array(
            'titulo' => 'Nuevo proveedor',
            'breadcrumb' => ['Inicio', 'Consultas simples'],
            'input' => $input,
            'errores' => $errores,
        );
        $auxModelo = new AuxCountryModel();
        $data['countries'] = $auxModelo->getAllCountries();
        if($input=[]){

        }
        $this->view->showViews(array('templates/header.view.php', 'nuevoProveedor.php', 'templates/footer.view.php'), $data);
    }
    public function doNuevoProveedor(): void
    {
    }
    private function checkNuevoProveedor(array $datos, int $id = -1): array
    {
        $errores = [];
        if(empty($datos['cif'])){
            $errores['cif']='Campo obligatorio';
        }
        if(empty($datos['codigo'])){
            $errores['codigo']='Campo obligatorio';
        }
        if(empty($datos['nombre'])){
            $errores['nombre']='Campo obligatorio';
        }
        if(empty($datos['email'])){
            $errores['email']='Campo obligatorio';
        }
        if(!preg_match('/^[\p{L}0-9_]{4,50}$/', $datos['telefono'])){
            $errores['telefono']='Teléfono no válido';
        }
        if(empty($datos['id_country'])){
            $errores['id_country']='Campo obligatorio';
        }
        return $errores;
    }
    public function editProveedor(string $cif, array $input = [], array $errores = []): void
    {
    }
    public function doEditProveedor(string $cif): void
    {
    }
    public function deleteProveedor(string $cif): void
    {
    }
}
