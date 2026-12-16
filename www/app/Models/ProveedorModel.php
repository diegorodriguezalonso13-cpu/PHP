<?php

declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProveedorModel extends BaseDbModel
{
    private const array ORDER_FIELDS = ['p.cif','p.codigo','p.nombre','p.telefono','ac.country_name','num_productos'];
    private const DEFAULT_ORDER_INDEX = 1;
    private const DEFAULT_ITEMS_QUANTITY = 20;
    private const SELECT = "SELECT p.*,ac.country_name,COUNT(pro.proveedor) AS num_productos";
    private const SELECT_COUNT = "SELECT COUNT(*)";
    private const FROM_COUNT = " FROM proveedor p";
    private const FROM = " FROM proveedor p LEFT JOIN aux_countries ac ON ac.id=p.id_country LEFT JOIN producto pro ON pro.proveedor=p.cif";
    private array $allowedFields = ['username', 'salarioBruto', 'retencionIRPF', 'activo', 'id_rol', 'id_country'];
    public function getAllProveedores(): array
    {
        $sql = " SELECT * FROM proveedor ORDER BY cif ASC ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    private function filters(array $filtros, bool $paginado): array
    {
        $sql = self::FROM;
        $sqlCount = self::FROM_COUNT;
        $values = [];
        $condiciones = [];
        if (!empty($filtros['cif'])) {
            $condiciones[] = " cif LIKE :cif ";
            $values["cif"] = "%" . $filtros['cif'] . "%";
        }
        if (!empty($filtros['nombre'])) {
            $condiciones[] = " nombre LIKE :nombre ";
            $values["nombre"] = "%" . $filtros['nombre'] . "%";
        }
        if (!empty($filtros['codigo'])) {
            $condiciones[] = " p.codigo LIKE :codigo ";
            $values["codigo"] = "%" . $filtros['codigo'] . "%";
        }
        if (!empty($filtros['id_country']) && is_array($filtros['id_country'])) {
            $countries = [];
            $i = 1;
            foreach ($filtros['id_country'] as $idCountry) {
                $countries[":id_country{$i}"] = $idCountry;
                $i++;
            }
            $claves = array_keys($countries);
            $condiciones[] =  "p.id_country IN (" . implode(", ", $claves) . ")";
            $values = array_merge($values, $countries);
        }
        if (!empty($filtros['min_cantidad'])) {
            $condiciones[] = " :min_cantidad <= (SELECT COUNT(*) FROM producto pro2 WHERE pro2.proveedor = p.cif) ";
            $values["min_cantidad"] = $filtros['min_cantidad'];
        }
        if (!empty($filtros['max_cantidad'])) {
            $condiciones[] = " :max_cantidad >=(SELECT COUNT(*) FROM producto pro2 WHERE pro2.proveedor = p.cif) ";
            $values["max_cantidad"] = $filtros['max_cantidad'];
        }

        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
            $sqlCount .= " WHERE " . implode(" AND ", $condiciones);
        }
        $sql .= " GROUP BY p.cif";
        $sentido = !empty($filtros['sentido']) && $filtros['sentido'] === 'desc' ? 'DESC' : 'ASC';
        $sql .= " ORDER BY " . self::ORDER_FIELDS[$this->getOrderIndex($filtros) - 1] . " $sentido";

        return ['sql' => $sql, 'values' => $values,'sqlCount' => $sqlCount];
    }
    public function getFilterBy(array $filtros): array
    {

        $aux = $this->filters($filtros, false);
        $sql = self::SELECT . $aux['sql'];
        $values = $aux['values'];
        $paginaActual = $this->getPage($filtros);
        $inicio = self::DEFAULT_ITEMS_QUANTITY * ($paginaActual - 1);
        $sql .= " LIMIT " . $inicio . " ," . self::DEFAULT_ITEMS_QUANTITY;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll();
    }
    public function getNumeroRegistros(array $filtros): int
    {

        $aux = $this->filters($filtros, true);
        $sql = self::SELECT_COUNT . $aux['sqlCount'];
        $values = $aux['values'];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return (int)$stmt->fetchColumn();
    }
    public function getLastPage(array $filtros): int
    {
        return (int)ceil($this->getNumeroRegistros($filtros) / self::DEFAULT_ITEMS_QUANTITY);
    }
    public function getPage(array $filtros): int
    {
        return (!empty($filtros['page']) && filter_var($filtros['page'], FILTER_VALIDATE_INT)) ? (int)$filtros['page'] : 1;
    }
    public function getOrderIndex(array $filtros): int
    {
        if (empty($filtros['order'])) {
            return self::DEFAULT_ORDER_INDEX;
        } elseif (filter_var($filtros['order'], FILTER_VALIDATE_INT) === false || $filtros['order'] < 1 || $filtros['order'] > count(self::ORDER_FIELDS)) {
            return self::DEFAULT_ORDER_INDEX;
        } else {
            return (int)$filtros['order'];
        }
    }


}
