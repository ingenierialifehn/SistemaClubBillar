# Sistema de Billar - Configuración Offline

## Descripción
Este sistema ha sido configurado para funcionar completamente sin conexión a internet. Todas las dependencias externas (CSS, JavaScript, fuentes) han sido descargadas localmente.

## Archivos Descargados

### CSS
- `assets/css/bootstrap.min.css` - Framework Bootstrap 5.3.0
- `assets/css/fontawesome.min.css` - Iconos Font Awesome 6.0.0
- `assets/css/sweetalert2.min.css` - Librería SweetAlert2 para alertas

### JavaScript
- `assets/js/bootstrap.bundle.min.js` - JavaScript de Bootstrap 5.3.0
- `assets/js/sweetalert2.min.js` - JavaScript de SweetAlert2

## Estructura de Carpetas
```
billarclub/
├── assets/
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   ├── fontawesome.min.css
│   │   └── sweetalert2.min.css
│   ├── js/
│   │   ├── bootstrap.bundle.min.js
│   │   └── sweetalert2.min.js
│   └── fonts/
├── admin.php (modificado para usar archivos locales)
└── [otros archivos del sistema]
```

## Cambios Realizados

### En admin.php:
- Cambiadas las referencias de CDN a archivos locales:
  - `https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css` → `assets/css/bootstrap.min.css`
  - `https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css` → `assets/css/fontawesome.min.css`
  - `https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js` → `assets/js/bootstrap.bundle.min.js`
  - `https://cdn.jsdelivr.net/npm/sweetalert2@11` → `assets/js/sweetalert2.min.js`

## Ventajas de la Configuración Offline

1. **Funcionamiento sin internet**: El sistema funciona completamente sin conexión a internet
2. **Mayor velocidad**: Los archivos se cargan desde el servidor local, no desde CDNs externos
3. **Mayor confiabilidad**: No depende de servicios externos que puedan estar caídos
4. **Control total**: Tienes control completo sobre las versiones de las librerías

## Notas Importantes

- Todos los archivos descargados son versiones minificadas para optimizar el rendimiento
- El sistema mantiene toda su funcionalidad original
- Si necesitas actualizar alguna librería, puedes ejecutar nuevamente el script `download_assets.ps1`
- Asegúrate de que la carpeta `assets` esté incluida en tu respaldo del sistema

## Script de Descarga

Si necesitas volver a descargar las dependencias, puedes ejecutar:
```powershell
powershell -ExecutionPolicy Bypass -File download_assets.ps1
```

## Compatibilidad

El sistema es compatible con:
- XAMPP (Apache + MySQL + PHP)
- Servidores web locales
- Entornos sin conexión a internet
- Navegadores modernos (Chrome, Firefox, Safari, Edge)
