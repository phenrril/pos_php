# Sistema de Gestión para Óptica - Documentación de Base de Datos

## 📋 Descripción del Proyecto

Este es un sistema de gestión integral para una óptica llamado **"Óptica Ojito de Sol"**. El sistema permite gestionar clientes, productos, ventas, graduaciones de lentes, historia clínica, ingresos, egresos y más.

## 🗄️ Estructura de la Base de Datos

La base de datos `sis_venta` contiene **15 tablas principales** organizadas de la siguiente manera:

### 1. Gestión de Usuarios y Permisos
- **usuario**: Almacena los usuarios del sistema
- **permisos**: Define los permisos disponibles
- **detalle_permisos**: Relaciona usuarios con sus permisos

### 2. Gestión de Clientes
- **cliente**: Información de clientes (nombre, DNI, obra social, médico, etc.)
- **historia_clinica**: Historial de graduaciones y armazones de cada cliente

### 3. Gestión de Productos
- **producto**: Catálogo de productos (armazones, cristales, accesorios)

### 4. Gestión de Ventas
- **ventas**: Registro de ventas realizadas
- **detalle_venta**: Productos vendidos en cada venta
- **detalle_temp**: Carrito temporal durante el proceso de venta
- **graduaciones**: Graduaciones de lentes de cada venta
- **graduaciones_temp**: Graduaciones temporales antes de confirmar venta

### 5. Gestión Financiera
- **ingresos**: Registro de todos los ingresos
- **egresos**: Registro de todos los egresos
- **postpagos**: Control de pagos pendientes

### 6. Configuración
- **configuracion**: Datos de la empresa/negocio
- **descuento**: Descuentos aplicados temporalmente

## 🚀 Cómo Usar la Migración

### Opción 1: Línea de Comandos (MySQL/MariaDB)

```bash
# Opción A: Ejecutar directamente
mysql -u root -p < migration.sql

# Opción B: Desde el cliente MySQL
mysql -u root -p
source migration.sql
```

### Opción 2: phpMyAdmin

1. Abre phpMyAdmin en tu navegador
2. Haz clic en la pestaña "Importar"
3. Selecciona el archivo `migration.sql`
4. Haz clic en "Continuar"

### Opción 3: Docker (según tu docker-compose.yml)

```bash
# Copiar el archivo SQL al contenedor
docker cp migration.sql <nombre_contenedor_mysql>:/migration.sql

# Ejecutar el script
docker exec -i <nombre_contenedor_mysql> mysql -u root -prootpassword < migration.sql
```

## 🔐 Credenciales Iniciales

Después de ejecutar la migración, podrás acceder con:

- **Usuario**: `admin`
- **Contraseña**: `admin`

⚠️ **IMPORTANTE**: Cambia la contraseña inmediatamente después del primer inicio de sesión.

## 📊 Detalles de las Tablas Principales

### Tabla: cliente
Almacena información completa del cliente:
- Datos personales (nombre, teléfono, dirección)
- DNI para identificación
- Obra social
- Médico tratante
- Número de Historia Clínica (HC)

### Tabla: producto
Gestiona el inventario:
- Código de barras
- Descripción y marca
- Precio de venta y precio bruto (costo)
- Stock (existencia)
- Estado (activo/inactivo)

### Tabla: ventas
Registra cada venta:
- Cliente asociado
- Total de la venta
- Monto abonado y resto pendiente
- Descuento por obra social
- Método de pago (1=Efectivo, 2=T.Crédito, 3=T.Débito, 4=Transferencia)
- Fecha de la venta

### Tabla: graduaciones
Almacena las medidas de graduación de lentes:
- **Ojo Derecho Lejos (OD-L)**: 3 campos de medición
- **Ojo Izquierdo Lejos (OI-L)**: 3 campos de medición
- **Ojo Derecho Cerca (OD-C)**: 3 campos de medición
- **Ojo Izquierdo Cerca (OI-C)**: 3 campos de medición
- **ADD**: Adición para lectura
- **Observaciones**: Notas adicionales

### Tabla: historia_clinica
Mantiene un historial completo de:
- Todas las graduaciones previas del cliente
- Armazones utilizados
- Precios pagados
- Observaciones por fecha

## 🔄 Flujo de Trabajo del Sistema

1. **Registro de Cliente**: Se crea/selecciona un cliente
2. **Nueva Venta**:
   - Se agregan productos al carrito (`detalle_temp`)
   - Se ingresan graduaciones (`graduaciones_temp`)
   - Se aplican descuentos
   - Se especifica obra social
3. **Confirmación de Venta**:
   - Se crea el registro en `ventas`
   - Se transfieren productos a `detalle_venta`
   - Se registran graduaciones en `graduaciones`
   - Se actualiza inventario en `producto`
   - Se crea registro en `postpagos` si hay saldo pendiente
   - Se registra el ingreso en `ingresos`
4. **Post-Pagos**: Se permite abonar el saldo pendiente posteriormente
5. **Historia Clínica**: Automáticamente se actualiza con cada venta

## 📦 Métodos de Pago

El sistema soporta 4 métodos de pago:
- **1**: Efectivo
- **2**: Tarjeta de Crédito
- **3**: Tarjeta de Débito
- **4**: Transferencia

## 🔧 Permisos del Sistema

El sistema incluye los siguientes módulos con permisos:
- `configuracion`: Configuración general del negocio
- `clientes`: Gestión de clientes
- `productos`: Gestión de productos
- `nueva_venta`: Realizar nuevas ventas
- `ventas`: Ver historial de ventas
- `usuarios`: Administración de usuarios
- `estadisticas`: Ver estadísticas y gráficos
- `reporte`: Generar reportes de ventas
- `calendario`: Ver calendario de ventas e ingresos/egresos
- `idcristal`: Gestionar IDs de cristales, post-pagos y anulaciones

## 📈 Reportes Disponibles

El sistema genera reportes de:
- Ventas por período
- Ingresos y egresos
- Ganancia bruta y neta
- Productos más vendidos
- Productos con stock mínimo
- Estado de cuentas por cobrar

## 🛠️ Mantenimiento de Base de Datos

### Limpiar Tablas Temporales

Si necesitas limpiar las tablas temporales:

```sql
TRUNCATE TABLE detalle_temp;
TRUNCATE TABLE graduaciones_temp;
TRUNCATE TABLE descuento;
```

### Backup de Base de Datos

```bash
# Crear backup
mysqldump -u root -p sis_venta > backup_sis_venta_$(date +%Y%m%d).sql

# Restaurar backup
mysql -u root -p sis_venta < backup_sis_venta_20231020.sql
```

## 📝 Notas Importantes

1. Las tablas con sufijo `_temp` son temporales y se limpian al finalizar cada operación
2. El campo `estado` en varias tablas permite borrado lógico (0=inactivo, 1=activo)
3. Las contraseñas se almacenan con hash MD5 (considerar actualizar a bcrypt en producción)
4. Las relaciones entre tablas están protegidas con llaves foráneas y `ON DELETE CASCADE` donde corresponde
5. Los precios se almacenan como DECIMAL(10,2) para precisión

## 🔒 Seguridad

Recomendaciones de seguridad:
- Cambiar la contraseña del usuario admin inmediatamente
- Usar conexiones seguras a la base de datos
- Considerar encriptación de datos sensibles
- Implementar backups automáticos regulares
- Actualizar el método de hash de contraseñas de MD5 a bcrypt/argon2

## 📞 Soporte

Para consultas o problemas con la base de datos, revisar los archivos PHP en el directorio `src/` para entender la lógica de negocio implementada.

---

**Versión de Base de Datos**: 1.0  
**Última Actualización**: Octubre 2024  
**Motor**: MySQL/MariaDB  
**Charset**: UTF-8  
**Collation**: utf8_general_ci

