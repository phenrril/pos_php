<?php
// Prevenir cualquier output antes de los headers
ob_start();

// Configurar UTF-8 para JSON
header('Content-Type: application/json; charset=utf-8');
ini_set('default_charset', 'utf-8');

// Desactivar errores visibles (solo para producción)
error_reporting(E_ALL);
ini_set('display_errors', 0);

global $conexion;
require_once "../conexion.php";
session_start();

// Limpiar cualquier output previo
ob_clean();

if (isset($_GET['q'])) {
    $datos = array();
    
    // Verificar que la conexión esté disponible
    if (!$conexion) {
        echo json_encode(['error' => 'Error de conexión a la base de datos'], JSON_UNESCAPED_UNICODE);
        ob_end_flush();
        die();
    }
    
    $nombre = mysqli_real_escape_string($conexion, $_GET['q']);
    
    // Solo buscar si tiene al menos 3 caracteres
    if (strlen($nombre) >= 3) {
        $query = "SELECT idcliente, nombre, direccion, telefono FROM cliente WHERE nombre LIKE '%$nombre%' AND estado = 1 ORDER BY nombre LIMIT 20";
        $cliente = mysqli_query($conexion, $query);
        
        if ($cliente) {
            while ($row = mysqli_fetch_assoc($cliente)) {
                $data = array();
                $data['id'] = $row['idcliente'];
                $data['label'] = $row['nombre'];
                $data['direccion'] = isset($row['direccion']) ? $row['direccion'] : '';
                $data['telefono'] = isset($row['telefono']) ? $row['telefono'] : '';
                $datos[] = $data;
            }
        } else {
            // Si hay error en la consulta, devolver error en JSON
            $datos = array('error' => 'Error en la consulta: ' . mysqli_error($conexion));
        }
    }
    
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    die();
}else if (isset($_GET['pro'])) {
    $datos = array();
    $nombre = $_GET['pro'];
    $producto = mysqli_query($conexion, "SELECT * FROM producto WHERE codigo LIKE '%$nombre%'AND estado = 1 and existencia >0 OR descripcion LIKE '%$nombre%' AND estado =1 and existencia >0");
    while ($row = mysqli_fetch_assoc($producto)) {
        $data['id'] = $row['codproducto'];
        $data['label'] = $row['codigo'] . ' - ' .$row['descripcion'];
        $data['value'] = $row['descripcion'];
        $data['precio'] = $row['precio'];
        $data['existencia'] = $row['existencia'];
        array_push($datos, $data);
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    die();

}else if (isset($_GET['detalle'])) {
    $id = $_SESSION['idUser'];
    $datos = array();
    $detalle = mysqli_query($conexion, "SELECT d.*, p.codproducto, p.descripcion FROM detalle_temp d INNER JOIN producto p ON d.id_producto = p.codproducto WHERE d.id_usuario = $id");
    $sumar = mysqli_query($conexion, "SELECT total, SUM(total) AS total_pagar FROM detalle_temp WHERE id_usuario = $id");
    while ($row = mysqli_fetch_assoc($detalle)) {
        $data['id'] = $row['id'];
        $data['descripcion'] = $row['descripcion'];
        $data['cantidad'] = $row['cantidad'];
        $data['precio_venta'] = $row['precio_venta'];
        $data['sub_total'] = $row['precio_venta'] * $row['cantidad'];
        array_push($datos, $data);
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    die();

}else if (isset($_GET['delete_detalle'])) {
    $id_detalle = $_GET['id'];
    $verificar = mysqli_query($conexion, "SELECT * FROM detalle_temp WHERE id = $id_detalle");
    $datos = mysqli_fetch_assoc($verificar);
    if ($datos['cantidad'] > 1) {
        $cantidad = $datos['cantidad'] - 1;
        $query = mysqli_query($conexion, "UPDATE detalle_temp SET cantidad = $cantidad WHERE id = $id_detalle");
        if ($query) {
            $msg = "restado";
        } else {
            $msg = "Error";
        }
    }else{
        $query = mysqli_query($conexion, "DELETE FROM detalle_temp WHERE id = $id_detalle");
        if ($query) {
            $msg = "ok";
        } else {
            $msg = "Error";
        }
    }
    echo $msg;
    die();
} else if (isset($_GET['procesarVenta']) || isset($_POST['procesarVenta'])) {
    // Obtener datos de GET o POST
    $id_cliente = isset($_POST['id']) ? $_POST['id'] : $_GET['id'];
    $id_user = $_SESSION['idUser'];
    $abona = isset($_POST['abona']) ? $_POST['abona'] : $_GET['abona'];
    $fecha = date("Y-m-d H:i:s");
    $resto = isset($_POST['resto']) ? $_POST['resto'] : $_GET['resto'];
    $descuento = isset($_POST['descuento']) ? $_POST['descuento'] : $_GET['descuento'];    
    $metodo_pago = isset($_POST['metodo_pago']) ? $_POST['metodo_pago'] : $_GET['metodo_pago'];
    
    // Obtener el total del carrito temporal
    $consulta = mysqli_query($conexion, "SELECT SUM(total) AS total_pagar FROM detalle_temp WHERE id_usuario = $id_user");
    $result = mysqli_fetch_assoc($consulta);   
    $total_sin_descuento = $result['total_pagar']; 
    $total = $total_sin_descuento * $descuento; 
    $descuento_monto = $total_sin_descuento - $total;

    // Validar que el monto pagado sea suficiente
    if ($abona < $total) {
        $msg = array('mensaje' => 'error', 'error' => 'El monto pagado es insuficiente');
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    // Calcular el vuelto
    $vuelto = $abona - $total;
    
    // Insertar la venta
    $insertar = mysqli_query($conexion, "INSERT INTO ventas(id_cliente, total, descuento, total_pagado, id_usuario, fecha, id_metodo, estado) VALUES ('$id_cliente', '$total', '$descuento_monto', '$abona', '$id_user', '$fecha', '$metodo_pago', 1)");
    
    if ($insertar) {
        // Obtener el ID de la venta recién creada
        $id_venta = mysqli_insert_id($conexion);
        
        // Registrar el ingreso
        $insertar_ingreso = mysqli_query($conexion, "INSERT INTO ingresos(ingresos, fecha, id_venta, id_cliente, id_metodo, descripcion) VALUES ('$abona', '$fecha', '$id_venta', '$id_cliente', '$metodo_pago', 'Venta #$id_venta')");        
        
        // Insertar detalle de venta y actualizar stock
        $consultaDetalle = mysqli_query($conexion, "SELECT * FROM detalle_temp WHERE id_usuario = $id_user");
        $insertarDet = false;
        
        while ($row = mysqli_fetch_assoc($consultaDetalle)) {
            $id_producto = $row['id_producto'];
            $cantidad = $row['cantidad'];
            $precio = $row['precio_venta'];
            $subtotal = $row['total'];
            
            // Insertar detalle de venta
            $insertarDet = mysqli_query($conexion, "INSERT INTO detalle_venta(id_producto, id_venta, cantidad, precio, subtotal) VALUES ($id_producto, $id_venta, $cantidad, '$precio', '$subtotal')");
            
            // Actualizar stock del producto
            $stockActual = mysqli_query($conexion, "SELECT existencia FROM producto WHERE codproducto = $id_producto");
            $stockNuevo = mysqli_fetch_assoc($stockActual);
            $stockTotal = $stockNuevo['existencia'] - $cantidad;
            $stock = mysqli_query($conexion, "UPDATE producto SET existencia = $stockTotal WHERE codproducto = $id_producto");
        } 
        
        if ($insertarDet) {
            // Limpiar carrito temporal
            $eliminar = mysqli_query($conexion, "DELETE FROM detalle_temp WHERE id_usuario = $id_user");
            $eliminar_desc = mysqli_query($conexion, "DELETE FROM descuento WHERE id_usuario = $id_user");
            
            $msg = array('mensaje' => 'ok', 'id_cliente' => $id_cliente, 'id_venta' => $id_venta);
        } else {
            $msg = array('mensaje' => 'error', 'error' => 'Error al insertar detalle de venta');
        }
    } else {
        $msg = array('mensaje' => 'error', 'error' => 'Error al insertar la venta: ' . mysqli_error($conexion));
    }
    echo json_encode($msg, JSON_UNESCAPED_UNICODE);
    ob_end_flush();
    die();
}
if (isset($_POST['action'])) {
    $id = $_POST['id'];
    $cant = $_POST['cant'];
    $precio = $_POST['precio'];
    $id_user = $_SESSION['idUser'];
    $total = $precio * $cant;
    $verificar = mysqli_query($conexion, "SELECT * FROM detalle_temp WHERE id_producto = $id AND id_usuario = $id_user");
    $result = mysqli_num_rows($verificar);
    $datos = mysqli_fetch_assoc($verificar);
    if ($result > 0) {
        $cantidad = $datos['cantidad'] + 1;
        $total_precio = $cantidad * $total;
        $query = mysqli_query($conexion, "UPDATE detalle_temp SET cantidad = $cantidad, total = '$total_precio' WHERE id_producto = $id AND id_usuario = $id_user");
        if ($query) {
            $msg = "actualizado";
        } else {
            $msg = "Error al ingresar";
        }
    }else{
        $query = mysqli_query($conexion, "INSERT INTO detalle_temp(id_usuario, id_producto, cantidad, precio_venta, total) VALUES ($id_user, $id, $cant, '$precio', $total)");
        if ($query) {
            $msg = "registrado";
        }else{
            $msg = "Error al ingresar";
        }
    }
    echo json_encode($msg, JSON_UNESCAPED_UNICODE);
    die();
}
if (isset($_POST['cambio'])) {
    if (empty($_POST['actual']) || empty($_POST['nueva'])) {
        $msg = 'Los campos estan vacios';
    } else {
        $id = $_SESSION['idUser'];
        $actual = md5($_POST['actual']);
        $nueva = md5($_POST['nueva']);
        $consulta = mysqli_query($conexion, "SELECT * FROM usuario WHERE clave = '$actual' AND idusuario = $id");
        $result = mysqli_num_rows($consulta);
        if ($result == 1) {
            $query = mysqli_query($conexion, "UPDATE usuario SET clave = '$nueva' WHERE idusuario = $id");
            if ($query) {
                $msg = 'ok';
            }else{
                $msg = 'error';
            }
        } else {
            $msg = 'dif';
        }
        
    }
    echo $msg;
    die();
    
}

// Obtener teléfono del cliente para WhatsApp
if (isset($_GET['obtenerTelefonoCliente'])) {
    $id_cliente = $_GET['id_cliente'];
    
    // Obtener datos del cliente
    $clienteQuery = mysqli_query($conexion, "SELECT nombre, telefono FROM cliente WHERE idcliente = $id_cliente");
    $cliente = mysqli_fetch_assoc($clienteQuery);
    
    // Obtener última venta para obtener el total
    $ventaQuery = mysqli_query($conexion, "SELECT total FROM ventas WHERE id_cliente = $id_cliente ORDER BY id DESC LIMIT 1");
    $venta = mysqli_fetch_assoc($ventaQuery);
    
    $response = array(
        'nombre_cliente' => $cliente['nombre'],
        'telefono' => $cliente['telefono'],
        'total' => number_format($venta['total'], 2)
    );
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}

// Guardar cliente rápido desde el punto de venta
if (isset($_POST['guardarClienteRapido'])) {
    $nombre = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $telefono = mysqli_real_escape_string($conexion, $_POST['telefono']);
    $direccion = mysqli_real_escape_string($conexion, $_POST['direccion']);
    $dni = mysqli_real_escape_string($conexion, $_POST['dni']);
    $email = mysqli_real_escape_string($conexion, $_POST['email']);
    $usuario_id = $_SESSION['idUser'];
    
    // Verificar que no exista un cliente con el mismo nombre o DNI
    $verificar = mysqli_query($conexion, "SELECT idcliente FROM cliente WHERE nombre = '$nombre' OR (dni = '$dni' AND dni != '')");
    $existe = mysqli_num_rows($verificar);
    
    if ($existe > 0) {
        $response = array(
            'success' => false,
            'error' => 'Ya existe un cliente con ese nombre o DNI'
        );
    } else {
        // Insertar el nuevo cliente
        $query = mysqli_query($conexion, "INSERT INTO cliente(nombre, telefono, direccion, dni, email, usuario_id, estado) VALUES ('$nombre', '$telefono', '$direccion', '$dni', '$email', '$usuario_id', 1)");
        
        if ($query) {
            $id_cliente = mysqli_insert_id($conexion);
            $response = array(
                'success' => true,
                'id_cliente' => $id_cliente,
                'nombre' => $nombre,
                'telefono' => $telefono,
                'direccion' => $direccion
            );
        } else {
            $response = array(
                'success' => false,
                'error' => 'Error al insertar el cliente en la base de datos'
            );
        }
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}

// Crear pago con Mercado Pago
if (isset($_POST['crearPagoMP'])) {
    require_once 'config_mercadopago.php';
    
    $id_cliente = $_POST['id_cliente'];
    $descuento = $_POST['descuento'];
    $metodo_pago = $_POST['metodo_pago'];
    $total = $_POST['total'];
    $id_user = $_SESSION['idUser'];
    
    // Obtener datos del cliente
    $clienteQuery = mysqli_query($conexion, "SELECT * FROM cliente WHERE idcliente = $id_cliente");
    $cliente = mysqli_fetch_assoc($clienteQuery);
    
    // Obtener productos del carrito
    $productosQuery = mysqli_query($conexion, "SELECT dt.*, p.descripcion 
        FROM detalle_temp dt 
        INNER JOIN producto p ON dt.id_producto = p.codproducto 
        WHERE dt.id_usuario = $id_user");
    
    $items = array();
    $descripcion_venta = "";
    while ($prod = mysqli_fetch_assoc($productosQuery)) {
        $items[] = array(
            'title' => $prod['descripcion'],
            'quantity' => $prod['cantidad'],
            'unit_price' => floatval($prod['precio_venta'])
        );
        $descripcion_venta .= $prod['descripcion'] . " x" . $prod['cantidad'] . ", ";
    }
    $descripcion_venta = rtrim($descripcion_venta, ", ");
    
    // Verificar si está en modo producción con credenciales
    if (MP_ENABLED && mp_esta_configurado()) {
        // MODO PRODUCCIÓN - Mercado Pago Real
        try {
            // Verificar si el SDK está instalado
            if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
                throw new Exception('SDK no instalado. Ejecuta: composer install');
            }
            
            require_once __DIR__ . '/../vendor/autoload.php';
            MercadoPago\SDK::setAccessToken(MP_ACCESS_TOKEN);
            
            // Si tiene Point Device y es pago con tarjeta
            if (mp_tiene_point() && ($metodo_pago == '2' || $metodo_pago == '3')) {
                // PAGO CON POINT DEVICE
                $payment_intent = new MercadoPago\PaymentIntent();
                $payment_intent->amount = floatval($total);
                $payment_intent->description = substr($descripcion_venta, 0, 100);
                $payment_intent->device_id = MP_DEVICE_ID;
                $payment_intent->save();
                
                $response = array(
                    'success' => true,
                    'payment_intent_id' => $payment_intent->id,
                    'device_id' => MP_DEVICE_ID,
                    'amount' => $total,
                    'modo' => 'point_device'
                );
            } else {
                // PAGO CON QR o LINK
                $preference = new MercadoPago\Preference();
                $preference->items = $items;
                $preference->payer = array(
                    "name" => $cliente['nombre'],
                    "email" => $cliente['email'] ?: 'cliente@tienda.com'
                );
                $preference->back_urls = array(
                    "success" => MP_SUCCESS_URL,
                    "failure" => MP_FAILURE_URL,
                    "pending" => MP_PENDING_URL
                );
                $preference->auto_return = "approved";
                $preference->notification_url = MP_WEBHOOK_URL;
                $preference->save();
                
                // Generar QR del link
                $qr_data = $preference->init_point;
                $qr_image = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qr_data);
                
                $response = array(
                    'success' => true,
                    'preference_id' => $preference->id,
                    'init_point' => $preference->init_point,
                    'qr_data' => $qr_data,
                    'qr_image' => $qr_image,
                    'modo' => 'produccion'
                );
            }
        } catch (Exception $e) {
            $response = array(
                'success' => false,
                'error' => 'Error MP: ' . $e->getMessage()
            );
        }
    } else if (MP_SIMULATE) {
        // MODO DESARROLLO - Simulación
        // Modo simulación para desarrollo
        $preference_id = 'TEST_' . time() . '_' . rand(1000, 9999);
        $init_point = 'https://www.mercadopago.com.ar/checkout/v1/redirect?pref_id=' . $preference_id;
        $qr_data = 'mercadopago_qr_' . $preference_id;
        $qr_image = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qr_data);
        
        $response = array(
            'success' => true,
            'preference_id' => $preference_id,
            'init_point' => $init_point,
            'qr_data' => $qr_data,
            'qr_image' => $qr_image,
            'test_mode' => true
        );
    } else {
        $response = array(
            'success' => false,
            'error' => 'Configura credenciales de Mercado Pago en el archivo .env'
        );
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}

// Verificar estado de pago de Mercado Pago
if (isset($_POST['verificarPagoMP'])) {
    require_once 'config_mercadopago.php';
    
    $preference_id = $_POST['preference_id'];
    $id_cliente = $_POST['id_cliente'];
    $descuento = $_POST['descuento'];
    $metodo_pago = $_POST['metodo_pago'];
    $id_user = $_SESSION['idUser'];
    
    // Verificar si está en modo producción
    if (MP_ENABLED && mp_esta_configurado()) {
        // ==================================================
        // MODO PRODUCCIÓN - Verificar con API Real
        // ==================================================
        try {
            require_once __DIR__ . '/../vendor/autoload.php';
            MercadoPago\SDK::setAccessToken(MP_ACCESS_TOKEN);
            
            // Si es Point Device
            if (mp_tiene_point() && strpos($preference_id, 'PI-') === 0) {
                $payment = MercadoPago\PaymentIntent::find_by_id($preference_id);
                if ($payment->state == 'FINISHED') {
                    $pago_aprobado = true;
                } else {
                    $response = array(
                        'success' => false,
                        'pago_pendiente' => true,
                        'estado' => $payment->state
                    );
                    echo json_encode($response);
                    die();
                }
            } else {
                // Verificar pago por QR/Link
                $search_result = MercadoPago\Payment::search(array(
                    "external_reference" => $preference_id
                ));
                
                if ($search_result && count($search_result->results) > 0) {
                    $payment = $search_result->results[0];
                    if ($payment->status == 'approved') {
                        $pago_aprobado = true;
                    } else {
                        $response = array(
                            'success' => false,
                            'pago_pendiente' => ($payment->status == 'pending'),
                            'estado' => $payment->status
                        );
                        echo json_encode($response);
                        die();
                    }
                } else {
                    $response = array(
                        'success' => false,
                        'pago_pendiente' => true,
                        'error' => 'Pago no encontrado'
                    );
                    echo json_encode($response);
                    die();
                }
            }
        } catch (Exception $e) {
            $response = array(
                'success' => false,
                'error' => 'Error: ' . $e->getMessage()
            );
            echo json_encode($response);
            die();
        }
    } else if (MP_SIMULATE && (strpos($preference_id, 'DEV_') === 0 || strpos($preference_id, 'TEST_') === 0)) {
        // MODO DESARROLLO - Aprobar automáticamente
        $pago_aprobado = true;
    } else {
        $response = array(
            'success' => false,
            'error' => 'Mercado Pago no configurado'
        );
        echo json_encode($response);
        die();
    }
    
    // Si el pago fue aprobado, procesar la venta
    if (isset($pago_aprobado) && $pago_aprobado) {
        // Simular pago aprobado y procesar la venta
        $consulta = mysqli_query($conexion, "SELECT SUM(total) AS total_pagar FROM detalle_temp WHERE id_usuario = $id_user");
        $result = mysqli_fetch_assoc($consulta);   
        $total_sin_descuento = $result['total_pagar']; 
        $total = $total_sin_descuento * $descuento; 
        $descuento_monto = $total_sin_descuento - $total;
        $fecha = date("Y-m-d H:i:s");
        
        // Insertar la venta
        $insertar = mysqli_query($conexion, "INSERT INTO ventas(id_cliente, total, descuento, total_pagado, id_usuario, fecha, id_metodo, estado) VALUES ('$id_cliente', '$total', '$descuento_monto', '$total', '$id_user', '$fecha', '$metodo_pago', 1)");
        
        if ($insertar) {
            $id_venta = mysqli_insert_id($conexion);
            
            // Registrar ingreso
            $insertar_ingreso = mysqli_query($conexion, "INSERT INTO ingresos(ingresos, fecha, id_venta, id_cliente, id_metodo, descripcion) VALUES ('$total', '$fecha', '$id_venta', '$id_cliente', '$metodo_pago', 'Venta #$id_venta - Mercado Pago')");
            
            // Insertar detalle de venta
            $consultaDetalle = mysqli_query($conexion, "SELECT * FROM detalle_temp WHERE id_usuario = $id_user");
            $insertarDet = false;
            
            while ($row = mysqli_fetch_assoc($consultaDetalle)) {
                $id_producto = $row['id_producto'];
                $cantidad = $row['cantidad'];
                $precio = $row['precio_venta'];
                $subtotal = $row['total'];
                
                $insertarDet = mysqli_query($conexion, "INSERT INTO detalle_venta(id_producto, id_venta, cantidad, precio, subtotal) VALUES ($id_producto, $id_venta, $cantidad, '$precio', '$subtotal')");
                
                // Actualizar stock
                $stockActual = mysqli_query($conexion, "SELECT existencia FROM producto WHERE codproducto = $id_producto");
                $stockNuevo = mysqli_fetch_assoc($stockActual);
                $stockTotal = $stockNuevo['existencia'] - $cantidad;
                mysqli_query($conexion, "UPDATE producto SET existencia = $stockTotal WHERE codproducto = $id_producto");
            }
            
            if ($insertarDet) {
                // Limpiar carrito
                mysqli_query($conexion, "DELETE FROM detalle_temp WHERE id_usuario = $id_user");
                mysqli_query($conexion, "DELETE FROM descuento WHERE id_usuario = $id_user");
                
                $response = array(
                    'success' => true,
                    'venta_registrada' => true,
                    'id_cliente' => $id_cliente,
                    'id_venta' => $id_venta
                );
            } else {
                $response = array(
                    'success' => false,
                    'error' => 'Error al registrar la venta'
                );
            }
        } else {
            $response = array(
                'success' => false,
                'error' => 'Error al crear la venta'
            );
        }
    } else {
        // Aquí iría la verificación real con la API de Mercado Pago
        /* Ejemplo de código real:
        require_once 'vendor/autoload.php';
        MercadoPago\SDK::setAccessToken(MP_ACCESS_TOKEN);
        
        $payment_info = MercadoPago\Payment::search(array(
            "preference_id" => $preference_id
        ));
        
        if ($payment_info->results && $payment_info->results[0]->status == 'approved') {
            // Procesar venta...
        }
        */
        
        $response = array(
            'success' => false,
            'pago_pendiente' => true,
            'error' => 'Configura la API de Mercado Pago para verificación automática'
        );
    }
    
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    die();
}
?>
