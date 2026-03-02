<?php
include("db.php");

$nombre = '';
$apellido = '';
$puesto = '';
$salario = '';
$telefono = '';

if (isset($_GET['id'])) {
  $id_empleado = $_GET['id'];
  $query = "SELECT * FROM empleado WHERE ID_Empleado=$id_empleado";
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $nombre = $row['Nombre'];
    $apellido = $row['Apellido'];
    $puesto = $row['Puesto'];
    $salario = $row['Salario'];
    $telefono = $row['Telefono'];
  }
}

if (isset($_POST['update'])) {
  $nombre = $_POST['Nombre'];
  $apellido = $_POST['Apellido'];
  $puesto = $_POST['Puesto'];
  $salario = $_POST['Salario'];
  $telefono = $_POST['Telefono'];

  $query = "UPDATE empleado SET Nombre = '$nombre', Apellido = '$apellido', Puesto = '$puesto', 
            Salario = '$salario', Telefono = '$telefono' WHERE ID_Empleado = $id_empleado";
  mysqli_query($conn, $query);

  $_SESSION['message'] = 'Empleado actualizado exitosamente';
  $_SESSION['message_type'] = 'Error';
  header('Location: index1.php');
}
?>

<?php include('includes/header.php'); ?>

<div class="container p-4">
  <div class="row">
    <div class="col-md-6 mx-auto">
      <div class="card card-body">
        <form action="edit1.php?id=<?php echo $_GET['id']; ?>" method="POST">
          <div class="form-group">
            <input name="Nombre" type="text" class="form-control" value="<?php echo $nombre; ?>" placeholder="Actualizar Nombre">
          </div>
          <div class="form-group">
            <input name="Apellido" type="text" class="form-control" value="<?php echo $apellido; ?>" placeholder="Actualizar Apellido">
          </div>
          <div class="form-group">
            <input name="Puesto" type="text" class="form-control" value="<?php echo $puesto; ?>" placeholder="Actualizar Puesto">
          </div>
          <div class="form-group">
            <input name="Salario" type="text" class="form-control" value="<?php echo $salario; ?>" placeholder="Actualizar Salario">
          </div>
          <div class="form-group">
            <input name="Telefono" type="text" class="form-control" value="<?php echo $telefono; ?>" placeholder="Actualizar Teléfono">
          </div>
          <button class="btn btn-success" name="update">
            Actualizar Empleado
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>


