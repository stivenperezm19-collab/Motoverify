# Documentación: `ClienteModel.php`

**Ubicación:** `models/ClienteModel.php`

---

## 1. Propósito
Este archivo es el **archivador exclusivo de los clientes**. Se encarga de registrar nuevas cuentas de clientes, buscarlos por su correo o ID para permitirles iniciar sesión, actualizar sus datos de contacto y calcular las estadísticas que aparecen en su panel principal.

---

## 2. Lógica Principal (Métodos principales)
- **`getById($id)` y `getByEmail($correo)`:** Buscan la ficha completa de un cliente en la tabla `CLIENTE` junto con su rol (`Cliente`). `getByEmail` también trae su contraseña encriptada (`clave_hash`) para poder verificarla en el login.
- **`emailExists($correo, $exclude_id)`:** Revisa si un correo ya está registrado antes de crear una cuenta nueva, evitando cuentas duplicadas.
- **`create(...)`:** Guarda un cliente nuevo asignándole siempre el rol `3` (`Cliente`) y estado `'Activo'` desde el servidor (así nadie puede manipular el formulario para registrarse como administrador).
- **`updateProfile(...)`:** Actualiza nombre, teléfono, documento, dirección, ciudad y, si el usuario escribió una nueva contraseña, también la actualiza.
- **`getEstadisticas($id_cliente)`:** Cuenta cuántos pedidos ha hecho el cliente, cuánto ha gastado en total y cuántos pedidos tiene pendientes o entregados.

---

## 3. Relación con Otros Archivos
- **Depende de:** La conexión a la base de datos (`config/database.php`).
- **Es utilizado por:**
  - `controllers/login_action.php` (cuando un cliente inicia sesión).
  - `controllers/cliente_auth_action.php` (cuando un cliente se registra).
  - `controllers/cliente_perfil_action.php` (cuando actualiza su perfil).
  - `views/cliente/dashboard.php` y `views/cliente/perfil.php` (para mostrar sus estadísticas y datos).

---

## 4. Fragmento de Código Clave

```php
public function create($nombre, $correo, $passwordHash, $documento = null, $telefono = null, $direccion = null, $ciudad = null) {
    $id_rol = 3; // Rol Cliente garantizado en el backend (evita escalado de privilegios)
    $estado = 'Activo';

    $query = "INSERT INTO CLIENTE (nombre, correo, clave_hash, documento, telefono, direccion, ciudad, id_rol, estado) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $this->conn->prepare($query)) {
        $stmt->bind_param("sssssssis", $nombre, $correo, $passwordHash, $documento, $telefono, $direccion, $ciudad, $id_rol, $estado);
        if ($stmt->execute()) {
            return $stmt->insert_id;
        }
    }
    return false;
}
```
**¿Qué hace esto?**
Inserta al nuevo cliente usando consultas preparadas (`prepare` y `bind_param`) para evitar ataques de inyección SQL y fuerza el rol `3` (`Cliente`) directamente en el código del servidor.
