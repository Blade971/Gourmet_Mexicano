<?php

include("db.php");

if(isset($_GET['id'])) {
  $id_empleado = $_GET['id'];
  $query = "DELETE FROM empleado WHERE ID_Empleado = $id_empleado";
  $result = mysqli_query($conn, $query);
  
  if(!$result) {
    die("Error al eliminar el empleado.");
  }

  $_SESSION['message'] = 'Empleado eliminado satisfactoriamente';
  $_SESSION['message_type'] = 'Error';
  header('Location: index1.php');
}

?>

