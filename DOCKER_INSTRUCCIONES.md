# 🐳 Instrucciones Docker - Sistema de Punto de Venta

## 📋 Requisitos Previos

Asegúrate de tener instalado:
- **Docker Desktop** (para Windows/Mac) o **Docker Engine** (para Linux)
- **Docker Compose** (generalmente viene incluido con Docker Desktop)

### Verificar instalación:
```bash
docker --version
docker-compose --version
```

## 🚀 Levantar el Sistema

### 1. Iniciar todos los servicios

Desde la carpeta raíz del proyecto, ejecuta:

```bash
docker-compose up -d
```

Esto levantará:
- ✅ **MySQL 5.7** con la base de datos `sis_venta_ropa` (Puerto 3306)
- ✅ **PHP 7.4 + Apache** con el sistema web (Puerto 80)
- ✅ **phpMyAdmin** para administrar la BD (Puerto 8080)
- ✅ **Migración automática** de la base de datos

### 2. Verificar que los contenedores estén corriendo

```bash
docker-compose ps
```

Deberías ver 3 contenedores en estado "Up":
- `tienda_ropa_db`
- `tienda_ropa_web`
- `tienda_ropa_phpmyadmin`

### 3. Acceder al sistema

Una vez levantados los servicios, abre tu navegador:

- **Sistema Web**: http://localhost
- **phpMyAdmin**: http://localhost:8080

**Credenciales de acceso al sistema:**
- Usuario: `admin`
- Contraseña: `admin`

**Credenciales de phpMyAdmin:**
- Servidor: `mysql`
- Usuario: `root`
- Contraseña: `rootpassword`

## 📊 Verificar la Base de Datos

### Opción 1: Usando phpMyAdmin
1. Ve a http://localhost:8080
2. Ingresa con las credenciales de arriba
3. Verifica que exista la base de datos `sis_venta_ropa`
4. Revisa que las tablas estén creadas

### Opción 2: Usando comandos Docker
```bash
# Acceder al contenedor MySQL
docker exec -it tienda_ropa_db mysql -u root -prootpassword

# Dentro de MySQL
USE sis_venta_ropa;
SHOW TABLES;
SELECT COUNT(*) FROM usuario;
SELECT COUNT(*) FROM producto;
SELECT COUNT(*) FROM categoria_producto;
exit;
```

## 🛑 Detener el Sistema

### Detener sin eliminar datos:
```bash
docker-compose stop
```

### Detener y eliminar contenedores (mantiene los datos en el volumen):
```bash
docker-compose down
```

### Detener y eliminar TODO (incluyendo datos):
```bash
docker-compose down -v
```

⚠️ **CUIDADO**: El comando `-v` eliminará todos los datos de la base de datos.

## 🔄 Reiniciar el Sistema

### Reiniciar todos los servicios:
```bash
docker-compose restart
```

### Reiniciar un servicio específico:
```bash
docker-compose restart web
docker-compose restart mysql
```

## 📝 Ver Logs

### Ver logs de todos los servicios:
```bash
docker-compose logs -f
```

### Ver logs de un servicio específico:
```bash
docker-compose logs -f web
docker-compose logs -f mysql
docker-compose logs -f phpmyadmin
```

## 🔧 Comandos Útiles

### Reconstruir los contenedores (después de cambios en Dockerfile):
```bash
docker-compose up -d --build
```

### Ver el estado de los contenedores:
```bash
docker-compose ps
```

### Acceder a la terminal de un contenedor:
```bash
# Acceder al contenedor web
docker exec -it tienda_ropa_web bash

# Acceder al contenedor MySQL
docker exec -it tienda_ropa_db bash
```

### Ejecutar comandos MySQL directamente:
```bash
docker exec -i tienda_ropa_db mysql -u root -prootpassword sis_venta_ropa -e "SELECT * FROM usuario;"
```

## 🔄 Actualizar el Proyecto

Si haces cambios en el código PHP:
1. Los cambios se reflejan automáticamente (el volumen está montado)
2. Solo recarga el navegador

Si haces cambios en el Dockerfile o docker-compose.yml:
```bash
docker-compose down
docker-compose up -d --build
```

## 📦 Backup y Restore

### Hacer backup de la base de datos:
```bash
docker exec tienda_ropa_db mysqldump -u root -prootpassword sis_venta_ropa > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Restaurar un backup:
```bash
docker exec -i tienda_ropa_db mysql -u root -prootpassword sis_venta_ropa < backup_20241020_120000.sql
```

## 🐛 Solución de Problemas

### Error: "Port already allocated"
**Problema**: El puerto 80 o 3306 ya está en uso

**Solución**: Cambia los puertos en `docker-compose.yml`:
```yaml
ports:
  - "8000:80"  # Para web
  - "3307:3306"  # Para MySQL
```

### Error: "Cannot connect to MySQL"
**Problema**: MySQL aún no está listo

**Solución**: Espera unos segundos más o verifica:
```bash
docker-compose logs mysql
```

### Error: "Database not found"
**Problema**: La migración no se ejecutó

**Solución**: Recrea el volumen:
```bash
docker-compose down -v
docker-compose up -d
```

### Error: "Permission denied"
**Problema**: Permisos incorrectos en archivos

**Solución**: Desde dentro del contenedor:
```bash
docker exec -it tienda_ropa_web chown -R www-data:www-data /var/www/html
```

## 📁 Estructura de Servicios

```
┌─────────────────────────────────────────────┐
│           Tu Navegador                      │
│  http://localhost    http://localhost:8080  │
└──────────┬──────────────────────┬───────────┘
           │                      │
           │                      │
    ┌──────▼──────┐        ┌─────▼──────┐
    │  Web Server │        │ phpMyAdmin │
    │  PHP+Apache │        │            │
    │  Puerto 80  │        │  Puerto 80 │
    └──────┬──────┘        └─────┬──────┘
           │                     │
           └──────────┬──────────┘
                      │
               ┌──────▼───────┐
               │    MySQL     │
               │  Puerto 3306 │
               │   + Volumen  │
               └──────────────┘
```

## 🎉 ¡Listo!

Tu sistema de punto de venta está corriendo en Docker. 

**URLs importantes:**
- Sistema: http://localhost
- phpMyAdmin: http://localhost:8080

**Próximos pasos:**
1. Ingresa al sistema con admin/admin
2. Cambia la contraseña del administrador
3. Configura los datos de tu tienda
4. Comienza a agregar productos y realizar ventas

---

**¿Problemas?** Revisa los logs con `docker-compose logs -f`

