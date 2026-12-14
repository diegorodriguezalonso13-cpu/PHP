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
        $input = filter_var_array($_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $data['input'] = $input;
        //No modificamos la superglobal, la copiamos
        $getPages = $_GET;
        unset($getPages['page']);
        $data['queryParamsPages'] = http_build_query($getPages);
        $this->view->showViews(array('templates/header.view.php', 'proveedores.php', 'templates/footer.view.php'), $data);
    }
}
