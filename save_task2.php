  <?php

  include('db.php');
  
  if (isset($_POST['guardar'])) {
    $id = $_POST['ID_Consumible'];
    $nombre = $_POST['Nombre'];
    $descripcion = $_POST['Descripcion'];
    $precio = $_POST['Precio'];
  
    
    $query = "INSERT INTO consumible (ID_Consumible, Nombre, Descripcion, Precio) VALUES ('$id', '$nombre', '$descripcion', '$precio')";
  
    $result = mysqli_query($conn, $query);
  
    if(!$result) {
      die("Error al guardar el consumible.");
    }
  

    $_SESSION['message'] = 'Consumible guardado satisfactoriamente';
    $_SESSION['message_type'] = 'realizado';
    header('Location: index2.php'); 
  }
  ?>
  

