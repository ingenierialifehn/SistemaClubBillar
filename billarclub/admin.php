<?php
require_once('config.php');

// Verificar conexión
checkConnection();

// Obtener estado de las mesas
$mesas = getMesasStatus();
$nombre_negocio = getConfig('nombre_negocio') ?: 'Billar Club';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $nombre_negocio; ?> - Panel de Control</title>
    <link rel="icon" type="image/png" href="favicon.png">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0f1115;
            --card-bg: #1a1d24;
            --text-primary: #ffffff;
            --text-secondary: #a0a0a0;
            --accent-blue: #00d2ff;
            --accent-gold: #ffc107;
            --accent-red: #ff4757;
            --accent-green: #2ecc71;
            --border-color: #2c3035;
        }

        body {
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(circle at top right, rgba(0, 210, 255, 0.05), transparent 40%),
                radial-gradient(circle at bottom left, rgba(255, 193, 7, 0.05), transparent 40%);
            min-height: 100vh;
            font-family: 'Exo 2', 'Segoe UI', sans-serif;
            color: var(--text-primary);
        }

        /* Header Restyling */
        .header {
            background: rgba(26, 29, 36, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            border-radius: 0 0 20px 20px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }
        
        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
        }
        
        .header h1 {
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
            color: #fff;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .header .fa-billiard-ball {
            color: var(--accent-gold);
            filter: drop-shadow(0 0 5px rgba(255, 193, 7, 0.5));
        }

        /* Card Restyling */
        .mesa-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            position: relative;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        
        .mesa-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.5);
            border-color: #444;
        }

        /* Status Borders */
        .mesa-disponible { border-top: 3px solid var(--accent-green); }
        .mesa-ocupada { border-top: 3px solid var(--accent-red); }
        .mesa-mantenimiento { border-top: 3px solid var(--accent-gold); }

        /* Table Image Area */
        .mesa-billar {
            position: relative;
            width: 100%;
            height: 220px;
            margin-bottom: 20px;
            border-radius: 8px;
            overflow: hidden;
            background: #000;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.8);
            border: 1px solid #222;
        }
        
        .mesa-billar img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.5s ease;
        }
        
        .mesa-card:hover .mesa-billar img {
            transform: scale(1.05);
        }
        
        /* Status Badge */
        .estado-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.75em;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            z-index: 10;
        }

        /* Table Info */
        .mesa-info {
            position: relative;
        }

        .mesa-numero {
            font-size: 2em;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0px;
            text-align: left;
            padding-left: 10px;
            border-left: 4px solid var(--accent-blue);
            line-height: 1;
            display: inline-block;
        }

        .mesa-header-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        
        .mesa-descripcion {
            color: var(--text-secondary);
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        
        .mesa-precio {
            color: var(--accent-gold);
            font-weight: 600;
            background: rgba(255, 193, 7, 0.1);
            padding: 5px 10px;
            border-radius: 4px;
        }

        /* Dynamic Data Display */
        .tiempo-actual {
            background: #000;
            color: var(--accent-blue);
            font-family: 'Courier New', monospace;
            font-weight: 700;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .costo-actual {
            font-size: 1.4em;
            font-weight: 700;
            color: #fff;
            text-align: center;
            margin-bottom: 20px;
            text-shadow: 0 0 15px rgba(255,255,255,0.2);
        }

        /* Buttons */
        .btn-mesa {
            border-radius: 6px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85em;
            padding: 10px 15px;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            border: none;
        }
        
        .btn-iniciar { 
            background: linear-gradient(135deg, var(--accent-green), #27ae60);
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        }
        .btn-iniciar:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4); }
        
        .btn-finalizar { 
            background: linear-gradient(135deg, var(--accent-red), #c0392b);
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }
        .btn-finalizar:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4); }
        
        .btn-pausar { 
            background: linear-gradient(135deg, var(--accent-gold), #f39c12);
            color: #000;
            box-shadow: 0 4px 15px rgba(243, 156, 18, 0.3);
        }
        
        .btn-reanudar { 
            background: linear-gradient(135deg, var(--accent-blue), #2980b9);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        /* Secondary Buttons */
        .btn-outline-warning {
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }
        .btn-outline-warning:hover {
            background: var(--accent-gold);
            color: #000;
        }

        .btn-outline-info {
            border-color: var(--accent-blue);
            color: var(--accent-blue);
        }
        .btn-outline-info:hover {
            background: var(--accent-blue);
            color: #fff;
        }

        /* Badges Override */
        .mesa-disponible .estado-badge { background: var(--accent-green); color: #fff; }
        .mesa-ocupada .estado-badge { background: var(--accent-red); color: #fff; }
        .mesa-mantenimiento .estado-badge { background: var(--accent-gold); color: #000; }

        /* Badge for paused */
        .badge.bg-warning {
            background-color: var(--accent-gold) !important;
            color: #000 !important;
        }

        /* Footer */
        .text-white-50 { color: var(--text-secondary) !important; }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="header text-center">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div></div> <!-- Spacer -->
                <h1 class="text-white mb-0">
                    <i class="fas fa-billiard-ball me-3"></i>
                    Club de Billar La República
                </h1>
                <button class="btn btn-outline-warning btn-sm" onclick="agregarMesa()">
                    <i class="fas fa-plus me-1"></i> Nueva Mesa
                </button>
            </div>
            <p class="text-white-50 mb-0">Panel de Control de Mesas</p>
            <div class="mt-3">
                <span id="connection-status" class="badge bg-success">
                    <i class="fas fa-wifi me-1"></i>Conectado
                </span>
                <span id="last-update" class="badge bg-info ms-2">
                    <i class="fas fa-clock me-1"></i>Actualizado hace <span id="update-time">0</span>s
                </span>
            </div>
        </div>

        <!-- Mesas Grid -->
        <div class="row">
            <?php while ($mesa = $mesas->fetch_assoc()): ?>
                <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
                    <div class="mesa-card <?php echo $mesa['estado_actual'] === 'Ocupada' ? 'mesa-ocupada' : ($mesa['estado_actual'] === 'Mantenimiento' ? 'mesa-mantenimiento' : 'mesa-disponible'); ?>">
                        <!-- Mesa de billar con imagen -->
                        <div class="mesa-billar">
                            <img src="mesa_predator.png" alt="Mesa de Billar Predator Pro" style="filter: contrast(1.1) saturate(1.1);" />
                            
                            <!-- Estado badge -->
                            <div class="estado-badge bg-white text-dark">
                                <?php echo $mesa['estado_actual']; ?>
                            </div>
                        </div>
                        
                        <!-- Información de la mesa -->
                        <div class="mesa-info">
                             <div class="mesa-header-info">
                                 <div class="mesa-numero">
                                     <?php echo $mesa['numero_mesa']; ?>
                                 </div>
                                 <div class="mesa-precio">
                                     L. <?php echo number_format($mesa['costo_por_hora'], 2); ?>/hr
                                 </div>
                             </div>
                             
                             
                             <!-- Botones de administración -->
                             <div class="row g-2 mb-3">
                                 <div class="col-4">
                                     <button type="button" class="btn btn-sm btn-outline-warning w-100" 
                                             data-mesa-id="<?php echo $mesa['id']; ?>"
                                             data-precio-actual="<?php echo $mesa['costo_por_hora']; ?>"
                                             onclick="editarPrecio(<?php echo $mesa['id']; ?>, <?php echo $mesa['costo_por_hora']; ?>)"
                                             title="Editar Precio">
                                         <i class="fas fa-edit"></i> Precio
                                     </button>
                                 </div>
                                 <div class="col-4">
                                     <button type="button" class="btn btn-sm btn-outline-info w-100" 
                                             data-mesa-id="<?php echo $mesa['id']; ?>"
                                             onclick="registroManual(<?php echo $mesa['id']; ?>)"
                                             title="Registro Manual">
                                         <i class="fas fa-plus"></i> Manual
                                     </button>
                                 </div>
                                 <div class="col-4">
                                     <button type="button" class="btn btn-sm btn-outline-light w-100" 
                                             onclick="verHistorial(<?php echo $mesa['id']; ?>, '<?php echo $mesa['numero_mesa']; ?>')"
                                             title="Ver Historial Reciente">
                                         <i class="fas fa-history"></i> Hist.
                                     </button>
                                 </div>
                             </div>
                            
                            

                                                         <?php if ($mesa['estado_actual'] === 'Ocupada' && $mesa['hora_inicio']): ?>
                                 <div class="tiempo-actual">
                                     <i class="fas fa-clock me-1"></i>
                                     Tiempo: <span id="tiempo-<?php echo $mesa['id']; ?>" 
                                                 data-hora-inicio="<?php echo $mesa['hora_inicio']; ?>"
                                                 data-tiempo-pausado="<?php echo $mesa['tiempo_pausado'] ?? 0; ?>"
                                                 data-estado-pausa="<?php echo $mesa['estado_pausa'] ?? 'Activa'; ?>">
                                         <?php echo getTiempoTranscurrido($mesa['hora_inicio'], $mesa['tiempo_pausado'] ?? 0); ?>
                                     </span>
                                     <?php if (($mesa['estado_pausa'] ?? 'Activa') === 'Pausada'): ?>
                                         <span class="badge bg-warning text-dark ms-2">PAUSADA</span>
                                     <?php endif; ?>
                                 </div>
                                                                   <div class="costo-actual">
                                      <i class="fas fa-dollar-sign me-1"></i>
                                      Total: <span id="costo-<?php echo $mesa['id']; ?>" 
                                                  data-costo-por-hora="<?php echo $mesa['costo_por_hora']; ?>">
                                          <?php echo formatMoney(getCostoActual($mesa['hora_inicio'], $mesa['costo_por_hora'], $mesa['tiempo_pausado'] ?? 0)); ?>
                                      </span>
                                  </div>
                                 
                                 <!-- Botones de control -->
                                 <div class="row g-2">
                                     <div class="col-6">
                                         <?php if (($mesa['estado_pausa'] ?? 'Activa') === 'Activa'): ?>
                                             <button type="button" class="btn btn-mesa btn-pausar w-100" 
                                                     data-reserva-id="<?php echo $mesa['reserva_id']; ?>">
                                                 <i class="fas fa-pause me-2"></i>Pausar
                                             </button>
                                         <?php else: ?>
                                             <button type="button" class="btn btn-mesa btn-reanudar w-100" 
                                                     data-reserva-id="<?php echo $mesa['reserva_id']; ?>">
                                                 <i class="fas fa-play me-2"></i>Reanudar
                                             </button>
                                         <?php endif; ?>
                                     </div>
                                     <div class="col-6">
                                         <form method="POST" action="finalizar.php" class="d-inline finalizar-form">
                                             <input type="hidden" name="reserva_id" value="<?php echo $mesa['reserva_id']; ?>">
                                             <button type="submit" class="btn btn-mesa btn-finalizar w-100">
                                                 <i class="fas fa-stop me-2"></i>Finalizar
                                             </button>
                                         </form>
                                     </div>
                                 </div>
                            <?php elseif ($mesa['estado_actual'] === 'Disponible'): ?>
                                <button type="button" class="btn btn-mesa btn-iniciar w-100" 
                                        data-mesa-id="<?php echo $mesa['id']; ?>">
                                    <i class="fas fa-play me-2"></i>Iniciar
                                </button>
                            <?php else: ?>
                                <div class="text-center">
                                    <i class="fas fa-tools fa-2x mb-2 text-warning"></i>
                                    <p class="mb-0 text-warning">En Mantenimiento</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Footer -->
        <div class="text-center mt-5 pb-5">
            <div class="developer-credit" style="font-size: 0.85rem; border-top: 1px solid rgba(255,255,255,0.05); pt-3; display: inline-block; padding-top: 15px;">
                <p class="mb-0" style="color: var(--text-secondary);">
                    <i class="fas fa-code me-2" style="color: var(--accent-blue);"></i>
                    Desarrollado por: 
                    <a href="https://www.facebook.com/nandohn2021" target="_blank" 
                       style="color: var(--accent-gold); text-decoration: none; font-weight: 700; transition: all 0.3s;"
                       onmouseover="this.style.color='#fff'; this.style.textShadow='0 0 10px rgba(255,193,7,0.5)';"
                       onmouseout="this.style.color='var(--accent-gold)'; this.style.textShadow='none';">
                        Ing. Fernando Cáceres
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/sweetalert2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="assets/js/realtime-updates.js"></script>
    
    <script>
    // Sistema de actualización de tiempo local (complementa el polling)
    let localTimeUpdater = null;

    function actualizarTiempos() {
        const mesasOcupadas = document.querySelectorAll('[id^="tiempo-"]');
        mesasOcupadas.forEach(elemento => {
            const mesaId = elemento.id.replace('tiempo-', '');
            const horaInicio = elemento.getAttribute('data-hora-inicio');
            const tiempoPausado = parseInt(elemento.getAttribute('data-tiempo-pausado') || '0');
            const estadoPausa = elemento.getAttribute('data-estado-pausa') || 'Activa';

            if (horaInicio && estadoPausa === 'Activa') {
                const ahora = new Date();
                const inicio = new Date(horaInicio);
                const diff = ahora - inicio;
                const tiempoReal = diff - (tiempoPausado * 1000);

                if (tiempoReal > 0) {
                    const horas = Math.floor(tiempoReal / (1000 * 60 * 60));
                    const minutos = Math.floor((tiempoReal % (1000 * 60 * 60)) / (1000 * 60));
                    const segundos = Math.floor((tiempoReal % (1000 * 60)) / 1000);

                    elemento.textContent = `${String(horas).padStart(2, '0')}:${String(minutos).padStart(2, '0')}:${String(segundos).padStart(2, '0')}`;

                    // Actualizar también el costo
                    const costoElemento = document.getElementById(`costo-${mesaId}`);
                    if (costoElemento) {
                        const costoPorHora = parseFloat(costoElemento.getAttribute('data-costo-por-hora') || '15.00');
                        const tiempoHoras = tiempoReal / (1000 * 60 * 60);
                        const costoActual = tiempoHoras * costoPorHora;
                        costoElemento.textContent = `L. ${costoActual.toFixed(2)}`;
                    }
                }
            }
        });
    }

    // Iniciar actualización local cuando el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        localTimeUpdater = setInterval(actualizarTiempos, 1000);
        
        let lastUpdateTime = Date.now();
        setInterval(() => {
            const now = Date.now();
            const secondsSinceUpdate = Math.floor((now - lastUpdateTime) / 1000);
            const updateTimeElement = document.getElementById('update-time');
            if (updateTimeElement) {
                updateTimeElement.textContent = secondsSinceUpdate;
            }
        }, 1000);

        // --- ASIGNAR EVENT LISTENERS ---

        // 1. Iniciar Reservas
        document.querySelectorAll('.btn-iniciar').forEach(btn => {
            btn.addEventListener('click', function() {
                const mesaId = this.getAttribute('data-mesa-id');
                fetch('iniciar.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `mesa_id=${mesaId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) location.reload();
                    else Swal.fire('Error', data.error, 'error');
                })
                .catch(error => console.error('Error:', error));
            });
        });

        // 2. Pausas y Reanudaciones
        document.querySelectorAll('.btn-pausar, .btn-reanudar').forEach(btn => {
            btn.addEventListener('click', function() {
                const reservaId = this.getAttribute('data-reserva-id');
                const accion = this.classList.contains('btn-pausar') ? 'pausar' : 'reanudar';
                
                fetch('pausar_simple.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: `reserva_id=${reservaId}&accion=${accion}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) location.reload();
                    else Swal.fire('Error', data.error, 'error');
                })
                .catch(error => console.error('Error:', error));
            });
        });

        // 3. Finalizar con Previsualización
        document.querySelectorAll('.finalizar-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const reservaId = this.querySelector('input[name="reserva_id"]').value;
                finalizarConPrevisualizacion(reservaId);
            });
        });
    });

    // --- FUNCIONES GLOBALES ---

    function finalizarConPrevisualizacion(reservaId) {
        // Pausar primero
        fetch('pausar_simple.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `reserva_id=${reservaId}&accion=pausar`
        })
        .then(response => response.json())
        .then(pausaData => {
            if (pausaData.success) {
                return fetch(`obtener_consumo.php?reserva_id=${reservaId}`);
            } else throw new Error(pausaData.error);
        })
        .then(response => response.json())
        .then(consumoData => {
            if (consumoData.success) {
                Swal.fire({
                    title: 'Finalizar Mesa',
                    html: `
                        <div class="text-center">
                            <p class="mb-2">Tiempo jugado: ${consumoData.tiempo_real_min} min</p>
                            <h2 class="text-warning">L. ${parseFloat(consumoData.total_pago).toFixed(2)}</h2>
                            <p class="text-muted small mt-3">La mesa está pausada mientras cobras.</p>
                        </div>
                    `,
                    icon: 'question',
                    background: '#1a1d24',
                    color: '#fff',
                    showCancelButton: true,
                    confirmButtonText: 'Cobrar y Finalizar',
                    confirmButtonColor: '#2ecc71',
                    cancelButtonText: 'Cancelar y Seguir',
                    cancelButtonColor: '#d33',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch('finalizar.php', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                            body: `reserva_id=${reservaId}`
                        })
                        .then(response => response.json())
                        .then(finalData => {
                            if (finalData.total_pago) {
                                Swal.fire({
                                    title: '¡Cobrado!',
                                    text: `Total final: L. ${finalData.total_pago}`,
                                    icon: 'success',
                                    timer: 2000,
                                    showConfirmButton: false,
                                    background: '#1a1d24', color: '#fff'
                                }).then(() => location.reload());
                            }
                        });
                    } else {
                        // Reanudar si cancela
                        fetch('pausar_simple.php', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                            body: `reserva_id=${reservaId}&accion=reanudar`
                        }).then(() => location.reload());
                    }
                });
            }
        })
        .catch(error => Swal.fire('Error', error.message, 'error'));
    }

    function actualizarDatosPausa(reservaId, estadoPausa, tiempoPausado) {
        const tiempoElemento = document.querySelector(`[data-reserva-id="${reservaId}"]`).closest('.mesa-card').querySelector('[id^="tiempo-"]');
        if (tiempoElemento) {
            tiempoElemento.setAttribute('data-estado-pausa', estadoPausa);
            tiempoElemento.setAttribute('data-tiempo-pausado', tiempoPausado);
        }
    }

    function agregarMesa() {
        // Calcular el siguiente número de mesa
        let maxNumero = 0;
        const mesasExistentes = document.querySelectorAll('.mesa-numero');
        
        mesasExistentes.forEach(el => {
            const texto = el.textContent.trim();
            const numero = parseInt(texto.replace(/\D/g, ''));
            if (!isNaN(numero) && numero > maxNumero) {
                maxNumero = numero;
            }
        });
        
        const siguienteMesa = `Mesa ${maxNumero + 1}`;

        Swal.fire({
            title: 'Agregar Nueva Mesa',
            html: `
                <div class="text-start">
                    <label class="form-label text-white">Nombre de la Mesa</label>
                    <input type="text" id="new_numero" class="form-control mb-3" value="${siguienteMesa}">
                    
                    <label class="form-label text-white">Costo por Hora (L.)</label>
                    <input type="number" id="new_costo" class="form-control mb-3" value="15.00" step="0.50">
                    
                    <label class="form-label text-white">Descripción</label>
                    <input type="text" id="new_desc" class="form-control" value="Mesa Profesional" placeholder="Descripción breve">
                </div>
            `,
            background: '#1a1d24',
            color: '#fff',
            showCancelButton: true,
            confirmButtonText: 'Guardar',
            confirmButtonColor: '#2ecc71',
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            preConfirm: () => {
                const numero = document.getElementById('new_numero').value;
                const costo = document.getElementById('new_costo').value;
                const desc = document.getElementById('new_desc').value;
                
                if (!numero || !costo) {
                    Swal.showValidationMessage('Por favor completa los campos requeridos');
                    return false;
                }
                
                return { numero, costo, desc };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const data = new FormData();
                data.append('numero_mesa', result.value.numero);
                data.append('costo', result.value.costo);
                data.append('descripcion', result.value.desc);

                fetch('agregar_mesa.php', {
                    method: 'POST',
                    body: data
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Mesa Agregada!',
                            text: 'La mesa se ha registrado correctamente',
                            timer: 1500,
                            showConfirmButton: false,
                            background: '#1a1d24',
                            color: '#fff' 
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.error,
                            background: '#1a1d24',
                            color: '#fff'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error de conexión',
                        background: '#1a1d24',
                        color: '#fff'
                    });
                });
            }
        });
    }
    
    // Función para editar precio
    function editarPrecio(mesaId, precioActual) {
        Swal.fire({
            title: 'Editar Precio por Hora',
            html: `
                <div class="mb-3">
                    <label class="form-label">Precio actual: L. ${precioActual}</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nuevo precio:</label>
                    <input type="number" id="nuevo-precio" class="form-control" value="${precioActual}" step="0.01" min="0">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Actualizar',
            cancelButtonText: 'Cancelar',
            preConfirm: () => {
                const nuevoPrecio = document.getElementById('nuevo-precio').value;
                if (!nuevoPrecio || nuevoPrecio <= 0) {
                    Swal.showValidationMessage('El precio debe ser mayor a 0');
                    return false;
                }
                return nuevoPrecio;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const nuevoPrecio = result.value;
                
                fetch('editar_precio.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `mesa_id=${mesaId}&nuevo_precio=${nuevoPrecio}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: data.mensaje,
                            icon: 'success'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.error,
                            icon: 'error'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error',
                        text: 'Error de conexión',
                        icon: 'error'
                    });
                });
            }
        });
    }
    
    // Función para registro manual
    function registroManual(mesaId) {
        Swal.fire({
            title: 'Registro Manual',
            html: `
                <div class="mb-3 text-start">
                    <label class="form-label text-white">Hora de inicio:</label>
                    <input type="text" id="hora-inicio" class="form-control bg-dark text-white datetime-picker" placeholder="Seleccionar fecha y hora">
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label text-white">Hora de fin:</label>
                    <input type="text" id="hora-fin" class="form-control bg-dark text-white datetime-picker" placeholder="Seleccionar fecha y hora">
                </div>
                <div class="mb-3 text-start">
                    <label class="form-label text-white">Total a pagar (L.):</label>
                    <input type="number" id="total-pago" class="form-control bg-dark text-white" step="0.01" min="0" placeholder="0.00">
                </div>
            `,
            background: '#1a1d24',
            color: '#fff',
            showCancelButton: true,
            confirmButtonText: 'Agregar',
            confirmButtonColor: '#2ecc71',
            cancelButtonText: 'Cancelar',
            cancelButtonColor: '#d33',
            didOpen: () => {
                // Inicializar Flatpickr con formato AM/PM
                flatpickr(".datetime-picker", {
                    enableTime: true,
                    dateFormat: "Y-m-d h:i K", // Formato con AM/PM
                    defaultDate: new Date(),
                    minuteIncrement: 1,
                    disableMobile: true // Forzar el uso del selector de escritorio para ver el tema
                });
            },
            preConfirm: () => {
                const horaInicio = document.getElementById('hora-inicio').value;
                const horaFin = document.getElementById('hora-fin').value;
                const totalPago = document.getElementById('total-pago').value;
                
                if (!horaInicio || !horaFin || !totalPago) {
                    Swal.showValidationMessage('Todos los campos son obligatorios');
                    return false;
                }
                
                return {
                    horaInicio: horaInicio,
                    horaFin: horaFin,
                    totalPago: totalPago
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const datos = result.value;
                
                fetch('registro_manual.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `mesa_id=${mesaId}&hora_inicio=${encodeURIComponent(datos.horaInicio)}&hora_fin=${encodeURIComponent(datos.horaFin)}&total_pago=${datos.totalPago}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: data.mensaje,
                            icon: 'success',
                            background: '#1a1d24',
                            color: '#fff'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: data.error,
                            icon: 'error',
                            background: '#1a1d24',
                            color: '#fff'
                        });
                    }
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error',
                        text: 'Error de conexión',
                        icon: 'error',
                        background: '#1a1d24',
                        color: '#fff'
                    });
                });
            }
        });
    }

    // Función para ver historial
    function verHistorial(mesaId, nombreMesa) {
        fetch(`historial_mesa.php?mesa_id=${mesaId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let html = `
                    <div class="text-start mb-3">
                        <h5 class="text-warning">Total Hoy: L. ${data.total_dia.toFixed(2)}</h5>
                    </div>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-dark table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Inicio</th>
                                    <th>Fin</th>
                                    <th>Tiempo</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                let sumaTotal = 0;

                if (data.historial.length > 0) {
                    data.historial.forEach(item => {
                        let costo = parseFloat(item.total_pago);
                        sumaTotal += costo;
                        html += `
                            <tr>
                                <td><small>${item.inicio}</small></td>
                                <td><small>${item.fin}</small></td>
                                <td>${item.duracion_minutos} min</td>
                                <td class="text-warning fw-bold text-end">L. ${costo.toFixed(2)}</td>
                            </tr>
                        `;
                    });
                    
                    // Agregar fila de total
                    html += `
                        <tfoot>
                            <tr class="border-top border-secondary">
                                <td colspan="3" class="text-end fw-bold text-white">TOTAL HISTÓRICO:</td>
                                <td class="text-warning fw-bold text-end">L. ${sumaTotal.toFixed(2)}</td>
                            </tr>
                        </tfoot>
                    `;
                } else {
                    html += `<tr><td colspan="4" class="text-center">No hay registros recientes</td></tr>`;
                }

                html += `
                            </tbody>
                        </table>
                    </div>
                `;

                Swal.fire({
                    title: `Historial - ${nombreMesa}`,
                    html: html,
                    background: '#1a1d24',
                    color: '#fff',
                    width: '600px',
                    showCloseButton: true,
                    showConfirmButton: false
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo cargar el historial',
                    background: '#1a1d24',
                    color: '#fff'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error de conexión',
                background: '#1a1d24',
                color: '#fff'
            });
        });
    }
    </script>
</body>
</html>
