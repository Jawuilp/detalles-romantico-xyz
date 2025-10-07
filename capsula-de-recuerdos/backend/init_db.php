<?php
require_once 'config.php';

// Conexión al servidor MySQL
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Crear la base de datos si no existe
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
    echo "Base de datos '" . DB_NAME . "' creada o ya existente.\n";
} else {
    die("Error al crear la base de datos: " . $conn->error);
}

// Seleccionar la base de datos
$conn->select_db(DB_NAME);

// Crear la tabla 'memories'
$table_sql = "CREATE TABLE IF NOT EXISTS memories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL UNIQUE,
    image_url VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    note TEXT,
    tags VARCHAR(255),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_sql) === TRUE) {
    echo "Tabla 'memories' creada o ya existente.\n";
} else {
    die("Error al crear la tabla: " . $conn->error);
}

$conn->close();

echo "Inicialización de la base de datos MySQL completada.";
?>
