<?php 

$usuario = addslashes($_POST["usuario"]);
$contrasena = addslashes($_POST["contrasena"]);

require "conexion.php";

$comparar = "SELECT * FROM usuarios WHERE usuario='$usuario' AND contrasena='$contrasena'";

$resultado = mysqli_query($conectar, $comparar);

if (mysqli_num_rows($resultado) > 0) {
  session_start();
  $_SESSION["autentificado"] = "SI";


  //Sirve para redireccionar a otra pagina
  header ("location: principal.php");

} else {
  echo '
    <script>
    alert("ERROR EN LA AUTENTIFICACION");
    location.href = "index.php"; 
    </script>
  ';
}
?>