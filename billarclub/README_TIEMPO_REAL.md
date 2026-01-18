# Sistema de Tiempo Real - Billar Club

## Descripción
El sistema de tiempo real permite que el billarclub se actualice automáticamente en todos los dispositivos conectados (computadora y teléfono) sin necesidad de recargar la página.

## Características

### ✅ Actualizaciones Automáticas
- **AJAX Polling**: El sistema consulta el servidor cada 3 segundos para obtener el estado actual
- **Sincronización**: Todos los dispositivos muestran la misma información en tiempo real
- **Detección de Cambios**: Solo actualiza la interfaz cuando hay cambios significativos

### ✅ Indicadores de Estado
- **Estado de Conexión**: Muestra si el sistema está conectado o desconectado
- **Última Actualización**: Contador que muestra cuándo fue la última actualización
- **Notificaciones**: Alertas visuales cuando hay actualizaciones o errores

### ✅ Funcionalidades Sincronizadas
- **Cambios de estado de mesas** (Disponible ↔ Ocupada) - Recarga automática
- **Inicio de reservas** - Recarga automática
- **Finalizar reservas** - Recarga automática
- **Pausar/Reanudar reservas** - Actualización en tiempo real
- **Actualización de precios** - Actualización en tiempo real
- **Registros manuales** - Recarga automática

### 🔄 Estrategia de Actualización
- **Cambios Mayores**: Recarga automática de la página (nuevas reservas, cambios de estado)
- **Cambios Menores**: Actualización en tiempo real (tiempo transcurrido, estado de pausa)
- **Sin Duplicación**: Los botones se mantienen únicos y funcionales

## Archivos del Sistema

### Archivos Principales
- `api_status.php` - Endpoint que proporciona el estado actual de todas las mesas
- `assets/js/realtime-updates.js` - Clase JavaScript que maneja el polling y actualizaciones
- `admin.php` - Interfaz principal actualizada con el sistema de tiempo real

### Archivos de Prueba
- `test_realtime.html` - Página de prueba para verificar el funcionamiento del sistema
- `test_botones.html` - Página de prueba para verificar que no hay botones duplicados

## Cómo Funciona

### 1. Inicialización
```javascript
// El sistema se inicializa automáticamente cuando se carga la página
window.billarRealtime = new BillarRealtimeUpdates();
```

### 2. Polling Automático
- Cada 3 segundos se hace una petición a `api_status.php`
- Se compara con los datos anteriores para detectar cambios
- **Cambios Mayores**: Recarga automática de la página
- **Cambios Menores**: Actualización en tiempo real sin recarga

### 3. Manejo de Errores
- Si hay un error de conexión, se reintenta con backoff exponencial
- Después de 3 intentos fallidos, se detiene el polling
- Se muestra una notificación de error al usuario

### 4. Optimizaciones
- **Pausa Automática**: El polling se detiene cuando la página no está visible
- **Reinicio Automático**: Se reanuda cuando la página vuelve a ser visible
- **Limpieza**: Se detiene el polling cuando se cierra la ventana

## Configuración

### Cambiar Intervalo de Polling
```javascript
// Cambiar a 5 segundos
window.billarRealtime.setPollingInterval(5000);
```

### Forzar Actualización
```javascript
// Actualizar inmediatamente
window.billarRealtime.forceUpdate();
```

### Detener/Iniciar Polling
```javascript
// Detener
window.billarRealtime.stopPolling();

// Iniciar
window.billarRealtime.startPolling();
```

## API Endpoint

### GET /api_status.php
Retorna el estado actual de todas las mesas en formato JSON:

```json
{
  "success": true,
  "timestamp": 1703123456,
  "nombre_negocio": "Billar Club",
  "mesas": [
    {
      "id": 1,
      "numero_mesa": "Mesa 1",
      "estado_actual": "Ocupada",
      "reserva_id": 123,
      "hora_inicio": "2023-12-21 10:30:00",
      "estado_pausa": "Activa",
      "tiempo_pausado": 0,
      "tiempo_transcurrido": "01:23:45",
      "costo_actual": 20.75
    }
  ],
  "total_mesas": 6,
  "mesas_ocupadas": 2,
  "mesas_disponibles": 3,
  "mesas_mantenimiento": 1
}
```

## Pruebas

### Páginas de Prueba

**`test_realtime.html`** - Prueba completa del sistema:
- Ver el estado del sistema en tiempo real
- Probar controles manuales
- Ver logs de actividad
- Verificar datos de la API

**`test_botones.html`** - Prueba de botones únicos:
- Verificar que no hay botones duplicados
- Simular polling para probar el comportamiento
- Verificar que el sistema no interfiere con los botones existentes

### Pruebas de Sincronización
1. Abre `admin.php` en la computadora
2. Abre `admin.php` en el teléfono (misma red)
3. Realiza una acción en un dispositivo
4. Verifica que se refleje automáticamente en el otro

## Solución de Problemas

### El sistema no se actualiza
1. Verifica que `api_status.php` esté accesible
2. Revisa la consola del navegador para errores
3. Verifica la conexión a la base de datos

### Errores de conexión
1. El sistema reintenta automáticamente
2. Si persiste, verifica la configuración de la base de datos
3. Revisa los logs del servidor web

### Rendimiento lento
1. Aumenta el intervalo de polling:
   ```javascript
   window.billarRealtime.setPollingInterval(5000); // 5 segundos
   ```
2. Verifica que no haya demasiadas peticiones simultáneas

## Compatibilidad

### Navegadores Soportados
- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

### Dispositivos
- Computadoras de escritorio
- Tablets
- Teléfonos móviles
- Cualquier dispositivo con navegador web moderno

## Seguridad

- El endpoint `api_status.php` solo proporciona información de lectura
- No se exponen datos sensibles
- Las peticiones incluyen headers de CORS apropiados
- No se almacenan datos en el cliente

## Mantenimiento

### Monitoreo
- Revisa regularmente los logs del servidor
- Monitorea el rendimiento de la base de datos
- Verifica que el polling no esté causando sobrecarga

### Actualizaciones
- El sistema es compatible con futuras actualizaciones
- Se puede extender fácilmente con nuevas funcionalidades
- La API es versionada para compatibilidad

---

**Nota**: Este sistema está diseñado para funcionar en una red local. Para uso en internet, considera implementar autenticación y medidas de seguridad adicionales.
