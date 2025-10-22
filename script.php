<?php
function conectarDB() : mysqli {
    $db = mysqli_connect('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if(!$db){
        die("Error al conectar a la base de datos: " . mysqli_connect_error());
    }
    return $db;
}

$conexion = conectarDB();
$pass_hash = password_hash('edw1nr0m3r0', PASSWORD_DEFAULT); // contraseña que quieras

$stmt = $conexion->prepare("UPDATE usuarios SET contraseña=? WHERE correo='admin@encuestas.com'");
$stmt->bind_param("s", $pass_hash);
$stmt->execute();
echo "Contraseña del admin actualizada con hash.";
