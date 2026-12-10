<?php 
require "seguridad.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Usuarios</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <div class="ancho">
    <?php include 'dash_izq.php'?>

    <div class="dash_der margen">
      <h2 class="azul titulos">Usuarios</h2> <br>


<form action="guardar_usuario.php" method="post" enctype="multipart/form-data">
  <fieldset class="margen pad">
    <div class="tit_tabla">
  <h2 class="azul left">Nuevo Usuario</h2>
</div> <br>
    <div class="campos_usuario">
     <div class="form_izq">
        <label>
          Nombre completo
          <br><input type="text" placeholder="Nombre Completo" name="nombre" required class="elementos">
        </label> <br>
  
          <label>
          Contraseña
          <br><input type="password" name="contrasena"
                 min="6" required class="elementos">
        </label>
     </div>

     <div class="form_der">
        <label>
          Nombre de usuario
          <br><input type="text" placeholder="Nombre de usuario" name="usuario" required class="elementos">
        </label> <br>
        <label>
          Rol
          <br><select name="rol" required class="elementos">
            <option value="">Selecciona un rol</option>
            <option value="personal">Personal</option>
            <option value="administrador">Administrador</option>
          </select>
        </label>
      </div>
     </div>

    <button name="crear" type="submit" class="btn_usuario negritas centrar">Crear usuario</button>
  </fieldset>
</form>

    <br>



    <div class="tit_tabla">
      <h2 class="azul left">Usuarios registrados</h2> 
    </div> 


    <?php
    require "conexion.php";

    $datos = "SELECT * FROM usuarios ORDER BY id_user DESC";
    $resultado = mysqli_query($conectar, $datos);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
    ?>
      <table class="tabla_usuarios">
        <tr>
          <th>Nombre</th>
          <th>Usuario</th>
          <th>Contraseña</th>
          <th>Rol</th>
          <th>Eliminar</th>
        </tr>

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>
          <tr>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['usuario']; ?></td>
            <td><?php echo $fila['contrasena']; ?></td>
            <td><?php echo $fila['rol']; ?></td>
            <td><a href="#" onclick="validar('eliminar.php?id_user=<?php echo $fila['id_user']; ?>')" class="btn_eliminar">Eliminar
            </a></td>
          </tr>
        <?php
        }
        ?>
      </table>
    <?php
    } elseif ($resultado) {
    ?>
      <h3>No hay usuarios registrados</h3>
    <?php
    } else {
    ?>
      <h3>No se pudieron cargar los usuarios</h3>
    <?php
    }
    ?>
  </div>

  <script>
    function validar(url){
        var eliminar = confirm("Realmente deseas ELIMINAR el DATO")
        if(eliminar == true) {
            window.location = url;
        }
    }</script>



  </div>

  </div>
</body>
</html>