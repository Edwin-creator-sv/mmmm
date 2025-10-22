<?php
session_start();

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

// Procesar formulario
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];

    $stmt = $conexion->prepare("SELECT id_usuario, nombre, tipo, contraseña FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if($resultado->num_rows === 1){
        $usuario = $resultado->fetch_assoc();

        // Verificar contraseña con hash
        if(password_verify($contraseña, $usuario['contraseña'])){
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['tipo'] = $usuario['tipo'];

            // Redirigir según tipo de usuario
            if($usuario['tipo'] === 'administrador'){
                header("Location: admin.php");
            } else {
                header("Location: encuestas_usuario.php");
            }
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container subpage-container">
    <h2>Iniciar Sesión</h2>

    <?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" action="">
        <label>Correo:</label><br>
        <input type="email" name="correo" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="contraseña" required><br><br>

        <button type="submit" class="btn-1">Ingresar</button>
    </form>
</div>
</body>
</html>
