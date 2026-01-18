<?php if ($_settings->chk_flashdata('success')) : ?>
	<script>
		alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
	</script>
<?php endif; ?>

<style>
	.order-logo {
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
	
	.status-open {
		background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
		color: white;
		box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
	}
	
	.status-paid {
		background: linear-gradient(135deg, #10b981 0%, #059669 100%);
		color: white;
		box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
	}
	
	.status-na {
		background: linear-gradient(135deg, #6b7280 0%, #374151 100%);
		color: white;
		box-shadow: 0 4px 15px rgba(107, 114, 128, 0.3);
	}
	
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
	
	.action-btn.pay {
		background: linear-gradient(135deg, #0d5016 0%, #06280a 100%);
		color: white;
	}
	
	.action-btn.view {
		background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
		color: white;
	}
	
	.action-btn.delete {
		background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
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
	<div class="bg-gradient-to-r from-billiard-green to-billiard-dark rounded-xl p-6 text-white shadow-lg mb-6">
		<div class="flex justify-between items-center flex-wrap gap-4">
			<div>
				<h1 class="text-3xl font-bold mb-2">
					<i class="fas fa-file-invoice mr-3 text-yellow-400"></i>
					Gestión de Facturas
				</h1>
				<p class="text-green-200">Visualiza y gestiona todas las facturas del sistema</p>
			</div>
			<!-- Filter Controls -->
			<div class="bg-white/10 p-4 rounded-xl backdrop-blur-sm border border-white/20">
				<form action="" id="filter-form" class="flex items-end gap-3 flex-wrap">
					<input type="hidden" name="page" value="orders">
					<div>
						<label class="block text-xs font-bold uppercase opacity-75 mb-1">Desde</label>
						<input type="date" name="date_from" value="<?= isset($_GET['date_from']) ? $_GET['date_from'] : date("Y-m-d") ?>" class="bg-white/20 border border-white/30 rounded px-2 py-1 text-white outline-none focus:bg-white/30 transition-all">
					</div>
					<div>
						<label class="block text-xs font-bold uppercase opacity-75 mb-1">Hasta</label>
						<input type="date" name="date_to" value="<?= isset($_GET['date_to']) ? $_GET['date_to'] : date("Y-m-d") ?>" class="bg-white/20 border border-white/30 rounded px-2 py-1 text-white outline-none focus:bg-white/30 transition-all">
					</div>
					<div class="flex gap-2">
						<button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-billiard-dark px-3 py-1 rounded font-bold transition-all flex items-center gap-2">
							<i class="fas fa-filter"></i> Filtrar
						</button>
						<a href="./?page=orders" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded font-bold transition-all flex items-center gap-2">
							<i class="fas fa-calendar-day"></i> Hoy
						</a>
						<a href="./?page=orders&all=1" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded font-bold transition-all flex items-center gap-2">
							<i class="fas fa-list"></i> Ver Todas
						</a>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- Orders Table -->
	<div class="bg-white rounded-xl shadow-lg overflow-hidden">
		<div class="p-6">
			<div>
				<table class="orders-table w-full" id="list">
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th>Fecha Creación</th>
							<th>Número de Transacción</th>
							<th>Cliente</th>
							<th class="text-right">Monto Total</th>
							<th class="text-center">Estado</th>
							<th class="text-center">Acciones</th>
						</tr>
					</thead>
					<tbody id="orders-tbody">
						<?php include 'list_refresh.php'; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
    function bind_order_events() {
        // Unbind first to prevent multiple triggers
        $('.delete_data').off('click').click(function() {
            _conf("¿Deseas eliminar esta factura de forma permanente?", "delete_order", [$(this).attr('data-id')])
        })

        $('.view_receipt').off('click').click(function() {
            var nw = window.open(_base_url_ + "admin/sales/receipt.php?id=" + $(this).attr('data-id'), '_blank', "width=" + ($(window).width() * .8) + ",left=" + ($(window).width() * .1) + ",height=" + ($(window).height() * .8) + ",top=" + ($(window).height() * .1))
            setTimeout(() => {
                nw.print()
                setTimeout(() => {
                    nw.close()
                    // Si es necesario refrescar después de imprimir, se puede llamar a refresh_orders()
                }, 300);
            }, 200);
        })

        $('.pagar_receipt').off('click').click(function() {
            window.location.href = _base_url_ + "admin/?page=sales/pay_sale&id=" + $(this).attr('data-id');
        })
    }

    function refresh_orders() {
        var params = new URLSearchParams(window.location.search);
        var url = _base_url_ + "admin/orders/list_refresh.php?" + params.toString();
        
        $.ajax({
            url: url,
            method: 'GET',
            success: function(resp) {
                if(resp) {
                    $('#orders-tbody').html(resp);
                    bind_order_events();
                }
            }
        });
    }

	$(document).ready(function() {
        bind_order_events();
        
        // Polling cada 5 segundos
        setInterval(refresh_orders, 5000);

        $('#list').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json",
                "emptyTable": "No hay facturas registradas el día de hoy."
            },
			columnDefs: [{
				orderable: false,
				targets: [6]
			}],
			order: [0, 'asc'],
            paging: false,
            info: false,
            responsive: true,
            searching: true
		});
		$('.dataTable td,.dataTable th').addClass('py-1 px-2 align-middle')
	})

	function delete_order($id) {
		start_loader();
		$.ajax({
			url: _base_url_ + "classes/Master.php?f=delete_order",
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
					refresh_orders();
                    end_loader();
				} else {
					alert_toast("Ocurrió un error", 'error');
					end_loader();
				}
			}
		})
	}
</script>