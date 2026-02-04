<?php
require_once '../app/models/Usuario.php';

class ClienteController
{

    // LISTAR TODOS LOS CLIENTES
    public function listar()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        $clientes = Usuario::obtenerTodos();
        $cliente_encontrado = null;
        $error = '';

        // BÚSQUEDA POR CEDULA
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buscar_cedula'])) {
            $cedula = $_POST['cedula'] ?? '';
            if (!empty($cedula)) {
                $cliente_encontrado = Usuario::obtenerPorCedula($cedula);
                if (!$cliente_encontrado) {
                    $error = "Cliente no encontrado con cédula: " . htmlspecialchars($cedula);
                }
            }
        }

        require_once '../app/views/clientes/listar.php';
    }

    // CREAR CLIENTE
    public function crear()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        $error = '';
        $exito = '';
        $nombre = $email = $cedula = $telefono = $direccion = $password = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $cedula = $_POST['cedula'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $direccion = $_POST['direccion'] ?? '';
            $password = $_POST['password'] ?? '';

            // VALIDACIONES BÁSICAS - Solo campos obligatorios
            if (empty($nombre) || empty($cedula) || empty($password)) {
                $error = "Los campos nombre, cédula y contraseña son obligatorios";
            } elseif (Usuario::obtenerPorCedula($cedula)) {
                $error = "La cédula ya está registrada";
            } else {
                // CREAR CLIENTE
                $resultado = Usuario::crear($nombre, $email, $password, $cedula, $telefono, $direccion);
                if ($resultado) {
                    $exito = "Cliente registrado exitosamente";
                    $nombre = $email = $cedula = $telefono = $direccion = $password = '';
                } else {
                    $error = "Error al registrar el cliente";
                }
            }
        }

        require_once '../app/views/clientes/crear.php';
    }

    // EDITAR CLIENTE
    public function editar()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        $id_usuario = $_GET['id'] ?? null;
        if (!$id_usuario) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=clientes/listar");
            exit;
        }

        $cliente = Usuario::obtenerPorId($id_usuario);
        if (!$cliente) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=clientes/listar");
            exit;
        }

        $error = '';
        $exito = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $email = $_POST['email'] ?? '';
            $cedula = $_POST['cedula'] ?? '';
            $telefono = $_POST['telefono'] ?? '';
            $direccion = $_POST['direccion'] ?? '';

            // Solo validar campos obligatorios
            if (empty($nombre) || empty($cedula)) {
                $error = "Los campos nombre y cédula son obligatorios";
            } else {
                $resultado = Usuario::actualizar($id_usuario, $nombre, $email, $cedula, $telefono, $direccion);
                if ($resultado) {
                    $exito = "Cliente actualizado exitosamente";
                    $cliente = Usuario::obtenerPorId($id_usuario);
                } else {
                    $error = "Error al actualizar el cliente";
                }
            }
        }

        require_once '../app/views/clientes/editar.php';
    }

    // ELIMINAR CLIENTE
    public function eliminar()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        $id_usuario = $_GET['id'] ?? null;
        if (!$id_usuario) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=clientes/listar");
            exit;
        }

        Usuario::eliminar($id_usuario);
        header("Location: /VETERINARIA_DAW/public/index.php?url=clientes/listar");
        exit;
    }
}