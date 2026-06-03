<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejemplo de altas</title>
    <link rel="stylesheet" href="../css/Estilo.css">
</head>
<body>

    <div class="navbar">
        <ul>
            <li><a href="Altas.php">Agregar</a></li>
            <li><a href="Bajas.php">Eliminar</a></li>
            <li><a href="Consultas.php">Consultar</a></li>
            <li><a href="Cambios.php">Cambiar</a></li>
            <li><a href="../aplication.php">Cerrar sesión</a></li>
        </ul>
    </div>

    <?php
    include("Conexion.php");
    $nombre=$correo=$nivel=$password="";
    $db = new Database();
    $query = $db->connect()->prepare('select Max(id) as id from users');
    $query->execute();
    $row = $query->fetch();
    $numero = $row['id'];
    $numero++;
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>"
     method="POST" autocomplete="on">
     <h1>Alta de usuarios</h1>
     <fieldset>
        <legend>Alta de usuarios</legend>
        <label for="id">Folio:</label>
        <input type="text" id="id" name="id" readonly size="5" value="<?php echo $numero; ?>">
        <br/><br/>

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        <br/><br/>

        <label for="correo">Correo:</label>
        <input type="email" id="correo" name="correo" placeholder="Email">
        <br/><br/>

        <label for="correo">Nivel:</label>
        <input type="text" id="nivel" name="nivel" placeholder="Nivel">
        <br/><br/>

        <label for="correo">Password:</label>
        <input type="password" id="password" name="password" placeholder="Contraseña">
        <br/><br/>

        <input type="submit" name="enviar" id="enviar" value="Registrar">

     </fieldset>
    
    </form>

    <?php

    if(isset($_REQUEST['enviar'])){
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];
        $nivel = $_POST['nivel'];
        $password = $_POST['password'];


        $query = $db->connect()->prepare('select correo from users where correo = :correo');
        $query->execute(['correo'=>$correo]);
        $row = $query->fetch(PDO::FETCH_NUM);

        if($query->rowCount()<=0){
            $insert = "insert into users(correo, nombre, nivel, password)
            values(:correo, :nombre, :nivel, :password)";
            $insert = $db->connect()->prepare($insert);
            $insert->bindParam('correo', $correo,PDO::PARAM_STR, 100);
            $insert->bindParam('nombre', $nombre,PDO::PARAM_STR, 50);
            $insert->bindParam('nivel', $nivel,PDO::PARAM_STR, 50);
            $insert->bindParam('password', $password,PDO::PARAM_STR, 50);
    
            $insert->execute();

            if(!$query){
                echo "Error: ",$query->errorInfo();
            }
            echo "Registro Agregado";
        }else if($query->rowCount()>0){
            echo "EL CORREO YA EXISTE!!!";
        }
    }
    ?>
</body>
</html>