<?php
require_once('../config.php');
class Master extends DBConnection
{
	private $settings;
	public function __construct()
	{
		global $_settings;
		$this->settings = $_settings;
		parent::__construct();
	}
	public function __destruct()
	{
		parent::__destruct();
	}
	function capture_err()
	{
		if (!$this->conn->error)
			return false;
		else {
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
			return json_encode($resp);
			exit;
		}
	}
	function delete_img()
	{
		extract($_POST);
		if (is_file($path)) {
			if (unlink($path)) {
				$resp['status'] = 'success';
			} else {
				$resp['status'] = 'failed';
				$resp['error'] = 'failed to delete ' . $path;
			}
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = 'Unkown ' . $path . ' path';
		}
		return json_encode($resp);
	}
	function save_category()
	{
		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (!in_array($k, array('id'))) {
				if (!empty($data)) $data .= ",";
				$v = htmlspecialchars($this->conn->real_escape_string($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `category_list` where `name` = '{$name}' and delete_flag = 0 " . (!empty($id) ? " and id != {$id} " : "") . " ")->num_rows;
		if ($this->capture_err())
			return $this->capture_err();
		if ($check > 0) {
			$resp['status'] = 'failed';
			$resp['msg'] = "La categoría ya existe.";
			return json_encode($resp);
			exit;
		}
		if (empty($id)) {
			$sql = "INSERT INTO `category_list` set {$data} ";
		} else {
			$sql = "UPDATE `category_list` set {$data} where id = '{$id}' ";
		}
		$save = $this->conn->query($sql);
		if ($save) {
			$cid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['cid'] = $cid;
			$resp['status'] = 'success';
			if (empty($id))
				$resp['msg'] = "Nueva categoría guardada con éxito.";
			else
				$resp['msg'] = " Categoría actualizada con éxito.";
		} else {
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error . "[{$sql}]";
		}
		// if($resp['status'] == 'success')
		// 	$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_category()
	{
		extract($_POST);
		$del = $this->conn->query("UPDATE `category_list` set `delete_flag` = 1 where id = '{$id}'");
		if ($del) {
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success', " Categoría eliminada con éxito.");
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function save_menu()
	{
		extract($_POST);
		$data = "";
		foreach ($_POST as $k => $v) {
			if (!in_array($k, array('id'))) {
				if (!empty($data)) $data .= ",";
				$v = htmlspecialchars($this->conn->real_escape_string($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		$check = $this->conn->query("SELECT * FROM `menu_list` where `code` = '{$code}' and delete_flag = 0 " . (!empty($id) ? " and id != {$id} " : "") . " ")->num_rows;
		if ($this->capture_err())
			return $this->capture_err();
		if ($check > 0) {
			$resp['status'] = 'failed';
			$resp['msg'] = "El código de menú ya existe.";
			return json_encode($resp);
			exit;
		}
		if (empty($id)) {
			$sql = "INSERT INTO `menu_list` set {$data} ";
		} else {
			$sql = "UPDATE `menu_list` set {$data} where id = '{$id}' ";
		}
		$save = $this->conn->query($sql);
		if ($save) {
			$iid = !empty($id) ? $id : $this->conn->insert_id;
			$resp['iid'] = $iid;
			$resp['status'] = 'success';
			if (empty($id))
				$resp['msg'] = "Menú creado con éxito.";
			else
				$resp['msg'] = " Menú actualizado con éxito.";
		} else {
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error . "[{$sql}]";
		}
		// if($resp['status'] == 'success')
		// 	$this->settings->set_flashdata('success',$resp['msg']);
		return json_encode($resp);
	}
	function delete_menu()
	{
		extract($_POST);
		$del = $this->conn->query("UPDATE `menu_list` set `delete_flag` = 1 where id = '{$id}'");
		if ($del) {
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success', " Menú eliminado con éxito.");
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function save_tournament(){
		extract($_POST);
        // Defaults/Fallbacks to prevent SQL errors
        if(!isset($_POST['player_count']) || empty($_POST['player_count'])) $_POST['player_count'] = 4;
        if(!isset($_POST['type']) || empty($_POST['type'])) $_POST['type'] = 'Single Elimination';
        if(!isset($_POST['format']) || empty($_POST['format'])) $_POST['format'] = 'individual';
        
        // Remove debug log
        // file_put_contents('debug_post.txt', print_r($_POST, true)); 

		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
                // Serialize arrays (like tables[]) into comma strings
                if(is_array($v)){
                    $v = implode(',', $v);
                }
				if(!empty($data)) $data .=",";
				$v = htmlspecialchars($this->conn->real_escape_string($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		if(empty($id)){
			$sql = "INSERT INTO `tournaments` set {$data} ";
		}else{
			$sql = "UPDATE `tournaments` set {$data} where id = '{$id}' ";
		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "Torneo creado con éxito.";
			else
				$resp['msg'] = "Torneo actualizado con éxito.";
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		return json_encode($resp);
	}
	function delete_tournament(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `tournaments` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success',"Torneo eliminado con éxito.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
    function save_player(){
		extract($_POST);
		$data = "";
		foreach($_POST as $k =>$v){
			if(!in_array($k,array('id'))){
				if(!empty($data)) $data .=",";
				$v = htmlspecialchars($this->conn->real_escape_string($v));
				$data .= " `{$k}`='{$v}' ";
			}
		}
		if(empty($id)){
			$sql = "INSERT INTO `tournament_players` set {$data} ";
		}else{
			$sql = "UPDATE `tournament_players` set {$data} where id = '{$id}' ";
		}
		$save = $this->conn->query($sql);
		if($save){
			$resp['status'] = 'success';
			if(empty($id))
				$resp['msg'] = "Jugador creado con éxito.";
			else
				$resp['msg'] = "Jugador actualizado con éxito.";
		}else{
			$resp['status'] = 'failed';
			$resp['err'] = $this->conn->error."[{$sql}]";
		}
		return json_encode($resp);
	}
	function delete_player(){
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `tournament_players` where id = '{$id}'");
		if($del){
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success',"Jugador eliminado con éxito.");
		}else{
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
    function delete_all_players(){
        $del = $this->conn->query("DELETE FROM `tournament_players`");
        if($del){
            $this->conn->query("ALTER TABLE `tournament_players` AUTO_INCREMENT = 1");
            $resp['status'] = 'success';
            $this->settings->set_flashdata('success',"Todos los jugadores han sido eliminados.");
        }else{
            $resp['status'] = 'failed';
            $resp['error'] = $this->conn->error;
        }
        return json_encode($resp);
    }
    function save_inscription(){
        extract($_POST);
        $check = $this->conn->query("SELECT * FROM `tournament_inscriptions` where tournament_id = '{$tournament_id}' and player_id = '{$player_id}'")->num_rows;
        if($check > 0){
             $resp['status'] = 'failed'; 
             $resp['msg'] = 'Jugador ya inscrito';
             return json_encode($resp);
        }
        $sql = "INSERT INTO `tournament_inscriptions` set tournament_id = '{$tournament_id}', player_id = '{$player_id}'";
        if($this->conn->query($sql)){
            $resp['status'] = 'success';
        }else{
            $resp['status'] = 'failed';
        }
        return json_encode($resp);
    }
    function delete_inscription(){
        extract($_POST);
        $sql = "DELETE FROM `tournament_inscriptions` where tournament_id = '{$tournament_id}' and player_id = '{$player_id}'";
        if($this->conn->query($sql)){
            $resp['status'] = 'success';
        }else{
            $resp['status'] = 'failed';
        }
        return json_encode($resp);
    }
    function save_inscription_bulk(){
        extract($_POST);
        $data = "";
        if(isset($player_id) && is_array($player_id)){
            foreach($player_id as $pid){
                if(!empty($data)) $data .= ", ";
                $data .= "('{$tournament_id}', '{$pid}')";
            }
        }
        if(empty($data)){
            $resp['status'] = 'failed';
            $resp['msg'] = 'No players selected';
            return json_encode($resp);
        }
        $sql = "INSERT IGNORE INTO `tournament_inscriptions` (tournament_id, player_id) VALUES {$data}";
        if($this->conn->query($sql)){
            $resp['status'] = 'success';
        }else{
             $resp['status'] = 'failed';
             $resp['err'] = $this->conn->error;
        }
        return json_encode($resp);
    }

    function form_team(){
        extract($_POST);
        $resp = array();
        
        if(!isset($player_ids) || !is_array($player_ids) || count($player_ids) != 2){
            $resp['status'] = 'failed';
            $resp['msg'] = 'Debes seleccionar exactamente 2 jugadores';
            return json_encode($resp);
        }

        // Get next available team_id
        $max_team = $this->conn->query("SELECT MAX(team_id) as max_id FROM `tournament_inscriptions` WHERE tournament_id = '{$tournament_id}'")->fetch_assoc();
        $new_team_id = ($max_team['max_id'] ?? 0) + 1;

        // Update both players with the new team_id
        $p1 = $this->conn->real_escape_string($player_ids[0]);
        $p2 = $this->conn->real_escape_string($player_ids[1]);
        
        $sql = "UPDATE `tournament_inscriptions` SET team_id = '{$new_team_id}' WHERE tournament_id = '{$tournament_id}' AND player_id IN ('{$p1}', '{$p2}')";
        
        if($this->conn->query($sql)){
            $resp['status'] = 'success';
            $resp['msg'] = 'Pareja formada exitosamente';
        } else {
            $resp['status'] = 'failed';
            $resp['msg'] = 'Error al formar pareja: ' . $this->conn->error;
        }
        
        return json_encode($resp);
    }

    function break_team(){
        extract($_POST);
        $resp = array();
        
        $sql = "UPDATE `tournament_inscriptions` SET team_id = NULL WHERE tournament_id = '{$tournament_id}' AND team_id = '{$team_id}'";
        
        if($this->conn->query($sql)){
            $resp['status'] = 'success';
            $resp['msg'] = 'Pareja separada';
        } else {
            $resp['status'] = 'failed';
            $resp['msg'] = 'Error al separar pareja';
        }
        
        return json_encode($resp);
    }

    function auto_pair_teams(){
        extract($_POST);
        $resp = array();
        
        // Get all solo players (without team_id)
        $solo_players = $this->conn->query("SELECT player_id FROM `tournament_inscriptions` WHERE tournament_id = '{$tournament_id}' AND (team_id IS NULL OR team_id = 0) ORDER BY RAND()");
        
        $players = [];
        while($row = $solo_players->fetch_assoc()){
            $players[] = $row['player_id'];
        }
        
        if(count($players) < 2){
            $resp['status'] = 'failed';
            $resp['msg'] = 'No hay suficientes jugadores sin pareja';
            return json_encode($resp);
        }

        // Get next available team_id
        $max_team = $this->conn->query("SELECT MAX(team_id) as max_id FROM `tournament_inscriptions` WHERE tournament_id = '{$tournament_id}'")->fetch_assoc();
        $next_team_id = ($max_team['max_id'] ?? 0) + 1;

        // Pair them up
        $paired = 0;
        for($i = 0; $i < count($players) - 1; $i += 2){
            $p1 = $players[$i];
            $p2 = $players[$i + 1];
            
            $this->conn->query("UPDATE `tournament_inscriptions` SET team_id = '{$next_team_id}' WHERE tournament_id = '{$tournament_id}' AND player_id IN ('{$p1}', '{$p2}')");
            $next_team_id++;
            $paired += 2;
        }

        $resp['status'] = 'success';
        $resp['msg'] = "Se formaron " . ($paired / 2) . " parejas automáticamente";
        
        return json_encode($resp);
    }

    function generate_bracket(){
        extract($_POST);
        $t = $this->conn->query("SELECT * FROM tournaments where id = '{$id}'")->fetch_assoc();
        $capacity = intval($t['player_count']);
        $elim_type = isset($t['type']) ? $t['type'] : 'Single Elimination';
        $format = isset($t['format']) ? $t['format'] : 'individual';
        
        if($format == 'duos'){
            // DUOS MODE: Work with teams instead of individual players
            
            // First, auto-pair any remaining solo players
            $solo_players = $this->conn->query("SELECT player_id FROM `tournament_inscriptions` WHERE tournament_id = '{$id}' AND (team_id IS NULL OR team_id = 0) ORDER BY RAND()");
            $solo_list = [];
            while($row = $solo_players->fetch_assoc()){
                $solo_list[] = $row['player_id'];
            }
            
            if(count($solo_list) >= 2){
                // Auto-pair them
                $max_team = $this->conn->query("SELECT MAX(team_id) as max_id FROM `tournament_inscriptions` WHERE tournament_id = '{$id}'")->fetch_assoc();
                $next_team_id = ($max_team['max_id'] ?? 0) + 1;
                
                for($i = 0; $i < count($solo_list) - 1; $i += 2){
                    $p1 = $solo_list[$i];
                    $p2 = $solo_list[$i + 1];
                    $this->conn->query("UPDATE `tournament_inscriptions` SET team_id = '{$next_team_id}' WHERE tournament_id = '{$id}' AND player_id IN ('{$p1}', '{$p2}')");
                    $next_team_id++;
                }
            }
            
            // Get all teams
            $teams_qry = $this->conn->query("SELECT team_id, GROUP_CONCAT(player_id) as player_ids, GROUP_CONCAT(p.department) as departments FROM tournament_inscriptions i INNER JOIN tournament_players p ON i.player_id = p.id WHERE i.tournament_id = '{$id}' AND team_id IS NOT NULL GROUP BY team_id ORDER BY team_id");
            
            $teams = [];
            while($row = $teams_qry->fetch_assoc()){
                $teams[] = [
                    'id' => $row['team_id'],
                    'player_ids' => $row['player_ids'],
                    'department' => explode(',', $row['departments'])[0] // Use first player's dept for seeding
                ];
            }
            
            // Validate minimum teams
            if(count($teams) < 1){
                $resp['status'] = 'failed'; 
                $resp['msg'] = "Necesitas al menos 1 pareja (2 jugadores) para iniciar el torneo."; 
                return json_encode($resp);
            }
            
            if(count($teams) > $capacity){
                $resp['status'] = 'failed'; 
                $resp['msg'] = "Hay más equipos inscritos que la capacidad del torneo."; 
                return json_encode($resp);
            }
            
            // Seeding Logic for teams
            if($seeding == 'random'){
                shuffle($teams);
            } else {
                usort($teams, function($a, $b) { return strcmp($a['department'], $b['department']); });
                $half = ceil(count($teams)/2);
                $interleaved = [];
                for($i=0; $i<$half; $i++){
                    if(isset($teams[$i])) $interleaved[] = $teams[$i];
                    if(isset($teams[$i+$half])) $interleaved[] = $teams[$i+$half];
                }
                $teams = $interleaved;
            }
            
            while(count($teams) < $capacity){ $teams[] = null; }
            $this->conn->query("DELETE FROM tournament_matches WHERE tournament_id = '{$id}'");
            
            // Generate bracket with teams
            if($elim_type == 'Double Elimination'){
                return $this->generate_double_elimination_duos($id, $teams, $capacity);
            } elseif($elim_type == 'League'){
                return $this->generate_league_duos($id, $teams, $capacity);
            } else {
                return $this->generate_single_elimination_duos($id, $teams, $capacity);
            }
            
        } else {
            // INDIVIDUAL MODE: Original logic
            $players_qry = $this->conn->query("SELECT p.id, p.club, p.department FROM tournament_players p INNER JOIN tournament_inscriptions i ON p.id = i.player_id WHERE i.tournament_id = '{$id}'");
            $players = [];
            while($row = $players_qry->fetch_assoc()) $players[] = $row;
            
            if(count($players) > $capacity){
                 $resp['status'] = 'failed'; $resp['msg'] = "Hay más jugadores inscritos que la capacidad del torneo."; return json_encode($resp);
            }
            
            // Seeding Logic (Common)
            if($seeding == 'random'){
                 shuffle($players);
            } else {
                 usort($players, function($a, $b) { return strcmp($a['department'], $b['department']); });
                 $half = ceil(count($players)/2);
                 $interleaved = [];
                 for($i=0; $i<$half; $i++){
                     if(isset($players[$i])) $interleaved[] = $players[$i];
                     if(isset($players[$i+$half])) $interleaved[] = $players[$i+$half];
                 }
                 $players = $interleaved;
            }

            while(count($players) < $capacity){ $players[] = null; }
            $this->conn->query("DELETE FROM tournament_matches WHERE tournament_id = '{$id}'");

            if($elim_type == 'Double Elimination'){
                return $this->generate_double_elimination($id, $players, $capacity);
            } elseif($elim_type == 'League'){
                return $this->generate_league($id, $players, $capacity);
            } else {
                // Single Elimination (Standard)
                return $this->generate_single_elimination($id, $players, $capacity);
            }
        }
    }

    function generate_single_elimination($id, $players, $capacity){
        $rounds = log($capacity, 2);
        $match_map = []; 
        $r1_matches = $capacity / 2;
        
        for($i=0; $i < $r1_matches; $i++){
            $p1 = $players[$i*2];
            $p2 = $players[$i*2+1];
            $p1_id = $p1 ? $p1['id'] : 'NULL';
            $p2_id = $p2 ? $p2['id'] : 'NULL';
            $winner = 'NULL';
            if($p1_id != 'NULL' && $p2_id == 'NULL') $winner = $p1_id;
            if($p1_id == 'NULL' && $p2_id != 'NULL') $winner = $p2_id;
            
            $sql = "INSERT INTO tournament_matches (tournament_id, match_round, match_index, player1_id, player2_id, winner_id, bracket_group) VALUES ('{$id}', 1, ".($i+1).", $p1_id, $p2_id, $winner, 'winners')";
            $this->conn->query($sql);
            $match_map[1][$i+1] = $this->conn->insert_id;
        }

        for($r=2; $r<=$rounds; $r++){
            $match_count = $capacity / pow(2, $r);
            for($i=0; $i < $match_count; $i++){
                 $prev1_idx = $i*2 + 1;
                 $prev2_idx = $i*2 + 2;
                 $prev1_id = $match_map[$r-1][$prev1_idx];
                 $prev2_id = $match_map[$r-1][$prev2_idx];
                 
                 $prev1_data = $this->conn->query("SELECT winner_id FROM tournament_matches WHERE id='$prev1_id'")->fetch_assoc();
                 $prev2_data = $this->conn->query("SELECT winner_id FROM tournament_matches WHERE id='$prev2_id'")->fetch_assoc();
                 $p1_id = ($prev1_data && $prev1_data['winner_id']) ? $prev1_data['winner_id'] : 'NULL';
                 $p2_id = ($prev2_data && $prev2_data['winner_id']) ? $prev2_data['winner_id'] : 'NULL';
                 
                 $sql = "INSERT INTO tournament_matches (tournament_id, match_round, match_index, player1_id, player2_id, winner_id, bracket_group) VALUES ('{$id}', $r, ".($i+1).", $p1_id, $p2_id, 'NULL', 'winners')";
                 $this->conn->query($sql);
                 $match_map[$r][$i+1] = $this->conn->insert_id;
            }
        }
        $this->conn->query("UPDATE tournaments SET status = 1, active_round = 1 WHERE id = '{$id}'");
        $resp['status'] = 'success';
        return json_encode($resp);
    }

    function generate_double_elimination($id, $players, $capacity){
        // Generate Winners Bracket roughly same as Single, but we need to track it differently
        // We will just call Single Elim gen for now to get the winners bracket, 
        // Logic for full DE requires explicit mapping of loser drops. 
        // For this step I'm setting up the architecture. 
        // Actual Full DE Implementation will follow in next step.
        return $this->generate_single_elimination($id, $players, $capacity);
    }
    
    function generate_league($id, $players, $capacity){
        // Individual
        $participants = [];
        foreach($players as $p) if($p && isset($p['id'])) $participants[] = $p['id'];
        return $this->generate_league_groups($id, $participants, 'individual');
    }

    function generate_league_duos($id, $teams, $capacity){
        // Duos
        $participants = [];
        foreach($teams as $t) if($t && isset($t['id'])) $participants[] = "team_" . $t['id'];
        return $this->generate_league_groups($id, $participants, 'duos');
    }
    
    function generate_league_groups($id, $participants, $mode){
        extract($_POST); // groups_count, start_date, play_days, start_time, grouping_mode, per_group
        
        $groups = 1;
        $total_p = count($participants);

        if(isset($grouping_mode) && $grouping_mode == 'players_per_group' && isset($per_group) && $per_group > 0){
             // Calculate groups based on per_group
             // Example: 20 players, per_group = 5 => 4 groups.
             // Example: 22 players, per_group = 5 => 22/5 = 4.4 => 4 groups (5.5 per group) or 5 groups (4.4 per group).
             // Usually better to have FEWER groups with MORE players than MORE groups with Tiny players.
             // So we round $total_p / $per_group.
             $groups = round($total_p / $per_group);
             if($groups < 1) $groups = 1;
        } else {
             $groups = isset($groups_count) && $groups_count > 0 ? intval($groups_count) : 1;
        }
        
        $per_group = ceil($total_p / $groups);
        
        // Validation (Soft)
        if($per_group < 3){
             $resp['status'] = 'failed'; $resp['msg'] = "La configuración genera grupos de menos de 3. ($groups grupos para $total_p jugadores). Ajuste la cantidad."; return json_encode($resp);
        }
        
        // Save Settings
        $league_config_db = json_encode([
             'groups' => $groups,
             'qualify_a' => isset($qualify_a) ? $qualify_a : 2,
             'qualify_b' => isset($qualify_b) ? $qualify_b : 0,
             'points_criteria' => isset($points_criteria) ? $points_criteria : 'match_diff'
        ]);
        
        $play_days_str = isset($_POST['play_days']) ? implode(',', $_POST['play_days']) : '';
        $s_date = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d');
        $s_time = isset($_POST['start_time']) ? $_POST['start_time'] : '18:00';
        
        $this->conn->query("UPDATE tournaments SET 
            start_date='$s_date', 
            play_days='$play_days_str',
            start_time='$s_time',
            league_config='$league_config_db'
            WHERE id='$id'");
        
        // Shuffle & Assign Groups
        shuffle($participants);
        $group_lists = [];
        $group_names = ['A','B','C','D','E','F','G','H'];
        
        for($i=0; $i<$groups; $i++){
            $group_lists[$i] = array_slice($participants, $i * $per_group, $per_group);
        }
        
        // Clean old matches
        $this->conn->query("DELETE FROM tournament_matches WHERE tournament_id = '{$id}'");
        
        // Generate Matches (Round Robin for each group)
        $t = $this->conn->query("SELECT * FROM tournaments WHERE id = '{$id}'")->fetch_assoc();
        $match_duration = intval($t['match_duration']) > 0 ? intval($t['match_duration']) : 60;
        $table_ids = isset($t['tables']) ? explode(',', $t['tables']) : [];
        $tables_count = count($table_ids) > 0 ? count($table_ids) : 1;
        
        $matches_flat = [];
        
        foreach($group_lists as $g_idx => $g_players){
             $g_name = $group_names[$g_idx];
             $p_cnt = count($g_players);
             
             // Round Robin Algo
             if($p_cnt % 2 != 0){
                 $g_players[] = 'BYE';
                 $p_cnt++;
             }
             
             $rounds = $p_cnt - 1;
             $half = $p_cnt / 2;
             $p_map = $g_players;
             
             for ($r = 0; $r < $rounds; $r++) {
                for ($k = 0; $k < $half; $k++) {
                    $p1 = $p_map[$k];
                    $p2 = $p_map[$p_cnt - 1 - $k];
                    if($p1 !== 'BYE' && $p2 !== 'BYE'){
                         $matches_flat[] = [
                             'p1' => $p1, 
                             'p2' => $p2, 
                             'round' => $r + 1,
                             'group' => $g_name
                         ];
                    }
                }
                $last = array_pop($p_map);
                array_splice($p_map, 1, 0, $last);
            }
        }
        
        // Scheduling (Interleaved Groups to be fair?)
        // Simple sequential filling for now
        $current_date = new DateTime($s_date);
        $total_matches = count($matches_flat);
        $m_idx = 0;
        $day_count = 0;
        $play_days_arr = explode(',', $play_days_str);
        
        while($m_idx < $total_matches && $day_count < 365){
            $day_name = $current_date->format('D'); 
            if(in_array($day_name, $play_days_arr)){
                 // If start time is empty, default 18:00
                 $s_time_use = !empty($s_time) ? $s_time : '18:00';
                 $s_time_obj = new DateTime($current_date->format('Y-m-d') . ' ' . $s_time_use);
                 
                 // Assume 4 hours play block if no end time
                 $e_time_str = isset($t['end_time']) && !empty($t['end_time']) ? $t['end_time'] : date('H:i', strtotime($s_time_use . ' +4 hours'));
                 $e_time_obj = new DateTime($current_date->format('Y-m-d') . ' ' . $e_time_str);
                 
                 while($s_time_obj < $e_time_obj && $m_idx < $total_matches){
                     for($tbl=0; $tbl<$tables_count; $tbl++){
                         if($m_idx < $total_matches){
                             $m = $matches_flat[$m_idx];
                             $m_date = $s_time_obj->format('Y-m-d H:i:s');
                             
                             $sql = "INSERT INTO tournament_matches (tournament_id, match_round, match_index, player1_id, player2_id, winner_id, bracket_group, scheduled_datetime, match_group) VALUES ('{$id}', '{$m['round']}', '".($m_idx+1)."', '{$m['p1']}', '{$m['p2']}', NULL, 'group_stage', '{$m_date}', '{$m['group']}')";
                             $this->conn->query($sql);
                             $m_idx++;
                         }
                     }
                     $s_time_obj->modify("+$match_duration minutes");
                 }
            }
            $current_date->modify('+1 day');
            $day_count++;
        }
        
        $this->conn->query("UPDATE tournaments SET status = 1, active_round = 1 WHERE id = '{$id}'");
        $resp['status'] = 'success';
        return json_encode($resp);
    }

    // GENERATE KO FROM LEAGUE
    function generate_ko_from_groups($id, $type='A'){ // type A or B
        $t = $this->conn->query("SELECT * FROM tournaments WHERE id = '{$id}'")->fetch_assoc();
        $conf = json_decode($t['league_config'], true);
        
        // 1. Get Ranking of ALL Players
        $matches = $this->conn->query("SELECT * FROM tournament_matches WHERE tournament_id = '{$id}' AND bracket_group = 'group_stage'");
        $stats = [];
        while($m = $matches->fetch_assoc()){
             $g = $m['match_group'];
             foreach([$m['player1_id'], $m['player2_id']] as $pid){
                 if(!isset($stats[$pid])) $stats[$pid] = ['id'=>$pid, 'group'=>$g, 'pts'=>0, 'diff'=>0];
             }
             if($m['winner_id']){
                 $w = $m['winner_id'];
                 $l = ($w == $m['player1_id']) ? $m['player2_id'] : $m['player1_id'];
                 $diff = abs($m['score1'] - $m['score2']);
                 
                 $stats[$w]['pts'] += 3; // Or configured criteria
                 $stats[$w]['diff'] += $diff;
                 $stats[$l]['diff'] -= $diff;
             }
        }
        
        // Group Rankings
        $group_rankings = [];
        foreach($stats as $pid => $data){
            $group_rankings[$data['group']][] = $data;
        }
        
        foreach($group_rankings as $g => &$members){
            usort($members, function($a, $b){
                if($b['pts'] == $a['pts']) return $b['diff'] <=> $a['diff'];
                return $b['pts'] <=> $a['pts'];
            });
        }
        
        // 2. Select Qualifiers
        $qualifiers = [];
        $thirds_pool = [];
        $q_count = $conf['qualify_a'];
        if($type == 'B') { /* TODO B */ }
        
        foreach($group_rankings as $g => $members){
            for($i=0; $i<count($members); $i++){
                if($i < $q_count) $qualifiers[] = $members[$i];
                else $thirds_pool[] = $members[$i];
            }
        }
        
        // 3. Fill to Power of 2
        $total_q = count($qualifiers);
        $target_size = pow(2, ceil(log($total_q, 2))); 
        $needed = $target_size - $total_q;
        
        // Sort thirds globally
        usort($thirds_pool, function($a, $b){
            if($b['pts'] == $a['pts']) return $b['diff'] <=> $a['diff'];
            return $b['pts'] <=> $a['pts'];
        });
        
        for($i=0; $i<$needed; $i++){
            if(isset($thirds_pool[$i])) $qualifiers[] = $thirds_pool[$i];
        }
        
        // Generate KO
        $final_ids = array_column($qualifiers, 'id');
        $players_arg = [];
        foreach($final_ids as $fid) $players_arg[] = ['id' => $fid];
        
        return $this->generate_elimination_stage($id, $players_arg, $target_size, 'Ko_Stage');
    }
    
    function generate_elimination_stage($id, $players, $capacity, $group_name='KO'){
        $t_data = $this->conn->query("SELECT MAX(match_round) as mr FROM tournament_matches WHERE tournament_id='$id'")->fetch_assoc();
        $start_r = ($t_data['mr'] ? $t_data['mr'] : 0) + 1;
        $match_map = [];
        
        shuffle($players);
        while(count($players) < $capacity) { $players[] = ['id'=>'NULL']; }
        
        $r1_matches = $capacity / 2;
        for($i=0; $i < $r1_matches; $i++){
            $p1 = $players[$i*2]['id'];
            $p2 = $players[$i*2+1]['id'];
            $w = ($p1!='NULL' && $p2=='NULL') ? $p1 : (($p1=='NULL' && $p2!='NULL') ? $p2 : 'NULL');
            
            $sql = "INSERT INTO tournament_matches (tournament_id, match_round, match_index, player1_id, player2_id, winner_id, bracket_group) VALUES ('{$id}', $start_r, ".($i+1).", '$p1', '$p2', '$w', '$group_name')";
             $this->conn->query($sql);
             $match_map[$start_r][$i+1] = $this->conn->insert_id;
        }
        
        $rounds = log($capacity, 2);
        for($r=2; $r<=$rounds; $r++){
             $match_count = $capacity / pow(2, $r);
             $curr_r = $start_r + $r - 1;
             for($i=0; $i < $match_count; $i++){
                 $prev1_idx = $i*2 + 1;
                 $prev2_idx = $i*2 + 2;
                 $prev1_id = $match_map[$curr_r-1][$prev1_idx];
                 $prev2_id = $match_map[$curr_r-1][$prev2_idx];
                 
                 $prev1_w = $this->conn->query("SELECT winner_id FROM tournament_matches WHERE id='$prev1_id'")->fetch_assoc()['winner_id'];
                 $prev2_w = $this->conn->query("SELECT winner_id FROM tournament_matches WHERE id='$prev2_id'")->fetch_assoc()['winner_id'];
                 $p1 = ($prev1_w && $prev1_w!='NULL') ? $prev1_w : 'NULL';
                 $p2 = ($prev2_w && $prev2_w!='NULL') ? $prev2_w : 'NULL';
                 
                  $sql = "INSERT INTO tournament_matches (tournament_id, match_round, match_index, player1_id, player2_id, winner_id, bracket_group) VALUES ('{$id}', $curr_r, ".($i+1).", '$p1', '$p2', 'NULL', '$group_name')";
                  $this->conn->query($sql);
                  $match_map[$curr_r][$i+1] = $this->conn->insert_id;
             }
        }
        $resp['status']='success'; return json_encode($resp);
    }
    function advance_round(){
        extract($_POST);
        // Simply increment the active round
        $this->conn->query("UPDATE tournaments SET active_round = active_round + 1 WHERE id = '{$id}'");
        $resp['status'] = 'success';
        return json_encode($resp);
    }
    function advance_round_random(){
        extract($_POST);
        
        // 1. Get current active round
        $t_data = $this->conn->query("SELECT active_round FROM tournaments WHERE id = '{$id}'")->fetch_assoc();
        $current_round = $t_data['active_round'];
        $next_round = $current_round + 1;
        
        // 2. Get winners from current round
        $winners_qry = $this->conn->query("SELECT winner_id FROM tournament_matches WHERE tournament_id = '{$id}' AND match_round = '{$current_round}'");
        $winners = [];
        while($row = $winners_qry->fetch_assoc()){
            if($row['winner_id']) $winners[] = $row['winner_id'];
        }
        
        // 3. Shuffle
        shuffle($winners);
        
        // 4. Get matches for next round to update them
        $next_matches_qry = $this->conn->query("SELECT id FROM tournament_matches WHERE tournament_id = '{$id}' AND match_round = '{$next_round}' ORDER BY match_index ASC");
        
        // 5. Assign
        while($match = $next_matches_qry->fetch_assoc()){
            $p1 = array_shift($winners); 
            $p2 = array_shift($winners);
            
            // Properly quote values for VARCHAR column (supports both numeric IDs and 'team_X' format)
            $p1_val = $p1 ? "'{$p1}'" : 'NULL';
            $p2_val = $p2 ? "'{$p2}'" : 'NULL';
            
            // Overwrite existing assignments from standard propagation
            $this->conn->query("UPDATE tournament_matches SET player1_id = $p1_val, player2_id = $p2_val, score1=0, score2=0, winner_id=NULL WHERE id = '{$match['id']}'");
        }
        
        // 6. Advance round
        $this->conn->query("UPDATE tournaments SET active_round = active_round + 1 WHERE id = '{$id}'");
        
        $resp['status'] = 'success';
        return json_encode($resp);
    }
    function update_match(){
        extract($_POST);
        $this->conn->query("UPDATE tournament_matches SET score1='$score1', score2='$score2' WHERE id='$id'");
        
        $m = $this->conn->query("SELECT * FROM tournament_matches WHERE id='$id'")->fetch_assoc();
        $score1 = intval($m['score1']);
        $score2 = intval($m['score2']);
        
        $winner = 'NULL'; 
        if($score1 > $score2) {
             $winner = $m['player1_id'];
        } elseif ($score2 > $score1) {
             $winner = $m['player2_id'];
        }
        
        if($winner != 'NULL'){
             $this->conn->query("UPDATE tournament_matches SET winner_id='$winner' WHERE id='$id'");
             
             $r = $m['match_round'];
             $idx = $m['match_index'];
             $tid = $m['tournament_id'];
             
             // Standard Propagation (can be overwritten later if 'Randomize' is chosen for next round, 
             // but we do it here to keep the data consistent by default)
             $next_r = $r + 1;
             $next_idx = ceil($idx / 2);
             
             $next_qry = $this->conn->query("SELECT * FROM tournament_matches WHERE tournament_id='$tid' AND match_round='$next_r' AND match_index='$next_idx'");
             if($next_qry->num_rows > 0){
                 $next = $next_qry->fetch_assoc();
                 $next_id = $next['id'];
                 $slot = ($idx % 2 != 0) ? 'player1_id' : 'player2_id';
                 $this->conn->query("UPDATE tournament_matches SET $slot='$winner' WHERE id='$next_id'");
             } else {
                 if($r == log(intval($this->conn->query("SELECT player_count FROM tournaments WHERE id='$tid'")->fetch_object()->player_count), 2)){
                      $this->conn->query("UPDATE tournaments SET status = 2, winner_id='$winner' WHERE id='$tid'");
                 }
             }
             
             // Check if round complete
             // A round is complete when:
             // 1. All matches have a winner (winner_id IS NOT NULL)
             // 2. No match is 0-0 (both scores must have values and at least one must be > 0)
             $incomplete = $this->conn->query("SELECT * FROM tournament_matches WHERE tournament_id='$tid' AND match_round='$r' AND (winner_id IS NULL OR winner_id = 'NULL' OR (score1 = 0 AND score2 = 0))")->num_rows;
             if($incomplete == 0){
                 $resp['round_complete'] = true;
                 $resp['next_round'] = $r + 1;
                 
                 // Check if it was the FINAL round
                 // Helper: Check if max rounds reached
                 $max_rounds = log(intval($this->conn->query("SELECT player_count FROM tournaments WHERE id='$tid'")->fetch_object()->player_count), 2);
                 if($r == $max_rounds){
                     $resp['tournament_complete'] = true;
                     
                     // For duos, get team name
                     if(strpos($winner, 'team_') === 0){
                         $team_id = str_replace('team_', '', $winner);
                         $team_members = $this->conn->query("SELECT p.name FROM tournament_inscriptions i INNER JOIN tournament_players p ON i.player_id = p.id WHERE i.tournament_id = '$tid' AND i.team_id = '$team_id'")->fetch_all(MYSQLI_ASSOC);
                         if(count($team_members) > 0){
                             $winner_name = implode(' & ', array_column($team_members, 'name'));
                         } else {
                             $winner_name = 'Equipo ' . $team_id;
                         }
                     } else {
                         $winner_name = $this->conn->query("SELECT name FROM tournament_players WHERE id='$winner'")->fetch_assoc()['name'];
                     }
                     $resp['champion_name'] = $winner_name;
                 }
             }
        }
        $resp['status'] = 'success';
        return json_encode($resp);
    }
	function place_order()
	{
		$prefix = date("Ymd");
		$code = sprintf("%'.05d", 1);
		while (true) {
			$check = $this->conn->query("SELECT * FROM `order_list` where code = '{$prefix}{$code}'")->num_rows;
			if ($check > 0) {
				$code = sprintf("%'.05d", abs($code) + 1);
			} else {
				$_POST['code'] = $prefix . $code;
				$_POST['queue'] = $code;
				break;
			}
		}
		$_POST['user_id'] = $this->settings->userdata('id');
		extract($_POST);
		$order_fields = ['order_id','code', 'queue', 'total_amount', 'tendered_amount', 'user_id','status','cliente'];
		$data = "";
		foreach ($_POST as $k => $v) {
			if (in_array($k, $order_fields) && !is_array($_POST[$k])) {
				$v = addslashes(htmlspecialchars($this->conn->real_escape_string($v)));
				if (!empty($data)) $data .= ", ";
				$data .= " `{$k}` = '{$v}' ";
			}
		}
		$sql = "INSERT INTO `order_list` set {$data}";
		$save = $this->conn->query($sql);
		if ($save) {
			$oid = $this->conn->insert_id;
			$resp['oid'] = $oid;
			$data = '';
			foreach ($menu_id as $k => $v) {
				if (!empty($data)) $data .= ", ";
				$data .= "('{$oid}', '{$menu_id[$k]}', '{$price[$k]}', '{$quantity[$k]}')";
				
			}
			$sql2 = "INSERT INTO `order_items` (`order_id`, `menu_id`, `price`, `quantity`) VALUES {$data}";
			$save2 = $this->conn->query($sql2);
			$sql4 = "Update menu_list set stock=stock-{$quantity[$k]} WHERE id={$menu_id[$k]}";
			$save4 = $this->conn->query($sql4);
			if ($save2) {
				
				$resp['status'] = 'success';
				$resp['msg'] = ' Se ha realizado el pedido.';
			} else {
				$resp['status'] = 'failed';
				$resp['msg'] = "El pedido no se ha podido guardar por un fallo desconocido. ";
				$resp['err'] = $this->conn->error;
				$resp['sql'] = $sql2;
				$this->conn->query("DELETE FROM `order_list` where id = '{$oid}'");
			}
		} else {
			$resp['status'] = 'failed';
			$resp['msg'] = "Orden no se ha guardado por un fallo desconocido";
			$resp['err'] = $this->conn->error;
			$resp['sql'] = $sql;
		}
		return json_encode($resp);
	}

	function update_order()
	{
		$oid=isset($_POST['order_id']) ? $_POST['order_id'] : '';
		$prefix = date("Ymd");
		$code = sprintf("%'.05d", 1);
		while (true) {
			$check = $this->conn->query("SELECT * FROM `order_list` where code = '{$prefix}{$code}'")->num_rows;
			if ($check > 0) {
				$code = sprintf("%'.05d", abs($code) + 1);
			} else {
				$_POST['code'] = $prefix . $code;
				$_POST['queue'] = $code;
				break;
			}
		}
		$_POST['user_id'] = $this->settings->userdata('id');
		extract($_POST);
		$order_fields = ['order_id','code', 'queue', 'total_amount', 'tendered_amount', 'user_id','status','cliente'];
		$data = "";
		foreach ($_POST as $k => $v) {
			if (in_array($k, $order_fields) && !is_array($_POST[$k])) {
				$v = addslashes(htmlspecialchars($this->conn->real_escape_string($v)));
				if (!empty($data)) $data .= ", ";
				$data .= " `{$k}` = '{$v}' ";
			}
		}
		
		$sql = "UPDATE `order_list` set {$data} where id={$oid}";
		$save = $this->conn->query($sql);
		if ($save) {
			$oid=$_POST["order_id"];
			$data = '';
			
			$sql3="Delete from order_items where order_id={$oid}";
			$save2 = $this->conn->query($sql3);
			foreach ($menu_id as $k => $v) {
				if (!empty($data)) $data .= ", ";
				$data .= "('{$oid}', '{$menu_id[$k]}', '{$price[$k]}', '{$quantity[$k]}')";
			}
			// $sql3="Delete from order_items";
			// $save3= $this->conn->query($sql3);
			$sql2 = "Insert into `order_items` (`order_id`, `menu_id`, `price`, `quantity`) values {$data}";
			$save2 = $this->conn->query($sql2);
			$sql4 = "Update menu_list set stock=stock-{$quantity[$k]} WHERE id={$menu_id[$k]}";
			$save4 = $this->conn->query($sql4);
			if ($save2) {
				$resp['status'] = 'success';
				$resp['msg'] = ' Se ha realizado el pedido.';
			} else {
				$resp['status'] = 'failed';
				$resp['msg'] = "El pedido no se ha podido guardar por un fallo desconocido. ";
				$resp['err'] = $this->conn->error;
				$resp['sql'] = $sql2;
				$this->conn->query("DELETE FROM `order_list` where id = '{$oid}'");
			}
		} else {
			$resp['status'] = 'failed';
			$resp['msg'] = "Orden no se ha guardado por un fallo desconocido";
			$resp['err'] = $this->conn->error;
			$resp['sql'] = $sql;
		}
		return json_encode($resp);
	}
	function delete_order()
	{
		extract($_POST);
		$del = $this->conn->query("DELETE FROM `order_list` where id = '{$id}'");
		if ($del) {
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success', " El pedido se ha eliminado correctamente.");
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function get_order()
	{
		extract($_POST);
		$swhere = "";
		if (isset($listed) && count($listed) > 0) {
			$swhere = " and id not in (" . implode(",", $listed) . ")";
		}
		$orders = $this->conn->query("SELECT id, `queue` FROM `order_list` where `status` = 0 {$swhere} order by abs(unix_timestamp(date_created)) asc limit 10");
		$data = [];
		while ($row = $orders->fetch_assoc()) {
			$items = $this->conn->query("SELECT oi.*, concat(m.code, m.name) as `item` FROM `order_items` oi inner join menu_list m on oi.menu_id = m.id where order_id = '{$row['id']}'");
			$item_arr = [];
			while ($irow = $items->fetch_assoc()) {
				$item_arr[] = $irow;
			}
			$row['item_arr'] = $item_arr;
			$data[] = $row;
		}
		$resp['status'] = 'success';
		$resp['data'] = $data;
		return json_encode($resp);
	}
	function serve_order()
	{
		extract($_POST);
		$update = $this->conn->query("UPDATE `order_list` set `status` = 1 where id = '{$id}'");
		if ($update) {
			$resp['status'] = 'success';
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
	}
	function save_purchase(){
		$_POST['user_id'] = $this->settings->userdata('id');
		extract($_POST);
		$data = "";
        if(isset($supplier_id) && !empty($supplier_id)){
            $sup = $this->conn->query("SELECT name FROM supplier_list where id = '{$supplier_id}'")->fetch_array();
            if($sup){
                $_POST['supplier'] = $sup['name'];
            }
        }
        
        $fields = ['code', 'supplier', 'supplier_id', 'total_amount', 'user_id', 'remarks'];
		foreach ($_POST as $k => $v) {
			if (in_array($k, $fields) && !is_array($_POST[$k])) {
				$v = addslashes(htmlspecialchars($this->conn->real_escape_string($v)));
				if (!empty($data)) $data .= ", ";
				$data .= " `{$k}` = '{$v}' ";
			}
		}
		
        if(empty($id)){
		    $sql = "INSERT INTO `purchase_list` set {$data}";
        } else {
            $sql = "UPDATE `purchase_list` set {$data} WHERE id = '{$id}'";
        }
		
        $save = $this->conn->query($sql);
		
        if ($save) {
			$pid = empty($id) ? $this->conn->insert_id : $id;
			$resp['pid'] = $pid;
            
            if(isset($product_id)){
                // Update mode: remove old items and revert stock
                 if(!empty($id)){
                      $old_items = $this->conn->query("SELECT * FROM purchase_items WHERE purchase_id = '{$pid}'");
                      while($row = $old_items->fetch_assoc()){
                          $total_units_old = $row['quantity'] * $row['conversion'];
                          $this->conn->query("UPDATE menu_list SET stock = stock - {$total_units_old} WHERE id = '{$row['product_id']}'");
                      }
                      $this->conn->query("DELETE FROM purchase_items WHERE purchase_id = '{$pid}'");
                 }
                
                $data = "";
                foreach ($product_id as $k => $v) {
                    if (!empty($data)) $data .= ", ";
                    $data .= "('{$pid}', '{$product_id[$k]}', '{$quantity[$k]}', '{$unit[$k]}', '{$conversion[$k]}', '{$cost[$k]}')";
                }
                
                if(!empty($data)){
                    $sql2 = "INSERT INTO `purchase_items` (`purchase_id`, `product_id`, `quantity`, `unit`, `conversion`, `cost`) VALUES {$data}";
                    $save2 = $this->conn->query($sql2);
                    if($save2){
                        foreach ($product_id as $k => $v) {
                            $total_units = $quantity[$k] * $conversion[$k];
                            $this->conn->query("UPDATE menu_list SET stock = stock + {$total_units} WHERE id = '{$product_id[$k]}'");
                        }
                    }
                }
            }
            
			$resp['status'] = 'success';
			$resp['msg'] = ' Compra registrada exitosamente.';
		} else {
			$resp['status'] = 'failed';
			$resp['msg'] = "La compra no se pudo guardar.";
			$resp['err'] = $this->conn->error;
		}
		return json_encode($resp);
	}
    
    function delete_purchase(){
        extract($_POST);
        $old_items = $this->conn->query("SELECT * FROM purchase_items WHERE purchase_id = '{$id}'");
        while($row = $old_items->fetch_assoc()){
             $total_units = $row['quantity'] * $row['conversion'];
             $this->conn->query("UPDATE menu_list SET stock = stock - {$total_units} WHERE id = '{$row['product_id']}'");
        }
        
        $del = $this->conn->query("DELETE FROM `purchase_list` where id = '{$id}'");
        $del2 = $this->conn->query("DELETE FROM `purchase_items` where purchase_id = '{$id}'");
        
        if ($del) {
            $resp['status'] = 'success';
            $this->settings->set_flashdata('success', " Compra eliminada correctamente.");
        } else {
            $resp['status'] = 'failed';
            $resp['error'] = $this->conn->error;
        }
        return json_encode($resp);
    }
    
    function save_supplier(){
		extract($_POST);
		$data = "";
        $fields = ['name', 'contact_person', 'contact', 'address'];
		foreach ($_POST as $k => $v) {
			if (in_array($k, $fields) && !is_array($_POST[$k])) {
				$v = addslashes(htmlspecialchars($this->conn->real_escape_string($v)));
				if (!empty($data)) $data .= ", ";
				$data .= " `{$k}` = '{$v}' ";
			}
		}
		
        if(empty($id)){
		    $sql = "INSERT INTO `supplier_list` set {$data}";
        } else {
            $sql = "UPDATE `supplier_list` set {$data} WHERE id = '{$id}'";
        }
		
        $save = $this->conn->query($sql);
		
        if ($save) {
			$resp['status'] = 'success';
			$resp['msg'] = ' Proveedor guardado exitosamente.';
		} else {
			$resp['status'] = 'failed';
			$resp['msg'] = "El proveedor no se pudo guardar.";
			$resp['err'] = $this->conn->error;
		}
		return json_encode($resp);
	}
    
    function delete_supplier(){
        extract($_POST);
        $del = $this->conn->query("UPDATE `supplier_list` set `delete_flag` = 1 where id = '{$id}'");
        if ($del) {
			$resp['status'] = 'success';
			$this->settings->set_flashdata('success', " Proveedor eliminado con éxito.");
		} else {
			$resp['status'] = 'failed';
			$resp['error'] = $this->conn->error;
		}
		return json_encode($resp);
    }
}

$Master = new Master();
$action = !isset($_GET['f']) ? 'none' : strtolower($_GET['f']);
$sysset = new SystemSettings();
switch ($action) {
	case 'delete_img':
		echo $Master->delete_img();
		break;
	case 'save_category':
		echo $Master->save_category();
		break;
	case 'delete_category':
		echo $Master->delete_category();
		break;
	case 'save_menu':
		echo $Master->save_menu();
		break;
	case 'delete_menu':
		echo $Master->delete_menu();
		break;
	case 'place_order':
		echo $Master->place_order();
		break;
		case 'update_order':
		echo $Master->update_order();
		break;
	case 'delete_order':
		echo $Master->delete_order();
		break;
	case 'get_order':
		echo $Master->get_order();
		break;
	case 'serve_order':
		echo $Master->serve_order();
		break;
	case 'save_tournament':
		echo $Master->save_tournament();
		break;
	case 'delete_tournament':
		echo $Master->delete_tournament();
		break;
	case 'save_player':
		echo $Master->save_player();
		break;
	case 'delete_player':
		echo $Master->delete_player();
		break;
    case 'delete_all_players':
        echo $Master->delete_all_players();
        break;
	case 'save_inscription':
		echo $Master->save_inscription();
		break;
	case 'delete_inscription':
		echo $Master->delete_inscription();
		break;
    case 'save_inscription_bulk':
        echo $Master->save_inscription_bulk();
        break;
	case 'generate_bracket':
		echo $Master->generate_bracket();
		break;
    case 'advance_round':
        echo $Master->advance_round();
        break;
    case 'advance_round_random':
        echo $Master->advance_round_random();
        break;
	case 'update_match':
		echo $Master->update_match();
		break;
	case 'form_team':
		echo $Master->form_team();
		break;
	case 'break_team':
		echo $Master->break_team();
		break;
	case 'auto_pair_teams':
		echo $Master->auto_pair_teams();
		break;
	case 'save_purchase':
		echo $Master->save_purchase();
		break;
	case 'delete_purchase':
		echo $Master->delete_purchase();
		break;
	case 'save_supplier':
		echo $Master->save_supplier();
		break;
	case 'delete_supplier':
		echo $Master->delete_supplier();
		break;
	default:
		// echo $sysset->index();
		break;
}
