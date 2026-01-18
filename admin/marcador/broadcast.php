<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transmisión de Marcador - Club de Billar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'billiard-green': '#0d5016',
                        'billiard-dark': '#06280a',
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            overflow: hidden;
            background: #06280a;
            color: white;
        }
        .score-box {
            font-size: 25rem;
            line-height: 1;
            font-weight: 900;
            text-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        .vs-badge {
            background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
            box-shadow: 0 0 30px rgba(13, 80, 22, 0.5);
        }
        .winner-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(6, 40, 10, 0.9);
            z-index: 50;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .billiard-ball {
            position: absolute;
            pointer-events: none;
            z-index: 60;
        }
        @keyframes rotate-ball {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-rotate {
            animation: rotate-ball 2s linear infinite;
        }
    </style>
</head>
<body class="bg-[#06280a] text-white overflow-hidden m-0 p-0 font-['Outfit']">
    
    <!-- Background Decor -->
    <div class="fixed inset-0 opacity-10 pointer-events-none">
        <div class="absolute top-10 left-10 w-96 h-96 bg-green-500 rounded-full blur-[150px]"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-green-500 rounded-full blur-[150px]"></div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="flex flex-col items-center justify-center min-h-screen w-full relative z-10 px-12">
        
        <!-- Logo and Header Info -->
        <div class="w-full flex flex-col items-center mb-16 max-w-6xl">
            
            <div class="flex justify-between w-full items-center px-4">
                <div class="bg-white/10 backdrop-blur-md px-8 py-3 rounded-full border border-white/20 shadow-xl">
                    <span id="display_modality" class="text-2xl font-bold tracking-widest uppercase">MODALIDAD</span>
                </div>
                <div class="bg-white/10 backdrop-blur-md px-8 py-3 rounded-full border border-white/20 shadow-xl">
                    <span class="text-2xl font-bold tracking-widest text-green-400 animate-pulse">● EN VIVO</span>
                </div>
                <div class="bg-white/10 backdrop-blur-md px-8 py-3 rounded-full border border-white/20 shadow-xl">
                    <span id="display_limit" class="text-2xl font-bold tracking-widest uppercase">CARRERA A 5</span>
                </div>
            </div>
        </div>

        <!-- Scoreboard Grid -->
        <div class="grid grid-cols-11 w-full max-w-7xl items-center gap-8">
            <!-- Player 1 -->
            <div class="col-span-5 flex flex-col items-center">
                <div id="name_1" class="flex flex-col items-center justify-center h-48 mb-6 w-full uppercase tracking-tighter text-green-400 drop-shadow-lg">
                    <div class="text-7xl font-black leading-tight text-center">JUGADOR 1</div>
                </div>
                <div id="score_1_display" class="score-box text-white">0</div>
            </div>

            <!-- VS Divider -->
            <div class="col-span-1 flex justify-center">
                <div class="vs-badge w-28 h-28 rounded-full flex items-center justify-center border-4 border-white/20">
                    <span class="text-4xl font-black text-white italic">VS</span>
                </div>
            </div>

            <!-- Player 2 -->
            <div class="col-span-5 flex flex-col items-center">
                <div id="name_2" class="flex flex-col items-center justify-center h-48 mb-6 w-full uppercase tracking-tighter text-rose-500 drop-shadow-lg">
                    <div class="text-7xl font-black leading-tight text-center">JUGADOR 2</div>
                </div>
                <div id="score_2_display" class="score-box text-white">0</div>
            </div>
        </div>
    </div>

    <!-- Clean Subtle Footer -->
    <div class="fixed bottom-6 right-10 z-50 opacity-40 hover:opacity-100 transition-opacity pointer-events-none">
        <p class="text-xs font-bold tracking-[0.2em] uppercase text-white/80">
            Desarrollado por: <span class="text-green-400">Ing. Fernando Cáceres</span>
        </p>
    </div>

    <!-- Winner Overlay -->
    <div id="winner_overlay" class="winner-overlay">
        <h2 class="text-4xl font-bold text-green-400 mb-4 tracking-[0.3em] uppercase">¡TENEMOS UN GANADOR!</h2>
        <h1 id="winner_name" class="text-8xl font-black mb-12 uppercase tracking-tighter px-4">GANADOR</h1>
        <div class="bg-white/20 backdrop-blur-xl px-12 py-4 rounded-2xl border-4 border-white/30">
            <span class="text-4xl font-black text-white italic" id="winner_score_final">MARCADOR FINAL: 5 - 2</span>
        </div>
        <p class="mt-12 text-slate-400 animate-pulse uppercase tracking-widest font-bold">Mesa de Billar Profesional</p>
    </div>

    <script>
        let fireworkInterval = null;
        let ballInterval = null;

        function updateUI(state) {
            $('#display_modality').text(state.modality);
            $('#display_limit').text('CARRERA A ' + state.race_limit);
            
            updateName('#name_1', state.player1);
            updateName('#name_2', state.player2);
            
            // Score animation
            if ($('#score_1_display').text() != state.scores[1]) {
                animateScore('#score_1_display', state.scores[1]);
            }
            if ($('#score_2_display').text() != state.scores[2]) {
                animateScore('#score_2_display', state.scores[2]);
            }

            if (state.gameWon) {
                showWinner(state);
            } else {
                hideWinner();
            }
        }

        function updateName(selector, name) {
            const container = $(selector);
            const names = name.split(' & ');
            container.empty();
            
            names.forEach((n, idx) => {
                let fontSize = 'text-7xl';
                let classes = 'font-black leading-none text-center w-full truncate';
                
                if (names.length > 1) {
                    fontSize = 'text-5xl';
                    if (n.length > 12) fontSize = 'text-4xl';
                    if (idx < names.length - 1) classes += ' mb-2';
                } else {
                    if (n.length > 12) fontSize = 'text-6xl';
                    if (n.length > 16) fontSize = 'text-5xl';
                }
                
                container.append(`<div class="${fontSize} ${classes}">${n}</div>`);
            });
        }

        function animateScore(id, val) {
            $(id).addClass('scale-125 text-green-400');
            setTimeout(() => {
                $(id).text(val).removeClass('scale-125 text-green-400');
            }, 300);
        }

        function showWinner(state) {
            const winnerName = state.winner === 1 ? state.player1 : state.player2;
            const finalScore = state.scores[1] + ' - ' + state.scores[2];
            
            $('#winner_name').text(winnerName);
            $('#winner_score_final').text('MARCADOR FINAL: ' + finalScore);
            $('#winner_overlay').css('display', 'flex').addClass('animate__animated animate__fadeIn');
            
            startInfiniteEffects();
        }

        function hideWinner() {
            $('#winner_overlay').hide();
            stopInfiniteEffects();
        }

        function startInfiniteEffects() {
            if (fireworkInterval) return;

            // Fireworks
            fireworkInterval = setInterval(() => {
                confetti({
                    particleCount: 150,
                    spread: 70,
                    origin: { y: 0.6 },
                    colors: ['#0d5016', '#ffffff', '#fbbf24', '#ef4444', '#3b82f6']
                });
            }, 2000);

            // Billar ball flashes
            ballInterval = setInterval(() => {
                const x = Math.random() * window.innerWidth;
                const y = Math.random() * window.innerHeight;
                const size = 50 + Math.random() * 50;
                const ballNum = Math.floor(Math.random() * 15) + 1;
                
                // Using a placeholder or SVG for billiard balls
                const ball = $('<div class="billiard-ball animate-rotate">')
                    .css({
                        left: x,
                        top: y,
                        width: size,
                        height: size,
                        background: 'radial-gradient(circle at 30% 30%, #fff, #333)',
                        borderRadius: '50%',
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'center',
                        boxShadow: '0 10px 20px rgba(0,0,0,0.5)',
                        border: '2px solid rgba(255,255,255,0.3)'
                    })
                    .append(`<span style="color: black; font-weight: 900; font-size: ${size/2.5}px;">${ballNum}</span>`);

                $('body').append(ball);
                
                ball.animate({
                    opacity: 0,
                    transform: 'scale(2)'
                }, 1000, function() {
                    $(this).remove();
                });
            }, 300);
        }

        function stopInfiniteEffects() {
            clearInterval(fireworkInterval);
            clearInterval(ballInterval);
            fireworkInterval = null;
            ballInterval = null;
            $('.billiard-ball').remove();
        }

        // Initial load
        $(document).ready(() => {
            let lastTimestamp = 0;

            const checkUpdates = () => {
                const raw = localStorage.getItem('billiard_scoreboard_state');
                if (raw) {
                    const state = JSON.parse(raw);
                    // Only update if the timestamp has changed to avoid unnecessary re-renders
                    if (state.timestamp !== lastTimestamp) {
                        updateUI(state);
                        lastTimestamp = state.timestamp;
                    }
                }
            };

            // Set up polling every 500ms
            setInterval(checkUpdates, 500);
            
            // Still keep the storage event for multi-monitor performance
            window.addEventListener('storage', (e) => {
                if (e.key === 'billiard_scoreboard_state') {
                    const state = JSON.parse(e.newValue);
                    updateUI(state);
                    lastTimestamp = state.timestamp;
                }
            });

            // Initial check
            checkUpdates();
        });
    </script>
</body>
</html>
