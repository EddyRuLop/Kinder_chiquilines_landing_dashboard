<?php

    require "conexion.php";

    $nombre_maestro = $_POST["nombre_maestro"];
    $grupo = $_POST["grupo"];
/*
    $foto = $_POST["foto"];
    

    $insertar = "INSERT INTO maestros (nombre_maestro, grupo, foto ) VALUES ('$nombre_maestro', '$grupo','$foto')";

    $query = mysqli_query($conectar, $insertar);

if ($query) {
    echo '
    <script>
    alert("Se creo correctamente");
    location.href="maestros.php"
    </script>';
} else {
    echo '
    <script>
    alert("No se creo, intente de nuevo");
    location.href="maestros.php"
    </script>';
}

*/
$nombre_maestro = $_POST['nombre_maestro'];

$ruta_temporal= $_FILES['foto']['tmp_name'];
$nombre_imagen = $_FILES['foto']['name'];
$tipo_imagen = $_FILES['foto']['type'];
$peso_imagen = $_FILES['foto']['size'];


$ruta_archivos = "fotos_maestros";

//nombre unico
date_default_timezone_set('America/Merida');
$fechahora = date('YmdHis');
$sufijo = bin2hex(random_bytes(8));

$nombre_unico = $fechahora . "-" . $sufijo . "-" . $nombre_imagen;

$ruta_final = $ruta_archivos . "/" . $nombre_unico;
$descripcion = $_POST['nombre_maestro'];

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
if ($tipo_imagen =="image/jpg" || $tipo_imagen == "image/png"  || $tipo_imagen == "image/jpeg" || $tipo_imagen == "image/webp") {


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

$insertar = "INSERT INTO maestros (foto, nombre_maestro, grupo) VALUES ('$ruta_final', '$nombre_maestro', '$grupo')";

$resultado = mysqli_query($conectar, $insertar);

if ($resultado) {
    echo '
    <script>
    alert("Se GUARDO correctamente el archivo");
    location.href="maestros.php"
    </script>';
} else {
    echo '
    <script>
    alert("No se guardó su archivo, intente de nuevo");
    window.history.go(-1);
    </script>';
}


?>