<?php
include("db.php");

$nombre = '';
$descripcion = '';
$precio = '';

if (isset($_GET['id'])) {
  $id_consumible = $_GET['id'];
  $query = "SELECT * FROM consumible WHERE ID_Consumible=$id_consumible";
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $nombre = $row['Nombre'];
    $descripcion = $row['Descripcion'];
    $precio = $row['Precio'];
  }
}

if (isset($_POST['update'])) {
  $nombre = $_POST['Nombre'];
  $descripcion = $_POST['Descripcion'];
  $precio = $_POST['Precio'];

  $query = "UPDATE consumible SET Nombre = '$nombre', Descripcion = '$descripcion', Precio = '$precio' WHERE ID_Consumible = $id_consumible";
  $result = mysqli_query($conn, $query);

  if(!$result) {
    die("Error al actualizar el consumible.");
  }

  $_SESSION['message'] = 'Consumible actualizado exitosamente';
  $_SESSION['message_type'] = 'success';
  header('Location: index2.php');
}
?>

<?php include('includes/header.php'); ?>

<div class="container p-4">
  <div class="row">
    <div class="col-md-6 mx-auto">
      <div class="card card-body">
        <form action="edit2.php?id=<?php echo $_GET['id']; ?>" method="POST">
          <div class="form-group">
            <input name="Nombre" type="text" class="form-control" value="<?php echo $nombre; ?>" placeholder="Actualizar Nombre del Consumible" required>
          </div>
          <div class="form-group">
            <textarea name="Descripcion" class="form-control" placeholder="Actualizar Descripción del Consumible" required><?php echo $descripcion; ?></textarea>
          </div>
          <div class="form-group">
            <input name="Precio" type="number" class="form-control" value="<?php echo $precio; ?>" placeholder="Actualizar Precio del Consumible" step="0.01" required>
          </div>
          <button class="btn btn-success" name="update">
            Actualizar Consumible
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>



