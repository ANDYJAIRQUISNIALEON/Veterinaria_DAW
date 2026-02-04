<?php
require_once '../config/Conexion.php';

class Usuario {

    public static function buscarPorEmail($email) {
        $conn = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // CREAR USUARIO
    public static function crear($nombre, $email, $password, $cedula, $telefono, $direccion) {
        $conn = Conexion::conectar();
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // Convertir campos vacíos a NULL
        $email = !empty($email) ? $email : null;
        $telefono = !empty($telefono) ? $telefono : null;
        $direccion = !empty($direccion) ? $direccion : null;

        $sql = "INSERT INTO usuarios (nombre, email, password, cedula, telefono, direccion, id_rol) 
                VALUES (?, ?, ?, ?, ?, ?, 2)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $nombre, $email, $passwordHash, $cedula, $telefono, $direccion);
        return $stmt->execute();
    }

    // OBTENER TODOS LOS USUARIOS
    public static function obtenerTodos() {
        $conn = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE id_rol = 2 ORDER BY id_usuario DESC";
        $resultado = $conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    // OBTENER USUARIO POR ID
    public static function obtenerPorId($id_usuario) {
        $conn = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE id_usuario = ? AND id_rol = 2";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // OBTENER CLIENTE POR CEDULA
    public static function obtenerPorCedula($cedula) {
        $conn = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE cedula = ? AND id_rol = 2";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $cedula);
        $stmt->execute();
        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    // ACTUALIZAR CLIENTE
    public static function actualizar($id_usuario, $nombre, $email, $cedula, $telefono, $direccion) {
        $conn = Conexion::conectar();
        
        // Convertir campos vacíos a NULL
        $email = !empty($email) ? $email : null;
        $telefono = !empty($telefono) ? $telefono : null;
        $direccion = !empty($direccion) ? $direccion : null;

        $sql = "UPDATE usuarios SET nombre = ?, email = ?, cedula = ?, telefono = ?, direccion = ? 
                WHERE id_usuario = ? AND id_rol = 2";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $nombre, $email, $cedula, $telefono, $direccion, $id_usuario);
        return $stmt->execute();
    }

    // ELIMINAR CLIENTE
    public static function eliminar($id_usuario) {
        $conn = Conexion::conectar();
        $sql = "DELETE FROM usuarios WHERE id_usuario = ? AND id_rol = 2";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        return $stmt->execute();
    }

    public static function contarTotal() {
        $conn = Conexion::conectar();
        $sql = "SELECT COUNT(*) as total FROM usuarios WHERE id_rol = 2";
        $resultado = $conn->query($sql);
        $row = $resultado->fetch_assoc();
        return $row['total'];
    }
}