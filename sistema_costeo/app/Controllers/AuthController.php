<?php
namespace App\Controllers;

use App\Models\Usuario;
use App\Helpers\Csrf; // <--- 1. Importar

class AuthController {

    public function login() {
        if (isset($_SESSION['user_id'])) {
            header("Location: dashboard");
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. VERIFICAR TOKEN
            Csrf::verify(); 

            $user = trim($_POST['usuario'] ?? '');
            $pass = trim($_POST['password'] ?? '');

            if ($user === '' || $pass === '') {
                $error = "Por favor ingresa usuario y contraseña.";
            } else {
                $usuario = Usuario::findByUsername($user);

                if ($usuario && password_verify($pass, $usuario['password'])) {
                    $_SESSION['user_id'] = $usuario['id'];
                    $_SESSION['user_nombre'] = $usuario['nombre']; 
                    $_SESSION['username'] = $usuario['usuario']; 
                    $_SESSION['rol'] = $usuario['rol'] ?? 'usuario'; 
                    
                    header("Location: dashboard");
                    exit;
                } else {
                    $error = "Usuario o contraseña incorrectos.";
                }
            }
        }
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        header("Location: login");
        exit;
    }
}
?>