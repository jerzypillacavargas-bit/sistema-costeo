<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Usuario {
    
    // Buscar usuario por nombre (Tu SQL original)
    public static function findByUsername($user) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->execute([$user]);
        return $stmt->fetch();
    }
}
?>