<?php 

include("db.php");

if(isset($_GET['id'])) {
  $id_proveedor = $_GET['id'];
  $query = "DELETE FROM proveedor WHERE ID_Proveedor = $id_proveedor";
  $result = mysqli_query($conn, $query);
  
  if(!$result) {
    die("Error al eliminar el proveedor.");
  }

  $_SESSION['message'] = 'Proveedor eliminado satisfactoriamente';
  $_SESSION['message_type'] = 'warning';
  header('Location: index3.php');
}

?>



