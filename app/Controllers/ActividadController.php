<?php
namespace App\Controllers;
use App\Models\Actividad;

class ActividadController
{
    public function index(): void
    {
        $q     = $_GET['q'] ?? '';
        $query = Actividad::query();

        if ($q) {
            $query->where('producto', 'like', "%$q%")
                  ->orWhere('clase',  'like', "%$q%");
        }

        $actividades = $query
            ->select('id','codigo_producto','producto','clase','familia','segmento')
            ->limit(100)
            ->get();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($actividades, JSON_UNESCAPED_UNICODE);
    }
}