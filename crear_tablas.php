<?php
// Conexión
function conectarDB() : mysqli {
    $db = mysqli_connect('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if(!$db) {
        die("Error al conectar a la base de datos");
    }
    return $db;
}

$conexion = conectarDB();

// Borrar tabla si existe
$conexion->query("DROP TABLE IF EXISTS usuarios");

// Crear tabla correctamente
$crearUsuarios = "
CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(100) UNIQUE NOT NULL,
  contraseña VARCHAR(255) NOT NULL,
  tipo ENUM('administrador', 'encuestado') DEFAULT 'encuestado',
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if($conexion->query($crearUsuarios)){
    echo "Tabla usuarios creada correctamente.<br>";
} else {
    echo "Error al crear tabla usuarios: " . $conexion->error;
}
