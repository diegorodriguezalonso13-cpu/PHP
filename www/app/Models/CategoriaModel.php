<?php
declare(strict_types=1);
namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class CategoriaModel extends BaseDbModel
{
    public function getAllCategorias():array
    {
        $sql = " SELECT * FROM categoria ";
        $stmt= $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

}