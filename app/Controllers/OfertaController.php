<?php
namespace App\Controllers;

use App\Models\Oferta;
use App\Models\OfertaDocumento;
use App\Helpers\ConsecutivoHelper;

class OfertaController
{
    /** GET /api/ofertas */
    public function index(): void
    {
        $perPage     = 10;
        $page        = (int)($_GET['page'] ?? 1);
        $consecutivo = $_GET['consecutivo'] ?? '';
        $objeto      = $_GET['objeto']      ?? '';
        $descripcion = $_GET['descripcion'] ?? '';

        $query = Oferta::query();
        if ($consecutivo) $query->where('consecutivo', 'like', "%$consecutivo%");
        if ($objeto)      $query->where('objeto',      'like', "%$objeto%");
        if ($descripcion) $query->where('descripcion', 'like', "%$descripcion%");

        $total   = $query->count();
        $ofertas = $query->orderBy('id', 'desc')
                         ->offset(($page - 1) * $perPage)
                         ->limit($perPage)
                         ->get();

        $this->json(['data' => $ofertas, 'total' => $total, 'page' => $page, 'per_page' => $perPage]);
    }

    /** GET /api/ofertas/show?id=X */
    public function show(): void
    {
        $id     = (int)($_GET['id'] ?? 0);
        $oferta = Oferta::with(['documentos', 'actividad'])->find($id);

        if (!$oferta) { $this->json(['error' => 'No encontrada'], 404); return; }
        $this->json($oferta);
    }

    /** POST /api/ofertas/store */
    public function store(): void
    {
        $data   = $this->input();
        $errors = $this->validate($data);

        if ($errors) { $this->json(['errors' => $errors], 422); return; }

        $oferta = new Oferta($data);
        $oferta->consecutivo = ConsecutivoHelper::generate();
        $oferta->estado      = 'activo';
        $oferta->save();

        $this->json([
            'message'      => 'Oferta creada',
            'id'           => $oferta->id,
            'consecutivo'  => $oferta->consecutivo
        ], 201);
    }

    /** POST /api/ofertas/update */
    public function update(): void
    {
        $id     = (int)($_POST['id'] ?? 0);
        $data   = $_POST;
        $oferta = Oferta::find($id);

        if (!$oferta) { $this->json(['error' => 'No encontrada'], 404); return; }

        $errors    = $this->validate($data);
        $docsExist = OfertaDocumento::where('licitacion_id', $id)->count();
        $docsNuevos = isset($_FILES['archivos']) ? count(array_filter($_FILES['archivos']['name'])) : 0;

        if ($docsExist === 0 && $docsNuevos === 0) {
            $errors['documentos'] = 'Debe cargar al menos 1 documento.';
        }

        if ($errors) { $this->json(['errors' => $errors], 422); return; }

        $oferta->fill($data)->save();

        if ($docsNuevos > 0) $this->saveDocuments($id, $data);

        $this->json(['message' => 'Oferta actualizada']);
    }

    /** GET /api/ofertas/export */
    public function export(): void
    {
        $query = Oferta::query();
        if (!empty($_GET['consecutivo'])) $query->where('consecutivo', 'like', '%'.$_GET['consecutivo'].'%');
        if (!empty($_GET['objeto']))      $query->where('objeto',      'like', '%'.$_GET['objeto'].'%');
        if (!empty($_GET['descripcion'])) $query->where('descripcion', 'like', '%'.$_GET['descripcion'].'%');

        $ofertas = $query->orderBy('id', 'desc')->get();

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="ofertas_'.date('Ymd').'.xls"');
        echo "\xEF\xBB\xBF";
        echo "Consecutivo\tObjeto\tDescripción\tFecha Inicio\tFecha Cierre\tEstado\n";
        foreach ($ofertas as $o) {
            echo "{$o->consecutivo}\t{$o->objeto}\t{$o->descripcion}\t{$o->fecha_inicio}\t{$o->fecha_cierre}\t{$o->estado}\n";
        }
        exit;
    }

    // ── Privados ─────────────────────────────────────────────

    private function validate(array $data): array
    {
        $e = [];
        if (empty(trim($data['objeto'] ?? '')))         $e['objeto']       = 'Requerido.';
        elseif (mb_strlen($data['objeto']) > 150)       $e['objeto']       = 'Máximo 150 caracteres.';
        if (empty(trim($data['descripcion'] ?? '')))    $e['descripcion']  = 'Requerida.';
        elseif (mb_strlen($data['descripcion']) > 400)  $e['descripcion']  = 'Máximo 400 caracteres.';
        if (!in_array($data['moneda'] ?? '', ['COP','USD','EUR']))
                                                        $e['moneda']       = 'Valor inválido.';
        if (empty($data['presupuesto']) || !is_numeric($data['presupuesto']) || $data['presupuesto'] <= 0)
                                                        $e['presupuesto']  = 'Debe ser mayor a 0.';
        if (empty($data['actividad_id']))               $e['actividad_id'] = 'Requerida.';
        if (empty($data['fecha_inicio']))               $e['fecha_inicio'] = 'Requerida.';
        if (empty($data['hora_inicio']))                $e['hora_inicio']  = 'Requerida.';
        if (empty($data['fecha_cierre']))               $e['fecha_cierre'] = 'Requerida.';
        if (empty($data['hora_cierre']))                $e['hora_cierre']  = 'Requerida.';

        if (empty($e['fecha_inicio']) && empty($e['fecha_cierre'])) {
            $inicio = strtotime(($data['fecha_inicio'] ?? '') . ' ' . ($data['hora_inicio'] ?? ''));
            $cierre = strtotime(($data['fecha_cierre'] ?? '') . ' ' . ($data['hora_cierre'] ?? ''));
            if ($inicio >= $cierre)
                $e['fecha_cierre'] = 'Debe ser posterior a fecha/hora de inicio.';
        }
        return $e;
    }

    private function saveDocuments(int $ofertaId, array $data): void
    {
        $uploadDir = __DIR__ . '/../../public/uploads/';
    
        if (!isset($_FILES['archivos'])) return;
    
        foreach ($_FILES['archivos']['name'] as $i => $nombre) {
            if (empty($nombre)) continue;
            $ext = strtolower(pathinfo($nombre, PATHINFO_EXTENSION));
            if (!in_array($ext, ['pdf', 'zip'])) continue;
    
            $filename = uniqid('doc_') . '.' . $ext;
            move_uploaded_file($_FILES['archivos']['tmp_name'][$i], $uploadDir . $filename);
    
            OfertaDocumento::create([
                'licitacion_id' => $ofertaId,
                'titulo'        => $data['doc_titulo'][$i]      ?? $nombre,
                'descripcion'   => $data['doc_descripcion'][$i] ?? '',
                'archivo'       => 'uploads/' . $filename,
            ]);
        }
    }
    private function input(): array
    {
        $raw  = file_get_contents('php://input');
        $json = json_decode($raw, true);
        return $json ?? array_merge($_POST, $_GET);
    }

    private function json($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}