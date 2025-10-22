<?php
session_start();

// Verificar que sea administrador
if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] !== 'administrador'){
    header("Location: login.php");
    exit;
}

// Conexión
function conectarDB() : mysqli {
    $db = mysqli_connect('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if(!$db){
        die("Error al conectar a la base de datos: " . mysqli_connect_error());
    }
    return $db;
}

$conexion = conectarDB();
$error = "";
$exito = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha_cierre = $_POST['fecha_cierre'];
    $id_usuario = $_SESSION['id_usuario'];

    $stmt = $conexion->prepare("INSERT INTO encuestas (titulo, descripcion, fecha_cierre, id_usuario) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $titulo, $descripcion, $fecha_cierre, $id_usuario);

    if($stmt->execute()){
        $exito = "Encuesta creada correctamente.";
    } else {
        $error = "Error al crear la encuesta.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Crear Encuesta</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container subpage-container">
    <h2>Crear Nueva Encuesta</h2>

    <?php 
        if(!empty($error)) echo "<p style='color:red;'>$error</p>";
        if(!empty($exito)) echo "<p style='color:green;'>$exito</p>";
    ?>

    <form method="POST" action="">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4"></textarea><br><br>

        <label>Fecha de Cierre:</label><br>
        <input type="date" name="fecha_cierre"><br><br>

        <button type="submit" class="btn-1">Crear Encuesta</button>
    </form>

    <p><a href="admin.php" class="btn-1">Volver al panel</a></p>
</div>
</body>
</html>
