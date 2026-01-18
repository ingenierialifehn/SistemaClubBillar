<?php
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `tournaments` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="card card-outline card-info">
	<div class="card-header">
		<h3 class="card-title"><?php echo isset($id) ? "Actualizar Torneo" : "Crear Nuevo Torneo" ?></h3>
	</div>
	<div class="card-body">
		<form action="" id="tournament-form">
			<input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
			<div class="form-group">
				<label for="name" class="control-label">Nombre del Torneo</label>
				<input type="text" name="name" id="name" class="form-control rounded-0" value="<?php echo isset($name) ? $name : ''; ?>" required>
			</div>
			<div class="form-group">
				<label for="modality" class="control-label">Modalidad</label>
				<select name="modality" id="modality" class="custom-select rounded-0" required>
					<option <?php echo isset($modality) && $modality == 'Pool 15' ? 'selected' : '' ?>>Pool 15</option>
					<option <?php echo isset($modality) && $modality == 'Bola 9' ? 'selected' : '' ?>>Bola 9</option>
					<option <?php echo isset($modality) && $modality == 'Bola 10' ? 'selected' : '' ?>>Bola 10</option>
					<option <?php echo isset($modality) && $modality == 'Bola 8' ? 'selected' : '' ?>>Bola 8</option>
					<option <?php echo isset($modality) && $modality == 'Fichado' ? 'selected' : '' ?>>Fichado</option>
				</select>
			</div>
            <div class="form-group">
				<label for="player_count" class="control-label">Cantidad de Jugadores (Tamaño de la Llave)</label>
				<select name="player_count" id="player_count" class="custom-select rounded-0" required>
					<option value="4" <?php echo isset($player_count) && $player_count == 4 ? 'selected' : '' ?>>4</option>
                    <option value="8" <?php echo isset($player_count) && $player_count == 8 ? 'selected' : '' ?>>8</option>
                    <option value="16" <?php echo isset($player_count) && $player_count == 16 ? 'selected' : '' ?>>16</option>
                    <option value="32" <?php echo isset($player_count) && $player_count == 32 ? 'selected' : '' ?>>32</option>
                    <option value="64" <?php echo isset($player_count) && $player_count == 64 ? 'selected' : '' ?>>64</option>
                    <option value="128" <?php echo isset($player_count) && $player_count == 128 ? 'selected' : '' ?>>128</option>
                    <option value="256" <?php echo isset($player_count) && $player_count == 256 ? 'selected' : '' ?>>256</option>
				</select>
			</div>
            <div class="form-group">
				<label for="type" class="control-label">Tipo de Eliminación</label>
				<select name="type" id="type" class="custom-select rounded-0" required>
					<option value="Single Elimination" <?php echo isset($type) && $type == 'Single Elimination' ? 'selected' : '' ?>>Eliminación Simple</option>
                    <option value="Double Elimination" <?php echo isset($type) && $type == 'Double Elimination' ? 'selected' : '' ?> disabled>Doble Eliminación (Proximamente)</option>
				</select>
			</div>
		</form>
	</div>
	<div class="card-footer">
		<button class="btn btn-flat btn-primary" form="tournament-form">Guardar</button>
		<a class="btn btn-flat btn-default" href="?page=torneos">Cancelar</a>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('#tournament-form').submit(function(e){
			e.preventDefault();
            var _this = $(this)
			 $('.err-msg').remove();
			start_loader();
			$.ajax({
				url:_base_url_+"classes/Master.php?f=save_tournament",
				data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                dataType: 'json',
				error:err=>{
					console.log(err)
					alert_toast("An error occured",'error');
					end_loader();
				},
				success:function(resp){
					if(typeof resp =='object' && resp.status == 'success'){
						location.href = "./?page=torneos";
					}else if(resp.status == 'failed' && resp.msg){
                        var el = $('<div>')
                            el.addClass("alert alert-danger err-msg").text(resp.msg)
                            _this.prepend(el)
                            el.show('slow')
                            $("html, body").animate({ scrollTop: 0 }, "fast");
                    }else{
						alert_toast("An error occured",'error');
						console.log(resp)
					}
					end_loader()
				}
			})
		})
	})
</script>
