<?php
$host = "127.0.0.1";
$port = 3306;
$dbname = "fitwod_tracker";
$user = "root";
$pass = "NuevaClave123!"; // Cambia esto si tu MySQL80 tiene contraseña en root

$conexion = new mysqli($host, $user, $pass, $dbname, $port);
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
    die("Error de conexión a MySQL: " . $conexion->connect_error);
}
?>
