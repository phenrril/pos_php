<?php
/**
 * Cargador simple de variables de entorno desde archivo .env
 * No requiere dependencias externas
 */

function loadEnv($path = '../.env') {
    if (!file_exists($path)) {
        return false;
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // Ignorar comentarios
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parsear línea KEY=VALUE
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            
            // Remover comillas si existen
            $value = trim($value, '"\'');
            
            // Expandir variables ${VAR}
            $value = preg_replace_callback('/\$\{([A-Z_]+)\}/', function($matches) {
                return getenv($matches[1]) ?: '';
            }, $value);
            
            // Establecer variable de entorno
            if (!getenv($name)) {
                putenv("$name=$value");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
    
    return true;
}

// Cargar el .env automáticamente
loadEnv(__DIR__ . '/../.env');

// Función helper para obtener variables de entorno
function env($key, $default = null) {
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    
    // Convertir valores booleanos
    switch (strtolower($value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'null':
        case '(null)':
            return null;
    }
    
    return $value;
}
