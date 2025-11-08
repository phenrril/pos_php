<?php include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "ventas";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
}

// Consulta principal de ventas
$query = mysqli_query($conexion, "SELECT v.*, c.idcliente, c.nombre FROM ventas v INNER JOIN cliente c ON v.id_cliente = c.idcliente WHERE id_usuario = $id_user ORDER BY v.id DESC");

// Estadísticas de ventas
$query_total = mysqli_query($conexion, "SELECT COUNT(*) as total FROM ventas WHERE id_usuario = $id_user");
$total_ventas = mysqli_fetch_assoc($query_total)['total'];

$query_total_vendido = mysqli_query($conexion, "SELECT COALESCE(SUM(total), 0) as total FROM ventas WHERE id_usuario = $id_user");
$total_vendido = mysqli_fetch_assoc($query_total_vendido)['total'];

$query_ventas_hoy = mysqli_query($conexion, "SELECT COUNT(*) as total FROM ventas WHERE id_usuario = $id_user AND DATE(fecha) = CURDATE()");
$ventas_hoy = mysqli_fetch_assoc($query_ventas_hoy)['total'];

$query_promedio = mysqli_query($conexion, "SELECT COALESCE(AVG(total), 0) as promedio FROM ventas WHERE id_usuario = $id_user");
$promedio_venta = mysqli_fetch_assoc($query_promedio)['promedio'];
?>

<style>
.ventas-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.ventas-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.ventas-header {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.ventas-header h4 {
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
    border: 2px solid #f093fb;
    border-radius: 8px;
    padding-left: 45px;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: #f5576c;
    box-shadow: 0 0 0 0.2rem rgba(245, 87, 108, 0.25);
}

.search-box i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.3rem;
    color: #f093fb;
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
    color: #f093fb;
}

.stat-box .stat-icon {
    font-size: 2rem;
    margin-bottom: 8px;
    opacity: 0.8;
}

.table-ventas {
    margin-top: 20px;
}

.table-ventas thead {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.table-ventas thead th {
    border: none;
    padding: 15px 10px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
}

.table-ventas tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    text-align: center;
}

.btn-ventas {
    padding: 10px 25px;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.btn-ventas-primary {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.btn-ventas-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
    color: white;
}

.btn-pdf {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
    padding: 8px 15px;
    border-radius: 6px;
    border: none;
    transition: all 0.3s;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.btn-pdf:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(235, 51, 73, 0.4);
    color: white;
    text-decoration: none;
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

.badge-fecha {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 5px 10px;
    border-radius: 12px;
    font-size: 0.85rem;
}

.total-badge {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    padding: 5px 12px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.95rem;
}
</style>

<div class="ventas-container">
    <!-- Header Section -->
    <div class="ventas-card">
        <div class="ventas-header">
            <h4><i class="fas fa-list-alt"></i> Lista de Ventas</h4>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-12 mb-3">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" id="searchInput" placeholder="Buscar venta por número, cliente, total o fecha...">
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas -->
    <div class="stats-container">
        <div class="stat-box">
            <div class="stat-icon" style="color: #f093fb;">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-label">Total Ventas</div>
            <div class="stat-value"><?php echo $total_ventas; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="color: #11998e;">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-label">Total Vendido</div>
            <div class="stat-value" style="color: #11998e;">$<?php echo number_format($total_vendido, 2, ',', '.'); ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="color: #667eea;">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-label">Ventas Hoy</div>
            <div class="stat-value" style="color: #667eea;"><?php echo $ventas_hoy; ?></div>
        </div>
        <div class="stat-box">
            <div class="stat-icon" style="color: #f5576c;">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-label">Promedio/Venta</div>
            <div class="stat-value" style="color: #f5576c;">$<?php echo number_format($promedio_venta, 2, ',', '.'); ?></div>
        </div>
    </div>

    <!-- Tabla de Ventas -->
    <div class="ventas-card" style="padding: 8px;">
        <div class="table-responsive">
            <table class="table table-ventas table-hover table-sm" id="tbl">
                <thead>
                    <tr>
                        <th style="width: 8%">#</th>
                        <th style="width: 25%">Cliente</th>
                        <th style="width: 15%">Total</th>
                        <th style="width: 20%">Fecha</th>
                        <th style="width: 32%">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_num_rows($query);
                    if ($result > 0) {
                        mysqli_data_seek($query, 0); // Resetear el puntero del resultado
                        while ($row = mysqli_fetch_assoc($query)) {
                            $fecha_formateada = date('d/m/Y H:i', strtotime($row['fecha']));
                    ?>
                            <tr>
                                <td><strong>#<?php echo $row['id']; ?></strong></td>
                                <td><strong><?php echo $row['nombre']; ?></strong></td>
                                <td><span class="total-badge">$<?php echo number_format($row['total'], 2, ',', '.'); ?></span></td>
                                <td><span class="badge-fecha"><?php echo $fecha_formateada; ?></span></td>
                                <td>
                                    <a href="pdf/generar.php?cl=<?php echo $row['id_cliente']; ?>&v=<?php echo $row['id']; ?>" target="_blank" class="btn-pdf">
                                        <i class="fas fa-file-pdf"></i> Ver PDF
                                    </a>
                                </td>
                            </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="5" class="empty-table">
                                <i class="fas fa-shopping-cart"></i>
                                <p class="mb-0">No hay ventas registradas. ¡Realiza tu primera venta!</p>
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
});
</script>

<?php include_once "includes/footer.php"; ?>