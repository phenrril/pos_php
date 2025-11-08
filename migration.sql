-- ============================================================
-- MIGRACIÓN DE BASE DE DATOS - SISTEMA DE ÓPTICA
-- Base de datos: sis_venta
-- Proyecto: Óptica Ojito de Sol
-- ============================================================
-- Este script crea todas las tablas necesarias para el sistema de gestión de óptica
-- Incluye: usuarios, clientes, productos, ventas, graduaciones, historia clínica, etc.
-- ============================================================

-- Crear la base de datos si no existe
CREATE DATABASE IF NOT EXISTS `sis_venta` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `sis_venta`;

-- ============================================================
-- TABLA: usuario
-- Descripción: Almacena los usuarios del sistema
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
-- Descripción: Almacena la información de los clientes de la óptica
-- ============================================================
CREATE TABLE IF NOT EXISTS `cliente` (
  `idcliente` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `telefono` VARCHAR(20) NOT NULL,
  `direccion` VARCHAR(200) NOT NULL,
  `dni` VARCHAR(20) DEFAULT NULL,
  `obrasocial` VARCHAR(100) DEFAULT NULL,
  `medico` VARCHAR(100) DEFAULT NULL,
  `HC` VARCHAR(50) DEFAULT NULL COMMENT 'Historia Clínica',
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  `usuario_id` INT(11) NOT NULL,
  PRIMARY KEY (`idcliente`),
  KEY `fk_cliente_usuario` (`usuario_id`),
  CONSTRAINT `fk_cliente_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: producto
-- Descripción: Almacena los productos disponibles en la óptica
-- ============================================================
CREATE TABLE IF NOT EXISTS `producto` (
  `codproducto` INT(11) NOT NULL AUTO_INCREMENT,
  `codigo` VARCHAR(50) NOT NULL,
  `descripcion` VARCHAR(200) NOT NULL,
  `marca` VARCHAR(100) DEFAULT NULL,
  `precio` DECIMAL(10,2) NOT NULL,
  `precio_bruto` DECIMAL(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Precio de costo',
  `existencia` INT(11) NOT NULL DEFAULT 0,
  `estado` TINYINT(1) NOT NULL DEFAULT 1,
  `usuario_id` INT(11) NOT NULL,
  PRIMARY KEY (`codproducto`),
  UNIQUE KEY `codigo` (`codigo`),
  KEY `fk_producto_usuario` (`usuario_id`),
  CONSTRAINT `fk_producto_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: ventas
-- Descripción: Almacena las ventas realizadas
-- ============================================================
CREATE TABLE IF NOT EXISTS `ventas` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_cliente` INT(11) NOT NULL,
  `total` DECIMAL(10,2) NOT NULL,
  `id_usuario` INT(11) NOT NULL,
  `abona` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `resto` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `obrasocial` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `fecha` DATE NOT NULL,
  `id_metodo` INT(11) NOT NULL DEFAULT 1 COMMENT '1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia',
  PRIMARY KEY (`id`),
  KEY `fk_ventas_cliente` (`id_cliente`),
  KEY `fk_ventas_usuario` (`id_usuario`),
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
  `precio_original` DECIMAL(10,2) NOT NULL,
  `abona` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `resto` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `obrasocial` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `idcristal` INT(11) DEFAULT NULL COMMENT 'ID de cristal para seguimiento',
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
-- TABLA: graduaciones
-- Descripción: Almacena las graduaciones de lentes de cada venta
-- ============================================================
CREATE TABLE IF NOT EXISTS `graduaciones` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `od_l_1` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Derecho Lejos - Campo 1',
  `od_l_2` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Derecho Lejos - Campo 2',
  `od_l_3` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Derecho Lejos - Campo 3',
  `oi_l_1` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Izquierdo Lejos - Campo 1',
  `oi_l_2` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Izquierdo Lejos - Campo 2',
  `oi_l_3` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Izquierdo Lejos - Campo 3',
  `od_c_1` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Derecho Cerca - Campo 1',
  `od_c_2` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Derecho Cerca - Campo 2',
  `od_c_3` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Derecho Cerca - Campo 3',
  `oi_c_1` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Izquierdo Cerca - Campo 1',
  `oi_c_2` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Izquierdo Cerca - Campo 2',
  `oi_c_3` VARCHAR(20) DEFAULT '0' COMMENT 'Ojo Izquierdo Cerca - Campo 3',
  `addg` VARCHAR(20) DEFAULT '0' COMMENT 'Adición',
  `obs` TEXT COMMENT 'Observaciones',
  `id_venta` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_graduaciones_venta` (`id_venta`),
  CONSTRAINT `fk_graduaciones_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: graduaciones_temp
-- Descripción: Tabla temporal para almacenar graduaciones antes de confirmar la venta
-- ============================================================
CREATE TABLE IF NOT EXISTS `graduaciones_temp` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `od_l_1` VARCHAR(20) DEFAULT '0',
  `od_l_2` VARCHAR(20) DEFAULT '0',
  `od_l_3` VARCHAR(20) DEFAULT '0',
  `oi_l_1` VARCHAR(20) DEFAULT '0',
  `oi_l_2` VARCHAR(20) DEFAULT '0',
  `oi_l_3` VARCHAR(20) DEFAULT '0',
  `od_c_1` VARCHAR(20) DEFAULT '0',
  `od_c_2` VARCHAR(20) DEFAULT '0',
  `od_c_3` VARCHAR(20) DEFAULT '0',
  `oi_c_1` VARCHAR(20) DEFAULT '0',
  `oi_c_2` VARCHAR(20) DEFAULT '0',
  `oi_c_3` VARCHAR(20) DEFAULT '0',
  `addg` VARCHAR(20) DEFAULT '0',
  `obs` TEXT,
  `id_usuario` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_graduaciones_temp_usuario` (`id_usuario`),
  CONSTRAINT `fk_graduaciones_temp_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`idusuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: historia_clinica
-- Descripción: Almacena el historial de graduaciones y armazones de los clientes
-- ============================================================
CREATE TABLE IF NOT EXISTS `historia_clinica` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `dni` VARCHAR(20) NOT NULL,
  `fecha` DATE NOT NULL,
  `od_l_1` VARCHAR(20) DEFAULT '0',
  `od_l_2` VARCHAR(20) DEFAULT '0',
  `od_l_3` VARCHAR(20) DEFAULT '0',
  `oi_l_1` VARCHAR(20) DEFAULT '0',
  `oi_l_2` VARCHAR(20) DEFAULT '0',
  `oi_l_3` VARCHAR(20) DEFAULT '0',
  `od_c_1` VARCHAR(20) DEFAULT '0',
  `od_c_2` VARCHAR(20) DEFAULT '0',
  `od_c_3` VARCHAR(20) DEFAULT '0',
  `oi_c_1` VARCHAR(20) DEFAULT '0',
  `oi_c_2` VARCHAR(20) DEFAULT '0',
  `oi_c_3` VARCHAR(20) DEFAULT '0',
  `addg` VARCHAR(20) DEFAULT '0',
  `armazon` VARCHAR(100) DEFAULT NULL,
  `precio` DECIMAL(10,2) DEFAULT NULL,
  `observaciones` TEXT,
  PRIMARY KEY (`id`),
  KEY `idx_dni` (`dni`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: postpagos
-- Descripción: Almacena información de pagos pendientes y post pagos de ventas
-- ============================================================
CREATE TABLE IF NOT EXISTS `postpagos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `id_venta` INT(11) NOT NULL,
  `abona` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `resto` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `precio` DECIMAL(10,2) NOT NULL,
  `precio_original` DECIMAL(10,2) NOT NULL,
  `id_cliente` INT(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_postpagos_venta` (`id_venta`),
  KEY `fk_postpagos_cliente` (`id_cliente`),
  CONSTRAINT `fk_postpagos_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_postpagos_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`idcliente`)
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
  `id_metodo` INT(11) NOT NULL DEFAULT 1 COMMENT '1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia',
  PRIMARY KEY (`id`),
  KEY `fk_ingresos_venta` (`id_venta`),
  KEY `fk_ingresos_cliente` (`id_cliente`),
  KEY `idx_fecha_ingreso` (`fecha`),
  CONSTRAINT `fk_ingresos_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_ingresos_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`idcliente`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- ============================================================
-- TABLA: egresos
-- Descripción: Almacena todos los egresos del negocio (gastos, pagos a proveedores, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS `egresos` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `egresos` DECIMAL(10,2) NOT NULL,
  `descripcion` VARCHAR(255) DEFAULT NULL,
  `fecha` DATE NOT NULL,
  `id_cliente` INT(11) DEFAULT NULL,
  `id_metodo` INT(11) NOT NULL DEFAULT 1 COMMENT '1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia',
  PRIMARY KEY (`id`),
  KEY `idx_fecha_egreso` (`fecha`),
  KEY `fk_egresos_cliente` (`id_cliente`),
  CONSTRAINT `fk_egresos_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`idcliente`) ON DELETE SET NULL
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
(1, 'Administrador', 'admin@optica.com', 'admin', '21232f297a57a5a743894a0e4a801fc3', 1);

-- Insertar configuración inicial de la empresa
INSERT INTO `configuracion` (`id`, `nombre`, `telefono`, `email`, `direccion`) VALUES
(1, 'Óptica Ojito de Sol', '0000000000', 'contacto@optica.com', 'Dirección de la óptica');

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
('calendario'),
('idcristal');

-- Asignar todos los permisos al usuario administrador
INSERT INTO `detalle_permisos` (`id_usuario`, `id_permiso`)
SELECT 1, id FROM `permisos`;

-- ============================================================
-- FIN DE LA MIGRACIÓN
-- ============================================================

-- Notas:
-- 1. El usuario administrador por defecto es: admin / admin
-- 2. Se recomienda cambiar la contraseña inmediatamente después de la primera instalación
-- 3. La base de datos usa codificación UTF-8 para soportar caracteres especiales
-- 4. Las tablas *_temp son tablas temporales que se limpian al finalizar cada operación
-- 5. Los métodos de pago están codificados: 1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia

