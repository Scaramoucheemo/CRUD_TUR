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


    <style>
        body {
            background-image: url('img/fondo.jpg'); 
            background-size: cover; 
            background-position: center;
            background-repeat: no-repeat; 
        }
    </style>
</head>

<body>
<?php
  session_start();
		include('Conexion.php');
		$usuario=$password="";

    if(isset($_SESSION['rol'])){
      switch ($_SESSION['rol']) {
        case 1:
          header('location: ./index_backup.html');
          break;
        
        case 2:
          header('location: ./index_backup.html');
          break;
          default:
      }
    }

		if(isset($_POST['username']) && isset($_POST['password'])){
				$username = $_POST['username'];
				$password = $_POST['password'];

				$db = new Database();
				$sql = "SELECT * FROM usuarios WHERE correo =:username";
				
				$stmt = $db->connect()->prepare($sql);
				
				$stmt->execute(['username' => $username]);
				$result = $stmt->fetch();
				
				if (!empty($result) && password_verify($password, $result["clave"])){
        
          // Validar rol

          $rol = $result[5];
          // echo 'Valor del rol '.$rol;
          $_SESSION['rol'] = $rol;

          switch ($_SESSION['rol']) {
            case 1:
              header('location: ./index_backup.html');
              break;
            
            case 2:
              header('location: ./index_backup.html');
              break;

            case 3:
              header('location: ./index_backup.html');
              break;
              default:
          }

				}else{
					// no existe el usuario
					echo '<script language="javascript">alert("Datos incorrectos!!!");</script>';
				}
				}	
		?>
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
                        <a href="contact.php" class="nav-item nav-link">Contacto</a>
                        <a href="index.php" class="nav-item nav-link active">Usuario</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

   <!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center mb-3 pb-3">
            <h1>Iniciar Sesión</h1>
        </div>
        <div class="row align-items-center">
            <!-- Imagen -->
            <div class="col-lg-6 text-center mb-4 mb-lg-0">
                <img src="img/Usuario.png" alt="Usuario" width="300px">
            </div>
            <!-- Formulario -->
            <div class="col-lg-6">
                <div class="contact-form bg-white" style="padding: 30px; border-radius: 30px;">
                    <form action="" method="post">
                        <div class="mb-4">
                            <h2>@Email</h2>
                            <input class="form-control" style="width: 100%; height: 45px;" 
                                   type="text" id="username" name="username" required>
                        </div>
                        <div class="mb-4">
                            <h2>Contraseña</h2>
                            <input class="form-control" style="width: 100%; height: 45px;" 
                                   type="password" id="password" name="password" required>
                        </div>
                        <!-- Enlaces -->
                        <div class="d-flex justify-content-between mb-3">
                            <a href=".\signup.php" class="nav-link p-0">Registrate</a>
                            <a href="" class="nav-link p-0">¿Olvidaste tu contraseña?</a>
                        </div>
                        <!-- Botón -->
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-5 py-2">Iniciar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- Footer Bottom -->
<div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5 text-center" style="border-color: rgba(256, 256, 256, .1) !important;">
    <p class="m-0 text-white-50">Copyright &copy; <a href="#" class="text-primary">emoxitos</a>. All Rights Reserved.</p>
</div>
<!-- Footer End -->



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