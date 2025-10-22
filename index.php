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
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css" href="css/bootstrap.css">
    <title>Encuestas en tiempo real</title>
</head>
<body>

    <header class="header">
        <div class="menu container">
            <a href="#" class="logo"></a>
            <input type="checkbox" id="menu">
            <label for="menu">
                <img src="img/menu.png" class="menu-icono" alt="">
            </label>
            <nav class="navbar">
                <ul>
                    <li><a href="registro.php">Registrarse</a></li>
                    <li><a href="#estandares-info">Ejemplos de Encuestas</a></li>
                </ul>
            </nav>
        </div>
        </input>

        <div class="header-content container">
            <h1>Encuestas en tiempo real</h1>
            <p>Los estándares internacionales de las TIC (Tecnologías de la Información y la Comunicación)
                son un conjunto de normas y directrices reconocidas a nivel global que establecen cómo 
                deben diseñarse, desarrollarse, gestionarse y utilizarse los sistemas tecnológicos para 
                garantizar calidad, compatibilidad, interoperabilidad, seguridad y eficiencia.
            </p>
            <a href="login.php" class="btn-1"><h6>Iniciar sesión</h6></a>
        </div>
    </header>

    <section class="ISO">
        <img class="estándar-img" src="img/iso.png" alt="">

        <div class="estándar-content container">
            <h2>Introducción</h2>
            <p class="txt-p">
                Las Encuestas: 
            </p>

            <div class="estándar-group">
                <div class="estándar-1">
                    <img src="img/part1.webp" alt="">
                    <h3>1. Compatibilidad e interoperabilidad:</h3>
                    <p>
                       Aseguran que diferentes dispositivos, sistemas y aplicaciones puedan trabajar 
                       juntos sin conflictos.
                    </p>
                </div>
                <div class="estándar-1">
                    <img src="img/part2.jpg" alt="">
                    <h3>2. Seguridad de la información:</h3>
                    <p>
                          Establecen medidas para proteger la confidencialidad, integridad y disponibilidad 
                          de los datos. 
                    </p>
                </div>
                <div class="estándar-1">
                    <img src="img/tic.jpg" alt="">
                    <h3>3. Calidad y confiabilidad:</h3>
                    <p>
                        Promueven el desarrollo de productos tecnológicos confiables y de alto rendimiento. 
                    </p>
                </div>
            </div>
            <a href="#" class="btn-1">Inicio</a>
        </div>
    </section>

    <main class="services" id="estandares-info">
        <div class="services-content container">
            <h2>Información de los Estándares</h2>
            <div class="services-group">
                <div class="services-1">
                    <a href="subpagina-estandar1.php">
                        <img src="img/27001.png" alt="">
                        <h3>Estándar 1</h3>
                    </a>
                </div>
                <div class="services-1">
                    <a href="subpagina-estandar2.php">
                        <img src="img/iso-20000.png" alt="">
                        <h3>Estándar 2</h3>
                    </a>
                </div>
                <div class="services-1">
                    <a href="subpagina-estandar3.php">
                        <img src="img/W3C-Logo-1997.png.webp" alt="">
                        <h3>Estándar 3</h3>
                    </a>
                </div>
            </div>

            <div class="services2-group">
                <div class="services-1">
                    <a href="subpagina-estandar4.php">
                        <img src="img/IEEE-80211B.png" alt="">
                        <h3>Estándar 4</h3>
                    </a>
                </div>
                <div class="services-1">
                    <a href="subpagina-estandar5.php">
                        <img src="img/itil.png" alt="">
                        <h3>Estándar 5</h3>
                    </a>
                </div>
                <div class="services-1">
                    <a href="subpagina-estandar6.php">
                        <img src="img/cobit.webp" alt="">
                        <h3>Estándar 6</h3>
                    </a>
                </div>
            </div>

            <div class="services3-group">
                <div class="services-1">
                    <a href="subpagina-estandar7.php">
                        <img src="img/owasp.png" alt="">
                        <h3>Estándar 7</h3>
                    </a>
                </div>
                <div class="services-1">
                    <a href="subpagina-estandar8.php">
                        <img src="img/wacg.png" alt="">
                        <h3>Estándar 8</h3>
                    </a>
                </div>
                <div class="services-1">
                    <a href="subpagina-estandar9.php">
                        <img src="img/iso38.png" alt="">
                        <h3>Estándar 9</h3>
                    </a>
                </div>
            </div>

            <p>
                En esta sección se aloja la información de los diferentes estándares de las TIC,
                seleccionando la imagen de los estándares se mostrará la información de cada uno.
            </p>
            <a href="#" class="btn-1">Inicio</a>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content container">
            <p>&copy; 2025 Estándares Internacionales de las TIC</p>
        </div>    
    </footer>

</body>
</html>
