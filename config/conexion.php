<?php
class Conexion
{
    public static function conectar()
    {
        $host = "127.0.0.1";  // Cambia localhost por la IP
        $bd = "medicalpet_system";
        $usuario = "root";
        $clave = "";
        $puerto = 3306;  // Agrega el puerto de XAMPP

        // Aquí agregas el puerto como 5to parámetro
        $conn = new mysqli($host, $usuario, $clave, $bd, $puerto);

        if ($conn->connect_error) {
            die("Error de conexión: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8");  // Recomendado para caracteres especiales
        return $conn;
    }
}
?>