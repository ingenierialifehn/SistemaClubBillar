<?php if ($_settings->chk_flashdata('success')) : ?>
	<script>
		alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
	</script>
<?php endif; ?>

<style>
	.category-img {
		width: 3em;
		height: 3em;
		object-fit: cover;
		object-position: center center;
	}
	
	.status-badge {
		padding: 0.5rem 1rem;
		border-radius: 20px;
		font-weight: 600;
		font-size: 0.875rem;
		display: inline-flex;
		align-items: center;
		transition: all 0.3s ease;
	}
	
	.status-active {
		background: linear-gradient(135deg, #10b981 0%, #059669 100%);
		color: white;
		box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
	}
	
	.status-inactive {
		background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
		color: white;
		box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
	}
	
	.action-dropdown {
		position: relative;
		display: inline-block;
	}
	
	.action-btn {
		background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
		color: white;
		border: none;
		border-radius: 8px;
		padding: 0.5rem 1rem;
		font-weight: 500;
		transition: all 0.3s ease;
		cursor: pointer;
	}
	
	.action-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
	}
	
	.dropdown-menu-custom {
		position: absolute;
		top: 100%;
		right: 0;
		background: white;
		border-radius: 12px;
		box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
		border: 1px solid #e5e7eb;
		min-width: 160px;
		z-index: 1000;
		display: none;
		margin-top: 0.5rem;
	}
	
	.dropdown-menu-custom.show {
		display: block;
	}
	
	.dropdown-item-custom {
		padding: 0.75rem 1rem;
		color: #374151;
		text-decoration: none;
		display: flex;
		align-items: center;
		transition: all 0.3s ease;
		border-radius: 8px;
		margin: 0.25rem;
	}
	
	.dropdown-item-custom:hover {
		background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
		color: #0d5016;
		transform: translateX(4px);
	}
	
	.dropdown-item-custom i {
		margin-right: 0.75rem;
		width: 16px;
	}
	
	.categories-table {
		background: white;
		border-radius: 12px;
		overflow: hidden;
		box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
	}
	
	.categories-table thead {
		background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
		color: white;
	}
	
	.categories-table tbody tr {
		transition: all 0.3s ease;
		border-bottom: 1px solid #f3f4f6;
	}
	
	.categories-table tbody tr:hover {
		background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
		transform: scale(1.01);
		box-shadow: 0 4px 15px rgba(13, 80, 22, 0.1);
	}
	
	.categories-table th {
		padding: 1rem;
		font-weight: 600;
		text-align: left;
	}
	
	.categories-table td {
		padding: 1rem;
		vertical-align: middle;
	}
	
	.create-btn {
		background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
		color: white;
		border: none;
		border-radius: 12px;
		padding: 0.75rem 1.5rem;
		font-weight: 600;
		transition: all 0.3s ease;
		display: inline-flex;
		align-items: center;
		text-decoration: none;
	}
	
	.create-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 8px 25px rgba(13, 80, 22, 0.3);
		color: white;
	}
	
	.view-btn {
		background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
		color: white;
		border: none;
		border-radius: 8px;
		width: 36px;
		height: 36px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		cursor: pointer;
	}
	
	.view-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
	}
	
	.edit-btn {
		background: linear-gradient(135deg, #10b981 0%, #059669 100%);
		color: white;
		border: none;
		border-radius: 8px;
		width: 36px;
		height: 36px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		cursor: pointer;
	}
	
	.edit-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
	}
	
	.delete-btn {
		background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
		color: white;
		border: none;
		border-radius: 8px;
		width: 36px;
		height: 36px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		cursor: pointer;
	}
	
	.delete-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
	}
</style>

<div class="space-y-6">
	<!-- Header -->
	<div class="bg-gradient-to-r from-billiard-green to-billiard-dark rounded-xl p-6 text-white shadow-lg">
		<div class="flex justify-between items-center">
			<div>
				<h1 class="text-3xl font-bold mb-2">
					<i class="fas fa-layer-group mr-3 text-yellow-400"></i>
					Gestión de Categorías
				</h1>
				<p class="text-green-200">Administra las categorías de productos del sistema</p>
			</div>
			<a href="javascript:void(0)" id="create_new" class="create-btn">
				<i class="fas fa-plus mr-2"></i>
				Crear Nueva
			</a>
		</div>
	</div>

	<!-- Categories Table -->
	<div class="bg-white rounded-xl shadow-lg overflow-hidden">
		<div class="p-6">
			<div>
				<table class="categories-table w-full" id="list">
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th>Fecha Creación</th>
							<th>Nombre</th>
							<th>Descripción</th>
							<th class="text-center">Estado</th>
							<th class="text-center">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$i = 1;
						$qry = $conn->query("SELECT * from `category_list` where delete_flag = 0 order by `name` asc ");
						while ($row = $qry->fetch_assoc()) :
						?>
							<tr>
								<td class="text-center font-semibold text-gray-600"><?php echo $i++; ?></td>
								<td>
									<div class="flex items-center space-x-2">
										<i class="fas fa-calendar text-billiard-green"></i>
										<span class="text-gray-700"><?php echo date("Y-m-d H:i", strtotime($row['date_created'])) ?></span>
									</div>
								</td>
								<td>
									<div class="flex items-center space-x-2">
										<i class="fas fa-tag text-purple-500"></i>
										<span class="font-semibold text-gray-800"><?= $row['name'] ?></span>
									</div>
								</td>
								<td>
									<div class="flex items-start space-x-2">
										<i class="fas fa-align-left text-blue-500 mt-1"></i>
										<p class="text-gray-600 max-w-xs truncate"><?= strip_tags(htmlspecialchars_decode($row['description'])) ?></p>
									</div>
								</td>
								<td class="text-center">
									<?php if ($row['status'] == 1) : ?>
										<span class="status-badge status-active">
											<i class="fas fa-check-circle mr-2"></i>
											Activo
										</span>
									<?php else : ?>
										<span class="status-badge status-inactive">
											<i class="fas fa-times-circle mr-2"></i>
											Inactivo
										</span>
									<?php endif; ?>
								</td>
								<td class="text-center">
									<div class="flex items-center justify-center space-x-2">
										<button type="button" class="view-btn view-data" data-id="<?php echo $row['id'] ?>" title="Ver">
											<i class="fas fa-eye"></i>
										</button>
										<button type="button" class="edit-btn edit-data" data-id="<?php echo $row['id'] ?>" title="Editar">
											<i class="fas fa-edit"></i>
										</button>
										<button type="button" class="delete-btn delete_data" data-id="<?php echo $row['id'] ?>" title="Eliminar">
											<i class="fas fa-trash"></i>
										</button>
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
			_conf("¿Deseas eliminar esta categoría de forma permanente?", "delete_category", [$(this).attr('data-id')])
		})
		
		$('#create_new').click(function() {
			uni_modal("<i class='far fa-plus-square'></i> Agregar Nueva Categoría ", "categories/manage_category.php")
		})
		
		$('.edit-data').click(function() {
			uni_modal("<i class='fa fa-edit'></i> Editar Categoría ", "categories/manage_category.php?id=" + $(this).attr('data-id'))
		})
		
		$('.view-data').click(function() {
			uni_modal("<i class='fa fa-th-list'></i> Información de Categoría ", "categories/view_category.php?id=" + $(this).attr('data-id'))
		})
		
		// Custom dropdown functionality
		$('.action-btn').click(function(e) {
			e.preventDefault();
			e.stopPropagation();
			
			// Close all other dropdowns
			$('.dropdown-menu-custom').removeClass('show');
			
			// Toggle current dropdown
			$(this).siblings('.dropdown-menu-custom').toggleClass('show');
		});
		
		// Close dropdown when clicking outside
		$(document).click(function() {
			$('.dropdown-menu-custom').removeClass('show');
		});
		
		// Prevent dropdown from closing when clicking inside
		$('.dropdown-menu-custom').click(function(e) {
			e.stopPropagation();
		});
		
		$('#list').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
			columnDefs: [{
				orderable: false,
				targets: [5]
			}],
			order: [0, 'asc'],
            paging: false,
            info: false,
            responsive: true
		});
		
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})

	function delete_category($id) {
		start_loader();
		$.ajax({
			url: _base_url_ + "classes/Master.php?f=delete_category",
			method: "POST",
			data: {
				id: $id
			},
			dataType: "json",
			error: err => {
				console.log(err)
				alert_toast("Ocurrió un error ", 'error');
				end_loader();
			},
			success: function(resp) {
				if (typeof resp == 'object' && resp.status == 'success') {
					location.reload();
				} else {
					alert_toast("Ocurrió un error ", 'error');
					end_loader();
				}
			}
		})
	}
</script>