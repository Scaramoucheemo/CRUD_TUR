<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar registros</title>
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
      include('Conexion.php');
      $db = new Database();
      $correo = isset($_REQUEST['correo']) ? $_REQUEST['correo'] : null;
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    <h1>Cambios de datos</h1>
        <label for="correo">Correo:</label>
        <input type="text" name="correo" id="correo" value="<?php echo $correo; ?>" required>
        <input type="submit" name="buscar" id="buscar" value="Buscar registro">
        <br><br><hr>

        <?php
            if(isset($_REQUEST['buscar'])){
                $correo = isset($_REQUEST['correo']) ? $_REQUEST['correo'] : null;
                $query = $db->connect()->prepare("SELECT * FROM users WHERE correo = :correo");
                $query->setFetchMode(PDO::FETCH_ASSOC);
                $query->execute(['correo'=>$correo]);
                $row = $query->fetch();

                if($query->rowCount()<=0){
                    echo "Correo no encontrado";
                } else if($query->rowCount()>0){
                       

                    echo '<label>ID:</label>';
                    echo '<input type="text" name="id" value="'.$row['id'].'" readonly size="2"><br><br>';
                    echo '<label>Correo:</label>';
                    echo '<input type="text" name="correo" value="'.$row['correo'].'" readonly size="20"><br><br>';
                    echo '<label>Nombre:</label>';
                    echo '<input type="text" name="nombre" value="'.$row['nombre'].'" autofocus size="20"><br><br>';
                    echo '<label>Nivel:</label>';
                    echo '<input type="text" name="nivel" value="'.$row['nivel'].'" autofocus size="20"><br><br>';
                    echo '<label>Password:</label>';
                    echo '<input type="password" name="password" value="'.$row['password'].'" autofocus size="20"><br><br>';
 
                    echo '<input type="submit" name="cambiar" id="cambiar" value="Cambiar datos">';

                }

            }

            if(isset($_REQUEST['cambiar'])){
                $nombre = $_POST['nombre'];
                $nivel = $_POST['nivel'];
                $password = $_POST['password'];
        
                $sql = "UPDATE users SET nombre=?, nivel=?, password=? WHERE correo = ?";
                $stmt = $db->connect()->prepare($sql);
                $stmt->execute([$nombre, $nivel, $password, $correo]);
                echo "Los datos se actualizaron correctamente!";
            }

        ?>

    </form>
</body>
</html>