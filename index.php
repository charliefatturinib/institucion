<?php
// Ruta de la imagen (podés cambiarla por la que necesites)
$imagenBanner = "img/banner.png";
?>


<?php

require_once 'function/autoload.php';


//Importante esta parte hay que poner todos los nombres que creo para que funcionen luego. Como dice ahi entre []

$secciones_validas = [
    "inicio" => [
        "titulo" => "Inicio"  //Ojo con poner nombre aca ""
    ],
    "institucion" => [
        "titulo" => "Institucion"
    ],
    "misionyvision" => [
        "titulo" => "Mision y Vision"
    ],
    "equipodirectivo" => [
        "titulo" => "Equipo Directivo"
    ],
    "historiadelcolegio" => [
        "titulo" => "Historia del Colegio"
    ],
    "estiloeducativo" => [
        "titulo" => "Estilo Educativo"
    ]

];



$seccion = $_GET['sec'] ?? "inicio";


/* Buscar si existe los que viene por sec , y si esta en el array secciones_validas  */

if (!array_key_exists($seccion, $secciones_validas)) {
    $vista = "404";
    $titulo = "";
} else {
    $vista = $seccion;
    $titulo = $secciones_validas[$seccion]['titulo'];
}
?>


<!-------------------------------------->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I.P.C.B.A</title>

    <!--IMAGEN BANNER ESCUELA-->
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        .banner {
            width: 100%;
            height: 450px;
            /* Ajustá este valor para hacerlo más alto o más bajo */
            background-image: url('<?php echo $imagenBanner; ?>');
            background-size: cover;
            background-position: bottom;
            background-repeat: no-repeat;
        }
    </style>


    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- CSS -->
    <link rel="stylesheet" href="css/estilos.css">

    <!-- CDN ICONOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- FAVICON -->
    <link rel="icon" href="../institucion/img/logo.jpg" type="image/png">

</head>

<body>
    <!-- HEADER -->

    <nav class="navbar navbar-expand-lg bg-success-subtle py-0">
        <div class="container-fluid">
            <a class="navbar-brand py-2 px-2" href="index.php?sec=inicio"> <img width="90" height="90" class=" mx-5 " src="../institucion/img/logo2.png" alt=""></a>
            
            <div>
                <a class="navbar-brand py-1 px-4" href="index.php?sec=inicio"> <img width="300" height="" class=" mx-5 " src="../institucion/img/logoletras.png" alt=""></a>
            </div>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse mx-5 fw-semibold" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php?sec=inicio">Inicio</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Institución
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php?sec=misionyvision">Mision y Vision</a></li>
                            <li><a class="dropdown-item" href="index.php?sec=equipodirectivo">Equipo Directivo</a></li>
                            <li><a class="dropdown-item" href="index.php?sec=historiadelcolegio">Historia del Colegio</a></li>
                            <li><a class="dropdown-item" href="index.php?sec=estiloeducativo">Estilo Educativo</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Niveles
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Inicial</a></li>
                            <li><a class="dropdown-item" href="#">Primario</a></li>
                            <li><a class="dropdown-item" href="#">Secundario</a></li>
                            <li><a class="dropdown-item" href="#">After Class</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Administración
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Calendario Escolar</a></li>
                            <li><a class="dropdown-item" href="#">Tramites y Certificados</a></li>
                            <li><a class="dropdown-item" href="#">Comunicacion con las Familias</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Deportes
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Natacion</a></li>
                            <li><a class="dropdown-item" href="#">Futbol</a></li>
                            <li><a class="dropdown-item" href="#">Hockey</a></li>
                            <li><a class="dropdown-item" href="#">Rugby</a></li>
                            <li><a class="dropdown-item" href="#">Voley</a></li>
                            <li><a class="dropdown-item" href="#">Basquet</a></li>
                            <li><a class="dropdown-item" href="#">Handball</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Inscripción
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- DIV DEL BANNER -->
    <div class="banner"></div>

    <div style="padding: 10px;">
        <h1 class="text-center fw-normal">Instituto Privado Ciudad de Buenos Aires</h1>
        <p></p>
    </div>

    <!--MUY IMPORTANTE PAPRA EL FUNCIONAMIENTO DE LA PAGINA CORRECTAMENTE-->

    <main class="container">
        <?php
        require file_exists("views/$vista.php") ? "views/$vista.php" : "views/404.php"
        ?>
    </main>



    <footer class="seccion">
        <div class="container">
            <div class="row">
                <div class="columna columna-25">
                    <img src="../institucion/img/logo.jpg" class="logo-footer" alt="">


                </div>
                <div class="columna columna-25">
                    <h3>Temas Relacionados</h3>
                    <ul>
                        <li><a href="#">Tema 1</a></li>
                        <li><a href="#">Tema 2</a></li>
                        <li><a href="#">Tema 3</a></li>

                    </ul>

                </div>
                <div class="columna columna-25">
                    <h3>Datos de Contacto</h3>

                    <ul>
                        <li>ipcbaadm@gmailcom</li>
                        <li>11 58471980</li>
                        <li>Vuelta de Obligado 1720 <br> Belgrano- CABA</li>
                    </ul>

                </div>
                <div class="columna columna-25">
                    <h3>Síguenos en:</h3>
                    <div style="display: flex; gap: 15px;">
                        <a href="https://facebook.com" target="_blank" style="text-decoration: none;">
                            <img src="../centrosaludmental/img/iconofacebook.png" alt="Facebook" style="width: 30px; height: 30px;">
                        </a>
                        <a href="https://twitter.com" target="_blank" style="text-decoration: none;">
                            <img src="../centrosaludmental/img/iconox.jpg" alt="Twitter" style="width: 30px; height: 30px;">
                        </a>
                        <a href="https://instagram.com" target="_blank" style="text-decoration: none;">
                            <img src="../centrosaludmental/img/iconoinstagram.png" alt="Instagram" style="width: 30px; height: 30px;">
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="barra-footer text-center">
            &copy; Derechos Reservados - 2025

        </div>

    </footer>











    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>


</body>

</html>