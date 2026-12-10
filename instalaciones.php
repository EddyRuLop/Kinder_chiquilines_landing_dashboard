<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Instalaciones</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <?php include 'cabecera.php'?>
  <div class="inicio_ins ancho margen">
    <h1>Conoce nuestras instalaciones</h1>
    <p>Un recorrido por los lugares donde los niños juegan, crean y conviven.</p>
  
    <img src="imagenes/salon.webp" alt="">
    <h2 class="subtitulo_azul titulos">El salón</h2>
    <p>Mesas a su altura y materiales para explorar a su ritmo.</p>
  
  </div>
  <div class="areas ancho margen centrar">
    <div class="patio">
      <img src="imagenes/patio.webp" alt="">
      <h2 class="subtitulo_azul titulos">Patio de juegos</h2>
    </div>

    <div class="arte">
      <img src="imagenes/arte.webp" alt="">
      <h2 class="subtitulo_azul titulos">Área de arte</h2>
    </div>
  </div>

  <div class="rincon_lectura ancho margen">
    <div class  ="img_lec">
      <img src="imagenes/lectura.webp" alt="">
    </div>

    <div class="rincon">
      <h2 class="subtitulo_azul titulos">Rincón de lectura</h2>
      <p>Cuentos para compartir en grupo y conversar sobre todo</p>
    </div>
  </div>

  <div class="conoce_tus_maestros ancho margen">
    <h2 class="subtitulo_azul titulos">Conoce a tus maestros:</h2>


    <?php
    require "login/conexion.php";

    $datos = "SELECT * FROM maestros ORDER BY id_maestro DESC";
    $resultado = mysqli_query($conectar, $datos);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
    ?>
        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>
          <div class="elemento_maestros">
          
            <img src="login/<?php echo $fila['foto']; ?>" alt="">
            <h4><?php echo $fila['nombre_maestro']; ?></h4>
             <p class="negritas">Grupo: &nbsp; <?php echo $fila['grupo']; ?></p>
          </div>
        <?php
        }
    }
    ?>

             
  </div>




<div class="contenedor_envianos_comentario ancho margen">
  <div class="instalaciones">
    <img src="imagenes/Maestra, familia y niño dibujando juntos.png" alt="">

  </div>

  <div class="envia_comentario">
    <h2 class="subtitulo_azul titulos">Deja tu comentario acerca del maestro.</h2>
      
     
    <form action="guardar_comentarios.php" method="post" id="formulario" name="formulario">

      <h4>Selecciona un maestro:</h4>
       <select class="elementos" name="maestro_evaluado" id="maestro_evaluado">

      <option value="" selected>Escoge tu maestro</option>
      <?php 
      include "login/conexion.php";
      $todos_usuarios = "SELECT * FROM maestros ORDER BY nombre_maestro ASC";
      $resultado = mysqli_query($conectar, $todos_usuarios);
      while ($row = mysqli_fetch_assoc($resultado)) {
      ?>
      
        <option value="<?php echo $row["nombre_maestro"]; ?>"><?php echo $row["nombre_maestro"]; ?></option>
      <?php
      }
      mysqli_free_result($resultado)
      ?>
      </select>

      <h4>Tu comentario:</h4>
      <textarea class="elementos" name="comentario" id="comentario"></textarea> <br>
       <button class="enviar" id="enviar" name="enviar" type="submit">Enviar Comentario</button>
  
    </form>

  </div>

</div>

<?php include 'pie.php'?>


  <script>
    document.getElementById("formulario").onsubmit = function () {
        var maestro = document.getElementById("maestro_evaluado");
        var comentario = document.getElementById("comentario");

        if (maestro.value === "") {
            alert("Selecciona un maestro");
            maestro.focus();
            return false;
        }

        if (comentario.value.trim() === "") {
            alert("Escribe un comentario");
            comentario.focus();
            return false;
        }
    };
  </script>

</body>
</html>


