<?php
namespace App\Controllers;

use App\Models\Producto;
use App\Models\Orden;
use App\Models\Parametro;

class HomeController {
    
    public function index() {
        // 1. SEGURIDAD (Corte B del auth.php)
        if (!isset($_SESSION['user_id'])) {
            header("Location: /login");
            exit;
        }

        // 2. OBTENER DATOS (Usando los modelos que acabamos de crear)
        
        // Métricas básicas
        $productos_activos = Producto::countActivos();
        $cif_pct = Parametro::getCIF();
        
        // Fechas
        $primer_dia_mes = date('Y-m-01');
        $hoy = date('Y-m-d');
        $ordenes_mes = Orden::countMes($primer_dia_mes, $hoy);
        
        // Tabla de órdenes
        $ultimas = Orden::getRecientes();

        // 3. CÁLCULO DEL TOP 5 (Tu lógica "al vuelo" original)
        $prods = Producto::getAll();
        $top = [];
        foreach ($prods as $p) {
            $unit = Producto::calcularCostoUnitario((int)$p['id']);
            $top[] = ['sku'=>$p['sku'], 'nombre'=>$p['nombre'], 'unitario'=>$unit];
        }
        
        // Ordenar y cortar
        usort($top, fn($a,$b) => $b['unitario'] <=> $a['unitario']);
        $top = array_slice($top, 0, 5);

        // 4. MOSTRAR LA VISTA
        require_once __DIR__ . '/../Views/home/index.php';
    }
}
?>