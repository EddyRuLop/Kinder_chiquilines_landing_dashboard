<?php 
$host = "localhost";
$user_bd= "root";
$contrasena_bd = "";
$bd = "proyecto_final";


$conectar = mysqli_connect($host, $user_bd, $contrasena_bd, $bd);

if (!$conectar) {
    echo "No se pudo conectar a la base de datos";
}