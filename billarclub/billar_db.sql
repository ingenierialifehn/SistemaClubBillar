-- Script SQL para crear la base de datos del sistema de billar
-- Autor: Sistema de Gestión de Billar Club
-- Fecha: 2024

-- Crear la base de datos


-- Crear tabla de mesas
CREATE TABLE IF NOT EXISTS mesas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_mesa VARCHAR(10) NOT NULL UNIQUE,
    descripcion VARCHAR(100),
    costo_por_hora DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado ENUM('Disponible', 'Ocupada', 'Mantenimiento') DEFAULT 'Disponible',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Crear tabla de reservas
CREATE TABLE IF NOT EXISTS reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mesa_id INT NOT NULL,
    hora_inicio TIMESTAMP NOT NULL,
    hora_fin TIMESTAMP NULL,
    estado ENUM('Iniciada', 'Finalizada', 'Cancelada') DEFAULT 'Iniciada',
    total_pago DECIMAL(10,2) NULL,
    observaciones TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (mesa_id) REFERENCES mesas(id) ON DELETE CASCADE
);

-- Crear tabla de usuarios (para futuras funcionalidades)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    rol ENUM('admin', 'empleado', 'cliente') DEFAULT 'cliente',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Crear tabla de configuraciones del sistema
CREATE TABLE IF NOT EXISTS configuraciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(50) NOT NULL UNIQUE,
    valor TEXT,
    descripcion VARCHAR(200),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo para las mesas
INSERT INTO mesas (numero_mesa, descripcion, costo_por_hora, estado) VALUES
('Mesa 1', 'Mesa de billar profesional 8 pies', 15.00, 'Disponible'),
('Mesa 2', 'Mesa de billar profesional 8 pies', 15.00, 'Disponible'),
('Mesa 3', 'Mesa de billar profesional 9 pies', 20.00, 'Disponible'),
('Mesa 4', 'Mesa de billar profesional 9 pies', 20.00, 'Disponible'),
('Mesa 5', 'Mesa de billar profesional 8 pies', 15.00, 'Disponible'),
('Mesa 6', 'Mesa de billar profesional 8 pies', 15.00, 'Disponible');

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@billarclub.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insertar configuraciones básicas del sistema
INSERT INTO configuraciones (clave, valor, descripcion) VALUES
('nombre_negocio', 'Billar Club', 'Nombre del negocio'),
('moneda', 'L.', 'Símbolo de moneda'),
('zona_horaria', 'America/Tegucigalpa', 'Zona horaria del sistema'),
('tolerancia_minutos', '5', 'Tolerancia en minutos para cobros'),
('impuesto_porcentaje', '15', 'Porcentaje de impuesto aplicable');

-- Crear índices para mejorar el rendimiento
CREATE INDEX idx_reservas_mesa_id ON reservas(mesa_id);
CREATE INDEX idx_reservas_estado ON reservas(estado);
CREATE INDEX idx_reservas_hora_inicio ON reservas(hora_inicio);
CREATE INDEX idx_mesas_estado ON mesas(estado);
CREATE INDEX idx_usuarios_email ON usuarios(email);

-- Crear vista para reportes de uso de mesas
CREATE VIEW vista_uso_mesas AS
SELECT 
    m.numero_mesa,
    m.descripcion,
    m.costo_por_hora,
    COUNT(r.id) as total_reservas,
    SUM(CASE WHEN r.estado = 'Finalizada' THEN r.total_pago ELSE 0 END) as ingresos_totales,
    AVG(CASE WHEN r.estado = 'Finalizada' THEN r.total_pago ELSE NULL END) as promedio_por_reserva
FROM mesas m
LEFT JOIN reservas r ON m.id = r.mesa_id
GROUP BY m.id, m.numero_mesa, m.descripcion, m.costo_por_hora;

-- Crear vista para reservas activas
CREATE VIEW vista_reservas_activas AS
SELECT 
    r.id,
    m.numero_mesa,
    m.descripcion,
    r.hora_inicio,
    TIMESTAMPDIFF(MINUTE, r.hora_inicio, NOW()) as minutos_transcurridos,
    ROUND((TIMESTAMPDIFF(MINUTE, r.hora_inicio, NOW()) / 60) * m.costo_por_hora, 2) as costo_actual
FROM reservas r
JOIN mesas m ON r.mesa_id = m.id
WHERE r.estado = 'Iniciada';

-- Mostrar mensaje de confirmación
SELECT 'Base de datos billar_db creada exitosamente!' as mensaje;
SELECT 'Tablas creadas: mesas, reservas, usuarios, configuraciones' as tablas;
SELECT 'Datos de ejemplo insertados' as datos;
