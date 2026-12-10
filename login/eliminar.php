<?php 
require "conexion.php";
$id_user = $_GET["id_user"];

$consulta = "DELETE FROM usuarios WHERE id_user = '$id_user'";

$resultado = mysqli_query($conectar, $consulta);

if($resultado){
    echo '
    <script>
    alert("Se eliminó correctamente el servicio");
    location.href="usuarios.php"
    </script>';
}else{
    echo "no se borro";
}
?>