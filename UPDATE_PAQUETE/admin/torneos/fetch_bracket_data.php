<?php
require_once('../../config.php');

$id = $_POST['id'];
$data = [];

// Get tournament info including format
$t_qry = $conn->query("SELECT active_round, format FROM tournaments WHERE id = '{$id}'");
$active_round = 1;
$format = 'individual';

if($t_qry->num_rows > 0){
    $t_data = $t_qry->fetch_assoc();
    if($t_data['active_round'] > 0){
        $active_round = $t_data['active_round'];
    }
    $format = $t_data['format'] ?? 'individual';
}

$rounds = $conn->query("SELECT MAX(match_round) as max_round FROM `tournament_matches` where tournament_id = '{$id}'")->fetch_assoc()['max_round'];
if($active_round > $rounds) $active_round = $rounds;

// Only return data up to active_round
for($r=1; $r<=$rounds; $r++){
    if($r > $active_round) continue;
    
    $matches_qry = $conn->query("SELECT m.*, p1.name as p1name, p2.name as p2name FROM `tournament_matches` m LEFT JOIN tournament_players p1 ON m.player1_id = p1.id LEFT JOIN tournament_players p2 ON m.player2_id = p2.id WHERE m.tournament_id = '{$id}' AND m.match_round = '{$r}' ORDER BY m.match_index ASC");
    $matches = [];
    while($row = $matches_qry->fetch_assoc()){
        // Handle team display for duos
        if($format == 'duos'){
            if($row['player1_id'] && strpos($row['player1_id'], 'team_') === 0){
                $team_id = str_replace('team_', '', $row['player1_id']);
                $team_members = $conn->query("SELECT p.name FROM tournament_inscriptions i INNER JOIN tournament_players p ON i.player_id = p.id WHERE i.tournament_id = '{$id}' AND i.team_id = '{$team_id}'")->fetch_all(MYSQLI_ASSOC);
                if(count($team_members) > 0){
                    $row['p1name'] = implode(' & ', array_column($team_members, 'name'));
                }
            }
            if($row['player2_id'] && strpos($row['player2_id'], 'team_') === 0){
                $team_id = str_replace('team_', '', $row['player2_id']);
                $team_members = $conn->query("SELECT p.name FROM tournament_inscriptions i INNER JOIN tournament_players p ON i.player_id = p.id WHERE i.tournament_id = '{$id}' AND i.team_id = '{$team_id}'")->fetch_all(MYSQLI_ASSOC);
                if(count($team_members) > 0){
                    $row['p2name'] = implode(' & ', array_column($team_members, 'name'));
                }
            }
        }
        $matches[] = $row;
    }
    $data[$r] = $matches;
}

// Check for Champion
$winner_check = $conn->query("SELECT t.winner_id, p.name FROM tournaments t LEFT JOIN tournament_players p ON t.winner_id = p.id WHERE t.id = '{$id}' AND t.status = 2");
if($winner_check->num_rows > 0){
    $w_row = $winner_check->fetch_assoc();
    $data['champion'] = $w_row;
}
echo json_encode($data);
?>
