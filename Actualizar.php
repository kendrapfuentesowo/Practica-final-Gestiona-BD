<?php
// Conexión a la base de datos
include("conexion.php");

//Se realiza que la conexion este funcionando
if (!$con) {
    die("Error en la conexión: " . mysqli_connect_error());
}

// Consulta para seleccionar la base 
$DB="USE kaper";
//Checamos que ambas consultas se ejecuten correctamente
if (!mysqli_query($con,$DB)) {  
    die("Error en la conexion a la base: " . mysqli_error($con));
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
//Al modificar el orden y las columnas, se modifica esta linea
$sql = "SELECT ID_Libro, Nombre, Editorial, Genero, Fecha, Estanteria, Fila, Columna FROM libros";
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
    <table>
        <thead>
            <tr>
            <!--Modifique el orden. No pasar por alto-->
                <th>ID Libro</th>
                <th>Nombre del Libro</th>
                <th>Editorial</th>
                <th>Genero</th>
                <th>Fecha de lanzamiento</th>
                <th>Estanteria</th>
                <th>Fila</th>
                <th>Columna</th>
                <th>Actualizar</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Verificar si hay registros
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    // Ajustar el orden al proporcionado
                    //Modifique el orden. No pasar por alto
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['ID_Libro']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Editorial']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Genero']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Fecha']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Estanteria']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Fila']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Columna']) . "</td>";
                    echo "</tr>";
                
            } else {
                echo "<tr><td colspan='5'>No hay registros disponibles.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Botón para volver al formulario -->
    <button onclick="window.location.href='formulario_libro.html';">Volver al formulario</button>

</body>
</html>
<?php
// Cerrar la conexión
mysqli_close($con);
?>