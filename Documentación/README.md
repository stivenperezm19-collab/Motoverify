# Documentación del Proyecto Motoverify

Bienvenido a la documentación oficial de **Motoverify**. Esta carpeta contiene las explicaciones detalladas y sencillas de todos los archivos que componen la plataforma.

El objetivo de esta documentación es que cualquier persona, con o sin conocimientos técnicos avanzados, pueda entender cómo funciona el sistema, para qué sirve cada pieza y cómo se conectan entre sí.

## Estructura de la Documentación

La documentación está organizada en las siguientes secciones para facilitar su consulta:

### 0. [Guía General de Arquitectura y Conexiones](0_Guia_Arquitectura_y_Conexiones.md)
**Empieza por aquí si eres estudiante.** Explica con lenguaje sencillo cómo se comunican las pantallas (Frontend), las rutas por rol, los controladores, los modelos, la base de datos, el ciclo completo de un pedido y el diseño móvil.

### 1. [Configuración y Base de Datos](1_Configuracion_y_BD/)
Archivos que se encargan de la conexión principal del sistema (`database.php`) y de las claves de servicios de Inteligencia Artificial (`api.php`).

### 2. [Modelos de Datos](2_Modelos_de_Datos/)
Los "Modelos" son los encargados directos de hablar con la base de datos (guardar, buscar, actualizar, eliminar). Incluye `AdministradorModel`, `ClienteModel`, `CategoriaModel`, `ImagenModel`, `MarcaModel`, `RepuestoModel` y `VentaModel`.

### 3. [Controladores (Lógica)](3_Controladores_Logica/)
Los "Controladores" son el cerebro de las operaciones. Reciben las peticiones del usuario, validan permisos y procesan la información (autenticación, registro de clientes, carrito y pedidos, punto de venta, gestión de usuarios, búsqueda QR e Inteligencia Artificial).

### 4. [Vistas Públicas (Frontend)](4_Vistas_Publicas/)
Explicación de las páginas públicas (`index.php`, `ficha_tecnica.php`, `registro.php`, `reset_password.php` y `factura.php`).

### 5. [Vistas de Administrador (Panel)](5_Vistas_Administrador/)
Explicación de las pantallas exclusivas para administradores (`dashboard.php`, `repuestos.php`, `marcas.php`, `catalogo.php`, `ventas.php`, `historial_ventas.php`, `usuarios.php`, `perfil.php` y `sidebar.php`).

### 6. [Vistas de Vendedor (Panel de Ventas y Pedidos)](6_Vistas_Vendedor/)
Explicación de las pantallas del personal de ventas (`dashboard.php`, `pedidos.php`, `ventas.php`, `historial_ventas.php`, `repuestos.php`, `marcas.php`, `catalogo.php`, `perfil.php` y `sidebar.php`).

### 7. [Vistas de Cliente (Tienda, Carrito y Pedidos)](7_Vistas_Cliente/)
Explicación de las pantallas para clientes y visitantes (`topbar.php`, `sidebar.php`, `dashboard.php`, `catalogo.php` con diagrama interactivo, `repuestos.php`, `detalle_producto.php`, `carrito.php`, `checkout.php`, `historial_compras.php`, `detalle_compra.php` y `perfil.php`).

---

*Nota: Esta documentación es un documento vivo y debe mantenerse actualizada a medida que el proyecto Motoverify siga creciendo.*
