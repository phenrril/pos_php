<?php
// Configurar UTF-8 para JSON
header('Content-Type: application/json; charset=utf-8');
ini_set('default_charset', 'utf-8');

global $conexion;
require_once "../conexion.php";
session_start();

if (!$conexion) {
    die(json_encode(['error' => 'Conexión fallida: ' . mysqli_connect_error()], JSON_UNESCAPED_UNICODE));
}

if (!isset($_SESSION['idUser'])) {
    echo json_encode(['error' => 'Usuario no autenticado'], JSON_UNESCAPED_UNICODE);
    die();
}

$id = $_SESSION['idUser'];
if (isset($_GET['q'])) {
    $datos = array();
    $nombre = $_GET['q'];
    $cliente = mysqli_query($conexion, "SELECT * FROM cliente WHERE nombre LIKE '%$nombre%' AND estado = 1");
    if (!$cliente) {
        echo json_encode(['error' => 'Error en la consulta de clientes: ' . mysqli_error($conexion)]);
        die();
    }
    while ($row = mysqli_fetch_assoc($cliente)) {
        $data = [
            'id' => $row['idcliente'],
            'label' => $row['nombre'],
            'direccion' => $row['direccion'],
            'telefono' => $row['telefono'],
            'obrasocial' => $row['obrasocial']
        ];
        array_push($datos, $data);
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    die();

} else if (isset($_GET['pro'])) {
    $datos = array();
    $nombre = $_GET['pro'];
    $producto = mysqli_query($conexion, "SELECT * FROM producto WHERE codigo LIKE '%$nombre%' AND estado = 1 AND existencia > 0 OR descripcion LIKE '%$nombre%' AND estado = 1 AND existencia > 0");
    if (!$producto) {
        echo json_encode(['error' => 'Error en la consulta de productos: ' . mysqli_error($conexion)], JSON_UNESCAPED_UNICODE);
        die();
    }
    while ($row = mysqli_fetch_assoc($producto)) {
        $data = [
            'id' => $row['codproducto'],
            'label' => $row['codigo'] . ' - ' . $row['descripcion'],
            'value' => $row['descripcion'],
            'precio' => $row['precio'],
            'existencia' => $row['existencia']
        ];
        array_push($datos, $data);
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    die();

} else if (isset($_GET['detalle'])) {
    $datos = array();
    $detalle = mysqli_query($conexion, "SELECT d.*, p.codproducto, p.descripcion FROM detalle_temp d INNER JOIN producto p ON d.id_producto = p.codproducto WHERE d.id_usuario = $id");
    if (!$detalle) {
        echo json_encode(['error' => 'Error en la consulta de detalles: ' . mysqli_error($conexion)], JSON_UNESCAPED_UNICODE);
        die();
    }
    while ($row = mysqli_fetch_assoc($detalle)) {
        $data = [
            'id' => $row['id'],
            'descripcion' => $row['descripcion'],
            'cantidad' => $row['cantidad'],
            'precio_venta' => $row['precio_venta'],
            'sub_total' => $row['precio_venta'] * $row['cantidad']
        ];
        array_push($datos, $data);
    }
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    die();
}
?>
