/**
 * Sistema de actualizaciones en tiempo real para el billarclub
 * Maneja AJAX polling para sincronizar estado entre dispositivos
 */

class BillarRealtimeUpdates {
    constructor() {
        this.pollingInterval = 3000; // 3 segundos
        this.isPolling = false;
        this.lastUpdate = null;
        this.retryCount = 0;
        this.maxRetries = 3;
        this.currentData = null;
        
        this.init();
    }
    
    init() {
        console.log('Iniciando sistema de actualizaciones en tiempo real...');
        this.startPolling();
        
        // Detener polling cuando la página no está visible
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.stopPolling();
            } else {
                this.startPolling();
            }
        });
        
        // Detener polling cuando la ventana se cierra
        window.addEventListener('beforeunload', () => {
            this.stopPolling();
        });
    }
    
    startPolling() {
        if (this.isPolling) return;
        
        this.isPolling = true;
        console.log('Iniciando polling cada', this.pollingInterval, 'ms');
        this.poll();
    }
    
    stopPolling() {
        this.isPolling = false;
        if (this.pollingTimer) {
            clearTimeout(this.pollingTimer);
        }
        console.log('Polling detenido');
    }
    
    async poll() {
        if (!this.isPolling) return;
        
        try {
            const response = await fetch('api_status.php', {
                method: 'GET',
                headers: {
                    'Cache-Control': 'no-cache',
                    'Pragma': 'no-cache'
                }
            });
            
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            
            const data = await response.json();
            
            if (data.success) {
                this.retryCount = 0;
                this.processUpdate(data);
            } else {
                throw new Error(data.error || 'Error desconocido');
            }
            
        } catch (error) {
            console.error('Error en polling:', error);
            this.handlePollingError();
        }
        
        // Programar siguiente polling
        if (this.isPolling) {
            this.pollingTimer = setTimeout(() => this.poll(), this.pollingInterval);
        }
    }
    
    handlePollingError() {
        this.retryCount++;
        
        // Actualizar estado de conexión
        this.updateConnectionStatus(false);
        
        if (this.retryCount >= this.maxRetries) {
            console.error('Máximo número de reintentos alcanzado. Deteniendo polling.');
            this.stopPolling();
            
            // Mostrar notificación de error al usuario
            this.showErrorNotification('Error de conexión. Las actualizaciones automáticas se han detenido.');
            return;
        }
        
        // Aumentar intervalo en caso de error
        const backoffInterval = this.pollingInterval * Math.pow(2, this.retryCount);
        console.log(`Reintentando en ${backoffInterval}ms (intento ${this.retryCount}/${this.maxRetries})`);
        
        if (this.isPolling) {
            this.pollingTimer = setTimeout(() => this.poll(), backoffInterval);
        }
    }
    
    processUpdate(data) {
        // Verificar si hay cambios significativos
        if (this.hasSignificantChanges(data)) {
            console.log('Cambios detectados, actualizando interfaz...');
            this.updateInterface(data);
            this.lastUpdate = data.timestamp;
        }
        
        this.currentData = data;
        
        // Actualizar estado de conexión
        this.updateConnectionStatus(true);
        
        // Actualizar contador de tiempo
        this.updateLastUpdateTime();
    }
    
    hasSignificantChanges(newData) {
        if (!this.currentData) return true;
        
        // Comparar estado de las mesas
        const currentMesas = this.currentData.mesas;
        const newMesas = newData.mesas;
        
        if (currentMesas.length !== newMesas.length) return true;
        
        for (let i = 0; i < currentMesas.length; i++) {
            const currentMesa = currentMesas[i];
            const newMesa = newMesas[i];
            
            // Verificar cambios importantes que requieren recarga
            if (
                currentMesa.estado_actual !== newMesa.estado_actual ||
                currentMesa.reserva_id !== newMesa.reserva_id
            ) {
                // Cambio de estado o nueva reserva - recargar página
                console.log(`Cambio significativo detectado en mesa ${newMesa.numero_mesa}: ${currentMesa.estado_actual} -> ${newMesa.estado_actual}`);
                this.reloadPage();
                return false; // No procesar más cambios
            }
            
            // Verificar cambios menores que se pueden actualizar sin recarga
            if (
                currentMesa.estado_pausa !== newMesa.estado_pausa ||
                currentMesa.costo_por_hora !== newMesa.costo_por_hora
            ) {
                return true;
            }
        }
        
        return false;
    }
    
    updateInterface(data) {
        // Actualizar contadores globales
        this.updateGlobalCounters(data);
        
        // Actualizar solo datos menores (tiempo, costo, estado de pausa)
        data.mesas.forEach(mesa => {
            this.updateMesaMinorData(mesa);
        });
        
        // Mostrar notificación de actualización
        this.showUpdateNotification();
    }
    
    updateGlobalCounters(data) {
        // Actualizar contadores si existen en la interfaz
        const counters = {
            'total-mesas': data.total_mesas,
            'mesas-ocupadas': data.mesas_ocupadas,
            'mesas-disponibles': data.mesas_disponibles,
            'mesas-mantenimiento': data.mesas_mantenimiento
        };
        
        Object.entries(counters).forEach(([id, value]) => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = value;
            }
        });
    }
    
    updateMesaMinorData(mesa) {
        const mesaCard = document.querySelector(`[data-mesa-id="${mesa.id}"]`)?.closest('.mesa-card');
        if (!mesaCard) return;
        
        // Solo actualizar datos menores que no afectan los botones
        if (mesa.estado_actual === 'Ocupada' && mesa.hora_inicio) {
            this.updateMesaTimeAndCost(mesaCard, mesa);
            this.updatePauseBadge(mesaCard, mesa);
        }
    }
    
    
    updateMesaTimeAndCost(mesaCard, mesa) {
        // Actualizar tiempo transcurrido
        const tiempoElement = mesaCard.querySelector('[id^="tiempo-"]');
        if (tiempoElement && mesa.tiempo_transcurrido) {
            tiempoElement.textContent = mesa.tiempo_transcurrido;
            tiempoElement.setAttribute('data-hora-inicio', mesa.hora_inicio);
            tiempoElement.setAttribute('data-tiempo-pausado', mesa.tiempo_pausado);
            tiempoElement.setAttribute('data-estado-pausa', mesa.estado_pausa);
        }
        
        // Actualizar costo actual
        const costoElement = mesaCard.querySelector('[id^="costo-"]');
        if (costoElement && mesa.costo_actual !== undefined) {
            costoElement.textContent = `L. ${mesa.costo_actual.toFixed(2)}`;
            costoElement.setAttribute('data-costo-por-hora', mesa.costo_por_hora);
        }
        
        // Actualizar badge de pausa
        this.updatePauseBadge(mesaCard, mesa);
    }
    
    updatePauseBadge(mesaCard, mesa) {
        const tiempoActual = mesaCard.querySelector('.tiempo-actual');
        const existingBadge = tiempoActual?.querySelector('.badge.bg-warning');
        
        if (mesa.estado_pausa === 'Pausada') {
            if (!existingBadge && tiempoActual) {
                const badge = document.createElement('span');
                badge.className = 'badge bg-warning text-dark ms-2';
                badge.textContent = 'PAUSADA';
                tiempoActual.appendChild(badge);
            }
        } else {
            if (existingBadge) {
                existingBadge.remove();
            }
        }
    }
    
    
    showUpdateNotification() {
        // Mostrar notificación sutil de actualización
        const notification = document.createElement('div');
        notification.className = 'update-notification';
        notification.innerHTML = '<i class="fas fa-sync-alt"></i> Actualizado';
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(46, 204, 113, 0.9);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
        `;
        
        document.body.appendChild(notification);
        
        // Animar entrada
        setTimeout(() => {
            notification.style.opacity = '1';
        }, 100);
        
        // Remover después de 2 segundos
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 2000);
    }
    
    showErrorNotification(message) {
        // Mostrar notificación de error
        const notification = document.createElement('div');
        notification.className = 'error-notification';
        notification.innerHTML = `<i class="fas fa-exclamation-triangle"></i> ${message}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(231, 76, 60, 0.9);
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            font-size: 14px;
            z-index: 9999;
            max-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        `;
        
        document.body.appendChild(notification);
        
        // Remover después de 5 segundos
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 5000);
    }
    
    // Método público para forzar actualización
    forceUpdate() {
        console.log('Forzando actualización...');
        this.poll();
    }
    
    // Método público para cambiar intervalo de polling
    setPollingInterval(interval) {
        this.pollingInterval = interval;
        console.log('Intervalo de polling cambiado a', interval, 'ms');
    }
    
    // Actualizar estado de conexión en la interfaz
    updateConnectionStatus(isConnected) {
        const statusElement = document.getElementById('connection-status');
        if (statusElement) {
            if (isConnected) {
                statusElement.className = 'badge bg-success';
                statusElement.innerHTML = '<i class="fas fa-wifi me-1"></i>Conectado';
            } else {
                statusElement.className = 'badge bg-danger';
                statusElement.innerHTML = '<i class="fas fa-wifi-slash me-1"></i>Desconectado';
            }
        }
    }
    
    // Actualizar tiempo de última actualización
    updateLastUpdateTime() {
        const updateTimeElement = document.getElementById('update-time');
        if (updateTimeElement) {
            updateTimeElement.textContent = '0';
        }
        
        // Reiniciar contador de tiempo
        if (window.lastUpdateTime) {
            window.lastUpdateTime = Date.now();
        }
    }
    
    // Recargar página cuando hay cambios significativos
    reloadPage() {
        console.log('Recargando página debido a cambios significativos...');
        // Mostrar notificación antes de recargar
        this.showReloadNotification();
        
        // Recargar después de un breve delay
        setTimeout(() => {
            window.location.reload();
        }, 1000);
    }
    
    // Mostrar notificación de recarga
    showReloadNotification() {
        const notification = document.createElement('div');
        notification.className = 'reload-notification';
        notification.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Actualizando interfaz...';
        notification.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(52, 152, 219, 0.95);
            color: white;
            padding: 20px 30px;
            border-radius: 10px;
            font-size: 16px;
            z-index: 10000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        `;
        
        document.body.appendChild(notification);
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    window.billarRealtime = new BillarRealtimeUpdates();
});

// Exportar para uso global
window.BillarRealtimeUpdates = BillarRealtimeUpdates;
