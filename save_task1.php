<?php

include('db.php');

if (isset($_POST['guardar'])) {
  $id = $_POST['ID_Empleado'];
  $nombre = $_POST['Nombre'];
  $apellido = $_POST['Apellido'];
  $puesto = $_POST['Puesto'];
  $salario = $_POST['Salario'];
  $telefono = $_POST['Telefono'];
  $query = "INSERT INTO empleado(ID_Empleado, Nombre, Apellido, Puesto, Salario, Telefono) VALUES ('$id', '$nombre', '$apellido', '$puesto', '$salario', '$telefono')";

  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Error.");
  }

  $_SESSION['message'] = 'Se guardó satisfactoriamente';
  $_SESSION['message_type'] = 'realizado';
  header('Location: index1.php');
}

?>

