# Diagrama de Relaciones - Base de Datos Sistema Óptica

## 🔄 Diagrama Entidad-Relación (ER)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                          SISTEMA DE GESTIÓN ÓPTICA                          │
│                              Base de Datos: sis_venta                       │
└─────────────────────────────────────────────────────────────────────────────┘

┌──────────────────┐
│    usuario       │
│──────────────────│
│ idusuario (PK)   │◄──────────────────┐
│ nombre           │                   │
│ correo           │                   │
│ usuario          │                   │
│ clave            │                   │
│ estado           │                   │
└──────────────────┘                   │
         │                             │
         │ 1                           │
         │                             │
         ├──────────┬─────────────┬────┼──────────┬────────────┐
         │          │             │    │          │            │
         │ N        │ N           │ N  │ N        │ N          │ N
         ▼          ▼             ▼    ▼          ▼            ▼
┌──────────────┐ ┌─────────┐  ┌──────────┐ ┌─────────┐  ┌─────────────┐
│   cliente    │ │producto │  │  ventas  │ │detalle_ │  │graduaciones_│
│              │ │         │  │          │ │  temp   │  │    temp     │
│──────────────│ │─────────│  │──────────│ │─────────│  │─────────────│
│idcliente(PK) │ │codprod  │  │id (PK)   │ │id (PK)  │  │id (PK)      │
│nombre        │ │(PK)     │  │id_cliente│ │id_usuario│ │od_l_1...    │
│telefono      │ │codigo   │  │(FK)      │ │(FK)     │  │oi_l_1...    │
│direccion     │ │descrip  │  │total     │ │id_produc│  │od_c_1...    │
│dni           │ │marca    │  │id_usuario│ │to (FK)  │  │oi_c_1...    │
│obrasocial    │ │precio   │  │(FK)      │ │cantidad │  │addg         │
│medico        │ │precio_  │  │abona     │ │precio_  │  │obs          │
│HC            │ │bruto    │  │resto     │ │venta    │  │id_usuario   │
│estado        │ │existenc │  │obrasocial│ │total    │  │(FK)         │
│usuario_id(FK)│ │ia       │  │fecha     │ └─────────┘  └─────────────┘
└──────────────┘ │estado   │  │id_metodo │
         │       │usuario_ │  └──────────┘
         │       │id (FK)  │       │
         │       └─────────┘       │ 1
         │                         │
         │                         │ N
         │                         ▼
         │                  ┌──────────────────┐
         │                  │  detalle_venta   │
         │                  │──────────────────│
         │                  │ id (PK)          │
         │         ┌────────┤ id_producto (FK) │
         │         │        │ id_venta (FK)    │
         │         │        │ cantidad         │
         │         │        │ precio           │
         │         │        │ precio_original  │
         │         │        │ abona            │
         │         │        │ resto            │
         │         │        │ obrasocial       │
         │         │        │ idcristal        │
         │         │        └──────────────────┘
         │         │                 │
         │         │                 │ 1
         │         │                 │
         │         │                 │ 1
         │         │                 ▼
         │         │          ┌──────────────┐
         │         │          │ graduaciones │
         │         │          │──────────────│
         │         │          │ id (PK)      │
         │         │          │ od_l_1       │
         │         │          │ od_l_2       │
         │         │          │ od_l_3       │
         │         │          │ oi_l_1       │
         │         │          │ oi_l_2       │
         │         │          │ oi_l_3       │
         │         │          │ od_c_1       │
         │         │          │ od_c_2       │
         │         │          │ od_c_3       │
         │         │          │ oi_c_1       │
         │         │          │ oi_c_2       │
         │         │          │ oi_c_3       │
         │         │          │ addg         │
         │         │          │ obs          │
         │         │          │ id_venta(FK) │
         │         │          └──────────────┘
         │         │
         │         └──────────┐
         │                    │
         ▼                    ▼
┌──────────────────┐   ┌──────────────┐
│ historia_clinica │   │  postpagos   │
│──────────────────│   │──────────────│
│ id (PK)          │   │ id (PK)      │
│ dni              │   │ id_venta(FK) │
│ fecha            │   │ abona        │
│ od_l_1...        │   │ resto        │
│ oi_l_1...        │   │ precio       │
│ od_c_1...        │   │ precio_orig  │
│ oi_c_1...        │   │ id_cliente   │
│ addg             │   │ (FK)         │
│ armazon          │   └──────────────┘
│ precio           │
│ observaciones    │
└──────────────────┘


┌──────────────────────────────────────────────────────────────────┐
│                   SISTEMA DE INGRESOS Y EGRESOS                  │
└──────────────────────────────────────────────────────────────────┘

┌──────────────┐
│   ventas     │
│──────────────│
│ id (PK)      │◄───────┐
└──────────────┘        │
                        │
                        │ N
                        │
                 ┌──────────────┐
                 │   ingresos   │
                 │──────────────│
                 │ id (PK)      │
                 │ ingresos     │
                 │ descripcion  │
                 │ fecha        │
                 │ id_venta(FK) │
                 │ id_cliente   │
                 │ (FK)         │
                 │ id_metodo    │
                 └──────────────┘

                 ┌──────────────┐
                 │   egresos    │
                 │──────────────│
                 │ id (PK)      │
                 │ egresos      │
                 │ descripcion  │
                 │ fecha        │
                 │ id_cliente   │
                 │ (FK)         │
                 │ id_metodo    │
                 └──────────────┘


┌──────────────────────────────────────────────────────────────────┐
│                SISTEMA DE PERMISOS Y CONFIGURACIÓN               │
└──────────────────────────────────────────────────────────────────┘

┌──────────────┐              ┌───────────────────┐
│   usuario    │              │    permisos       │
│──────────────│              │───────────────────│
│idusuario(PK) │              │ id (PK)           │
└──────────────┘              │ nombre            │
      │                       └───────────────────┘
      │ 1                              │ 1
      │                                │
      │          ┌─────────────────────┘
      │          │
      │ N        │ N
      └──────────┴────────────┐
                              │
                    ┌─────────────────────┐
                    │ detalle_permisos    │
                    │─────────────────────│
                    │ id (PK)             │
                    │ id_usuario (FK)     │
                    │ id_permiso (FK)     │
                    └─────────────────────┘


               ┌───────────────────┐
               │  configuracion    │
               │───────────────────│
               │ id (PK)           │
               │ nombre            │
               │ telefono          │
               │ email             │
               │ direccion         │
               └───────────────────┘

```

## 📊 Descripción de Relaciones

### Relaciones Principales

1. **usuario → cliente** (1:N)
   - Un usuario puede registrar múltiples clientes

2. **usuario → producto** (1:N)
   - Un usuario puede registrar múltiples productos

3. **usuario → ventas** (1:N)
   - Un usuario puede realizar múltiples ventas

4. **cliente → ventas** (1:N)
   - Un cliente puede tener múltiples ventas

5. **ventas → detalle_venta** (1:N)
   - Una venta puede tener múltiples productos

6. **producto → detalle_venta** (1:N)
   - Un producto puede estar en múltiples ventas

7. **ventas → graduaciones** (1:1)
   - Una venta tiene una graduación asociada

8. **ventas → postpagos** (1:1)
   - Una venta puede tener un registro de postpagos

9. **ventas → ingresos** (1:N)
   - Una venta puede generar múltiples ingresos (pagos parciales)

10. **cliente → historia_clinica** (1:N)
    - Un cliente puede tener múltiples registros en su historia clínica

### Relaciones Temporales

1. **usuario → detalle_temp** (1:N)
   - Almacena el carrito de compras temporal de cada usuario

2. **usuario → graduaciones_temp** (1:N)
   - Almacena las graduaciones temporales antes de confirmar la venta

3. **usuario → descuento** (1:N)
   - Almacena descuentos temporales durante el proceso de venta

### Sistema de Permisos

1. **usuario ↔ permisos** (N:N)
   - Relación muchos a muchos a través de `detalle_permisos`
   - Un usuario puede tener múltiples permisos
   - Un permiso puede ser asignado a múltiples usuarios

## 🔑 Llaves Foráneas y Restricciones

### Restricciones ON DELETE CASCADE

Las siguientes tablas tienen `ON DELETE CASCADE`:
- `detalle_venta` → Si se elimina una venta, se eliminan sus detalles
- `graduaciones` → Si se elimina una venta, se eliminan sus graduaciones
- `detalle_permisos` → Si se elimina un usuario o permiso, se eliminan las relaciones

### Restricciones ON DELETE SET NULL

Las siguientes tablas tienen `ON DELETE SET NULL`:
- `ingresos` → Si se elimina una venta, el ingreso no se elimina pero se desvincula
- `egresos` → Si se elimina un cliente, el egreso no se elimina pero se desvincula

## 📈 Índices de Rendimiento

### Índices Principales
- Todas las Primary Keys (PK) tienen índice automático
- Todas las Foreign Keys (FK) tienen índice para mejorar JOINs

### Índices Adicionales
- `cliente.dni` - Para búsquedas rápidas por DNI en historia clínica
- `ingresos.fecha` - Para reportes por fecha
- `egresos.fecha` - Para reportes por fecha
- `producto.codigo` - Para búsqueda por código de barras

## 🔄 Flujo de Datos

### Proceso de Venta

```
1. Usuario ingresa productos → detalle_temp
2. Usuario ingresa graduaciones → graduaciones_temp
3. Usuario confirma venta:
   ├─→ Crear registro en ventas
   ├─→ Mover detalle_temp → detalle_venta
   ├─→ Mover graduaciones_temp → graduaciones
   ├─→ Actualizar stock en producto
   ├─→ Crear registro en postpagos (si hay saldo)
   ├─→ Crear registro en ingresos
   └─→ Limpiar tablas temporales
```

### Proceso de Post-Pago

```
1. Usuario busca venta por ID
2. Sistema muestra saldo pendiente desde postpagos
3. Usuario ingresa monto a abonar
4. Sistema actualiza:
   ├─→ postpagos (abona, resto)
   ├─→ ventas (abona, resto)
   ├─→ detalle_venta (abona, resto)
   └─→ ingresos (nuevo registro)
```

## 📝 Notas Técnicas

1. **Integridad Referencial**: Todas las relaciones están protegidas con llaves foráneas
2. **Borrado Lógico**: Tablas `usuario`, `cliente` y `producto` usan campo `estado` para borrado lógico
3. **Auditoría**: Campo `fecha` en ventas e ingresos/egresos permite auditoría temporal
4. **Temporalidad**: Tablas `_temp` se limpian automáticamente al confirmar operaciones
5. **Escalabilidad**: Diseño normalizado permite escalar sin redundancia de datos

---

**Leyenda:**
- PK = Primary Key (Llave Primaria)
- FK = Foreign Key (Llave Foránea)
- 1:N = Relación uno a muchos
- N:N = Relación muchos a muchos
- 1:1 = Relación uno a uno

