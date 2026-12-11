# Documentación: `cliente_perfil_action.php`

**Ubicación:** `controllers/cliente_perfil_action.php`

---

## 1. Propósito
Permite a un cliente autenticado **actualizar su información personal** (nombre, documento, teléfono, dirección, ciudad) y cambiar su contraseña de forma segura.

---

## 2. Lógica Principal
1. Comprueba que haya una sesión activa con rol `'Cliente'`.
2. Valida que el nombre completo no esté vacío.
3. Si el cliente escribió una nueva contraseña (`new_password`), exige que escriba su contraseña actual (`current_password`), la verifica con `password_verify()`, revisa que la nueva tenga al menos 6 caracteres y coincida con la confirmación.
4. Llama a `ClienteModel::updateProfile(...)` y actualiza `$_SESSION['nombre']` para que el nuevo nombre se refleje de inmediato en la barra superior.

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php` y `models/ClienteModel.php`.
- **Es utilizado por:** `views/cliente/perfil.php`.
