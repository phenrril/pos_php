-- ============================================================
-- CONSULTAS ÚTILES - SISTEMA DE ÓPTICA
-- ============================================================
-- Este archivo contiene consultas SQL útiles para operaciones
-- comunes, reportes y mantenimiento de la base de datos
-- ============================================================

USE sis_venta;

-- ============================================================
-- CONSULTAS DE USUARIOS Y PERMISOS
-- ============================================================

-- Listar todos los usuarios activos con sus permisos
SELECT 
    u.idusuario,
    u.nombre,
    u.correo,
    u.usuario,
    GROUP_CONCAT(p.nombre SEPARATOR ', ') AS permisos
FROM usuario u
LEFT JOIN detalle_permisos dp ON u.idusuario = dp.id_usuario
LEFT JOIN permisos p ON dp.id_permiso = p.id
WHERE u.estado = 1
GROUP BY u.idusuario;

-- Crear un nuevo usuario con todos los permisos
-- (Cambiar los valores según necesidad)
INSERT INTO usuario (nombre, correo, usuario, clave, estado) 
VALUES ('Nombre Usuario', 'email@ejemplo.com', 'username', MD5('password'), 1);

-- Asignar todos los permisos al último usuario creado
INSERT INTO detalle_permisos (id_usuario, id_permiso)
SELECT LAST_INSERT_ID(), id FROM permisos;

-- ============================================================
-- CONSULTAS DE CLIENTES
-- ============================================================

-- Listar clientes activos con su cantidad de compras
SELECT 
    c.idcliente,
    c.nombre,
    c.telefono,
    c.dni,
    c.obrasocial,
    COUNT(v.id) AS total_compras,
    SUM(v.total) AS monto_total_comprado
FROM cliente c
LEFT JOIN ventas v ON c.idcliente = v.id_cliente
WHERE c.estado = 1
GROUP BY c.idcliente
ORDER BY total_compras DESC;

-- Buscar cliente por DNI o nombre (búsqueda parcial)
SELECT * FROM cliente 
WHERE (dni LIKE '%12345%' OR nombre LIKE '%Juan%') 
AND estado = 1;

-- Clientes con deuda pendiente
SELECT 
    c.nombre,
    c.telefono,
    v.id AS id_venta,
    v.fecha,
    v.total,
    v.abona,
    v.resto AS deuda_pendiente
FROM cliente c
INNER JOIN ventas v ON c.idcliente = v.id_cliente
WHERE v.resto > 0
ORDER BY v.resto DESC;

-- Historia clínica completa de un cliente por DNI
SELECT 
    hc.fecha,
    CONCAT(hc.od_l_1, ' | ', hc.od_l_2, ' | ', hc.od_l_3) AS ojo_derecho_lejos,
    CONCAT(hc.od_c_1, ' | ', hc.od_c_2, ' | ', hc.od_c_3) AS ojo_derecho_cerca,
    CONCAT(hc.oi_l_1, ' | ', hc.oi_l_2, ' | ', hc.oi_l_3) AS ojo_izquierdo_lejos,
    CONCAT(hc.oi_c_1, ' | ', hc.oi_c_2, ' | ', hc.oi_c_3) AS ojo_izquierdo_cerca,
    hc.addg,
    hc.armazon,
    hc.precio,
    hc.observaciones
FROM historia_clinica hc
WHERE hc.dni = '12345678'
ORDER BY hc.fecha DESC;

-- ============================================================
-- CONSULTAS DE PRODUCTOS
-- ============================================================

-- Productos con stock bajo (menos de 10 unidades)
SELECT 
    codproducto,
    codigo,
    descripcion,
    marca,
    precio,
    existencia,
    (precio - precio_bruto) AS ganancia_unitaria
FROM producto
WHERE existencia <= 10 AND estado = 1
ORDER BY existencia ASC;

-- Productos más vendidos (TOP 10)
SELECT 
    p.codproducto,
    p.codigo,
    p.descripcion,
    p.marca,
    p.precio,
    SUM(dv.cantidad) AS total_vendido,
    SUM(dv.cantidad * dv.precio) AS ingresos_totales
FROM producto p
INNER JOIN detalle_venta dv ON p.codproducto = dv.id_producto
GROUP BY p.codproducto
ORDER BY total_vendido DESC
LIMIT 10;

-- Actualizar stock de un producto
UPDATE producto 
SET existencia = existencia + 50 
WHERE codigo = 'COD123';

-- Actualizar precio por marca con porcentaje
-- Ejemplo: aumentar 15% todos los productos de marca "Ray-Ban"
UPDATE producto 
SET precio = precio * 1.15 
WHERE marca = 'Ray-Ban' AND estado = 1;

-- ============================================================
-- CONSULTAS DE VENTAS
-- ============================================================

-- Resumen de ventas del día
SELECT 
    v.id,
    c.nombre AS cliente,
    u.nombre AS vendedor,
    v.total,
    v.abona,
    v.resto,
    v.fecha,
    CASE v.id_metodo
        WHEN 1 THEN 'Efectivo'
        WHEN 2 THEN 'T.Crédito'
        WHEN 3 THEN 'T.Débito'
        WHEN 4 THEN 'Transferencia'
    END AS metodo_pago
FROM ventas v
INNER JOIN cliente c ON v.id_cliente = c.idcliente
INNER JOIN usuario u ON v.id_usuario = u.idusuario
WHERE DATE(v.fecha) = CURDATE()
ORDER BY v.id DESC;

-- Detalle completo de una venta específica
SELECT 
    v.id AS venta_id,
    v.fecha,
    c.nombre AS cliente,
    c.telefono,
    c.obrasocial,
    u.nombre AS vendedor,
    p.descripcion AS producto,
    dv.cantidad,
    dv.precio,
    (dv.cantidad * dv.precio) AS subtotal,
    v.total,
    v.abona,
    v.resto
FROM ventas v
INNER JOIN cliente c ON v.id_cliente = c.idcliente
INNER JOIN usuario u ON v.id_usuario = u.idusuario
INNER JOIN detalle_venta dv ON v.id = dv.id_venta
INNER JOIN producto p ON dv.id_producto = p.codproducto
WHERE v.id = 1;

-- Graduaciones de una venta
SELECT 
    v.id AS venta_id,
    c.nombre AS cliente,
    g.od_l_1, g.od_l_2, g.od_l_3,
    g.oi_l_1, g.oi_l_2, g.oi_l_3,
    g.od_c_1, g.od_c_2, g.od_c_3,
    g.oi_c_1, g.oi_c_2, g.oi_c_3,
    g.addg,
    g.obs
FROM ventas v
INNER JOIN cliente c ON v.id_cliente = c.idcliente
INNER JOIN graduaciones g ON v.id = g.id_venta
WHERE v.id = 1;

-- Ventas por rango de fechas
SELECT 
    DATE(v.fecha) AS fecha,
    COUNT(v.id) AS cantidad_ventas,
    SUM(v.total) AS total_vendido,
    SUM(v.abona) AS total_cobrado,
    SUM(v.resto) AS total_pendiente
FROM ventas v
WHERE v.fecha BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY DATE(v.fecha)
ORDER BY fecha DESC;

-- Ventas por vendedor en un período
SELECT 
    u.nombre AS vendedor,
    COUNT(v.id) AS cantidad_ventas,
    SUM(v.total) AS total_vendido,
    AVG(v.total) AS promedio_venta
FROM ventas v
INNER JOIN usuario u ON v.id_usuario = u.idusuario
WHERE v.fecha BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY u.idusuario
ORDER BY total_vendido DESC;

-- ============================================================
-- CONSULTAS FINANCIERAS
-- ============================================================

-- Resumen financiero por período
SELECT 
    'Ingresos' AS tipo,
    SUM(ingresos) AS monto,
    COUNT(*) AS cantidad
FROM ingresos
WHERE fecha BETWEEN '2024-01-01' AND '2024-12-31'
UNION ALL
SELECT 
    'Egresos' AS tipo,
    SUM(ABS(egresos)) AS monto,
    COUNT(*) AS cantidad
FROM egresos
WHERE fecha BETWEEN '2024-01-01' AND '2024-12-31';

-- Balance general por mes
SELECT 
    DATE_FORMAT(fecha, '%Y-%m') AS mes,
    SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE 0 END) AS ingresos,
    SUM(CASE WHEN tipo = 'egreso' THEN monto ELSE 0 END) AS egresos,
    SUM(CASE WHEN tipo = 'ingreso' THEN monto ELSE -monto END) AS balance
FROM (
    SELECT fecha, ingresos AS monto, 'ingreso' AS tipo FROM ingresos
    UNION ALL
    SELECT fecha, ABS(egresos) AS monto, 'egreso' AS tipo FROM egresos
) AS movimientos
WHERE fecha BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY DATE_FORMAT(fecha, '%Y-%m')
ORDER BY mes DESC;

-- Ganancia bruta y neta por período
SELECT 
    SUM(dv.cantidad * dv.precio) AS venta_neta,
    SUM(dv.cantidad * p.precio_bruto) AS costo_total,
    SUM(dv.cantidad * (dv.precio - p.precio_bruto)) AS ganancia_bruta,
    (SUM(dv.cantidad * (dv.precio - p.precio_bruto)) / SUM(dv.cantidad * dv.precio) * 100) AS margen_porcentaje
FROM detalle_venta dv
INNER JOIN producto p ON dv.id_producto = p.codproducto
INNER JOIN ventas v ON dv.id_venta = v.id
WHERE v.fecha BETWEEN '2024-01-01' AND '2024-12-31';

-- Ingresos por método de pago
SELECT 
    CASE i.id_metodo
        WHEN 1 THEN 'Efectivo'
        WHEN 2 THEN 'T.Crédito'
        WHEN 3 THEN 'T.Débito'
        WHEN 4 THEN 'Transferencia'
    END AS metodo_pago,
    COUNT(*) AS cantidad_transacciones,
    SUM(i.ingresos) AS total_ingresado
FROM ingresos i
WHERE i.fecha BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY i.id_metodo
ORDER BY total_ingresado DESC;

-- Egresos por categoría
SELECT 
    e.descripcion,
    COUNT(*) AS cantidad,
    SUM(ABS(e.egresos)) AS total
FROM egresos e
WHERE e.fecha BETWEEN '2024-01-01' AND '2024-12-31'
GROUP BY e.descripcion
ORDER BY total DESC;

-- ============================================================
-- CONSULTAS DE ANÁLISIS Y ESTADÍSTICAS
-- ============================================================

-- Clientes que más compran (TOP 10)
SELECT 
    c.nombre,
    c.telefono,
    COUNT(v.id) AS total_compras,
    SUM(v.total) AS monto_total,
    AVG(v.total) AS ticket_promedio,
    MAX(v.fecha) AS ultima_compra
FROM cliente c
INNER JOIN ventas v ON c.idcliente = v.id_cliente
GROUP BY c.idcliente
ORDER BY monto_total DESC
LIMIT 10;

-- Productos que nunca se han vendido
SELECT 
    p.codproducto,
    p.codigo,
    p.descripcion,
    p.marca,
    p.precio,
    p.existencia
FROM producto p
LEFT JOIN detalle_venta dv ON p.codproducto = dv.id_producto
WHERE dv.id IS NULL AND p.estado = 1;

-- Tendencia de ventas por día de la semana
SELECT 
    DAYNAME(fecha) AS dia_semana,
    COUNT(*) AS cantidad_ventas,
    AVG(total) AS promedio_venta,
    SUM(total) AS total_vendido
FROM ventas
WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 3 MONTH)
GROUP BY DAYNAME(fecha), DAYOFWEEK(fecha)
ORDER BY DAYOFWEEK(fecha);

-- Análisis de descuentos aplicados
SELECT 
    DATE_FORMAT(v.fecha, '%Y-%m') AS mes,
    COUNT(*) AS ventas_con_descuento,
    SUM(dv.precio_original - dv.precio) AS total_descontado,
    AVG((dv.precio_original - dv.precio) / dv.precio_original * 100) AS porcentaje_promedio
FROM ventas v
INNER JOIN detalle_venta dv ON v.id = dv.id_venta
WHERE dv.precio < dv.precio_original
GROUP BY DATE_FORMAT(v.fecha, '%Y-%m')
ORDER BY mes DESC;

-- ============================================================
-- CONSULTAS DE MANTENIMIENTO
-- ============================================================

-- Limpiar tablas temporales de un usuario específico
DELETE FROM detalle_temp WHERE id_usuario = 1;
DELETE FROM graduaciones_temp WHERE id_usuario = 1;
DELETE FROM descuento WHERE id_usuario = 1;

-- Limpiar todas las tablas temporales (CUIDADO!)
TRUNCATE TABLE detalle_temp;
TRUNCATE TABLE graduaciones_temp;
TRUNCATE TABLE descuento;

-- Verificar integridad de stock
SELECT 
    p.codproducto,
    p.descripcion,
    p.existencia AS stock_actual,
    COALESCE(SUM(dv.cantidad), 0) AS total_vendido
FROM producto p
LEFT JOIN detalle_venta dv ON p.codproducto = dv.id_producto
GROUP BY p.codproducto
HAVING stock_actual < 0;

-- Encontrar ventas sin graduaciones
SELECT 
    v.id,
    v.fecha,
    c.nombre AS cliente
FROM ventas v
INNER JOIN cliente c ON v.id_cliente = c.idcliente
LEFT JOIN graduaciones g ON v.id = g.id_venta
WHERE g.id IS NULL;

-- Verificar consistencia de post-pagos
SELECT 
    v.id AS venta_id,
    v.resto AS resto_ventas,
    pp.resto AS resto_postpagos,
    (v.resto - pp.resto) AS diferencia
FROM ventas v
LEFT JOIN postpagos pp ON v.id = pp.id_venta
WHERE ABS(v.resto - pp.resto) > 0.01;

-- ============================================================
-- VISTAS ÚTILES
-- ============================================================

-- Vista de ventas completas
CREATE OR REPLACE VIEW vista_ventas_completas AS
SELECT 
    v.id,
    v.fecha,
    c.nombre AS cliente,
    c.telefono,
    u.nombre AS vendedor,
    v.total,
    v.abona,
    v.resto,
    CASE v.id_metodo
        WHEN 1 THEN 'Efectivo'
        WHEN 2 THEN 'T.Crédito'
        WHEN 3 THEN 'T.Débito'
        WHEN 4 THEN 'Transferencia'
    END AS metodo_pago
FROM ventas v
INNER JOIN cliente c ON v.id_cliente = c.idcliente
INNER JOIN usuario u ON v.id_usuario = u.idusuario;

-- Usar la vista
SELECT * FROM vista_ventas_completas WHERE fecha >= CURDATE() - INTERVAL 7 DAY;

-- Vista de productos con información de inventario
CREATE OR REPLACE VIEW vista_inventario AS
SELECT 
    p.codproducto,
    p.codigo,
    p.descripcion,
    p.marca,
    p.precio,
    p.precio_bruto,
    (p.precio - p.precio_bruto) AS ganancia_unitaria,
    p.existencia,
    CASE 
        WHEN p.existencia = 0 THEN 'Sin stock'
        WHEN p.existencia <= 10 THEN 'Stock bajo'
        WHEN p.existencia <= 50 THEN 'Stock medio'
        ELSE 'Stock alto'
    END AS estado_stock
FROM producto p
WHERE p.estado = 1;

-- ============================================================
-- PROCEDIMIENTOS ALMACENADOS ÚTILES
-- ============================================================

-- Procedimiento para actualizar historia clínica desde ventas
DELIMITER //
CREATE PROCEDURE actualizar_historia_clinica()
BEGIN
    INSERT INTO historia_clinica (dni, fecha, od_l_1, od_l_2, od_l_3, oi_l_1, oi_l_2, oi_l_3,
                                  od_c_1, od_c_2, od_c_3, oi_c_1, oi_c_2, oi_c_3, addg, 
                                  armazon, precio, observaciones)
    SELECT 
        c.dni,
        v.fecha,
        g.od_l_1, g.od_l_2, g.od_l_3,
        g.oi_l_1, g.oi_l_2, g.oi_l_3,
        g.od_c_1, g.od_c_2, g.od_c_3,
        g.oi_c_1, g.oi_c_2, g.oi_c_3,
        g.addg,
        p.descripcion,
        v.total,
        g.obs
    FROM ventas v
    INNER JOIN cliente c ON v.id_cliente = c.idcliente
    INNER JOIN graduaciones g ON v.id = g.id_venta
    INNER JOIN detalle_venta dv ON v.id = dv.id_venta
    INNER JOIN producto p ON dv.id_producto = p.codproducto
    WHERE c.dni IS NOT NULL 
    AND NOT EXISTS (
        SELECT 1 FROM historia_clinica hc 
        WHERE hc.dni = c.dni AND hc.fecha = v.fecha
    );
END //
DELIMITER ;

-- ============================================================
-- FIN DE CONSULTAS ÚTILES
-- ============================================================

