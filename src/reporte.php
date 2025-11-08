<?php include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "reporte";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
}

$tipo_reporte = isset($_GET['tipo']) ? $_GET['tipo'] : 'ventas';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : date('Y-m-01');
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : date('Y-m-d');
?>

<style>
.reportes-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.reportes-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.reportes-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.reportes-header h4 {
    margin: 0;
    font-weight: 600;
    font-size: 0.95rem;
}

.report-types {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 12px;
    margin-bottom: 20px;
}

.report-type-btn {
    padding: 15px;
    background: white;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    color: #495057;
    display: block;
}

.report-type-btn:hover {
    border-color: #2193b0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(33, 147, 176, 0.2);
    color: #2193b0;
}

.report-type-btn.active {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    border-color: #2193b0;
}

.report-type-btn i {
    font-size: 1.5rem;
    margin-bottom: 8px;
    display: block;
}

.report-type-btn span {
    font-weight: 600;
    font-size: 0.9rem;
}

.filter-section {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.filter-section .form-group {
    margin-bottom: 0;
}

.filter-section label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
    display: block;
}

.filter-section input,
.filter-section select {
    border: 2px solid #e0e0e0;
    border-radius: 6px;
    padding: 8px 12px;
    transition: all 0.3s;
}

.filter-section input:focus,
.filter-section select:focus {
    border-color: #2193b0;
    outline: none;
    box-shadow: 0 0 0 0.2rem rgba(33, 147, 176, 0.25);
}

.btn-generar {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    border: none;
    padding: 10px 30px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-generar:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 147, 176, 0.4);
}

.table-reportes {
    margin-top: 20px;
}

.table-reportes thead {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.table-reportes thead th {
    border: none;
    padding: 15px 10px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    font-size: 0.9rem;
}

.table-reportes tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    text-align: center;
    font-size: 0.9rem;
    border-bottom: 1px solid #e0e0e0;
}

.table-reportes tbody tr:hover {
    background: #f8f9fa;
}

.summary-box {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.summary-item {
    text-align: center;
}

.summary-item .label {
    font-size: 0.85rem;
    opacity: 0.9;
    margin-bottom: 5px;
}

.summary-item .value {
    font-size: 1.8rem;
    font-weight: 700;
}

.empty-report {
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.empty-report i {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 15px;
}

.badge-report {
    padding: 5px 12px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.85rem;
}

.badge-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}

.badge-warning {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
}

.badge-danger {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
                    color: white;
                }

.btn-export {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-left: 10px;
}

.btn-export:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
}

@media (max-width: 768px) {
    .report-types {
        grid-template-columns: 1fr;
    }
    .summary-box {
        grid-template-columns: 1fr;
    }
}
            </style>

<div class="reportes-container">
    <!-- Header -->
    <div class="reportes-card">
        <div class="reportes-header">
            <h4><i class="fas fa-file-alt"></i> Sistema de Reportes - Tienda de Ropa</h4>
        </div>
        <p class="mb-0" style="color: #6c757d; font-size: 0.9rem;">Genera reportes detallados para analizar el rendimiento de tu boutique.</p>
    </div>

    <!-- Tipos de Reportes -->
    <div class="reportes-card">
        <div class="report-types">
            <a href="?tipo=ventas&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'ventas' ? 'active' : ''; ?>">
                <i class="fas fa-shopping-cart"></i>
                <span>Ventas</span>
            </a>
            <a href="?tipo=productos&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'productos' ? 'active' : ''; ?>">
                <i class="fas fa-tshirt"></i>
                <span>Productos</span>
            </a>
            <a href="?tipo=clientes&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'clientes' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Clientes</span>
            </a>
            <a href="?tipo=vendedores&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'vendedores' ? 'active' : ''; ?>">
                <i class="fas fa-user-tie"></i>
                <span>Vendedores</span>
            </a>
            <a href="?tipo=inventario&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'inventario' ? 'active' : ''; ?>">
                <i class="fas fa-warehouse"></i>
                <span>Inventario</span>
            </a>
            <a href="?tipo=financiero&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'financiero' ? 'active' : ''; ?>">
                <i class="fas fa-dollar-sign"></i>
                <span>Financiero</span>
            </a>
            <a href="?tipo=tendencias&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'tendencias' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Tendencias</span>
            </a>
            <a href="?tipo=moda&from_date=<?php echo $from_date; ?>&to_date=<?php echo $to_date; ?>" 
               class="report-type-btn <?php echo $tipo_reporte == 'moda' ? 'active' : ''; ?>">
                <i class="fas fa-palette"></i>
                <span>Análisis Moda</span>
            </a>
        </div>
    </div>

    <!-- Filtros -->
    <div class="reportes-card">
        <div class="filter-section">
            <form method="GET" action="">
                <input type="hidden" name="tipo" value="<?php echo $tipo_reporte; ?>">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Fecha Desde</label>
                            <input type="date" name="from_date" value="<?php echo $from_date; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Fecha Hasta</label>
                            <input type="date" name="to_date" value="<?php echo $to_date; ?>" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn-generar">
                            <i class="fas fa-search"></i> Generar Reporte
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php
    // REPORTE DE VENTAS
    if ($tipo_reporte == 'ventas') {
        $query_ventas = mysqli_query($conexion, "SELECT v.id, v.fecha, c.nombre as cliente, u.nombre as vendedor, 
            v.total, v.abona, v.resto, 
            CASE v.id_metodo WHEN 1 THEN 'Efectivo' WHEN 2 THEN 'T.Crédito' WHEN 3 THEN 'T.Débito' WHEN 4 THEN 'Transferencia' ELSE 'N/A' END as metodo_pago
            FROM ventas v 
            LEFT JOIN cliente c ON v.id_cliente = c.idcliente 
            LEFT JOIN usuario u ON v.id_usuario = u.idusuario 
            WHERE DATE(v.fecha) BETWEEN '$from_date' AND '$to_date' 
            ORDER BY v.fecha DESC");
        
        $total_ventas = mysqli_query($conexion, "SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as ingresos, 
            COALESCE(SUM(abona), 0) as cobrado, COALESCE(SUM(resto), 0) as pendiente 
            FROM ventas WHERE DATE(fecha) BETWEEN '$from_date' AND '$to_date'");
        $totales = mysqli_fetch_assoc($total_ventas);
    ?>
        <div class="summary-box">
            <div class="summary-item">
                <div class="label">Total Ventas</div>
                <div class="value"><?php echo $totales['total']; ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Ingresos Totales</div>
                <div class="value">$<?php echo number_format($totales['ingresos'], 2, ',', '.'); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Cobrado</div>
                <div class="value">$<?php echo number_format($totales['cobrado'], 2, ',', '.'); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Pendiente</div>
                <div class="value">$<?php echo number_format($totales['pendiente'], 2, ',', '.'); ?></div>
            </div>
        </div>
        <div class="reportes-card">
            <div class="table-responsive">
                <table class="table table-reportes">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Total</th>
                            <th>Cobrado</th>
                            <th>Pendiente</th>
                            <th>Método Pago</th>
                    </tr>
                </thead>
                <tbody>
                        <?php if (mysqli_num_rows($query_ventas) > 0): ?>
                            <?php while ($venta = mysqli_fetch_assoc($query_ventas)): ?>
                                <tr>
                                    <td><?php echo $venta['id']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($venta['fecha'])); ?></td>
                                    <td><?php echo htmlspecialchars($venta['cliente'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($venta['vendedor'] ?? 'N/A'); ?></td>
                                    <td><strong>$<?php echo number_format($venta['total'], 2, ',', '.'); ?></strong></td>
                                    <td>$<?php echo number_format($venta['abona'], 2, ',', '.'); ?></td>
                                    <td><?php echo $venta['resto'] > 0 ? '<span class="badge-report badge-danger">$' . number_format($venta['resto'], 2, ',', '.') . '</span>' : '<span class="badge-report badge-success">Pagado</span>'; ?></td>
                                    <td><?php echo $venta['metodo_pago']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="empty-report">
                                    <i class="fas fa-inbox"></i>
                                    <p>No hay ventas en el período seleccionado</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php
    // REPORTE DE PRODUCTOS
    } elseif ($tipo_reporte == 'productos') {
        $query_productos = mysqli_query($conexion, "SELECT p.codproducto, p.codigo, p.descripcion, p.marca, p.talla, p.color, 
            p.precio, p.existencia, 
            COALESCE(SUM(dv.cantidad), 0) as total_vendido,
            COALESCE(SUM(dv.cantidad * dv.precio), 0) as ingresos_totales
            FROM producto p 
            LEFT JOIN detalle_venta dv ON p.codproducto = dv.id_producto 
            LEFT JOIN ventas v ON dv.id_venta = v.id AND DATE(v.fecha) BETWEEN '$from_date' AND '$to_date'
            WHERE p.estado = 1
            GROUP BY p.codproducto
            ORDER BY total_vendido DESC");
    ?>
        <div class="reportes-card">
            <div class="table-responsive">
                <table class="table table-reportes">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Marca</th>
                            <th>Talla</th>
                            <th>Color</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Vendido</th>
                            <th>Ingresos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_productos) > 0): ?>
                            <?php while ($prod = mysqli_fetch_assoc($query_productos)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($prod['codigo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($prod['descripcion']); ?></td>
                                    <td><?php echo htmlspecialchars($prod['marca'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($prod['talla'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($prod['color'] ?? '-'); ?></td>
                                    <td>$<?php echo number_format($prod['precio'], 2, ',', '.'); ?></td>
                                    <td>
                                        <?php if ($prod['existencia'] <= 10): ?>
                                            <span class="badge-report badge-danger"><?php echo $prod['existencia']; ?></span>
                                        <?php else: ?>
                                            <span class="badge-report badge-success"><?php echo $prod['existencia']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?php echo $prod['total_vendido']; ?></strong></td>
                                    <td>$<?php echo number_format($prod['ingresos_totales'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="empty-report">
                                    <i class="fas fa-box"></i>
                                    <p>No hay productos disponibles</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php
    // REPORTE DE CLIENTES
    } elseif ($tipo_reporte == 'clientes') {
        $query_clientes = mysqli_query($conexion, "SELECT c.idcliente, c.nombre, c.telefono, c.direccion,
            COUNT(v.id) as total_compras,
            COALESCE(SUM(v.total), 0) as monto_total,
            COALESCE(AVG(v.total), 0) as ticket_promedio,
            MAX(v.fecha) as ultima_compra,
            COALESCE(SUM(v.resto), 0) as deuda_total
            FROM cliente c 
            LEFT JOIN ventas v ON c.idcliente = v.id_cliente AND DATE(v.fecha) BETWEEN '$from_date' AND '$to_date'
            GROUP BY c.idcliente
            ORDER BY monto_total DESC");
    ?>
        <div class="reportes-card">
            <div class="table-responsive">
                <table class="table table-reportes">
                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Compras</th>
                            <th>Monto Total</th>
                            <th>Ticket Promedio</th>
                            <th>Última Compra</th>
                            <th>Deuda</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_clientes) > 0): ?>
                            <?php while ($cliente = mysqli_fetch_assoc($query_clientes)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($cliente['telefono'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($cliente['direccion'] ?? '-'); ?></td>
                                    <td><?php echo $cliente['total_compras']; ?></td>
                                    <td><strong>$<?php echo number_format($cliente['monto_total'], 2, ',', '.'); ?></strong></td>
                                    <td>$<?php echo number_format($cliente['ticket_promedio'], 2, ',', '.'); ?></td>
                                    <td><?php echo $cliente['ultima_compra'] ? date('d/m/Y', strtotime($cliente['ultima_compra'])) : 'Nunca'; ?></td>
                                    <td>
                                        <?php if ($cliente['deuda_total'] > 0): ?>
                                            <span class="badge-report badge-danger">$<?php echo number_format($cliente['deuda_total'], 2, ',', '.'); ?></span>
                                        <?php else: ?>
                                            <span class="badge-report badge-success">Sin deuda</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="empty-report">
                                    <i class="fas fa-users"></i>
                                    <p>No hay clientes registrados</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php
    // REPORTE DE VENDEDORES
    } elseif ($tipo_reporte == 'vendedores') {
        $query_vendedores = mysqli_query($conexion, "SELECT u.idusuario, u.nombre, u.usuario,
            COUNT(v.id) as total_ventas,
            COALESCE(SUM(v.total), 0) as total_vendido,
            COALESCE(AVG(v.total), 0) as promedio_venta
            FROM usuario u 
            LEFT JOIN ventas v ON u.idusuario = v.id_usuario AND DATE(v.fecha) BETWEEN '$from_date' AND '$to_date'
            GROUP BY u.idusuario
            ORDER BY total_vendido DESC");
    ?>
        <div class="reportes-card">
            <div class="table-responsive">
                <table class="table table-reportes">
                    <thead>
                        <tr>
                            <th>Vendedor</th>
                            <th>Usuario</th>
                            <th>Total Ventas</th>
                            <th>Total Vendido</th>
                            <th>Promedio por Venta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_vendedores) > 0): ?>
                            <?php while ($vendedor = mysqli_fetch_assoc($query_vendedores)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($vendedor['nombre']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($vendedor['usuario']); ?></td>
                                    <td><?php echo $vendedor['total_ventas']; ?></td>
                                    <td><strong>$<?php echo number_format($vendedor['total_vendido'], 2, ',', '.'); ?></strong></td>
                                    <td>$<?php echo number_format($vendedor['promedio_venta'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-report">
                                    <i class="fas fa-user-tie"></i>
                                    <p>No hay vendedores registrados</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php
    // REPORTE DE INVENTARIO
    } elseif ($tipo_reporte == 'inventario') {
        $query_inventario = mysqli_query($conexion, "SELECT p.codproducto, p.codigo, p.descripcion, p.marca, p.talla, p.color,
            p.precio, p.precio_compra, p.existencia,
            (p.precio * p.existencia) as valor_stock,
            (p.precio - COALESCE(p.precio_compra, 0)) as ganancia_unitaria
            FROM producto p 
            WHERE p.estado = 1
            ORDER BY p.existencia ASC");
        
        $total_inventario = mysqli_query($conexion, "SELECT COUNT(*) as total_productos,
            COALESCE(SUM(precio * existencia), 0) as valor_total,
            COALESCE(SUM(existencia), 0) as unidades_totales
            FROM producto WHERE estado = 1");
        $inv_totales = mysqli_fetch_assoc($total_inventario);
    ?>
        <div class="summary-box">
            <div class="summary-item">
                <div class="label">Productos Activos</div>
                <div class="value"><?php echo $inv_totales['total_productos']; ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Unidades Totales</div>
                <div class="value"><?php echo $inv_totales['unidades_totales']; ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Valor Total Inventario</div>
                <div class="value">$<?php echo number_format($inv_totales['valor_total'], 2, ',', '.'); ?></div>
            </div>
        </div>
        <div class="reportes-card">
            <div class="table-responsive">
                <table class="table table-reportes">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Marca</th>
                            <th>Talla</th>
                            <th>Color</th>
                            <th>Precio Venta</th>
                            <th>Precio Compra</th>
                            <th>Stock</th>
                            <th>Valor Stock</th>
                            <th>Ganancia Unit.</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_inventario) > 0): ?>
                            <?php while ($inv = mysqli_fetch_assoc($query_inventario)): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($inv['codigo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($inv['descripcion']); ?></td>
                                    <td><?php echo htmlspecialchars($inv['marca'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($inv['talla'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($inv['color'] ?? '-'); ?></td>
                                    <td>$<?php echo number_format($inv['precio'], 2, ',', '.'); ?></td>
                                    <td>$<?php echo number_format($inv['precio_compra'] ?? 0, 2, ',', '.'); ?></td>
                                    <td>
                                        <?php if ($inv['existencia'] <= 10): ?>
                                            <span class="badge-report badge-danger"><?php echo $inv['existencia']; ?></span>
                                        <?php elseif ($inv['existencia'] <= 50): ?>
                                            <span class="badge-report badge-warning"><?php echo $inv['existencia']; ?></span>
                                        <?php else: ?>
                                            <span class="badge-report badge-success"><?php echo $inv['existencia']; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong>$<?php echo number_format($inv['valor_stock'], 2, ',', '.'); ?></strong></td>
                                    <td>$<?php echo number_format($inv['ganancia_unitaria'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="empty-report">
                                    <i class="fas fa-warehouse"></i>
                                    <p>No hay productos en inventario</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <?php
    // REPORTE FINANCIERO
    } elseif ($tipo_reporte == 'financiero') {
        $query_ingresos = mysqli_query($conexion, "SELECT fecha, SUM(ingresos) as total 
            FROM ingresos WHERE DATE(fecha) BETWEEN '$from_date' AND '$to_date' GROUP BY fecha ORDER BY fecha DESC");
        $query_egresos = mysqli_query($conexion, "SELECT fecha, SUM(ABS(egresos)) as total 
            FROM egresos WHERE DATE(fecha) BETWEEN '$from_date' AND '$to_date' GROUP BY fecha ORDER BY fecha DESC");
        
        $totales_fin = mysqli_query($conexion, "SELECT 
            (SELECT COALESCE(SUM(ingresos), 0) FROM ingresos WHERE DATE(fecha) BETWEEN '$from_date' AND '$to_date') as total_ingresos,
            (SELECT COALESCE(SUM(ABS(egresos)), 0) FROM egresos WHERE DATE(fecha) BETWEEN '$from_date' AND '$to_date') as total_egresos");
        $fin_totales = mysqli_fetch_assoc($totales_fin);
        $balance = $fin_totales['total_ingresos'] - $fin_totales['total_egresos'];
    ?>
        <div class="summary-box">
            <div class="summary-item">
                <div class="label">Total Ingresos</div>
                <div class="value">$<?php echo number_format($fin_totales['total_ingresos'], 2, ',', '.'); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Total Egresos</div>
                <div class="value">$<?php echo number_format($fin_totales['total_egresos'], 2, ',', '.'); ?></div>
            </div>
            <div class="summary-item">
                <div class="label">Balance</div>
                <div class="value" style="color: <?php echo $balance >= 0 ? '#38ef7d' : '#f45c43'; ?>">
                    $<?php echo number_format($balance, 2, ',', '.'); ?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="reportes-card">
                    <div class="reportes-header">
                        <h4><i class="fas fa-arrow-down"></i> Ingresos</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-reportes">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_ingresos) > 0): ?>
                                    <?php while ($ing = mysqli_fetch_assoc($query_ingresos)): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($ing['fecha'])); ?></td>
                                            <td><strong class="badge-report badge-success">$<?php echo number_format($ing['total'], 2, ',', '.'); ?></strong></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="empty-report">
                                            <i class="fas fa-inbox"></i>
                                            <p>No hay ingresos registrados</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="reportes-card">
                    <div class="reportes-header">
                        <h4><i class="fas fa-arrow-up"></i> Egresos</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-reportes">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Monto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_egresos) > 0): ?>
                                    <?php while ($egr = mysqli_fetch_assoc($query_egresos)): ?>
                                        <tr>
                                            <td><?php echo date('d/m/Y', strtotime($egr['fecha'])); ?></td>
                                            <td><strong class="badge-report badge-danger">$<?php echo number_format($egr['total'], 2, ',', '.'); ?></strong></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="empty-report">
                                            <i class="fas fa-inbox"></i>
                                            <p>No hay egresos registrados</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    <?php
    // REPORTE DE TENDENCIAS
    } elseif ($tipo_reporte == 'tendencias') {
        $query_tendencias = mysqli_query($conexion, "SELECT DATE(fecha) as fecha_dia,
            COUNT(*) as cantidad_ventas,
            SUM(total) as total_vendido,
            AVG(total) as promedio_venta
            FROM ventas 
            WHERE DATE(fecha) BETWEEN '$from_date' AND '$to_date'
            GROUP BY DATE(fecha)
            ORDER BY fecha_dia DESC");
    ?>
        <div class="reportes-card">
            <div class="table-responsive">
                <table class="table table-reportes">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cantidad Ventas</th>
                            <th>Total Vendido</th>
                            <th>Promedio por Venta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query_tendencias) > 0): ?>
                            <?php while ($tend = mysqli_fetch_assoc($query_tendencias)): ?>
                                <tr>
                                    <td><strong><?php echo date('d/m/Y', strtotime($tend['fecha_dia'])); ?></strong></td>
                                    <td><?php echo $tend['cantidad_ventas']; ?></td>
                                    <td><strong>$<?php echo number_format($tend['total_vendido'], 2, ',', '.'); ?></strong></td>
                                    <td>$<?php echo number_format($tend['promedio_venta'], 2, ',', '.'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="empty-report">
                                    <i class="fas fa-chart-line"></i>
                                    <p>No hay datos de tendencias en el período seleccionado</p>
                                </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
            </table>
            </div>
        </div>

    <?php
    // REPORTE DE ANÁLISIS DE MODA
    } elseif ($tipo_reporte == 'moda') {
        $query_marcas = mysqli_query($conexion, "SELECT p.marca, SUM(dv.cantidad) as unidades_vendidas,
            SUM(dv.cantidad * dv.precio) as ingresos_totales
            FROM producto p 
            INNER JOIN detalle_venta dv ON p.codproducto = dv.id_producto
            INNER JOIN ventas v ON dv.id_venta = v.id
            WHERE p.marca IS NOT NULL AND p.marca != '' AND DATE(v.fecha) BETWEEN '$from_date' AND '$to_date'
            GROUP BY p.marca ORDER BY unidades_vendidas DESC LIMIT 10");
        
        $query_tallas = mysqli_query($conexion, "SELECT p.talla, SUM(dv.cantidad) as unidades_vendidas
            FROM producto p 
            INNER JOIN detalle_venta dv ON p.codproducto = dv.id_producto
            INNER JOIN ventas v ON dv.id_venta = v.id
            WHERE p.talla IS NOT NULL AND p.talla != '' AND DATE(v.fecha) BETWEEN '$from_date' AND '$to_date'
            GROUP BY p.talla ORDER BY unidades_vendidas DESC");
        
        $query_colores = mysqli_query($conexion, "SELECT p.color, SUM(dv.cantidad) as unidades_vendidas
            FROM producto p 
            INNER JOIN detalle_venta dv ON p.codproducto = dv.id_producto
            INNER JOIN ventas v ON dv.id_venta = v.id
            WHERE p.color IS NOT NULL AND p.color != '' AND DATE(v.fecha) BETWEEN '$from_date' AND '$to_date'
            GROUP BY p.color ORDER BY unidades_vendidas DESC LIMIT 10");
    ?>
        <div class="row">
            <div class="col-md-4">
                <div class="reportes-card">
                    <div class="reportes-header">
                        <h4><i class="fas fa-tags"></i> Ventas por Marca</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-reportes">
                            <thead>
                                <tr>
                                    <th>Marca</th>
                                    <th>Unidades</th>
                                    <th>Ingresos</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_marcas) > 0): ?>
                                    <?php while ($marca = mysqli_fetch_assoc($query_marcas)): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($marca['marca']); ?></strong></td>
                                            <td><?php echo $marca['unidades_vendidas']; ?></td>
                                            <td><strong>$<?php echo number_format($marca['ingresos_totales'], 2, ',', '.'); ?></strong></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="empty-report" style="padding: 20px;">
                                            <i class="fas fa-inbox"></i>
                                            <p style="margin: 0;">Sin datos</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="reportes-card">
                    <div class="reportes-header">
                        <h4><i class="fas fa-ruler"></i> Ventas por Talla</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-reportes">
                            <thead>
                                <tr>
                                    <th>Talla</th>
                                    <th>Unidades</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_tallas) > 0): ?>
                                    <?php while ($talla = mysqli_fetch_assoc($query_tallas)): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($talla['talla']); ?></strong></td>
                                            <td><?php echo $talla['unidades_vendidas']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="empty-report" style="padding: 20px;">
                                            <i class="fas fa-inbox"></i>
                                            <p style="margin: 0;">Sin datos</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="reportes-card">
                    <div class="reportes-header">
                        <h4><i class="fas fa-palette"></i> Ventas por Color</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-reportes">
                            <thead>
                                <tr>
                                    <th>Color</th>
                                    <th>Unidades</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($query_colores) > 0): ?>
                                    <?php while ($color = mysqli_fetch_assoc($query_colores)): ?>
                                        <tr>
                                            <td><strong><?php echo htmlspecialchars($color['color']); ?></strong></td>
                                            <td><?php echo $color['unidades_vendidas']; ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="empty-report" style="padding: 20px;">
                                            <i class="fas fa-inbox"></i>
                                            <p style="margin: 0;">Sin datos</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
    </div>
</div>
    <?php } ?>
</div>

<?php include_once "includes/footer.php"; ?>
