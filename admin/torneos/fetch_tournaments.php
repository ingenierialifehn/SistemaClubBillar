<?php
require_once('../../config.php');
$qry = $conn->query("SELECT * from `tournaments` order by date_created desc");
$data = [];
while($row = $qry->fetch_assoc()){
    // Status Badge Logic
    $status = '<span class="badge badge-secondary">Pendiente</span>';
    if($row['status'] == 1) $status = '<span class="badge badge-primary">En Curso</span>';
    if($row['status'] == 2) $status = '<span class="badge badge-success">Finalizado</span>';
    
    // Action Buttons
    $action = '<button type="button" class="btn btn-flat btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown">Acción<span class="sr-only">Toggle Dropdown</span></button><div class="dropdown-menu" role="menu"><a class="dropdown-item edit_data" href="javascript:void(0)" data-id="'.$row['id'].'"><span class="fa fa-edit text-primary"></span> Editar</a><div class="dropdown-divider"></div><a class="dropdown-item delete_data" href="javascript:void(0)" data-id="'.$row['id'].'"><span class="fa fa-trash text-danger"></span> Eliminar</a><div class="dropdown-divider"></div><a class="dropdown-item" href="./?page=torneos/view_bracket&id='.$row['id'].'"><span class="fa fa-sitemap text-info"></span> Ver Llaves</a></div>';
    
    $data[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'modality' => $row['modality'],
        'player_count' => $row['player_count'],
        'type' => $row['type'],
        'status_html' => $status,
        'action_html' => $action
    ];
}
echo json_encode($data);
