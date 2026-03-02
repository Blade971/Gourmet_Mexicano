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
        <form action="save_task1.php" method="POST">
          <div class="form-group">
            <input type="text" name="Nombre" class="form-control" placeholder="Nombre" autofocus>
          </div>
          <div class="form-group">
            <input type="text" name="Apellido" class="form-control" placeholder="Apellido">
          </div>
          <div class="form-group">
            <input type="text" name="Puesto" class="form-control" placeholder="Puesto">
          </div>
          <div class="form-group">
            <input type="number" name="Salario" class="form-control" placeholder="Salario" step="0.01">
          </div>
          <div class="form-group">
            <input type="text" name="Telefono" class="form-control" placeholder="Telefono">
          </div>
          <input type="submit" name="guardar" class="btn btn-success btn-block" value="Guardar Empleado">
        </form>
      </div>
    </div>

    <div class="col-md-8">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID Empleado</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Puesto</th>
            <th>Salario</th>
            <th>Telefono</th>
            <th>Fecha de Creación</th>
            <th>Modificar o Eliminar</th>
          </tr>
        </thead>
        <tbody>

          <?php
          $query = "SELECT * FROM empleado";
          $result_employees = mysqli_query($conn, $query);    

          while($row = mysqli_fetch_assoc($result_employees)) { ?>
          <tr>
            <td><?php echo $row['ID_Empleado']; ?></td>
            <td><?php echo $row['Nombre']; ?></td>
            <td><?php echo $row['Apellido']; ?></td>
            <td><?php echo $row['Puesto']; ?></td>
            <td><?php echo $row['Salario']; ?></td>
            <td><?php echo $row['Telefono']; ?></td>
            <td><?php echo $row['Fecha_creacion']; ?></td>
            <td>
              <a href="edit1.php?id=<?php echo $row['ID_Empleado']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
              <a href="delete_task1.php?id=<?php echo $row['ID_Empleado']?>" class="btn btn-danger">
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


