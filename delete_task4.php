<?php  

include("db.php");

if(isset($_GET['id'])) {
  $id_almacen = $_GET['id'];
  $query = "DELETE FROM almacen WHERE ID_Almacen = $id_almacen";
  $result = mysqli_query($conn, $query);
  
  if(!$result) {
    die("Error al eliminar el producto del almacén.");
  }

  $_SESSION['message'] = 'Producto eliminado satisfactoriamente';
  $_SESSION['message_type'] = 'warning';
  header('Location: index4.php');
}
?>



