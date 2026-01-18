-- Corregir el nombre del sistema de "Billares La RepÃºblica" a "Club de Billar La República"
UPDATE system_info 
SET meta_value = 'Club de Billar La República' 
WHERE meta_field = 'name';

-- También actualizar el short_name para consistencia
UPDATE system_info 
SET meta_value = 'ClubBillarLaRepublica' 
WHERE meta_field = 'short_name';
