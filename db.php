<?php
$host = 'localhost';
$user = 'root';        // Cambia según tu configuración
$password = 'losAngeles111+';        // Cambia según tu configuración
$database = 'inventario_db';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Establecer charset para evitar problemas con caracteres especiales
$conn->set_charset("utf8");
?>