<?php
require_once('../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM tournaments WHERE id = '{$_GET['id']}'");
    $meta = $qry->fetch_assoc();
}
?>
<div class="container-fluid">
    <form action="" id="start-form">
        <input type="hidden" name="id" value="<?php echo $_GET['id'] ?>">
        
        <?php if($meta['type'] == 'League'): ?>
            <div class="alert alert-info py-1"><i class="fa fa-info-circle"></i> Configuración de Liga de Grupos</div>
            
            <div class="row">
                <div class="col-md-12 mb-2">
                    <label>Modo de Agrupación</label>
                    <div class="d-flex">
                        <div class="custom-control custom-radio mr-3">
                            <input class="custom-control-input" type="radio" id="mode_groups" name="grouping_mode" value="fixed_groups" checked>
                            <label class="custom-control-label" for="mode_groups">Definir Cantidad de Grupos</label>
                        </div>
                        <div class="custom-control custom-radio">
                            <input class="custom-control-input" type="radio" id="mode_players" name="grouping_mode" value="players_per_group">
                            <label class="custom-control-label" for="mode_players">Definir Jugadores por Grupo</label>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" id="div_fixed_groups">
                     <div class="form-group">
                        <label for="groups_count">Cantidad de Grupos</label>
                        <select name="groups_count" id="groups_count" class="form-control">
                            <option value="1">1 Grupo (Todos vs Todos)</option>
                            <option value="2">2 Grupos</option>
                            <option value="4" selected>4 Grupos</option>
                            <option value="8">8 Grupos</option>
                            <option value="16">16 Grupos</option>
                            <option value="32">32 Grupos</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6" id="div_players_per_group" style="display:none;">
                     <div class="form-group">
                        <label for="per_group">Jugadores por Grupo (Aprox)</label>
                        <input type="number" name="per_group" id="per_group" class="form-control" value="4" min="2">
                        <small class="text-muted">El sistema calculará los grupos necesarios.</small>
                    </div>
                </div>

                 <div class="col-md-6">
                     <div class="form-group">
                        <label for="points_win">Criterio Clasificación (pts)</label>
                        <select name="points_criteria" class="form-control">
                            <option value="match_diff">Diferencia Partidas (Games)</option>
                            <option value="points">Puntos Ganados</option>
                        </select>
                    </div>
                 </div>
            </div>
            
            <div class="row border-top pt-2">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Clasifican a Liga A (Principal)</label>
                        <input type="number" name="qualify_a" class="form-control" value="2" min="1">
                        <small class="text-muted">Por cada grupo</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Clasifican a Liga B (Secundaria)</label>
                         <input type="number" name="qualify_b" class="form-control" value="2" min="0">
                         <small class="text-muted">Despúes de los de Liga A (opcional)</small>
                    </div>
                </div>
            </div>

            <div class="row bg-light border rounded p-2 mt-2">
                <div class="col-12"><label>Calendario de Juegos</label></div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Fecha Inicio</label>
                        <input type="date" name="start_date" class="form-control" required value="<?php echo date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="col-md-12">
                    <label>Días de Juego: </label><br>
                    <?php 
                    $days = ['Mon'=>'Lun','Tue'=>'Mar','Wed'=>'Mie','Thu'=>'Jue','Fri'=>'Vie','Sat'=>'Sab','Sun'=>'Dom'];
                    foreach($days as $k=>$v):
                    ?>
                    <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="d_<?php echo $k ?>" name="play_days[]" value="<?php echo $k ?>" checked>
                        <label class="custom-control-label" for="d_<?php echo $k ?>"><?php echo $v ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php else: ?>
            <!-- Standard Bracket Config -->
            <div class="form-group">
                <label for="seeding" class="control-label">Sorteo de Cruces</label>
                <select name="seeding" id="seeding" class="form-control">
                    <option value="random">Aleatorio Total</option>
                    <option value="regions">Evitar cruces mismo club/depto (Ronda 1)</option>
                </select>
            </div>
            <p class="text-muted"><small>Se generarán las llaves automáticamente.</small></p>
        <?php endif; ?>

    </form>
</div>
<script>
    $('input[name="grouping_mode"]').change(function(){
        if(this.value == 'fixed_groups'){
            $('#div_fixed_groups').show();
            $('#div_players_per_group').hide();
        } else {
            $('#div_fixed_groups').hide();
            $('#div_players_per_group').show();
        }
    });

    $('#start-form').submit(function(e){
        e.preventDefault();
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=generate_bracket",
            method:"POST",
            data:$(this).serialize(),
            dataType:"json",
            success:function(resp){
                if(resp.status == 'success'){
                    location.reload();
                }else{
                    alert_toast(resp.msg || "Error al generar llaves", 'error');
                    end_loader();
                }
            }
        })
    })
</script>
