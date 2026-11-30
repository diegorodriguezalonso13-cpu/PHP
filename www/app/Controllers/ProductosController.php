<?php

declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Models\CategoriaModel;
use Com\Daw2\Models\ProductosModel;
use Com\Daw2\Models\ProveedorModel;

class ProductosController extends BaseController
{
    public function prepStmt3(): void
    {
        $data = array(
            'titulo' => 'Filtrado de productos',
            'breadcrumb' => ['Inicio', 'Consultas simples'],

        );
        $model = new ProductosModel();
        $categModel = new CategoriaModel();
        $provModel = new ProveedorModel();
        $data['productos'] = $model->getFilterProducts($_GET);
        $data['categorias'] = $categModel->getAllCategorias();
        $data['proveedores'] = $provModel->getAllProveedores();
        $data['currentPage'] = $model->getCurrentPage($_GET);
        $data['lastPage'] = $model->getLastPage($_GET);
        $data['order'] = $model->getOrderIndex($_GET);
        $data['baseUrl'] = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $data['input'] = $input;
        $getOrden = $_GET;
        unset($getOrden['order']);
        unset($getOrden['sentido']);
        $data['queryParams'] = http_build_query($getOrden);
        $getPage = $_GET;
        unset($getPage['page']);
        $data['queryParamsPage'] = http_build_query($getPage);
        $this->view->showViews(array('templates/header.view.php', 'productos.php', 'templates/footer.view.php'), $data);
    }

    public function nuevoProducto(): void
    {
    }
    public function doNuevoProducto(): void
    {
        $errores = $this->checkProducto($_POST);
    }
    public function editarProducto(int $id, array $input = [], array $errores = []): void
    {
        $data = array(
            'titulo' => 'Edición de productos',
            'breadcrumb' => ['Inicio', 'Edición'],
            'input' => $input,
            'errores' => $errores,
        );
        $categModel = new CategoriaModel();
        $provModel = new ProveedorModel();
        $data['categorias'] = $categModel->getAllCategorias();
        $data['proveedores'] = $provModel->getAllProveedores();
        if ($input == []) {
            $model = new ProductosModel();
            $data['input'] = $model->getProducto($id);
        }else{
            header("Location: /productos");
        }
        $this->view->showViews(array('templates/header.view.php', 'editarProducto.php', 'templates/footer.view.php'), $data);
    }
    public function doEditarProducto(int $id): void
    {
        $errores = $this->checkProducto($_POST, $id);
    }
    public function checkProducto(array $datos, int $id = -1): array
    {
        $errores = [];
        if (empty($datos['nombre'])) {
            $errores['nombre'] = 'Campo obligatorio';
        } elseif (!preg_match('/^[\p{L}0-9_]{5,20}$/', $datos['nombre'])) {
            $errores['nombre'] = 'Nombre no apto';
        }
        if (empty($errores['codigo'])) {
            $errores['codigo'] = 'Campo obligatorio';
        }
        return $errores;
    }
    public function eliminarProducto(int $id): void
    {
    }
}
