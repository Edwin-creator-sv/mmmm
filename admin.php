<?php
session_start();

// Verificar que sea administrador
if(!isset($_SESSION['id_usuario']) || $_SESSION['tipo'] !== 'administrador'){
    header("Location: login.php");
    exit;
}

// Conexión a la base de datos
function conectarDB() : mysqli {
    $db = new mysqli('localhost', 'root', 'edw1nr0m3r0', 'encuesta');
    if($db->connect_error){
        die("Error de conexión: " . $db->connect_error);
    }
    return $db;
}

$db = conectarDB();

// Manejo de acciones y mensajes
$accion = $_GET['accion'] ?? '';
$mensaje = $_GET['mensaje'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administrador</title>
    <style>
        a { margin-right: 10px; }
        form { margin-top: 20px; }
        .mensaje { background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px; }
        .error { background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Panel de Administrador</h1>
    <p>Bienvenido, <?php echo $_SESSION['nombre']; ?> | <a href="logout.php">Cerrar sesión</a></p>

    <nav>
        <a href="admin.php?accion=crear_encuesta">CREAR NUEVA ENCUESTA</a>
        <a href="admin.php?accion=agregar_preguntas">AGREGAR PREGUNTAS A ENCUESTAS</a>
        <a href="admin.php?accion=ver_encuestas">VER ENCUESTAS</a>
    </nav>

    <hr>

    <?php if($mensaje): ?>
        <div class="mensaje"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <?php
    // ===============================
    // CREAR NUEVA ENCUESTA
    // ===============================
    if($accion == 'crear_encuesta'): ?>
        <h2>Crear Nueva Encuesta</h2>
        <form action="procesar_encuesta.php" method="POST">
            <label>Título de la Encuesta: <input type="text" name="titulo" required></label><br><br>
            <label>Descripción: <textarea name="descripcion" required></textarea></label><br><br>
            <input type="submit" value="Crear Encuesta">
        </form>

    <?php
    // ===============================
    // LISTA DE ENCUESTAS PARA AGREGAR PREGUNTAS
    // ===============================
    elseif($accion == 'agregar_preguntas'):
        $sql = "SELECT id_encuesta, titulo FROM encuestas ORDER BY fecha_creacion DESC";
        $resultado = $db->query($sql);

        if($resultado->num_rows == 0){
            echo "<p>No hay encuestas disponibles. Primero crea una encuesta.</p>";
        } else {
            echo "<h2>Selecciona la encuesta para agregar preguntas</h2>";
            echo "<ul>";
            while($fila = $resultado->fetch_assoc()){
                echo "<li>";
                echo htmlspecialchars($fila['titulo']);
                echo " - <a href='admin.php?accion=agregar_pregunta&id_encuesta=" . $fila['id_encuesta'] . "'>Agregar Pregunta</a>";
                echo "</li>";
            }
            echo "</ul>";
        }

    // ===============================
    // FORMULARIO PARA AGREGAR PREGUNTA
    // ===============================
    elseif($accion == 'agregar_pregunta' && isset($_GET['id_encuesta'])):
        $id_encuesta = (int)$_GET['id_encuesta'];
        $sql = "SELECT titulo FROM encuestas WHERE id_encuesta = $id_encuesta";
        $res = $db->query($sql);
        if($res->num_rows == 0){
            echo "<p>Encuesta no encontrada.</p>";
        } else {
            $encuesta = $res->fetch_assoc(); ?>
            <h2>Agregar pregunta a "<?php echo htmlspecialchars($encuesta['titulo']); ?>"</h2>
            <form action="procesar_pregunta.php" method="POST">
                <input type="hidden" name="id_encuesta" value="<?php echo $id_encuesta; ?>">
                <label>Pregunta: <input type="text" name="pregunta" required></label><br><br>
                <label>Tipo:
                    <select name="tipo" required>
                        <option value="texto">Texto</option>
                        <option value="opcion_multiple">Opción Múltiple</option>
                        <option value="valoracion">Valoración</option>
                    </select>
                </label><br><br>
                <input type="submit" value="Agregar Pregunta">
            </form>
        <?php }

    // ===============================
    // AGREGAR OPCIONES A PREGUNTA
    // ===============================
    elseif($accion == 'agregar_opciones' && isset($_GET['id_pregunta'])):
        $id_pregunta = (int)$_GET['id_pregunta'];
        $sql = "SELECT texto_pregunta FROM preguntas WHERE id_pregunta = $id_pregunta";
        $resultado = $db->query($sql);
        if($resultado->num_rows == 0){
            echo "<p>Pregunta no encontrada.</p>";
        } else {
            $pregunta = $resultado->fetch_assoc(); ?>
            <h2>Agregar opciones a la pregunta: "<?php echo htmlspecialchars($pregunta['texto_pregunta']); ?>"</h2>
            <form action="procesar_opciones.php" method="POST">
                <input type="hidden" name="id_pregunta" value="<?php echo $id_pregunta; ?>">
                <div id="opciones-container">
                    <label>Opción 1: <input type="text" name="opciones[]" required></label><br>
                </div>
                <button type="button" onclick="agregarOpcion()">Agregar otra opción</button><br><br>
                <input type="submit" value="Guardar Opciones">
            </form>

            <script>
                let contador = 2;
                function agregarOpcion() {
                    const contenedor = document.getElementById('opciones-container');
                    const label = document.createElement('label');
                    label.innerHTML = `Opción ${contador}: <input type="text" name="opciones[]" required><br>`;
                    contenedor.appendChild(label);
                    contador++;
                }
            </script>
        <?php }

    // ===============================
    // ELIMINAR PREGUNTA
    // ===============================
    elseif($accion == 'eliminar_pregunta' && isset($_GET['id_pregunta'])):
        $id_pregunta = (int)$_GET['id_pregunta'];
        $sql = "DELETE FROM preguntas WHERE id_pregunta = $id_pregunta";
        if($db->query($sql)){
            header("Location: admin.php?accion=ver_encuestas&mensaje=Pregunta eliminada con éxito");
            exit;
        } else {
            header("Location: admin.php?accion=ver_encuestas&mensaje=Error al eliminar la pregunta: " . urlencode($db->error));
            exit;
        }

    // ===============================
    // ELIMINAR ENCUESTA
    // ===============================
    elseif($accion == 'eliminar_encuesta' && isset($_GET['id_encuesta'])):
        $id_encuesta = (int)$_GET['id_encuesta'];
        $sql = "DELETE FROM encuestas WHERE id_encuesta = $id_encuesta";
        if($db->query($sql)){
            header("Location: admin.php?accion=ver_encuestas&mensaje=Encuesta eliminada con éxito");
            exit;
        } else {
            header("Location: admin.php?accion=ver_encuestas&mensaje=Error al eliminar la encuesta: " . urlencode($db->error));
            exit;
        }

    // ===============================
    // VER ENCUESTAS
    // ===============================
    elseif($accion == 'ver_encuestas'):
        $sql = "SELECT * FROM encuestas ORDER BY fecha_creacion DESC";
        $resultado = $db->query($sql);
        echo "<h2>Encuestas Existentes</h2>";

        if($resultado->num_rows > 0){
            while($encuesta = $resultado->fetch_assoc()){
                $id_encuesta = $encuesta['id_encuesta'];
                echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:15px; border-radius:5px;'>";
                echo "<h3>" . htmlspecialchars($encuesta['titulo']) . "</h3>";
                echo "<p>" . htmlspecialchars($encuesta['descripcion']) . "</p>";

                echo "<a href='admin.php?accion=agregar_pregunta&id_encuesta=$id_encuesta'>Agregar Pregunta</a>";
                echo "<a href='admin.php?accion=eliminar_encuesta&id_encuesta=$id_encuesta' style='color:red; margin-left:10px;' onclick='return confirm(\"¿Eliminar esta encuesta y todas sus preguntas?\")'>Eliminar Encuesta</a>";

                // Mostrar preguntas
                $sql_preguntas = "SELECT * FROM preguntas WHERE id_encuesta = $id_encuesta";
                $res_preguntas = $db->query($sql_preguntas);

                if($res_preguntas->num_rows > 0){
                    echo "<ol>";
                    while($pregunta = $res_preguntas->fetch_assoc()){
                        $id_pregunta = $pregunta['id_pregunta'];
                        echo "<li>";
                        echo "<strong>" . htmlspecialchars($pregunta['texto_pregunta']) . "</strong> (Tipo: " . $pregunta['tipo'] . ") ";
                        echo "<a href='admin.php?accion=eliminar_pregunta&id_pregunta=$id_pregunta' style='color:red; margin-left:10px;' onclick='return confirm(\"¿Eliminar esta pregunta?\")'>Eliminar</a>";
                        if($pregunta['tipo'] === 'opcion_multiple'){
                            echo "<a href='admin.php?accion=agregar_opciones&id_pregunta=$id_pregunta' style='margin-left:10px;'>Agregar Opciones</a>";
                        }

                        if($pregunta['tipo'] === 'opcion_multiple'){
                            $sql_opciones = "SELECT * FROM opciones WHERE id_pregunta = $id_pregunta";
                            $res_opciones = $db->query($sql_opciones);
                            if($res_opciones->num_rows > 0){
                                echo "<ul>";
                                while($opcion = $res_opciones->fetch_assoc()){
                                    echo "<li>" . htmlspecialchars($opcion['texto_opcion']) . "</li>";
                                }
                                echo "</ul>";
                            } else {
                                echo "<p><em>No hay opciones agregadas.</em></p>";
                            }
                        }

                        echo "</li>";
                    }
                    echo "</ol>";
                } else {
                    echo "<p><em>No hay preguntas agregadas.</em></p>";
                }

                echo "</div>";
            }
        } else {
            echo "<p>No hay encuestas creadas.</p>";
        }

    else:
        echo "<p>Selecciona una opción del menú para administrar las encuestas.</p>";
    endif;
    ?>
</body>
</html>
