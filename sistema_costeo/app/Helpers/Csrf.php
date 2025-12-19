<?php
namespace App\Helpers;

class Csrf {
    
    // Generar el token (si no existe) y devolverlo
    public static function getToken() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // Verificar si el token enviado es válido
    public static function verify() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || 
            $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
            die("⛔ Error de Seguridad (CSRF): El formulario ha caducado o es inválido.");
        }
    }
}
?>