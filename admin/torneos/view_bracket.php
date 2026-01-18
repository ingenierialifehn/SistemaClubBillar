<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `tournaments` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
$is_started = ($status > 0);

// Fetch Assigned Mesas for this Tournament
$mesa_ids = [];
if(isset($assigned_tables) && !empty($assigned_tables)){
    $mesa_ids = explode(',', $assigned_tables);
} elseif(isset($tables) && !empty($tables)){
    $mesa_ids = explode(',', $tables);
}

$mesa_map = []; // Index => Name
if(!empty($mesa_ids)){
    $ids_str = implode(',', $mesa_ids);
    $mesas_qry = $conn->query("SELECT * FROM billar_db.mesas WHERE id IN ({$ids_str}) ORDER BY numero_mesa ASC");
    if($mesas_qry){
        while($m = $mesas_qry->fetch_assoc()){
            $mesa_map[] = $m['numero_mesa'];
        }
    }
}
// Fallback if no tables assigned
if(empty($mesa_map)){
    $mesa_map = ['Mesa TBD'];
}
?>
<style>
    .bracket-container { display: flex; overflow-x: auto; padding: 20px; min-height: 600px; }
    .round { display: flex; flex-direction: column; justify-content: center; min-width: 250px; margin-right: 0px; position: relative; }
    .match { border: 1px solid #ccc; padding: 10px; margin: 0; background: #f9f9f9; border-radius: 4px; position: relative; width: 220px; z-index: 2; height: 100px; display: flex; flex-direction: column; justify-content: center; }
    .player-select-item { cursor: pointer; transition: all 0.2s; }
    .player-select-item:hover { background-color: #f1f5f9; }
    .player-select-item.selected { background-color: #e0e7ff; border-color: #6366f1; }
    
    /* Connectors */
    .round-wrapper { position: relative; display: flex; }
    .connector-line { position: absolute; right: -30px; top: 50%; width: 30px; height: 2px; background: #ccc; z-index: 1; }
    .connector-down { position: absolute; right: -30px; top: 50%; width: 2px; background: #ccc; z-index: 1; }
    .connector-up { position: absolute; right: -30px; bottom: 50%; width: 2px; background: #ccc; z-index: 1; }
    
    /* Remove Blue Outline/Background from Tabs */
    .nav-tabs .nav-link.active {
        color: #495057 !important;
        background-color: #fff !important;
        border-color: #dee2e6 #dee2e6 #fff !important; 
    }
    .nav-link { color: #495057 !important; }

    /* Responsive Adjustments */
    .responsive-height-panel { height: 600px; }
    
    /* Mobile-First Header Styles */
    .card-header-mobile {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    
    .mobile-toolbar {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    @media (max-width: 768px) {
        .responsive-height-panel {
            height: 500px !important;
        }
        .bracket-container {
            min-height: 400px;
        }
        
        /* Main Header Mobile Fixes */
        .card-header-mobile {
            flex-direction: column;
            align-items: flex-start;
        }
        .mobile-toolbar {
            width: 100%;
            display: grid; 
            grid-template-columns: 1fr 1fr; /* 2 buttons per row */
            gap: 8px;
        }
        .mobile-toolbar .btn {
            width: 100%; /* Full width buttons in grid */
            margin: 0 !important;
        }
        .mobile-toolbar .btn-tv {
            grid-column: span 2; /* TV button takes full width */
        }
        
        /* Internal Card Headers (Disponibles/Inscritos) */
        .internal-header {
            flex-direction: column !important;
            align-items: stretch !important;
            padding: 0.75rem !important;
        }
        .internal-title {
            margin-bottom: 10px !important;
            text-align: center;
        }
        .internal-tools {
            display: flex;
            gap: 5px;
            width: 100%;
        }
        .internal-search {
            flex-grow: 1;
            width: auto !important; /* Override fixed width */
        }
        
    }
</style>
<div class="content py-3">
    <div class="card card-outline card-primary shadow rounded-0">
        <!-- Main Header -->
        <div class="card-header card-header-mobile">
            <h3 class="card-title flex-grow-1 mb-0">Torneo: <?php echo isset($name) ? $name : 'Desconocido' ?></h3>
            <div class="card-tools mobile-toolbar">
                <a href="./?page=torneos" class="btn btn-sm btn-flat btn-default border"><i class="fa fa-arrow-left"></i> Regresar</a>
                <?php if(!$is_started): ?>
                <button class="btn btn-sm btn-flat btn-primary" id="start_tournament">Iniciar Sorteo</button>
                <?php endif; ?>
                <button class="btn btn-sm btn-flat btn-warning" id="reset_tournament">Resetear</button>
                <a href="./torneos/scoreboard.php?id=<?php echo $id ?>" target="_blank" class="btn btn-sm btn-flat btn-dark btn-tv"><i class="fa fa-tv"></i> Ver Resultados (TV)</a>
            </div>
        </div>
        
        <div class="card-body">
            <ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-below-inscriptions-tab" data-toggle="tab" href="#custom-content-below-inscriptions" role="tab" aria-controls="custom-content-below-inscriptions" aria-selected="true">Inscripciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-below-bracket-tab" data-toggle="tab" href="#custom-content-below-bracket" role="tab" aria-controls="custom-content-below-bracket" aria-selected="false">Llaves</a>
                </li>
                <?php if($type == 'League'): ?>
                <li class="nav-item">
                    <a class="nav-link" id="custom-content-below-groups-tab" data-toggle="tab" href="#custom-content-below-groups" role="tab" aria-controls="custom-content-below-groups" aria-selected="false">Grupos y Posiciones</a>
                </li>
                <?php endif; ?>
            </ul>
            <div class="tab-content" id="custom-content-below-tabContent">
                <div class="tab-pane fade show active" id="custom-content-below-inscriptions" role="tabpanel" aria-labelledby="custom-content-below-inscriptions-tab">
                     <div class="row mt-3">
                         <!-- Left Side: Available Players List -->
                        <div class="col-md-6 mb-3">
                            <?php if(!$is_started): ?>
                            <div class="card card-outline card-secondary responsive-height-panel" style="display: flex; flex-direction: column;">
                                <!-- Internal Header: Available -->
                                <div class="card-header internal-header d-flex align-items-center flex-shrink-0">
                                    <h5 class="card-title internal-title flex-grow-1 mb-0">Disponibles</h5>
                                    <div class="card-tools internal-tools d-flex align-items-center">
                                        <input type="text" id="search_player" class="form-control form-control-sm internal-search mr-1" placeholder="Buscar..." style="width: 150px;">
                                        <button class="btn btn-sm btn-secondary mr-1" id="select_all_players" title="Seleccionar Todos"><i class="fa fa-check-square"></i></button>
                                        <button class="btn btn-sm btn-success" id="new_player_modal" title="Crear Nuevo Jugador"><i class="fa fa-user-plus"></i></button>
                                    </div>
                                </div>
                                <div class="card-body p-0" style="overflow-y: auto; flex: 1;">
                                    <form id="bulk-inscription-form">
                                        <input type="hidden" name="tournament_id" value="<?php echo $id ?>">
                                        <div class="list-group" id="available_players_list">
                                        <?php 
                                        $players = $conn->query("SELECT * FROM `tournament_players` where id not in (SELECT player_id FROM `tournament_inscriptions` where tournament_id = '{$id}') order by name asc");
                                        while($row_p = $players->fetch_assoc()):
                                        ?>
                                            <div class="list-group-item player-select-item">
                                                <div class="custom-control custom-checkbox">
                                                    <input class="custom-control-input player-checkbox" type="checkbox" id="p_<?php echo $row_p['id'] ?>" name="player_id[]" value="<?php echo $row_p['id'] ?>">
                                                    <label for="p_<?php echo $row_p['id'] ?>" class="custom-control-label w-100" style="cursor:pointer">
                                                        <?php echo $row_p['name'] ?> 
                                                        <small class="text-muted d-block"><?php echo $row_p['club'] ?> - <?php echo $row_p['department'] ?></small>
                                                    </label>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center p-2">
                                    <button class="btn btn-primary btn-block" id="add_selected_players">
                                        <i class="fa fa-arrow-right"></i> Agregar Seleccionados <span class="badge badge-light ml-1" id="selected_count">0</span>
                                    </button>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="alert alert-warning">El torneo ya inició, no se pueden agregar más jugadores.</div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Right Side: Inscribed Players -->
                        <div class="col-md-6">
                            <div class="card card-outline card-success responsive-height-panel" style="display: flex; flex-direction: column;">
                                <!-- Internal Header: Inscribed -->
                                <div class="card-header internal-header flex-shrink-0 d-flex align-items-center">
                                    <h5 class="card-title internal-title flex-grow-1 mb-0">Inscritos 
                                        <?php 
                                        $enrolled_count = $conn->query("SELECT * FROM `tournament_inscriptions` where tournament_id = '{$id}'")->num_rows;
                                        $max_capacity = intval($player_count);
                                        // If duos, double the capacity
                                        if(isset($format) && $format == 'duos'){
                                            $max_capacity = $max_capacity * 2;
                                        }
                                        ?>
                                        <span class="badge badge-success"><?php echo $enrolled_count ?> / <?php echo $max_capacity ?></span>
                                    </h5>
                                    <div class="card-tools internal-tools">
                                        <input type="text" id="search_inscribed" class="form-control form-control-sm internal-search" placeholder="Buscar...">
                                    </div>
                                </div>
                                <div class="card-body p-0 table-responsive" style="overflow-y: auto; flex: 1;">
                                    <?php if(isset($format) && $format == 'duos'): ?>
                                        <?php include 'team_pairing_interface.php'; ?>
                                    <?php else: ?>
                                    <table class="table table-bordered table-striped m-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nombre</th>
                                                <th>Club</th>
                                                <th>Acción</th>
                                            </tr>
                                        </thead>
                                        <tbody id="inscribed_list">
                                            <?php 
                                            $inscriptions = $conn->query("SELECT i.*, p.name, p.club FROM `tournament_inscriptions` i inner join `tournament_players` p on i.player_id = p.id where i.tournament_id = '{$id}' order by p.name asc");
                                            $cnt = 1;
                                            while($row_i = $inscriptions->fetch_assoc()):
                                            ?>
                                            <tr>
                                                <td><?php echo $cnt++ ?></td>
                                                <td><?php echo $row_i['name'] ?></td>
                                                <td><?php echo $row_i['club'] ?></td>
                                                <td>
                                                    <?php if(!$is_started): ?>
                                                    <button class="btn btn-xs btn-danger delete_inscription" data-id="<?php echo $row_i['player_id'] ?>"><i class="fa fa-times"></i></button>
                                                    <?php else: ?>
                                                    <i class="fa fa-check text-success"></i>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <script>
                                            var current_inscribed = <?php echo $cnt-1 ?>;
                                            var max_players = <?php echo $player_count ?>;
                                            $('#inscribed_display').text(current_inscribed);
                                        </script>
                                    </table>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                     </div>
                </div>
                <!-- Bracket Tab -->
                <div class="tab-pane fade" id="custom-content-below-bracket" role="tabpanel" aria-labelledby="custom-content-below-bracket-tab">
                     <div class="bracket-wrapper mt-3" style="overflow-x:auto;">
                        <?php if(!$is_started): ?>
                            <div class="alert alert-info">El torneo no ha comenzado. Vaya a la pestaña inscripciones y luego inicie el sorteo.</div>
                        <?php else: ?>
                            <!-- Bracket Visualization Rendered via JS or PHP loop -->
                            <div id="bracket-container" class="d-flex">
                                <?php
                                // Calculate Current Round based on active_round column if available, 
                                // otherwise fallback to 1 (default start)
                                $curr_r_fetch = (isset($active_round) && $active_round > 0) ? $active_round : 1; 
                                
                                $rounds = $conn->query("SELECT MAX(match_round) as max_round FROM `tournament_matches` where tournament_id = '{$id}'")->fetch_assoc()['max_round'];
                                for($r=1; $r<=$rounds; $r++):
                                    // Hide future rounds based on manually advanced active_round
                                    // If tournament is finished (status 2), show all rounds basically (or keep logic, usually finished means all rounds active)
                                    // But active_round should be maxed out by backend anyway if we cared, 
                                    // however we manually increment active_round. 
                                    // On finish, let's allow showing all up to r.
                                    if($r > $curr_r_fetch) continue;
                                    
                                    // Calculate dynamic Margin for Tree Feel
                                    // Base matches are height 100px.
                                    // Round 1 gap: 10px. (Virtual height 110px).
                                    // Round 2 gap: Should be (110 * 2) - 110 = 110 + something?
                                    // Let's use simple scaling power.
                                    $base_margin = 10;
                                    $r_margin = $base_margin + (($r - 1) * 30); // Simple linear increase for gaps
                                    // Better: Margin-top and bottom = (2^(r-1) * 50) - (Height/2)? 
                                    // Simplest visual fix:
                                    $margin_block = 10 * pow(2, $r-1);
                                ?>
                                <div class="round mr-4" style="margin-right: 50px;">
                                    <h5 class="text-center font-weight-bold mb-4">Ronda <?php echo $r ?></h5>
                                    <?php 
                                    $matches = $conn->query("SELECT m.*, p1.name as p1name, p2.name as p2name FROM `tournament_matches` m LEFT JOIN tournament_players p1 ON m.player1_id = p1.id LEFT JOIN tournament_players p2 ON m.player2_id = p2.id WHERE m.tournament_id = '{$id}' AND m.match_round = '{$r}' ORDER BY m.match_index ASC");
                                    while($match = $matches->fetch_assoc()):
                                        // Handle team display for duos
                                        $p1_display = 'Bye/TBD';
                                        $p2_display = 'Bye/TBD';
                                        
                                        if(isset($format) && $format == 'duos'){
                                            // Check if player1_id is in team_X format
                                            if($match['player1_id'] && strpos($match['player1_id'], 'team_') === 0){
                                                $team_id = str_replace('team_', '', $match['player1_id']);
                                                $team_members = $conn->query("SELECT p.name FROM tournament_inscriptions i INNER JOIN tournament_players p ON i.player_id = p.id WHERE i.tournament_id = '{$id}' AND i.team_id = '{$team_id}'")->fetch_all(MYSQLI_ASSOC);
                                                if(count($team_members) > 0){
                                                    $p1_display = implode(' & ', array_column($team_members, 'name'));
                                                }
                                            }
                                            if($match['player2_id'] && strpos($match['player2_id'], 'team_') === 0){
                                                $team_id = str_replace('team_', '', $match['player2_id']);
                                                $team_members = $conn->query("SELECT p.name FROM tournament_inscriptions i INNER JOIN tournament_players p ON i.player_id = p.id WHERE i.tournament_id = '{$id}' AND i.team_id = '{$team_id}'")->fetch_all(MYSQLI_ASSOC);
                                                if(count($team_members) > 0){
                                                    $p2_display = implode(' & ', array_column($team_members, 'name'));
                                                }
                                            }
                                        } else {
                                            // Individual mode
                                            $p1_display = $match['p1name'] ? $match['p1name'] : 'Bye/TBD';
                                            $p2_display = $match['p2name'] ? $match['p2name'] : 'Bye/TBD';
                                        }
                                    ?>
                                    <div class="match bg-light border p-2 mb-3 shadow-sm d-flex flex-column justify-content-center" 
                                         style="min-width:200px; height: auto; margin-top: <?php echo $margin_block ?>px; margin-bottom: <?php echo $margin_block ?>px;" 
                                         data-id="<?php echo $match['id'] ?>">
                                        <div class="text-center text-muted mb-1" style="font-size: 0.8rem;">
                                            <?php 
                                            // Assign table round-robin style
                                            // Only for visual guidance, not saved in DB match record yet
                                            $table_idx = ($match['match_index'] - 1) % count($mesa_map);
                                            echo (stripos($mesa_map[$table_idx], 'Mesa') === false ? 'Mesa ' : '') . $mesa_map[$table_idx];
                                            ?>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="player-name-label <?php echo $match['winner_id'] == $match['player1_id'] && $match['winner_id'] ? 'text-success font-weight-bold' : '' ?>" data-player-id="<?php echo $match['player1_id'] ?>">
                                                <?php echo $p1_display ?>
                                            </span>
                                            <input type="number" min="0" class="form-control form-control-sm score-input" style="width:60px" data-id="<?php echo $match['id'] ?>" data-field="score1" value="<?php echo $match['score1'] ?>" <?php echo ($status==2) ? 'disabled' : '' ?>>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="player-name-label <?php echo $match['winner_id'] == $match['player2_id'] && $match['winner_id'] ? 'text-success font-weight-bold' : '' ?>" data-player-id="<?php echo $match['player2_id'] ?>">
                                                <?php echo $p2_display ?>
                                            </span>
                                            <input type="number" min="0" class="form-control form-control-sm score-input" style="width:60px" data-id="<?php echo $match['id'] ?>" data-field="score2" value="<?php echo $match['score2'] ?>" <?php echo ($status==2) ? 'disabled' : '' ?>>
                                        </div>
                                    </div>
                                    <?php endwhile; ?>
                                </div>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>
                     </div>
                </div>
                
                <!-- Groups Tab -->
                <div class="tab-pane fade" id="custom-content-below-groups" role="tabpanel" aria-labelledby="custom-content-below-groups-tab">
                     <div class="mt-3">
                        <div class="row">
                        <?php 
                        // Fetch all matches for group_stage
                        $matches_g = $conn->query("SELECT * FROM tournament_matches WHERE tournament_id = '{$id}' AND bracket_group = 'group_stage'");
                        
                        $stats = []; // player_id => [played, won, lost, points, frame_diff]
                        $groups_assigned = []; // group => [player_ids]
                        
                        if($matches_g){
                            while($m = $matches_g->fetch_assoc()){
                                $g = $m['match_group'];
                                $p1 = $m['player1_id'];
                                $p2 = $m['player2_id'];
                                
                                if(!isset($groups_assigned[$g])) $groups_assigned[$g] = [];
                                if(!in_array($p1, $groups_assigned[$g])) $groups_assigned[$g][] = $p1;
                                if(!in_array($p2, $groups_assigned[$g])) $groups_assigned[$g][] = $p2;
                                
                                // Init stats
                                foreach([$p1, $p2] as $p){
                                    if(!isset($stats[$p])) $stats[$p] = ['played'=>0, 'won'=>0, 'lost'=>0, 'points'=>0, 'frame_diff'=>0, 'name'=>''];
                                }
                                
                                if($m['winner_id']){
                                    $stats[$p1]['played']++;
                                    $stats[$p2]['played']++;
                                    $stats[$p1]['frame_diff'] += ($m['score1'] - $m['score2']);
                                    $stats[$p2]['frame_diff'] += ($m['score2'] - $m['score1']);
                                    
                                    if($m['winner_id'] == $p1){
                                        $stats[$p1]['won']++;
                                        $stats[$p1]['points'] += 3; // Standard 3 pts for win? Or user asked for "Points"
                                        $stats[$p2]['lost']++;
                                    } else {
                                        $stats[$p2]['won']++;
                                        $stats[$p2]['points'] += 3;
                                        $stats[$p1]['lost']++;
                                    }
                                }
                            }
                        }
                        
                        // Sort Groups keys
                        ksort($groups_assigned);
                        
                        foreach($groups_assigned as $g_name => $members):
                            // Sort members by Points DESC, then Frame Diff DESC
                            usort($members, function($a, $b) use ($stats){
                                if($stats[$b]['points'] == $stats[$a]['points']){
                                    return $stats[$b]['frame_diff'] <=> $stats[$a]['frame_diff'];
                                }
                                return $stats[$b]['points'] <=> $stats[$a]['points'];
                            });
                        ?>
                            <div class="col-md-6 mb-4">
                                <div class="card card-outline card-info">
                                    <div class="card-header">
                                        <h5 class="card-title">Grupo <?php echo $g_name ?></h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Pos</th>
                                                    <th>Jugador</th>
                                                    <th class="text-center">PJ</th>
                                                    <th class="text-center">G</th>
                                                    <th class="text-center">P</th>
                                                    <th class="text-center">Dif</th>
                                                    <th class="text-center">Pts</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $pos = 1;
                                                // Get qualifier config
                                                $l_conf = isset($league_config) ? json_decode($league_config, true) : [];
                                                $q_a = isset($l_conf['qualify_a']) ? $l_conf['qualify_a'] : 2;
                                                $q_b = isset($l_conf['qualify_b']) ? $l_conf['qualify_b'] : 0;
                                                
                                                foreach($members as $mid): 
                                                    // Get Name
                                                    $name_disp = "TBD";
                                                    if(strpos($mid, 'team_')===0){
                                                        $tid_real = substr($mid, 5);
                                                        $name_disp = "Equipo $tid_real";
                                                    } else {
                                                        $p_row = $conn->query("SELECT name FROM tournament_players WHERE id='$mid'")->fetch_assoc();
                                                        if($p_row) $name_disp = $p_row['name'];
                                                    }
                                                    
                                                    // Coloring
                                                    $row_class = "";
                                                    if($pos <= $q_a) $row_class = "table-success";
                                                    elseif($pos <= ($q_a + $q_b)) $row_class = "table-warning";
                                                ?>
                                                <tr class="<?php echo $row_class ?>">
                                                    <td><?php echo $pos++ ?></td>
                                                    <td><?php echo $name_disp ?></td>
                                                    <td class="text-center"><?php echo $stats[$mid]['played'] ?></td>
                                                    <td class="text-center"><?php echo $stats[$mid]['won'] ?></td>
                                                    <td class="text-center"><?php echo $stats[$mid]['lost'] ?></td>
                                                    <td class="text-center"><?php echo $stats[$mid]['frame_diff'] ?></td>
                                                    <td class="text-center font-weight-bold"><?php echo $stats[$mid]['points'] ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                        <div class="p-2">
                                            <small><span class="badge badge-success">&nbsp;</span> Clasifica Liga A</small>
                                            <small><span class="badge badge-warning">&nbsp;</span> Clasifica Liga B</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(function(){
        // Tab Persistence
        $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
            localStorage.setItem('activeTab', $(e.target).attr('href'));
        });
        var activeTab = localStorage.getItem('activeTab');
        if(activeTab){
            $('#custom-content-below-tab a[href="' + activeTab + '"]').tab('show');
        }
        // Search Filter Available
        $("#search_player").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#available_players_list .list-group-item").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Search Filter Inscribed
        $("#search_inscribed").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#inscribed_list tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // Update selected count dynamically
        $(document).on('change', '.player-checkbox', function(){
            var count = $('.player-checkbox:checked').length;
            $('#selected_count').text(count);
        });

        // Bulk Add
        $('#add_selected_players').click(function(){
            var checked = $('.player-checkbox:checked').length;
            if(checked == 0){
                alert_toast("Seleccione al menos un jugador", 'warning');
                return;
            }
            
            // Get current capacity info
            var format = '<?php echo isset($format) ? $format : "individual" ?>';
            var player_count = <?php echo isset($player_count) ? $player_count : 0 ?>;
            var max_capacity = player_count;
            
            // For duos, double the capacity
            if(format == 'duos'){
                max_capacity = player_count * 2;
            }
            
            // Get current inscribed count
            var current_inscribed = <?php echo $conn->query("SELECT COUNT(*) as cnt FROM `tournament_inscriptions` WHERE tournament_id = '{$id}'")->fetch_assoc()['cnt'] ?>;
            
            // Check Capacity
            var available_slots = max_capacity - current_inscribed;
            if(checked > available_slots){
                alert_toast("Error: Intentas agregar " + checked + " jugadores, pero solo quedan " + available_slots + " cupos disponibles.", 'error');
                return;
            }

            start_loader()
            $.ajax({
                url:_base_url_+'classes/Master.php?f=save_inscription_bulk',
                method:'POST',
                data: $('#bulk-inscription-form').serialize(),
                dataType:'json',
                success:function(resp){
                    if(resp.status=='success'){
                        location.reload()
                    }else{
                        alert_toast("Error al inscribir",'error');
                        end_loader()
                    }
                }
            })
        })

        $('#new_player_modal').click(function(){
            uni_modal("Crear Nuevo Jugador", "torneos/manage_player_modal.php")
        })

        $('.delete_inscription').click(function(){
            _conf("¿Remover jugador del torneo?", "delete_inscription", [$(this).attr('data-id'), '<?php echo $id ?>'])
        })
        $('#start_tournament').click(function(){
             var inscribed = parseInt($('#inscribed_count').text());
             if(inscribed < 2){
                 alert_toast("Se necesitan al menos 2 jugadores", 'warning');
                 return;
             }
            uni_modal("Configuración de Sorteo", "torneos/start_tournament_modal.php?id=<?php echo $id ?>")
        })

        // Auto-Save on Input Change
        $('.score-input').change(function(){
            var match_div = $(this).closest('.match');
            var id = $(this).attr('data-id');
            var s1 = match_div.find('[data-field="score1"]').val();
            var s2 = match_div.find('[data-field="score2"]').val();
            
            if(s1 < 0 || s2 < 0){
                alert_toast("Los marcadores no pueden ser negativos", 'warning');
                return;
            }

            // Input validation: ensure not empty to avoid weird states, or treat empty as 0?
            // Let's allow saving whatever is there, backend handles it.

            // Visual feedback - simple opacity change or similar
            match_div.css('opacity', '0.5');

            $.ajax({
                url:_base_url_+'classes/Master.php?f=update_match',
                method:'POST',
                data:{id:id, score1:s1, score2:s2},
                dataType:'json',
                success:function(resp){
                    match_div.css('opacity', '1');
                    if(resp.status=='success'){
                        
                        // Update Visuals Locally (Bold Winner)
                        match_div.find('.player-name-label').removeClass('text-success font-weight-bold');
                        if(parseInt(s1) > parseInt(s2)){
                            match_div.find('.player-name-label').first().addClass('text-success font-weight-bold');
                        } else if(parseInt(s2) > parseInt(s1)){
                            match_div.find('.player-name-label').last().addClass('text-success font-weight-bold');
                        }

                        if(resp.tournament_complete){
                            // Final Match logic
                             Swal.fire({
                                title: '¡Campeón Definido!',
                                text: "El ganador de torneo es: " + resp.champion_name,
                                icon: 'success',
                                confirmButtonColor: '#3085d6',
                                confirmButtonText: 'Proclamar Campeón'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Force switch to Llaves tab before reload
                                    localStorage.setItem('activeTab', '#custom-content-below-bracket');
                                    location.reload();
                                }
                            })
                        } else if(resp.round_complete){
                            // Sweet Alert for Round Completion
                            Swal.fire({
                                title: '¡Ronda Completa!',
                                text: "¿Deseas continuar con la llave actual o sortear la siguiente ronda?",
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Continuar Llave',
                                cancelButtonText: 'Sortear Aleatorio'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Advance Round Logic (Standard)
                                    // Show Custom Loader
                                    $('#billiard-loader-overlay').css('display', 'flex');
                                    
                                    setTimeout(function(){
                                        $.ajax({
                                            url:_base_url_+'classes/Master.php?f=advance_round',
                                            method:'POST',
                                            data:{id: '<?php echo $id ?>'},
                                            dataType:'json',
                                            success:function(resp){
                                                if(resp.status=='success'){
                                                    // Force switch to Llaves tab before reload
                                                    localStorage.setItem('activeTab', '#custom-content-below-bracket');
                                                    location.reload()
                                                }else{
                                                    $('#billiard-loader-overlay').hide();
                                                    alert_toast("Error al avanzar ronda",'error');
                                                }
                                            },
                                            error: function(){
                                                $('#billiard-loader-overlay').hide();
                                                alert_toast("Error de conexión",'error');
                                            }
                                        })
                                    }, 3000); // 3 Seconds Delay

                                } else if (result.dismiss === Swal.DismissReason.cancel) {
                                    // User chose Randomize
                                    // Show Custom Loader
                                    $('#billiard-loader-overlay').css('display', 'flex');

                                    setTimeout(function(){
                                        $.ajax({
                                            url:_base_url_+'classes/Master.php?f=advance_round_random',
                                            method:'POST',
                                            data:{id: '<?php echo $id ?>'},
                                            dataType:'json',
                                            success:function(resp){
                                                if(resp.status=='success'){
                                                    // Force switch to Llaves tab before reload
                                                    localStorage.setItem('activeTab', '#custom-content-below-bracket');
                                                    location.reload()
                                                }else{
                                                    $('#billiard-loader-overlay').hide();
                                                    alert_toast("Error al avanzar ronda aleatoriamente",'error');
                                                }
                                            },
                                            error: function(){
                                                $('#billiard-loader-overlay').hide();
                                                alert_toast("Error de conexión",'error');
                                            }
                                        })
                                    }, 3000); // 3 Seconds Delay
                                }
                            })
                        } /* ELSE: Do nothing, just stay on page (Auto-saved) */
                        
                    }else{
                        alert_toast("Error updating match",'error');
                    }
                },
                error: function(){
                    match_div.css('opacity', '1');
                    alert_toast("Error de red",'error');
                }
            })
        })
        
        // Reset Logic (Optional)
        $('#reset_tournament').click(function(){
             _conf("¿Reiniciar todo el torneo? Se perderán los resultados.", "reset_tournament_func", ['<?php echo $id ?>'])
        })

        // Select All Players Logic
        $('#select_all_players').click(function(e){
            e.preventDefault();
            // Toggle all visible checkboxes
            var all_checked = $('.player-checkbox:visible:checked').length == $('.player-checkbox:visible').length;
            $('.player-checkbox:visible').prop('checked', !all_checked);
        });

        // TEAM PAIRING LOGIC FOR DUOS
        $(document).on('change', '.team-player-checkbox', function(){
            var checked_count = $('.team-player-checkbox:checked').length;
            if(checked_count == 2){
                $('#form_team_btn').prop('disabled', false);
            } else {
                $('#form_team_btn').prop('disabled', true);
            }
        });

        $('#form_team_btn').click(function(e){
            e.preventDefault();
            var selected = [];
            $('.team-player-checkbox:checked').each(function(){
                selected.push($(this).val());
            });
            
            if(selected.length != 2){
                alert_toast('Debes seleccionar exactamente 2 jugadores', 'warning');
                return;
            }

            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/Master.php?f=form_team',
                method: 'POST',
                data: {
                    tournament_id: '<?php echo $id ?>',
                    player_ids: selected
                },
                dataType: 'json',
                success: function(resp){
                    if(resp.status == 'success'){
                        alert_toast('Pareja formada exitosamente', 'success');
                        location.reload();
                    } else {
                        alert_toast(resp.msg || 'Error al formar pareja', 'error');
                        end_loader();
                    }
                },
                error: function(){
                    alert_toast('Error de conexión', 'error');
                    end_loader();
                }
            });
        });

        $('#auto_pair_teams').click(function(e){
            e.preventDefault();
            _conf('¿Emparejar automáticamente a todos los jugadores sin pareja?', 'auto_pair_teams_func', ['<?php echo $id ?>']);
        });

        $('.break_team').click(function(e){
            e.preventDefault();
            var team_id = $(this).data('team-id');
            _conf('¿Separar esta pareja?', 'break_team_func', [team_id, '<?php echo $id ?>']);
        });
    })

    function delete_inscription($player_id, $tournament_id){
         start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_inscription",
            method:"POST",
            data:{player_id: $player_id, tournament_id: $tournament_id},
            dataType:"json",
            error:err=>{
                console.log(err)
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp== 'object' && resp.status == 'success'){
                    location.reload();
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        })
    }
    
    function reset_tournament_func($id){
        // Not implemented on backend yet, but placeholder
        location.reload();
    }

    function auto_pair_teams_func($tournament_id){
        start_loader();
        $.ajax({
            url: _base_url_ + 'classes/Master.php?f=auto_pair_teams',
            method: 'POST',
            data: {tournament_id: $tournament_id},
            dataType: 'json',
            success: function(resp){
                if(resp.status == 'success'){
                    alert_toast('Parejas formadas automáticamente', 'success');
                    location.reload();
                } else {
                    alert_toast(resp.msg || 'Error al emparejar', 'error');
                    end_loader();
                }
            },
            error: function(){
                alert_toast('Error de conexión', 'error');
                end_loader();
            }
        });
    }

    function break_team_func($team_id, $tournament_id){
        start_loader();
        $.ajax({
            url: _base_url_ + 'classes/Master.php?f=break_team',
            method: 'POST',
            data: {team_id: $team_id, tournament_id: $tournament_id},
            dataType: 'json',
            success: function(resp){
                if(resp.status == 'success'){
                    alert_toast('Pareja separada', 'success');
                    location.reload();
                } else {
                    alert_toast(resp.msg || 'Error al separar pareja', 'error');
                    end_loader();
                }
            },
            error: function(){
                alert_toast('Error de conexión', 'error');
                end_loader();
            }
        });
    }
</script>
