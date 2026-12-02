<?php
// Conexión a la base de datos
$user = "root";
$pass = "";
$server = "localhost";
$bd = "chocloteca";

$con = mysqli_connect($server, $user, $pass, $bd);

if (!$con) {
    die("Error en la conexión: " . mysqli_connect_error());
}

// Consulta para obtener los registros de los préstamos
$sql = "SELECT id_alumno, id_libro, fecha_prestamo, fecha_devolucion FROM prestamos";
$result = mysqli_query($con, $sql);

if ($result === false) {
    die("Error en la consulta: " . mysqli_error($con));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros de Préstamos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #1e90ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 16px;
        }

        th, td {
            text-align: left;
            padding: 12px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #1e90ff;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .btn-regresar {
            background-color: #32cd32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;
            display: block;
            width: 200px;
            margin: 0 auto;
        }

        .btn-regresar:hover {
            background-color: #28a828;
        }
    </style>
</head>
<body>
    <h1>Registros de Préstamos</h1>
    <table>
        <thead>
            <tr>
                <th>ID Alumno</th>
                <th>ID Libro</th>
                <th>Fecha de Préstamo</th>
                <th>Fecha de Devolución</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Verificar si hay registros
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Mostrar cada registro en una fila de la tabla
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id_alumno']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['id_libro']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['fecha_prestamo']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['fecha_devolucion']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No hay registros disponibles.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Botón para regresar al formulario de préstamos -->
    <button class="btn-regresar" onclick="window.location.href='formulario_prestamos.html'">Regresar al Formulario</button>
</body>
</html>

<?php
// Cerrar la conexión
mysqli_close($con);
?>
