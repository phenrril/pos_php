-- ============================================================
-- MIGRACIÓN DE BASE DE DATOS - SISTEMA DE PUNTO DE VENTA PARA TIENDA DE ROPA
-- Base de datos: sis_venta_ropa
-- Proyecto: Punto de Venta - Tienda de Ropa
-- ============================================================
-- Este script crea todas las tablas necesarias para el sistema de punto de venta
-- Incluye: usuarios, clientes, productos (ropa), ventas, categorías, etc.
-- ============================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS `sis_venta_ropa` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `sis_venta_ropa`;

-- ============================================================
-- TABLA: usuario
-- Descripción: Almacena los usuarios del sistema (vendedores, administradores)
-- ============================================================
CREATE TABLE IF NOT EXISTS `usuario` (
  `idusuario` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(100) NOT NULL,
  `usuario` VARCHAR(50) NOT NULL,
  `clave` VARCHAR(255) NOT NULL,
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`idusuario`),
  UNIQUE KEY `correo` (`correo`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: cliente
-- Descripción: Almacena la información de los clientes de la tienda
-- ============================================================
CREATE TABLE IF NOT EXISTS `cliente` (
  `idcliente` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(20) NOT NULL,
  `direccion` VARCHAR(200) NOT NULL,
  `dni` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  `usuario_id` INT(11) NOT NULL,
  `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idcliente`),
  KEY `fk_cliente_usuario` (`usuario_id`),
  CONSTRAINT `fk_cliente_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: categoria_producto
-- Descripción: Categorías de productos de ropa
-- ============================================================
CREATE TABLE IF NOT EXISTS `categoria_producto` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(50) NOT NULL,
  `descripcion` VARCHAR(200) DEFAULT NULL,
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: producto
-- Descripción: Almacena los productos (prendas de ropa) disponibles en la tienda
-- ============================================================
CREATE TABLE IF NOT EXISTS `producto` (
  `codproducto` INT(11) NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(50) NOT NULL,
  `descripcion` VARCHAR(200) NOT NULL,
  `marca` VARCHAR(100) DEFAULT NULL,
  `categoria_id` INT(11) DEFAULT NULL,
  `talla` VARCHAR(10) DEFAULT NULL COMMENT 'Talla: XS, S, M, L, XL, XXL, etc.',
  `color` VARCHAR(50) DEFAULT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  `precio_compra` DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Precio de compra/costo',
  `existencia` INT(11) NOT NULL DEFAULT 0,
  `stock_minimo` INT(11) DEFAULT 5 COMMENT 'Stock mínimo para alertas',
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  `usuario_id` INT(11) NOT NULL,
  `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`codproducto`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `fk_producto_usuario` (`usuario_id`),
  KEY `fk_producto_categoria` (`categoria_id`),
  CONSTRAINT `fk_producto_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`idusuario`),
  CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categoria_producto` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: ventas
-- Descripción: Almacena las ventas realizadas
-- ============================================================
CREATE TABLE IF NOT EXISTS `ventas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` INT(11) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `descuento` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `total_pagado` DECIMAL(10,2) NOT NULL,
  `id_usuario` INT(11) NOT NULL,
  `fecha` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `id_metodo` INT(11) NOT NULL DEFAULT 1 COMMENT '1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia, 5=QR/MercadoPago',
  `estado` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Activa, 0=Anulada',
  PRIMARY KEY (`id`),
  KEY `fk_ventas_cliente` (`id_cliente`),
  KEY `fk_ventas_usuario` (`id_usuario`),
  KEY `idx_fecha` (`fecha`),
  CONSTRAINT `fk_ventas_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`idcliente`),
  CONSTRAINT `fk_ventas_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: detalle_venta
-- Descripción: Almacena el detalle de cada venta (productos vendidos)
-- ============================================================
CREATE TABLE IF NOT EXISTS `detalle_venta` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_producto` INT(11) NOT NULL,
  `id_venta` INT(11) NOT NULL,
  `cantidad` INT(11) NOT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_detalle_producto` (`id_producto`),
  KEY `fk_detalle_venta` (`id_venta`),
  CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`codproducto`),
  CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: detalle_temp
-- Descripción: Tabla temporal para el carrito de compras durante una venta
-- ============================================================
CREATE TABLE IF NOT EXISTS `detalle_temp` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` INT(11) NOT NULL,
  `id_producto` INT(11) NOT NULL,
  `cantidad` INT(11) NOT NULL,
  `precio_venta` DECIMAL(10,2) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_temp_usuario` (`id_usuario`),
  KEY `fk_temp_producto` (`id_producto`),
  CONSTRAINT `fk_temp_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`idusuario`),
  CONSTRAINT `fk_temp_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`codproducto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: ingresos
-- Descripción: Almacena todos los ingresos del negocio (ventas y otros)
-- ============================================================
CREATE TABLE IF NOT EXISTS `ingresos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `ingresos` DECIMAL(10,2) NOT NULL,
  `descripcion` VARCHAR(255) DEFAULT NULL,
  `fecha` DATE NOT NULL,
  `id_venta` INT(11) DEFAULT NULL,
  `id_cliente` INT(11) DEFAULT NULL,
  `id_metodo` INT(11) NOT NULL DEFAULT 1 COMMENT '1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia, 5=QR/MercadoPago',
  PRIMARY KEY (`id`),
  KEY `fk_ingresos_venta` (`id_venta`),
  KEY `fk_ingresos_cliente` (`id_cliente`),
  KEY `idx_fecha_ingreso` (`fecha`),
  CONSTRAINT `fk_ingresos_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ingresos_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`idcliente`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: egresos
-- Descripción: Almacena todos los egresos del negocio (gastos, compras, pagos, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS `egresos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `egresos` DECIMAL(10,2) NOT NULL,
  `descripcion` VARCHAR(255) DEFAULT NULL,
  `fecha` DATE NOT NULL,
  `id_metodo` INT(11) NOT NULL DEFAULT 1 COMMENT '1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia, 5=QR/MercadoPago',
  PRIMARY KEY (`id`),
  KEY `idx_fecha_egreso` (`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: permisos
-- Descripción: Almacena los diferentes permisos disponibles en el sistema
-- ============================================================
CREATE TABLE IF NOT EXISTS `permisos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: detalle_permisos
-- Descripción: Relaciona usuarios con sus permisos asignados
-- ============================================================
CREATE TABLE IF NOT EXISTS `detalle_permisos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` INT(11) NOT NULL,
  `id_permiso` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_detalle_permisos_usuario` (`id_usuario`),
  KEY `fk_detalle_permisos_permiso` (`id_permiso`),
  CONSTRAINT `fk_detalle_permisos_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`idusuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_detalle_permisos_permiso` FOREIGN KEY (`id_permiso`) REFERENCES `permisos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: configuracion
-- Descripción: Almacena la configuración general de la empresa/negocio
-- ============================================================
CREATE TABLE IF NOT EXISTS `configuracion` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(20) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `direccion` VARCHAR(200) NOT NULL,
  `mensaje_ticket` TEXT COMMENT 'Mensaje que aparece en el ticket de venta',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: descuento
-- Descripción: Almacena información temporal de descuentos aplicados durante una venta
-- ============================================================
CREATE TABLE IF NOT EXISTS `descuento` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` INT(11) NOT NULL,
  `porcentaje` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `fk_descuento_usuario` (`id_usuario`),
  CONSTRAINT `fk_descuento_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- INSERCIÓN DE DATOS INICIALES
-- ============================================================

-- Insertar usuario administrador por defecto
-- Usuario: admin
-- Contraseña: admin (MD5: 21232f297a57a5a743894a0e4a801fc3)
INSERT INTO `usuario` (`idusuario`, `nombre`, `correo`, `usuario`, `clave`, `estado`) VALUES
(1, 'Administrador', 'admin@tiendaropa.com', 'admin', '21232f297a57a5a743894a0e4a801fc3', 1);

-- Insertar configuración inicial de la empresa
INSERT INTO `configuracion` (`id`, `nombre`, `telefono`, `email`, `direccion`, `mensaje_ticket`) VALUES
(1, 'Tienda de Ropa', '0000000000', 'contacto@tiendaropa.com', 'Dirección de la tienda', 'Gracias por su compra. Vuelva pronto!');

-- Insertar categorías de productos
INSERT INTO `categoria_producto` (`nombre`, `descripcion`, `estado`) VALUES
('Camisas', 'Camisas para hombre y mujer', 1),
('Pantalones', 'Pantalones y jeans', 1),
('Vestidos', 'Vestidos casuales y elegantes', 1),
('Remeras', 'Remeras y camisetas', 1),
('Buzos', 'Buzos y sudaderas', 1),
('Camperas', 'Camperas y chaquetas', 1),
('Calzado', 'Zapatos y zapatillas', 1),
('Accesorios', 'Cinturones, gorros, bufandas', 1);

-- Insertar permisos básicos del sistema
INSERT INTO `permisos` (`nombre`) VALUES
('configuracion'),
('clientes'),
('productos'),
('nueva_venta'),
('ventas'),
('usuarios'),
('estadisticas'),
('reporte'),
('categorias');

-- Asignar todos los permisos al usuario administrador
INSERT INTO `detalle_permisos` (`id_usuario`, `id_permiso`)
SELECT 1, id FROM `permisos`;

-- Insertar algunos clientes de ejemplo
INSERT INTO `cliente` (`nombre`, `telefono`, `direccion`, `dni`, `email`, `usuario_id`) VALUES
('Cliente General', '0000000000', 'Sin dirección', '00000000', 'general@cliente.com', 1),
('Juan Pérez', '1234567890', 'Calle Falsa 123', '12345678', 'juan@mail.com', 1);

-- Insertar productos de ejemplo
INSERT INTO `producto` (`codigo`, `descripcion`, `marca`, `categoria_id`, `talla`, `color`, `precio`, `precio_compra`, `existencia`, `usuario_id`) VALUES
('CAM001', 'Camisa Clásica Blanca', 'Generic', 1, 'M', 'Blanco', 2500.00, 1200.00, 10, 1),
('CAM002', 'Camisa Clásica Azul', 'Generic', 1, 'M', 'Azul', 2500.00, 1200.00, 8, 1),
('PANT001', 'Jean Azul Clásico', 'Levi''s', 2, '32', 'Azul', 4500.00, 2500.00, 15, 1),
('REM001', 'Remera Lisa Negra', 'Nike', 4, 'L', 'Negro', 1800.00, 800.00, 20, 1),
('VEST001', 'Vestido Floreado', 'Zara', 3, 'S', 'Varios', 6000.00, 3000.00, 5, 1);

-- ============================================================
-- FIN DE LA MIGRACIÓN
-- ============================================================

-- Notas:
-- 1. El usuario administrador por defecto es: admin / admin
-- 2. Se recomienda cambiar la contraseña inmediatamente después de la primera instalación
-- 3. La base de datos usa codificación UTF-8 para soportar caracteres especiales
-- 4. La tabla detalle_temp es temporal y se limpia al finalizar cada venta
-- 5. Los métodos de pago están codificados: 1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia, 5=QR/MercadoPago
-- 6. El sistema incluye clientes y productos de ejemplo para pruebas

