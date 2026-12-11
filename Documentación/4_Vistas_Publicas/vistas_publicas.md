# Documentación: `index.php` (Página Principal)

**Ubicación:** `public/index.php`

---

## 1. Propósito
Es la "cara" del proyecto Motoverify. Es la primera pantalla que ven los clientes, mecánicos o usuarios de internet cuando entran a la plataforma. Su objetivo es permitir a cualquier persona buscar repuestos en el inventario o, si se es administrador, proporcionar un acceso directo para iniciar sesión.

## 2. Lógica Principal
1. Se conecta a la base de datos de manera silenciosa para ver qué información hay.
2. Dibuja la página usando HTML y la embellece usando CSS (Bootstrap).
3. **El buscador en vivo:** Tiene una barra de búsqueda inteligente. A medida que el cliente escribe un código o nombre de repuesto, la página utiliza un pequeño programa de JavaScript para hablar con la base de datos (mediante `controllers/qr_search.php` u otros) y mostrar sugerencias sin tener que recargar la pantalla.

## 3. Relación con Otros Archivos
- Depende de `config/database.php`.
- Se comunica constantemente con los archivos en la carpeta `controllers/` para buscar la información que pide el cliente.
- Contiene un pequeño formulario oculto (modal) que envía datos a `login_action.php` si un administrador quiere entrar.

---
---

# Documentación: `ficha_tecnica.php`

**Ubicación:** `public/ficha_tecnica.php`

---

## 1. Propósito
Es la pantalla de detalles. Cuando el cliente encuentra un repuesto en el buscador (ya sea escribiendo o usando la cámara), hace clic en él y es llevado a esta página. Su misión es mostrar toda la información técnica detallada de ese único repuesto.

## 2. Lógica Principal
1. Lee la barra de direcciones del navegador para buscar un número (ej: `ficha_tecnica.php?id=15`).
2. Usa ese ID (`15`) para preguntarle a la base de datos absolutamente todo sobre ese repuesto: fotos, marca, descripción, para qué motos sirve, características y si está disponible.
3. Si el ID no existe, muestra un mensaje amable diciendo "Repuesto no encontrado".
4. Dibuja la información en pantalla como si fuera un catálogo profesional, mostrando primero la foto principal y luego los detalles.

---
---

# Documentación: `reset_password.php`

**Ubicación:** `public/reset_password.php`

---

## 1. Propósito
Es una pantalla temporal y segura que le permite a un administrador crear una nueva contraseña cuando la olvidó. A esta pantalla **solo** se puede llegar a través del enlace secreto que el sistema envió al correo del administrador.

## 2. Lógica Principal
1. Revisa la barra de direcciones buscando el "token" (ej: `reset_password.php?token=abcd1234efgh...`).
2. Verifica en la base de datos (tabla `password_resets`) si ese código secreto es válido.
3. **Si es válido:** Le muestra un formulario al usuario para que escriba su nueva contraseña. Cuando la escribe, el sistema la encripta, actualiza su perfil y borra el código secreto para que no se pueda usar dos veces.
4. **Si es inválido:** Muestra un mensaje de error y no permite cambiar nada (evitando ataques cibernéticos).

---
---

# Documentación: `registro.php` (Registro de Clientes)

**Ubicación:** `public/registro.php`

---

## 1. Propósito
Es la pantalla donde un cliente nuevo puede crear su cuenta por sí mismo para empezar a comprar repuestos y hacer seguimiento a sus pedidos.

## 2. Lógica Principal
1. Si la persona ya tiene una sesión activa, la redirige automáticamente a su panel (`views/cliente/dashboard.php`, `views/admin/dashboard.php` o `views/vendedor/dashboard.php`).
2. Muestra el formulario de registro (nombre, correo, documento, teléfono, dirección, ciudad y contraseña).
3. Al enviar el formulario, JavaScript envía los datos a `controllers/cliente_auth_action.php` (`action = 'register'`) y, si todo es válido, inicia la sesión y lleva al cliente directo a su panel.

---
---

# Documentación: `factura.php` (Comprobante Imprimible)

**Ubicación:** `public/factura.php`

---

## 1. Propósito
Genera una **factura limpia lista para imprimir o guardar como PDF** a partir de cualquier venta o pedido registrado en el sistema.

## 2. Lógica Principal
1. Verifica que exista una sesión activa (`$_SESSION['user_id']`) y lee el número de venta desde la URL (ej: `factura.php?id=12`).
2. **Regla de privacidad:** Si quien entra es un `Cliente`, el sistema comprueba que la factura pertenezca exactamente a su `id_cliente`; si intenta ver la factura de otra persona, bloquea el acceso.
3. Consulta los datos de la empresa, del cliente, del vendedor y el listado de repuestos de `DETALLE_VENTA`, y muestra un botón **"Imprimir / Guardar como PDF"** que activa `window.print()`.
