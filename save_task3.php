<?php 

include('db.php');

if (isset($_POST['guardar'])) {
  $id_proveedor = $_POST['ID_Proveedor'];
  $nombre = $_POST['Nombre'];
  $email = $_POST['Email'];
  $telefono = $_POST['Telefono'];
  $direccion = $_POST['Direccion'];

  $query = "INSERT INTO proveedor (ID_Proveedor, Nombre, Email, Telefono, Direccion) VALUES ('$id_proveedor', '$nombre', '$email', '$telefono', '$direccion')";

  $result = mysqli_query($conn, $query);

  if(!$result) {
    die("Error al guardar el proveedor.");
  }

  $_SESSION['message'] = 'Proveedor guardado satisfactoriamente';
  $_SESSION['message_type'] = 'realizado';
  header('Location: index3.php'); 
}
?>

  

