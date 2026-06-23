<?php
namespace App\Helpers;
use App\Models\Oferta;

class ConsecutivoHelper
{
    /**
     * Genera formato O-0001-25
     */
    public static function generate(): string
    {
        $ultimo = Oferta::max('id') ?? 0;
        $numero = str_pad($ultimo + 1, 4, '0', STR_PAD_LEFT);
        $anio   = date('y');
        return "O-{$numero}-{$anio}";
    }
}