<?php
namespace App\Models;

use App\Config\Database;
use App\Models\Parametro;
use PDO;
use PDOException;

class Orden {
    
    // --- FUNCIONES PARA EL DASHBOARD (Las que faltaban) ---

    // Contar órdenes del mes
    public static function countMes($inicio, $fin) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM ordenes WHERE fecha BETWEEN ? AND ?");
        $stmt->execute([$inicio, $fin]);
        return (int)$stmt->fetchColumn();
    }

    // Obtener las últimas 10 órdenes (para el Dashboard)
    public static function getRecientes() {
        $pdo = Database::connect();
        $sqlUlt = "SELECT o.codigo, o.fecha, o.cantidad,
                          p.sku, p.nombre AS producto,
                          (c.costo_total_est/o.cantidad) AS unitario,
                          c.costo_total_est AS total
                   FROM ordenes o
                   JOIN productos p ON p.id=o.producto_id
                   JOIN orden_costos c ON c.orden_id=o.id
                   ORDER BY o.fecha DESC, o.id DESC
                   LIMIT 10";
        return $pdo->query($sqlUlt)->fetchAll();
    }

    // --- FUNCIONES PARA EL MÓDULO DE PRODUCCIÓN ---

    // Generar código OP-YYYYMMDD-00X
    private static function generarCodigoOP($pdo) {
        $hoy = date('Ymd');
        $st = $pdo->prepare("SELECT COUNT(*) FROM ordenes WHERE fecha = ?");
        $st->execute([date('Y-m-d')]);
        $seq = (int)$st->fetchColumn() + 1;
        return "OP-$hoy-" . str_pad((string)$seq, 3, '0', STR_PAD_LEFT);
    }

    // Calcular costos
    public static function calcularCostos($producto_id) {
        $pdo = Database::connect();
        if ($producto_id <= 0) {
            return ['mat' => 0, 'mo' => 0, 'cif' => 0, 'total' => 0];
        }

        // Materiales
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

        // Mano de Obra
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

        // CIF
        $cif_pct = Parametro::getCIF();
        $CIF  = ($cif_pct/100.0) * ($MAT + $MO);
        $TOTAL = $MAT + $MO + $CIF;

        return ['mat'=>$MAT,'mo'=>$MO,'cif'=>$CIF,'total'=>$TOTAL];
    }

    // Crear Orden
    public static function crear($producto_id, $cantidad, $fecha, $estado, $costos) {
        $pdo = Database::connect();
        try {
            $pdo->beginTransaction();
            
            $codigo = self::generarCodigoOP($pdo);
            
            $st1 = $pdo->prepare("INSERT INTO ordenes (codigo, producto_id, cantidad, fecha, estado) VALUES (?, ?, ?, ?, ?)");
            $st1->execute([$codigo, $producto_id, $cantidad, $fecha, $estado]);
            $orden_id = (int)$pdo->lastInsertId();
            
            $st2 = $pdo->prepare("INSERT INTO orden_costos (orden_id, costo_mat_est, costo_mo_est, costo_cif_est, costo_total_est) VALUES (?, ?, ?, ?, ?)");
            $st2->execute([$orden_id, $costos['mat_total'], $costos['mo_total'], $costos['cif_total'], $costos['total']]);
            
            $pdo->commit();
            return $orden_id;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    // Actualizar Estado
    public static function actualizarEstado($orden_id, $estado) {
        $pdo = Database::connect();
        $st = $pdo->prepare("UPDATE ordenes SET estado=? WHERE id=?");
        return $st->execute([$estado, $orden_id]);
    }

    // Listar con filtros
    public static function listar($desde, $hasta, $prod_id) {
        $pdo = Database::connect();
        $params = [':d'=>$desde, ':h'=>$hasta];
        $sql = "SELECT o.id, o.codigo, o.fecha, o.cantidad,
                       p.sku, p.nombre as producto,
                       c.costo_total_est, (c.costo_total_est/o.cantidad) AS unitario, o.estado
                FROM ordenes o
                JOIN productos p ON p.id=o.producto_id
                JOIN orden_costos c ON c.orden_id=o.id
                WHERE o.fecha BETWEEN :d AND :h";
        
        if ($prod_id > 0) {
            $sql .= " AND o.producto_id=:pid";
            $params[':pid'] = $prod_id;
        }
        $sql .= " ORDER BY o.fecha DESC, o.id DESC LIMIT 200";
        
        $st = $pdo->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    // Kanban Data
    public static function getKanbanData() {
        $pdo = Database::connect();
        $sql = "SELECT o.id, o.codigo, o.fecha, o.cantidad, o.estado,
                       p.sku, p.nombre AS producto
                FROM ordenes o
                JOIN productos p ON p.id=o.producto_id
                ORDER BY o.fecha DESC, o.id DESC
                LIMIT 100";
        return $pdo->query($sql)->fetchAll();
    }
    
    // Obtener código por ID
    public static function getCodigoById($id) {
        $pdo = Database::connect();
        $st = $pdo->prepare("SELECT codigo FROM ordenes WHERE id=?");
        $st->execute([$id]);
        return $st->fetchColumn();
    }
}
?>