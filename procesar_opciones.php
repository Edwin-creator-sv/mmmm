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

$id_pregunta = (int)$_POST['id_pregunta'];
$opciones = $_POST['opciones'] ?? [];

if(!empty($opciones)){
    foreach($opciones as $opcion){
        $texto = $db->real_escape_string($opcion);
        if(!empty($texto)){
            $db->query("INSERT INTO opciones (texto_opcion, id_pregunta) VALUES ('$texto', $id_pregunta)");
        }
    }
    header("Location: admin.php?accion=agregar_preguntas&mensaje=Opciones agregadas con éxito");
} else {
    header("Location: admin.php?accion=agregar_opciones&id_pregunta=$id_pregunta&mensaje=No se agregaron opciones");
}
