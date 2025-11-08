# 🛍️ Sistema de Punto de Venta para Tienda de Ropa

> Sistema completo de punto de venta (POS) desarrollado en PHP con MySQL para gestión de tienda de ropa

## 📖 Índice de Documentación

### 🚀 Instalación y Configuración
- **[INSTALACION.md](INSTALACION.md)** - Guía completa de instalación paso a paso
  - Instalación con Docker
  - Instalación manual
  - Configuración del servidor
  - Verificación de la instalación
  - Solución de problemas

### 📊 Base de Datos
- **[migration_ropa.sql](migration_ropa.sql)** - Script SQL para crear toda la base de datos
  - Crea todas las tablas necesarias con sus relaciones
  - Inserta datos iniciales (usuario admin, permisos, configuración, categorías de ropa)
  - Incluye productos y clientes de ejemplo para pruebas

## 🎯 Características Principales

### Punto de Venta (POS)
- ✅ Interfaz rápida e intuitiva para ventas
- ✅ Búsqueda de productos por código de barras
- ✅ Carrito de compras en tiempo real
- ✅ Múltiples métodos de pago
- ✅ Descuentos configurables
- ✅ Generación de tickets/comprobantes PDF
- ✅ Cálculo automático de totales

### Gestión de Clientes
- ✅ Registro completo de clientes
- ✅ Datos de contacto (teléfono, email, dirección)
- ✅ DNI para identificación
- ✅ Historial de compras
- ✅ Seguimiento de ventas por cliente

### Gestión de Productos
- ✅ Catálogo de productos de ropa
- ✅ Control de stock en tiempo real
- ✅ Categorías (Camisas, Pantalones, Vestidos, etc.)
- ✅ Tallas (XS, S, M, L, XL, XXL, etc.)
- ✅ Colores
- ✅ Marcas
- ✅ Precios de venta y compra
- ✅ Códigos de barras
- ✅ Actualización masiva por marca
- ✅ Alertas de stock bajo

### Gestión Financiera
- ✅ Control de ingresos
- ✅ Control de egresos
- ✅ Reportes de ganancia bruta y neta
- ✅ Balance por período
- ✅ Análisis por método de pago
- ✅ Estadísticas de ventas

### Sistema de Usuarios
- ✅ Múltiples usuarios (vendedores, administradores)
- ✅ Sistema de permisos granular
- ✅ Roles personalizables
- ✅ Auditoría por usuario

### Reportes y Estadísticas
- ✅ Productos más vendidos
- ✅ Clientes frecuentes
- ✅ Ventas por período
- ✅ Productos con stock bajo
- ✅ Gráficos estadísticos
- ✅ Análisis de ventas por vendedor

## 🗄️ Estructura de Base de Datos

### Tablas Principales

1. **usuario** - Usuarios del sistema (vendedores, administradores)
2. **cliente** - Clientes de la tienda
3. **categoria_producto** - Categorías de ropa
4. **producto** - Catálogo de productos con tallas, colores y categorías
5. **ventas** - Registro de ventas realizadas
6. **detalle_venta** - Productos de cada venta
7. **ingresos** - Registro de ingresos
8. **egresos** - Registro de egresos
9. **permisos** - Permisos del sistema
10. **detalle_permisos** - Relación usuario-permisos
11. **configuracion** - Configuración de la empresa
12. **detalle_temp** - Carrito temporal
13. **descuento** - Descuentos temporales

## 🔐 Credenciales Iniciales

Después de instalar la base de datos:

- **Usuario**: `admin`
- **Contraseña**: `admin`

⚠️ **IMPORTANTE**: Cambia estas credenciales inmediatamente después del primer inicio de sesión.

## 🚀 Inicio Rápido

### Con Docker

```bash
# 1. Levantar contenedores
docker-compose up -d

# 2. Ejecutar migración
docker exec -i mysql_container mysql -u root -prootpassword < migration_ropa.sql

# 3. Acceder al sistema
# Abre tu navegador en http://localhost
```

### Manual

```bash
# 1. Crear base de datos
mysql -u root -p < migration_ropa.sql

# 2. Configurar conexion.php
# Edita el archivo con tus credenciales

# 3. Configurar servidor web (Apache/Nginx)
# Apunta el DocumentRoot a la carpeta del proyecto

# 4. Acceder al sistema
# Abre tu navegador en http://localhost
```

Para instrucciones detalladas, consulta [INSTALACION.md](INSTALACION.md)

## 📁 Estructura del Proyecto

```
venta/
├── assets/              # Recursos estáticos
│   ├── css/            # Estilos
│   ├── js/             # JavaScript
│   └── img/            # Imágenes
├── src/                # Código fuente PHP
│   ├── includes/       # Headers y footers
│   ├── pdf/           # Generación de PDFs
│   ├── clientes.php   # Gestión de clientes
│   ├── productos.php  # Gestión de productos
│   ├── ventas.php     # Punto de venta
│   └── ...            # Otros módulos
├── conexion.php        # Conexión a la base de datos
├── index.php           # Login
├── docker-compose.yml  # Configuración Docker
├── migration_ropa.sql  # Script de migración
└── *.md               # Documentación
```

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 5.7+ / MariaDB 10.3+
- **Frontend**: 
  - HTML5, CSS3, JavaScript
  - Bootstrap 4
  - jQuery 3.6
  - DataTables
  - Chart.js
  - SweetAlert2
- **PDF**: FPDF
- **Contenedores**: Docker & Docker Compose

## 📊 Funcionalidades por Módulo

### Módulo de Punto de Venta
- Búsqueda rápida de productos
- Agregar productos al carrito
- Selección de cliente
- Aplicación de descuentos
- Selección de método de pago
- Generación de comprobante/ticket
- Anulación de ventas

### Módulo de Clientes
- CRUD completo de clientes
- Búsqueda por nombre o DNI
- Activación/desactivación
- Historial de compras

### Módulo de Productos
- CRUD completo de productos
- Búsqueda por código o descripción
- Gestión de categorías
- Gestión de tallas y colores
- Actualización de precios por marca
- Control de stock
- Alertas de inventario

### Módulo de Reportes
- Ventas por período
- Ingresos y egresos
- Ganancia bruta y neta
- Productos más vendidos
- Stock bajo
- Análisis por vendedor

### Módulo Administrativo
- Gestión de usuarios
- Asignación de permisos
- Configuración de empresa
- Gestión de categorías

## 🔒 Seguridad

- ✅ Sistema de autenticación
- ✅ Control de permisos por módulo
- ✅ Contraseñas hasheadas (MD5)*
- ✅ Sesiones PHP
- ✅ Validación de entrada
- ⚠️ *Se recomienda actualizar a bcrypt en producción

## 📈 Categorías de Productos

El sistema incluye las siguientes categorías por defecto:

1. **Camisas** - Camisas para hombre y mujer
2. **Pantalones** - Pantalones y jeans
3. **Vestidos** - Vestidos casuales y elegantes
4. **Remeras** - Remeras y camisetas
5. **Buzos** - Buzos y sudaderas
6. **Camperas** - Camperas y chaquetas
7. **Calzado** - Zapatos y zapatillas
8. **Accesorios** - Cinturones, gorros, bufandas

## 🔧 Mantenimiento

### Backup de Base de Datos

```bash
# Crear backup
mysqldump -u root -p sis_venta_ropa > backup_$(date +%Y%m%d).sql

# Restaurar backup
mysql -u root -p sis_venta_ropa < backup_20241020.sql
```

### Limpiar Tablas Temporales

```sql
TRUNCATE TABLE detalle_temp;
TRUNCATE TABLE descuento;
```

### Actualizar Precios

```sql
-- Aumentar 10% todos los productos de una marca
UPDATE producto 
SET precio = precio * 1.10 
WHERE marca = 'Nike' AND estado = 1;
```

## 📞 Permisos del Sistema

El sistema incluye los siguientes permisos:

- `configuracion` - Configuración general
- `clientes` - Gestión de clientes
- `productos` - Gestión de productos  
- `nueva_venta` - Realizar ventas (Punto de Venta)
- `ventas` - Ver historial de ventas
- `usuarios` - Administrar usuarios
- `estadisticas` - Ver estadísticas
- `reporte` - Generar reportes
- `categorias` - Gestionar categorías de productos

## 🆘 Soporte

### Solución de Problemas

Ver sección "Solución de Problemas" en [INSTALACION.md](INSTALACION.md)

## 📝 Notas Importantes

1. ⚠️ Cambiar credenciales por defecto después de instalación
2. ⚠️ Configurar backups automáticos en producción
3. ⚠️ Considerar actualizar el sistema de hash de contraseñas
4. ⚠️ Implementar SSL/HTTPS en producción
5. ℹ️ Las tablas `_temp` son temporales y se limpian automáticamente
6. ℹ️ El sistema usa borrado lógico (campo `estado`)
7. ℹ️ Métodos de pago: 1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia

## 🎉 Características Destacadas

### Punto de Venta Rápido
Sistema optimizado para ventas rápidas con búsqueda instantánea de productos y cálculo automático de totales.

### Control de Stock Inteligente
Alertas automáticas cuando los productos están por agotarse y descuento automático del inventario al realizar ventas.

### Gestión Completa de Ropa
Sistema especializado para ropa con soporte para tallas, colores, categorías y marcas.

### Reportes Financieros Detallados
Control completo de ingresos y egresos con cálculo automático de ganancias brutas y netas.

### Comprobantes Profesionales
Generación automática de comprobantes/tickets en PDF para cada venta.

## 📄 Licencia

Este proyecto es un sistema de gestión privado. Consulta con el propietario para términos de uso.

---

**Versión**: 2.0 (Adaptado para Tienda de Ropa)
**Última Actualización**: Octubre 2024  
**Stack**: PHP + MySQL + Bootstrap + jQuery

---

## 🚀 ¡Comienza Ahora!

1. Lee la [Guía de Instalación](INSTALACION.md)
2. Ejecuta el script [migration_ropa.sql](migration_ropa.sql)
3. Accede con las credenciales por defecto
4. ¡Empieza a gestionar tu tienda de ropa!

**¿Tienes dudas?** Consulta la documentación completa en los archivos incluidos.
