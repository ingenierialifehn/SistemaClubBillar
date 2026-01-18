<?php if ($_settings->chk_flashdata('success')) : ?>
	<script>
		alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
	</script>
<?php endif; ?>

<style>
	.user-avatar { width: 3rem; height: 3rem; object-fit: cover; object-position: center; border-radius: 9999px; }
	.header-wrap { background: linear-gradient(135deg, #0d5016, #06280a); color:#fff; border-radius: 14px; padding: 1rem 1.25rem; box-shadow: 0 10px 25px rgba(6,40,10,.2); }
	.create-btn { background: linear-gradient(135deg, #10b981, #059669); color:#fff; border-radius: 10px; padding:.55rem 1rem; font-weight:700; display:inline-flex; align-items:center; gap:.5rem; }
	.create-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(16,185,129,.3); }
	.users-table { width:100%; background:#fff; border-radius:12px; overflow:hidden; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
	.users-table thead { background: linear-gradient(135deg, #0d5016, #06280a); color:#fff; }
	.users-table th, .users-table td { padding:.75rem; border-bottom:1px solid #f3f4f6; }
	.users-table tbody tr:hover { background: linear-gradient(135deg, #f0fdf4, #dcfce7); }
	.btn-icon { width: 36px; height: 36px; border-radius: 10px; color:#fff; display:inline-flex; align-items:center; justify-content:center; transition: all .2s; }
	.btn-icon:hover { transform: translateY(-1px); }
	.btn-edit { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
	.btn-delete { background: linear-gradient(135deg, #ef4444, #dc2626); }
</style>

<div class="space-y-6">
	<div class="header-wrap flex items-center justify-between">
		<h3 class="text-lg font-extrabold flex items-center"><i class="fas fa-users mr-2 text-yellow-400"></i> Usuarios</h3>
		<button id="create_new" class="create-btn"><i class="fas fa-plus"></i> Crear Nuevo</button>
	</div>

	<div class="bg-white rounded-xl shadow-lg overflow-hidden">
		<div class="p-4">
			<div>
				<table class="users-table" id="list">
					<colgroup>
						<col width="5%">
						<col width="15%">
						<col width="30%">
						<col width="20%">
						<col width="15%">
						<col width="15%">
					</colgroup>
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th>Fecha Creación</th>
							<th>Nombre</th>
							<th>Usuario</th>
							<th class="text-center">Tipo</th>
							<th class="text-center">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$i = 1;
						$qry = $conn->query("SELECT *, concat(firstname,' ', coalesce(concat(middlename,' '), '') , lastname) as `name` from `users` order by concat(firstname,' ', lastname) asc ");
						while ($row = $qry->fetch_assoc()) :
						?>
							<tr>
								<td class="text-center font-semibold text-gray-600"><?php echo $i++; ?></td>
								<td class="text-gray-700"><?php echo (!empty($row['date_updated'])) ? date("Y-m-d H:i", strtotime($row['date_updated'])) : ( !empty($row['date_added']) ? date("Y-m-d H:i", strtotime($row['date_added'])) : "N/A" ) ?></td>
								<td class="font-semibold text-gray-800"><?php echo $row['name'] ?></td>
								<td class="text-gray-700"><?php echo $row['username'] ?></td>
								<td class="text-center">
									<?php if ($row['type'] == 1) : ?>
										<span class="px-3 py-1 rounded-full text-white text-sm" style="background:linear-gradient(135deg,#3b82f6,#1d4ed8)">Super Administrador</span>
									<?php elseif ($row['type'] == 2) : ?>
										<span class="px-3 py-1 rounded-full text-white text-sm" style="background:linear-gradient(135deg,#10b981,#059669)">Administrador</span>
									<?php else : ?>
										<span class="px-3 py-1 rounded-full bg-gray-300 text-gray-700 text-sm">N/A</span>
									<?php endif; ?>
								</td>
								<td class="text-center">
									<div class="inline-flex items-center gap-2 justify-center">
										<button type="button" class="btn-icon btn-edit edit_data" data-id="<?= $row['id'] ?>" title="Editar">
											<i class="fas fa-edit"></i>
										</button>
										<?php if($row['id'] != $_settings->userdata('id')): ?>
										<button type="button" class="btn-icon btn-delete delete_data" data-id="<?php echo $row['id'] ?>" title="Eliminar">
											<i class="fas fa-trash"></i>
										</button>
										<?php endif; ?>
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
	$(document).ready(function() {
		$('.delete_data').click(function() {
			_conf("¿Desear eliminar este usuario de forma permanente?", "delete_user", [$(this).attr('data-id')])
		})
		$('#create_new').click(function() {
			uni_modal("<i class='fa fa-plus'></i> Crear Nuevo Usuario", "user/manage_user.php", 'modal-lg')
		})
		$('.edit_data').click(function() {
			uni_modal("<i class='fa fa-edit'></i> Editar Usuario", "user/manage_user.php?id=" + $(this).attr('data-id'), 'modal-lg')
		})
		$('#list').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
			columnDefs: [{
				orderable: false,
				targets: [5]
			}],
			order: [0, 'asc'],
            paging: true,
            info: true,
            responsive: true
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})

	function delete_user($id) {
		start_loader();
		$.ajax({
			url: _base_url_ + "classes/Users.php?f=delete",
			method: "POST",
			data: {
				id: $id
			},
			error: err => {
				console.log(err)
				alert_toast("Ocurrió un error", 'error');
				end_loader();
			},
			success: function(resp) {
				if (resp == 1) {
					location.reload();
				} else {
					alert_toast("Ocurrió un error", 'error');
					end_loader();
				}
			}
		})
	}
</script>