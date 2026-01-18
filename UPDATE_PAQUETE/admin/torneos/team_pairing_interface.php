<?php
// Team Pairing Interface for Duos Tournaments
$inscriptions_query = $conn->query("SELECT i.*, p.name, p.club, p.department FROM `tournament_inscriptions` i inner join `tournament_players` p on i.player_id = p.id where i.tournament_id = '{$id}' order by i.team_id ASC, p.name asc");

$teams = [];
$solo_players = [];

while($row = $inscriptions_query->fetch_assoc()){
    if($row['team_id']){
        $teams[$row['team_id']][] = $row;
    } else {
        $solo_players[] = $row;
    }
}
?>

<div class="p-3">
    <div class="alert alert-info mb-2">
        <i class="fa fa-info-circle"></i> <strong>Modo Parejas:</strong> Selecciona 2 jugadores y haz clic en "Formar Pareja" para emparejarlos.
    </div>
    <div class="mb-2 d-flex flex-wrap" style="gap: 5px;">
        <button class="btn btn-sm btn-success" id="form_team_btn" disabled>
            <i class="fa fa-users"></i> Formar Pareja
        </button>
        <button class="btn btn-sm btn-warning" id="auto_pair_teams">
            <i class="fa fa-random"></i> Emparejar Automáticamente
        </button>
    </div>
    <div id="teams_container">
        <?php 
        // Display formed teams
        if(count($teams) > 0):
            echo '<h6 class="text-success"><i class="fa fa-check-circle"></i> Parejas Formadas (' . count($teams) . ')</h6>';
            foreach($teams as $team_id => $members):
        ?>
        <div class="card mb-2 border-success">
            <div class="card-body p-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Equipo <?php echo $team_id ?></strong>
                        <div class="small">
                            <?php foreach($members as $m): ?>
                            <span class="badge badge-success"><?php echo $m['name'] ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php if(!$is_started): ?>
                    <button class="btn btn-xs btn-danger break_team" data-team-id="<?php echo $team_id ?>">
                        <i class="fa fa-unlink"></i> Separar
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php 
            endforeach;
        endif;
        
        // Display solo players
        if(count($solo_players) > 0):
            echo '<h6 class="text-warning mt-3"><i class="fa fa-user"></i> Jugadores Sin Pareja (' . count($solo_players) . ')</h6>';
            foreach($solo_players as $player):
        ?>
        <div class="list-group-item p-2 team-player-item d-flex justify-content-between align-items-center">
            <div class="custom-control custom-checkbox flex-grow-1">
                <input class="custom-control-input team-player-checkbox" type="checkbox" id="team_p_<?php echo $player['player_id'] ?>" value="<?php echo $player['player_id'] ?>">
                <label for="team_p_<?php echo $player['player_id'] ?>" class="custom-control-label">
                    <?php echo $player['name'] ?>
                    <small class="text-muted d-block"><?php echo $player['club'] ?> - <?php echo $player['department'] ?></small>
                </label>
            </div>
            <?php if(!$is_started): ?>
            <button class="btn btn-xs btn-danger delete_inscription" data-id="<?php echo $player['player_id'] ?>">
                <i class="fa fa-times"></i>
            </button>
            <?php endif; ?>
        </div>
        <?php 
            endforeach;
        endif;
        ?>
    </div>
</div>
