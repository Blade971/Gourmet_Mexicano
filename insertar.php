<?php include("db.php"); ?>

<?php include('includes/header.php'); ?>

<main class="container p-4">
  <div class="row">
    <div class="col-md-4">
      <!-- MESSAGES -->
      <?php if (isset($_SESSION['message'])) { ?>
      <div class="alert alert-<?= $_SESSION['message_type']?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message']?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <?php session_unset(); } ?>

      <!-- ADD CLIENT FORM -->
      <div class="card card-body">
        <form action="save_task.php" method="POST">
        <div class="form-group">
            <input type="text" name="ID_Consumible" class="form-control" placeholder="ID_Consumible">
          </div>
          <div class="form-group">
            <input type="text" name="Nombre" class="form-control" placeholder="Nombre">
          </div>
          <div class="form-group">
            <input type="text" name="Apellido" class="form-control" placeholder="Apellido">
          </div>
          <div class="form-group">
            <input type="text" name="Telefono" class="form-control" placeholder="Telefono">
          </div>
          <div class="form-group">
            <input type="email" name="Email" class="form-control" placeholder="Email">
          </div>
          <div class="form-group">
            <input type="text" name="Direccion" class="form-control" placeholder="Direccion">
          </div>

          
            
          
          <div class="form-group">
            <input type="number" name="Precio" class="form-control" placeholder="Precio" step="0.01">
          </div>
          <div class="form-group">
            <input type="text" name="Metodo_Pago" class="form-control" placeholder="Método de Pago">
          </div>

          <input type="submit" name="guardar" class="btn btn-success btn-block" value="Guardar Cliente">
        </form>
      </div>
    </div>

    <div class="col-md-8">
      <!-- CLIENTS TABLE -->
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>ID_Cliente</th>
            <th>ID_Consumible</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Telefono</th>
            <th>Email</th>
            <th>Direccion</th>

            <th>Precio</th>
            <th>Método de Pago</th>
            <th>Precio_Total</th>
            <th>Fecha de Creación</th>
            <th>Modificar o Eliminar</th>
          </tr>
        </thead>
        <tbody>

          <?php
          
          $query = "SELECT * FROM cliente";
          $result_clients = mysqli_query($conn, $query);

          while($row = mysqli_fetch_assoc($result_clients)) { ?>
          <tr>
            <td><?php echo $row['ID_Cliente']; ?></td>
            <td><?php echo $row['ID_Consumible']; ?></td>
            <td><?php echo $row['Nombre']; ?></td>
            <td><?php echo $row['Apellido']; ?></td>
            <td><?php echo $row['Telefono']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><?php echo $row['Direccion']; ?></td>
            <td><?php echo $row['Precio']; ?></td>
            <td><?php echo $row['Metodo_Pago']; ?></td>
            <td><?php echo $row['Precio_Total']; ?></td>
            <td><?php echo $row['Fecha_creacion']; ?></td>
            
            
            <td>
              <!-- Enlace de edición -->
              <a href="edit.php?id=<?php echo $row['ID_Cliente']?>" class="btn btn-secondary">
                <i class="fas fa-marker"></i>
              </a>
              <!-- Enlace de eliminación -->
              <a href="delete_task.php?id=<?php echo $row['ID_Cliente']?>" class="btn btn-danger">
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


