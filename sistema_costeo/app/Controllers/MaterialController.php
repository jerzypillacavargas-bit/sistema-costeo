<?php
namespace App\Controllers;

use App\Models\Material;
use App\Helpers\Csrf; // <--- 1. Importar

class MaterialController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /sistema_costeo/public/login");
            exit;
        }

        $mensaje = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. VERIFICAR TOKEN
            Csrf::verify();

            // Validar Rol Admin
            if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
                die("⛔ ACCESO DENEGADO.");
            }

            $accion = $_POST['accion'] ?? '';

            if ($accion === 'guardar') {
                $id        = isset($_POST['id']) && $_POST['id'] !== '' ? (int)$_POST['id'] : null;
                $codigo    = trim($_POST['codigo'] ?? '');
                $nombre    = trim($_POST['nombre'] ?? '');
                $categoria = trim($_POST['categoria'] ?? '');
                $unidad    = trim($_POST['unidad'] ?? '');
                $precio    = (float)($_POST['precio'] ?? 0);
                $merma     = (float)($_POST['merma_pct'] ?? 0);

                if ($codigo === '' || $nombre === '' || $unidad === '' || $precio <= 0) {
                    $mensaje = 'Datos inválidos.';
                } else {
                    try {
                        Material::save($id, $codigo, $nombre, $categoria, $unidad, $precio, $merma);
                        $mensaje = $id ? 'Actualizado correctamente.' : 'Creado correctamente.';
                    } catch (\Exception $e) {
                        $mensaje = 'Error: ' . $e->getMessage();
                    }
                }
            }

            if ($accion === 'toggle') {
                $id = (int)($_POST['id'] ?? 0);
                $a  = (int)($_POST['activo'] ?? 0);
                if ($id > 0) Material::toggle($id, $a);
            }
        }

        // Paginación
        $q = trim($_GET['q'] ?? '');
        $limite = 10;
        $pagina = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($pagina < 1) $pagina = 1;

        $offset = ($pagina - 1) * $limite;
        $total_registros = Material::count($q);
        $total_paginas = ceil($total_registros / $limite);
        $materiales = Material::getPaginated($q, $limite, $offset);

        require_once __DIR__ . '/../Views/materiales/index.php';
    }
}
?>