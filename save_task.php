
<?php

include('db.php');

if (isset($_POST['guardar'])) {
  $id_cliente = $_POST['ID_Cliente'];
  $id_consumible = $_POST['ID_Consumible'];
  $nombre = $_POST['Nombre'];
  $apellido = $_POST['Apellido'];
  $telefono = $_POST['Telefono'];
  $email = $_POST['Email'];
  $direccion = $_POST['Direccion'];
  $precio = $_POST['Precio'];
  $metodo_pago = $_POST['Metodo_Pago'];
  $precio_total = $_POST['Precio_Total'];
  if($precio>=400)
  {
   $precio_total=$precio-($precio*.10); 
  }else{
    $precio_total=$precio;
  }
  $query_cliente = "INSERT INTO cliente(ID_Cliente, ID_Consumible, Nombre, Apellido, Telefono, Email, Direccion, Precio, Metodo_Pago, Precio_Total) 
                    VALUES ('$id_cliente','$id_consumible', '$nombre', '$apellido', '$telefono', '$email', '$direccion', '$precio','$metodo_pago',$precio_total)";
  $result_cliente = mysqli_query($conn, $query_cliente);

  if (!$result_cliente) {
    die("Error al guardar cliente.");
  }



  $_SESSION['message'] = 'Se guardó satisfactoriamente';
  $_SESSION['message_type'] = 'success';
  header('Location: insertar.php');
}

?>
