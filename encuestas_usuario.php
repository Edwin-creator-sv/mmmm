<?php
session_start();

// Verificar si el usuario está logueado
if(!isset($_SESSION['id_usuario'])){
    header("Location: login.php");
    exit;
}

function conectarDB() : mysqli {
    $db = mysqli_connect('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if(!$db){
        die("Error al conectar a la base de datos: " . mysqli_connect_error());
    }
    return $db;
}

$conexion = conectarDB();
$id_usuario = $_SESSION['id_usuario'];
$nombre = $_SESSION['nombre'];

// Obtener encuestas activas
$stmt = $conexion->prepare("SELECT id_encuesta, titulo, descripcion, fecha_cierre FROM encuestas WHERE estado='activa'");
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Encuestas</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container subpage-container">
    <h2>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h2>
    <p>Aquí puedes ver las encuestas activas y responderlas:</p>

    <?php if($resultado->num_rows > 0): ?>
        <ul class="subpage-features">
        <?php while($encuesta = $resultado->fetch_assoc()): ?>
            <li>
                <strong><?php echo htmlspecialchars($encuesta['titulo']); ?></strong><br>
                <?php echo htmlspecialchars($encuesta['descripcion']); ?><br>
                <a href="responder_encuesta.php?id=<?php echo $encuesta['id_encuesta']; ?>" class="btn-1">Responder Encuesta</a>
            </li>
        <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No hay encuestas activas disponibles.</p>
    <?php endif; ?>

    <p><a href="logout.php" class="btn-1">Cerrar sesión</a></p>
</div>
</body>
</html>
