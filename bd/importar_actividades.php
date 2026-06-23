<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$pdo = new PDO('mysql:host=127.0.0.1;dbname=suplos_licitaciones;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

echo "Leyendo archivo XLSX...\n";

$archivo     = __DIR__ . '/unspcs-clasificador-de-bienes-y-servicios-de-naciones-unidas-en-espanol.xlsx';
$spreadsheet = IOFactory::load($archivo);
$hoja        = $spreadsheet->getActiveSheet();

$stmt = $pdo->prepare("
    INSERT INTO actividades 
        (codigo_segmento, segmento, codigo_familia, familia, codigo_clase, clase, codigo_producto, producto)
    VALUES 
        (:codigo_segmento, :segmento, :codigo_familia, :familia, :codigo_clase, :clase, :codigo_producto, :producto)
");

$total    = 0;
$primera  = true;

$pdo->beginTransaction();

foreach ($hoja->getRowIterator() as $row) {
    // Saltar encabezado
    if ($primera) { $primera = false; continue; }

    $celdas = $row->getCellIterator();
    $celdas->setIterateOnlyExistingCells(false);

    $cols = [];
    foreach ($celdas as $celda) {
        $cols[] = $celda->getValue();
        if (count($cols) >= 8) break;
    }

    if (empty($cols[0])) continue;

    $stmt->execute([
        ':codigo_segmento' => (int)($cols[0] ?? 0),
        ':segmento'        => (string)($cols[1] ?? ''),
        ':codigo_familia'  => (int)($cols[2] ?? 0),
        ':familia'         => (string)($cols[3] ?? ''),
        ':codigo_clase'    => (int)($cols[4] ?? 0),
        ':clase'           => (string)($cols[5] ?? ''),
        ':codigo_producto' => (int)($cols[6] ?? 0),
        ':producto'        => (string)($cols[7] ?? ''),
    ]);

    $total++;

    if ($total % 500 === 0) {
        $pdo->commit();
        $pdo->beginTransaction();
        echo "Insertadas $total filas...\n";
    }
}

$pdo->commit();
echo "✅ Listo. Total insertadas: $total filas.\n";