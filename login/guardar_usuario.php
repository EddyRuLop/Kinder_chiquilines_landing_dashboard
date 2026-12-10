<?php

    require "conexion.php";

    $nombre = $_POST["nombre"];
    $usuario = $_POST["usuario"];
    $contrasena = $_POST["contrasena"];
    $rol = $_POST["rol"];
    

    $insertar = "INSERT INTO usuarios (nombre, usuario, contrasena, rol ) VALUES ('$nombre', '$usuario','$contrasena','$rol')";

    $query = mysqli_query($conectar, $insertar);

if ($query) {
    echo '
    <script>
    alert("Se creo correctamente");
    location.href="usuarios.php"
    </script>';
} else {
    echo '
    <script>
    alert("No se creo, intente de nuevo");
    location.href="usuarios.php"
    </script>';
}
