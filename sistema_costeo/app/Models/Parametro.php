<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Parametro {
    
    // Obtener el valor actual (Si no existe, lo crea como en tu código original)
    public static function getCIF() {
        $pdo = Database::connect();
        $stmt = $pdo->query("SELECT cif_porcentaje FROM parametros WHERE id = 1");
        $row = $stmt->fetch();
        
        if (!$row) {
            // Tu lógica original: crear si no existe
            $pdo->prepare("INSERT INTO parametros (id, cif_porcentaje) VALUES (1, 25.00)")->execute();
            return 25.00;
        }
        
        return (float)$row['cif_porcentaje'];
    }

    // Actualizar el valor
    public static function updateCIF($nuevoValor) {
        $pdo = Database::connect();
        $stmt = $pdo->prepare("UPDATE parametros SET cif_porcentaje = ? WHERE id = 1");
        return $stmt->execute([$nuevoValor]);
    }
}
?>