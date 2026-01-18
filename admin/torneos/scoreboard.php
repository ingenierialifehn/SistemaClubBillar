<?php
require_once('../../config.php');

if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `tournaments` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
} else {
    echo "ID de torneo invalido";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneo: <?php echo $name ?> - Resultados en Vivo</title>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?php echo base_url ?>plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="<?php echo base_url ?>dist/css/adminlte.min.css">
    <script src="<?php echo base_url ?>plugins/jquery/jquery.min.js"></script>
    <style>
        body { background-color: #1a1a1a; color: #fff; overflow-x: hidden; }
        .bracket-container { display: flex; padding: 20px; overflow-x: auto; min-height: 90vh; }
        .round { min-width: 300px; margin-right: 40px; display: flex; flex-direction: column; justify-content: center; }
        .match { background-color: #333; border: 1px solid #555; border-radius: 8px; padding: 15px; position: relative; width: 250px; height: 110px; display: flex; flex-direction: column; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.3); }
        .player-row { display: flex; justify-content: space-between; align-items: center; padding: 5px 0; font-size: 1.2rem; }
        .player-name { font-weight: bold; }
        .player-score { font-weight: bold; background: #444; padding: 2px 10px; border-radius: 4px; min-width: 40px; text-align: center; }
        .winner { color: #28a745; }
        .winner .player-score { background: #28a745; color: white; }
        h1 { text-align: center; margin: 20px 0; text-transform: uppercase; letter-spacing: 2px; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .round-title { text-align: center; font-size: 1.5rem; margin-bottom: 20px; color: #bbb; text-transform: uppercase; border-bottom: 2px solid #555; padding-bottom: 5px; }
        ::-webkit-scrollbar { width: 10px; height: 10px; }
        ::-webkit-scrollbar-track { background: #1a1a1a; }
        ::-webkit-scrollbar-thumb { background: #555; border-radius: 5px; }
        ::-webkit-scrollbar-thumb:hover { background: #888; }
        
        /* Connector Styles */
        .match::after {
            content: '';
            position: absolute;
            right: -42px;
            top: 50%;
            width: 42px;
            height: 2px;
            background: #555;
            z-index: 1;
        }
        /* Hide connector for last round (no round to right) */
        .round:last-child .match::after { display: none; }
        
    </style>
</head>
<body>

<h1><?php echo $name ?></h1>

<div id="bracket-data" class="bracket-container">
    <div class="d-flex justify-content-center align-items-center w-100 h-100">
        <div class="spinner-border text-light" role="status">
            <span class="sr-only">Cargando...</span>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<style>
    /* ... existing styles ... */
    #champion-display {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(0,0,0,0.9);
        display: none;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }
    #champion-display h1 { font-size: 5rem; color: gold; text-shadow: 0 0 20px goldenrod; animation: pulse 2s infinite; }
    #champion-display h2 { font-size: 3rem; color: white; margin-top: 20px; }
    @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
</style>

<div id="champion-display">
    <h1>¡CAMPEÓN!</h1>
    <h2 id="champion-name"></h2>
    <h3 id="tournament-info" style="color: #ccc; font-size: 1.8rem; margin-top: 10px;"></h3>
</div>

<audio id="champion-audio" src="https://ia800605.us.archive.org/8/items/QueenWeAreTheChampions_201402/Queen%20-%20We%20Are%20The%20Champions.mp3" preload="auto"></audio>

<script>
    var tournament_id = '<?php echo $id ?>';
    var is_champion_shown = false;
    
    function loadBracket(){
        $.ajax({
            url: 'fetch_bracket_data.php', // We will create this helper to get JSON data
            method: 'POST',
            data: {id: tournament_id},
            dataType: 'json',
            success: function(data){
                renderBracket(data);
            }
        });
    }

    function renderBracket(rounds){
        var container = $('#bracket-data');
        container.empty();
        
        // Use a flag from JSON or infer from data if tournament is finished
        // We need to pass tournament status in fetch_bracket_data.php response
        // But assuming rounds structure, if we find a winner in the last possible round
        
        $.each(rounds, function(r_num, matches){
            var roundDiv = $('<div class="round">');
            roundDiv.append('<div class="round-title">Ronda ' + r_num + '</div>');
            
            // Calculate dynamic margin
            // Using same logic as view_bracket: 10 * 2^(r-1)
            var margin_px = 10 * Math.pow(2, r_num - 1);
            
            $.each(matches, function(idx, match){
                var mDiv = $('<div class="match">');
                
                // Apply margins
                mDiv.css('margin-top', margin_px + 'px');
                mDiv.css('margin-bottom', margin_px + 'px');
                
                // Player 1
                var p1Class = (match.winner_id == match.player1_id && match.winner_id != null) ? 'winner' : '';
                var p1Html = `
                    <div class="player-row ${p1Class}">
                        <span class="player-name">${match.p1name || 'Bye/TBD'}</span>
                        <span class="player-score">${match.score1}</span>
                    </div>
                `;
                
                // Player 2
                var p2Class = (match.winner_id == match.player2_id && match.winner_id != null) ? 'winner' : '';
                var p2Html = `
                    <div class="player-row ${p2Class}">
                        <span class="player-name">${match.p2name || 'Bye/TBD'}</span>
                        <span class="player-score">${match.score2}</span>
                    </div>
                `;
                
                mDiv.append(p1Html).append(p2Html);
                roundDiv.append(mDiv);
            });
            
            container.append(roundDiv);
        });
        
        // Logic to detect champion from specific "champion" key in JSON response
        if(rounds.champion && !is_champion_shown){
            is_champion_shown = true;
            $('#champion-name').text(rounds.champion.name);
            
            // Build tournament info string
            var tournamentName = '<?php echo $name ?>';
            var modality = '<?php echo isset($modality) ? $modality : "" ?>';
            var format = '<?php echo isset($format) ? $format : "individual" ?>';
            
            var formatText = format == 'duos' ? 'Duos (Parejas)' : 'Individual';
            var infoText = tournamentName + ' - ' + modality + ' - ' + formatText;
            
            $('#tournament-info').text(infoText);
            $('#champion-display').css('display', 'flex');
            
            // Play Audio
            var audio = document.getElementById("champion-audio");
            audio.volume = 1.0;
            audio.play().catch(e => console.log("Audio requires interaction first via Chrome policy"));
            
            // Confetti - Infinite
            var defaults = { startVelocity: 30, spread: 360, ticks: 60, zIndex: 2000 };

            function random(min, max) { return Math.random() * (max - min) + min; }

            var interval = setInterval(function() {
              // Infinite, so no clearInterval logic needed
              var particleCount = 50; 
              confetti(Object.assign({}, defaults, { particleCount, origin: { x: random(0.1, 0.3), y: random(0.1, 0.3) } }));
              confetti(Object.assign({}, defaults, { particleCount, origin: { x: random(0.7, 0.9), y: random(0.1, 0.3) } }));
            }, 250);
        }
    }

    // Initial Load
    loadBracket();

    // Polling every 5 seconds
    setInterval(loadBracket, 5000);

</script>
</body>
</html>
