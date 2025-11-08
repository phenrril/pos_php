<?php include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "usuarios";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
    exit();
}

if (!empty($_POST)) {
    $alert = "";
    if (empty($_POST['nombre']) || empty($_POST['correo']) || empty($_POST['usuario']) || empty($_POST['clave'])) {
        $alert = '<div class="alert alert-danger" role="alert">
        Todos los campos son obligatorios
        </div>';
    } else {
        $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
        $email = mysqli_real_escape_string($conexion, $_POST['correo']);
        $user = mysqli_real_escape_string($conexion, $_POST['usuario']);
        $clave = md5(mysqli_real_escape_string($conexion, $_POST['clave']));
        $query = mysqli_query($conexion, "SELECT * FROM usuario WHERE correo = '$email' OR usuario = '$user'");
        $result = mysqli_fetch_array($query);
        if ($result > 0) {
            $alert = '<div class="alert alert-warning" role="alert">
                        El correo o usuario ya existe
                    </div>';
        } else {
            $query_insert = mysqli_query($conexion, "INSERT INTO usuario(nombre,correo,usuario,clave) values ('$nombre', '$email', '$user', '$clave')");
            if ($query_insert) {
                header("Location: usuarios.php?m=success");
                exit();
            } else {
                $alert = '<div class="alert alert-danger" role="alert">
                        Error al registrar
                    </div>';
            }
        }
    }
}

// Obtener estadísticas
$query_total = mysqli_query($conexion, "SELECT COUNT(*) as total FROM usuario");
$total_usuarios = mysqli_fetch_assoc($query_total)['total'];

$query_activos = mysqli_query($conexion, "SELECT COUNT(*) as total FROM usuario WHERE estado = 1");
$total_activos = mysqli_fetch_assoc($query_activos)['total'];

$query_inactivos = mysqli_query($conexion, "SELECT COUNT(*) as total FROM usuario WHERE estado = 0");
$total_inactivos = mysqli_fetch_assoc($query_inactivos)['total'];
?>

<style>
.usuarios-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.usuarios-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.usuarios-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.usuarios-header h4 {
    margin: 0;
    font-weight: 600;
    font-size: 0.95rem;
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
    border-left: 4px solid transparent;
}

.stat-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.stat-box.stat-primary { border-left-color: #2193b0; }
.stat-box.stat-success { border-left-color: #11998e; }
.stat-box.stat-danger { border-left-color: #eb3349; }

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

.stat-box.stat-success .stat-value { color: #11998e; }
.stat-box.stat-danger .stat-value { color: #eb3349; }

.stat-box .stat-icon {
    font-size: 2rem;
    margin-bottom: 8px;
    opacity: 0.8;
}

.stat-box.stat-primary .stat-icon { color: #2193b0; }
.stat-box.stat-success .stat-icon { color: #11998e; }
.stat-box.stat-danger .stat-icon { color: #eb3349; }

.table-usuarios {
    margin-top: 20px;
}

.table-usuarios thead {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.table-usuarios thead th {
    border: none;
    padding: 15px 10px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    font-size: 0.9rem;
}

.table-usuarios tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    text-align: center;
    font-size: 0.9rem;
}

.btn-usuarios {
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-usuarios-primary {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.btn-usuarios-primary:hover {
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

.badge-estado {
    padding: 5px 12px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.85rem;
}

.badge-activo {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}

.badge-inactivo {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
}

.alert-success-custom {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    border: none;
}
</style>

<div class="usuarios-container">
    <!-- Header Section -->
    <div class="usuarios-card">
        <div class="usuarios-header">
            <h4><i class="fas fa-user-tie"></i> Gestión de Usuarios</h4>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-8 mb-3">
                <p class="mb-0" style="color: #6c757d; font-size: 0.9rem;">Administra los usuarios del sistema y sus permisos de acceso.</p>
            </div>
            <div class="col-lg-4 mb-3 text-right">
                <button class="btn btn-usuarios btn-usuarios-primary" type="button" data-toggle="modal" data-target="#nuevo_usuario">
                    <i class="fas fa-plus"></i> Nuevo Usuario
                </button>
            </div>
        </div>
    </div>

    <?php if(isset($_GET['m']) && $_GET['m'] == 'success') { ?>
        <div class="alert-success-custom">
            <i class="fas fa-check-circle"></i> Usuario registrado correctamente
        </div>
    <?php } ?>

    <!-- Estadísticas rápidas -->
    <div class="stats-container">
        <div class="stat-box stat-primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-label">Total Usuarios</div>
            <div class="stat-value"><?php echo $total_usuarios; ?></div>
        </div>
        <div class="stat-box stat-success">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-label">Usuarios Activos</div>
            <div class="stat-value"><?php echo $total_activos; ?></div>
        </div>
        <div class="stat-box stat-danger">
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-label">Usuarios Inactivos</div>
            <div class="stat-value"><?php echo $total_inactivos; ?></div>
        </div>
    </div>

    <!-- Alertas -->
    <?php echo isset($alert) ? $alert : ''; ?>

    <!-- Tabla de Usuarios -->
    <div class="usuarios-card" style="padding: 8px;">
        <div class="table-responsive">
            <table class="table table-usuarios table-hover table-sm" id="tbl">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 25%">Nombre</th>
                        <th style="width: 25%">Correo</th>
                        <th style="width: 15%">Usuario</th>
                        <th style="width: 10%">Estado</th>
                        <th style="width: 20%">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conexion, "SELECT * FROM usuario ORDER BY estado DESC, nombre ASC");
                    $result = mysqli_num_rows($query);
                    if ($result > 0) {
                        while ($data = mysqli_fetch_assoc($query)) {
                            if ($data['estado'] == 1) {
                                $estado = '<span class="badge-estado badge-activo">Activo</span>';
                            } else {
                                $estado = '<span class="badge-estado badge-inactivo">Inactivo</span>';
                            }
                    ?>
                            <tr>
                                <td><strong><?php echo $data['idusuario']; ?></strong></td>
                                <td><?php echo htmlspecialchars($data['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($data['correo']); ?></td>
                                <td><strong><?php echo htmlspecialchars($data['usuario']); ?></strong></td>
                                <td><?php echo $estado; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if ($data['estado'] == 1) { ?>
                                            <a href="rol.php?id=<?php echo $data['idusuario']; ?>" class="btn btn-warning" title="Permisos">
                                                <i class='fas fa-key'></i>
                                            </a>
                                            <a href="editar_usuario.php?id=<?php echo $data['idusuario']; ?>" class="btn btn-success" title="Editar">
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <form action="eliminar_usuario.php?id=<?php echo $data['idusuario']; ?>" method="post" class="confirmar d-inline">
                                                <button class="btn btn-danger" type="submit" title="Desactivar">
                                                    <i class='fas fa-trash-alt'></i>
                                                </button>
                                            </form>
                                        <?php } else { ?>
                                            <a href="activar_usuario.php?id=<?php echo $data['idusuario']; ?>" class="btn btn-success" title="Activar">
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
                            <td colspan="6" class="empty-table">
                                <i class="fas fa-user-slash"></i>
                                <p class="mb-0">No hay usuarios registrados. ¡Agrega tu primer usuario!</p>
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

<!-- Modal para nuevo usuario -->
<div id="nuevo_usuario" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalNuevoUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header modal-header-gradient">
                <h5 class="modal-title" id="modalNuevoUsuarioLabel">
                    <i class="fas fa-user-plus"></i> Nuevo Usuario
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
                                <label for="nombre" class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Ingrese nombre completo" name="nombre" id="nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="correo" class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" placeholder="correo@ejemplo.com" name="correo" id="correo" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="usuario" class="form-label">Usuario <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Ingrese nombre de usuario" name="usuario" id="usuario" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="clave" class="form-label">Contraseña <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" placeholder="Ingrese contraseña" name="clave" id="clave" required minlength="4">
                                <small class="form-text text-muted">Mínimo 4 caracteres</small>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-usuarios btn-usuarios-primary">
                            <i class="fas fa-save"></i> Registrar Usuario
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
        "order": [[0, "asc"]],
        "responsive": true
    });
});
</script>

<?php include_once "includes/footer.php"; ?>
