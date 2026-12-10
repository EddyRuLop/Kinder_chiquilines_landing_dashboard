<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kinder Chiquilines</title>
  <meta name="description" content="Sitio Web, pagina Inicio de Kinder Chiquilines">
  <link rel="stylesheet" href="estilos.css">
  <script src="https://code.jquery.com/jquery-4.0.0.js"></script>
</head>
<body>
 
  <?php include 'cabecera.php'?>
  <div class="contenedor_img_central ancho margen">

    <h1>Aquí empieza <br> <span class="mantequilla">la aventura.</span></h1> <br>
    <p>Un lugar para hacer amigos y aprender jugando.</p>
  </div>

  <div class="contenedor_quienesomos ancho margen">
    <div class="contenedor_img_logo">
      <img src="imagenes/logo-chiquilines.png" alt="">
    </div>

    <div class="quienes_somos">
      <h2 class="subtitulo_azul titulos">¿QUIÉNES SOMOS?</h2>
      <hr class="linea">
      <h4 class="negritas">Somos Kínder Chiquilines, un preescolar donde los niños aprenden jugando. Entre cuentos, juegos en el patio y actividades de arte, los acompañamos a descubrir lo que les gusta, hacer amigos y ganar confianza para intentar cosas nuevas. <br><br>

Queremos que cada peque se sienta bienvenido y tenga espacio para crecer a su ritmo, en un ambiente cercano también para las familias.</h4> <br>
       
  
    </div>
  </div>

    <div class="contenedor_manos_ala_obra margen ancho">

    <h5>NUESTRA FORMA DE APRENDER:</h5>
    <h2 class="subtitulo1 titulos">Manos a la obra.</h2>

      <div class="contenedor_crear">
        <div class="icono1"><img src="imagenes/crear-y-explorar.webp" alt=""></div>
        <h2 class="subtitulos">Crear y explorar.</h2>
        <p>Color, texturas y materiales.</p>
      </div>
  
      <div class="contenedor_aprender">
        <div class="icono2">
          <img src="imagenes/aprender-jugando.webp" alt="">
          <h2 class="subtitulos">Aprender jugando</h2>
          <p>Movimiento y retos compartidos.</p>
        </div>
      </div>

      <div class="contenedor_compartir">
        <div class="icono3"><img src="imagenes/compartir-historias.webp" alt=""></div>
        <h2 class="subtitulos">Compartir historias</h2>
        <p>Cuentos, voces y conversaciones.</p>
      </div>
    </div>


<div class="contenedor_undiacon ancho margen">

 <div class="undiacon">
    <h2 class="subtitulo_azul titulos">Un día con Chiquilines</h2> 
    <hr class="linea">
    <p>Del juego en el patio al cuento en la mañana, conoce cómo se vive una jornada en el kínder.</p> <br>
    <p>¿Te gustaría conocer el salón y el patio?</p>
    <a class="conocenos" href="instalaciones.php">Explora nuestras instalaciones</a>
  </div>

  <div class="video">
    <div class="contenedor_video">
      <iframe src="https://www.youtube.com/embed/q1bsQkTIcPQ?si=gWQHsmJyhmeOcT4L" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
  </div>

 
</div>

  

 <div class="admisiones ancho margen">

    <div class="visita">
      <h5>ADMISIONES</h5>
      <h2 class="titulos">Tu Primera Visita.</h2> <br>
      <p>Conoce al equipo y pregunta por el cupo del grado que te interesa. Te orientamos sobre la inscripción.</p> <br>
      <a class="btn_contactanos" href="contactanos.php">Contáctanos</a>
    </div>

    <div class="contenedor_tabla ancho centrar">
      <h3 class="subtitulo_azul subtitulos">Grados y horarios</h3>
  
      <table class="tabla_cursos">
        <thead>
          <tr>
            <th>Grado</th>
            <th>Horario</th>
          </tr>
        </thead>
  
        <tbody>
          <tr>
            <td>1er Grado</td>
            <td class="">8:00 am a 11:00 am</td>
          </tr>
  
          <tr>
            <td>2do Grado</td>
            <td class="gris">9:00 am a 12:00 am</td>
          </tr>
  
          <tr>
            <td>3er Grado</td>
            <td class="gris">12:00 am a 3:00 pm</td>
          </tr>
        </tbody>
      </table>
    </div> <br><br>
  
 </div>

<div class="contenedor_loquedicen_familias ancho margen">


<div class="experiencias">
    <div class="experiencias_tit">
      <h2 class="titulos">Lo que dicen las familias</h2>
      <p>Experiencias de la comunidad de "Chiquilines"</p>
    </div>
    
      
    <?php
    require "login/conexion.php";

    $datos = "SELECT * FROM comentarios ORDER BY id DESC LIMIT 5";
    $resultado = mysqli_query($conectar, $datos);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
    ?>
   

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>
        <div class="comentarios">
         <h4 class="subtitulo_azul"> <?php echo $fila['nombre']; ?></h4>
      <p> <?php echo $fila['comentario']; ?></p>
            
           </div>
            
        <?php
        }
        ?>
      </table>
    <?php
    } elseif ($resultado) {
    ?>
      <h3>No hay comentarios</h3>
    <?php
    } else {
    ?>
      <h3>No se pudieron cargar los comentarios</h3>
    <?php
    }
    ?>
     
    
</div>

<div class="img_comentarios">
  <img src="imagenes/familias.webp" alt="">
</div>
</div>

<div class="contenedor_envianos_comentario ancho margen">
  <div class="instalaciones">
    <img src="imagenes/instalaciones.webp" alt="">
    <a class="conocenos" href="instalaciones.php">Conoce nuestras instalaciones y maestros</a>
  </div>

  <div class="envia_comentario">
    <h2 class="subtitulo_azul titulos">Deja tu comentario.</h2>
      
    <form action="guardar_comentarios.php" method="post" id="formulario" name="formulario">
      <h4>Nombre para mostrar</h4>
      <input class="elementos" type="text" placeholder="Ej. Maria Gonzalez" id="nombre" name="nombre"> <br>
      <h4>Tu comentario:</h4>
      <textarea class="elementos" name="comentario" id="comentario"></textarea> <br>
       <button class="enviar" id="enviar" name="enviar" type="submit">Enviar Comentario</button>
  
    </form>

  </div>

</div>

<?php include 'pie.php'?>

  <script>
$("#enviar").click(function()
    {
  //Email
        if ($("#nombre").val().trim() == ''){
            alert("Escribe tu nombre");
            $("#nombre").focus();
            return false;
        }

        if ($("#comentario").val().trim() == ''){
            alert("Escribe un comentario");
            $("#comentario").focus();
            return false;
        }

        $("#formulario").submit();
         })
</script>
 
</body>
</html>

 