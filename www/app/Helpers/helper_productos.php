<?php

declare(strict_types=1);

if (!function_exists('cabeceraProductos')) {
    function cabeceraProductos(array $cabeceras, int $currentOrder = 1, string $sentido = null, string $queryParams = '', ?string $baseUrl = null): string
    {
        $result = '<thead><tr>';
        if ($baseUrl === null) {
            $baseUrl = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        }
        $i = 1;
        foreach ($cabeceras as $value) {
            $urlOrdenacion = "{$baseUrl}?order={$i}";
            //Primero un if ara comprobar qué campo se ordena(1,...) y si no está descendente para añadirlo
            if ($currentOrder === $i && $sentido === null | $sentido !== 'desc') {
                $urlOrdenacion .= '&sentido=desc';
            }
            //Luego añades los parámetros del were
            $urlOrdenacion .= "&$queryParams";
            //Sigues abriendo un titulo de campo donde metes un enlace a los filtros
            $result .= '<th>' . "<a href=\"$urlOrdenacion\">$value</a>";
            //Cerca del final otro if que le añade al campo que se ordena un icono
            if ($currentOrder === $i) {
                $result .= ($sentido === null || $sentido !== 'desc') ? ' <i class="fas fa-sort-amount-down-alt"></i>' : ' <i class="fas fa-sort-amount-up-alt"></i>';
            }
            //Finalizas cerrando titulo y sumando al indice para pasar al siguiente campo
            $result .= '</th>';
            $i++;
        }
        $result .= '</tr></thead>';
        return $result;
    }
}
