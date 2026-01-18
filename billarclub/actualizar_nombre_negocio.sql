-- Script para actualizar el nombre del negocio
-- Ejecutar este script en la base de datos para cambiar el nombre

-- Verificar si existe la configuración del nombre del negocio
INSERT INTO configuraciones (clave, valor, descripcion) 
VALUES ('nombre_negocio', 'Club de Billar la República', 'Nombre del establecimiento')
ON DUPLICATE KEY UPDATE 
valor = 'Club de Billar la República',
descripcion = 'Nombre del establecimiento';

-- Verificar que se actualizó correctamente
SELECT * FROM configuraciones WHERE clave = 'nombre_negocio';
