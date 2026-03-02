<?php  

include("db.php");
$id_almacen = '';
$nombre_producto = '';
$descripcion = '';
$precio = '';
$stock = '';

if (isset($_GET['id'])) {
  $id_almacen = $_GET['id'];
  $query = "SELECT * FROM almacen WHERE ID_Almacen=$id_almacen";
  $result = mysqli_query($conn, $query);

  if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_array($result);
    $id_almacen = $row['ID_Almacen'];
    $nombre_producto = $row['Nombre_Producto'];
    $descripcion = $row['Descripcion'];
    $precio = $row['Precio'];
    $stock = $row['Stock'];
  }
}

if (isset($_POST['update'])) {
  $id_almacen = $_POST['ID_Almacen'];
  $nombre_producto = $_POST['Nombre_Producto'];
  $descripcion = $_POST['Descripcion'];
  $precio = $_POST['Precio'];
  $stock = $_POST['Stock'];

  $query = "UPDATE almacen SET ID_Almacen = '$id_almacen', Nombre_Producto = '$nombre_producto', Descripcion = '$descripcion', Precio = '$precio', Stock = '$stock' WHERE ID_Almacen = $id_almacen";
  $result = mysqli_query($conn, $query);

  if(!$result) {
    die("Error al actualizar el producto en el almacén.");
  }

  $_SESSION['message'] = 'Producto actualizado exitosamente';
  $_SESSION['message_type'] = 'success';
  header('Location: index4.php');
}
?>

<?php include('includes/header.php'); ?>

<div class="container p-4">
  <div class="row">
    <div class="col-md-6 mx-auto">
      <div class="card card-body">
        <form action="edit4.php?id=<?php echo $_GET['id']; ?>" method="POST">
        <div class="form-group">
            <input name="ID_Almacen" type="text" class="form-control" value="<?php echo $id_almacen; ?>" placeholder="Actualizar ID_Almacen" required>
          </div>
          <div class="form-group">
            <input name="Nombre_Producto" type="text" class="form-control" value="<?php echo $nombre_producto; ?>" placeholder="Actualizar Nombre del Producto" required>
          </div>
          <div class="form-group">
            <textarea name="Descripcion" class="form-control" placeholder="Actualizar Descripción del Producto" required><?php echo $descripcion; ?></textarea>
          </div>
          <div class="form-group">
            <input name="Precio" type="number" class="form-control" value="<?php echo $precio; ?>" placeholder="Actualizar Precio del Producto" required>
          </div>
          <div class="form-group">
            <input name="Stock" type="number" class="form-control" value="<?php echo $stock; ?>" placeholder="Actualizar Stock del Producto" required>
          </div>
          <button class="btn btn-success" name="update">
            Actualizar Producto
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('includes/footer.php'); ?>





