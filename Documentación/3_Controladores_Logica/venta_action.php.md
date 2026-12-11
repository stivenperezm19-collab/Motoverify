# Documentación: `venta_action.php`

**Ubicación:** `controllers/venta_action.php`

---

## 1. Propósito
Es la **caja registradora (Punto de Venta - POS)** del sistema. Procesa las ventas presenciales en mostrador realizadas por vendedores o administradores, calcula impuestos en el servidor y permite consultar, modificar o anular ventas ya hechas.

---

## 2. Lógica Principal
1. Verifica que el usuario esté autenticado.
2. **`GET` (`action = 'get_detalle'`):** Devuelve la lista de repuestos de una venta para mostrarla o editarla en pantalla.
3. **`POST` (`action = 'guardar_venta'`):**
   - Si el vendedor escribió el documento de un cliente, busca si ya existe en `CLIENTE` o lo crea automáticamente; si no, usa el cliente genérico (`Cliente Mostrador`).
   - Recorre cada artículo del carrito y **consulta su precio real y stock directamente en la base de datos** (nunca confía en precios enviados desde el navegador).
   - Calcula el IVA (19%) y el total, y llama a `VentaModel::crearVenta(...)`.
   - Devuelve el `id_venta` para poder abrir e imprimir la factura (`public/factura.php?id=...`).
4. También atiende acciones de `anular` y `modificar` ventas existentes.

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php` y `models/VentaModel.php`.
- **Es utilizado por:** `views/admin/ventas.php`, `views/admin/historial_ventas.php`, `views/vendedor/ventas.php` y `views/vendedor/historial_ventas.php`.
