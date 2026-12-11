# Documentación: `cliente_pedido_action.php`

**Ubicación:** `controllers/cliente_pedido_action.php`

---

## 1. Propósito
Es el **motor de compras del cliente**. Administra el carrito de compras mientras el usuario navega, valida los precios reales y el stock disponible, convierte el carrito en un pedido formal y permite registrar el pago cuando el vendedor ya alistó los repuestos.

---

## 2. Lógica Principal
El carrito se guarda temporalmente en `$_SESSION['carrito']` (solo guarda el ID del repuesto y la cantidad; los precios **siempre** se consultan desde la base de datos para que nadie pueda alterarlos desde el navegador).

- **Peticiones `GET`:**
  - `obtener_carrito`: Consulta en MySQL los datos frescos de cada producto del carrito, calcula subtotal, IVA (19%) y total.
  - `contar_items`: Devuelve el número total de artículos para mostrarlo en el globito rojo del icono del carrito.
- **Peticiones `POST`:**
  - `agregar_carrito`, `actualizar_carrito`, `eliminar_carrito`, `vaciar_carrito`: Modifican `$_SESSION['carrito']` respetando siempre el stock máximo disponible.
  - `realizar_pedido`: Verifica que el usuario haya iniciado sesión como `Cliente`, valida stock de cada producto y llama a `VentaModel::crearPedidoCliente(...)`. Al terminar, vacía el carrito y redirige a `detalle_compra.php?id=...`.
  - `pagar_pedido`: Permite al cliente registrar su método de pago y comprobante cuando el pedido ya está en estado `'Listo para Pago'`.

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php`, `models/VentaModel.php`, `models/RepuestoModel.php`.
- **Es utilizado por:** `views/cliente/repuestos.php`, `views/cliente/detalle_producto.php`, `views/cliente/carrito.php`, `views/cliente/checkout.php` y `views/cliente/detalle_compra.php`.
