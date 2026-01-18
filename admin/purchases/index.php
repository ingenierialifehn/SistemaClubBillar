<?php if ($_settings->chk_flashdata('success')) : ?>
	<script>
		alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
	</script>
<?php endif; ?>

<style>
	.action-btn {
		width: 36px;
		height: 36px;
		border-radius: 8px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		transition: all 0.3s ease;
		margin: 0 2px;
	}
	
	.action-btn:hover {
		transform: translateY(-2px);
		box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
	}
	
	.action-btn.delete {
		background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
		color: white;
	}
    
    .btn-create {
        background: linear-gradient(135deg, #10b981, #059669);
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
    
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        color: white;
    }
	
	.orders-table {
		background: white;
		border-radius: 12px;
		overflow: hidden;
		box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
	}
	
	.orders-table thead {
		background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
		color: white;
	}
	
	.orders-table tbody tr {
		transition: all 0.3s ease;
		border-bottom: 1px solid #f3f4f6;
	}
	
	.orders-table tbody tr:hover {
		background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
		transform: scale(1.01);
		box-shadow: 0 4px 15px rgba(13, 80, 22, 0.1);
	}
	
	.orders-table th {
		padding: 1rem;
		font-weight: 600;
		text-align: left;
	}
	
	.orders-table td {
		padding: 1rem;
		vertical-align: middle;
	}
</style>

<div class="space-y-6">
	<!-- Header -->
	<div class="bg-gradient-to-r from-pink-500 to-pink-700 rounded-xl p-6 text-white shadow-lg flex justify-between items-center">
		<div>
            <h1 class="text-3xl font-bold mb-2">
			    <i class="fas fa-shopping-bag mr-3 text-yellow-400"></i>
			    Gestión de Compras
		    </h1>
		    <p class="text-pink-100">Registra y administra las compras de productos</p>
        </div>
        <div>
            <a href="javascript:void(0)" id="create_purchase" class="btn-create">
                <i class="fa fa-plus"></i> Nueva Compra
            </a>
        </div>
	</div>

	<!-- Purchases Table -->
	<div class="bg-white rounded-xl shadow-lg overflow-hidden">
		<div class="p-6">
			<div>
				<table class="orders-table w-full" id="list">
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th>Fecha</th>
							<th>Factura</th>
							<th>Proveedor</th>
							<th class="text-right">Monto Total</th>
							<th class="text-center">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$i = 1;
						$qry = $conn->query("SELECT * FROM `purchase_list` order by abs(unix_timestamp(date_created)) desc ");
						while ($row = $qry->fetch_assoc()) :
						?>
							<tr>
								<td class="text-center font-semibold text-gray-600"><?php echo $i++; ?></td>
								<td>
									<div class="flex items-center space-x-2">
										<i class="fas fa-calendar text-pink-500"></i>
										<span class="text-gray-700"><?php echo date("Y-m-d H:i", strtotime($row['date_created'])) ?></span>
									</div>
								</td>
								<td>
									<div class="flex items-center space-x-2">
										<i class="fas fa-file-invoice text-blue-500"></i>
										<span class="font-mono text-gray-800 font-semibold"><?= $row['code'] ?></span>
									</div>
								</td>
								<td>
									<div class="flex items-center space-x-2">
										<i class="fas fa-truck text-purple-500"></i>
										<span class="text-gray-800 font-medium"><?= $row['supplier'] ?></span>
									</div>
								</td>
								<td class="text-right">
									<div class="flex items-center justify-end space-x-2">
										<i class="fas fa-money-bill-wave text-green-500"></i>
										<span class="text-lg font-bold text-billiard-green">L. <?= number_format($row['total_amount'], 2) ?></span>
									</div>
								</td>
								<td class="text-center">
									<div class="flex items-center justify-center space-x-1">
                                        <button class="action-btn text-blue-500 hover:text-blue-700 view_purchase" 
                                                href="javascript:void(0)" 
                                                data-id="<?php echo $row['id'] ?>" 
                                                title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
										<button class="action-btn delete delete_data" 
												href="javascript:void(0)" 
												data-id="<?php echo $row['id'] ?>" 
												title="Eliminar Compra">
											<i class="fas fa-trash"></i>
										</button>
									</div>
								</td>
							</tr>
						<?php endwhile; ?>
                        <?php if($qry->num_rows <= 0): ?>
                            <tr><td colspan="6" class="text-center text-gray-500 py-4">No hay compras registradas</td></tr>
                        <?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
        $('#list').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            columnDefs: [
                { orderable: false, targets: 5 }
            ],
            order: [0, 'desc'],
            paging: false,
            info: false
        });
		$('#create_purchase').click(function() {
			uni_modal("Registrar Nueva Compra", "purchases/manage_purchase.php", "modal-xl")
		})
        $('.view_purchase').click(function() {
			uni_modal("Detalles de Compra", "purchases/view_purchase.php?id=" + $(this).attr('data-id'), "modal-lg")
		})
		$('.delete_data').click(function() {
			_conf("¿Deseas eliminar esta compra de forma permanente? Esto descontará el stock agregado.", "delete_purchase", [$(this).attr('data-id')])
		})
	})

	function delete_purchase($id) {
		start_loader();
		$.ajax({
			url: _base_url_ + "classes/Master.php?f=delete_purchase",
			method: "POST",
			data: {
				id: $id
			},
			dataType: "json",
			error: err => {
				console.log(err)
				alert_toast("Ocurrió un error", 'error');
				end_loader();
			},
			success: function(resp) {
				if (typeof resp == 'object' && resp.status == 'success') {
					location.reload();
				} else {
					alert_toast("Ocurrió un error", 'error');
					end_loader();
				}
			}
		})
	}
</script>
