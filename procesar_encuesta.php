<?php
session_start();

// Solo administradores
if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] !== 'administrador'){
    header("Location: login.php");
    exit;
}

// Conexión
function conectarDB() : mysqli {
    $db = new mysqli('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if($db->connect_error){
        die("Error de conexión: " . $db->connect_error);
    }
    return $db;
}

$db = conectarDB();

// Recibir datos del formulario
$titulo = $db->real_escape_string($_POST['titulo']);
$descripcion = $db->real_escape_string($_POST['descripcion']);
$id_usuario = $_SESSION['id_usuario']; // El administrador que crea la encuesta

// Insertar encuesta en la tabla
$sql = "INSERT INTO encuestas (titulo, descripcion, id_usuario) 
        VALUES ('$titulo', '$descripcion', $id_usuario)";

if($db->query($sql)){
    header("Location: admin.php?accion=ver_encuestas&mensaje=Encuesta creada con éxito");
} else {
    header("Location: admin.php?accion=crear_encuesta&mensaje=Error al crear la encuesta: " . urlencode($db->error));
}
