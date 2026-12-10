<?php 
require "seguridad.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscripciones</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>
  <div class="ancho">
    <?php include 'dash_izq.php'?>

    <div class="dash_der margen">
      <h2 class="azul titulos">Inscripciones</h2> <br>


      <form action="guardar_inscripciones.php" method="post" enctype="multipart/form-data">
        <fieldset class="margen pad">
          <div class="tit_tabla">
            <h2 class="azul left">Nueva solicitud</h2>
          </div>
          <br>

          <div class="campos_usuario">
            <div class="iz">
              <label>
                Nombre del papá
                <br><input type="text" placeholder="Nombre del papá" name="nombre_papa" required class="elemento">
              </label>
              <br>
              <label>
                Tipo de sangre
                <br><select name="sangre" required class="elemento">
                  <option value="">Selecciona un tipo de sangre</option>
                  <option value="A+">A+</option>
                  <option value="A-">A-</option>
                  <option value="B+">B+</option>
                  <option value="B-">B-</option>
                  <option value="AB+">AB+</option>
                  <option value="AB-">AB-</option>
                  <option value="O+">O+</option>
                  <option value="O-">O-</option>
                </select>
              </label>


              <p class="negritas azul">Turno deseado</p>
              <label>
                <input type="radio" id="matutino" name="turno" value="matutino" required> Matutino
              </label>
              <label>
                <input type="radio" id="vespertino" name="turno" value="vespertino"> Vespertino
              </label>


            </div>



            <div class="c">
              <label>
                Nombre de la mamá
                <br><input type="text" placeholder="Nombre de la mamá" name="nombre_mama" required class="elemento">
              </label>
              <br>
              <label>
                Alergias
                <br><textarea name="alergias" placeholder="Escribe las alergias (si no tiene, déjalo en blanco)" class="elemento"></textarea>
              </label>
            </div>

            <div class="d">
              <label>
                Nombre del niño o niña
                <br><input type="text" placeholder="Nombre del niño o niña" name="nombre_nino" required class="elemento">
              </label>
              <br>
              <label>
                Documento CURP
                <br><input type="file" name="curp" required class= "elemento"accept=".pdf,application/pdf" >
              </label>
            </div>
          </div>

          <div class="centrar">
            <button name="crear" type="submit" class="btn_usuario negritas centrar">Guardar solicitud</button>
          </div>
        </fieldset>
      </form>

    <br>



    <div class="tit_tabla">
      <h2 class="azul left">Usuarios registrados</h2> 
    </div> 


    <?php
    require "conexion.php";

    $datos = "SELECT * FROM inscripciones ORDER BY id_inscripcion DESC";
    $resultado = mysqli_query($conectar, $datos);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
    ?>
      <table class="tabla_usuarios">
        <tr>
          <th>Nombre del nin@</th>
          <th>Nombre del papa</th>
          <th>Nombre de la mama</th>
          <th>Tipo de sangre</th>
          <th>Alergias</th>
          <th>Turno</th>
          <th>CURP</th>
          <th>Eliminar</th>
        </tr>

        <?php
        while ($fila = $resultado->fetch_assoc()) {
        ?>
          <tr>
            <td><?php echo $fila['nombre_nino']; ?></td>
            <td><?php echo $fila['nombre_papa']; ?></td>
            <td><?php echo $fila['nombre_mama']; ?></td>
            <td><?php echo $fila['sangre']; ?></td>
            <td><?php echo $fila['alergias']; ?></td>
            <td><?php echo $fila['turno']; ?></td>
            <td><a class="mantequilla" target="_blank" href ="<?php echo $fila['curp']; ?>">Ver CURP</a></td>
          
            <td><a href="#" onclick="validar('eliminar_inscripcion.php?id_inscripcion=<?php echo $fila['id_inscripcion']; ?>')" class="btn_eliminar">Eliminar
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
</body>
</html>
