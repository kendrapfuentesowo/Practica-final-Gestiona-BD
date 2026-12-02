<?php
// Conexión a la base de datos
$host = "localhost"; // Cambia si usas un servidor diferente
$usuario = "root";   // Tu usuario de la base de datos
$contrasena = "";    // Tu contraseña
$base_datos = "chocloteca"; // Cambia por el nombre de tu base de datos

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Consulta para obtener los registros de la tabla de libros
$sql = "SELECT ID_libro, Nombre, nombre_editorial, Genero, fecha_lanzamiento FROM libro";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros de Libros</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        h1 {
            color: #1e90ff;
            margin-bottom: 20px;
        }

        table {
            width: 80%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #1e90ff;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        button {
            background-color: #1e90ff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #1c86ee;
        }
    </style>
</head>
<body>
    <h1>Registros de Libros</h1>

    <?php if ($resultado->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre del Libro</th>
                    <th>Nombre de la Editorial</th>
                    <th>Género</th>
                    <th>Fecha de Lanzamiento</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $fila['ID_libro']; ?></td>
                        <td><?php echo htmlspecialchars($fila['Nombre']); ?></td>
                        <td><?php echo htmlspecialchars($fila['nombre_editorial']); ?></td>
                        <td><?php echo htmlspecialchars($fila['Genero']); ?></td>
                        <td><?php echo $fila['fecha_lanzamiento']; ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay registros de libros disponibles.</p>
    <?php endif; ?>

    <button onclick="location.href='formulario_libro.html'">Volver al Formulario</button>

    <?php
    // Cerrar la conexión
    $conn->close();
    ?>
</body>
</html>
