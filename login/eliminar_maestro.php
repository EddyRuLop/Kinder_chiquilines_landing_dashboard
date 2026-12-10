<?php 
require "conexion.php";
$id_maestro = $_GET["id_maestro"];

$consulta = "DELETE FROM maestros WHERE id_maestro = '$id_maestro'";

$resultado = mysqli_query($conectar, $consulta);

if($resultado){
    echo '
    <script>
    alert("Se eliminó correctamente el MAESTRO");
    location.href="maestros.php"
    </script>';
}else{
    echo "no se borro";
}
?>