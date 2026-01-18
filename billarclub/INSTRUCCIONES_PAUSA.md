# 🎱 Funcionalidad de Pausa - Sistema de Billar

## ✅ Funcionalidad Implementada

Se ha agregado la funcionalidad de **pausar y reanudar** reservas al sistema de billar. Esto permite:

- **Pausar el tiempo** cuando hay cortes de luz
- **Tomar breaks** sin afectar la cuenta
- **Mantener la integridad** del tiempo facturado

## 📋 Pasos de Instalación

### 1. Actualizar la Base de Datos

Ejecuta el script SQL para agregar los campos necesarios:

```sql
-- Ejecutar en phpMyAdmin o línea de comandos
SOURCE actualizar_db_pausa.sql;
```

O copia y pega el contenido de `actualizar_db_pausa.sql` en phpMyAdmin.

### 2. Archivos Nuevos/Creados

- ✅ `pausar.php` - Maneja pausas y reanudaciones
- ✅ `actualizar_db_pausa.sql` - Script de actualización de BD
- ✅ `INSTRUCCIONES_PAUSA.md` - Este archivo

### 3. Archivos Modificados

- ✅ `config.php` - Funciones actualizadas para considerar pausas
- ✅ `admin.php` - Interfaz con botones de pausa/reanudar
- ✅ `finalizar.php` - Cálculo de tiempo considerando pausas

## 🎯 Cómo Funciona

### Estados de una Reserva:
1. **Activa** - El tiempo corre normalmente
2. **Pausada** - El tiempo se detiene temporalmente

### Botones Disponibles:
- **🟡 Pausar** - Detiene el tiempo (naranja)
- **🔵 Reanudar** - Continúa el tiempo (azul)
- **🔴 Finalizar** - Termina la reserva (rojo)

### Cálculo de Tiempo:
```
Tiempo Real = Tiempo Total - Tiempo Pausado
```

## 🔧 Características Técnicas

### Base de Datos:
- **Tabla `reservas`**: Nuevos campos para pausas
- **Tabla `pausas_reserva`**: Registro detallado de cada pausa
- **Vista `vista_tiempo_real`**: Cálculo automático de tiempo real

### Interfaz:
- **Botones dinámicos** que cambian según el estado
- **Indicador visual** "PAUSADA" cuando está pausada
- **SweetAlert** para confirmaciones
- **Tiempo en tiempo real** que se actualiza cada segundo

## 🚀 Casos de Uso

### 1. Corte de Luz:
1. Cliente está jugando
2. Se va la luz
3. **Pausar** la reserva
4. Cuando regresa la luz, **Reanudar**
5. El tiempo continúa desde donde se pausó

### 2. Break/Descanso:
1. Cliente quiere tomar un descanso
2. **Pausar** la reserva
3. Cliente regresa
4. **Reanudar** la reserva
5. Solo se cobra el tiempo real de juego

### 3. Mantenimiento:
1. Mesa necesita mantenimiento
2. **Pausar** la reserva
3. Se arregla la mesa
4. **Reanudar** la reserva
5. Cliente no paga por el tiempo de mantenimiento

## 📊 Reportes

El sistema registra:
- **Hora de inicio** de cada pausa
- **Hora de fin** de cada pausa
- **Duración** de cada pausa
- **Motivo** de la pausa
- **Tiempo total pausado** por reserva

## ⚠️ Notas Importantes

1. **Solo una pausa activa** por reserva a la vez
2. **El tiempo se pausa inmediatamente** al hacer clic
3. **Los cálculos son precisos** hasta el segundo
4. **Se mantiene historial** de todas las pausas
5. **Compatible** con el sistema existente

## 🎉 ¡Listo!

Una vez ejecutado el script SQL, la funcionalidad estará disponible inmediatamente. Los botones aparecerán automáticamente en las mesas ocupadas.
