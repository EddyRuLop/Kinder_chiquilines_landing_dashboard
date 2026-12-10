<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
<div class="fondo_login">
  <br>
    <div class="login ancho margen">
     <div class="inicio_form centrar">
        <img src="../imagenes/logo-chiquilines.png" alt="">
        <h2 class="subtitulo_azul titulos margen">Acceso del personal</h2> <br>
     </div>
  
       <form class="
      form_login" action="autentificar.php" method="post" id="autentificar">

      <h4 class="elh4"><label for="usuario">Usuario</label></h4>
      <input class="elemento" type="text" placeholder="Usuario" id="usuario" name="usuario" required> <br>

      <h4 class="elh4"><label for="contrasena">Contrasena</label></h4>
        <input placeholder="Contrasena" type="password" maxlength="20" id="contrasena" name="contrasena" class="elemento" required minlength="5">
      <br>
  
      <button class="btn_login" name="login" id="login" type="submit">Iniciar Sesion</button>
      </form>
  
    </div>
</div>
</body>
</html>