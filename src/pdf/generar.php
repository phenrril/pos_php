<?php
// Limpiar cualquier output previo antes de generar el PDF
ob_clean();
ob_start();

require_once '../../conexion.php';
require_once 'fpdf/fpdf.php';

// Limpiar nuevamente después de incluir archivos
ob_clean();

// Verificar si es un archivo guardado con límite de tiempo
if (isset($_GET['archivo'])) {
    $nombreArchivo = basename($_GET['archivo']); // Seguridad: solo nombre de archivo
    $rutaArchivo = __DIR__ . "/comprobantes/" . $nombreArchivo;
    
    // Verificar que el archivo existe
    if (!file_exists($rutaArchivo)) {
        die('<h2>Error: Comprobante no encontrado</h2><p>El archivo solicitado no existe.</p>');
    }
    
    // Extraer timestamp del nombre del archivo (comprobante_venta_ID_TIMESTAMP.pdf)
    preg_match('/_(\d+)\.pdf$/', $nombreArchivo, $matches);
    if (!isset($matches[1])) {
        die('<h2>Error: Formato de archivo inválido</h2>');
    }
    
    $timestamp = $matches[1];
    $fechaCreacion = $timestamp;
    $fechaActual = time();
    $diasTranscurridos = ($fechaActual - $fechaCreacion) / (60 * 60 * 24);
    
    // Verificar si han pasado más de 15 días
    if ($diasTranscurridos > 15) {
        die('
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Comprobante Expirado</title>
                <style>
                    body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f5f5f5; }
                    .container { background: white; padding: 40px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                    .icon { font-size: 60px; color: #dc3545; }
                    h2 { color: #333; }
                    p { color: #666; line-height: 1.6; }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="icon">⏰</div>
                    <h2>Comprobante Expirado</h2>
                    <p>Este comprobante ya no está disponible.</p>
                    <p>Los enlaces de comprobantes expiran después de <strong>15 días</strong> por razones de seguridad.</p>
                    <p>Si necesitas una copia, por favor contacta a la tienda.</p>
                </div>
            </body>
            </html>
        ');
    }
    
    // Si no ha expirado, mostrar el PDF
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . $nombreArchivo . '"');
    header('Content-Length: ' . filesize($rutaArchivo));
    readfile($rutaArchivo);
    exit;
}

// Obtener parámetros
$id = $_GET['v'];
$idcliente = $_GET['cl'];

// Consultas a la base de datos
$config = mysqli_query($conexion, "SELECT * FROM configuracion");
$datos = mysqli_fetch_assoc($config);

$clientes = mysqli_query($conexion, "SELECT * FROM cliente WHERE idcliente = $idcliente");
$datosC = mysqli_fetch_assoc($clientes);

$ventaQuery = mysqli_query($conexion, "SELECT * FROM ventas WHERE id = '$id'");
$datosVenta = mysqli_fetch_assoc($ventaQuery);

$productos = mysqli_query($conexion, "SELECT d.*, p.descripcion, p.talla, p.color, p.marca 
    FROM detalle_venta d 
    INNER JOIN producto p ON d.id_producto = p.codproducto 
    WHERE d.id_venta = $id");

// Crear PDF
$pdf = new FPDF('P', 'mm', array(80, 200)); // Ticket de 80mm de ancho
$pdf->AddPage();
$pdf->SetMargins(5, 5, 5);
$pdf->SetAutoPageBreak(true, 5);

// Agregar logo en la parte superior derecha (con colores invertidos si GD está disponible)
$logoPath = __DIR__ . '/../../assets/img/logo.png';
if (file_exists($logoPath)) {
    // Verificar si la extensión GD está disponible
    if (function_exists('imagecreatefrompng') && function_exists('imagefilter') && function_exists('imagepng')) {
        // Invertir colores de la imagen usando GD
        $image = @imagecreatefrompng($logoPath);
        if ($image) {
            // Aplicar filtro de inversión de colores
            imagefilter($image, IMG_FILTER_NEGATE);
            
            // Guardar temporalmente la imagen invertida
            $tempLogoPath = sys_get_temp_dir() . '/logo_inverted_' . time() . '.png';
            imagepng($image, $tempLogoPath);
            imagedestroy($image);
            
            // Calcular posición X para la parte superior derecha
            // Ticket tiene 80mm de ancho, logo de 25mm, margen de 5mm
            $logoWidth = 25;
            $ticketWidth = 80;
            $margin = 5;
            $xPosition = $ticketWidth - $logoWidth - $margin; // 50mm desde la izquierda
            
            // Agregar logo invertido en la parte superior derecha (con margen superior)
            $pdf->Image($tempLogoPath, $xPosition, 5, $logoWidth, 0, 'PNG');
            
            // Eliminar archivo temporal
            @unlink($tempLogoPath);
        } else {
            // Si falla la inversión, usar logo original en la derecha
            $logoWidth = 25;
            $ticketWidth = 80;
            $margin = 5;
            $xPosition = $ticketWidth - $logoWidth - $margin;
            $pdf->Image($logoPath, $xPosition, 5, $logoWidth, 0, 'PNG');
        }
    } else {
        // Si GD no está disponible, usar logo original en la derecha
        $logoWidth = 25;
        $ticketWidth = 80;
        $margin = 5;
        $xPosition = $ticketWidth - $logoWidth - $margin;
        $pdf->Image($logoPath, $xPosition, 5, $logoWidth, 0, 'PNG');
    }
}

// Encabezado (nombre, dirección, teléfono y email alineados a la izquierda)
// Asegurar que el cursor esté en la posición correcta después del logo
$pdf->SetY(7); // Posición inicial para el texto del encabezado
$pdf->SetX(5); // Margen izquierdo

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(45, 5, utf8_decode($datos['nombre']), 0, 1, 'L'); // Ancho 45mm, alineado a la izquierda

$pdf->SetX(5); // Reset X para la siguiente línea
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(45, 4, utf8_decode($datos['direccion']), 0, 1, 'L');

$pdf->SetX(5); // Reset X para la siguiente línea
$pdf->Cell(45, 4, 'Tel: ' . $datos['telefono'], 0, 1, 'L');

$pdf->SetX(5); // Reset X para la siguiente línea
$pdf->Cell(45, 4, $datos['email'], 0, 1, 'L');

// Ajustar la posición Y para el contenido siguiente, asegurando que esté debajo de todo el encabezado
// Aumentar el margen para que el logo no choque con "COMPROBANTE DE VENTA" ni la línea divisora
$pdf->SetY(max($pdf->GetY(), 32)); // Aumentar a Y=32 para dar más espacio (antes era 25)
$pdf->Ln(3); // Aumentar espacio adicional antes de la línea divisoria

// Línea divisoria
$pdf->Cell(70, 0, '', 'T', 1);
$pdf->Ln(2);

// Datos de la venta
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(70, 4, 'COMPROBANTE DE VENTA', 0, 1, 'C');
$pdf->SetFont('Arial', '', 8);
$nuevo_formato = date("d/m/Y H:i", strtotime($datosVenta['fecha']));
$pdf->Cell(35, 4, 'Fecha:', 0, 0, 'L');
$pdf->Cell(35, 4, $nuevo_formato, 0, 1, 'R');
$pdf->Cell(35, 4, 'Venta #:', 0, 0, 'L');
$pdf->Cell(35, 4, $id, 0, 1, 'R');

// Método de pago
$metodos = array(
    1 => 'Efectivo', 
    2 => 'T. Crédito', 
    3 => 'T. Débito', 
    4 => 'Transferencia',
    5 => 'QR/Mercado Pago'
);
$metodo_nombre = isset($metodos[$datosVenta['id_metodo']]) ? $metodos[$datosVenta['id_metodo']] : 'No especificado';
$pdf->Cell(35, 4, utf8_decode('Método Pago:'), 0, 0, 'L');
$pdf->Cell(35, 4, utf8_decode($metodo_nombre), 0, 1, 'R');
$pdf->Ln(2);

// Datos del cliente
$pdf->Cell(70, 0, '', 'T', 1);
$pdf->Ln(2);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(70, 4, 'DATOS DEL CLIENTE', 0, 1, 'L');
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(70, 4, utf8_decode($datosC['nombre']), 0, 1, 'L');
if (!empty($datosC['dni'])) {
    $pdf->Cell(70, 4, 'DNI: ' . $datosC['dni'], 0, 1, 'L');
}
if (!empty($datosC['telefono'])) {
    $pdf->Cell(70, 4, 'Tel: ' . $datosC['telefono'], 0, 1, 'L');
}
$pdf->Ln(2);

// Productos
$pdf->Cell(70, 0, '', 'T', 1);
$pdf->Ln(2);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(70, 4, 'DETALLE DE PRODUCTOS', 0, 1, 'L');
$pdf->Ln(1);

$total = 0;
$contador = 1;
$pdf->SetFont('Arial', '', 7);

while ($row = mysqli_fetch_assoc($productos)) {
    // Descripción del producto
    $pdf->SetFont('Arial', 'B', 8);
    $descripcion = utf8_decode($row['descripcion']);
    if (strlen($descripcion) > 35) {
        $descripcion = substr($descripcion, 0, 32) . '...';
    }
    $pdf->Cell(70, 3, $contador . '. ' . $descripcion, 0, 1, 'L');
    
    // Talla y Color
    $pdf->SetFont('Arial', '', 7);
    $detalle = '';
    if (!empty($row['talla'])) {
        $detalle .= 'Talla: ' . $row['talla'];
    }
    if (!empty($row['color'])) {
        if ($detalle) $detalle .= ' | ';
        $detalle .= 'Color: ' . utf8_decode($row['color']);
    }
    if ($detalle) {
        $pdf->Cell(70, 3, '   ' . $detalle, 0, 1, 'L');
    }
    
    // Cantidad x Precio = Subtotal
    $pdf->Cell(15, 3, '   ' . $row['cantidad'] . ' x', 0, 0, 'L');
    $pdf->Cell(25, 3, '$' . number_format($row['precio'], 2), 0, 0, 'L');
    $pdf->Cell(30, 3, '$' . number_format($row['subtotal'], 2), 0, 1, 'R');
    
    $total += $row['subtotal'];
    $contador++;
    $pdf->Ln(1);
}

// Totales
$pdf->Ln(2);
$pdf->Cell(70, 0, '', 'T', 1);
$pdf->Ln(2);

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(40, 4, 'Subtotal:', 0, 0, 'L');
$pdf->Cell(30, 4, '$' . number_format($total, 2), 0, 1, 'R');

// Descuento si existe
if ($datosVenta['descuento'] > 0) {
    $pdf->Cell(40, 4, 'Descuento:', 0, 0, 'L');
    $pdf->Cell(30, 4, '-$' . number_format($datosVenta['descuento'], 2), 0, 1, 'R');
}

// Total a pagar
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(40, 5, 'TOTAL A PAGAR:', 0, 0, 'L');
$pdf->Cell(30, 5, '$' . number_format($datosVenta['total'], 2), 0, 1, 'R');
$pdf->Ln(2);

// Pagado y vuelto
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(40, 4, 'Pagado:', 0, 0, 'L');
$pdf->Cell(30, 4, '$' . number_format($datosVenta['total_pagado'], 2), 0, 1, 'R');

$vuelto = $datosVenta['total_pagado'] - $datosVenta['total'];
if ($vuelto > 0) {
    $pdf->Cell(40, 4, 'Vuelto:', 0, 0, 'L');
    $pdf->Cell(30, 4, '$' . number_format($vuelto, 2), 0, 1, 'R');
}

// Mensaje de agradecimiento
$pdf->Ln(4);
$pdf->Cell(70, 0, '', 'T', 1);
$pdf->Ln(2);
$pdf->SetFont('Arial', 'I', 8);
$mensaje = isset($datos['mensaje_ticket']) ? $datos['mensaje_ticket'] : 'Gracias por su compra!';
$pdf->MultiCell(70, 4, utf8_decode($mensaje), 0, 'C');

// Determinar el modo de salida
$modo = isset($_GET['modo']) ? $_GET['modo'] : 'I';

if ($modo == 'guardar') {
    // Guardar el PDF en el servidor con timestamp para verificación de expiración
    $timestamp = time();
    $nombreArchivo = "comprobante_venta_" . $id . "_" . $timestamp . ".pdf";
    $rutaArchivo = __DIR__ . "/comprobantes/" . $nombreArchivo;
    
    // Limpiar buffer antes de guardar el PDF
    ob_clean();
    $pdf->Output('F', $rutaArchivo);
    
    // URL para acceder al PDF con validación de tiempo
    $urlAcceso = '/src/pdf/generar.php?archivo=' . $nombreArchivo;
    
    // Limpiar buffer y enviar JSON
    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array(
        'success' => true,
        'archivo' => $nombreArchivo,
        'url' => $urlAcceso,
        'fecha_expiracion' => date('d/m/Y', $timestamp + (15 * 24 * 60 * 60)),
        'dias_validos' => 15
    ));
} else {
    // Limpiar completamente el buffer antes de generar el PDF
    ob_end_clean();
    $pdf->Output("I", "ticket_venta_" . $id . ".pdf");
}
?>
