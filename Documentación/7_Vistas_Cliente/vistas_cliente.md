# Documentación: Vistas de Cliente (y Visitantes)

Estas pantallas se encuentran en `views/cliente/`. Algunas están pensadas para el **Cliente autenticado** (como su panel, historial de pedidos y perfil) y otras están abiertas también para **Visitantes sin cuenta** (como el catálogo y la tienda de repuestos).

---

## Componentes Compartidos: `topbar.php` y `sidebar.php`

### 1. `topbar.php` (Barra Superior)
- Muestra el botón de menú móvil (`☰`), el logo de Motoverify, la barra de búsqueda global (que envía a `repuestos.php?search=...`), el botón del carrito con el contador de artículos (`$_SESSION['carrito']`) y el menú desplegable del cliente (o los botones de *Registrarse* / *Iniciar Sesión* si es visitante).

### 2. `sidebar.php` (Menú Lateral y Drawer Móvil)
- Muestra las opciones disponibles según si el usuario inició sesión o no (para visitantes muestra candados en *Mis Pedidos* y *Mi Perfil* invitándolos a iniciar sesión).
- Carga `public/css/admin_responsive.css` para convertir el menú lateral en un drawer colapsable en pantallas menores a `768px`, con fondo oscuro (`#sidebarBackdrop`) y cierre automático al tocar fuera o elegir una opción.

---

## `dashboard.php` (Inicio del Cliente)

### 1. Propósito
Muestra al cliente autenticado un resumen personalizado con sus estadísticas (`ClienteModel::getEstadisticas`): total de pedidos, monto gastado, pedidos pendientes y pedidos entregados, junto con accesos rápidos a la tienda.

---

## `catalogo.php` (Catálogo Interactivo por Ubicación)

### 1. Propósito
Permite explorar las categorías de repuestos (Motor, Transmisión, Frenos, Eléctrico, Suspensión, etc.) tanto en lista paginada como haciendo clic directamente sobre un **diagrama visual de una motocicleta**.

### 2. Conexión
Al hacer clic en una categoría o parte de la moto, redirige a `repuestos.php?categoria=...` para filtrar automáticamente los repuestos de esa zona.

---

## `repuestos.php` y `detalle_producto.php` (Tienda y Ficha del Producto)

### 1. Propósito
- `repuestos.php`: Muestra el catálogo completo de repuestos disponibles con filtros por texto, marca y categoría, y botones para agregar directo al carrito.
- `detalle_producto.php`: Muestra las fotos, compatibilidades, precio y stock de un repuesto específico, permitiendo elegir la cantidad y añadirlo al carrito.

### 2. Conexión
Al presionar *"Agregar al carrito"*, JavaScript envía una petición `POST` (`action = 'agregar_carrito'`) a `controllers/cliente_pedido_action.php` y actualiza el contador rojo de la barra superior.

---

## `carrito.php` y `checkout.php` (Carrito y Confirmación de Pedido)

### 1. Propósito
- `carrito.php`: Lista los repuestos seleccionados, permite subir/bajar cantidades o quitar artículos y muestra el resumen (subtotal, IVA 19% y total).
- `checkout.php`: Pantalla final donde el cliente revisa su pedido, completa sus datos de contacto para retiro en tienda y confirma la compra.

### 2. Conexión
Si un visitante intenta confirmar la compra sin haber iniciado sesión, el sistema le pide iniciar sesión primero. Cuando un cliente autenticado confirma, `controllers/cliente_pedido_action.php` (`action = 'realizar_pedido'`) registra el pedido en la base de datos y redirige a `detalle_compra.php?id=...`.

---

## `historial_compras.php`, `detalle_compra.php` y `perfil.php`

### 1. Propósito
- `historial_compras.php`: Lista todos los pedidos del cliente con su estado actual (`Pendiente`, `En Preparación`, `Listo para Pago`, `Pagado`, `En Camino`, `Entregado`).
- `detalle_compra.php`: Muestra el seguimiento visual paso a paso del pedido. Cuando el vendedor marca el pedido como `Listo para Pago`, habilita aquí el botón para registrar el pago (`action = 'pagar_pedido'`) y el botón para imprimir la factura (`public/factura.php?id=...`).
- `perfil.php`: Permite al cliente editar sus datos personales y cambiar su contraseña mediante `controllers/cliente_perfil_action.php`.
