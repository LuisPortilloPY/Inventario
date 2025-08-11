<?php

namespace App\Custom\Clase\Rule\Producto;

class Estado
{
    const ACTIVO = 'activo';
    const ELIMINADO = 'eliminado';

    public static $tipos =
    [
        self::ACTIVO,
        self::ELIMINADO,
    ];
}
