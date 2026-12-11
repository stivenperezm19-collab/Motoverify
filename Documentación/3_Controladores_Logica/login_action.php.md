# Documentación: `login_action.php`

**Ubicación:** `controllers/login_action.php`

---

## 1. Propósito
Este archivo es el **guardia de seguridad central** de toda la plataforma. Recibe el correo (o usuario) y la contraseña desde la pantalla de inicio de sesión, identifica qué tipo de usuario es (`Administrador`, `Vendedor` o `Cliente`), le entrega su sesión y lo envía al panel que le corresponde.

---

## 2. Lógica Principal
1. Verifica que ambos campos (correo/usuario y contraseña) no lleguen vacíos.
2. Busca primero en la tabla de personal interno (`AdministradorModel::getByUserOrEmail`).
   - Revisa si la cuenta está `'Inactivo'` para bloquear el acceso.
   - Si la contraseña coincide, guarda la sesión (`user_id`, `nombre`, `email`, `rol`) y responde en JSON la ruta de destino: `../views/admin/dashboard.php` (si es Administrador) o `../views/vendedor/dashboard.php` (si es Vendedor).
3. Si no aparece como empleado, busca en la tabla de clientes (`ClienteModel::getByEmail`).
   - Si está activo y la contraseña coincide, crea la sesión con `$_SESSION['rol'] = 'Cliente'` y `$_SESSION['is_cliente'] = true`, y lo redirige a `../views/cliente/dashboard.php`.
4. Si no coincide en ningún lado, devuelve un error en JSON (`"Usuario o contraseña incorrectos."`).

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php`, `models/AdministradorModel.php` y `models/ClienteModel.php`.
- **Es utilizado por:** El modal de inicio de sesión en `public/index.php`.

---

## 4. Fragmento de Código Clave

```php
$_SESSION['user_id'] = $user['id'];
$_SESSION['nombre'] = $user['nombre'] ?? $user['usuario'] ?? 'Usuario';
$_SESSION['email'] = $user['email'];
$_SESSION['rol'] = $user['rol'] ?? 'Administrador';

$redirect = '../views/admin/dashboard.php';
if ($_SESSION['rol'] === 'Vendedor') {
    $redirect = '../views/vendedor/dashboard.php';
}

echo json_encode(['status' => 'success', 'redirect' => $redirect]);
```
**¿Qué hace esto?**
Guarda el "gafete virtual" del usuario en `$_SESSION` y le indica al navegador a qué panel debe saltar según su rol.
