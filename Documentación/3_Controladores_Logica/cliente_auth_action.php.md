# Documentación: `cliente_auth_action.php`

**Ubicación:** `controllers/cliente_auth_action.php`

---

## 1. Propósito
Es la **ventanilla de registro** para nuevos clientes. Permite que cualquier persona cree su propia cuenta desde la web pública sin intervención de un administrador.

---

## 2. Lógica Principal
1. Recibe los datos del formulario (`action = 'register'`): nombre, correo, contraseña, confirmación, documento, teléfono, dirección y ciudad.
2. Valida que el nombre tenga al menos 3 caracteres, el correo tenga formato válido y la contraseña tenga mínimo 6 caracteres y coincida con la confirmación.
3. Revisa que el correo no exista ni en la tabla `CLIENTE` ni en la tabla `ADMINISTRADOR` (para evitar cuentas duplicadas).
4. Encripta la contraseña con `password_hash()`.
5. Llama a `ClienteModel::create(...)`, que asigna automáticamente el rol `Cliente`.
6. Inicia la sesión automáticamente para que el nuevo cliente entre directo a `../views/cliente/dashboard.php` sin tener que volver a escribir su clave.

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php`, `models/ClienteModel.php`, `models/AdministradorModel.php`.
- **Es utilizado por:** `public/registro.php` y el modal de registro en `public/index.php`.
