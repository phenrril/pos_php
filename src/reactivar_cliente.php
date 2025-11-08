<?php
// Prevenir cualquier output antes de los headers
ob_start();

session_start();
require("../conexion.php");
$id_user = $_SESSION['idUser'];
$permiso = "clientes";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    ob_end_clean();
    header("Location: permisos.php");
    exit();
}
if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    $query_undelete = mysqli_query($conexion, "UPDATE cliente SET estado = 1 WHERE idcliente = $id");
    mysqli_close($conexion);
    ob_end_clean();
    header("Location: clientes.php");
    exit();
} else {
    ob_end_clean();
    header("Location: clientes.php");
    exit();
}