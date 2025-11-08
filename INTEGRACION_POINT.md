# 📱 Integración Mercado Pago Point Plus

## 🎯 Descripción

Esta guía explica cómo integrar el **Mercado Pago Point Plus** (dispositivo con impresora) para procesar pagos con tarjetas de crédito y débito desde tu sistema POS.

## 🛒 ¿Qué Necesitas?

### 1. Hardware
- **Mercado Pago Point Plus** (~$50.000 ARS)
  - Acepta NFC, chip y banda magnética
  - Incluye impresora térmica
  - Conectividad Bluetooth/WiFi
  - Batería recargable

### 2. Cuenta de Mercado Pago
- Cuenta de vendedor en Mercado Pago
- Credenciales de producción
- Device ID del Point

## 📋 Pasos de Configuración

### Paso 1: Comprar y Activar el Point

1. Compra el Point Plus en: https://www.mercadopago.com.ar/point
2. Descarga la app **Mercado Pago Point** en tu celular
3. Inicia sesión con tu cuenta de vendedor
4. Activa el dispositivo siguiendo las instrucciones

### Paso 2: Obtener Credenciales

1. Ve a https://www.mercadopago.com.ar/developers
2. Inicia sesión con tu cuenta
3. Ve a **"Tus aplicaciones"** → **"Crear aplicación"**
4. Selecciona **"Pagos presenciales"**
5. Copia tus credenciales:
   - `Access Token`
   - `Public Key`

### Paso 3: Obtener Device ID

1. Abre la app Mercado Pago Point
2. Ve a **Configuración** → **Dispositivos**
3. Toca en tu Point
4. Copia el **Device ID** (ej: `DEVICE_12345678`)

### Paso 4: Configurar el Sistema

Edita el archivo `.env` en la raíz del proyecto:

```env
# Cambiar modo a producción
MP_MODE=produccion

# Agregar credenciales de producción
MP_ACCESS_TOKEN=APP_USR-1234567890-XXXXXX-XXXXXXXXXXXXXXXX
MP_PUBLIC_KEY=APP_USR-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx

# Device ID de tu Point
MP_DEVICE_ID=DEVICE_12345678

# Store ID (opcional, si tienes múltiples tiendas)
MP_STORE_ID=STORE_123

# Actualizar URL de tu dominio (si no es localhost)
APP_URL=https://tudominio.com
```

### Paso 5: Instalar SDK de Mercado Pago

```bash
# En la carpeta del proyecto
composer require mercadopago/dx-php

# Reiniciar Docker
docker-compose restart web
```

## 🔄 Flujo de Pago con Point

### **Cuando el cliente paga con tarjeta:**

```
1. Cajera agrega productos al carrito
   ↓
2. Cajera selecciona "Tarjeta de Crédito/Débito"
   ↓
3. Sistema envía el monto al Point via API
   ↓
4. Point muestra "Acerque/Pase su tarjeta"
   ↓
5. Cliente acerca/pasa la tarjeta (NFC/chip/banda)
   ↓
6. Cliente ingresa PIN (si es necesario)
   ↓
7. Point procesa el pago con Mercado Pago
   ↓
8. Point imprime ticket del pago
   ↓
9. Point envía respuesta: APROBADO/RECHAZADO/PENDIENTE
   ↓
10. Si APROBADO:
    - Sistema registra la venta
    - Actualiza stock
    - Genera comprobante PDF
    - Opción de enviar por WhatsApp
```

## 💻 Código del Flujo

### **Frontend (JavaScript)**
```javascript
// Cuando cajera hace click en "Generar Venta"
// Si método es Tarjeta (2 o 3):

1. Sistema muestra: "Enviando al Point..."
2. Hace POST a ajax.php con acción: crearPagoPoint
3. Sistema envía: monto, descripción, device_id
4. Espera respuesta del Point (polling cada 2 segundos)
5. Point responde: { status: "approved/rejected/pending" }
6. Si aprobado: Registra venta automáticamente
7. Si rechazado: Muestra mensaje de error
```

### **Backend (PHP)**
```php
// En ajax.php:
1. Recibe request de crear pago
2. Conecta con Point API
3. Envía payment intent al device
4. Guarda el payment_id en BD temporal
5. Devuelve payment_id al frontend
6. Frontend hace polling para verificar estado
7. Cuando aprueba, registra la venta completa
```

## 🧪 Modos de Operación

### **Modo Desarrollo (Actual)**
- ✅ No requiere credenciales
- ✅ No requiere Point físico
- ✅ Simula aprobación automática
- ✅ Genera QR de prueba
- ⚠️ No procesa pagos reales

### **Modo Producción (Con credenciales)**
- ✅ Se conecta al Point real
- ✅ Procesa pagos reales
- ✅ Cliente paga con su tarjeta
- ✅ Point imprime ticket
- ✅ Callback automático

## 🔍 Verificar Configuración

El sistema detecta automáticamente el modo:

```php
// En config_mercadopago.php
if (vacío(MP_ACCESS_TOKEN) || MP_MODE == 'desarrollo') {
    → MODO DESARROLLO (Simulación)
} else {
    → MODO PRODUCCIÓN (Point Real)
}
```

Puedes ver el modo actual en:
- Consola del navegador al procesar pago
- Los métodos de pago muestran "vía Mercado Pago"

## 💰 Comisiones de Mercado Pago

**Con Point Device:**
- Tarjetas de débito: ~0.6% + IVA
- Tarjetas de crédito:
  - 1 pago: ~2.99% + IVA
  - 3 pagos: ~4.99% + IVA
  - 6 pagos: ~6.99% + IVA

**QR:**
- ~0.6% + IVA (una de las más bajas)

## 🚀 Ventajas del Point Plus

✅ **Impresora incluida** - Imprime tickets del pago
✅ **NFC/Contactless** - Pagos sin contacto
✅ **Todas las tarjetas** - Visa, Master, Amex, Cabal, etc.
✅ **Cuotas** - Cliente puede pagar en cuotas
✅ **Integración directa** - Callback automático
✅ **Pantalla táctil** - Fácil de usar
✅ **Batería** - Funciona sin cable

## 📞 Soporte

**Mercado Pago:**
- Documentación: https://www.mercadopago.com.ar/developers/es/docs/mp-point
- Soporte: https://www.mercadopago.com.ar/ayuda

**Point API:**
- https://www.mercadopago.com.ar/developers/es/docs/mp-point/integration-api

---

**Versión**: 1.0  
**Compatible con**: Point Smart, Point Plus, Point Pro

