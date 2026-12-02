<?php 
    //creacion de la base de datos
    $dbuser="root";
    $dbhost="localhost";
    $dbpass="";
    $BD="kaper";

    //conexion sin contar la base que todavia no existe xd
    $con=mysqli_connect($dbhost,$dbuser,$dbpass);
    
    //retificar que la conexion no es incorrecta
    if (!$con) {
        die("Error en la conexión: " . mysqli_connect_error()); //si cumple, el programa marca error
    } 
    //colocar los caracteres de la zona *no dejaba de pedirlo y tuve que colocarlo*
     if (!mysqli_set_charset($con, "utf8")) {
        die("Error en la carga de los caracteres: " . mysqli_error($con));
    } 
    //realiza la base de datos desde el codigo y le pone el nombre la variable antes creada
    $query = "CREATE DATABASE IF NOT EXISTS $BD";

    //realiza la retificacion por si no funciona 
    if (!$query) {
        die("Error en la creacion de la base: " . mysqli_error($con));
        
    //checa ambas consultas para que no haya errores
    } 
    if (!mysqli_query($con,$query)) {  
    die("Error en la conexión total: " . mysqli_error($con));
    }
    
 /*conexion de la base de datos*/
?>    