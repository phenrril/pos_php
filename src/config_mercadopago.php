<?php
/**
 * Configuración de Mercado Pago
 * Lee las credenciales desde el archivo .env
 */

require_once __DIR__ . '/load_env.php';

// Modo de operación
$mp_mode = env('MP_MODE', 'desarrollo');

// Determinar si estamos en modo desarrollo
$es_desarrollo = ($mp_mode === 'desarrollo' || 
                  empty(env('MP_ACCESS_TOKEN')) || 
                  empty(env('MP_PUBLIC_KEY')));

// Configuración según el modo
if ($es_desarrollo) {
    // MODO DESARROLLO - Simulación sin credenciales reales
    define('MP_MODE', 'desarrollo');
    define('MP_ACCESS_TOKEN', env('MP_TEST_ACCESS_TOKEN', ''));
    define('MP_PUBLIC_KEY', env('MP_TEST_PUBLIC_KEY', ''));
    define('MP_ENABLED', false); // No hacer llamadas reales a la API
    define('MP_SIMULATE', true); // Simular respuestas
} else {
    // MODO PRODUCCIÓN - Usa credenciales reales
    define('MP_MODE', 'produccion');
    define('MP_ACCESS_TOKEN', env('MP_ACCESS_TOKEN'));
    define('MP_PUBLIC_KEY', env('MP_PUBLIC_KEY'));
    define('MP_ENABLED', true); // Hacer llamadas reales a la API
    define('MP_SIMULATE', false);
}

// Device ID del Point (si lo tienes)
define('MP_DEVICE_ID', env('MP_DEVICE_ID', ''));
define('MP_STORE_ID', env('MP_STORE_ID', ''));

// URLs de retorno
define('MP_SUCCESS_URL', env('MP_SUCCESS_URL', env('APP_URL', 'http://localhost') . '/src/mp_success.php'));
define('MP_FAILURE_URL', env('MP_FAILURE_URL', env('APP_URL', 'http://localhost') . '/src/mp_failure.php'));
define('MP_PENDING_URL', env('MP_PENDING_URL', env('APP_URL', 'http://localhost') . '/src/mp_pending.php'));

// Configuración del negocio
define('MP_NOMBRE_NEGOCIO', env('NOMBRE_NEGOCIO', 'Tienda de Ropa'));

// Webhook URL (para notificaciones de Mercado Pago)
define('MP_WEBHOOK_URL', env('APP_URL', 'http://localhost') . '/src/mp_webhook.php');

/**
 * Verifica si Mercado Pago está configurado
 */
function mp_esta_configurado() {
    return MP_ENABLED && !empty(MP_ACCESS_TOKEN) && !empty(MP_PUBLIC_KEY);
}

/**
 * Verifica si tiene Point configurado
 */
function mp_tiene_point() {
    return !empty(MP_DEVICE_ID);
}

/**
 * Obtiene el modo actual
 */
function mp_get_modo() {
    if (MP_ENABLED) {
        return mp_tiene_point() ? 'Point Device' : 'API Web';
    }
    return 'Simulación (Sin credenciales)';
}
?>


