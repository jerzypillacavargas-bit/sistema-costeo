<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Material {

    // --- PARA LA TABLA (PAGINACIÓN) ---
    public static function getPaginated($q, $limit, $offset) {
        $pdo = Database::connect();
        $sql = "SELECT * FROM materiales WHERE nombre LIKE ? OR codigo LIKE ? ORDER BY nombre LIMIT ? OFFSET ?";
        $st = $pdo->prepare($sql);
        $param = "%$q%";
        $st->bindValue(1, $param);
        $st->bindValue(2, $param);
        $st->bindValue(3, $limit, PDO::PARAM_INT);
        $st->bindValue(4, $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function count($q) {
        $pdo = Database::connect();
        $sql = "SELECT COUNT(*) FROM materiales WHERE nombre LIKE ? OR codigo LIKE ?";
        $st = $pdo->prepare($sql);
        $param = "%$q%";
        $st->execute([$param, $param]);
        return (int)$st->fetchColumn();
    }

    // --- PARA LISTAS DESPLEGABLES (DROPDOWNS) ---
    // ¡Esta es la función que te faltaba!
    public static function getAll() {
        $pdo = Database::connect();
        // Solo traemos los activos para los selectores
        return $pdo->query("SELECT * FROM materiales WHERE activo=1 ORDER BY nombre")->fetchAll();
    }

    // --- MÉTODOS DE ESCRITURA ---

    public static function save($id, $codigo, $nombre, $categoria, $unidad, $precio, $merma) {
        $pdo = Database::connect();
        if ($id) {
            $sql = "UPDATE materiales SET codigo=?, nombre=?, categoria=?, unidad=?, precio=?, merma_pct=? WHERE id=?";
            $pdo->prepare($sql)->execute([$codigo, $nombre, $categoria, $unidad, $precio, $merma, $id]);
        } else {
            $sql = "INSERT INTO materiales (codigo, nombre, categoria, unidad, precio, merma_pct, activo) VALUES (?, ?, ?, ?, ?, ?, 1)";
            $pdo->prepare($sql)->execute([$codigo, $nombre, $categoria, $unidad, $precio, $merma]);
        }
    }

    public static function toggle($id, $activo) {
        $pdo = Database::connect();
        $pdo->prepare("UPDATE materiales SET activo=? WHERE id=?")->execute([$activo, $id]);
    }
}
?>