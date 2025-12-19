<?php
namespace App\Controllers;

use App\Config\Database;
use App\Helpers\Csrf; // <--- 1. Importar

class CifController {
    
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /sistema_costeo/public/login");
            exit;
        }

        $mensaje = '';
        $pdo = Database::connect();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. VERIFICAR TOKEN
            Csrf::verify();

            if ($_SESSION['rol'] !== 'admin') { die("Acceso denegado"); }

            $nuevo_cif = (float)$_POST['cif_porcentaje'];
            $st = $pdo->prepare("UPDATE parametros SET cif_porcentaje = ? WHERE id = 1");
            $st->execute([$nuevo_cif]);
            $mensaje = 'Porcentaje actualizado correctamente.';
        }

        $cif_actual = (float)$pdo->query("SELECT cif_porcentaje FROM parametros WHERE id=1")->fetchColumn();

        require_once __DIR__ . '/../Views/cif/index.php';
    }
}
?>