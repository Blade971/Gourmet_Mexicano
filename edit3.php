<?php 
include("db.php");

$nombre = '';
$email = '';
$telefono = '';
$direccion = '';

if (isset($_GET['id'])) {
  $id_proveedor = $_GET['id'];
  $query = "SELECT * FROM proveedor WHERE ID_Proveedor=$id_proveedor";
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $nombre = $row['Nombre'];
    $email = $row['Email'];
    $telefono = $row['Telefono'];
    $direccion = $row['Direccion'];
  }
}

if (isset($_POST['update'])) {
  $nombre = $_POST['Nombre'];
  $email = $_POST['Email'];
  $telefono = $_POST['Telefono'];
  $direccion = $_POST['Direccion'];

  $query = "UPDATE proveedor SET Nombre = '$nombre', Email = '$email', Telefono = '$telefono', Direccion = '$direccion' WHERE ID_Proveedor = $id_proveedor";
  $result = mysqli_query($conn, $query);

  if(!$result) {
    die("Error al actualizar el proveedor.");
  }

  $_SESSION['message'] = 'Proveedor actualizado exitosamente';
  $_SESSION['message_type'] = 'success';
  header('Location: index3.php');
}
?>

<?php include('includes/header.php'); ?>

<div class="container p-4">
  <div class="row">
    <div class="col-md-6 mx-auto">
      <div class="card card-body">
        <form action="edit3.php?id=<?php echo $_GET['id']; ?>" method="POST">
          <div class="form-group">
            <input name="Nombre" type="text" class="form-control" value="<?php echo $nombre; ?>" placeholder="Actualizar Nombre del Proveedor" required>
          </div>
          <div class="form-group">
            <input name="Email" type="email" class="form-control" value="<?php echo $email; ?>" placeholder="Actualizar Email del Proveedor" required>
          </div>
          <div class="form-group">
            <input name="Telefono" type="text" class="form-control" value="<?php echo $telefono; ?>" placeholder="Actualizar Teléfono del Proveedor" required>
          </div>
          <div class="form-group">
            <input name="Direccion" type="text" class="form-control" value="<?php echo $direccion; ?>" placeholder="Actualizar Dirección del Proveedor" required>
          </div>
          <button class="btn btn-success" name="update">
            Actualizar Proveedor
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>




