<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Registros</title>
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
    <h1>Consultar Registros</h1>
    <fieldset>
        <legend>Datos de consulta</legend>
        <label for="correo">Correo a buscar:</label>
        <input type="text" name="correo" id="correo" value="<?php echo $correo; ?>">
        <input type="submit" name="buscar" id="buscar" value="Enviar consulta">
        <br>
        <br>
        <input type="submit" name="buscar2" id="buscar2" value="Mostrar todos los registros">
        <br>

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

                }//rowCount>0
            }//Boton Buscar

            if(isset($_REQUEST['buscar2'])){
                $query = $db->connect()->prepare('SELECT * FROM users');
                $query->setFetchMode(PDO::FETCH_ASSOC);
                $query->execute();
                if($query->rowCount() < 0){
                    print "No hay información disponible";
                } else if($query->rowCount() >= 0){
                    print "<br/><br/><hr/><br/>";
                    print "USUARIOS REGISTRADOS";
                    print "<br/><hr/><br/>";
                    print "<table>";
                    print "<tr>";
                    print "<th>ID</th>";
                    print "<th>Nombre</th>";
                    print "<th>Correo</th>";
                    print "<th>Nivel</th>";
                    print "</tr>";
                    while ($row = $query->fetch()) {
                    print "<tr>";
                    print "<td>" . $row['id'] . "</td>";
                    print "<td>" . $row['nombre'] . "</td>";
                    print "<td>" . $row['correo'] . "</td>";
                    print "<td>" . $row['nivel'] . "</td>";
                    print "</tr>";
            }
            print "</table>";
        }    
               
            }

        ?>

    </fieldset>

</body>
</html>