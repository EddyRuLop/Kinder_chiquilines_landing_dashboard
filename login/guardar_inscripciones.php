<?php

    require "conexion.php";

    $nombre_nino = $_POST["nombre_nino"];
    $nombre_papa = $_POST["nombre_papa"];
    $nombre_mama = $_POST["nombre_mama"];
    $sangre = $_POST["sangre"];
    $turno = $_POST["turno"];
    $alergias = $_POST["alergias"];

$nombre_nino = $_POST['nombre_nino'];

$ruta_temporal= $_FILES['curp']['tmp_name'];
$nombre_imagen = $_FILES['curp']['name'];
$tipo_imagen = $_FILES['curp']['type'];
$peso_imagen = $_FILES['curp']['size'];


$ruta_archivos = "curps";

//nombre unico
date_default_timezone_set('America/Merida');
$fechahora = date('YmdHis');
$sufijo = bin2hex(random_bytes(8));

$nombre_unico = $fechahora . "-" . $sufijo . "-" . $nombre_imagen;

$ruta_final = $ruta_archivos . "/" . $nombre_unico;
$descripcion = $_POST['nombre_nino'];

//Validacion para el peso de la imagen
if ($peso_imagen > 1000000) {
  echo '
  <script>
    alert("La imagen que quiere subir es demasidado pesada");
    window.history.go(-1);
  </script>
  ';
  exit();
}

//validar formato de archivo imagen 
if ($tipo_imagen =="application/pdf" ) {


//para escribir la foto en la carpeta fotosproductos
move_uploaded_file($ruta_temporal, $ruta_final);}
else {  echo '
  <script>
    alert("no es el archivo");
    window.history.go(-1);
  </script>
  ';
  exit();
}

$insertar = "INSERT INTO inscripciones (curp,nombre_nino, nombre_papa, nombre_mama, sangre, turno, alergias) VALUES ('$ruta_final', '$nombre_nino', '$nombre_papa', '$nombre_mama', '$sangre', '$turno', '$alergias')";

$resultado = mysqli_query($conectar, $insertar);

if ($resultado) {
    echo '
    <script>
    alert("Se GUARDO correctamente el archivo");
    location.href="inscripciones.php"
    </script>';
} else {
    echo '
    <script>
    alert("No se guardó su archivo, intente de nuevo");
    window.history.go(-1);
    </script>';
}


?>