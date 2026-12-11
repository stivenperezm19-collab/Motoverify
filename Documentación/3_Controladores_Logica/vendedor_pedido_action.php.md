# Documentación: `vendedor_pedido_action.php`

**Ubicación:** `controllers/vendedor_pedido_action.php`

---

## 1. Propósito
Es el **coordinador de bodega y entregas** para los pedidos que hacen los clientes en línea. Permite al vendedor (o al administrador) tomar pedidos pendientes, prepararlos, avisar que están listos para pago, despacharlos y entregarlos.

---

## 2. Lógica Principal
Primero valida que la sesión pertenezca a un `'Vendedor'` o `'Administrador'`.

- **Peticiones `GET`:**
  - `contar_pendientes`: Devuelve cuántos pedidos están esperando atención (para mostrar la insignia roja en el menú lateral).
  - `obtener_detalle`: Trae toda la información de un pedido específico y sus repuestos para mostrarlos en el modal de preparación.
  - `listar`: Filtra la lista de pedidos por estado o texto de búsqueda.
- **Peticiones `POST`:**
  - `iniciar_preparacion`: Asigna el pedido al vendedor actual (`'Pendiente'` → `'En Preparación'`).
  - `marcar_listo_pago`: Confirma que los repuestos están listos (`'En Preparación'` → `'Listo para Pago'`).
  - `despachar_pedido`: Marca el envío (`'En Camino'`).
  - `registrar_pago_caja` / `entregar_pedido` / `cancelar_pedido`: Permiten cobrar en caja física, marcar como `'Entregado'` o cancelar devolviendo el stock.

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php` y `models/VentaModel.php`.
- **Es utilizado por:** `views/vendedor/pedidos.php`.
