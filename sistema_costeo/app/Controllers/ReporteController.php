<?php
namespace App\Controllers;

use App\Models\Orden;
use App\Models\Producto;

class ReporteController {
    
    public function index() {
        // 1. Seguridad
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        // 2. Obtener Filtros
        $f_desde = $_GET['desde'] ?? date('Y-m-01');
        $f_hasta = $_GET['hasta'] ?? date('Y-m-d');
        $f_prod  = isset($_GET['prod']) ? (int)$_GET['prod'] : 0;
        $accion  = $_GET['accion'] ?? '';

        // 3. LOGICA DE EXPORTACIÓN CSV (Si se pide)
        if ($accion === 'export_csv') {
            $this->exportarCSV($f_desde, $f_hasta, $f_prod);
            exit; // Importante: detener script aquí para que no baje HTML
        }

        // 4. LOGICA DE VISTA (Si no es CSV)
        
        // A) Lista para el dropdown de filtros
        $productos = Producto::getAll();

        // B) Lista de Órdenes (Reusamos el método listar de Orden)
        $ordenes = Orden::listar($f_desde, $f_hasta, $f_prod);

        // C) Costo unitario "al vuelo" (Calculamos uno por uno)
        $costosProductos = [];
        foreach ($productos as $p) {
            $c = Producto::getCostosDetallados((int)$p['id']);
            $costosProductos[] = [
                'sku'    => $p['sku'],
                'nombre' => $p['nombre'],
                'mat'    => $c['mat'],
                'mo'     => $c['mo'],
                'cif'    => $c['cif'],
                'total'  => $c['total']
            ];
        }

        // 5. Cargar Vista
        require_once __DIR__ . '/../Views/reportes/index.php';
    }

    // Función privada para manejar la descarga del archivo
    private function exportarCSV($desde, $hasta, $prodId) {
        // Obtenemos los datos usando el mismo modelo
        $rows = Orden::listar($desde, $hasta, $prodId);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reporte_ordenes.csv');

        $out = fopen('php://output', 'w');

        // BOM para Excel
        fwrite($out, "\xEF\xBB\xBF");

        // Encabezados
        fputcsv($out, ['Codigo OP','Fecha','SKU','Producto','Cantidad','Unitario','Total'], ';');

        // Filas
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['codigo'],
                $r['fecha'],
                $r['sku'],
                $r['producto'],
                (int)$r['cantidad'],
                number_format($r['unitario'], 2, ',', ''),
                number_format($r['costo_total_est'], 2, ',', '') // Ojo: en el modelo se llama 'costo_total_est'
            ], ';');
        }

        fclose($out);
    }
}
?>