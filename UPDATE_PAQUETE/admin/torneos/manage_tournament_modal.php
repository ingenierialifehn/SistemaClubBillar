<?php
require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `tournaments` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
    <form action="" id="tournament-form">
        <input type="hidden" name ="id" value="<?php echo isset($id) ? $id : '' ?>">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for="name" class="control-label">Nombre del Torneo</label>
                    <input type="text" name="name" id="name" class="form-control rounded-0" value="<?php echo isset($name) ? $name : 'Torneo Relampago'; ?>" required>
                </div>
            </div>
            <div class="col-md-6">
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
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="format" class="control-label">Formato de Juego</label>
                    <select name="format" id="format" class="custom-select rounded-0" required>
                        <option value="individual" <?php echo isset($format) && $format == 'individual' ? 'selected' : '' ?>>Individual (1 vs 1)</option>
                        <option value="duos" <?php echo isset($format) && $format == 'duos' ? 'selected' : '' ?>>Duos (Parejas)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                 <div class="form-group">
                    <label for="player_count" class="control-label">Cant. Jugadores</label>
                    <select name="player_count" id="player_count" class="custom-select rounded-0" required>
                        <!-- Options populated via JS based on format -->
                        <option value="4">4</option>
                        <option value="8">8</option>
                        <option value="16">16</option>
                        <option value="32">32</option>
                        <option value="64">64</option>
                        <option value="128">128</option>
                        <option value="256">256</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label for="type" class="control-label">Tipo Elim.</label>
                    <select name="type" id="type" class="custom-select rounded-0" required>
                        <option value="Single Elimination" <?php echo isset($type) && $type == 'Single Elimination' ? 'selected' : '' ?>>Eliminación Simple</option>
                        <option value="Double Elimination" <?php echo isset($type) && $type == 'Double Elimination' ? 'selected' : '' ?>>Doble Eliminación</option>
                        <option value="League" <?php echo isset($type) && $type == 'League' ? 'selected' : '' ?>>Liga + Eliminatoria (Mundial)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
        <div class="row">
            <div class="col-md-12">
                 <div class="form-group">
                    <label class="control-label">Mesas Disponibles para el Torneo</label>
                    <div class="row" style="max-height: 150px; overflow-y: auto; border: 1px solid #ced4da; padding: 10px; background: #fff;">
                        <?php 
                        // Fetch ACTIVE tables from billar_db
                        // "Desactivadas" usually means Available (Not in use) in billar context (Light off)
                        // We will list all and let the user choose.
                        $tables = $conn->query("SELECT * FROM billar_db.mesas ORDER BY numero_mesa ASC");
                        if($tables && $tables->num_rows > 0):
                            while($row = $tables->fetch_assoc()):
                                // Check if active reservation exists for this table
                                $is_busy = $conn->query("SELECT id FROM billar_db.reservas WHERE mesa_id = '{$row['id']}' AND estado = 'Iniciada'")->num_rows > 0;
                                $status_badge = $is_busy ? '<span class="badge badge-danger ml-1">Ocupada</span>' : '<span class="badge badge-success ml-1">Libre</span>';
                        ?>
                        <div class="col-6 col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input table-checkbox" type="checkbox" id="table_<?php echo $row['id'] ?>" name="tables[]" value="<?php echo $row['id'] ?>" <?php echo (isset($assigned_tables) && in_array($row['id'], explode(',', $assigned_tables))) ? 'checked' : '' ?>>
                                <label for="table_<?php echo $row['id'] ?>" class="custom-control-label"><?php echo (stripos($row['numero_mesa'], 'Mesa') === false ? 'Mesa ' : '') . $row['numero_mesa'] ?> <?php echo $status_badge ?></label>
                            </div>
                        </div>
                        <?php endwhile; ?>
                        <?php else: ?>
                            <div class="col-12 text-center text-muted">No hay mesas registradas en billar_db.</div>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted">Seleccione las mesas que se usarán en este torneo.</small>
                </div>
            </div>
        </div>
        <div class="row">
            <input type="hidden" name="table_count" id="table_count" value="<?php echo isset($table_count) ? $table_count : 0; ?>">
             <div class="col-md-6">
                 <div class="form-group">
                    <label for="match_win_criteria" class="control-label">Meta (Ej: Ganar 3)</label>
                    <select name="match_win_criteria" id="match_win_criteria" class="custom-select rounded-0" required>
                        <?php for($i=1; $i<=20; $i++): ?>
                        <option value="Ganar <?php echo $i ?>" <?php echo isset($match_win_criteria) && $match_win_criteria == "Ganar $i" ? 'selected' : '' ?>>El que gane <?php echo $i ?></option>
                        <?php endfor; ?>
                        <option disabled>--- Mejor De ---</option>
                        <?php for($i=1; $i<=15; $i+=2): ?>
                        <option value="Mejor de <?php echo $i ?>" <?php echo isset($match_win_criteria) && $match_win_criteria == "Mejor de $i" ? 'selected' : '' ?>>Mejor de <?php echo $i ?> (Gana <?php echo ceil($i/2) ?>)</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
        </div>
        <hr>
        <h5>Premiación y Costos</h5>
        <div class="row">
            <div class="col-md-6">
                 <div class="form-group">
                    <label for="entry_fee" class="control-label">Entrada por Jugador (L)</label>
                    <input type="number" step="any" name="entry_fee" id="entry_fee" class="form-control rounded-0 text-right" value="<?php echo isset($entry_fee) ? $entry_fee : 0; ?>" required>
                </div>
            </div>
            <div class="col-md-6">
                 <div class="form-group">
                    <label for="house_percent" class="control-label">Comisión Casa (%)</label>
                    <input type="number" step="any" name="house_percent" id="house_percent" class="form-control rounded-0 text-right" value="<?php echo isset($house_percent) ? $house_percent : 10; ?>" required>
                </div>
                 <div class="form-group">
                    <label for="places_paid" class="control-label">Lugares a Premiar</label>
                    <select name="places_paid" id="places_paid" class="custom-select rounded-0">
                        <option value="1" <?php echo isset($places_paid) && $places_paid == 1 ? 'selected' : '' ?>>1 (Solo Campeón)</option>
                        <option value="2" <?php echo isset($places_paid) && $places_paid == 2 ? 'selected' : '' ?>>2 (1ro y 2do)</option>
                        <option value="3" <?php echo isset($places_paid) && $places_paid == 3 ? 'selected' : '' ?>>3 (1ro, 2do, 3ro)</option>
                        <option value="4" <?php echo isset($places_paid) && $places_paid == 4 ? 'selected' : '' ?>>4 (1ro al 4to)</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row bg-light p-2 border">
            <div class="col-md-12">
                <p><strong>Cálculo Estimado:</strong></p>
                <div class="d-flex justify-content-between">
                    <span>Recaudado Total:</span>
                    <span id="calc_total" class="font-weight-bold">0.00</span>
                </div>
                <div class="d-flex justify-content-between text-danger">
                    <span>Comisión Casa (<span id="disp_percent">10</span>%):</span>
                    <span id="calc_house">0.00</span>
                </div>
                <div class="d-flex justify-content-between text-success border-top border-dark">
                    <span>Bolsa a Repartir:</span>
                    <span id="calc_net" class="font-weight-bold">0.00</span>
                </div>
                <div id="prizes_breakdown" class="mt-2 text-sm"></div>
                <input type="hidden" name="total_pool" id="total_pool">
                <input type="hidden" name="house_commission" id="house_commission">
                <input type="hidden" name="net_prize_pool" id="net_prize_pool">
                <!-- Storing the distribution as JSON string -->
                <input type="hidden" name="prize_distribution" id="prize_distribution">
            </div>
        </div>
    </form>
</div>
<script>
    $(function(){
        
        // Initial values for edit mode
        var selected_count = '<?php echo isset($player_count) ? $player_count : 4 ?>';

        function updatePlayerCountOptions(is_duos){
            var sel = $('#player_count');
            var current_val = sel.val() || selected_count;
            sel.empty();
            
            var counts = [4, 8, 16, 32, 64, 128, 256];
            
            counts.forEach(function(c){
                var label = c.toString();
                if(is_duos){
                    label = c + " (" + (c*2) + " Jugadores)";
                }
                var opt = $('<option>').val(c).text(label);
                if(c == current_val) opt.attr('selected', true);
                sel.append(opt);
            });
        }

        function calculate(){
            var format = $('#format').val();
            var count = parseFloat($('#player_count').val()) || 0;
            var fee = parseFloat($('#entry_fee').val()) || 0;
            var places = parseInt($('#places_paid').val()) || 1;
            var percent = parseFloat($('#house_percent').val()) || 0;
            
            // Adjust calculation based on format
            var multiplier = 1;
            if(format == 'duos'){
                multiplier = 2;
                $('label[for="player_count"]').text("Cant. Equipos (Parejas)");
                updatePlayerCountOptions(true);
            } else {
                $('label[for="player_count"]').text("Cant. Jugadores");
                updatePlayerCountOptions(false);
            }

            $('#disp_percent').text(percent);

            var total = (count * multiplier) * fee;
            var commission = total * (percent / 100);
            var net = total - commission;
            
            $('#calc_total').text(parseFloat(total).toLocaleString('es-HN',{style:'currency', currency:'HNL'}));
            $('#calc_house').text(parseFloat(commission).toLocaleString('es-HN',{style:'currency', currency:'HNL'}));
            $('#calc_net').text(parseFloat(net).toLocaleString('es-HN',{style:'currency', currency:'HNL'}));
            
            $('#total_pool').val(total);
            $('#house_commission').val(commission);
            $('#net_prize_pool').val(net);
            
            var dist_html = "";
            var dist_obj = {};
            
            function roundTo100(num) {
                return Math.round(num / 100) * 100;
            }

            if(net > 0){
                var p1, p2, p3, p4;
                var suffix = "";
                if(format == 'duos'){
                    suffix = " <small class='text-muted'>(c/u: " + parseFloat(0).toLocaleString('es-HN',{style:'currency', currency:'HNL'}) + ")</small>";
                }
                
                function formatDuo(amount){
                    if(format == 'duos'){
                        var half = amount / 2;
                        return " <span class='text-muted'>(L " + parseFloat(half).toLocaleString('es-HN',{minimumFractionDigits: 2}) + " c/u)</span>";
                    }
                    return "";
                }

                if(places == 1){
                    p1 = roundTo100(net);
                    dist_obj[1] = p1;
                    dist_html += "<div>1ro (100%): <b>"+parseFloat(p1).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p1) + "</div>";
                } else if(places == 2){
                    p1 = roundTo100(net * 0.60);
                    p2 = roundTo100(net * 0.40);
                    dist_obj[1] = p1;
                    dist_obj[2] = p2;
                    dist_html += "<div>1ro (60%): <b>"+parseFloat(p1).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p1) + "</div>";
                    dist_html += "<div>2do (40%): <b>"+parseFloat(p2).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p2) + "</div>";
                } else if(places == 3){
                    p1 = roundTo100(net * 0.50);
                    p2 = roundTo100(net * 0.30);
                    p3 = roundTo100(net * 0.20);
                    dist_obj[1] = p1;
                    dist_obj[2] = p2;
                    dist_obj[3] = p3;
                    dist_html += "<div>1ro (50%): <b>"+parseFloat(p1).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p1) + "</div>";
                    dist_html += "<div>2do (30%): <b>"+parseFloat(p2).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p2) + "</div>";
                    dist_html += "<div>3ro (20%): <b>"+parseFloat(p3).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p3) + "</div>";
                } else if(places == 4){
                    p1 = roundTo100(net * 0.40);
                    p2 = roundTo100(net * 0.30);
                    p3 = roundTo100(net * 0.20);
                    p4 = roundTo100(net * 0.10);
                    dist_obj[1] = p1;
                    dist_obj[2] = p2;
                    dist_obj[3] = p3;
                    dist_obj[4] = p4;
                    dist_html += "<div>1ro (40%): <b>"+parseFloat(p1).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p1) + "</div>";
                    dist_html += "<div>2do (30%): <b>"+parseFloat(p2).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p2) + "</div>";
                    dist_html += "<div>3ro (20%): <b>"+parseFloat(p3).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p3) + "</div>";
                    dist_html += "<div>4to (10%): <b>"+parseFloat(p4).toLocaleString('es-HN',{style:'currency', currency:'HNL'})+"</b>" + formatDuo(p4) + "</div>";
                }
            }
            $('#prizes_breakdown').html(dist_html);
            $('#prize_distribution').val(JSON.stringify(dist_obj));
        }
        
        $('#player_count, #entry_fee, #places_paid, #house_percent').change(calculate);
        $('#player_count, #entry_fee, #places_paid, #house_percent').keyup(calculate);
        
        // Custom listener for Format change to avoid recursion in updatePlayerCountOptions
        $('#format').change(function(){
            calculate();
        });
        
        calculate(); // Initial

        
        // Update table count on checkbox change
        $(document).on('change', '.table-checkbox', function(){
            var checked = $('.table-checkbox:checked').length;
            $('#table_count').val(checked);
        });
        // Trigger once on load
        $('.table-checkbox').first().trigger('change');
        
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
                        location.reload();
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
