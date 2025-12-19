<?php
namespace App\Controllers;

use App\Models\Orden;
use App\Models\Producto;
use App\Helpers\Csrf; // <--- 1. Importar

class OrdenController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /sistema_costeo/public/login");
            exit;
        }

        $mensaje = '';
        $ordCreada = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. VERIFICAR TOKEN (Funciona para Form y para Fetch AJAX)
            Csrf::verify();

            $accion = $_POST['accion'] ?? '';

            // Crear Orden
            if ($accion === 'crear_op') {
                $prod_id = (int)($_POST['producto_id'] ?? 0);
                $cant    = (int)($_POST['cantidad'] ?? 0);
                $fecha   = $_POST['fecha'] ?? date('Y-m-d');
                $estado  = $_POST['estado'] ?? 'Inicialización';

                if ($prod_id > 0 && $cant > 0) {
                    $costos = Orden::calcularCostos($prod_id); 
                    $costos['mat_total'] = $costos['mat'] * $cant;
                    $costos['mo_total']  = $costos['mo'] * $cant;
                    $costos['cif_total'] = $costos['cif'] * $cant;
                    $costos['total']     = $costos['total'] * $cant;

                    try {
                        $idOrd = Orden::crear($prod_id, $cant, $fecha, $estado, $costos);
                        $codigo = Orden::getCodigoById($idOrd);
                        $ordCreada = $codigo;
                    } catch (\Exception $e) {
                        $mensaje = "Error: " . $e->getMessage();
                    }
                } else {
                    $mensaje = "Selecciona producto y cantidad válida.";
                }
            }

            // AJAX Kanban
            if ($accion === 'actualizar_estado') {
                $oid = (int)($_POST['orden_id'] ?? 0);
                $est = $_POST['estado'] ?? '';
                if ($oid > 0 && $est) {
                    $ok = Orden::actualizarEstado($oid, $est);
                    echo json_encode(['ok' => $ok]);
                    exit; 
                }
            }
        }

        // Filtros y listados
        $f_desde = $_GET['desde'] ?? date('Y-m-01');
        $f_hasta = $_GET['hasta'] ?? date('Y-m-t');
        $f_prod  = (int)($_GET['prod'] ?? 0);

        $ordenes = Orden::listar($f_desde, $f_hasta, $f_prod);
        $productos = Producto::getAll();

        // Kanban Data
        $allKanban = Orden::getKanbanData();
        $kanban = [
            'Inicialización' => [],
            'En proceso' => [],
            'Terminado' => []
        ];
        $cntIni = 0; $cntProc = 0; $cntTerm = 0;

        foreach ($allKanban as $k) {
            $st = $k['estado'];
            if (isset($kanban[$st])) {
                $kanban[$st][] = $k;
                if($st=='Inicialización') $cntIni++;
                if($st=='En proceso') $cntProc++;
                if($st=='Terminado') $cntTerm++;
            }
        }

        $ok = !empty($ordCreada);
        require_once __DIR__ . '/../Views/ordenes/index.php';
    }
}
?>