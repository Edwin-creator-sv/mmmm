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

// Obtener ID de la encuesta
if(!isset($_GET['id'])){
    die("Encuesta no especificada.");
}
$id_encuesta = intval($_GET['id']);

// Procesar formulario de respuestas
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    foreach($_POST['respuesta'] as $id_pregunta => $valor){
        if(is_numeric($valor)){ // opción múltiple o valoración
            $stmt = $conexion->prepare("INSERT INTO respuestas (id_usuario, id_pregunta, id_opcion) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $id_usuario, $id_pregunta, $valor);
            $stmt->execute();
        } else { // texto
            $stmt = $conexion->prepare("INSERT INTO respuestas (id_usuario, id_pregunta, respuesta_texto) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $id_usuario, $id_pregunta, $valor);
            $stmt->execute();
        }
    }
    $mensaje = "¡Respuestas enviadas correctamente!";
}

// Obtener preguntas de la encuesta
$stmt = $conexion->prepare("SELECT * FROM preguntas WHERE id_encuesta=?");
$stmt->bind_param("i", $id_encuesta);
$stmt->execute();
$preguntas_result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Responder Encuesta</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container subpage-container">
    <h2>Responder Encuesta</h2>

    <?php if(isset($mensaje)) echo "<p style='color:green;'>$mensaje</p>"; ?>

    <form method="POST" action="">
        <?php while($pregunta = $preguntas_result->fetch_assoc()): ?>
            <div class="subpage-features">
                <strong><?php echo htmlspecialchars($pregunta['texto_pregunta']); ?></strong><br><br>
                <?php
                if($pregunta['tipo'] === 'opcion_multiple' || $pregunta['tipo'] === 'valoracion'){
                    $stmt_opciones = $conexion->prepare("SELECT * FROM opciones WHERE id_pregunta=?");
                    $stmt_opciones->bind_param("i", $pregunta['id_pregunta']);
                    $stmt_opciones->execute();
                    $opciones_result = $stmt_opciones->get_result();
                    while($opcion = $opciones_result->fetch_assoc()):
                ?>
                        <input type="radio" name="respuesta[<?php echo $pregunta['id_pregunta']; ?>]" value="<?php echo $opcion['id_opcion']; ?>" required>
                        <?php echo htmlspecialchars($opcion['texto_opcion']); ?><br>
                <?php
                    endwhile;
                } else { // tipo texto
                ?>
                    <textarea name="respuesta[<?php echo $pregunta['id_pregunta']; ?>]" rows="3" cols="50" required></textarea>
                <?php } ?>
            </div>
            <hr>
        <?php endwhile; ?>

        <button type="submit" class="btn-1">Enviar Respuestas</button>
    </form>

    <p><a href="encuestas_usuario.php" class="btn-1">Volver al panel</a></p>
</div>
</body>
</html>
