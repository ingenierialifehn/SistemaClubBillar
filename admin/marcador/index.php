<div class="card card-outline card-primary shadow-lg border-0 overflow-hidden">
    <div class="card-header bg-gradient-to-r from-billiard-green to-billiard-dark text-white py-4">
        <h3 class="card-title font-bold text-xl flex items-center">
            <i class="fas fa-th-large mr-3"></i> 
            Marcador de Billar Digital
        </h3>
    </div>
    <div class="card-body bg-slate-50 p-6">
        <!-- Dashboard Header / Controls -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div>
                <label class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2 block">Modalidad de Juego</label>
                <div class="relative">
                    <select id="modality" class="form-control select2 custom-select border-slate-200 h-11 focus:ring-2 focus:ring-billiard-green/20">
                        <option value="Pool 15">Pool 15</option>
                        <option value="Bola 9" selected>Bola 9</option>
                        <option value="Bola 10">Bola 10</option>
                        <option value="Bola 8">Bola 8</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2 block">Carrera a mesas (Meta)</label>
                <input type="number" id="race_limit" class="form-control border-slate-200 h-11 focus:ring-2 focus:ring-billiard-green/20" placeholder="Ej: 5" min="1" value="5">
            </div>
            <div class="flex items-end gap-2">
                <button id="broadcast_btn" class="btn btn-primary w-full h-11 flex items-center justify-center hover:bg-billiard-dark transition-all duration-300">
                    <i class="fas fa-broadcast-tower mr-2"></i> Transmitir
                </button>
                <button id="reset_scoreboard" class="btn btn-outline-danger w-full h-11 flex items-center justify-center hover:bg-red-50 transition-all duration-300 border-2">
                    <i class="fas fa-sync-alt mr-2"></i> Reiniciar Mesa
                </button>
            </div>
        </div>

        <!-- Scoreboard Section -->
        <div class="row align-items-stretch">
            <!-- Player 1 / Team 1 -->
            <div class="col-md-5 mb-4 md:mb-0">
                <div id="player_card_1" class="player-card text-center p-8 bg-white rounded-3xl shadow-sm border-2 border-slate-100 h-full flex flex-col justify-between transition-all duration-500">
                    <div>
                        <div class="flex items-center justify-center mb-4">
                            <span class="bg-billiard-green/10 text-billiard-green text-xs font-bold px-3 py-1 rounded-full uppercase">Lado A</span>
                        </div>
                        <div id="player_list_1" class="flex flex-wrap justify-center gap-2 mb-4">
                        </div>
                        <div class="input-group mb-2">
                            <input type="text" id="new_player_1" class="form-control border-slate-200 h-9 text-sm" placeholder="Agregar jugador...">
                            <div class="input-group-append">
                                <button class="btn btn-primary btn-sm px-3" onclick="addPlayer(1)"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                        <p class="text-slate-400 text-xs mb-4">Click en el número para sumar</p>
                    </div>
                    
                    <div id="score_1" class="score-display text-9xl md:text-[8rem] font-black text-billiard-green cursor-pointer select-none py-2 leading-none transition-all duration-300 hover:scale-110 active:scale-95">
                        0
                    </div>

                    <div class="flex justify-center items-center space-x-6 mt-8">
                        <button class="score-btn minus bg-slate-100 hover:bg-slate-200 text-slate-500 w-14 h-14 rounded-2xl flex items-center justify-center transition-all hover:scale-105 active:scale-90" onclick="updateScore(1, -1)">
                            <i class="fas fa-minus text-xl"></i>
                        </button>
                        <button class="score-btn plus bg-billiard-green hover:bg-billiard-dark text-white w-14 h-14 rounded-2xl flex items-center justify-center transition-all shadow-lg hover:shadow-billiard-green/30 hover:scale-105 active:scale-90" onclick="updateScore(1, 1)">
                            <i class="fas fa-plus text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- VS Visual -->
            <div class="col-md-2 flex flex-col items-center justify-center py-8">
                <div class="relative">
                    <div class="w-16 h-16 bg-slate-200 rounded-full flex items-center justify-center border-4 border-slate-50 z-10 relative">
                        <span class="text-xl font-black text-slate-500">VS</span>
                    </div>
                    <div class="absolute h-40 w-1 bg-slate-200 left-1/2 -top-12 -translate-x-1/2 rounded-full opacity-50 hidden md:block"></div>
                    <div class="absolute h-40 w-1 bg-slate-200 left-1/2 top-4 -translate-x-1/2 rounded-full opacity-50 hidden md:block"></div>
                </div>
                <div id="game_status" class="mt-6 text-center">
                    <span class="inline-block px-4 py-1 bg-slate-200 text-slate-600 rounded-full text-xs font-bold uppercase tracking-widest">En Juego</span>
                </div>
            </div>

            <!-- Player 2 / Team 2 -->
            <div class="col-md-5">
                <div id="player_card_2" class="player-card text-center p-8 bg-white rounded-3xl shadow-sm border-2 border-slate-100 h-full flex flex-col justify-between transition-all duration-500">
                    <div>
                        <div class="flex items-center justify-center mb-4">
                            <span class="bg-rose-100 text-rose-600 text-xs font-bold px-3 py-1 rounded-full uppercase">Lado B</span>
                        </div>
                        <div id="player_list_2" class="flex flex-wrap justify-center gap-2 mb-4">
                        </div>
                        <div class="input-group mb-2">
                            <input type="text" id="new_player_2" class="form-control border-slate-200 h-9 text-sm" placeholder="Agregar jugador...">
                            <div class="input-group-append">
                                <button class="btn btn-rose btn-sm px-3" onclick="addPlayer(2)"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                        <p class="text-slate-400 text-xs mb-4">Click en el número para sumar</p>
                    </div>
                    
                    <div id="score_2" class="score-display text-9xl md:text-[8rem] font-black text-rose-600 cursor-pointer select-none py-2 leading-none transition-all duration-300 hover:scale-110 active:scale-95">
                        0
                    </div>

                    <div class="flex justify-center items-center space-x-6 mt-8">
                        <button class="score-btn minus bg-slate-100 hover:bg-slate-200 text-slate-500 w-14 h-14 rounded-2xl flex items-center justify-center transition-all hover:scale-105 active:scale-90" onclick="updateScore(2, -1)">
                            <i class="fas fa-minus text-xl"></i>
                        </button>
                        <button class="score-btn plus bg-rose-600 hover:bg-rose-700 text-white w-14 h-14 rounded-2xl flex items-center justify-center transition-all shadow-lg hover:shadow-rose-600/30 hover:scale-105 active:scale-90" onclick="updateScore(2, 1)">
                            <i class="fas fa-plus text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">

<style>
    .score-display {
        font-family: 'Outfit', sans-serif;
        text-shadow: 0 10px 15px rgba(0,0,0,0.05);
    }
    .player-card {
        background: linear-gradient(145deg, #ffffff, #f9fafb);
    }
    .winner-bg-1 {
        background: linear-gradient(145deg, #f0f7f1, #ffffff) !important;
        border-color: #0d5016 !important;
        box-shadow: 0 20px 25px -5px rgba(13, 80, 22, 0.1), 0 10px 10px -5px rgba(13, 80, 22, 0.04) !important;
        transform: scale(1.02);
    }
    .winner-bg-2 {
        background: linear-gradient(145deg, #fff1f2, #ffffff) !important;
        border-color: #e11d48 !important;
        box-shadow: 0 20px 25px -5px rgba(225, 29, 72, 0.1), 0 10px 10px -5px rgba(225, 29, 72, 0.04) !important;
        transform: scale(1.02);
    }
    .player-name {
        background: transparent !important;
    }
    .btn-rose {
        background-color: #e11d48;
        color: white;
    }
    .btn-rose:hover {
        background-color: #be123e;
        color: white;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
</style>

<script>
    let scores = { 1: 0, 2: 0 };
    let gameWon = false;

    function addPlayer(side) {
        let name = $(`#new_player_${side}`).val().trim();
        if (name) {
            let html = `
                <div class="player-tag bg-slate-100 px-3 py-1 rounded-lg flex items-center group animate__animated animate__fadeIn">
                    <span class="font-bold text-slate-700">${name}</span>
                    <button onclick="removePlayer(${side}, this)" class="ml-2 text-slate-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-opacity"><i class="fas fa-times"></i></button>
                    <input type="hidden" class="player-name-val" value="${name}">
                </div>
            `;
            $(`#player_list_${side}`).append(html);
            $(`#new_player_${side}`).val('');
            syncStorage();
        }
    }

    function removePlayer(side, btn) {
        $(btn).closest('.player-tag').fadeOut(300, function() {
            $(this).remove();
            syncStorage();
        });
    }

    $(`#new_player_1, #new_player_2`).keypress(function(e) {
        if (e.which == 13) {
            let side = $(this).attr('id').split('_')[2];
            addPlayer(side);
        }
    });

    function getTeamNames(side) {
        let names = [];
        $(`#player_list_${side} .player-tag span`).each(function() {
            names.push($(this).text());
        });
        if (names.length === 0) return side === 1 ? "Lado A" : "Lado B";
        return names.join(" & ");
    }

    function updateScore(player, delta) {
        if (gameWon && delta > 0) return;
        
        scores[player] = Math.max(0, scores[player] + delta);
        $(`#score_${player}`).text(scores[player]);
        
        // Add animation class
        $(`#score_${player}`).addClass('scale-110');
        setTimeout(() => {
            $(`#score_${player}`).removeClass('scale-110');
        }, 200);

        checkWinner();
        syncStorage();
    }

    function syncStorage() {
        const state = {
            scores: scores,
            player1: getTeamNames(1),
            player2: getTeamNames(2),
            modality: $('#modality').val(),
            race_limit: $('#race_limit').val(),
            gameWon: gameWon,
            winner: scores[1] >= scores[2] ? 1 : 2,
            timestamp: Date.now()
        };
        localStorage.setItem('billiard_scoreboard_state', JSON.stringify(state));
    }

    $('#modality, #race_limit').on('change input', syncStorage);

    $('#broadcast_btn').click(function() {
        syncStorage();
        window.open('<?php echo base_url ?>admin/?page=marcador/broadcast', '_blank');
    });

    $(`.score-display`).click(function() {
        let player = $(this).attr('id').split('_')[1];
        updateScore(player, 1);
    });

    function checkWinner() {
        let limit = parseInt($('#race_limit').val());
        if (!isNaN(limit) && limit > 0) {
            if (scores[1] >= limit || scores[2] >= limit) {
                if (!gameWon) {
                    gameWon = true;
                    let winnerPlayer = scores[1] >= limit ? 1 : 2;
                    let winnerName = getTeamNames(winnerPlayer);
                    
                    $(`#player_card_${winnerPlayer}`).addClass(`winner-bg-${winnerPlayer}`);
                    $(`#game_status`).html(`<span class="inline-block px-4 py-1 bg-yellow-400 text-yellow-900 rounded-full text-xs font-bold uppercase tracking-widest animate-bounce">¡PUNTO PARA PARTIDA!</span>`);
                    
                    showWinnerAlert(winnerName);
                }
            } else {
                gameWon = false;
                $(`.player-card`).removeClass('winner-bg-1 winner-bg-2');
                $(`#game_status`).html(`<span class="inline-block px-4 py-1 bg-slate-200 text-slate-600 rounded-full text-xs font-bold uppercase tracking-widest">En Juego</span>`);
            }
        }
    }

    function showWinnerAlert(name) {
        Swal.fire({
            title: '<h2 class="font-black text-slate-800">¡TENEMOS UN GANADOR!</h2>',
            html: `<p class="text-xl text-slate-600">Felicidades a <b>${name}</b> por su victoria.</p>`,
            icon: 'success',
            background: '#ffffff',
            confirmButtonText: '¡Excelente!',
            confirmButtonColor: '#0d5016',
            backdrop: `rgba(13, 80, 22, 0.4) url("https://media.giphy.com/media/l0Iy6kF1701N76p0c/giphy.gif") center center no-repeat`,
            timer: 5000,
            timerProgressBar: true
        });
    }

    $('#reset_scoreboard').click(function() {
        Swal.fire({
            title: '¿Reiniciar marcador?',
            text: "Se perderán los puntajes actuales de la mesa.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0d5016',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Sí, reiniciar',
            cancelButtonText: 'No, cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                scores = { 1: 0, 2: 0 };
                gameWon = false;
                $('.score-display').text(0);
                $('.player-card').removeClass('winner-bg-1 winner-bg-2');
                $(`#game_status`).html(`<span class="inline-block px-4 py-1 bg-slate-200 text-slate-600 rounded-full text-xs font-bold uppercase tracking-widest">En Juego</span>`);
                
                syncStorage();
                alert_toast("Mesa reiniciada", "success");
            }
        });
    });

    $(document).ready(function() {
        syncStorage();
        // Initialize Select2 if available
        if ($.fn.select2) {
            $('.select2').select2({
                placeholder: "Selecciona modalidad",
                width: '100%'
            });
        }
    });
</script>
