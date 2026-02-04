<?php

class DashboardController {

    public function index() {
        
        // Verificar que haya sesión iniciada
        session_start();
        
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        // Datos del usuario logueado
        $usuario = $_SESSION['usuario'];

        // Mostrar vista del dashboard
        require_once '../app/views/dashboard/index.php';
    }
}