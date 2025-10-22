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

// CREAR ENCUESTA
if(isset($_POST['crear_encuesta'])){
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha_cierre = $_POST['fecha_cierre'];
    $id_usuario = $_SESSION['id_usuario'];

    $stmt = $conexion->prepare("INSERT INTO encuestas (titulo, descripcion, fecha_cierre, id_usuario) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $titulo, $descripcion, $fecha_cierre, $id_usuario);

    if($stmt->execute()){
        $exito = "Encuesta creada correctamente. Ahora puedes añadir preguntas.";
        $id_encuesta_creada = $stmt->insert_id; // ID de la nueva encuesta
    } else {
        $error = "Error al crear la encuesta.";
    }
}

// AGREGAR PREGUNTA
if(isset($_POST['agregar_pregunta'])){
    $id_encuesta = $_POST['id_encuesta'];
    $texto = $_POST['texto_pregunta'];
    $tipo = $_POST['tipo_pregunta'];

    $stmt = $conexion->prepare("INSERT INTO preguntas (texto_pregunta, tipo, id_encuesta) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $texto, $tipo, $id_encuesta);

    if($stmt->execute()){
        $exito = "Pregunta agregada correctamente.";
        $id_pregunta = $stmt->insert_id;

        // Si es opción múltiple o valoración, agregar opciones
        if($tipo === 'opcion_multiple' || $tipo === 'valoracion'){
            $opciones = array_map('trim', explode("\n", $_POST['opciones']));
            $stmt_op = $conexion->prepare("INSERT INTO opciones (texto_opcion, id_pregunta) VALUES (?, ?)");
            foreach($opciones as $op){
                if(!empty($op)){
                    $stmt_op->bind_param("si", $op, $id_pregunta);
                    $stmt_op->execute();
                }
            }
        }
    } else {
        $error = "Error al agregar la pregunta.";
    }
}

// Obtener encuestas creadas
$id_admin = $_SESSION['id_usuario'];
$encuestas_result = $conexion->query("SELECT * FROM encuestas WHERE id_usuario=$id_admin ORDER BY fecha_creacion DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Administrador</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container subpage-container">
    <h2>Panel de Administrador</h2>
    <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?> | <a href="logout.php" class="btn-1">Cerrar sesión</a></p>

    <?php 
        if(!empty($error)) echo "<p style='color:red;'>$error</p>";
        if(!empty($exito)) echo "<p style='color:green;'>$exito</p>";
    ?>

    <!-- FORMULARIO CREAR ENCUESTA -->
    <h3>Crear Nueva Encuesta</h3>
    <form method="POST">
        <label>Título:</label><br>
        <input type="text" name="titulo" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4"></textarea><br><br>

        <label>Fecha de Cierre:</label><br>
        <input type="date" name="fecha_cierre"><br><br>

        <button type="submit" name="crear_encuesta" class="btn-1">Crear Encuesta</button>
    </form>

    <hr>

    <!-- AGREGAR PREGUNTA A ENCUESTA EXISTENTE -->
    <h3>Agregar Pregunta a Encuesta</h3>
    <form method="POST">
        <label>Encuesta:</label><br>
        <select name="id_encuesta" required>
            <option value="">-- Selecciona una encuesta --</option>
            <?php while($encuesta = $encuestas_result->fetch_assoc()): ?>
                <option value="<?php echo $encuesta['id_encuesta']; ?>"><?php echo htmlspecialchars($encuesta['titulo']); ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Texto de la Pregunta:</label><br>
        <textarea name="texto_pregunta" rows="3" required></textarea><br><br>

        <label>Tipo de Pregunta:</label><br>
        <select name="tipo_pregunta" required>
            <option value="opcion_multiple">Opción múltiple</option>
            <option value="texto">Texto</option>
            <option value="valoracion">Valoración</option>
        </select><br><br>

        <label>Opciones (una por línea, solo para opción múltiple o valoración):</label><br>
        <textarea name="opciones" rows="4" placeholder="Ej: Sí&#10;No&#10;Tal vez"></textarea><br><br>

        <button type="submit" name="agregar_pregunta" class="btn-1">Agregar Pregunta</button>
    </form>

    
</div>

<hr>

<h3>Respuestas de los Usuarios</h3>

<?php
// Obtener encuestas del administrador
$encuestas_result = $conexion->query("SELECT * FROM encuestas WHERE id_usuario={$_SESSION['id_usuario']} ORDER BY fecha_creacion DESC");

while($encuesta = $encuestas_result->fetch_assoc()):
    echo "<h4>".htmlspecialchars($encuesta['titulo'])."</h4>";

    // Obtener preguntas de la encuesta
    $preguntas_result = $conexion->query("SELECT * FROM preguntas WHERE id_encuesta={$encuesta['id_encuesta']}");

    while($pregunta = $preguntas_result->fetch_assoc()):
        echo "<p><strong>Pregunta:</strong> ".htmlspecialchars($pregunta['texto_pregunta'])."</p>";

        // Obtener respuestas de la pregunta
        $respuestas_result = $conexion->query("
            SELECT r.respuesta_texto, o.texto_opcion, u.nombre, u.correo
            FROM respuestas r
            LEFT JOIN opciones o ON r.id_opcion = o.id_opcion
            LEFT JOIN usuarios u ON r.id_usuario = u.id_usuario
            WHERE r.id_pregunta={$pregunta['id_pregunta']}
        ");

        if($respuestas_result->num_rows > 0){
            echo "<ul>";
            while($respuesta = $respuestas_result->fetch_assoc()){
                $usuario = htmlspecialchars($respuesta['nombre']." (".$respuesta['correo'].")");
                $valor = $respuesta['texto_opcion'] ?? $respuesta['respuesta_texto'];
                echo "<li><strong>$usuario:</strong> ".htmlspecialchars($valor)."</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No hay respuestas aún.</p>";
        }

    endwhile;
endwhile;
?>

</body>
</html>
