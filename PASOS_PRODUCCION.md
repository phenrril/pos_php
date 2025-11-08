# 🚀 Pasos para Activar Modo Producción

## ✅ Estado Actual: MODO DESARROLLO

Tu sistema está **100% funcional en modo desarrollo**:
- ✅ Puedes hacer ventas
- ✅ Generar comprobantes
- ✅ Probar el flujo completo
- ⚠️ Los pagos con MP son simulados

## 🎯 Para Activar Modo Producción (Pagos Reales)

### Paso 1: Obtener Credenciales de Mercado Pago

1. Ve a https://www.mercadopago.com.ar/developers
2. Inicia sesión con tu cuenta de Mercado Pago
3. Click en **"Tus aplicaciones"** → **"Crear aplicación"**
4. Selecciona **"Pagos presenciales"**
5. Dale un nombre: "POS Tienda de Ropa"
6. Copia tus credenciales de **PRODUCCIÓN**:

```
Access Token: APP_USR-1234567890-102030-abc123def456xyz
Public Key: APP_USR-abc123-def456-ghi789-jkl012
```

### Paso 2: (Opcional) Si tienes Point Plus

1. En la app Mercado Pago Point de tu celular
2. Ve a **Configuración** → **Dispositivos**
3. Selecciona tu Point
4. Copia el **Device ID**:

```
Device ID: DEVICE_98765432
Store ID: STORE_123 (opcional)
```

### Paso 3: Editar el Archivo .env

Abre el archivo `.env` en la raíz del proyecto y edita:

```env
# Cambiar a producción
MP_MODE=produccion

# Pegar tus credenciales REALES
MP_ACCESS_TOKEN=APP_USR-1234567890-102030-abc123def456xyz
MP_PUBLIC_KEY=APP_USR-abc123-def456-ghi789-jkl012

# Si tienes Point, agregar:
MP_DEVICE_ID=DEVICE_98765432
MP_STORE_ID=STORE_123

# Si tu sistema NO está en localhost, actualizar:
APP_URL=https://tudominio.com
```

### Paso 4: Instalar SDK de Mercado Pago

```bash
# Entrar al contenedor
docker exec -it tienda_ropa_web bash

# Instalar Composer (si no está)
curl -sS https://getcomposer.org/installer | php
mv composer.phar /usr/local/bin/composer

# Instalar SDK de Mercado Pago
cd /var/www/html
composer require mercadopago/dx-php

# Salir
exit
```

O desde Windows:

```bash
# En la carpeta del proyecto
docker exec tienda_ropa_web composer require mercadopago/dx-php
```

### Paso 5: Reiniciar Sistema

```bash
docker-compose restart web
```

## ✅ ¡Listo!

El sistema ahora:
- ✅ Se conecta a Mercado Pago REAL
- ✅ Genera QR reales (clientes pueden pagar)
- ✅ Si tienes Point: Envía pagos al dispositivo
- ✅ Recibe callbacks automáticos
- ✅ Procesa pagos reales

## 🧪 Cómo Verificar que Funciona

1. Abre el punto de venta
2. Agrega un producto
3. Selecciona "QR / Mercado Pago"
4. Genera la venta
5. Deberías ver:
   - ✅ "Modo: QR Real" (en lugar de "Simulación")
   - ✅ QR que funciona con la app de Mercado Pago
   - ✅ Cliente puede escanear y pagar

## 🔍 Diferencias por Modo

| Característica | Desarrollo (Ahora) | Producción (Con credenciales) |
|----------------|-------------------|-------------------------------|
| **Credenciales MP** | No necesita | Sí, del archivo .env |
| **SDK instalado** | No necesita | Sí, via Composer |
| **QR generado** | Genérico (fake) | ✅ Real de Mercado Pago |
| **Cliente puede pagar** | ❌ No | ✅ Sí, con app MP |
| **Point Device** | ❌ No disponible | ✅ Si tienes DEVICE_ID |
| **Callback** | Manual | ✅ Automático |
| **Procesa pagos** | ❌ Simulado | ✅ Reales |

## 💡 ¿No tienes Point Device?

**No hay problema!** Puedes usar solo **QR de Mercado Pago**:

1. **NO necesitas** poner `MP_DEVICE_ID`
2. Solo configura `MP_ACCESS_TOKEN` y `MP_PUBLIC_KEY`
3. El sistema usará **QR automáticamente**
4. Cliente escanea QR con su celular
5. Paga desde su app de Mercado Pago
6. ✅ Funciona perfecto sin hardware adicional

## 🎯 Resumen Rápido

**Para QR (sin Point):**
```env
MP_MODE=produccion
MP_ACCESS_TOKEN=APP_USR-tu-token
MP_PUBLIC_KEY=APP_USR-tu-public-key
# MP_DEVICE_ID= (dejar vacío)
```

**Para Point + QR:**
```env
MP_MODE=produccion
MP_ACCESS_TOKEN=APP_USR-tu-token
MP_PUBLIC_KEY=APP_USR-tu-public-key
MP_DEVICE_ID=DEVICE_98765432
```

## 🆘 Troubleshooting

**Error: "SDK no instalado"**
```bash
docker exec tienda_ropa_web composer require mercadopago/dx-php
```

**Error: "Credenciales inválidas"**
- Verifica que sean de PRODUCCIÓN (no TEST)
- Revisa que no tengan espacios

**QR no funciona**
- Verifica que MP_MODE=produccion
- Instala el SDK
- Reinicia el contenedor

---

**¿Listo para activar producción?** Solo edita `.env` e instala el SDK! 🚀

