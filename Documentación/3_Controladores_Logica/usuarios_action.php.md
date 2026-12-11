# Documentación: `usuarios_action.php`

**Ubicación:** `controllers/usuarios_action.php`

---

## 1. Propósito
Es el **administrador de personal** del sistema. Permite únicamente al rol `Administrador` crear nuevas cuentas internas (otros administradores o vendedores), editarlas y activar o desactivar su acceso.

---

## 2. Lógica Principal
1. **Seguridad estricta:** Si quien llama al archivo no tiene `$_SESSION['rol'] === 'Administrador'`, rechaza la petición de inmediato.
2. **`create`:** Valida que no falten datos, comprueba que el correo no esté repetido, encripta la contraseña con `password_hash()` y crea el usuario con el rol elegido (`Administrador` o `Vendedor`).
3. **`update`:** Actualiza nombre, correo, rol y opcionalmente la contraseña si se escribió una nueva.
4. **`toggle_status`:** Cambia el estado entre `'Activo'` e `'Inactivo'`, con **dos candados de seguridad**:
   - No permite que un administrador se desactive a sí mismo.
   - No permite desactivar al último administrador activo del sistema (para que nadie quede fuera por accidente).

---

## 3. Relación con Otros Archivos
- **Depende de:** `config/database.php` y `models/AdministradorModel.php`.
- **Es utilizado por:** `views/admin/usuarios.php`.
