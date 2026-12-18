<?php

declare(strict_types=1);

namespace Com\Daw2\Controllers;

use Com\Daw2\Core\BaseController;
use Com\Daw2\Libraries\Mensaje;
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
            'errors' => $errores,
        );
        $auxModelo = new AuxCountryModel();
        $data['countries'] = $auxModelo->getAllCountries();
        $this->view->showViews(array('templates/header.view.php', 'nuevoProveedor.php', 'templates/footer.view.php'), $data);
    }
    public function doNuevoProveedor(): void
    {
        $errores = $this->checkNuevoProveedor($_POST);
        if ($errores !== []) {
            $this->nuevoProveedor(filter_var_array($_POST, FILTER_SANITIZE_FULL_SPECIAL_CHARS), $errores);
        } else {
            $modelo = new ProveedorModel();
            $_POST['website']="";
            $anadir = $modelo->addProveedor($_POST);
            if ($anadir) {
                $mensaje = new Mensaje('Proveedor creado correctamente', Mensaje::SUCCESS, 'Éxito');
                $this->addFlashMessage($mensaje);
                header('Location: /proveedores');
            } else {
                $mensaje = new Mensaje('No se ha podido crear el proveedor', Mensaje::ERROR, 'No creado');
                $this->addFlashMessage($mensaje);
            }
        }
    }
    private function checkNuevoProveedor(array $datos, int $id = -1): array
    {
        $errores = [];
        $proveedorModel = new ProveedorModel();
        $countryModel = new AuxCountryModel();
        if (empty($datos['cif'])) {
            $errores['cif'] = 'Campo obligatorio';
        } elseif (!preg_match('/^[ABEFGHJNW][0-9]{7}[\p{L}0-9]$/', $datos['cif'])) {
            $errores['cif'] = 'CIF no válido';
        } elseif ($proveedorModel->findByCif($datos['cif'])) {
            $errores['cif'] = 'CIF ya en uso';
        }

        if (empty($datos['codigo'])) {
            $errores['codigo'] = 'Campo obligatorio';
        } elseif (!preg_match('/^.{3,10}$/u', $datos['codigo'])) {
            $errores['codigo'] = 'Código no válido, debe tener entre 3 y 10 caracteres';
        } elseif ($proveedorModel->findByCodigo($datos['codigo'])) {
            $errores['codigo'] = 'Código ya en uso';
        }

        if (empty($datos['nombre'])) {
            $errores['nombre'] = 'Campo obligatorio';
        } elseif (!preg_match('/^.{3,255}$/u', $datos['nombre'])) {
            $errores['nombre'] = 'Nombre no válido';
        }
        if (!empty($datos['direccion'])) {
            if (mb_strlen($datos['direccion']) > 255) {
                $errores['direccion'] = 'tamaño máximo 255 caracteres';
            }
        }
        if (empty($datos['email'])) {
            $errores['email'] = 'Campo obligatorio';
        } elseif (!filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
            $errores['email'] = 'Correo no válido';
        }
        if(!empty($datos['telefono'])) {
            if (!preg_match('/(^[0-9]{9}$)|(^\+[0-9]{11}$)/', $datos['telefono'])) {
                $errores['telefono'] = 'Teléfono no válido';
            }
        }
        if (empty($datos['id_country'])) {
            $errores['id_country'] = 'Campo obligatorio';
        } elseif (!$countryModel->find((int)$datos['id_country'])) {
            $errores['id_country'] = 'No existe el país seleccionado';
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
