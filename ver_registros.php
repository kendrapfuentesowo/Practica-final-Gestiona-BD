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
//Al modificar el orden y las columnas, se modifica esta linea
$sql = "SELECT ID, nombre, semestre, grupo, especialidad FROM alumnos";
$result = mysqli_query($con, $sql);

if ($result === false) {
    die("Error en la consulta: " . mysqli_error($con));
}
?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros de Alumnos</title>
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

        button {
            background-color: #1e90ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-align: center;
            display: block;
            margin: 20px auto;
            font-size: 16px;
        }

        button:hover {
            background-color: #1c86ee;
        }
    </style>
</head>
<body>
    <h1>Registros de Alumnos</h1>
    <table>
        <thead>
            <tr>
            <!--Modifique el orden. No pasar por alto-->
                <th>ID Alumno</th>
                <th>Nombre</th>
                <th>Semestre</th>
                <th>Grupo</th>
                <th>Especialidad</th>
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
                    echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['semestre']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['grupo']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['especialidad']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No hay registros disponibles.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <!-- Botón para volver al formulario -->
    <button onclick="window.location.href='formulario_alumno.html';">Volver al formulario</button>

</body>
</html>
<?php
// Cerrar la conexión
mysqli_close($con);
?>
