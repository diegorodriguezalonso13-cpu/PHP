<?php

declare(strict_types=1);

namespace Com\Daw2\Models;

use Com\Daw2\Core\BaseDbModel;

class ProductosModel extends BaseDbModel
{
    private const array ORDER_FIELDS = ['nombre','coste','p.id_categoria','proveedor','margen','stock'];
    private const DEFAULT_ORDER_INDEX = 1;
    private const DEFAULT_ITEMS_QUANTITY = 20;
    private const SELECT = "SELECT p.*,c.nombre_categoria";
    private const SELECT_COUNT = "SELECT COUNT(*) as total";
    private const string FROM = " FROM producto p LEFT JOIN categoria c ON c.id_categoria = p.id_categoria";
    public function getProductos(): array
    {
        $sql = self::SELECT;
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
    public function getProducto(int $id): array
    {
        $sql = self::SELECT . self::FROM . " WHERE id_producto=:id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
    private function filters(array $filtros): array
    {
            $sql = self::FROM;
            $values = [];
            $condiciones = [];
        if (!empty($filtros['nombre'])) {
            $condiciones[] = " nombre LIKE :nombre ";
            $values["nombre"] = "%" . $filtros['nombre'] . "%";
        }
        if (!empty($filtros['codigo'])) {
            $condiciones[] = " p.codigo LIKE :codigo ";
            $values["codigo"] = "%" . $filtros['codigo'] . "%";
        }
        if (!empty($filtros['costeMax'])) {
            $condiciones[] = " coste <= :costeMax ";
            $values["costeMax"] = $filtros['costeMin'];
        }
        if (!empty($filtros['costeMin'])) {
            $condiciones[] = " coste >= :costeMin ";
            $values["costeMin"] = $filtros['costeMin'];
        }
        if (!empty($filtros['id_categoria'])) {
            $condiciones[] = " p.id_categoria = :id_categoria ";
            $values["id_categoria"] = $filtros['id_categoria'];
        }
        if (!empty($filtros['margenMax'])) {
            $condiciones[] = " margen <= :margenMax ";
            $values["margenMax"] = $filtros['margenMax'];
        }
        if (!empty($filtros['margenMin'])) {
            $condiciones[] = " margen >= :margenMin ";
            $values["margenMin"] = $filtros['margenMin'];
        }
        if (!empty($filtros['stockMax'])) {
            $condiciones[] = " stock <= :stockMax ";
            $values["stockMax"] = $filtros['stockMax'];
        }
        if (!empty($filtros['stockMin'])) {
            $condiciones[] = " stock >= :stockMin ";
            $values["stockMin"] = $filtros['stockMin'];
        }
        if (!empty($filtros['proveedor']) && is_array($filtros['proveedor'])) {
            $proveedores = [];
            $i = 1;
            foreach ($filtros['proveedor'] as $idCountry) {
                $proveedores[":proveedor{$i}"] = $idCountry;
                $i++;
            }
            $claves = array_keys($proveedores);
            $condiciones[] =  "p.proveedor IN (" . implode(", ", $claves) . ")";
            $values = array_merge($values, $proveedores);
        }



        if (!empty($condiciones)) {
            $sql .= " WHERE " . implode(" AND ", $condiciones);
        }
        $sentido = !empty($filtros['sentido']) && $filtros['sentido'] === 'desc' ? 'DESC' : 'ASC';
        $sql .= " ORDER BY " . self::ORDER_FIELDS[$this->getOrderIndex($filtros) - 1] . " $sentido";
        return ['sql' => $sql, 'values' => $values];
    }
    public function getFilterProducts(array $filtros): array
    {
        $aux = $this->filters($filtros);
        $sql = self::SELECT . $aux['sql'];
        $values = $aux['values'];
        $paginaActual = $this->getCurrentPage($filtros);
        $inicio = self::DEFAULT_ITEMS_QUANTITY * ($paginaActual - 1);
        $sql .= " LIMIT " . $inicio . " ," . self::DEFAULT_ITEMS_QUANTITY;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll();
    }
    public function getNumeroRegistros(array $filtros): int
    {
        $aux = $this->filters($filtros);
        $sql = self::SELECT_COUNT . $aux['sql'];
        $values = $aux['values'];
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchColumn(0);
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
    public function getCurrentPage(array $filtros): int
    {
        return (!empty($filtros['page']) && filter_var($filtros['page'], FILTER_VALIDATE_INT)) ? (int)$filtros['page'] : 1;
    }
    public function getLastPage(array $filtros): int
    {
        $lastPage = (int)ceil($this->getNumeroRegistros($filtros) / self::DEFAULT_ITEMS_QUANTITY);
        return $lastPage;
    }
}
