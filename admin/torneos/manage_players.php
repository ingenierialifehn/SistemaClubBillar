<?php if($_settings->userdata('type') == 2) exit; ?>
<div class="card card-outline card-info rounded-0 shadow">
    <div class="card-header">
        <h3 class="card-title">Lista de Jugadores</h3>
        <div class="card-tools">
        <div class="card-tools">
            <a href="./?page=torneos" class="btn btn-flat btn-default"><span class="fas fa-arrow-left"></span> Regresar</a>
            <?php if($conn->query("SELECT * FROM tournament_players")->num_rows > 0): ?>
            <button type="button" id="delete_all" class="btn btn-flat btn-danger"><span class="fas fa-trash"></span> Eliminar Todos</button>
            <?php endif; ?>
            <button type="button" id="create_new" class="btn btn-flat btn-primary"><span class="fas fa-plus"></span> Crear Nuevo Jugador</button>
        </div>
    </div>
    <div class="card-body">
        <div class="container-fluid">
            <div>
                <table class="table table-hover table-striped table-bordered" id="list">
                <colgroup>
                    <col width="5%">
                    <col width="30%">
                    <col width="30%">
                    <col width="25%">
                    <col width="10%">
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Departamento</th>
                        <th>Club / Billar</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1;
                    $qry = $conn->query("SELECT * from `tournament_players` order by name asc");
                    while($row = $qry->fetch_assoc()):
                    ?>
                        <tr>
                            <td class="text-center"><?php echo $i++; ?></td>
                            <td><?php echo $row['name'] ?></td>
                            <td><?php echo $row['department'] ?></td>
                            <td><?php echo $row['club'] ?></td>
                            <td align="center">
                                <button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    Acción
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu">
                                    <a class="dropdown-item edit_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-edit text-primary"></span> Editar</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item delete_data" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>"><span class="fa fa-trash text-danger"></span> Eliminar</a>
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
<div class="modal fade" id="uni_modal" role='dialog'>
    <div class="modal-dialog modal-md" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title"></h5>
      </div>
      <div class="modal-body">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id='submit' onclick="$('#uni_modal form').submit()">Guardar</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
      </div>
      </div>
    </div>
  </div>
<script>
    $(document).ready(function(){
        $('#create_new').click(function(){
            uni_modal("Agregar Nuevo Jugador","torneos/manage_player_modal.php")
        })
        $('.edit_data').click(function(){
            uni_modal("Editar Jugador","torneos/manage_player_modal.php?id="+$(this).attr('data-id'))
        })
        $('.delete_data').click(function(){
            _conf("¿Estás seguro de eliminar este jugador?","delete_player",[$(this).attr('data-id')])
        })
        $('.table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            columnDefs: [
                { orderable: false, targets: [4] }
            ],
            order:[0,'asc'],
            paging: false,
            info: false
        });
    })
    function delete_player($id){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_player",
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
                    location.reload();
                }else{
                    alert_toast("An error occured.",'error');
                    end_loader();
                }
            }
        })
    }
    $('#delete_all').click(function(){
        _conf("¿Estás seguro de eliminar TODOS los jugadores? Esta acción no se puede deshacer.", "delete_all_players")
    })
    function delete_all_players(){
        start_loader();
        $.ajax({
            url:_base_url_+"classes/Master.php?f=delete_all_players",
            method:"POST",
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
</script>
