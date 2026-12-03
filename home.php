<!DOCTYPE html>
<html lang="es">
<head>
    <title>Biblioteca Kaper</title>

    <style>

        /* 1. DISEÑO GENERAL DE LA PAGINA */

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #F9F7FA;
            color: #333333;
        }


        /* 2. ENCABEZADO PRINCIPAL */

        header {
            background-color: #3B0F39;
            color: white;
            padding: 10px 30px;

            display: flex;
            align-items: center;
            gap: 20px;
        }

        /* IMAGEN DEL LOGO */

        header img {
            width: 100px;
            height: 100px;
            object-fit: contain;
        }

        header h1 {
            font-family: Georgia, serif;
            font-size: 30px;
            color: #EFB810;
            margin: 0;
        }

        header p {
            color: white;
            font-size: 13px;
            margin: 5px 0 0;
        }


        /* 3. IMAGEN PRINCIPAL DE LA BIBLIOTECA */

        .portada {
            height: 700px;

            background-image:
                linear-gradient(rgba(0,0,0,0.35),
                rgba(0,0,0,0.50)),
                url("https://images.unsplash.com/photo-1507842217343-583bb7270b66");

            background-size: cover;
            background-position: center;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            text-align: center;
            color: white;

            position: relative;
        }


        /* 4. TITULO DE BIENVENIDA */

        .portada h2 {
            font-family: Georgia, serif;
            font-size: 100px;
            color: white;
            margin-bottom: 20px;
        }

        .portada p {
            font-size: 19px;
            font-family: Georgia, serif;
            color: white;
        }


        /* 5. CONTENEDOR DE LOS TRES BOTONES */

        .opciones {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;

            position: absolute;
            bottom: 0;

            width: 100%;
            padding: 15px 0;
        }


        /* 6. DISEÑO DE LOS BOTONES DE REGISTRO */

        .opciones a {
            background-color: #dddddd;
            color: black;

            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 17px;
            font-weight: bold;

            padding: 22px 25px;
            min-width: 150px;

            text-align: center;
            border: none;
            border-radius: 3px;

            transition: 0.3s;
        }

        .opciones a:hover {
            background-color: #3B0F39;
            color: white;
        }


        /* 7. BOTON VOLVER AL INICIO */

        .regreso {
            text-align: center;
            padding: 25px;
            background-color: #d8d8d8;
        }

        button {
            background-color: #3B0F39;
            color: white;

            padding: 12px 25px;
            border: none;
            border-radius: 5px;

            font-size: 16px;
            cursor: pointer;

            transition: 0.3s;
        }

        button:hover {
            background-color: #d8d8d8;
        }


        /* 8. PIE DE PAGINA */

        footer {
            background-color: #3B0F39;
            color: white;

            text-align: center;
            padding: 30px;

            font-size: 20px;
        }

        footer p {
            margin: 8px;
        }


    </style>

</head>

<body>
    <!-- ENCABEZADO CON LOGO -->

    <header>

        <img src="LOGO.png" alt="Logo de KAPER">

        <div>

            <h1>KAPER</h1>

            <p>Biblioteca Escolar</p>

            <p>Creada para mejorar tu vida</p>

        </div>

    </header>


    <!-- IMAGEN PRINCIPAL Y BIENVENIDA -->

    <section class="portada">
         

<p><b>¡Bienvenidos a nuestra biblioteca!</b>  <br>
<br>
    Este espacio ha sido creado para fomentar el aprendizaje, la lectura y <br>
    el conocimiento, ofreciendo acceso a información y recursos <br>
    educativos que permitan explorar, descubrir y disfrutar del <br>
    maravilloso mundo de los libros. ¡Te invitamos a conocerlo! <br>
        </p>
        <p>Un lugar donde se sueña despierto.</p>

        <div class="opciones">
            <br><br><br><br><br><br><br><br><br>
            <a href="?page=formulario_alumno">
                Registrar Alumnos
            </a>

            <a href="?page=formulario_libro">
                Registrar Libros
            </a>

            <a href="?page=formulario_prestamos">
                Registrar Préstamos
            </a>
           <a href="?page=Actualizar_libros">
               Actualizar libros
            </a>
            <a href="?page=formulario_eliminar">
                Eliminar Alumnos
            </a>
       
        </div>

    </section>

    <!-- PIE DE PAGINA -->
    <footer>

        <p>KAPER | Biblioteca Escolar</p>

        <p></p>

    </footer>


</body>
</html>

