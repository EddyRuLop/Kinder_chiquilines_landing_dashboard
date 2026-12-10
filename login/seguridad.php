<?php 

session_start();

if ($_SESSION["autentificado"] != "SI") {
  // echo '<script> 
  //alert ("NO TIENES PERMISO DE ENTRAR")
  //location.href = "index.php";
  //</script>
  //';

header("location: index.php");
exit();
}
?>