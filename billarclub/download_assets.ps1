# Script para descargar dependencias externas
Write-Host "Descargando dependencias..." -ForegroundColor Green

# Crear directorios si no existen
if (!(Test-Path "assets\css")) { New-Item -ItemType Directory -Path "assets\css" -Force }
if (!(Test-Path "assets\js")) { New-Item -ItemType Directory -Path "assets\js" -Force }
if (!(Test-Path "assets\fonts")) { New-Item -ItemType Directory -Path "assets\fonts" -Force }

# Descargar Bootstrap CSS
Write-Host "Descargando Bootstrap CSS..." -ForegroundColor Yellow
try {
    Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" -OutFile "assets\css\bootstrap.min.css"
    Write-Host "Bootstrap CSS descargado exitosamente" -ForegroundColor Green
} catch {
    Write-Host "Error descargando Bootstrap CSS: $_" -ForegroundColor Red
}

# Descargar Font Awesome CSS
Write-Host "Descargando Font Awesome CSS..." -ForegroundColor Yellow
try {
    Invoke-WebRequest -Uri "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" -OutFile "assets\css\fontawesome.min.css"
    Write-Host "Font Awesome CSS descargado exitosamente" -ForegroundColor Green
} catch {
    Write-Host "Error descargando Font Awesome CSS: $_" -ForegroundColor Red
}

# Descargar Bootstrap JS
Write-Host "Descargando Bootstrap JS..." -ForegroundColor Yellow
try {
    Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" -OutFile "assets\js\bootstrap.bundle.min.js"
    Write-Host "Bootstrap JS descargado exitosamente" -ForegroundColor Green
} catch {
    Write-Host "Error descargando Bootstrap JS: $_" -ForegroundColor Red
}

# Descargar SweetAlert2 JS
Write-Host "Descargando SweetAlert2 JS..." -ForegroundColor Yellow
try {
    Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js" -OutFile "assets\js\sweetalert2.min.js"
    Write-Host "SweetAlert2 JS descargado exitosamente" -ForegroundColor Green
} catch {
    Write-Host "Error descargando SweetAlert2 JS: $_" -ForegroundColor Red
}

# Descargar SweetAlert2 CSS
Write-Host "Descargando SweetAlert2 CSS..." -ForegroundColor Yellow
try {
    Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" -OutFile "assets\css\sweetalert2.min.css"
    Write-Host "SweetAlert2 CSS descargado exitosamente" -ForegroundColor Green
} catch {
    Write-Host "Error descargando SweetAlert2 CSS: $_" -ForegroundColor Red
}

Write-Host "Proceso completado!" -ForegroundColor Green
