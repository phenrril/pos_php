<?php 
include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "productos";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
    exit();
}
    if (!empty($_POST)) {
		$codigo = $_POST['codigo'];
        $producto = $_POST['producto'];
        $precio = $_POST['precio'];
        $cantidad = $_POST['cantidad'];
        $usuario_id = $_SESSION['idUser'];
        $precio_compra = $_POST['precio_compra'];
        $marca =  $_POST['marca'];
        $talla = $_POST['talla'];
        $color = $_POST['color'];
        $categoria_id = $_POST['categoria_id'];
        $alert = "";
        if (empty($codigo) || empty($producto)|| empty($marca) || empty($precio) || $precio <  0 || empty($cantidad) || $cantidad < 0 || empty($precio_compra) || $precio_compra < 0) {
            $alert = '<div class="alert alert-danger" role="alert">
                Complete los campos obligatorios
              </div>';
        } else {
            $query = mysqli_query($conexion, "SELECT * FROM producto WHERE codigo = '$codigo'");
            $result = mysqli_fetch_array($query);
            if ($result > 0) {
                $alert = '<div class="alert alert-warning" role="alert">
                        El código ya existe
                    </div>';
            } else {
				$query_insert = mysqli_query($conexion,"INSERT INTO producto(codigo,descripcion,marca,precio,existencia,usuario_id,precio_compra,talla,color,categoria_id) values ('$codigo', '$producto','$marca','$precio','$cantidad','$usuario_id', '$precio_compra', '$talla', '$color', '$categoria_id')");
                if ($query_insert) {
                    $alert = '<div class="alert alert-success" role="alert">
                Producto Registrado
              </div>';
                } else {
                    $alert = '<div class="alert alert-danger" role="alert">
                Error al registrar el producto
              </div>';
                }
            }
        }
    }

// Obtener estadísticas de productos
$query_total = mysqli_query($conexion, "SELECT COUNT(*) as total FROM producto");
$total_productos = mysqli_fetch_assoc($query_total)['total'];

$query_activos = mysqli_query($conexion, "SELECT COUNT(*) as total FROM producto WHERE estado = 1");
$total_activos = mysqli_fetch_assoc($query_activos)['total'];

$query_stock_bajo = mysqli_query($conexion, "SELECT COUNT(*) as total FROM producto WHERE existencia <= 10 AND estado = 1");
$stock_bajo = mysqli_fetch_assoc($query_stock_bajo)['total'];

$query_valor_inventario = mysqli_query($conexion, "SELECT COALESCE(SUM(precio * existencia), 0) as total FROM producto WHERE estado = 1");
$valor_inventario = mysqli_fetch_assoc($query_valor_inventario)['total'];
?>

<style>
.productos-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.productos-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.productos-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.productos-header h4 {
    margin: 0;
    font-weight: 600;
    font-size: 0.95rem;
}

.search-box {
    position: relative;
}

.search-box input {
    height: 42px;
    font-size: 1rem;
    border: 2px solid #2193b0;
    border-radius: 8px;
    padding-left: 45px;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: #6dd5ed;
    box-shadow: 0 0 0 0.2rem rgba(33, 147, 176, 0.25);
}

.search-box i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.3rem;
    color: #2193b0;
}

.stats-container {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.stat-box {
    flex: 1;
    min-width: 150px;
    background: white;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s;
}

.stat-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.stat-box .stat-label {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 5px;
    font-weight: 500;
}

.stat-box .stat-value {
    font-size: 1.8rem;
    font-weight: bold;
    color: #2193b0;
}

.stat-box .stat-icon {
    font-size: 2rem;
    margin-bottom: 8px;
    opacity: 0.8;
}

.table-productos {
    margin-top: 20px;
}

.table-productos thead {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.table-productos thead th {
    border: none;
    padding: 15px 10px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    font-size: 0.9rem;
}

.table-productos tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    text-align: center;
    font-size: 0.9rem;
}

.btn-productos {
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-productos-primary {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.btn-productos-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 147, 176, 0.4);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 5px;
    justify-content: center;
    flex-wrap: wrap;
}

.action-buttons .btn {
    padding: 5px 10px;
    border-radius: 6px;
    transition: all 0.3s;
    min-width: 35px;
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

.modal-header-gradient {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    border-bottom: none;
}

.modal-header-gradient .close {
    color: white;
    opacity: 0.9;
}

.modal-header-gradient .close:hover {
    opacity: 1;
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
}

.form-control:focus {
    border-color: #2193b0;
    box-shadow: 0 0 0 0.2rem rgba(33, 147, 176, 0.25);
}

.empty-table {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.empty-table i {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 15px;
}

.stock-badge {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.85rem;
}

.stock-bajo {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
}

.precio-badge {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.85rem;
}

.porcentaje-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    padding: 20px;
    margin-top: 20px;
}

.porcentaje-header {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 15px;
    border-radius: 8px 8px 0 0;
    margin: -20px -20px 20px -20px;
    text-align: center;
}

.porcentaje-header h4 {
    margin: 0;
    font-weight: 600;
}

.form-row-custom {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.form-group-custom {
    flex: 1;
    min-width: 200px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 2px solid #e0e0e0;
    transition: all 0.3s;
}

.form-group-custom:hover {
    border-color: #2193b0;
    box-shadow: 0 2px 8px rgba(33, 147, 176, 0.2);
}

.form-group-custom label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 10px;
    display: block;
    text-align: center;
}

.form-group-custom input {
    width: 100%;
    padding: 10px;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    font-size: 1rem;
    transition: all 0.3s;
}

.form-group-custom input:focus {
    outline: none;
    border-color: #2193b0;
    box-shadow: 0 0 0 0.2rem rgba(33, 147, 176, 0.25);
}

.btn-porcentaje {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 12px 40px;
    border-radius: 8px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
    cursor: pointer;
}

.btn-porcentaje:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
}
</style>

<div class="productos-container">
    <!-- Header Section -->
    <div class="productos-card">
        <div class="productos-header">
            <h4><i class="fas fa-box"></i> Gestión de Productos</h4>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-8 mb-3">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="Buscar producto por código, nombre, marca, talla o color...">
                </div>
            </div>
            <div class="col-lg-4 mb-3 text-right">
                <button class="btn btn-productos btn-productos-primary" type="button" data-toggle="modal" data-target="#nuevo_producto">
                    <i class="fas fa-plus"></i> Nuevo Producto
                </button>
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-icon" style="color: #2193b0;">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-label">Total Productos</div>
            <div class="stat-value"><?php echo $total_productos; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="color: #11998e;">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-label">Productos Activos</div>
            <div class="stat-value" style="color: #11998e;"><?php echo $total_activos; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="color: #eb3349;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-label">Stock Bajo</div>
            <div class="stat-value" style="color: #eb3349;"><?php echo $stock_bajo; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="color: #f093fb;">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-label">Valor Inventario</div>
            <div class="stat-value" style="color: #f093fb;">$<?php echo number_format($valor_inventario, 2, ',', '.'); ?></div>
        </div>
    </div>

    <!-- Alertas -->
    <?php echo isset($alert) ? $alert : ''; ?>

    <!-- Tabla de Productos -->
    <div class="productos-card" style="padding: 8px;">
        <div class="table-responsive">
            <table class="table table-productos table-hover table-sm" id="tbl">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 10%">Código</th>
                        <th style="width: 18%">Producto</th>
                        <th style="width: 10%">Marca</th>
                        <th style="width: 8%">Talla</th>
                        <th style="width: 8%">Color</th>
                        <th style="width: 10%">Precio</th>
                        <th style="width: 8%">Stock</th>
                        <th style="width: 8%">Estado</th>
                        <th style="width: 10%">Precio Compra</th>
                        <th style="width: 5%">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM producto ORDER BY codproducto DESC");
                    $result = mysqli_num_rows($query);
                    if ($result > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                            if ($data['estado'] == 1) {
                                $estado = '<span class="badge badge-pill badge-success">Activo</span>';
                            } else {
                                $estado = '<span class="badge badge-pill badge-danger">Inactivo</span>';
                            }
                            
                            $stock_class = $data['existencia'] <= 10 ? 'stock-bajo' : '';
                            $precio_compra = isset($data['precio_compra']) ? $data['precio_compra'] : (isset($data['precio_bruto']) ? $data['precio_bruto'] : '0.00');
                    ?>
                            <tr>
                                <td><strong><?php echo $data['codproducto']; ?></strong></td>
                                <td><strong><?php echo $data['codigo']; ?></strong></td>
                                <td><?php echo $data['descripcion']; ?></td>
                                <td><?php echo $data['marca']; ?></td>
                                <td><?php echo isset($data['talla']) && $data['talla'] ? $data['talla'] : '-'; ?></td>
                                <td><?php echo isset($data['color']) && $data['color'] ? $data['color'] : '-'; ?></td>
                                <td><span class="precio-badge">$<?php echo number_format($data['precio'], 2, ',', '.'); ?></span></td>
                                <td><span class="stock-badge <?php echo $stock_class; ?>"><?php echo $data['existencia']; ?></span></td>
                                <td><?php echo $estado; ?></td>
                                <td>$<?php echo number_format($precio_compra, 2, ',', '.'); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($data['estado'] == 1) { ?>
                                            <a href="agregar_producto.php?id=<?php echo $data['codproducto']; ?>" class="btn btn-primary" title="Agregar Stock">
                                                <i class='fas fa-plus'></i>
                                            </a>
                                            <a href="editar_producto.php?id=<?php echo $data['codproducto']; ?>" class="btn btn-success" title="Editar">
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <form action="eliminar_producto.php?id=<?php echo $data['codproducto']; ?>" method="post" class="confirmar d-inline">
                                                <button class="btn btn-danger" type="submit" title="Desactivar">
                                                    <i class='fas fa-trash-alt'></i>
                                                </button>
                                            </form>
                                        <?php } else { ?>
                                            <a href="activar_producto.php?id=<?php echo $data['codproducto']; ?>" class="btn btn-success" title="Activar">
                                                <i class='fas fa-check'></i>
                                            </a>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="11" class="empty-table">
                                <i class="fas fa-box"></i>
                                <p class="mb-0">No hay productos registrados. ¡Agrega tu primer producto!</p>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sección Actualizar Porcentaje por Marca -->
    <div class="porcentaje-card">
        <div class="porcentaje-header">
            <h4><i class="fas fa-percentage"></i> Actualizar Porcentaje por Marca</h4>
        </div>
        <div id="prueba"></div>
        <form method="post" id="form_marca">
            <div class="form-row-custom">
                <div class="form-group-custom">
                    <label for="id_marca">Colocar Marca</label>
                    <input id="idventa" class="form-control" type="text" name="id_marca" placeholder="Ingresá la marca">
                </div>
                <div class="form-group-custom">
                    <label for="id_porcentaje">Colocar Porcentaje</label>
                    <input id="idcristal" class="form-control" type="number" name="id_porcentaje" placeholder="Ingresá el porcentaje">
                </div>
            </div>
            <div class="text-center" style="margin-top: 20px;">
                <button type="button" class="btn-porcentaje" id="btn_marca" name="btn_marca">
                    <i class="fas fa-sync-alt"></i> Actualizar Precio
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para nuevo producto -->
<div id="nuevo_producto" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-gradient">
                <h5 class="modal-title" id="modalNuevoProductoLabel">
                    <i class="fas fa-plus-circle"></i> Nuevo Producto
                </h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" autocomplete="off">
                    <?php echo isset($alert) ? $alert : ''; ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="codigo" class="form-label">Código de Barras <span class="text-danger">*</span></label>
                                <input type="text" placeholder="Ingrese código de barras" name="codigo" id="codigo" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="producto" class="form-label">Producto <span class="text-danger">*</span></label>
                                <input type="text" placeholder="Ingrese nombre del producto" name="producto" id="producto" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="marca" class="form-label">Marca <span class="text-danger">*</span></label>
                                <input type="text" placeholder="Ingrese la marca" name="marca" id="marca" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="categoria_id" class="form-label">Categoría</label>
                                <select name="categoria_id" id="categoria_id" class="form-control">
                                    <option value="">Seleccione una categoría</option>
                                    <?php 
                                    $query_cat = mysqli_query($conexion, "SELECT * FROM categoria_producto WHERE estado = 1");
                                    while($cat = mysqli_fetch_assoc($query_cat)) {
                                        echo "<option value='".$cat['id']."'>".$cat['nombre']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="talla" class="form-label">Talla</label>
                                <input type="text" placeholder="Ej: S, M, L, XL" name="talla" id="talla" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="color" class="form-label">Color</label>
                                <input type="text" placeholder="Ingrese el color" name="color" id="color" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="cantidad" class="form-label">Stock <span class="text-danger">*</span></label>
                                <input type="number" placeholder="Ingrese Stock" class="form-control" name="cantidad" id="cantidad" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="precio" class="form-label">Precio de Venta <span class="text-danger">*</span></label>
                                <input type="number" placeholder="Ingrese precio de venta" class="form-control" name="precio" id="precio" step="0.01" min="0" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="precio_compra" class="form-label">Precio de Compra <span class="text-danger">*</span></label>
                                <input type="number" placeholder="Ingrese precio de compra" class="form-control" name="precio_compra" id="precio_compra" step="0.01" min="0" required>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-productos btn-productos-primary">
                            <i class="fas fa-save"></i> Guardar Producto
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Verificar si DataTables ya está inicializado y destruirlo si es necesario
    if ($.fn.DataTable.isDataTable('#tbl')) {
        $('#tbl').DataTable().destroy();
    }

    // Inicializar DataTables con opciones personalizadas
    var table = $('#tbl').DataTable({
        "language": {
            "lengthMenu": "Mostrar _MENU_ registros por página",
            "zeroRecords": "No se encontraron resultados",
            "info": "Mostrando página _PAGE_ de _PAGES_",
            "infoEmpty": "No hay registros disponibles",
            "infoFiltered": "(filtrado de _MAX_ registros totales)",
            "search": "Buscar:",
            "paginate": {
                "first": "Primero",
                "last": "Último",
                "next": "Siguiente",
                "previous": "Anterior"
            }
        },
        "pageLength": 10,
        "order": [[0, "desc"]],
        "responsive": true
    });

    // Búsqueda adicional en tiempo real con el campo de búsqueda personalizado
    $('#searchInput').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Actualizar porcentaje por marca
    $("#btn_marca").click(function(){
        $.ajax({
            url: "actualizar_porcentaje.php",
            type: "post",
            data: $("#form_marca").serialize(),
            success: function(resultado){
                $("#prueba").html(resultado);
            }
        });
    });
});
</script>

<?php include_once "includes/footer.php"; ?>