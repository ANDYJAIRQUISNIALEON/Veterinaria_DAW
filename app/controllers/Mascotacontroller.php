<?php
require_once '../app/models/Mascota.php';

class MascotaController
{

    public function crear()
    {
        // Verificar sesión
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        // Si envió el formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = $_POST['nombre'] ?? '';
            $especie = $_POST['especie'] ?? '';
            $raza = $_POST['raza'] ?? '';
            $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
            $sexo = $_POST['sexo'] ?? '';
            $color = $_POST['color'] ?? '';
            $peso = $_POST['peso'] ?? '';
            $id_usuario = $_SESSION['usuario']['id'];

            // Crear mascota
            $resultado = Mascota::crear(
                $nombre,
                $especie,
                $raza,
                $fecha_nacimiento,
                $sexo,
                $color,
                $peso,
                $id_usuario
            );

            if ($resultado) {
                $exito = "Mascota registrada exitosamente";
            } else {
                $error = "Error al registrar la mascota";
            }
        }

        // Mostrar formulario
        require_once '../app/views/mascotas/crear.php';
    }

    public function listar()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        // Obtener mascotas del usuario
        $id_usuario = $_SESSION['usuario']['id'];
        $mascotas = Mascota::obtenerPorUsuario($id_usuario);

        require_once '../app/views/mascotas/listar.php';
    }

    public function editar()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        $id_mascota = $_GET['id'] ?? null;
        $error = '';
        $exito = '';

        if (!$id_mascota) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=mascotas/listar");
            exit;
        }

        // Obtener mascota
        $mascota = Mascota::obtenerPorId($id_mascota);

        // DEBUG: Ver qué retorna
        if (!$mascota) {
            echo "No se encontró mascota con ID: " . htmlspecialchars($id_mascota);
            echo "<br>Resultado de la query: ";
            var_dump($mascota);
            exit;
        }

        // Si envió el formulario
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $especie = $_POST['especie'] ?? '';
            $raza = $_POST['raza'] ?? '';
            $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? '';
            $sexo = $_POST['sexo'] ?? '';
            $color = $_POST['color'] ?? '';
            $peso = $_POST['peso'] ?? '';

            $resultado = Mascota::actualizar(
                $id_mascota,
                $nombre,
                $especie,
                $raza,
                $fecha_nacimiento,
                $sexo,
                $color,
                $peso
            );

            if ($resultado) {
                $exito = "Mascota actualizada exitosamente";
            } else {
                $error = "Error al actualizar la mascota";
            }
        }

        require_once '../app/views/mascotas/editar.php';
    }

    public function eliminar()
    {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=auth/login");
            exit;
        }

        $id_mascota = $_GET['id'] ?? null;

        if (!$id_mascota) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=mascotas/listar");
            exit;
        }

        $resultado = Mascota::eliminar($id_mascota);

        if ($resultado) {
            header("Location: /VETERINARIA_DAW/public/index.php?url=mascotas/listar&exito=Mascota eliminada");
        } else {
            header("Location: /VETERINARIA_DAW/public/index.php?url=mascotas/listar&error=Error al eliminar");
        }
    }
}
