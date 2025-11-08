<?php include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "clientes";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = array();
if ($sql) {
    $existe = mysqli_fetch_all($sql);
}
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
    exit();
}

// Obtener total de clientes para estadísticas (antes del bloque POST para evitar problemas con conexión cerrada)
$query_total = mysqli_query($conexion, "SELECT COUNT(*) as total FROM cliente");
$total_clientes = 0;
$total_activos = 0;

if ($query_total) {
    $result_total = mysqli_fetch_assoc($query_total);
    $total_clientes = isset($result_total['total']) ? $result_total['total'] : 0;
    
    $query_activos = mysqli_query($conexion, "SELECT COUNT(*) as total FROM cliente WHERE estado = 1");
    if ($query_activos) {
        $result_activos = mysqli_fetch_assoc($query_activos);
        $total_activos = isset($result_activos['total']) ? $result_activos['total'] : 0;
    }
}

if (!empty($_POST)) {
    $alert = "";
    if (empty($_POST['nombre']) || empty($_POST['telefono']) || empty($_POST['direccion'])) {
        $alert = '<div class="alert alert-danger" role="alert">
                                    Complete los campos obligatorios
                                </div>';
    } else {
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
        $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
        $usuario_id = $_SESSION['idUser'];
        $dni = mysqli_real_escape_string($conexion, $_POST['dni']);
        $email = mysqli_real_escape_string($conexion, $_POST['email']);
        $result = 0;
        $query = mysqli_query($conexion, "SELECT * FROM cliente WHERE nombre = '$nombre' OR dni = '$dni'");
        if ($query) {
            $result = mysqli_fetch_array($query);
        }
        if ($result > 0) {
            $alert = '<div class="alert alert-danger" role="alert">
                                    El cliente ya existe
                                </div>';
        } else {
            $query_insert = mysqli_query($conexion, "INSERT INTO cliente(nombre,telefono,direccion, usuario_id, dni, email) values ('$nombre', '$telefono', '$direccion', '$usuario_id', '$dni', '$email')");
            if ($query_insert) {
                $alert = '<div class="alert alert-success" role="alert">
                                    Cliente registrado
                                </div>';
                // Actualizar estadísticas después de insertar
                $query_total = mysqli_query($conexion, "SELECT COUNT(*) as total FROM cliente");
                if ($query_total) {
                    $result_total = mysqli_fetch_assoc($query_total);
                    $total_clientes = isset($result_total['total']) ? $result_total['total'] : 0;
                }
                $query_activos = mysqli_query($conexion, "SELECT COUNT(*) as total FROM cliente WHERE estado = 1");
                if ($query_activos) {
                    $result_activos = mysqli_fetch_assoc($query_activos);
                    $total_activos = isset($result_activos['total']) ? $result_activos['total'] : 0;
                }
            } else {
                $alert = '<div class="alert alert-danger" role="alert">
                                    Error al registrar: ' . mysqli_error($conexion) . '
                            </div>';
            }
        }
    }
    // No cerrar la conexión aquí, PHP la cerrará automáticamente al final del script
}
?>

<style>
.clientes-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.clientes-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.clientes-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.clientes-header h4 {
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
    border: 2px solid #667eea;
    border-radius: 8px;
    padding-left: 45px;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: #764ba2;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.search-box i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.3rem;
    color: #667eea;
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
    color: #667eea;
}

.table-clientes {
    margin-top: 20px;
}

.table-clientes thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.table-clientes thead th {
    border: none;
    padding: 15px 10px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
}

.table-clientes tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    text-align: center;
}

.btn-clientes {
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-clientes-success {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.btn-clientes-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    color: white;
}

.btn-clientes-primary {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.btn-clientes-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 147, 176, 0.4);
    color: white;
}

.action-buttons {
    display: flex;
    gap: 5px;
    justify-content: center;
}

.action-buttons .btn {
    padding: 5px 10px;
    border-radius: 6px;
    transition: all 0.3s;
}

.action-buttons .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}

.modal-header-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
</style>

<div class="clientes-container">
    <!-- Header Section -->
    <div class="clientes-card">
        <div class="clientes-header">
            <h4><i class="fas fa-users"></i> Gestión de Clientes</h4>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-8 mb-3">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="Buscar cliente por nombre, DNI, teléfono o email...">
                </div>
            </div>
            <div class="col-lg-4 mb-3 text-right">
                <button class="btn btn-clientes btn-clientes-success" type="button" data-toggle="modal" data-target="#nuevo_cliente">
                    <i class="fas fa-user-plus"></i> Nuevo Cliente
                </button>
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-label">Total Clientes</div>
            <div class="stat-value"><?php echo $total_clientes; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Clientes Activos</div>
            <div class="stat-value" style="color: #28a745;"><?php echo $total_activos; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Clientes Inactivos</div>
            <div class="stat-value" style="color: #dc3545;"><?php echo $total_clientes - $total_activos; ?></div>
        </div>
    </div>

    <!-- Alertas -->
    <?php echo isset($alert) ? $alert : ''; ?>

    <!-- Tabla de Clientes -->
    <div class="clientes-card" style="padding: 8px;">
        <div class="table-responsive">
            <table class="table table-clientes table-hover table-sm" id="tbl">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Nombre</th>
                        <th style="width: 12%">Teléfono</th>
                        <th style="width: 20%">Dirección</th>
                        <th style="width: 10%">DNI</th>
                        <th style="width: 15%">Email</th>
                        <th style="width: 8%">Estado</th>
                        <th style="width: 10%">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM cliente ORDER BY idcliente DESC");
                    $result = 0;
                    if ($query) {
                        $result = mysqli_num_rows($query);
                        if ($result > 0) {
                            while ($data = mysqli_fetch_assoc($query)) {
                            if ($data['estado'] == 1) {
                                $estado = '<span class="badge badge-pill badge-success">Activo</span>';
                            } else {
                                $estado = '<span class="badge badge-pill badge-danger">Inactivo</span>';
                            }
                    ?>
                            <tr>
                                <td><?php echo $data['idcliente']; ?></td>
                                <td><strong><?php echo $data['nombre']; ?></strong></td>
                                <td><?php echo $data['telefono']; ?></td>
                                <td><?php echo $data['direccion']; ?></td>
                                <td><?php echo $data['dni'] ? $data['dni'] : '-'; ?></td>
                                <td><?php echo isset($data['email']) && $data['email'] ? $data['email'] : '-'; ?></td>
                                <td><?php echo $estado; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($data['estado'] == 1) { ?>
                                            <a href="editar_cliente.php?id=<?php echo $data['idcliente']; ?>" class="btn btn-success" title="Editar">
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <form action="eliminar_cliente.php?id=<?php echo $data['idcliente']; ?>" method="post" class="confirmar d-inline">
                                                <button class="btn btn-danger" type="submit" title="Desactivar">
                                                    <i class='fas fa-trash-alt'></i>
                                                </button>
                                            </form>
                                        <?php } else { ?>
                                            <form action="reactivar_cliente.php?id=<?php echo $data['idcliente']; ?>" method="post" class="d-inline">
                                                <button class="btn btn-success" type="submit" title="Reactivar">
                                                    <i class='fas fa-check'></i>
                                                </button>
                                            </form>
                                        <?php } ?>
                                    </div>
                                </td>
                            </tr>
                    <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="8" class="empty-table">
                                    <i class="fas fa-users"></i>
                                    <p class="mb-0">No hay clientes registrados. ¡Agrega tu primer cliente!</p>
                                </td>
                            </tr>
                        <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="8" class="empty-table">
                                <i class="fas fa-exclamation-triangle"></i>
                                <p class="mb-0">Error al cargar los clientes. Por favor, recarga la página.</p>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para nuevo cliente -->
<div id="nuevo_cliente" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalNuevoClienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-gradient">
                <h5 class="modal-title" id="modalNuevoClienteLabel">
                    <i class="fas fa-user-plus"></i> Nuevo Cliente
                </h5>
                <button class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" autocomplete="off">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nombre" class="form-label">Nombre Completo *</label>
                            <input type="text" placeholder="Ingrese Nombre" name="nombre" id="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="telefono" class="form-label">Teléfono *</label>
                            <input type="text" placeholder="Ingrese Teléfono" name="telefono" id="telefono" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="direccion" class="form-label">Dirección *</label>
                            <input type="text" placeholder="Ingrese Dirección" name="direccion" id="direccion" class="form-control" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" placeholder="Ingrese Documento" name="dni" id="dni" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" placeholder="Ingrese Email" name="email" id="email" class="form-control">
                        </div>
                    </div>
                    <div class="text-right mt-4">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-clientes btn-clientes-success">
                            <i class="fas fa-save"></i> Guardar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Funcionalidad de búsqueda en tiempo real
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
});
</script>

<?php include_once "includes/footer.php"; ?>
