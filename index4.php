<?php 
include("db.php");

if (isset($_POST['guardar'])) {
  $nombre_producto = $_POST['Nombre_Producto'];
  $descripcion = $_POST['Descripcion'];
  $precio = $_POST['Precio'];
  $stock = $_POST['Stock'];

  $query = "INSERT INTO almacen (Nombre_Producto, Descripcion, Precio, Stock) VALUES ('$nombre_producto', '$descripcion', '$precio', '$stock')";
  
  $result = mysqli_query($conn, $query);

  if(!$result) {
    die("Error al guardar el producto en el almacén.");
  }

  $_SESSION['message'] = 'Producto guardado satisfactoriamente';
  $_SESSION['message_type'] = 'realizado';
  header('Location: index3.php'); 
}
?>

<?php include('includes/header.php'); ?>

<main class="container p-4">
  <div class="row">
    <div class="col-md-4">
      <?php if (isset($_SESSION['message'])) { ?>
      <div class="alert alert-<?= $_SESSION['message_type']?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message']?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php session_unset(); } ?>

      <div class="card card-body">
        <form action="save_task4.php" method="POST">
        <div class="form-group">
            <input type="text" name="ID_Almacen" class="form-control" placeholder="ID_Almacen" autofocus>
          </div>
          <div class="form-group">
            <input type="text" name="Nombre_Producto" class="form-control" placeholder="Nombre del Producto" autofocus>
          </div>
          <div class="form-group">
            <input type="text" name="Descripcion" class="form-control" placeholder="Descripción">
          </div>
          <div class="form-group">
            <input type="number" name="Precio" class="form-control" placeholder="Precio" step="0.01">
          </div>
          <div class="form-group">
            <input type="number" name="Stock" class="form-control" placeholder="Stock disponible">
          </div>
          <input type="submit" name="guardar" class="btn btn-success btn-block" value="Guardar Producto">
        </form>
      </div>
    </div>

    <div class="col-md-8">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID_Almacen</th>
            <th>Nombre_Producto</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Fecha de Creación</th>
            <th>Modificar o Eliminar</th>
          </tr>
        </thead>
        <tbody>

          <?php
          $query = "SELECT * FROM almacen";
          $result_productos = mysqli_query($conn, $query);

          while($row = mysqli_fetch_assoc($result_productos)) { ?>
          <tr>
            <td><?php echo $row['ID_Almacen']; ?></td>
            <td><?php echo $row['Nombre_Producto']; ?></td>
            <td><?php echo $row['Descripcion']; ?></td>
            <td><?php echo $row['Precio']; ?></td>
            <td><?php echo $row['Stock']; ?></td>
            <td><?php echo $row['Fecha_creacion']; ?></td>
            <td>
              <a href="edit4.php?id=<?php echo $row['ID_Almacen']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
              <a href="delete_task4.php?id=<?php echo $row['ID_Almacen']?>" class="btn btn-danger">
                <i class="far fa-trash-alt"></i>
              </a>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

<?php include('includes/footer.php'); ?>





