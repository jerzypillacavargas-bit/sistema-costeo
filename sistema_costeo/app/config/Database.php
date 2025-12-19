<?php
namespace App\Config;

use PDO;
use PDOException;

class Database {
    
    // Función estática para conectar (TU CÓDIGO ORIGINAL ESTÁ AQUÍ ADENTRO)
    public static function connect() {
        
        // --- TU CONFIGURACIÓN ORIGINAL ---
        $DB_HOST = 'localhost';
        $DB_NAME = 'sistema_costeo';
        $DB_USER = 'root';
        $DB_PASS = ''; // cambia si corresponde

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ];

        try {
            // Creamos la conexión tal como lo hacías
            $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME", $DB_USER, $DB_PASS, $options);
            return $pdo; // Devolvemos la conexión para que el sistema la use
        } catch (PDOException $e) {
            die("Error de conexión: " . $e->getMessage());
        }
    }
}
?>