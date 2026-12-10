<?php 
require "seguridad.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Maestros</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <div class="ancho">
    <?php include 'dash_izq.php'?>

    <div class="dash_der margen">
      <h2 class="azul titulos">Maestros</h2> <br>


<form action="guardar_maestro.php" method="post" enctype="multipart/form-data">
  <fieldset class="margen pad">
    <div class="tit_tabla">
  <h2 class="azul left">Nuevo Maestro</h2>
</div> <br>
    <div class="campos_usuario">
     <div class="form_izq">
        <label>
          Nombre del maestro
          <br><input type="text" placeholder="Nombre Completo" name="nombre_maestro" required class="elementos">
        </label> <br>
  
          <label>
          Grupo
          <br><select name="grupo" required class="elementos">
            <option value="">Selecciona un grupo</option>
            <option value="Primero">Primero</option>
            <option value="Segundo">Segundo</option>
            <option value="Tercero">Tercero</option>
          </select>
        </label>
     </div>

     <div class="form_der centrar">
      
        <img src="../imagenes/icono-sin-foto.webp" alt=""> <br>
      
          <label>
            Foto del maestro
            <br><input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
          </label> <br>
      
      
      </div>
     </div>

    <button name="crear" type="submit" class="btn_usuario negritas centrar">Crear maestro</button>
  </fieldset>
</form>

    <br>



    <div class="tit_tabla">
      <h2 class="azul left">Usuarios registrados</h2> 
    </div> 


    <?php
    require "conexion.php";

    $datos = "SELECT * FROM maestros ORDER BY id_maestro DESC";
    $resultado = mysqli_query($conectar, $datos);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
    ?>
      <table class="tabla_usuarios">
        <tr>
          <th>Foto</th>
          <th>Matricula</th>
          <th>Nombre del maestro</th>
          <th>Grupo</th>
          <th>Eliminar</th>
        </tr>

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>
          <tr>
            <td><img src="<?php echo $fila['foto']; ?>" alt=""></td>
            <td><?php echo $fila['id_maestro']; ?></td>
            <td><?php echo $fila['nombre_maestro']; ?></td>
            <td><?php echo $fila['grupo']; ?></td>
            <td><a href="#" onclick="validar('eliminar_maestro.php?id_maestro=<?php echo $fila['id_maestro']; ?>')" class="btn_eliminar">Eliminar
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
        var eliminar = confirm("Realmente deseas ELIMINAR al MAESTRO")
        if(eliminar == true) {
            window.location = url;
        }
    }</script>



  </div>

  </div>
</body>
</html>