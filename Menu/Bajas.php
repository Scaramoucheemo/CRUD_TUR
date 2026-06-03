<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Registros</title>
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
      $correo = isset($_REQUEST['correo']) ? $_REQUEST['correo'] : null;
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="post">
    <h1>Eliminar Registros</h1>

    <fieldset>
        <legend>Eliminar Registros</legend>
        <label for="correo">Correo a buscar:</label>
        <input type="text" name="correo" id="correo" value="<?php echo $correo; ?>" required>
        <input type="submit" name="buscar" id="buscar" value="Enviar consulta">
       </form>
        <?php
            include("Conexion.php");
            $db = new Database();
            if(isset($_REQUEST['buscar'])){
                $correo = isset($_REQUEST['correo']) ? $_REQUEST['correo'] : null;
                $query = $db->connect()->prepare('select  * from users where correo = :correo');

                $query->setFetchMode(PDO::FETCH_ASSOC);
                $query->execute(['correo'=>$correo]);
                $row=$query->fetch();
                if ($query->rowCount()<=0){
                    echo "<h4>Correo no encontrado</h4>";
                } else if ($query->rowCount()>0){
                    print "<h5>Registro encontrado</h5>";
                    print "<hr/>";
                    print "<table>";

                    print "<tr>";
                    print "<th>Id</th>";
                    print "<td>".$row['id']."</td>";
                    print "</tr>";

                    print "<tr>";
                    print "<th>Nombre</th>";
                    print "<td>".$row['nombre']."</td>";
                    print "</tr>";

                    print "<tr>";
                    print "<th>Correo</th>";
                    print "<td>".$row['correo']."</td>";
                    print "</tr>";

                    print "<tr>";
                    print "<th>Nivel</th>";
                    print "<td>".$row['nivel']."</td>";
                    print "</tr>";

                    print "</table>";
                    print "<hr>";
                    print "<input type='submit' name='eliminar' id='eliminar' value='Eliminar Registro'>";

                }//rowCount>0
            }//Boton Buscar
            if(isset($_REQUEST['eliminar'])){
                $correo = isset($_REQUEST['correo']) ? $_REQUEST['correo'] : null;
                $query = $db->connect()->prepare('DELETE FROM users WHERE correo = :correo');
                $query->execute(['correo'=>$correo]);
                if(!$query){
                    echo "Error: ".$query->errorInfo();
                }
                echo "<h5>Registro Eliminado</h5>";
                $query->closeCursor();
                $query=null;
                $db=null;
            }

        ?>

    </fieldset>

</body>
</html>