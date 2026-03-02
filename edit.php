<?php 
include("db.php");

$nombre = '';
$apellido = '';
$telefono = '';
$email = '';
$direccion = '';
$precio = '';
$metodo_pago = '';

if (isset($_GET['id'])) {
  $id_cliente = $_GET['id'];
  $query = "SELECT * FROM cliente WHERE ID_Cliente=$id_cliente";
  
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $id_consumible = $row['ID_Consumible'];
    $nombre = $row['Nombre'];
    $apellido = $row['Apellido'];
    $telefono = $row['Telefono'];
    $email = $row['Email'];
    $direccion = $row['Direccion'];
 
    $precio = $row['Precio'];
    $metodo_pago = $row['Metodo_Pago'];
  }
}

if (isset($_POST['update'])) {
  $id_consumible = $_POST['ID_Consumible'];
  $nombre = $_POST['Nombre'];
  $apellido = $_POST['Apellido'];
  $telefono = $_POST['Telefono'];
  $email = $_POST['Email'];
  $direccion = $_POST['Direccion'];
  $precio = $_POST['Precio'];
  $metodo_pago = $_POST['Metodo_Pago'];

  $query_cliente = "UPDATE cliente 
                    SET ID_Consumible = '$id_consumible', Nombre = '$nombre', Apellido = '$apellido', Telefono = '$telefono', 
                        Email = '$email', Direccion = '$direccion', Precio = '$precio', Metodo_Pago = '$metodo_pago' 
                    WHERE ID_Cliente = $id_cliente";
  mysqli_query($conn, $query_cliente);

  

  $_SESSION['message'] = 'Cliente actualizado exitosamente';
  $_SESSION['message_type'] = 'warning';
  header('Location: insertar.php');
}
?>

<?php include('includes/header.php'); ?>

<div class="container p-4">
  <div class="row">
    <div class="col-md-6 mx-auto">
      <div class="card card-body">
        <form action="edit.php?id=<?php echo $_GET['id']; ?>" method="POST">
        <div class="form-group">
            <input name="ID_Consumible" type="text" class="form-control" value="<?php echo $id_consumible; ?>" placeholder="Actualizar ID_Consumible">
          </div>
          <div class="form-group">
            <input name="Nombre" type="text" class="form-control" value="<?php echo $nombre; ?>" placeholder="Actualizar Nombre">
          </div>
          <div class="form-group">
            <input name="Apellido" type="text" class="form-control" value="<?php echo $apellido; ?>" placeholder="Actualizar Apellido">
          </div>
          <div class="form-group">
            <input name="Telefono" type="text" class="form-control" value="<?php echo $telefono; ?>" placeholder="Actualizar Teléfono">
          </div>
          <div class="form-group">
            <input name="Email" type="email" class="form-control" value="<?php echo $email; ?>" placeholder="Actualizar Email">
          </div>
          <div class="form-group">
            <input name="Direccion" type="text" class="form-control" value="<?php echo $direccion; ?>" placeholder="Actualizar Dirección">
          </div>
          <div class="form-group">
            <input name="Precio" type="text" class="form-control" value="<?php echo $precio; ?>" placeholder="Actualizar Precio">
          </div>
          <div class="form-group">
            <input name="Metodo_Pago" type="text" class="form-control" value="<?php echo $metodo_pago; ?>" placeholder="Actualizar Método de Pago">
          </div>
          <button class="btn btn-success" name="update">
            Actualizar Cliente
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>
