<?php
// Datos de conexión a la base de datos
$host = "localhost";
$usuario = "root";
$password = "";
$base_datos = "chocloteca";

// Crear conexión
$conn = new mysqli($host, $usuario, $password, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener datos del formulario
$id_alumno = $_POST['id_alumno'];
$id_libro = $_POST['id_libro'];
$fecha_prestamo = $_POST['fecha_prestamo'];
$fecha_devolucion = $_POST['fecha_devolucion'];

try {
    // Preparar y ejecutar consulta SQL (usando los nombres correctos de columnas)
    $sql = "INSERT INTO prestamos (ID_alumnos, ID_libro, fecha_prestamo, fecha_devolucion) 
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $ID_alumnos, $ID_libro, $fecha_prestamo, $fecha_devolucion);

    if ($stmt->execute()) {
        echo "Préstamo registrado con éxito.";
    } else {
        throw new Exception("Error al registrar el préstamo: " . $stmt->error);
    }
} catch (mysqli_sql_exception $e) {
    // Mostrar error o redirigir a una página amigable
    echo "Error: " . $e->getMessage();
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>
