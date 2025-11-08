<?php include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "nueva_venta";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
}

?>

<style>
.pos-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.pos-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.1);
    padding: 12px;
    margin-bottom: 12px;
    border: 1px solid #e0e0e0;
}

.pos-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 8px 12px;
    border-radius: 8px 8px 0 0;
    margin: -12px -12px 12px -12px;
}

.pos-header h4 {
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
    border: 2px solid #28a745;
    border-radius: 8px;
    padding-left: 45px;
    transition: all 0.3s;
}

.search-box input:focus {
    border-color: #20c997;
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
}

.search-box i {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.3rem;
    color: #28a745;
}

.vendor-info {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
}

.vendor-info .vendor-name {
    font-size: 1rem;
    font-weight: bold;
    margin: 5px 0 0 0;
    text-transform: uppercase;
}

.vendor-info i {
    font-size: 1.3rem;
    opacity: 0.9;
}

.vendor-label {
    font-size: 0.75rem;
    opacity: 0.9;
}

.table-products {
    margin-top: 20px;
}

.table-products thead {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.table-products thead th {
    border: none;
    padding: 15px 10px;
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
}

.table-products tbody td {
    padding: 12px 10px;
    vertical-align: middle;
    text-align: center;
}

.total-section {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 10px 12px;
    border-radius: 8px;
    margin-top: 8px;
}

.total-section h4 {
    margin: 0;
    font-size: 1.5rem;
    font-weight: bold;
}

.total-section h5 {
    margin: 0;
    font-size: 0.95rem;
    font-weight: 500;
}

.calculation-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
    height: 100%;
}

.calculation-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.calculation-header i {
    font-size: 1.3rem;
}

.calculation-body {
    padding: 20px;
}

.payment-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
    height: 100%;
}

.payment-header {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    color: white;
    padding: 15px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.payment-header i {
    font-size: 1.3rem;
}

.payment-body {
    padding: 20px;
}

.payment-option {
    padding: 12px 15px;
    margin-bottom: 10px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    transition: all 0.3s;
    cursor: pointer;
}

.payment-option:hover {
    background: #f8f9fa;
    border-color: #667eea;
}

.payment-option input[type="radio"]:checked + label {
    color: #667eea;
    font-weight: 600;
}

.form-control-lg {
    height: 38px;
    font-size: 0.95rem;
}

.category-pills {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 10px;
}

.category-pill {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
    white-space: nowrap;
}

.category-pill:hover {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.category-pill.active {
    background: #667eea;
    color: white;
    border-color: #667eea;
}

.quick-stats {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

.stat-box {
    flex: 1;
    background: #f8f9fa;
    padding: 8px;
    border-radius: 6px;
    text-align: center;
    border: 1px solid #dee2e6;
}

.stat-box .stat-label {
    font-size: 0.7rem;
    color: #6c757d;
    margin-bottom: 3px;
}

.stat-box .stat-value {
    font-size: 1.1rem;
    font-weight: bold;
    color: #495057;
}

.btn-pos {
    padding: 12px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    border-radius: 8px;
    transition: all 0.3s;
    border: none;
}

.btn-pos-success {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    color: white;
}

.btn-pos-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(17, 153, 142, 0.4);
}

.btn-pos-info {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
}

.btn-pos-info:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(33, 147, 176, 0.4);
}

.btn-pos-danger {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
}

.btn-pos-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(235, 51, 73, 0.4);
}

.client-input {
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 10px 15px;
    transition: all 0.3s;
}

.client-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.client-input:disabled {
    background-color: #e9ecef;
    color: #6c757d;
    cursor: not-allowed;
    opacity: 0.7;
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 8px;
}

.empty-cart {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
}

.empty-cart i {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 15px;
}
</style>

<div class="pos-container">
    <!-- Cliente Section -->
    <div class="pos-card">
        <div class="pos-header">
            <h4><i class="fas fa-user-circle"></i> Datos del Cliente</h4>
        </div>
                <form method="post">
                    <div class="row">
                <div class="col-lg-4 mb-3">
                                <input type="hidden" id="idcliente" value="1" name="idcliente" required>
                    <label class="form-label">Nombre Cliente</label>
                    <div class="input-group">
                        <input type="text" name="nom_cliente" id="nom_cliente" class="form-control client-input" placeholder="Ingresá el nombre" required>
                        <div class="input-group-append">
                            <button class="btn btn-success" type="button" data-toggle="modal" data-target="#modal_nuevo_cliente" title="Agregar nuevo cliente">
                                <i class="fas fa-user-plus"></i>
                            </button>
                        </div>
                            </div>
                        </div>
                <div class="col-lg-4 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="number" name="tel_cliente" id="tel_cliente" class="form-control client-input" disabled>
                            </div>
                <div class="col-lg-4 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="dir_cliente" id="dir_cliente" class="form-control client-input" disabled>
                        </div>
                    </div>
                </form>
            </div>

    <!-- Venta Section -->
    <div class="pos-card">
        <div class="pos-header">
            <h4><i class="fas fa-cash-register"></i> Datos de Venta</h4>
        </div>
        <div class="row">
            <div class="col-lg-3 mb-3">
                <div class="vendor-info">
                    <i class="fas fa-user-tie"></i>
                    <div>Vendedor</div>
                    <div class="vendor-name"><?php echo $_SESSION['nombre']; ?></div>
                </div>
            </div>
            
            <div class="col-lg-9 mb-3">
                <div class="search-box">
                    <i class="fas fa-barcode"></i>
                    <input id="producto" class="form-control" type="text" name="producto" placeholder="Escanear código de barras o buscar por nombre..." autofocus>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas rápidas del carrito -->
    <div class="quick-stats">
        <div class="stat-box">
            <div class="stat-label">Items</div>
            <div class="stat-value" id="total_items">0</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Productos</div>
            <div class="stat-value" id="total_productos">0</div>
        </div>
        <div class="stat-box">
            <div class="stat-label">Descuento</div>
            <div class="stat-value" id="descuento_aplicado">0%</div>
        </div>
    </div>

    <!-- Tabla de Productos -->
    <div class="pos-card" style="padding: 8px;">
        <table class="table table-products table-hover table-sm" id="tblDetalle">
            <thead>
                <tr>
                    <th style="width: 5%">Id</th>
                    <th style="width: 30%">Descripción</th>
                    <th style="width: 10%">Talla</th>
                    <th style="width: 10%">Color</th>
                    <th style="width: 10%">Cantidad</th>
                    <th style="width: 12%">Precio</th>
                    <th style="width: 15%">Subtotal</th>
                    <th style="width: 8%">Acción</th>
                </tr>
            </thead>
            <tbody id="detalle_venta">
                <tr class="empty-cart">
                    <td colspan="8">
                        <i class="fas fa-shopping-cart"></i>
                        <p class="mb-0">Carrito vacío. Escanea o busca productos para agregar.</p>
                    </td>
                                </tr>
            </tbody>
                        </table>   
                        
        <div class="total-section">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Total a Pagar:</h5>
                </div>
                <div class="col-md-6 text-right">
                    <h4 id="total_display">$0.00</h4>
                    <input type="hidden" id="total" value="0">
                </div>
            </div>
                        </div>
                    </div>
                    
    <!-- Cálculo y Pago -->
    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="calculation-card">
                <div class="calculation-header">
                    <i class="fas fa-calculator"></i>
                    <span>Cálculo de Venta</span>
                            </div>
                <div class="calculation-body">
                <form method="POST" id="form_descuento">
                                <div class="mb-3">
                                    <label class="form-label">Descuento</label>
                                    <div class="input-group">
                                        <select id="porc" name="porc" class="form-control form-control-lg">
                                        <option value="1">Sin descuento</option>
                                        <option value="0.95">5%</option>
                                        <option value="0.9">10%</option>
                                        <option value="0.85">15%</option>
                                        <option value="0.80">20%</option>
                                        <option value="0.75">25%</option>
                                        <option value="0.70">30%</option>
                                        <option value="0.50">50%</option>
                                            <option value="custom">Personalizado</option>
                                        </select>
                                        <div class="input-group-append" id="descuento_custom_group" style="display: none;">
                                            <input type="number" id="descuento_custom" class="form-control" placeholder="%" min="0" max="100" style="width: 80px;">
                                        </div>
                                    </div>
                                </div>
                        <div class="mb-3">
                            <label class="form-label">Monto Pagado</label>
                            <input type="number" class="form-control form-control-lg" id="abona" placeholder="$0.00" step="0.01">
                            </div>
                        <div class="mb-3">
                            <label class="form-label">Vuelto</label>
                            <input type="number" class="form-control form-control-lg" id="resto" disabled style="background: #e9ecef; font-weight: bold;">
                            <input type="number" id="total" hidden disabled>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="payment-card">
                <div class="payment-header">
                    <i class="fas fa-credit-card"></i>
                    <span>Método de Pago</span>
                </div>
                <div class="payment-body">
                    <form method="POST" id="metodo_pago">
                        <div class="payment-option">
                            <input class="form-check-input" type="radio" id="pago1" name="pago" value="1" checked>
                            <label class="form-check-label" for="pago1" style="cursor: pointer; display: inline-block; width: 100%; padding-left: 10px;">
                                <i class="fas fa-money-bill-wave text-success"></i> Efectivo
                            </label>
                        </div>
                        <div class="payment-option">
                            <input class="form-check-input" type="radio" id="pago2" name="pago" value="2">
                            <label class="form-check-label" for="pago2" style="cursor: pointer; display: inline-block; width: 100%; padding-left: 10px;">
                                <i class="fab fa-cc-visa text-primary"></i> Tarjeta de Crédito
                                <small style="display: block; color: #6c757d; margin-left: 28px;">vía Mercado Pago</small>
                            </label>
                        </div>
                        <div class="payment-option">
                            <input class="form-check-input" type="radio" id="pago3" name="pago" value="3">
                            <label class="form-check-label" for="pago3" style="cursor: pointer; display: inline-block; width: 100%; padding-left: 10px;">
                                <i class="fab fa-cc-mastercard text-info"></i> Tarjeta de Débito
                                <small style="display: block; color: #6c757d; margin-left: 28px;">vía Mercado Pago</small>
                            </label>
                        </div>
                        <div class="payment-option">
                            <input class="form-check-input" type="radio" id="pago4" name="pago" value="4">
                            <label class="form-check-label" for="pago4" style="cursor: pointer; display: inline-block; width: 100%; padding-left: 10px;">
                                <i class="fas fa-exchange-alt text-warning"></i> Transferencia Bancaria
                            </label>
                        </div>
                        <div class="payment-option">
                            <input class="form-check-input" type="radio" id="pago5" name="pago" value="5">
                            <label class="form-check-label" for="pago5" style="cursor: pointer; display: inline-block; width: 100%; padding-left: 10px;">
                                <i class="fas fa-qrcode" style="color: #009ee3;"></i> QR Mercado Pago
                            </label>
                </div>
                </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Acción -->
    <div class="row mt-3 mb-4">
        <div class="col-12 text-center">
            <a href="#" class="btn btn-pos btn-pos-success" id="btn_generar" style="padding: 15px 50px; font-size: 1.2rem;">
                <i class="fas fa-check-circle"></i> Generar Venta
            </a>
            <a href="ventas.php" class="btn btn-pos btn-pos-danger" style="padding: 15px 50px; font-size: 1.2rem;">
                <i class="fas fa-times-circle"></i> Cancelar
            </a>
    </div>
    </div>
</div>

<!-- Modal para agregar cliente rápido -->
<div class="modal fade" id="modal_nuevo_cliente" tabindex="-1" role="dialog" aria-labelledby="modalNuevoClienteLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalNuevoClienteLabel">
                    <i class="fas fa-user-plus"></i> Agregar Nuevo Cliente
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form_nuevo_cliente">
                    <div class="form-group">
                        <label for="nuevo_nombre">Nombre Completo *</label>
                        <input type="text" class="form-control" id="nuevo_nombre" name="nuevo_nombre" placeholder="Ingrese nombre completo" required>
                    </div>
                    <div class="form-group">
                        <label for="nuevo_telefono">Teléfono *</label>
                        <input type="text" class="form-control" id="nuevo_telefono" name="nuevo_telefono" placeholder="Ingrese teléfono" required>
                    </div>
                    <div class="form-group">
                        <label for="nuevo_direccion">Dirección *</label>
                        <input type="text" class="form-control" id="nuevo_direccion" name="nuevo_direccion" placeholder="Ingrese dirección" required>
                    </div>
                    <div class="form-group">
                        <label for="nuevo_dni">DNI</label>
                        <input type="text" class="form-control" id="nuevo_dni" name="nuevo_dni" placeholder="Ingrese DNI">
                    </div>
                    <div class="form-group">
                        <label for="nuevo_email">Email</label>
                        <input type="email" class="form-control" id="nuevo_email" name="nuevo_email" placeholder="Ingrese email">
                    </div>
                    <div class="alert alert-info">
                        <small><i class="fas fa-info-circle"></i> El cliente se agregará y se seleccionará automáticamente para esta venta.</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancelar
                </button>
                <button type="button" class="btn btn-success" id="btn_guardar_cliente_rapido">
                    <i class="fas fa-save"></i> Guardar Cliente
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// El autocomplete para nom_cliente ya está configurado en funciones.js
// Este script solo verifica que funcione correctamente
$(document).ready(function() {
    console.log("Página de ventas cargada");
    console.log("Campo nom_cliente existe:", $("#nom_cliente").length > 0);
    
    // Verificar que jQuery UI esté disponible
    setTimeout(function() {
        if ($.ui && $.ui.autocomplete) {
            console.log("jQuery UI Autocomplete está disponible");
            var instance = $("#nom_cliente").autocomplete("instance");
            if (instance) {
                console.log("Autocomplete configurado correctamente para nom_cliente");
            } else {
                console.log("ERROR: Autocomplete NO está configurado");
            }
        } else {
            console.log("ERROR: jQuery UI no está disponible");
        }
    }, 1000);
});

// Guardar cliente rápido desde el punto de venta
$('#btn_guardar_cliente_rapido').click(function() {
    var nombre = $('#nuevo_nombre').val();
    var telefono = $('#nuevo_telefono').val();
    var direccion = $('#nuevo_direccion').val();
    var dni = $('#nuevo_dni').val();
    var email = $('#nuevo_email').val();
    
    // Validar campos obligatorios
    if (!nombre || !telefono || !direccion) {
        Swal.fire({
            icon: 'error',
            title: 'Campos incompletos',
            text: 'Por favor complete nombre, teléfono y dirección',
            timer: 2000
        });
        return;
    }
    
    // Guardar cliente
    $.ajax({
        url: 'ajax.php',
        type: 'POST',
        data: {
            guardarClienteRapido: true,
            nombre: nombre,
            telefono: telefono,
            direccion: direccion,
            dni: dni,
            email: email
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                // Cerrar modal
                $('#modal_nuevo_cliente').modal('hide');
                
                // Limpiar formulario
                $('#form_nuevo_cliente')[0].reset();
                
                // Seleccionar el cliente recién creado (mantener campos deshabilitados)
                $('#idcliente').val(response.id_cliente);
                $('#nom_cliente').val(response.nombre);
                $('#tel_cliente').prop('disabled', true).val(response.telefono);
                $('#dir_cliente').prop('disabled', true).val(response.direccion);
                
                // Mostrar mensaje de éxito
                Swal.fire({
                    icon: 'success',
                    title: 'Cliente Agregado',
                    text: 'Cliente registrado y seleccionado correctamente',
                    timer: 2000,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.error || 'No se pudo agregar el cliente',
                    timer: 2000
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error de conexión',
                text: 'No se pudo conectar con el servidor'
            });
        }
    });
});

// Limpiar formulario cuando se cierra el modal
$('#modal_nuevo_cliente').on('hidden.bs.modal', function () {
    $('#form_nuevo_cliente')[0].reset();
});

// Descuento personalizado
$('#porc').on('change', function() {
    if ($(this).val() === 'custom') {
        $('#descuento_custom_group').show();
        $('#descuento_custom').focus();
    } else {
        $('#descuento_custom_group').hide();
        calcular();
    }
});

$('#descuento_custom').on('input', function() {
    var porcentaje = parseFloat($(this).val()) || 0;
    if (porcentaje > 100) porcentaje = 100;
    if (porcentaje < 0) porcentaje = 0;
    
    // Calcular el multiplicador (100% - descuento%)
    var multiplicador = (100 - porcentaje) / 100;
    $('#porc').data('custom-value', multiplicador);
    calcular();
});

// Filtrar productos por categoría (búsqueda rápida)
function filtrarCategoria(categoriaId) {
    // Actualizar estilo de pills
    $('.category-pill').removeClass('active');
    $('[data-categoria="' + categoriaId + '"]').addClass('active');
    
    // Aquí podrías implementar filtrado de búsqueda si quieres
    console.log('Categoría seleccionada:', categoriaId);
}

// Procesar pago con Mercado Pago
function procesarPagoMercadoPago(id_cliente, descuento, metodo_pago) {
    var total = $('#total').val();
    
    if (!total || total == 0) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No hay monto a cobrar'
        });
        return;
    }
    
    // Mostrar loading
    Swal.fire({
        title: 'Generando pago...',
        html: 'Conectando con Mercado Pago',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Crear preferencia de pago
    $.ajax({
        url: 'ajax.php',
        type: 'POST',
        data: {
            crearPagoMP: true,
            id_cliente: id_cliente,
            descuento: descuento,
            metodo_pago: metodo_pago,
            total: total
        },
        dataType: 'json',
        success: function(response) {
            console.log('Respuesta MP:', response);
            
            if (response.success) {
                Swal.close();
                
                var tipoMetodo = metodo_pago == '5' ? 'QR' : 'Tarjeta';
                
                // Mostrar opciones de pago
                Swal.fire({
                    title: 'Pago con Mercado Pago',
                    html: `
                        <div style="text-align: center; padding: 20px;">
                            <p style="font-size: 1.2rem; margin-bottom: 20px;">
                                💰 Total a pagar: <strong>$${parseFloat(total).toFixed(2)}</strong>
                            </p>
                            ${metodo_pago == '5' ? `
                                <div style="margin: 20px 0;">
                                    <p style="margin-bottom: 10px;">Escanea el código QR:</p>
                                    <div id="qr_container" style="display: flex; justify-content: center; margin: 20px 0;">
                                        <img src="${response.qr_image}" alt="QR Code" style="width: 250px; height: 250px; border: 2px solid #009ee3; border-radius: 10px;">
                                    </div>
                                    <p style="font-size: 0.9rem; color: #666;">
                                        O copia el código QR: <br>
                                        <code style="background: #f5f5f5; padding: 5px 10px; border-radius: 5px;">${response.qr_data}</code>
                                    </p>
                                </div>
                            ` : ''}
                            <button id="btn_abrir_mp" class="swal2-confirm swal2-styled" style="background-color: #009ee3; font-size: 1.1rem; padding: 12px 30px;">
                                <i class="fas fa-external-link-alt"></i> Abrir Mercado Pago
                            </button>
                            <p style="margin-top: 15px; font-size: 0.85rem; color: #666;">
                                Una vez que el cliente pague, confirma el pago aquí
                            </p>
                            <button id="btn_confirmar_pago" class="swal2-confirm swal2-styled" style="background-color: #28a745; margin-top: 10px;">
                                <i class="fas fa-check"></i> Confirmar Pago Recibido
                            </button>
                        </div>
                    `,
                    showConfirmButton: false,
                    showCancelButton: true,
                    cancelButtonText: 'Cancelar Venta',
                    allowOutsideClick: false,
                    didOpen: () => {
                        // Botón para abrir Mercado Pago
                        document.getElementById('btn_abrir_mp').addEventListener('click', function() {
                            window.open(response.init_point, '_blank');
                        });
                        
                        // Botón para confirmar pago
                        document.getElementById('btn_confirmar_pago').addEventListener('click', function() {
                            confirmarPagoMercadoPago(response.preference_id, id_cliente, descuento, metodo_pago);
                        });
                    }
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.error || 'No se pudo conectar con Mercado Pago'
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error de conexión',
                text: 'No se pudo conectar con el servidor'
            });
        }
    });
}

// Confirmar que el pago de Mercado Pago fue recibido
function confirmarPagoMercadoPago(preference_id, id_cliente, descuento, metodo_pago) {
    Swal.fire({
        title: 'Verificando pago...',
        html: 'Consultando estado del pago en Mercado Pago',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Verificar el estado del pago
    $.ajax({
        url: 'ajax.php',
        type: 'POST',
        data: {
            verificarPagoMP: true,
            preference_id: preference_id,
            id_cliente: id_cliente,
            descuento: descuento,
            metodo_pago: metodo_pago
        },
        dataType: 'json',
        success: function(response) {
            if (response.success && response.venta_registrada) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Pago Confirmado!',
                    text: 'La venta fue registrada exitosamente',
                    timer: 2000,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    generarPDF(response.id_cliente, response.id_venta);
                    location.reload();
                }, 2000);
            } else if (response.pago_pendiente) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pago Pendiente',
                    text: 'El pago aún no ha sido confirmado. Por favor espera o verifica con el cliente.',
                    showConfirmButton: true
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Pago No Confirmado',
                    text: response.error || 'No se pudo verificar el pago',
                    showConfirmButton: true
                });
            }
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo verificar el estado del pago'
            });
        }
    });
}
</script>

<?php include_once "includes/footer.php"; ?>
