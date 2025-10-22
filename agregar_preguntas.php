<?php
session_start();

// Verificar que sea administrador
if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] !== 'administrador'){
    header("Location: login.php");
    exit;
}

// Conexión a la base de datos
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

// Obtener encuestas del administrador
$id_usuario = $_SESSION['id_usuario'];
$encuestas = $conexion->query("SELECT id_encuesta, titulo FROM encuestas WHERE id_usuario = $id_usuario");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id_encuesta = $_POST['id_encuesta'];
    $texto_pregunta = $_POST['texto_pregunta'];
    $tipo = $_POST['tipo'];

    // Insertar pregunta
    $stmt = $conexion->prepare("INSERT INTO preguntas (texto_pregunta, tipo, id_encuesta) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $texto_pregunta, $tipo, $id_encuesta);

    if($stmt->execute()){
        $id_pregunta = $stmt->insert_id;

        // Si es opción múltiple, insertar opciones
        if($tipo === 'opcion_multiple'){
            $opciones = array_filter($_POST['opciones']);
            foreach($opciones as $op){
                $stmt_op = $conexion->prepare("INSERT INTO opciones (texto_opcion, id_pregunta) VALUES (?, ?)");
                $stmt_op->bind_param("si", $op, $id_pregunta);
                $stmt_op->execute();
            }
        }

        $exito = "Pregunta agregada correctamente.";
    } else {
        $error = "Error al agregar la pregunta.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agregar Preguntas</title>
<link rel="stylesheet" href="style.css">
<script>
function mostrarOpciones() {
    const tipo = document.getElementById('tipo').value;
    const divOpciones = document.getElementById('opcionesDiv');
    if(tipo === 'opcion_multiple'){
        divOpciones.style.display = 'block';
    } else {
        divOpciones.style.display = 'none';
    }
}
</script>
</head>
<body>
<div class="container subpage-container">
    <h2>Agregar Preguntas a Encuesta</h2>

    <?php 
        if(!empty($error)) echo "<p style='color:red;'>$error</p>";
        if(!empty($exito)) echo "<p style='color:green;'>$exito</p>";
    ?>

    <form method="POST" action="">
        <label>Encuesta:</label><br>
        <select name="id_encuesta" required>
            <option value="">-- Seleccionar Encuesta --</option>
            <?php while($row = $encuestas->fetch_assoc()): ?>
                <option value="<?php echo $row['id_encuesta']; ?>"><?php echo $row['titulo']; ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label>Texto de la pregunta:</label><br>
        <input type="text" name="texto_pregunta" required><br><br>

        <label>Tipo de pregunta:</label><br>
        <select name="tipo" id="tipo" onchange="mostrarOpciones()" required>
            <option value="opcion_multiple">Opción Múltiple</option>
            <option value="texto">Texto</option>
            <option value="valoracion">Valoración</option>
        </select><br><br>

        <div id="opcionesDiv" style="display:block;">
            <label>Opciones (solo para opción múltiple, una por línea):</label><br>
            <textarea name="opciones[]" rows="4"></textarea>
            <textarea name="opciones[]" rows="4"></textarea>
            <textarea name="opciones[]" rows="4"></textarea>
            <textarea name="opciones[]" rows="4"></textarea>
        </div><br>

        <button type="submit" class="btn-1">Agregar Pregunta</button>
    </form>

    <p><a href="admin.php" class="btn-1">Volver al panel</a></p>
</div>
</body>
</html>
