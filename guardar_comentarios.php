<?php

    require "login/conexion.php";

    $nombre = $_POST["nombre"];
    $comentario = $_POST["comentario"];
    

    $insertar = "INSERT INTO comentarios (nombre, comentario) VALUES ('$nombre', '$comentario')";

    $query = mysqli_query($conectar, $insertar);

if ($query) {
    echo '
    <script>
    alert("Se envio correctamente");
    location.href="index.php"
    </script>';
} else {
    echo '
    <script>
    alert("No se envio, intente de nuevo");
    location.href="index.php"
    </script>';
}
