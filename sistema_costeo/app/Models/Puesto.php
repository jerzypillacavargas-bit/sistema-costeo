<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Puesto {
    
    // Listar puestos con búsqueda
    public static function getAll($q = '') {
        $pdo = Database::connect();
        $params = [];
        $sql = "SELECT id, nombre, tarifa_hora, activo FROM puestos ";
        
        if ($q !== '') {
            $sql .= "WHERE nombre LIKE :q ";
            $params[':q'] = "%$q%";
        }
        
        $sql .= "ORDER BY nombre ASC LIMIT 200";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Guardar (Crear o Editar)
    public static function save($id, $nombre, $tarifa) {
        $pdo = Database::connect();
        if ($id) {
            // Actualizar
            $sql = "UPDATE puestos SET nombre=?, tarifa_hora=? WHERE id=?";
            return $pdo->prepare($sql)->execute([$nombre, $tarifa, $id]);
        } else {
            // Crear
            $sql = "INSERT INTO puestos (nombre, tarifa_hora, activo) VALUES (?, ?, 1)";
            return $pdo->prepare($sql)->execute([$nombre, $tarifa]);
        }
    }

    // Cambiar estado (Activar/Desactivar)
    public static function toggle($id, $activo) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE puestos SET activo=? WHERE id=?");
        return $stmt->execute([$activo, $id]);
    }
}
?>