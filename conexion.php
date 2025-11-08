<?php
    // Cargar variables de entorno
    require_once __DIR__ . '/src/load_env.php';
    
    // Configuración de base de datos desde .env
    $host = env('DB_HOST', 'localhost');
    $user = env('DB_USER', 'root');
    $clave = env('DB_PASS', 'rootpassword');
    $bd = env('DB_NAME', 'sis_venta_ropa');
    
    $conexion = mysqli_connect($host,$user,$clave,$bd);
    if (mysqli_connect_errno()){
        echo "No se pudo conectar a la base de datos";
        exit();
    }
    mysqli_select_db($conexion,$bd) or die("No se encuentra la base de datos");
    
    // Configurar la codificación a UTF-8 (utf8mb4 para soportar emojis y caracteres especiales)
    mysqli_set_charset($conexion, "utf8mb4");
    mysqli_query($conexion, "SET NAMES 'utf8mb4' COLLATE 'utf8mb4_unicode_ci'");
    mysqli_query($conexion, "SET CHARACTER SET utf8mb4");
    mysqli_query($conexion, "SET CHARACTER_SET_CONNECTION=utf8mb4");
    mysqli_query($conexion, "SET CHARACTER_SET_RESULTS=utf8mb4");
    mysqli_query($conexion, "SET COLLATION_CONNECTION='utf8mb4_unicode_ci'");