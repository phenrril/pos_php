<?php
include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "productos";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
  header("Location: permisos.php");
}
if (!empty($_POST)) {
  $alert = "";
  if (empty($_POST['codigo']) || empty($_POST['producto']) || empty($_POST['precio'])) {
    $alert = '<div class="alert alert-danger" role="alert">
              Complete los campos requeridos
            </div>';
  } else {
    $codproducto = intval($_GET['id']);
    $codigo = mysqli_real_escape_string($conexion, $_POST['codigo']);
    $producto = mysqli_real_escape_string($conexion, $_POST['producto']);
    $precio = floatval($_POST['precio']);
    $cantidad = intval($_POST['cantidad']);
    $usuario_id = $_SESSION['idUser'];
    $precio_compra = !empty($_POST['precio_compra']) ? floatval($_POST['precio_compra']) : 0;
    $marca = mysqli_real_escape_string($conexion, $_POST['marca']);
    $talla = !empty($_POST['talla']) ? "'" . mysqli_real_escape_string($conexion, $_POST['talla']) . "'" : "NULL";
    $color = !empty($_POST['color']) ? "'" . mysqli_real_escape_string($conexion, $_POST['color']) . "'" : "NULL";
    $categoria_id = !empty($_POST['categoria_id']) ? intval($_POST['categoria_id']) : "NULL";
    
    $query_update = mysqli_query($conexion, "UPDATE producto SET codigo = '$codigo', descripcion = '$producto', precio = '$precio', marca = '$marca', precio_compra = '$precio_compra', existencia = '$cantidad', talla = $talla, color = $color, categoria_id = $categoria_id WHERE codproducto = $codproducto");
    
    if ($query_update) {
      $alert = '<div class="alert alert-success" role="alert">
              Producto Modificado correctamente
            </div>';
      // Refrescar los datos del producto
      $query_producto = mysqli_query($conexion, "SELECT * FROM producto WHERE codproducto = $codproducto");
      $data_producto = mysqli_fetch_assoc($query_producto);
    } else {
      $alert = '<div class="alert alert-danger" role="alert">
                Error al Modificar: ' . mysqli_error($conexion) . '
              </div>';
    }
  }
}

// Validar producto

if (empty($_REQUEST['id'])) {
  header("Location: productos.php");
} else {
  $id_producto = $_REQUEST['id'];
  if (!is_numeric($id_producto)) {
    header("Location: productos.php");
  }
  $query_producto = mysqli_query($conexion, "SELECT * FROM producto WHERE codproducto = $id_producto");
  $result_producto = mysqli_num_rows($query_producto);

  if ($result_producto > 0) {
    $data_producto = mysqli_fetch_assoc($query_producto);
  } else {
    header("Location: productos.php");
  }
}
?>
<div class="row">
  <div class="col-lg-6 m-auto">

    <div class="card">
      <div class="card-header bg-primary text-white">
        Modificar producto
      </div>
      <div class="card-body">
        <form action="" method="post">
          <?php echo isset($alert) ? $alert : ''; ?>
          <div class="form-group">
            <label for="codigo">Código de Barras</label>
            <input type="text" placeholder="Ingrese código de barras" name="codigo" id="codigo" class="form-control" value="<?php echo $data_producto['codigo']; ?>">
          </div>
          <div class="form-group">
            <label for="producto">Producto</label>
            <input type="text" class="form-control" placeholder="Ingrese nombre del producto" name="producto" id="producto" value="<?php echo $data_producto['descripcion']; ?>">
          </div>
          <div class="form-group">
            <label for="marca">Marca</label>
            <input type="text" placeholder="Ingrese la marca" class="form-control" name="marca" id="marca" value="<?php echo $data_producto['marca']; ?>">
          </div>
          <div class="form-group">
            <label for="categoria_id">Categoría</label>
            <select name="categoria_id" id="categoria_id" class="form-control">
              <option value="">Seleccione una categoría</option>
              <?php 
              $query_cat = mysqli_query($conexion, "SELECT * FROM categoria_producto WHERE estado = 1");
              while($cat = mysqli_fetch_assoc($query_cat)) {
                  $selected = (isset($data_producto['categoria_id']) && $data_producto['categoria_id'] == $cat['id']) ? 'selected' : '';
                  echo "<option value='".$cat['id']."' $selected>".$cat['nombre']."</option>";
              }
              ?>
            </select>
          </div>
          <div class="form-group">
            <label for="talla">Talla</label>
            <input type="text" placeholder="Ej: S, M, L, XL" name="talla" id="talla" class="form-control" value="<?php echo isset($data_producto['talla']) ? $data_producto['talla'] : ''; ?>">
          </div>
          <div class="form-group">
            <label for="color">Color</label>
            <input type="text" placeholder="Ingrese el color" name="color" id="color" class="form-control" value="<?php echo isset($data_producto['color']) ? $data_producto['color'] : ''; ?>">
          </div>
          <div class="form-group">
            <label for="precio">Precio de Venta</label>
            <input type="text" placeholder="Ingrese precio de venta" class="form-control" name="precio" id="precio" value="<?php echo $data_producto['precio']; ?>">
          </div>
          <div class="form-group">
            <label for="precio_compra">Precio de Compra</label>
            <input type="text" placeholder="Ingrese precio de compra" class="form-control" name="precio_compra" id="precio_compra" value="<?php echo isset($data_producto['precio_compra']) ? $data_producto['precio_compra'] : (isset($data_producto['precio_bruto']) ? $data_producto['precio_bruto'] : ''); ?>">
          </div>
          <div class="form-group">
            <label for="cantidad">Stock</label>
            <input type="number" placeholder="Ingrese Stock" class="form-control" name="cantidad" id="cantidad" value="<?php echo $data_producto['existencia']; ?>">
          </div>
          <input type="submit" value="Actualizar Producto" class="btn btn-primary">
          <a href="productos.php" class="btn btn-danger">Atras</a>
        </form>
      </div>
    </div>
  </div>
</div>
<?php include_once "includes/footer.php"; ?>