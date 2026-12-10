<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contáctanos</title>
  <link rel="stylesheet" href="estilos.css">
   <script src="https://code.jquery.com/jquery-4.0.0.js"></script>
</head>
<body>
  <?php include 'cabecera.php' ?>
  <div class="ancho margen">
    <h1 class="titulos subtitulo_azul">Ven a conocernos</h1>
    <p>Agenda una visita o escríbenos para consultar horarios, cupo y requisitos de inscripción.</p>
  </div>

  <div class="ancho margen">
    <div class="instalaciones contenedor_undiacon margen">
      <h2 class="subtitulos">Ubicación del plantel</h2>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d238568.3908335084!2d-90.04409710546878!3d20.88691400000001!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8f561262681c2b85%3A0x59660f7dd3f36814!2sJardin%20de%20Ni%C3%B1os%20NARCISO%20MENDOZA!5e0!3m2!1ses!2smx!4v1796834003273!5m2!1ses!2smx" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>

    <div class="envia_comentario contenedor_envianos_comentario margen">
      <h2 class="subtitulos">Escríbenos</h2>
      <form action="guardar_info_contactar.php" method="post" id="form_contactanos" name="form_contactanos">
        <h4><label for="nombre">Nombre de mamá, papá o tutor</label></h4>
        <input class="elementos" type="text" name="nombre_tutor" id="nombre_tutor" ><br>

        <h4><label for="email">Correo electrónico</label></h4>
        <input class="elementos" type="email" name="email" id="email" placeholder="ej@interesado.com" ><br>

        <h4><label for="telefono">Número de teléfono</label></h4>
        <input class="elementos" type="tel" name="telefono" id="telefono" placeholder="999 999 9999" ><br>

        <h4><label for="edad_nino">Edad del niño o niña en años (opcional)</label></h4>
        <input class="elementos" type="number" name="edad_nino" id="edad_nino" min="0"><br>

        <h4><label for="motivo">Motivo de contacto</label></h4>
        <select class="elementos" name="motivo" id="motivo">
          <option value="" selected>Escoge una opción</option>
          <option value="visita">Agendar una visita</option>
          <option value="informacion">Consultar horarios y cupo</option>
          <option value="inscripcion">Solicitud de inscripción</option>
        </select><br>

        <h4><label for="mensaje">Mensaje</label></h4>
        <textarea class="elementos" name="mensaje" id="mensaje" rows="10" placeholder="Cuéntanos en qué te podemos ayudar" ></textarea><br>

        <button class="enviar" type="button" id="btn_enviar_contactanos" name="btn_enviar_contactanos">Enviar</button>
      </form>
    </div>
  </div>

  <?php include 'pie.php' ?>



  <script>
$("#btn_enviar_contactanos").click(function()
    {
  //Email

        if ($("#nombre_tutor").val().trim() == ''){
            alert("Escribe tu nombre completo");
            $("#nombre_tutor").focus();
            return false;
        }

        if ($("#email").val().trim() == ''){
            alert("Escribe tu correo electrónico");
            $("#email").focus();
            return false;
        }

         let expresionCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!expresionCorreo.test($("#email").val().trim())){
            alert("Escribe un correo electrónico válido");
            $("#email").focus();
            return false;
        }

        if ($("#telefono").val().trim() == ''){
            alert("Escribe tu telefono");
            $("#telefono").focus();
            return false;
        }

        if ($("#motivo").val().trim() == ''){
            alert("Selecciona un motivo");
            $("#motivo").focus();
            return false;
        }
          if ($("#edad_nino").val().trim() == ''){
            alert("Escribe tu correo electrónico");
            $("#edad_nino").focus();
            return false;
        }

        if ($("#mensaje").val().trim() == ''){
            alert("Escribe el mensaje sobre lo que quieres solicitar");
            $("#mensaje").focus();
            return false;
        }

        $("#form_contactanos").submit();
         })
</script>
</body>
</html>
