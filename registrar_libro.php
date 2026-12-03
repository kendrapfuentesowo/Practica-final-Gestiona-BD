
 <?php
// Conexión a la base de datos
$user = "root";
$pass = ""; // Contraseña vacía para Laragon por defecto
$server = "localhost";
$bd = "kaper";

$con = mysqli_connect($server, $user, $pass, $bd);

if (!$con) {
    die("Error en la conexión: " . mysqli_connect_error());
}

//Orden de columnas modificado
$Libros = "CREATE TABLE IF NOT EXISTS libros (
    ID_Libro Varchar (50),
    Nombre VARCHAR (50),
    Editorial VARCHAR (50),
    Genero VARCHAR (50),
    Fecha INT,
    Estanteria VARCHAR (50),
    Fila VARCHAR (50),
    Columna Varchar (50),
    PRIMARY KEY (ID_Libro)
    )";

if (!mysqli_query($con,$Libros)) {  
    die("Error en la creacion de la tabla: " . mysqli_error($con));
    }

// Verificar que se recibieron los datos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $nombre_editorial = $_POST['editorial']; // Cambiado a "nombre_editorial"
    $genero = $_POST['genero'];
    $fecha_lanzamiento = $_POST['fecha']; // Cambiado a "fecha_lanzamiento"
    $estanteria = $_POST['estanteria'];
    $fila = $_POST['fila'];
    $columna = $_POST['columna'];

    // Generar ID del libro
    $id_libro = strtoupper("$estanteria-$fila-$columna");

    //Colocar Nomenclatura a los estantes
    $Estan = "EST-" . $estanteria;
    $Fil = "FILA-" . $fila;
    $Colum = "COLUMNA-" . $columna;

    // Consulta SQL para insertar los datos
    $sql = "INSERT INTO libros (ID_Libro, Nombre, Editorial, Genero, Fecha, Estanteria, Fila, Columna) 
            VALUES ( '$id_libro', '$nombre', '$nombre_editorial', '$genero', '$fecha_lanzamiento', '$Estan', '$Fil', '$Colum')";

    // Ejecutar la consulta
    if (mysqli_query($con, $sql)) {
        header("Location: Libro registrado exitosamente.html");
        exit();
    } else {
        echo "Error al registrar el libro: " . mysqli_error($con);
    }

    // Cerrar la conexión
    mysqli_close($con);
}
?>