<?php
namespace App\Controllers;

use App\Models\Producto;
use App\Models\Material;
use App\Models\Puesto;
use App\Models\Orden; 
use App\Helpers\Csrf; // <--- 1. Importar

class ProductoController {

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /sistema_costeo/public/login");
            exit;
        }
        
        $mensaje = '';
        $producto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. VERIFICAR TOKEN
            Csrf::verify();

            // Protección de Rol (Opcional: Si quieres que solo admin edite productos)
            if ($_SESSION['rol'] !== 'admin') { die("Acceso denegado"); }

            $accion = $_POST['accion'] ?? '';

            if ($accion === 'guardar_producto') {
                $id  = isset($_POST['producto_id']) && $_POST['producto_id'] !== '' ? (int)$_POST['producto_id'] : null;
                $sku = trim($_POST['sku'] ?? '');
                $nom = trim($_POST['nombre'] ?? '');
                $uni = trim($_POST['unidad'] ?? '');
                
                // Subida de Imagen
                $imagenNombre = null;
                if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                    $nombreTmp = $_FILES['imagen']['tmp_name'];
                    $nombreOrg = $_FILES['imagen']['name'];
                    $ext = strtolower(pathinfo($nombreOrg, PATHINFO_EXTENSION));
                    $permitidos = ['jpg', 'jpeg', 'png', 'webp'];
                    if (in_array($ext, $permitidos)) {
                        $nuevoNombre = uniqid('prod_', true) . '.' . $ext;
                        $destino = __DIR__ . '/../../public/uploads/' . $nuevoNombre;
                        if (move_uploaded_file($nombreTmp, $destino)) {
                            $imagenNombre = $nuevoNombre;
                        }
                    }
                }

                if ($sku && $nom && $uni) {
                    $newId = Producto::save($id, $sku, $nom, $uni, $imagenNombre);
                    header("Location: /sistema_costeo/public/productos?id=" . $newId);
                    exit;
                } else {
                    $mensaje = 'Datos incompletos.';
                }
            }

            if ($accion === 'agregar_material') {
                $pid = (int)$_POST['producto_id'];
                $mid = (int)$_POST['material_id'];
                $cant = (float)$_POST['cantidad_por_unidad'];
                if ($pid && $mid && $cant > 0) {
                    Producto::addMaterial($pid, $mid, $cant);
                }
            }
            if ($accion === 'eliminar_pm') {
                Producto::removeMaterial((int)$_POST['producto_id'], (int)$_POST['material_id']);
            }

            if ($accion === 'agregar_operacion') {
                $pid = (int)$_POST['producto_id'];
                $puesto_id = (int)$_POST['puesto_id'];
                $min = (float)$_POST['minutos_por_unidad'];
                if ($pid && $puesto_id && $min > 0) {
                    Producto::addOperacion($pid, $puesto_id, $min);
                }
            }
            if ($accion === 'eliminar_po') {
                Producto::removeOperacion((int)$_POST['producto_id'], (int)$_POST['puesto_id']);
            }
        }

        // Cargar datos
        $productos = Producto::getAll(); 
        $materiales = Material::getAll(); 
        $puestos = Puesto::getAll();

        $producto = null;
        $listaBOM = [];
        $listaOP  = [];
        $costos   = ['mat'=>0,'mo'=>0,'cif'=>0,'total'=>0, 'cif_pct'=>0];

        if ($producto_id) {
            $producto = Producto::getById($producto_id);
            if ($producto) {
                $listaBOM = Producto::getMateriales($producto_id);
                $listaOP  = Producto::getOperaciones($producto_id);
                $costos   = Orden::calcularCostos($producto_id); 
            }
        }

        require_once __DIR__ . '/../Views/productos/index.php';
    }
}
?>