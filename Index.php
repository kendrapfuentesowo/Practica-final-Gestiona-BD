<?php
if (isset($_GET['page'])) {
    $page = $_GET['page'];

    // Usar un condicional para incluir las páginas correspondientes
    if ($page == "formulario_alumno") {
        if (file_exists("formulario_alumno.html")) {
            include "formulario_alumno.html";
        } else {
            echo "El archivo formulario_alumno.html no existe.";
        }
    } elseif ($page == "formulario_libro") {
        if (file_exists("formulario_libro.html")) {
            include "formulario_libro.html";
        } else {
            echo "El archivo formulario_libro.html no existe.";
        }
    } elseif ($page == "formulario_prestamos") { // Nuevo caso para el formulario de préstamo
        if (file_exists("formulario_prestamos.html")) {
            include "formulario_prestamos.html";
        } else {
            echo "El archivo formulario_prestamos.html no existe.";
        }
    } elseif ($page == "formulario_eliminar") { 
        if (file_exists("formulario_eliminar.html")) {
            include "formulario_eliminar.html";
        } else {
            echo "El archivo formulario_eliminar.html no existe.";
        }
    } elseif ($page == "Actualizar_registros") { 
        if (file_exists("Actualizar_registros.php")) {
            include "Actualizar_registros.php";
        } else {
            echo "El archivo Actualizar_registros.php no existe.";
        }
    } else {
        echo "Página no encontrada.";
    }
} else {
    echo "Página inicial.<br>";
    include "home.php";
    include "conexion.php";
}
?>

