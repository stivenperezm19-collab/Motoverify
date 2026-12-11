# Documentación: Vistas de Vendedor

Estas pantallas están en la carpeta `views/vendedor/` y forman el espacio de trabajo del **personal de ventas**. Todas verifican al inicio que el usuario haya iniciado sesión con rol `Vendedor` (o `Administrador`).

---

## `dashboard.php` (Inicio del Vendedor)

### 1. Propósito
Es la pantalla de bienvenida del vendedor. Muestra un resumen rápido de marcas destacadas, repuestos recientes, buscador inteligente en la barra superior y acceso rápido a las herramientas de consulta.

---

## `pedidos.php` (Gestión y Preparación de Pedidos de Clientes)

### 1. Propósito
Es la pantalla principal de atención para las compras que los clientes realizan en línea. Permite ver qué pedidos acaban de llegar, tomarlos, verificar que los repuestos estén en bodega y cambiar su estado paso a paso.

### 2. Lógica y Conexión con el Controlador
- Al abrir un pedido, consulta a `controllers/vendedor_pedido_action.php?action=obtener_detalle` para mostrar los repuestos solicitados y el stock actual.
- Cada botón de acción envía una petición `POST` a `controllers/vendedor_pedido_action.php`:
  1. **Iniciar Preparación** (`Pendiente` → `En Preparación`)
  2. **Marcar Listo para Pago** (`En Preparación` → `Listo para Pago`)
  3. **Registrar Pago en Caja / Despachar / Entregar** (`Pagado` → `En Camino` → `Entregado`)

---

## `ventas.php` y `historial_ventas.php` (Punto de Venta y Mis Ventas)

### 1. Propósito
- `ventas.php`: Permite al vendedor registrar ventas presenciales directamente en el mostrador.
- `historial_ventas.php`: Muestra las ventas realizadas por el vendedor, permitiendo consultar el detalle e imprimir la factura en `public/factura.php?id=...`.

### 2. Lógica y Conexión
- Ambas se comunican con `controllers/venta_action.php`.

---

## `repuestos.php`, `marcas.php`, `catalogo.php` y `perfil.php`

### 1. Propósito
Permiten al vendedor consultar y gestionar el catálogo de repuestos, marcas y categorías, además de editar su perfil personal (`perfil.php`).

---

## `sidebar.php` (Menú Lateral y Modo Móvil)

### 1. Propósito
Dibuja el menú lateral del vendedor (`Inicio`, `Pedidos de Clientes` con contador rojo de pendientes, `Catálogo`, `Marcas`, `Repuestos`, `Punto de Venta`, `Mis Ventas`, `Mi Perfil`).

### 2. Lógica Responsiva
- Carga `public/css/admin_responsive.css` para que en teléfonos (`< 768px`) el menú lateral se oculte y funcione como un menú flotante (drawer) activado desde el botón hamburguesa (`☰`) en la barra superior, con fondo oscuro (`#sidebarBackdrop`) que lo cierra al tocar fuera o al elegir una opción.
