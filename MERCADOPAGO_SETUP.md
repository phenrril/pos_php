# 💳 Configuración de Mercado Pago

## 📋 Pasos para Configurar Mercado Pago

### 1. Crear Cuenta de Mercado Pago

1. Ve a https://www.mercadopago.com.ar/developers
2. Crea una cuenta o inicia sesión
3. Ve a **"Tus integraciones"** → **"Crear aplicación"**
4. Elige **"Pagos online"**
5. Dale un nombre (ej: "Tienda de Ropa POS")

### 2. Obtener Credenciales

Después de crear la aplicación:

1. Ve a **"Credenciales"** en el panel
2. Encontrarás 2 tipos de credenciales:

**Credenciales de Prueba** (para desarrollo):
```
Public Key: TEST-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
Access Token: TEST-1234567890-XXXXXX-XXXXXXXXXXXXXXXX
```

**Credenciales de Producción** (para uso real):
```
Public Key: APP_USR-xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx
Access Token: APP_USR-1234567890-XXXXXX-XXXXXXXXXXXXXXXX
```

### 3. Configurar en el Sistema

Edita el archivo `src/config_mercadopago.php` y reemplaza:

```php
define('MP_ACCESS_TOKEN', 'TU_ACCESS_TOKEN_AQUI');
define('MP_PUBLIC_KEY', 'TU_PUBLIC_KEY_AQUI');
```

### 4. Configurar URLs de Retorno

Si tu sistema está en producción, actualiza las URLs:

```php
define('MP_SUCCESS_URL', 'https://tudominio.com/src/mp_success.php');
define('MP_FAILURE_URL', 'https://tudominio.com/src/mp_failure.php');
define('MP_PENDING_URL', 'https://tudominio.com/src/mp_pending.php');
```

### 5. Cambiar a Modo Producción

Cuando estés listo para usar credenciales reales:

```php
define('MP_TEST_MODE', false); // Cambiar a false
```

## 🧪 Cómo Probar

### Modo Prueba:
Con las credenciales de prueba, puedes usar estas tarjetas de prueba:

**Tarjetas Aprobadas:**
```
VISA: 4509 9535 6623 3704
Mastercard: 5031 7557 3453 0604
Código de seguridad: 123
Fecha de vencimiento: 11/25
Titular: APRO
DNI: 12345678
```

**Tarjetas Rechazadas:**
```
Titular: OTHE (otros errores)
Titular: CALL (autorización pendiente)
```

## 💰 Cómo Funciona en el Sistema

### Flujo de Pago:

1. **Cliente selecciona producto(s)**
2. **Elige método de pago:**
   - Tarjeta de Crédito → Genera link de Mercado Pago
   - Tarjeta de Débito → Genera link de Mercado Pago
   - QR / Mercado Pago → Genera código QR
3. **Se abre ventana de pago** de Mercado Pago
4. **Cliente paga**
5. **Mercado Pago confirma** el pago
6. **Sistema registra la venta** y genera comprobante

### Métodos Disponibles:

- 💵 **Efectivo** → Se registra directo
- 💳 **Tarjeta de Crédito** → Mercado Pago (link de pago)
- 💳 **Tarjeta de Débito** → Mercado Pago (link de pago)
- 🔄 **Transferencia** → Se registra directo
- 📱 **QR / Mercado Pago** → Genera QR para pago

## 🔒 Seguridad

- ✅ Usa HTTPS en producción
- ✅ No compartas tus credenciales
- ✅ Usa credenciales de prueba para desarrollo
- ✅ Verifica el estado de pago desde el webhook

## 📊 Comisiones de Mercado Pago

Las comisiones varían según el país:

**Argentina:**
- QR: ~0.6% + IVA
- Link de pago: ~3.99% + IVA
- Tarjetas: Varía según el tipo

Consulta: https://www.mercadopago.com.ar/costs-section/

## 🆘 Soporte

**Documentación oficial:**
https://www.mercadopago.com/developers/es/docs

**Centro de ayuda:**
https://www.mercadopago.com.ar/ayuda

---

**Versión**: 1.0
**Última actualización**: Octubre 2024

