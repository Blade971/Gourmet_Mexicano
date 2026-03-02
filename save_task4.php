<?php

include('db.php');

if (isset($_POST['guardar'])) {
  $id_almacen = $_POST['ID_Almacen'];
  $nombre_producto = $_POST['Nombre_Producto'];
  $descripcion = $_POST['Descripcion'];
  $precio = $_POST['Precio'];
  $stock = $_POST['Stock'];

  $query = "INSERT INTO almacen (ID_Almacen,Nombre_Producto, Descripcion, Precio, Stock) VALUES ('$id_almacen','$nombre_producto', '$descripcion', '$precio', '$stock')";

  $result = mysqli_query($conn, $query);

  if(!$result) {
    die("Error al guardar el producto en el almacén.");
  }

  $_SESSION['message'] = 'Producto guardado satisfactoriamente';
  $_SESSION['message_type'] = 'realizado';
  header('Location: index4.php'); 
}
?>


  

