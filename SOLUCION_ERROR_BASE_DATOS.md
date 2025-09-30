# 🔧 Solución al Error de Base de Datos

## ❌ Error Actual
```
Fatal error: Uncaught mysqli_sql_exception: Unknown database 'tienda'
```

## ✅ Solución Paso a Paso

### Opción 1: Configuración Automática (Recomendada)

1. **Abre tu navegador** y ve a:
   ```
   http://localhost/TiendaMK/setup_database.php
   ```

2. **Ejecuta el script** - Esto creará automáticamente:
   - La base de datos `tienda`
   - Las tablas `productos` y `usuarios`
   - Productos de ejemplo
   - Usuario administrador

3. **Verifica que todo funcione** - Deberías ver mensajes de éxito

4. **Accede a la página de productos**:
   ```
   http://localhost/TiendaMK/admin/productos.php
   ```

### Opción 2: Configuración Manual (Si la automática falla)

#### Paso 1: Abrir phpMyAdmin
1. Ve a `http://localhost/phpmyadmin` (o el puerto que uses)
2. Inicia sesión con usuario `root` (sin contraseña por defecto)

#### Paso 2: Crear Base de Datos
1. Haz clic en "Nueva" en el panel izquierdo
2. Nombre de la base de datos: `tienda`
3. Cotejamiento: `utf8mb4_general_ci`
4. Haz clic en "Crear"

#### Paso 3: Importar Estructura
1. Selecciona la base de datos `tienda`
2. Ve a la pestaña "Importar"
3. Selecciona el archivo `tienda.sql`
4. Haz clic en "Continuar"

#### Paso 4: Insertar Productos
1. Ve a la pestaña "SQL"
2. Copia y pega el contenido de `insertar_productos.sql`
3. Haz clic en "Continuar"

### Opción 3: Usando MySQL Command Line

Si prefieres usar la línea de comandos:

```bash
# Conectar a MySQL
mysql -u root -p

# Ejecutar el script completo
source setup_database.sql;
```

## 🔍 Verificación

### Verificar que la Base de Datos Existe
```sql
SHOW DATABASES;
```
Deberías ver `tienda` en la lista.

### Verificar las Tablas
```sql
USE tienda;
SHOW TABLES;
```
Deberías ver `productos` y `usuarios`.

### Verificar Productos
```sql
SELECT COUNT(*) FROM productos;
```
Debería mostrar un número mayor a 0.

## 🛠️ Solución de Problemas Comunes

### Error: "Access denied for user 'root'"
**Solución:**
1. Verifica que MySQL esté ejecutándose
2. Si usas contraseña, modifica `includes/db.php`:
   ```php
   $pass = 'tu_contraseña';
   ```

### Error: "Connection refused"
**Solución:**
1. Verifica que MySQL esté iniciado en XAMPP/Laragon
2. Verifica el puerto (por defecto 3306)

### Error: "Can't connect to MySQL server"
**Solución:**
1. Reinicia el servicio MySQL
2. Verifica que no haya otro MySQL ejecutándose

### Error: "Table doesn't exist"
**Solución:**
1. Ejecuta el script de configuración automática
2. O importa manualmente el archivo `tienda.sql`

## 📁 Archivos Importantes

- `setup_database.php` - Script de configuración automática
- `setup_database.sql` - Script SQL completo
- `tienda.sql` - Estructura de la base de datos
- `insertar_productos.sql` - Productos de ejemplo
- `includes/db.php` - Configuración de conexión

## 🎯 Resultado Esperado

Después de seguir estos pasos, deberías poder acceder a:
- `http://localhost/TiendaMK/admin/productos.php` - Página de productos funcionando
- `http://localhost/TiendaMK/index.php` - Página principal

## 📞 Si Necesitas Ayuda

1. **Verifica los logs** de error de PHP
2. **Revisa la consola** del navegador (F12)
3. **Confirma** que MySQL esté ejecutándose
4. **Verifica** que no haya conflictos de puertos

---

**¡La página de productos debería funcionar perfectamente después de estos pasos!** 🎉 