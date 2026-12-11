# Canonicidad de Datos de Inventario

## Objetivo
Definir una fuente de verdad por concepto para evitar divergencias entre tablas y pantallas.

## Fuente canónica por concepto
- `productos.estado`: estado patrimonial/global del bien.
- `productos_oficina.estado`: estado de custodia/asignacion de la unidad en oficina.
- `productos.fecha_vencimiento` / `fecha_vencimiento_licencia`: fecha de control de vida útil del bien.
- `productos_oficina`: no debe redefinir el vencimiento del bien; se usa para contexto de asignación.
- `productos.lote_id`: referencia canónica de lote (reemplaza gradualmente a `productos.lote` legacy string).

## Tablas de proceso con referencia redundante
Las siguientes tablas contienen `producto_oficina_id` y `producto_id`:
- `solicitudes_traspaso_productos`
- `salidas_temporales_productos`
- `incidencias_inventario`

Regla: `producto_id` debe coincidir siempre con `productos_oficina.producto_id`.

## Medida aplicada
Se agregó backfill de consistencia:
- `database/migrations/2026_04_29_011000_backfill_producto_id_consistency_in_process_tables.php`

## Siguientes pasos recomendados
1. Agregar checks/validaciones en creación/actualización de procesos.
2. Medir divergencias con comando de integridad periódico.
3. Retirar campos redundantes cuando el flujo esté estabilizado.

