<?php if($_settings->chk_flashdata('success')): ?>
<script>
	alert_toast("<?php echo $_settings->flashdata('success') ?>",'success')
</script>
<?php endif;?>
<style>
    .supplier-card { transition: all 0.3s cubic-bezier(.25,.8,.25,1); border: 1px solid rgba(0,0,0,.05); }
    .supplier-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
    .btn-create {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-create:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4); color:white;}
    .action-btn { width: 32px; height: 32px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; transition: all 0.2s; }
    .action-btn:hover { background-color: rgba(0,0,0,0.05); }
    
	.suppliers-table {
		background: white;
		border-radius: 12px;
		overflow: hidden;
		box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
	}
	
	.suppliers-table thead {
		background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
		color: white;
	}
	
	.suppliers-table tbody tr {
		transition: all 0.3s ease;
		border-bottom: 1px solid #f3f4f6;
	}
	
	.suppliers-table tbody tr:hover {
		background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
		transform: scale(1.01);
		box-shadow: 0 4px 15px rgba(234, 88, 12, 0.1);
	}
    
    .suppliers-table th {
		padding: 1rem;
		font-weight: 600;
		text-align: left;
    }
    .suppliers-table td {
		padding: 1rem;
		vertical-align: middle;
    }
</style>

<div class="space-y-6">
    <!-- Header -->
	<div class="bg-gradient-to-r from-orange-500 to-orange-700 rounded-xl p-6 text-white shadow-lg flex justify-between items-center">
		<div>
            <h1 class="text-3xl font-bold mb-2">
			    <i class="fas fa-truck mr-3 text-yellow-200"></i>
			    Lista de Proveedores
		    </h1>
		    <p class="text-orange-100">Administra tus proveedores de productos</p>
        </div>
        <div>
			<a href="javascript:void(0)" id="create_new" class="btn-create"><span class="fas fa-plus"></span>  Nuevo Proveedor</a>
        </div>
	</div>

	<div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div>
                <table class="suppliers-table w-full mb-0" id="list">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">#</th>
                            <th width="15%">Fecha Creación</th>
                            <th width="20%">Proveedor</th>
                            <th width="15%">Contacto</th>
                            <th width="15%">Teléfono</th>
                            <th width="20%">Dirección</th>
                            <th class="text-center" width="10%">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php 
                        $i = 1;
                        $qry = $conn->query("SELECT * from `supplier_list` where delete_flag = 0 order by `name` asc ");
                        while($row = $qry->fetch_assoc()):
                        ?>
                            <tr>
                                <td class="text-center font-semibold text-gray-600"><?php echo $i++; ?></td>
                                <td class="text-sm"><?php echo date("Y-m-d H:i",strtotime($row['date_created'])) ?></td>
                                <td class="font-semibold text-gray-700"><?php echo $row['name'] ?></td>
                                <td class="text-sm"><?php echo $row['contact_person'] ?></td>
                                <td class="text-sm font-mono text-gray-600"><?php echo $row['contact'] ?></td>
                                <td class="text-sm text-gray-500 truncate" style="max-width: 200px;" title="<?php echo $row['address'] ?>"><?php echo $row['address'] ?></td>
                                <td class="text-center">
                                    <button type="button" class="action-btn text-blue-500 hover:text-blue-700 view_supplier" data-id="<?php echo $row['id'] ?>"><span class="fas fa-eye"></span></button>
                                    <button type="button" class="action-btn text-teal-500 hover:text-teal-700 edit_supplier" data-id="<?php echo $row['id'] ?>"><span class="fas fa-edit"></span></button>
                                    <button type="button" class="action-btn text-red-400 hover:text-red-600 delete_supplier" data-id="<?php echo $row['id'] ?>"><span class="fas fa-trash"></span></button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php if($qry->num_rows <= 0): ?>
                            <tr><td colspan="7" class="text-center py-6 text-gray-400 font-medium">Sin proveedores registrados</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('.delete_supplier').click(function(){
			_conf("¿Estás seguro de eliminar este proveedor permanentemente?","delete_supplier",[$(this).attr('data-id')])
		})
		$('#create_new').click(function(){
			uni_modal("<i class='fa fa-plus'></i> Agregar Nuevo Proveedor","suppliers/manage_supplier.php")
		})
		$('.view_supplier').click(function(){
			uni_modal("<i class='fa fa-eye'></i> Detalles del Proveedor","suppliers/view_supplier.php?id="+$(this).attr('data-id'))
		})
		$('.edit_supplier').click(function(){
			uni_modal("<i class='fa fa-edit'></i> Editar Proveedor","suppliers/manage_supplier.php?id="+$(this).attr('data-id'))
		})
		$('#list').DataTable({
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
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})
	function delete_supplier($id){
		start_loader();
		$.ajax({
			url:_base_url_+"classes/Master.php?f=delete_supplier",
			method:"POST",
			data:{id: $id},
			dataType:"json",
			error:err=>{
				console.log(err)
				alert_toast("Ocurrió un error.",'error');
				end_loader();
			},
			success:function(resp){
				if(typeof resp== 'object' && resp.status == 'success'){
					location.reload();
				}else{
					alert_toast("Ocurrió un error.",'error');
					end_loader();
				}
			}
		})
	}
</script>
