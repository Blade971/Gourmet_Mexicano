<?php include("db.php"); ?>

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
        <form action="save_task3.php" method="POST">
          <div class="form-group">
            <input type="text" name="Nombre" class="form-control" placeholder="Nombre" autofocus>
          </div>
          <div class="form-group">
            <input type="email" name="Email" class="form-control" placeholder="Email">
          </div>
          <div class="form-group">
            <input type="text" name="Telefono" class="form-control" placeholder="Telefono">
          </div>
          <div class="form-group">
            <input type="text" name="Direccion" class="form-control" placeholder="Direccion">
          </div>
          <input type="submit" name="guardar" class="btn btn-success btn-block" value="Guardar Proveedor">
        </form>
      </div>
    </div>

    <div class="col-md-8">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID_Proveedor</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Telefono</th>
            <th>Direccion</th>
            <th>Fecha de Creación</th>
            <th>Modificar o Eliminar</th>
          </tr>
        </thead>
        <tbody>

          <?php
          $query = "SELECT * FROM proveedor";
          $result_proveedores = mysqli_query($conn, $query);    

          while($row = mysqli_fetch_assoc($result_proveedores)) { ?>
          <tr>
            <td><?php echo $row['ID_Proveedor']; ?></td>
            <td><?php echo $row['Nombre']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><?php echo $row['Telefono']; ?></td>
            <td><?php echo $row['Direccion']; ?></td>
            <td><?php echo $row['Fecha_creacion']; ?></td>
            <td>
              <a href="edit3.php?id=<?php echo $row['ID_Proveedor']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
              <a href="delete_task3.php?id=<?php echo $row['ID_Proveedor']?>" class="btn btn-danger">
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




