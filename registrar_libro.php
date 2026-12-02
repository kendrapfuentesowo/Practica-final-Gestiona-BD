
 <?php
// Conexión a la base de datos
$user = "root";
$pass = ""; // Contraseña vacía para Laragon por defecto
$server = "localhost";
$bd = "chocloteca";

$con = mysqli_connect($server, $user, $pass, $bd);

if (!$con) {
    die("Error en la conexión: " . mysqli_connect_error());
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

    // Consulta SQL para insertar los datos
    $sql = "INSERT INTO libro (nombre, nombre_editorial, Genero, fecha_lanzamiento, ID_libro) 
            VALUES ('$nombre', '$nombre_editorial', '$genero', '$fecha_lanzamiento', '$id_libro')";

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
</body>
</html>