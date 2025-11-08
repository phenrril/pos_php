# 🚀 Guía de Instalación - Sistema de Punto de Venta para Tienda de Ropa

## 📋 Requisitos Previos

Antes de comenzar, asegúrate de tener instalado:

- **PHP** 7.4 o superior
- **MySQL** 5.7+ o **MariaDB** 10.3+
- **Apache** o **Nginx** (servidor web)
- **phpMyAdmin** (opcional, pero recomendado)
- **Docker** y **Docker Compose** (si prefieres usar contenedores)

## 🐳 Instalación con Docker (Recomendado)

El proyecto incluye un archivo `docker-compose.yml` configurado.

### Paso 1: Levantar los contenedores

```bash
# Desde la raíz del proyecto
docker-compose up -d
```

### Paso 2: Crear la base de datos

```bash
# Copiar el archivo de migración al contenedor
docker cp migration_ropa.sql mysql_container:/migration_ropa.sql

# Ejecutar la migración
docker exec -i mysql_container mysql -u root -prootpassword < migration_ropa.sql
```

O bien, ejecutar directamente:

```bash
docker exec -i mysql_container mysql -u root -prootpassword sis_venta_ropa < migration_ropa.sql
```

### Paso 3: Verificar la instalación

```bash
# Acceder al contenedor MySQL
docker exec -it mysql_container mysql -u root -prootpassword

# Dentro de MySQL
USE sis_venta_ropa;
SHOW TABLES;
SELECT COUNT(*) FROM usuario;
```

Deberías ver las tablas creadas y 1 usuario (admin).

## 💻 Instalación Manual

### Paso 1: Configurar la base de datos

#### Opción A: Usando línea de comandos

```bash
# Acceder a MySQL
mysql -u root -p

# Dentro de MySQL, ejecutar la migración
source /ruta/completa/a/migration_ropa.sql
```

#### Opción B: Usando phpMyAdmin

1. Abre phpMyAdmin en tu navegador: `http://localhost/phpmyadmin`
2. Inicia sesión con tus credenciales
3. Ve a la pestaña "Importar"
4. Selecciona el archivo `migration_ropa.sql`
5. Click en "Continuar"

### Paso 2: Configurar el archivo de conexión

Edita el archivo `conexion.php` con tus credenciales:

```php
<?php
$host = "localhost";
$user = "root";
$clave = "tu_contraseña";
$bd = "sis_venta_ropa";

$conexion = mysqli_connect($host, $user, $clave, $bd);
if (mysqli_connect_errno()) {
    echo "No se pudo conectar a la base de datos";
    exit();
}
mysqli_select_db($conexion, $bd) or die("No se encuentra la base de datos");
mysqli_set_charset($conexion, "utf8");
?>
```

### Paso 3: Configurar el servidor web

#### Apache

Asegúrate de que tu `DocumentRoot` apunte a la carpeta del proyecto o crea un Virtual Host:

```apache
<VirtualHost *:80>
    ServerName tiendaropa.local
    DocumentRoot "/ruta/a/venta"
    
    <Directory "/ruta/a/venta">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

#### Nginx

Configuración básica:

```nginx
server {
    listen 80;
    server_name tiendaropa.local;
    root /ruta/a/venta;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### Paso 4: Verificar permisos

```bash
# En Linux/Mac
chmod -R 755 /ruta/a/venta
chown -R www-data:www-data /ruta/a/venta

# O el usuario de tu servidor web
chown -R apache:apache /ruta/a/venta
```

## ✅ Verificación de la Instalación

### 1. Verificar tablas creadas

```sql
USE sis_venta_ropa;

-- Debe mostrar las tablas del sistema
SHOW TABLES;

-- Resultado esperado incluye:
-- cliente
-- configuracion
-- descuento
-- detalle_permisos
-- detalle_temp
-- detalle_venta
-- egresos
-- ingresos
-- permisos
-- producto
-- categoria_producto
-- usuario
-- ventas
```

### 2. Verificar datos iniciales

```sql
-- Usuario administrador
SELECT * FROM usuario;
-- Debe existir usuario 'admin'

-- Configuración inicial
SELECT * FROM configuracion;
-- Debe existir 1 registro

-- Categorías de productos
SELECT * FROM categoria_producto;
-- Debe mostrar 8 categorías (Camisas, Pantalones, Vestidos, etc.)

-- Permisos del sistema
SELECT * FROM permisos;
-- Debe mostrar los permisos del sistema

-- Permisos del admin
SELECT u.nombre, p.nombre as permiso 
FROM usuario u
INNER JOIN detalle_permisos dp ON u.idusuario = dp.id_usuario
INNER JOIN permisos p ON dp.id_permiso = p.id
WHERE u.idusuario = 1;
-- El admin debe tener todos los permisos
```

### 3. Probar conexión web

1. Abre tu navegador
2. Ve a `http://localhost` o `http://localhost:puerto` (según tu configuración)
3. Deberías ver la página de login
4. Ingresa:
   - **Usuario**: `admin`
   - **Contraseña**: `admin`

## 🔧 Solución de Problemas

### Error: "No se pudo conectar a la base de datos"

**Causa**: Credenciales incorrectas o MySQL no está corriendo

**Solución**:
```bash
# Verificar que MySQL está corriendo
sudo service mysql status

# O con Docker
docker ps | grep mysql

# Verificar credenciales en conexion.php
```

### Error: "No se encuentra la base de datos"

**Causa**: La base de datos no fue creada correctamente

**Solución**:
```sql
-- Crear manualmente
CREATE DATABASE IF NOT EXISTS sis_venta_ropa CHARACTER SET utf8 COLLATE utf8_general_ci;

-- Luego ejecutar migration_ropa.sql
USE sis_venta_ropa;
source migration_ropa.sql;
```

### Error: Permission denied al acceder a archivos

**Causa**: Permisos incorrectos de archivo

**Solución**:
```bash
# Linux/Mac
sudo chmod -R 755 /ruta/a/venta
sudo chown -R www-data:www-data /ruta/a/venta

# Verificar permisos
ls -la /ruta/a/venta
```

### Error: Headers already sent

**Causa**: Espacios o BOM al inicio de archivos PHP

**Solución**:
- Asegúrate de que no haya espacios antes de `<?php`
- Guarda los archivos con codificación UTF-8 sin BOM

### Error: mysqli functions not found

**Causa**: Extensión mysqli no está habilitada

**Solución**:
```bash
# Ubuntu/Debian
sudo apt-get install php-mysqli
sudo service apache2 restart

# O editar php.ini y descomentar:
extension=mysqli
```

## 🔐 Seguridad Post-Instalación

### 1. Cambiar contraseña del administrador

```sql
-- Generar nuevo hash MD5 (cambiar 'nueva_contraseña' por tu contraseña)
UPDATE usuario 
SET clave = MD5('nueva_contraseña') 
WHERE usuario = 'admin';
```

### 2. Actualizar configuración de la empresa

```sql
UPDATE configuracion SET
    nombre = 'Mi Tienda de Ropa',
    telefono = 'tu_telefono',
    email = 'tu_email@ejemplo.com',
    direccion = 'tu_direccion',
    mensaje_ticket = 'Gracias por su compra. Vuelva pronto!'
WHERE id = 1;
```

### 3. Configurar backup automático

```bash
# Crear script de backup (backup.sh)
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u root -p"tu_password" sis_venta_ropa > backup_$DATE.sql
# Mantener solo los últimos 7 días
find . -name "backup_*.sql" -mtime +7 -delete

# Hacer ejecutable
chmod +x backup.sh

# Agregar a crontab para ejecutar diariamente a las 2 AM
crontab -e
# Agregar: 0 2 * * * /ruta/a/backup.sh
```

### 4. Configurar SSL (Recomendado para producción)

```bash
# Con Let's Encrypt
sudo apt-get install certbot python3-certbot-apache
sudo certbot --apache -d tudominio.com
```

## 📊 Datos de Prueba

El sistema incluye algunos datos de ejemplo:

- 2 clientes de prueba
- 5 productos de ejemplo con diferentes categorías
- 8 categorías de productos

Puedes eliminarlos o agregar más:

```sql
-- Insertar cliente de prueba
INSERT INTO cliente (nombre, telefono, direccion, dni, email, usuario_id)
VALUES ('María García', '1234567890', 'Av. Principal 456', '23456789', 'maria@mail.com', 1);

-- Insertar producto de prueba
INSERT INTO producto (codigo, descripcion, marca, categoria_id, talla, color, precio, precio_compra, existencia, usuario_id)
VALUES ('CAMP001', 'Campera de Cuero', 'Zara', 6, 'M', 'Negro', 12000.00, 6000.00, 5, 1);

-- Verificar
SELECT * FROM cliente;
SELECT * FROM producto;
```

## 🆘 Soporte y Recursos

### Archivos de Documentación Incluidos

1. **README.md**: Descripción general del sistema
2. **INSTALACION.md**: Este archivo - Guía de instalación
3. **migration_ropa.sql**: Script completo de base de datos

### Logs útiles para debugging

```bash
# Ver logs de Apache
tail -f /var/log/apache2/error.log

# Ver logs de PHP
tail -f /var/log/php/error.log

# Ver logs de MySQL
tail -f /var/log/mysql/error.log

# Con Docker
docker logs -f mysql_container
```

## ✨ Próximos Pasos

Después de la instalación exitosa:

1. ✅ Cambiar contraseña del administrador
2. ✅ Configurar datos de la empresa
3. ✅ Crear usuarios adicionales con sus permisos
4. ✅ Revisar y personalizar categorías de productos
5. ✅ Cargar productos al sistema
6. ✅ Registrar clientes
7. ✅ Comenzar a realizar ventas
8. ✅ Configurar backups automáticos

## 🎉 ¡Listo!

Tu sistema de punto de venta para tienda de ropa está instalado y listo para usar.

### Funcionalidades Disponibles:

- 🛒 **Punto de Venta**: Sistema rápido para realizar ventas
- 👥 **Gestión de Clientes**: Registro y seguimiento de clientes
- 👕 **Gestión de Productos**: Control de inventario con tallas y colores
- 📊 **Reportes**: Estadísticas y reportes de ventas
- 💰 **Control Financiero**: Ingresos, egresos y ganancias
- 👤 **Usuarios**: Sistema multiusuario con permisos

---

**Versión**: 2.0  
**Fecha**: Octubre 2024  
**Compatibilidad**: PHP 7.4+, MySQL 5.7+, MariaDB 10.3+

