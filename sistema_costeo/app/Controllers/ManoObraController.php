<?php
namespace App\Controllers;

use App\Models\Puesto;

class ManoObraController {
    
    public function index() {
        // 1. Seguridad
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        $mensaje = '';

        // 2. Procesar Acciones (POST)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $accion = $_POST['accion'] ?? '';

            // --- GUARDAR ---
            if ($accion === 'guardar') {
                $id     = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
                $nombre = trim($_POST['nombre'] ?? '');
                $tarifa = (float)($_POST['tarifa_hora'] ?? 0);

                if ($nombre === '' || $tarifa <= 0) {
                    $mensaje = 'Datos inválidos. Revisa nombre y tarifa (>0).';
                } else {
                    try {
                        Puesto::save($id, $nombre, $tarifa);
                        $mensaje = $id ? 'Puesto actualizado.' : 'Puesto creado.';
                    } catch (\Exception $e) {
                        $mensaje = 'Error al guardar: ' . $e->getMessage();
                    }
                }
            }

            // --- TOGGLE (ACTIVAR/DESACTIVAR) ---
            if ($accion === 'toggle') {
                $id = (int)($_POST['id'] ?? 0);
                $a  = (int)($_POST['activo'] ?? 0);
                if ($id > 0) {
                    Puesto::toggle($id, $a);
                    $mensaje = $a ? 'Puesto activado.' : 'Puesto desactivado.';
                }
            }
        }

        // 3. Obtener Datos (GET)
        $q = trim($_GET['q'] ?? '');
        $puestos = Puesto::getAll($q);

        // 4. Cargar Vista
        require_once __DIR__ . '/../Views/mano_obra/index.php';
    }
}
?>