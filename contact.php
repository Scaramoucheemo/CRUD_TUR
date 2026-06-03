<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Tourguascalientes</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"> 

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-light pt-3 d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <p><i class="fa fa-envelope mr-2"></i>touragsinfo@gmail.com</p>
                        <p class="text-body px-3">|</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>+52 465 130 20 53</p>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-primary px-3" href="https://www.facebook.com/GobiernodeAguascalientes/?locale=es_LA">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-primary px-3" href="https://x.com/GobAgs?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-primary px-3" href="https://www.instagram.com/aguascalientes_mx/?hl=es">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-primary pl-3" href="https://youtu.be/ZOeC8sI3Tdg?si=m7JLQbxMll3JsAuv">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid position-relative nav-bar p-0">
        <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
            <nav class="navbar navbar-expand-lg bg-light navbar-light shadow-lg py-3 py-lg-0 pl-3 pl-lg-5">
                <a href="" class="navbar-brand">
                    <h1 class="m-0 text-primary"><span class="text-dark">TOUR</span>GUASCALIENTES</h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                    <div class="navbar-nav ml-auto py-0">
                        <a href="index_backup.html" class="nav-item nav-link">Inicio</a>
                        <a href="package.html" class="nav-item nav-link">Paquetes</a>
                        <a href="contact.php" class="nav-item nav-link active">Contacto</a>
                        <a href="index.php" class="nav-item nav-link">Usuario</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Header Start -->
    <div class="container-fluid page-header">
        <div class="container">
            <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
                <h3 class="display-4 text-white text-uppercase">Contacto</h3>
                <div class="d-inline-flex text-white">
                    <p class="m-0 text-uppercase"><a class="text-white" href="index.html">Home</a></p>
                    <i class="fa fa-angle-double-right pt-1 px-3"></i>
                    <p class="m-0 text-uppercase">Contacto</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->




    <!-- Contact Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="text-center mb-3 pb-3">
                <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Tour & Viajes</h6>
                <h1>Déjanos tus comentarios</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form bg-white" style="padding: 30px;">
                        <div id="success"></div>
                   
                        <?php
    include("Conexion.php");
    $nombre=$apellidos=$correo="";
    $db = new Database();
    $query = $db->connect()->prepare('select Max(id) as id from mensaje');
    $query->execute();
    $row = $query->fetch();
    $numero = $row['id'];
    $numero++;
    ?>

    <h1></h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>"
     method="POST" autocomplete="on">
     <fieldset>
        <legend></legend>
        <label for="id">Folio:</label>
        <input type="text" id="id" name="id" readonly size="5" value="<?php echo $numero; ?>">
        <br/><br/>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br/><br/>

        <label for="apellidos">Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" required> 
        <br/><br/>

        <label for="correo">Correo:</label>
        <input type="email" id="correo" name="correo" required>
        <br/><br/>

            <label for="comentario">Mensaje</label><br/>
            <textarea name="comentario" id="comentario" cols="30" rows="5" required></textarea>
            <br/><br/>

        <input type="submit" name="enviar" id="enviar" value="Registrar">

     </fieldset>
    
    </form>

    <?php

    if(isset($_REQUEST['enviar'])){
        $nombre = $_POST['nombre'];
        $apellidos = $_POST['apellidos'];
        $correo = $_POST['correo'];
        $comentario = $_POST['comentario'];
  
        $query = $db->connect()->prepare('select correo from mensaje where correo = :correo');
        $query->execute(['correo'=>$correo]);
        $row = $query->fetch(PDO::FETCH_NUM);

        if($query->rowCount()<=0){
            $insert = "insert into mensaje(correo, nombre, apellidos, comentario)
            values(:correo, :nombre, :apellidos, :comentario)";
            $insert = $db->connect()->prepare($insert);
            $insert->bindParam('correo', $correo,PDO::PARAM_STR, 30);
            $insert->bindParam('nombre', $nombre,PDO::PARAM_STR, 50);
            $insert->bindParam('apellidos', $apellidos,PDO::PARAM_STR, 100);
            $insert->bindParam('comentario', $comentario,PDO::PARAM_STR, 150);

            $insert->execute();

            if(!$query){
                echo "Error: ",$query->errorInfo();
            }
            echo "Comentario Enviado!";
        }else if($query->rowCount()>0){
            echo "Ya enviaste un comentario antes!";
        }

    }

    ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
    


     <!-- Footer Start -->
     <div class="container-fluid bg-dark text-white-50 py-5 px-sm-3 px-lg-5" style="margin-top: 90px;">
        <div class="row pt-5">
            <div class="col-lg-3 col-md-6 mb-5">
                <a href="" class="navbar-brand">
                    <h1 class="text-primary"><span class="text-white">TOUR</span><br>GUASCALIENTES</h1>
                </a>
                <p>#El gigante de México</p>
                <h6 class="text-white text-uppercase mt-4 mb-3" style="letter-spacing: 5px;">Síguenos</h6>
                <div class="d-flex justify-content-start">
                    <a class="btn btn-outline-primary btn-square mr-2" href="https://x.com/GobAgs?ref_src=twsrc%5Egoogle%7Ctwcamp%5Eserp%7Ctwgr%5Eauthor"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary btn-square mr-2" href="https://www.facebook.com/GobiernodeAguascalientes/?locale=es_LA"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary btn-square" href="https://www.instagram.com/aguascalientes_mx/?hl=es"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">[+]Links</h5>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white-50 mb-2" href="index.html"><i class="fa fa-angle-right mr-2"></i>Home</a>
                    <a class="text-white-50 mb-2" href="package.html"><i class="fa fa-angle-right mr-2"></i>Paquetes</a>
                    <a class="text-white-50 mb-2" href="contact.php"><i class="fa fa-angle-right mr-2"></i>Contacto</a>
                    <a class="text-white-50 mb-2" href="aplication.php"><i
                            class="fa fa-angle-right mr-2"></i>Aplicación</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Contáctanos</h5>
                <p><i class="fa fa-map-marker-alt mr-2"></i>20415, Poliforum 205, San José, 20415 Rincón de Romos, Ags.
                </p>
                <p><i class="fa fa-phone-alt mr-2"></i>+52 465 130 20 53</p>
                <p><i class="fa fa-envelope mr-2"></i>touragsinfo@gmail.com</p>

            </div>
        </div>
    </div>
    <!-- Footer Bottom -->
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5 text-center"
        style="border-color: rgba(256, 256, 256, .1) !important;">
        <p class="m-0 text-white-50">Copyright &copy; <a href="#" class="text-primary">emoxitos</a>. All Rights
            Reserved.</p>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>