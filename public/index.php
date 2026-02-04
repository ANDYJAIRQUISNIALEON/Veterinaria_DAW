
<?php

require_once '../app/controllers/HomeController.php';
require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/DashboardController.php';
require_once '../app/controllers/MascotaController.php';
require_once '../app/controllers/ClienteController.php';

// Obtener la ruta
$url = $_GET['url'] ?? 'home';
$url = explode('/', trim($url, '/'));

$controller = $url[0];
$method = $url[1] ?? 'index';

switch ($controller) {

    case 'home':
        $home = new HomeController();
        $home->index();
        break;

    case 'auth':
        $auth = new AuthController();
        if (method_exists($auth, $method)) {
            $auth->$method();
        } else {
            echo "Método no encontrado";
        }
        break;

    case 'dashboard':
        $dashboard = new DashboardController();
        $dashboard->index();
        break;

    case 'mascotas':
        $mascota = new MascotaController();
        if (method_exists($mascota, $method)) {
            $mascota->$method();
        } else {
            echo "Método no encontrado";
        }
        break;

    case 'clientes':
        $cliente = new ClienteController();
        if (method_exists($cliente, $method)) {
            $cliente->$method();
        } else {
            echo "Método no encontrado";
        }
        break;

    default:
        echo "Página no encontrada";
        break;
}