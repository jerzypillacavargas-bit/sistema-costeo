<?php
// 1. INICIO DE SESIÓN
session_start();

// 2. CARGA AUTOMÁTICA (Conecta los archivos)
spl_autoload_register(function ($class_name) {
    $class_name = str_replace('App\\', '', $class_name);
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $class_name) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// 3. DETECTOR DE RUTA (Calcula dónde estás)
$rutaBase = dirname($_SERVER['SCRIPT_NAME']);
$rutaSolicitada = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$path = str_replace('\\', '/', $rutaBase);
$path = str_replace($path, '', $rutaSolicitada);
$path = '/' . ltrim($path, '/');

// 4. ENRUTADOR (El Mapa de tu sistema)
switch ($path) {
    // --- LOGIN ---
    case '/':
    case '/login':
        $controller = new \App\Controllers\AuthController();
        $controller->login();
        break;

    // --- LOGOUT ---
    case '/logout':
        $controller = new \App\Controllers\AuthController();
        $controller->logout();
        break;

    // --- DASHBOARD ---
    case '/dashboard':
        $controller = new \App\Controllers\HomeController();
        $controller->index();
        break;

    // --- MATERIALES ---
    case '/materiales':
        $controller = new \App\Controllers\MaterialController();
        $controller->index();
        break;

    // --- MANO DE OBRA ---
    case '/mano_obra':
        $controller = new \App\Controllers\ManoObraController();
        $controller->index();
        break;

    // --- PRODUCTOS ---
    case '/productos':
        $controller = new \App\Controllers\ProductoController();
        $controller->index();
        break;

    // --- CIF ---
    case '/cif':
        $controller = new \App\Controllers\CifController();
        $controller->index();
        break;

    // --- ÓRDENES ---
    case '/ordenes':
        $controller = new \App\Controllers\OrdenController();
        $controller->index();
        break;

    // --- REPORTES ---
    case '/reportes':
        $controller = new \App\Controllers\ReporteController();
        $controller->index();
        break;

    // --- ERROR 404 ---
    default:
        http_response_code(404);
        echo "<h1>Error 404</h1><p>Página no encontrada. Estás buscando: $path</p>";
        break;
}
?>