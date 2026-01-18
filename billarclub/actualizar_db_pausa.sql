-- Script para agregar funcionalidad de pausa a las reservas
USE billar_db;

-- Agregar campos para manejo de pausas
ALTER TABLE reservas 
ADD COLUMN tiempo_pausado INT DEFAULT 0 COMMENT 'Tiempo total pausado en segundos',
ADD COLUMN ultima_pausa TIMESTAMP NULL COMMENT 'Hora de la última pausa',
ADD COLUMN estado_pausa ENUM('Activa', 'Pausada') DEFAULT 'Activa' COMMENT 'Estado de pausa de la reserva';

-- Crear tabla para registrar pausas individuales
CREATE TABLE IF NOT EXISTS pausas_reserva (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reserva_id INT NOT NULL,
    hora_inicio_pausa TIMESTAMP NOT NULL,
    hora_fin_pausa TIMESTAMP NULL,
    duracion_segundos INT NULL,
    motivo VARCHAR(100) DEFAULT 'Pausa manual',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reserva_id) REFERENCES reservas(id) ON DELETE CASCADE
);

-- Crear índices para optimizar consultas
CREATE INDEX idx_reservas_estado_pausa ON reservas(estado_pausa);
CREATE INDEX idx_pausas_reserva_id ON pausas_reserva(reserva_id);
CREATE INDEX idx_pausas_fecha ON pausas_reserva(hora_inicio_pausa, hora_fin_pausa);

-- Vista para calcular tiempo real de uso (excluyendo pausas)
CREATE OR REPLACE VIEW vista_tiempo_real AS
SELECT 
    r.id,
    r.mesa_id,
    r.hora_inicio,
    r.hora_fin,
    r.estado,
    r.estado_pausa,
    r.tiempo_pausado,
    CASE 
        WHEN r.estado = 'Iniciada' THEN 
            TIMESTAMPDIFF(SECOND, r.hora_inicio, NOW()) - COALESCE(r.tiempo_pausado, 0)
        WHEN r.estado = 'Finalizada' AND r.hora_fin IS NOT NULL THEN
            TIMESTAMPDIFF(SECOND, r.hora_inicio, r.hora_fin) - COALESCE(r.tiempo_pausado, 0)
        ELSE 0
    END as tiempo_uso_segundos,
    CASE 
        WHEN r.estado = 'Iniciada' THEN 
            SEC_TO_TIME(TIMESTAMPDIFF(SECOND, r.hora_inicio, NOW()) - COALESCE(r.tiempo_pausado, 0))
        WHEN r.estado = 'Finalizada' AND r.hora_fin IS NOT NULL THEN
            SEC_TO_TIME(TIMESTAMPDIFF(SECOND, r.hora_inicio, r.hora_fin) - COALESCE(r.tiempo_pausado, 0))
        ELSE '00:00:00'
    END as tiempo_uso_formateado
FROM reservas r;

SELECT 'Base de datos actualizada para soportar pausas' as mensaje;
