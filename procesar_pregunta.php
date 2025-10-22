<?php
session_start();

if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] !== 'administrador'){
    header("Location: login.php");
    exit;
}

function conectarDB() : mysqli {
    $db = new mysqli('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if($db->connect_error){
        die("Error de conexión: " . $db->connect_error);
    }
    return $db;
}

$db = conectarDB();

$id_encuesta = (int)$_POST['id_encuesta'];
$texto_pregunta = $db->real_escape_string($_POST['pregunta']);
$tipo = $db->real_escape_string($_POST['tipo']);

$sql = "INSERT INTO preguntas (id_encuesta, texto_pregunta, tipo) VALUES ($id_encuesta, '$texto_pregunta', '$tipo')";

if($db->query($sql)){
    $id_pregunta = $db->insert_id; // Obtener ID de la pregunta recién creada
    if($tipo === 'opcion_multiple'){
        // Redirigir al formulario de agregar opciones
        header("Location: admin.php?accion=agregar_opciones&id_pregunta=$id_pregunta");
    } else {
        header("Location: admin.php?accion=agregar_preguntas&mensaje=Pregunta agregada con éxito");
    }
} else {
    header("Location: admin.php?accion=agregar_preguntas&mensaje=Error al agregar la pregunta: " . urlencode($db->error));
}
