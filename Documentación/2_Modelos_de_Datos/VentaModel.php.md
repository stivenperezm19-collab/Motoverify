# Documentación: `VentaModel.php`

**Ubicación:** `models/VentaModel.php`

---

## 1. Propósito
Es el **corazón financiero y de inventario** de MotoVerify. Controla tanto las ventas presenciales en mostrador (Punto de Venta) como los pedidos en línea de los clientes, asegurándose de que el dinero calculado coincida y que el inventario (`stock`) se descuente o devuelva sin errores.

---

## 2. Lógica Principal
Este modelo trabaja con **transacciones** (`begin_transaction()`, `commit()`, `rollback()`). Una transacción funciona como una regla de *"todo o nada"*: si se venden 3 repuestos y en el tercero no hay suficiente stock, el sistema cancela toda la operación automáticamente para que la base de datos no quede a medias.

### Flujo de Ventas Presenciales (POS)
- **`crearVenta(...)`:** Registra la cabecera en `VENTA`, guarda cada producto en `DETALLE_VENTA` y resta la cantidad vendida de `REPUESTO.stock`.
- **`anularVenta($id_venta)`:** Marca la venta como `'Anulada'` y devuelve automáticamente las cantidades al stock.
- **`modificarVenta(...)`:** Permite ajustar cantidades y recalcular totales ajustando el stock correspondiente.

### Flujo de Pedidos Online (Cliente ↔ Vendedor)
- **`crearPedidoCliente(...)`:** Crea una venta de tipo `'Online'` con estado `'Pendiente'` y descuenta el stock al confirmar el pedido.
- **`iniciarPreparacionPedido(...)`:** El vendedor toma el pedido (`'Pendiente'` → `'En Preparación'`).
- **`marcarListoParaPago(...)`:** El vendedor confirma que la mercancía está lista (`'En Preparación'` → `'Listo para Pago'`).
- **`procesarPagoCliente(...)` / `registrarPagoCaja(...)`:** Registra el pago (`'Pagado'`).
- **`despacharPedido(...)` / `entregarPedido(...)`:** Cambia el pedido a `'En Camino'` y finalmente a `'Entregado'`.
- **`cancelarPedidoConReversion(...)`:** Si un pedido se cancela, devuelve las unidades al inventario.

---

## 3. Relación con Otros Archivos
- **Es utilizado por:**
  - `controllers/venta_action.php` (ventas en mostrador).
  - `controllers/cliente_pedido_action.php` (pedidos y pagos de clientes).
  - `controllers/vendedor_pedido_action.php` (preparación y despacho por vendedores).
  - Vistas de historial y pedidos en `views/admin/`, `views/vendedor/` y `views/cliente/`.

---

## 4. Fragmento de Código Clave

```php
// Descontar stock solo si hay unidades suficientes
$queryStock = "UPDATE REPUESTO SET stock = stock - ? WHERE id_repuesto = ? AND stock >= ?";
$stmtStock = $this->conn->prepare($queryStock);
$stmtStock->bind_param("iii", $cantidad, $id_repuesto, $cantidad);
$stmtStock->execute();

// Si affected_rows es 0, significa que alguien compró el último antes y no alcanzó el stock
if ($stmtStock->affected_rows === 0) {
    throw new Exception("Stock insuficiente para el repuesto ID: " . $id_repuesto);
}
```
**¿Qué hace esto?**
Evita que dos personas compren la última unidad al mismo tiempo. Si no alcanza el stock (`AND stock >= ?`), lanza una excepción y `rollback()` revierte toda la venta.
