<?php
// Definición de la función
function conectarDB(): mysqli {
    $db = mysqli_connect('localhost', 'root', 'edw1nr0m3r0', 'encuesta');

    if (!$db) {
        die("Error: no se pudo conectar a la base de datos.");
    }

    return $db;
}

// Llamada a la función
$conexion = conectarDB();
echo "¡Conexión exitosa!";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Estándar 1: ISO/IEC 27001</title> <link rel="stylesheet" href="style.css">
</head>
<body class="dark">
    <div class="container subpage-container">
        <p><a href="index.php" class="back-to-home">&larr; Volver a la Página Principal</a></p>
        <div class="subpage-content">
            <img src="img/Imagen1" alt="Imagen del Estándar 1" class="subpage-image"> <h2 class="subpage-title">Estándar 1: ISO/IEC 27001</h2> <p class="subpage-info">
                Es la norma internacional más reconocida para la gestión
                de la seguridad de la información. Especifica los requisitos 
                para establecer, implementar, mantener y mejorar continuamente 
                un Sistema de Gestión de la Seguridad de la Información (SGSI).
            </p>
            <ul class="subpage-features">
                <li>Característica Principal:Se basa en un enfoque de gestión de riesgos, 
                    donde las organizaciones identifican riesgos de seguridad, los evalúan y seleccionan 
                    los controles adecuados para mitigarlos. Es una norma certificable.</li>
                <li>Aplicación: Implementación de un SGSI para proteger la confidencialidad, 
                    integridad y disponibilidad de la información. Aplicable a organizaciones de cualquier 
                    tamaño y sector.</li>
                <li>Beneficios: Mejora la postura de seguridad de la información, 
                    reduce el riesgo de incidentes de seguridad, aumenta la confianza de clientes y socios, 
                    y facilita el cumplimiento de requisitos legales y regulatorios.Mejora la postura de seguridad 
                    de la información, reduce el riesgo de incidentes de seguridad, aumenta la confianza de clientes 
                    y socios, y facilita el cumplimiento de requisitos legales y regulatorios.</li>
            </ul>
        </div>
    </div>
</body>
</html>