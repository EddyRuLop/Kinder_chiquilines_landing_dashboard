<?php 
require "conexion.php";
$id_inscripcion = $_GET["id_inscripcion"];

$consulta = "DELETE FROM inscripciones WHERE id_inscripcion = '$id_inscripcion'";

$resultado = mysqli_query($conectar, $consulta);

if($resultado){
    echo '
    <script>
    alert("Se eliminó correctamente el ALUMNO");
    location.href="inscripciones.php"
    </script>';
}else{
    echo "no se borro";
}
?>