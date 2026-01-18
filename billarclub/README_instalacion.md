# Sistema de Gestión de Billar Club - Instalación

## Requisitos Previos

- XAMPP (Apache + MySQL + PHP)
- MySQL 5.7 o superior
- PHP 7.4 o superior

## Instalación de la Base de Datos

### Opción 1: Usando phpMyAdmin

1. Abre tu navegador y ve a `http://localhost/phpmyadmin`
2. Inicia sesión con las credenciales de MySQL (por defecto: usuario `root`, contraseña vacía)
3. Ve a la pestaña "SQL"
4. Copia y pega todo el contenido del archivo `billar_db.sql`
5. Haz clic en "Continuar" para ejecutar el script

### Opción 2: Usando línea de comandos

1. Abre una terminal/cmd
2. Navega al directorio de MySQL (ejemplo: `C:\xampp\mysql\bin`)
3. Ejecuta el siguiente comando:
   ```bash
   mysql -u root -p < C:\xampp\htdocs\AplicacionesJFCC\billarclub\billar_db.sql
   ```

### Opción 3: Usando MySQL Workbench

1. Abre MySQL Workbench
2. Conéctate a tu servidor MySQL
3. Abre el archivo `billar_db.sql`
4. Ejecuta el script completo

## Configuración de la Aplicación

### 1. Verificar configuración de conexión

Edita el archivo `conexion.php` y verifica que los datos de conexión sean correctos:

```php
$host = 'localhost:3306';  // Puerto por defecto de MySQL en XAMPP
$db = 'billar_db';         // Nombre de la base de datos
$user = 'root';            // Usuario de MySQL
$pass = '';                // Contraseña (vacía por defecto en XAMPP)
```

### 2. Configurar zona horaria

El sistema está configurado para usar la zona horaria de Honduras (`America/Tegucigalpa`). Si necesitas cambiarla, modifica la línea en los archivos PHP:

```php
date_default_timezone_set('America/Tegucigalpa');
```

## Estructura de la Base de Datos

### Tablas Creadas

1. **mesas**: Almacena información de las mesas de billar
   - `id`: Identificador único
   - `numero_mesa`: Número de la mesa
   - `descripcion`: Descripción de la mesa
   - `costo_por_hora`: Precio por hora de uso
   - `estado`: Estado actual (Disponible/Ocupada/Mantenimiento)

2. **reservas**: Registra las reservas y uso de mesas
   - `id`: Identificador único
   - `mesa_id`: Referencia a la mesa
   - `hora_inicio`: Hora de inicio de la reserva
   - `hora_fin`: Hora de finalización
   - `estado`: Estado de la reserva (Iniciada/Finalizada/Cancelada)
   - `total_pago`: Monto total a pagar

3. **usuarios**: Gestión de usuarios del sistema
   - `id`: Identificador único
   - `nombre`: Nombre del usuario
   - `email`: Correo electrónico
   - `password`: Contraseña (hasheada)
   - `rol`: Rol del usuario (admin/empleado/cliente)

4. **configuraciones**: Configuraciones del sistema
   - `clave`: Clave de configuración
   - `valor`: Valor de la configuración
   - `descripcion`: Descripción de la configuración

### Datos de Ejemplo Incluidos

- **6 mesas de billar** con diferentes precios (L. 15.00 y L. 20.00 por hora)
- **Usuario administrador** por defecto:
  - Email: `admin@billarclub.com`
  - Contraseña: `password` (hasheada)
- **Configuraciones básicas** del sistema

### Vistas Creadas

1. **vista_uso_mesas**: Reporte de uso y ingresos por mesa
2. **vista_reservas_activas**: Reservas actualmente activas con tiempo transcurrido

## Verificación de la Instalación

1. Ejecuta el script SQL
2. Verifica que se haya creado la base de datos `billar_db`
3. Confirma que todas las tablas estén presentes
4. Verifica que los datos de ejemplo se hayan insertado correctamente

## Comandos de Verificación

```sql
-- Verificar que la base de datos existe
SHOW DATABASES;

-- Usar la base de datos
USE billar_db;

-- Verificar tablas creadas
SHOW TABLES;

-- Verificar datos de mesas
SELECT * FROM mesas;

-- Verificar configuraciones
SELECT * FROM configuraciones;
```

## Solución de Problemas

### Error de conexión
- Verifica que MySQL esté ejecutándose en XAMPP
- Confirma las credenciales en `conexion.php`
- Asegúrate de que el puerto 3306 esté disponible

### Error de permisos
- Asegúrate de que el usuario tenga permisos para crear bases de datos
- En XAMPP, el usuario `root` tiene todos los permisos por defecto

### Error de zona horaria
- Verifica que la zona horaria esté configurada correctamente en MySQL
- Puedes ejecutar: `SET time_zone = 'America/Tegucigalpa';`

## Próximos Pasos

1. Configurar el panel de administración
2. Personalizar las configuraciones del sistema
3. Agregar más usuarios según sea necesario
4. Configurar respaldos automáticos de la base de datos

---

**Nota**: Este script es compatible con MySQL 5.7+ y MariaDB 10.2+. Para versiones anteriores, puede ser necesario ajustar la sintaxis.
