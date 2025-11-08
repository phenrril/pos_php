<?php include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "estadisticas";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
}

// Estadísticas básicas
$usuarios = mysqli_query($conexion, "SELECT * FROM usuario");
$totalU = mysqli_num_rows($usuarios);
$clientes = mysqli_query($conexion, "SELECT * FROM cliente");
$totalC = mysqli_num_rows($clientes);
$productos = mysqli_query($conexion, "SELECT * FROM producto WHERE estado = 1");
$totalP = mysqli_num_rows($productos);
$ventas = mysqli_query($conexion, "SELECT * FROM ventas");
$totalV = mysqli_num_rows($ventas);

// Estadísticas de ventas del día
$ventas_hoy = mysqli_query($conexion, "SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as ingresos FROM ventas WHERE DATE(fecha) = CURDATE()");
$ventas_hoy_data = mysqli_fetch_assoc($ventas_hoy);
$ventas_hoy_count = $ventas_hoy_data['total'];
$ingresos_hoy = $ventas_hoy_data['ingresos'];

// Estadísticas del mes actual
$ventas_mes = mysqli_query($conexion, "SELECT COUNT(*) as total, COALESCE(SUM(total), 0) as ingresos, COALESCE(AVG(total), 0) as promedio FROM ventas WHERE MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE())");
$ventas_mes_data = mysqli_fetch_assoc($ventas_mes);
$ventas_mes_count = $ventas_mes_data['total'];
$ingresos_mes = $ventas_mes_data['ingresos'];
$ticket_promedio = $ventas_mes_data['promedio'];

// Stock bajo
$stock_bajo = mysqli_query($conexion, "SELECT COUNT(*) as total FROM producto WHERE existencia <= 10 AND estado = 1");
$stock_bajo_count = mysqli_fetch_assoc($stock_bajo)['total'];

// Valor del inventario
$valor_inventario = mysqli_query($conexion, "SELECT COALESCE(SUM(precio * existencia), 0) as total FROM producto WHERE estado = 1");
$valor_inv = mysqli_fetch_assoc($valor_inventario)['total'];

// Productos más vendidos
$arreglo1 = array();
$query1 = mysqli_query($conexion, "SELECT p.descripcion, SUM(d.cantidad) as total FROM producto p INNER JOIN detalle_venta d ON p.codproducto = d.id_producto GROUP BY d.id_producto ORDER BY total DESC LIMIT 5");
while ($data1 = mysqli_fetch_array($query1)) {
    $arreglo1[] = $data1;
}

// Stock crítico
$arreglo = array();
$query = mysqli_query($conexion, "SELECT descripcion, existencia FROM producto WHERE existencia <= 10 AND estado = 1 ORDER BY existencia ASC LIMIT 10");
while ($data = mysqli_fetch_array($query)) {
    $arreglo[] = $data;
}

// Análisis por marca
$marcas = array();
$query_marcas = mysqli_query($conexion, "SELECT p.marca, SUM(d.cantidad) as total_vendido FROM producto p INNER JOIN detalle_venta d ON p.codproducto = d.id_producto WHERE p.marca IS NOT NULL AND p.marca != '' GROUP BY p.marca ORDER BY total_vendido DESC LIMIT 5");
while ($marca_data = mysqli_fetch_array($query_marcas)) {
    $marcas[] = $marca_data;
}

// Análisis por talla
$tallas = array();
$query_tallas = mysqli_query($conexion, "SELECT p.talla, SUM(d.cantidad) as total_vendido FROM producto p INNER JOIN detalle_venta d ON p.codproducto = d.id_producto WHERE p.talla IS NOT NULL AND p.talla != '' GROUP BY p.talla ORDER BY total_vendido DESC LIMIT 5");
while ($talla_data = mysqli_fetch_array($query_tallas)) {
    $tallas[] = $talla_data;
}

// Análisis por color
$colores = array();
$query_colores = mysqli_query($conexion, "SELECT p.color, SUM(d.cantidad) as total_vendido FROM producto p INNER JOIN detalle_venta d ON p.codproducto = d.id_producto WHERE p.color IS NOT NULL AND p.color != '' GROUP BY p.color ORDER BY total_vendido DESC LIMIT 5");
while ($color_data = mysqli_fetch_array($query_colores)) {
    $colores[] = $color_data;
}

// Clientes más frecuentes
$clientes_frecuentes = array();
$query_clientes = mysqli_query($conexion, "SELECT c.nombre, COUNT(v.id) as total_compras, SUM(v.total) as monto_total FROM cliente c INNER JOIN ventas v ON c.idcliente = v.id_cliente GROUP BY c.idcliente ORDER BY total_compras DESC LIMIT 5");
while ($cliente_data = mysqli_fetch_array($query_clientes)) {
    $clientes_frecuentes[] = $cliente_data;
}

// Margen de ganancia (si existe precio_compra)
$margen_query = mysqli_query($conexion, "SELECT COALESCE(SUM(d.cantidad * (d.precio - COALESCE(p.precio_compra, 0))), 0) as ganancia FROM detalle_venta d INNER JOIN producto p ON d.id_producto = p.codproducto INNER JOIN ventas v ON d.id_venta = v.id WHERE MONTH(v.fecha) = MONTH(CURDATE()) AND YEAR(v.fecha) = YEAR(CURDATE())");
$margen_data = mysqli_fetch_assoc($margen_query);
$ganancia_mes = $margen_data['ganancia'];
?>

<style>
.estadisticas-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.estadisticas-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.estadisticas-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.estadisticas-header h4 {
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
.stat-box.stat-warning { border-left-color: #f093fb; }
.stat-box.stat-danger { border-left-color: #eb3349; }
.stat-box.stat-info { border-left-color: #6dd5ed; }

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
    margin-bottom: 5px;
}

.stat-box.stat-success .stat-value { color: #11998e; }
.stat-box.stat-warning .stat-value { color: #f093fb; }
.stat-box.stat-danger .stat-value { color: #eb3349; }
.stat-box.stat-info .stat-value { color: #6dd5ed; }

.stat-box .stat-icon {
    font-size: 2rem;
    margin-bottom: 8px;
    opacity: 0.8;
}

.stat-box.stat-primary .stat-icon { color: #2193b0; }
.stat-box.stat-success .stat-icon { color: #11998e; }
.stat-box.stat-warning .stat-icon { color: #f093fb; }
.stat-box.stat-danger .stat-icon { color: #eb3349; }
.stat-box.stat-info .stat-icon { color: #6dd5ed; }

.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.chart-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    border: 1px solid #e0e0e0;
}

.chart-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 12px 15px;
    border-radius: 8px;
    margin: -20px -20px 20px -20px;
}

.chart-header h5 {
    margin: 0;
    font-weight: 600;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.chart-card canvas {
    max-height: 300px;
}

.insight-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.insight-list li {
    padding: 12px;
    border-bottom: 1px solid #e0e0e0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: background 0.2s;
}

.insight-list li:hover {
    background: #f8f9fa;
}

.insight-list li:last-child {
    border-bottom: none;
}

.insight-label {
    font-weight: 500;
    color: #495057;
}

.insight-value {
    font-weight: 600;
    color: #2193b0;
}

@media (max-width: 768px) {
    .stats-container {
        flex-direction: column;
    }
    .stat-box {
        min-width: 100%;
    }
    .charts-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="estadisticas-container">
    <!-- Header -->
    <div class="estadisticas-card">
        <div class="estadisticas-header">
            <h4><i class="fas fa-chart-line"></i> Panel de Estadísticas - Tienda de Ropa</h4>
        </div>
        <p class="mb-0" style="color: #6c757d; font-size: 0.9rem;">Análisis completo del rendimiento de tu boutique: ventas, inventario y tendencias de moda.</p>
    </div>

    <!-- Estadísticas principales -->
    <div class="stats-container">
        <div class="stat-box stat-primary">
            <div class="stat-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="stat-label">Ventas Hoy</div>
            <div class="stat-value"><?php echo $ventas_hoy_count; ?></div>
            <div style="font-size: 0.75rem; color: #6c757d;">$<?php echo number_format($ingresos_hoy, 2, ',', '.'); ?></div>
        </div>
        <div class="stat-box stat-success">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-label">Ventas del Mes</div>
            <div class="stat-value"><?php echo $ventas_mes_count; ?></div>
            <div style="font-size: 0.75rem; color: #6c757d;">$<?php echo number_format($ingresos_mes, 2, ',', '.'); ?></div>
        </div>
        <div class="stat-box stat-info">
            <div class="stat-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stat-label">Ticket Promedio</div>
            <div class="stat-value">$<?php echo number_format($ticket_promedio, 2, ',', '.'); ?></div>
            <div style="font-size: 0.75rem; color: #6c757d;">Por transacción</div>
        </div>
        <div class="stat-box stat-warning">
            <div class="stat-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-label">Ganancia del Mes</div>
            <div class="stat-value">$<?php echo number_format($ganancia_mes, 2, ',', '.'); ?></div>
            <div style="font-size: 0.75rem; color: #6c757d;">Margen estimado</div>
        </div>
    </div>

    <!-- Estadísticas secundarias -->
    <div class="stats-container">
        <a href="usuarios.php" class="stat-box stat-primary" style="text-decoration: none; color: inherit;">
            <div class="stat-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-label">Equipo</div>
            <div class="stat-value"><?php echo $totalU; ?></div>
        </a>
        <a href="clientes.php" class="stat-box stat-success" style="text-decoration: none; color: inherit;">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-label">Clientes</div>
            <div class="stat-value"><?php echo $totalC; ?></div>
        </a>
        <a href="productos.php" class="stat-box stat-info" style="text-decoration: none; color: inherit;">
            <div class="stat-icon">
                <i class="fas fa-tshirt"></i>
            </div>
            <div class="stat-label">Productos Activos</div>
            <div class="stat-value"><?php echo $totalP; ?></div>
        </a>
        <div class="stat-box stat-danger">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stat-label">Stock Bajo</div>
            <div class="stat-value"><?php echo $stock_bajo_count; ?></div>
            <div style="font-size: 0.75rem; color: #6c757d;">Necesitan reposición</div>
        </div>
        <div class="stat-box stat-warning">
            <div class="stat-icon">
                <i class="fas fa-warehouse"></i>
            </div>
            <div class="stat-label">Valor Inventario</div>
            <div class="stat-value">$<?php echo number_format($valor_inv, 2, ',', '.'); ?></div>
            <div style="font-size: 0.75rem; color: #6c757d;">Stock total</div>
        </div>
    </div>

    <!-- Gráficos principales -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-layer-group"></i> Stock Crítico - Restoque Prioritario</h5>
            </div>
            <canvas id="stockChart"></canvas>
        </div>
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-star"></i> Productos Más Vendidos</h5>
            </div>
            <canvas id="productosChart"></canvas>
        </div>
    </div>

    <!-- Análisis de moda -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-tags"></i> Ventas por Marca</h5>
            </div>
            <canvas id="marcasChart"></canvas>
        </div>
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-ruler"></i> Ventas por Talla</h5>
            </div>
            <canvas id="tallasChart"></canvas>
        </div>
    </div>

    <!-- Análisis de colores y clientes -->
    <div class="charts-grid">
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-palette"></i> Ventas por Color</h5>
            </div>
            <canvas id="coloresChart"></canvas>
        </div>
        <div class="chart-card">
            <div class="chart-header">
                <h5><i class="fas fa-user-friends"></i> Clientes Más Frecuentes</h5>
            </div>
            <ul class="insight-list">
                <?php if (!empty($clientes_frecuentes)): ?>
                    <?php foreach ($clientes_frecuentes as $cliente): ?>
                        <li>
                            <span class="insight-label"><?php echo htmlspecialchars($cliente['nombre']); ?></span>
                            <span class="insight-value"><?php echo $cliente['total_compras']; ?> compras - $<?php echo number_format($cliente['monto_total'], 2, ',', '.'); ?></span>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li style="text-align: center; color: #6c757d;">No hay datos disponibles</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<?php include_once "includes/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.3/dist/Chart.min.js"></script>
<script>
// Gráfico de stock crítico
var stockCtx = document.getElementById('stockChart').getContext('2d');
var stockChart = new Chart(stockCtx, {
    type: 'line',
    data: {
        labels: [<?php foreach($arreglo as $a) { echo '"' . substr($a['descripcion'], 0, 20) . '",'; } ?>],
        datasets: [{
            label: 'Existencia',
            data: [<?php foreach($arreglo as $a) { echo $a['existencia'] . ','; } ?>],
            backgroundColor: 'rgba(33, 147, 176, 0.2)',
            borderColor: '#2193b0',
            borderWidth: 3,
            pointStyle: 'circle',
            pointRadius: 6,
            pointBorderColor: '#2193b0',
            pointBackgroundColor: '#2193b0',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        tooltips: {
            mode: 'index',
            titleFontSize: 12,
            titleFontColor: '#000',
            bodyFontColor: '#000',
            backgroundColor: '#fff',
            cornerRadius: 3,
        },
        legend: {
            display: true,
            labels: {
                usePointStyle: true,
            }
        },
        scales: {
            xAxes: [{
                gridLines: {
                    display: true,
                    color: 'rgba(0,0,0,0.05)',
                },
                ticks: {
                    fontFamily: "Poppins"
                }
            }],
            yAxes: [{
                gridLines: {
                    display: true,
                    color: 'rgba(0,0,0,0.05)',
                },
                scaleLabel: {
                    display: true,
                    labelString: 'Cantidad',
                    fontFamily: "Poppins"
                },
                ticks: {
                    beginAtZero: true,
                    fontFamily: "Poppins"
                }
            }]
        }
    }
});

// Gráfico de productos más vendidos
var productosCtx = document.getElementById('productosChart').getContext('2d');
var productosChart = new Chart(productosCtx, {
    type: 'pie',
    data: {
        labels: [<?php foreach($arreglo1 as $a) { echo '"' . substr($a['descripcion'], 0, 20) . '",'; } ?>],
        datasets: [{
            label: 'Ventas',
            data: [<?php foreach($arreglo1 as $a) { echo $a['total'] . ','; } ?>],
            backgroundColor: [
                'rgba(33, 147, 176, 0.85)',
                'rgba(109, 213, 237, 0.85)',
                'rgba(17, 153, 142, 0.85)',
                'rgba(240, 147, 251, 0.85)',
                'rgba(235, 51, 73, 0.85)',
            ],
            borderColor: [
                '#2193b0',
                '#6dd5ed',
                '#11998e',
                '#f093fb',
                '#eb3349',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        legend: {
            position: 'bottom',
            labels: {
                fontFamily: 'Poppins'
            }
        },
        tooltips: {
            backgroundColor: 'rgba(0,0,0,0.8)',
            bodyFontFamily: 'Poppins',
            bodyFontColor: '#fff'
        }
    }
});

// Gráfico de marcas
<?php if (!empty($marcas)): ?>
var marcasCtx = document.getElementById('marcasChart').getContext('2d');
var marcasChart = new Chart(marcasCtx, {
    type: 'bar',
    data: {
        labels: [<?php foreach($marcas as $m) { echo '"' . $m['marca'] . '",'; } ?>],
        datasets: [{
            label: 'Unidades Vendidas',
            data: [<?php foreach($marcas as $m) { echo $m['total_vendido'] . ','; } ?>],
            backgroundColor: 'rgba(33, 147, 176, 0.8)',
            borderColor: '#2193b0',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        legend: {
            display: false
        },
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    }
});
<?php endif; ?>

// Gráfico de tallas
<?php if (!empty($tallas)): ?>
var tallasCtx = document.getElementById('tallasChart').getContext('2d');
var tallasChart = new Chart(tallasCtx, {
    type: 'bar',
    data: {
        labels: [<?php foreach($tallas as $t) { echo '"' . $t['talla'] . '",'; } ?>],
        datasets: [{
            label: 'Unidades Vendidas',
            data: [<?php foreach($tallas as $t) { echo $t['total_vendido'] . ','; } ?>],
            backgroundColor: 'rgba(109, 213, 237, 0.8)',
            borderColor: '#6dd5ed',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        legend: {
            display: false
        },
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    }
});
<?php endif; ?>

// Gráfico de colores
<?php if (!empty($colores)): ?>
var coloresCtx = document.getElementById('coloresChart').getContext('2d');
var coloresChart = new Chart(coloresCtx, {
    type: 'doughnut',
    data: {
        labels: [<?php foreach($colores as $c) { echo '"' . $c['color'] . '",'; } ?>],
        datasets: [{
            label: 'Unidades Vendidas',
            data: [<?php foreach($colores as $c) { echo $c['total_vendido'] . ','; } ?>],
            backgroundColor: [
                'rgba(33, 147, 176, 0.85)',
                'rgba(109, 213, 237, 0.85)',
                'rgba(17, 153, 142, 0.85)',
                'rgba(240, 147, 251, 0.85)',
                'rgba(235, 51, 73, 0.85)',
            ],
            borderColor: [
                '#2193b0',
                '#6dd5ed',
                '#11998e',
                '#f093fb',
                '#eb3349',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        legend: {
            position: 'bottom',
            labels: {
                fontFamily: 'Poppins'
            }
        }
    }
});
<?php endif; ?>
</script>
