<div class="card card-outline card-success rounded-0 shadow">
    <div class="card-header">
        <h3 class="card-title">Lista de Torneos</h3>
        <div class="card-tools">
            <button type="button" id="create_tournament" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span> Crear Nuevo Torneo</button>
             <a href="./?page=torneos/manage_players" class="btn btn-flat btn-info"><span class="fas fa-users"></span> Jugadores</a>
        </div>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <div>
                <table class="table table-hover table-striped table-bordered" id="list">
                <colgroup>
                    <col width="5%">
                    <col width="20%">
                    <col width="15%">
                    <col width="15%">
                    <col width="15%">
                    <col width="15%">
                    <col width="15%">
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Modalidad</th>
                        <th>Jugadores Max</th>
                        <th>Tipo</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $qry = $conn->query("SELECT * from `tournaments` order by date_created desc");
                    while($row = $qry->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td><?php echo $row['name'] ?></td>
                            <td><?php echo $row['modality'] ?></td>
                            <td class="text-center"><?php echo $row['player_count'] ?></td>
                             <td><?php echo $row['type'] ?></td>
                            <td class="text-center">
                                <?php if($row['status'] == 0): ?>
                                    <span class="badge badge-secondary">Pendiente</span>
                                <?php elseif($row['status'] == 1): ?>
                                    <span class="badge badge-primary">En Curso</span>
                                <?php elseif($row['status'] == 2): ?>
                                    <span class="badge badge-success">Finalizado</span>
                                <?php endif; ?>
                            </td>
                            <td align="center">
                                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Acción
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Editar</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Eliminar</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="./?page=torneos/view_bracket&id=<?php echo $row['id'] ?>"><span class="fa fa-sitemap text-info"></span> Ver Llaves</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<script>
    var table;
    $(document).ready(function(){
        // Initialize DataTable first
        table = $('.table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            columnDefs: [
                { orderable: false, targets: [6] }
            ],
            order:[0,'asc'],
            paging: false,
            info: false,
            responsive: true
        });

        $('#create_tournament').click(function(){
            uni_modal("Crear Nuevo Torneo", "torneos/manage_tournament_modal.php", 'mid-large')
        })
        
        // Use delegated events since elements are dynamic
        $('body').on('click', '.edit_data', function(){
            uni_modal("Editar Torneo", "torneos/manage_tournament_modal.php?id="+$(this).attr('data-id'), 'mid-large')
        })
        $('body').on('click', '.delete_data', function(){
            _conf("¿Estás seguro de eliminar este torneo permanentemente?","delete_tournament",[$(this).attr('data-id')])
        })

        // Poll for updates
        setInterval(fetchTournaments, 3000);
    })

    function fetchTournaments(){
        $.ajax({
            url: "torneos/fetch_tournaments.php",
            dataType: "json",
            success: function(data){
                // We need to update DataTable without full destroy if possible for smoothness,
                // but clearing and adding rows is the standard compliant way.
                
                table.clear();
                
                $.each(data, function(i, row){
                    table.row.add([
                        i+1,
                        row.name,
                        row.modality,
                        '<div class="text-center">' + row.player_count + '</div>',
                        row.type,
                        '<div class="text-center">' + row.status_html + '</div>',
                        '<div align="center">' + row.action_html + '</div>'
                    ]);
                });
                
                table.draw(false); // false = keep paging info
            }
        });
    }

    function delete_tournament($id){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_tournament",
            method:"POST",
            data:{id: $id},
            dataType:"json",
            error:err=>{
                console.log(err)
                alert_toast("An error occured.",'error');
                end_loader();
            },
            success:function(resp){
                if(typeof resp== 'object' && resp.status == 'success'){
                    // location.reload(); // ajax poller will handle it
                    fetchTournaments(); // Trigger immediate refresh
                    alert_toast("Torneo eliminado",'success');
                    end_loader();
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        })
    }
</script>
