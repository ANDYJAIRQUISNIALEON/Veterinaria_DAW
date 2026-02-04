<?php
require_once '../config/Conexion.php';

class Mascota
{

    public static function crear($nombre, $especie, $raza, $fecha_nacimiento, $sexo, $color, $peso, $id_usuario)
    {
        $conn = Conexion::conectar();

        $sql = "INSERT INTO mascotas (nombre, especie, raza, fecha_nacimiento, sexo, color, peso, id_usuario) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssdi", $nombre, $especie, $raza, $fecha_nacimiento, $sexo, $color, $peso, $id_usuario);

        return $stmt->execute();
    }

    public static function obtenerPorUsuario($id_usuario)
    {
        $conn = Conexion::conectar();

        $sql = "SELECT * FROM mascotas WHERE id_usuario = ? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public static function obtenerTodas()
    {
        $conn = Conexion::conectar();

        $sql = "SELECT m.*, u.nombre as nombre_dueno 
                FROM mascotas m 
                INNER JOIN usuarios u ON m.id_usuario = u.id_usuario 
                ORDER BY m.id DESC 
                LIMIT 5";

        $resultado = $conn->query($sql);
        return $resultado->fetch_all(MYSQLI_ASSOC);
    }

    public static function contarTotal()
    {
        $conn = Conexion::conectar();
        $sql = "SELECT COUNT(*) as total FROM mascotas";
        $resultado = $conn->query($sql);
        $row = $resultado->fetch_assoc();
        return $row['total'];
    }
    public static function obtenerPorId($id_mascota)
    {
        $conn = Conexion::conectar();

        $sql = "SELECT * FROM mascotas WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_mascota);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public static function actualizar($id_mascota, $nombre, $especie, $raza, $fecha_nacimiento, $sexo, $color, $peso)
    {
        $conn = Conexion::conectar();

        $sql = "UPDATE mascotas SET nombre = ?, especie = ?, raza = ?, fecha_nacimiento = ?, sexo = ?, color = ?, peso = ? WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssdi", $nombre, $especie, $raza, $fecha_nacimiento, $sexo, $color, $peso, $id_mascota);

        return $stmt->execute();
    }

    public static function eliminar($id_mascota)
    {
        $conn = Conexion::conectar();

        $sql = "DELETE FROM mascotas WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_mascota);

        return $stmt->execute();
    }
}
