<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9; /* Fondo claro */
            color: #333; /* Texto oscuro */
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        h1 {
            color: #1e90ff; /* Azul tecnológico */
            text-align: center;
        }

        h2 {
            color: #555;
            text-align: center;
        }

        p {
            text-align: center;
            color: #666;
            font-size: 18px;
        }

        ul {
            list-style-type: none;
            padding: 0;
            text-align: center;
        }

        ul li {
            margin: 20px 0; /* Aumentar el margen entre las opciones */
        }

        ul li a {
            text-decoration: none;
            color: #1e90ff;
            font-size: 18px;
            padding: 8px 20px;
            border: 1px solid #1e90ff;
            border-radius: 4px;
            transition: background-color 0.3s, color 0.3s;
        }

        ul li a:hover {
            background-color: #1e90ff;
            color: white;
        }

        button {
            background-color: #1e90ff; /* Azul tecnológico */
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }

        button:hover {
            background-color: #1c86ee;
        }
    </style>
</head>
<body>

    <h1>Bienvenido a Chocloteca</h1>
    <p>Esta es la página principal.</p>

    <h2>Selecciona una opción:</h2>
    <ul>
        <li><a href="?page=formulario_alumno">Registrar Alumnos</a></li>
        <li><a href="?page=formulario_libro">Registrar Libros</a></li>
        <li><a href="?page=formulario_prestamos">Registrar Préstamos</a></li>
        <li><a href="?page=Actualizar_registros">Actualizar Prestamos</a></li>
        <li><a href="?page=formulario_eliminar">Eliminar Alumnos</a></li>
    </ul>

    <!-- Botón de volver al formulario principal o página -->
    <button onclick="window.location.href='index.php';">Volver al Inicio</button>

</body>
</html>



