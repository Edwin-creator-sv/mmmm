<?php
session_start();

// Verificar que el usuario haya iniciado sesión y sea encuestado
if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] !== 'encuestado'){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Encuestado</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container subpage-container">
    <h2>Bienvenido, <?php echo $_SESSION['nombre']; ?> (Encuestado)</h2>
    <p>Aquí podrás responder encuestas disponibles y ver tus resultados.</p>

    <a href="logout.php" class="btn-1">Cerrar sesión</a>
</div>
</body>
</html>
