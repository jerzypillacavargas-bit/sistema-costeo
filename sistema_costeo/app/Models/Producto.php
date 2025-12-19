<?php
namespace App\Models;

use App\Config\Database;
use App\Models\Parametro;
use PDO;

class Producto {
    
    // --- LECTURA ---

    // Obtener todos (para listas y dashboard)
    public static function getAll() {
        $pdo = Database::connect();
        return $pdo->query("SELECT id, sku, nombre, unidad FROM productos WHERE activo=1 ORDER BY nombre")->fetchAll();
    }

    // Obtener uno por ID
    public static function find($id) {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT * FROM productos WHERE id=?");
        $st->execute([$id]);
        return $st->fetch();
    }
    
    // Contar activos (Dashboard)
    public static function countActivos() {
        $pdo = Database::connect();
        return (int)$pdo->query("SELECT COUNT(*) FROM productos WHERE activo=1")->fetchColumn();
    }

    // --- CÁLCULO DE COSTOS (Tu lógica matemática) ---
    // Devuelve array detallado: ['mat', 'mo', 'cif', 'total']
    public static function getCostosDetallados($producto_id) {
        if (!$producto_id) return ['mat'=>0,'mo'=>0,'cif'=>0,'total'=>0, 'cif_pct'=>0];
        $pdo = Database::connect();

        // 1. Materiales
        $sqlMat = "SELECT pm.cantidad_por_unidad, m.precio, m.merma_pct
                   FROM producto_material pm
                   JOIN materiales m ON m.id = pm.material_id
                   WHERE pm.producto_id = ?";
        $st = $pdo->prepare($sqlMat);
        $st->execute([$producto_id]);
        $MAT = 0;
        while ($r = $st->fetch()) {
            $MAT += ((float)$r['cantidad_por_unidad'] * (1 + (float)$r['merma_pct']/100.0)) * (float)$r['precio'];
        }

        // 2. Mano de Obra
        $sqlMO = "SELECT po.minutos_por_unidad, p.tarifa_hora
                  FROM producto_operacion po
                  JOIN puestos p ON p.id = po.puesto_id
                  WHERE po.producto_id = ?";
        $st = $pdo->prepare($sqlMO);
        $st->execute([$producto_id]);
        $MO = 0;
        while ($r = $st->fetch()) {
            $MO += ((int)$r['minutos_por_unidad']/60.0) * (float)$r['tarifa_hora'];
        }

        // 3. CIF
        $cif_pct = Parametro::getCIF();
        $CIF = ($cif_pct/100.0) * ($MAT + $MO);
        $TOTAL = $MAT + $MO + $CIF;

        return ['mat'=>$MAT,'mo'=>$MO,'cif'=>$CIF,'total'=>$TOTAL,'cif_pct'=>$cif_pct];
    }

    // Wrapper para el Dashboard (que espera solo un número float)
    public static function calcularCostoUnitario($producto_id) {
        $costos = self::getCostosDetallados($producto_id);
        return $costos['total'];
    }

    // --- ESCRITURA (Guardar/Editar) ---

    public static function save($id, $sku, $nombre, $unidad) {
        $pdo = Database::connect();
        if ($id) {
            $pdo->prepare("UPDATE productos SET sku=?, nombre=?, unidad=? WHERE id=?")
                ->execute([$sku, $nombre, $unidad, $id]);
            return $id;
        } else {
            $pdo->prepare("INSERT INTO productos (sku, nombre, unidad, activo) VALUES (?, ?, ?, 1)")
                ->execute([$sku, $nombre, $unidad]);
            return (int)$pdo->lastInsertId();
        }
    }

    // --- GESTIÓN DE BOM (Materiales) ---

    public static function getBOM($id) {
        $pdo = Database::connect();
        $sql = "SELECT pm.material_id, m.codigo, m.nombre, m.unidad, m.precio, m.merma_pct, pm.cantidad_por_unidad
                FROM producto_material pm
                JOIN materiales m ON m.id=pm.material_id
                WHERE pm.producto_id=? ORDER BY m.nombre";
        $st = $pdo->prepare($sql);
        $st->execute([$id]);
        return $st->fetchAll();
    }

    public static function addMaterial($pid, $mid, $cant) {
        $pdo = Database::connect();
        $sql = "INSERT INTO producto_material (producto_id, material_id, cantidad_por_unidad)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE cantidad_por_unidad=VALUES(cantidad_por_unidad)";
        return $pdo->prepare($sql)->execute([$pid, $mid, $cant]);
    }

    public static function removeMaterial($pid, $mid) {
        $pdo = Database::connect();
        return $pdo->prepare("DELETE FROM producto_material WHERE producto_id=? AND material_id=?")->execute([$pid, $mid]);
    }

    // --- GESTIÓN DE OPERACIONES (Mano de Obra) ---

    public static function getOperaciones($id) {
        $pdo = Database::connect();
        $sql = "SELECT po.puesto_id, p.nombre, p.tarifa_hora, po.minutos_por_unidad
                FROM producto_operacion po
                JOIN puestos p ON p.id=po.puesto_id
                WHERE po.producto_id=? ORDER BY p.nombre";
        $st = $pdo->prepare($sql);
        $st->execute([$id]);
        return $st->fetchAll();
    }

    public static function addOperacion($pid, $puid, $min) {
        $pdo = Database::connect();
        $sql = "INSERT INTO producto_operacion (producto_id, puesto_id, minutos_por_unidad)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE minutos_por_unidad=VALUES(minutos_por_unidad)";
        return $pdo->prepare($sql)->execute([$pid, $puid, $min]);
    }

    public static function removeOperacion($pid, $puid) {
        $pdo = Database::connect();
        return $pdo->prepare("DELETE FROM producto_operacion WHERE producto_id=? AND puesto_id=?")->execute([$pid, $puid]);
    }
}
?>