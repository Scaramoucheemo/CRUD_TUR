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
<?php
			$nombre="";
			$apellidos="";
			$correo="";
			$pass_cifrado="";
			$nivel="";
			$clave="";
			include('Conexion.php');
			$db = new Database();
			$query = $db->connect()->prepare('select max(id) as maximo from usuarios');
			
			$query->execute();
			$row = $query->fetch();
			$numero=$row["maximo"];
			$numero++;
			
			function quitarEspacios($data){
				$data= trim($data);
				return $data;
			}
			if($_SERVER["REQUEST_METHOD"]=="POST"){
				$clave=quitarEspacios($_POST["clave"]);
				$nombre=quitarEspacios($_POST["nombre"]);
				$apellidos=quitarEspacios($_POST["apellidos"]);
				$correo=quitarEspacios($_POST["correo"]);
				$nivel=quitarEspacios($_POST["nivel"]);
			}
		?>
    <!-- Topbar Start -->
    <div class="container-fluid bg-light pt-3 d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <p><i class="fa fa-envelope mr-2"></i>Tourguascalientes@gmail.com</p>
                        <p class="text-body px-3">|</p>
                        <p><i class="fa fa-phone-alt mr-2"></i>+52 465 130 20 53</p>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-primary px-3" href="">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-primary pl-3" href="">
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
                    <a href="aplication.php" class="nav-item nav-link active">Volver</a>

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
                <h1>Registrate aqui</h1>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="contact-form bg-white" style="padding: 30px;">
                        <div id="success"></div>
                   
                        <form method="POST" 
			action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
        <legend></legend>
        <label for="id">Folio:</label>
        <input type="text" id="id" name="id" readonly size="5" value="<?php echo $numero; ?>">
        <br/><br/>

        <label for="nombre">Nombre:</label><br/>
        <input type="text" id="nombre" name="nombre" required>
        <br/><br/>

        <label for="apellidos">Apellidos:</label><br/>
        <input type="text" id="apellidos" name="apellidos" required>
        <br/><br/>

        <label for="correo">Correo:</label><br/>
        <input type="email" id="correo" name="correo" required>
        <br/><br/>

        <label for="clave">Contraseña:</label><br/>
        <input type="password" id="clave" name="clave" required> 
        <br/><br/>

        <label>Nivel:</label>
			
			<select name="nivel" id="nivel" 
				style="margin-bottom:10px;
					width:100%;
					padding:10px;
					-webkit-box-sizing:border-box;
					-moz-box-sizing:border-box;
					box-sizing:border-box;
					border:1px solid #ccc;">
				<option selected>Selecciona el nivel</option>
				<option value="1"
					<?php if($nivel=="1") echo "selected" ?>>TSU
				</option>
				<option value="2"
					<?php if($nivel=="2") echo "selected" ?>>LICENCIATURA/INGENIERIA
				</option>
				<option value="3" 
					<?php if($nivel=="3") echo "selected" ?>>3
				</option>

        <input type="submit" name="enviar" id="enviar" value="Registrar">

     </fieldset>
    
     </form>
		<?php 
			if(isset($_REQUEST['enviar'])){
				$pass_cifrado = 
				password_hash($clave,PASSWORD_DEFAULT,array("cost">=10));
				
				$query = $db->connect()->prepare('select correo from usuarios where correo=:correo');
				$query->execute(['correo' => $correo]);
				$row = $query->fetch(PDO::FETCH_NUM);
				if($query -> rowCount() <= 0){
					//echo 'entro al if del insert!!!';
					$nombre=$_POST['nombre'];
					$apellidos=$_POST['apellidos'];
					$correo=$_POST['correo'];
					$nivel =$_POST['nivel'];
					$clave =$_POST['clave'];
					$insert="insert into usuarios(nombre,apellidos,correo,nivel,clave) values (:nombre,:apellidos,:correo,:nivel,:clave)";
					$insert = $db->connect()->prepare($insert);
					$insert->bindParam(':nombre',$nombre,PDO::PARAM_STR, 25);
					$insert->bindParam(':apellidos',$apellidos,PDO::PARAM_STR, 25);
					$insert->bindParam(':correo',$correo,PDO::PARAM_STR,25);
					$insert->bindParam(':nivel',$nivel,PDO::PARAM_STR);
					$insert->bindParam(':clave',$pass_cifrado,PDO::PARAM_STR);
					$insert->execute();
					if (!$query){
						echo "Error:",$sql->errorInfo();
					}
				
					echo "<br/><br/>El usuario fue dado de alta!!!";
					echo "<h2>Datos capturados:</h2>";
					echo "Número de registro: ".$numero."<br/>";
					echo "Nombre: ".$_REQUEST['nombre']."<br/>";
					echo "Apellidos: ".$_REQUEST['apellidos']."<br/>";
					echo "Correo: ".$_REQUEST['correo']."<br/>";
					echo "Nivel: ".$_REQUEST['nivel']."<br/>";
				}else if($query -> rowCount() > 0){
					echo "<br/>YA EXISTE UN USUARIO CON ESE E-MAIL";
				}
				$query->closeCursor(); // opcional en MySQL, dependiendo del controlador de base de datos puede ser obligatorio
					$query = null; // obligado para cerrar la conexión
					$db = null;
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
                <p>Descubramos un nuevo lugar juntos</p>
                <h6 class="text-white text-uppercase mt-4 mb-3" style="letter-spacing: 5px;">Siguenos</h6>
                <div class="d-flex justify-content-start">
                    <a class="btn btn-outline-primary btn-square mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary btn-square mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary btn-square mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-primary btn-square" href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Nuestros links</h5>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white-50 mb-2" href="index.html"><i class="fa fa-angle-right mr-2"></i>Home</a>
                    <a class="text-white-50 mb-2" href="package.html"><i class="fa fa-angle-right mr-2"></i>Paquetes</a>
                    <a class="text-white-50 mb-2" href="contact.php"><i class="fa fa-angle-right mr-2"></i>Contacto</a>
                    <a class="text-white-50 mb-2" href="aplication.php"><i class="fa fa-angle-right mr-2"></i>Aplicación</a>
                </div>
            </div>
        
            <div class="col-lg-3 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Contactanos</h5>
                <p><i class="fa fa-map-marker-alt mr-2"></i>20415, Poliforum 205, San José, 20415 Rincón de Romos, Ags.</p>
                <p><i class="fa fa-phone-alt mr-2"></i>+52 465 130 20 53</p>
                <p><i class="fa fa-envelope mr-2"></i>Tourguascalientes@gmail.com</p>
           
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white border-top py-4 px-sm-3 px-md-5" style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="row">
            <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
                <p class="m-0 text-white-50">Copyright &copy; <a href="#">UTNA</a>. All Rights Reserved.</a>
                </p>
            </div>
            <div class="col-lg-6 text-center text-md-right">
                <p class="m-0 text-white-50">Designed by <a href="https://htmlcodex.com">HTML Codex</a>
                </p>
            </div>
        </div>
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
correo
</html>