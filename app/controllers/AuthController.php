<?php
require_once '../app/models/Usuario.php';

class AuthController
{

    public function login()
    {
        // Si envió el formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $usuario = Usuario::buscarPorEmail($email);

            // Validar usuario
            if ($usuario && $password === $usuario['password']) {

                session_start();
                $_SESSION['usuario'] = [
                    'id' => $usuario['id_usuario'],    
                    'nombre' => $usuario['nombre'],
                    'rol_id' => $usuario['id_rol']
                ];

                header("Location: /VETERINARIA_DAW/public/index.php?url=dashboard");
                exit;
            } else {
                $error = "Credenciales incorrectas";
            }
        }

        // Mostrar vista
        require_once '../app/views/auth/login.php';
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: /VETERINARIA_DAW/public/index.php?url=home");
        exit;
    }
}