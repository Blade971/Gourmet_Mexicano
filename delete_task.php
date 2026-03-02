<?php

include("db.php");

if(isset($_GET['id'])) {
  $id = $_GET['id'];
  $query = "DELETE FROM cliente WHERE ID_Cliente = $id";
  $result = mysqli_query($conn, $query);
  if(!$result) {
    die("Error.");
  }

  $_SESSION['message'] = 'Se borro satisfactorimante';
  $_SESSION['message_type'] = 'warning';
  header('Location: insertar.php');
}

?>
