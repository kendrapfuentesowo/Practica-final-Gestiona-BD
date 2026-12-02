
<?php
// cada que realizemos un codigo php, realiza esto lo siguiente
include("conexion.php");
// al usar include, tenemos que realizar la consulta de usar la BD
$DB="USE kaper";
// y retificar que se esta ejecutando. Al realizar query siempre va primero la variable con y la variable que realiza la accion
if (!mysqli_query($con,$DB)) {  
    die("Error en la conexion a la base: " . mysqli_error($con));
    }
//O se puede dejar el que esta predeterminado

//Al haber realizado la base desde el codigo, se realiza la tabla desde aqui y se retifica
// Modifique para que ID sea la primera columna y no la ultima
$alumnos = "CREATE TABLE IF NOT EXISTS alumnos (
ID VARCHAR (50),
nombre VARCHAR (50),
semestre VARCHAR (50),
grupo VARCHAR (50),
especialidad VARCHAR (50),
PRIMARY KEY (ID)
)";

if (!mysqli_query($con,$alumnos)) {  
    die("Error en la creacion de la tabla: " . mysqli_error($con));
    }

// Verificar que se recibieron los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $semestre = $_POST['semestre'];
    $grupo = $_POST['grupo'];
    $especialidad = $_POST['especialidad'];
    
    // Generar ID del alumno
    $primer_nombre = explode(" ", $nombre)[0]; // Extraer el primer nombre
    $iniciales_especialidad = strtoupper(substr($especialidad, 0, 3)); // Primeras 3 letras de la especialidad en mayúsculas
    $id_alumno = $primer_nombre . $semestre . $grupo . $iniciales_especialidad;

    // Consulta SQL para insertar los datos
    //Checar el orden para modificarlo
    $sql = "INSERT INTO alumnos (ID, nombre, semestre, grupo, especialidad) 
            VALUES ('$id_alumno', '$nombre', '$semestre', '$grupo', '$especialidad')";

    // Ejecutar la consulta
    if (mysqli_query($con, $sql)) {
        // Redirigir a una página de éxito
        header("Location: exito_registrando_alumno.html");
        exit();
    } else {
        echo "Error al registrar el alumno: " . mysqli_error($con);
    }

    // Cerrar la conexión
    mysqli_close($con);
}
?>

