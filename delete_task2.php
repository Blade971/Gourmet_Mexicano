<?php

include("db.php");

if(isset($_GET['id'])) {
  $id_consumible = $_GET['id'];
  $query = "DELETE FROM consumible WHERE ID_Consumible = $id_consumible";
  $result = mysqli_query($conn, $query);
  
  if(!$result) {
    die("Error al eliminar el consumible.");
  }

  $_SESSION['message'] = 'Consumible eliminado satisfactoriamente';
  $_SESSION['message_type'] = 'realizado';
  header('Location: index2.php');
}

?>


