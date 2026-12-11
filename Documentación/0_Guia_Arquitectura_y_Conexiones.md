# Guía General: Cómo Funciona y se Conecta MotoVerify

Esta guía está pensada para que cualquier estudiante pueda entender **cómo viaja la información** dentro de MotoVerify: desde que haces clic en un botón en la pantalla hasta que se guarda o consulta un dato en la base de datos.

---

## 1. La idea principal: ¿Por qué está dividido en carpetas?

Imagina que MotoVerify funciona como un **restaurante**:

1. **Vistas (`public/` y `views/`) — El Comedor (Frontend):**
   Es lo que el usuario ve y toca: botones, formularios, tarjetas, tablas y menús. Aquí viven el HTML, el diseño visual (Bootstrap y CSS) y pequeños programas en JavaScript que escuchan tus clics.
2. **Controladores (`controllers/`) — Los Meseros (Lógica):**
   Cuando presionas un botón (por ejemplo, *"Iniciar Sesión"* o *"Agregar al Carrito"*), JavaScript o el formulario le envía la petición a un archivo en `controllers/`. El controlador revisa que los datos estén completos, verifica si tienes permiso y decide qué hacer.
3. **Modelos (`models/`) — Los Cocineros / Archivadores:**
   El controlador nunca habla directamente con la base de datos para operaciones complejas; le pide ayuda a un Modelo (por ejemplo `VentaModel.php` o `RepuestoModel.php`), que sabe exactamente cómo buscar, guardar o actualizar tablas en MySQL.
4. **Configuración (`config/`) — La Llave de Entrada:**
   Guarda la conexión a MySQL (`database.php`) y las claves secretas para conectarse con la Inteligencia Artificial (`api.php`).

```
[ Usuario en el Navegador ]
         │  (1. Hace clic o escribe en una Vista: views/ o public/)
         ▼
[ JavaScript (fetch / AJAX) o Formulario ]
         │  (2. Envía datos por POST/GET a una ruta de controllers/)
         ▼
[ Controlador (controllers/*.php) ]
         │  (3. Valida sesión, permisos y datos; responde en JSON)
         ▼
[ Modelo (models/*.php) ]
         │  (4. Ejecuta consultas seguras a MySQL)
         ▼
[ Base de Datos MySQL (consulta_repuestos) ]
```

---

## 2. Cómo se conectan el Frontend y los Controladores (Sin recargar la página)

En casi toda la plataforma se usa una técnica llamada **AJAX / `fetch()`**: en lugar de recargar toda la página cada vez que guardas algo, JavaScript envía los datos en segundo plano al controlador y recibe una respuesta corta en formato **JSON** (un texto estructurado fácil de leer).

Por ejemplo, cuando un cliente hace clic en **"Agregar al carrito"**:

```javascript
// En el Frontend (Vista): enviamos los datos sin recargar la página
fetch('../../controllers/cliente_pedido_action.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
        action: 'agregar_carrito',
        id_repuesto: 15,
        cantidad: 1
    })
})
.then(res => res.json()) // Convertimos la respuesta JSON del controlador
.then(data => {
    // Si el controlador dijo 'success', mostramos alerta y actualizamos el numerito del carrito
    if (data.status === 'success') {
        alert(data.message);
    }
});
```

Y del otro lado, el controlador responde así:

```php
// En el Backend (Controlador): respondemos en formato JSON
header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'message' => '¡Pastillas de freno añadido al carrito!',
    'total_articulos' => 3
]);
```

---

## 3. Rutas y Roles: ¿A dónde te lleva el sistema al entrar?

MotoVerify tiene **un solo punto de entrada** para iniciar sesión (`controllers/login_action.php`), pero **cuatro tipos de experiencia** según quién seas:

| Rol / Tipo de Usuario | ¿Cómo entra? | ¿A qué carpeta/ruta lo envía? | ¿Qué puede hacer? |
|---|---|---|---|
| **Visitante (sin cuenta)** | Entra directo a `public/index.php` o `views/cliente/catalogo.php` | `public/` y parte pública de `views/cliente/` | Buscar repuestos, escanear QR, ver fichas técnicas y explorar el diagrama de la moto. |
| **Administrador** | Inicia sesión en `public/index.php` (`login_action.php`) | `views/admin/dashboard.php` | Todo el control: repuestos, marcas, categorías, IA, usuarios, punto de venta e historial. |
| **Vendedor** | Inicia sesión en `public/index.php` (`login_action.php`) | `views/vendedor/dashboard.php` | Preparar y despachar pedidos de clientes (`pedidos.php`), usar el punto de venta (`ventas.php`) y ver sus ventas. |
| **Cliente** | Se registra (`public/registro.php`) o inicia sesión (`public/index.php`) | `views/cliente/dashboard.php` | Armar carrito, confirmar pedidos para retiro en tienda, pagar, ver historial y descargar facturas. |

### El "Gafete Virtual" (`$_SESSION`)
Cuando alguien inicia sesión correctamente, PHP guarda en la memoria del servidor una tarjeta de identificación temporal llamada `$_SESSION`:

```php
$_SESSION['user_id'] = $user['id'];
$_SESSION['rol'] = $user['rol']; // 'Administrador', 'Vendedor' o 'Cliente'
```

Al inicio de cada pantalla privada (por ejemplo en `views/admin/dashboard.php` o `views/vendedor/pedidos.php`), el archivo pregunta:
*"¿Tienes sesión iniciada y tu rol es el correcto?"*. Si no es así, lo expulsa de inmediato hacia la página principal.

---

## 4. El Ciclo Completo de un Pedido (Cliente ↔ Vendedor)

Así se conectan las pantallas de **Cliente** y **Vendedor** cuando hay una compra en línea:

1. **Cliente (`views/cliente/repuestos.php`):** Agrega productos al carrito → `controllers/cliente_pedido_action.php` los guarda temporalmente en `$_SESSION['carrito']`.
2. **Cliente (`views/cliente/checkout.php`):** Confirma el pedido → `VentaModel::crearPedidoCliente()` guarda la compra en las tablas `VENTA` y `DETALLE_VENTA` con estado **`Pendiente`** y descuenta el inventario (`stock`) de forma segura.
3. **Vendedor (`views/vendedor/pedidos.php`):** Ve la notificación en su menú lateral, abre el pedido y presiona *"Iniciar Preparación"* → `controllers/vendedor_pedido_action.php` cambia el estado a **`En Preparación`**.
4. **Vendedor:** Revisa que los repuestos estén listos y presiona *"Marcar Listo para Pago"* → estado **`Listo para Pago`**.
5. **Cliente (`views/cliente/detalle_compra.php`):** Ya puede ver el botón para registrar su pago → estado **`Pagado`** (o el vendedor puede registrar el pago directamente en caja).
6. **Vendedor:** Despacha/entrega el pedido (**`En Camino`** → **`Entregado`**) y ambos pueden imprimir la factura en `public/factura.php?id=...`.

---

## 5. Diseño Responsivo para Celulares (`admin_responsive.css` + `sidebar.php`)

En computadoras de escritorio (`>= 768px`), el menú lateral izquierdo (`.sidebar`) mide `260px` y se queda fijo a la izquierda mientras el contenido principal (`.main-content`) tiene `margin-left: 260px`.

En teléfonos móviles (`< 768px`), eso apretaría la pantalla. Para resolverlo sin duplicar código en cada página:
- **`public/css/admin_responsive.css`** contiene reglas `@media (max-width: 767.98px)` que:
  - Ocultan el menú lateral fuera de la pantalla (`transform: translateX(-105%)`) y hacen que `.main-content` ocupe el `100%` del ancho (`margin-left: 0`).
  - Muestran el botón hamburguesa (`#mobileMenuBtn`) en la barra superior y adaptan la barra de búsqueda para que no genere scroll horizontal.
  - Ajustan el tamaño de las tarjetas de marcas y repuestos para que ninguna foto quede cortada.
- **`sidebar.php`** (en Admin, Vendedor y Cliente) carga ese CSS, dibuja el fondo oscuro semitransparente (`#sidebarBackdrop`) y ejecuta un pequeño código JavaScript que abre el menú flotante al tocar `☰` y lo cierra al tocar fuera o elegir una opción.
