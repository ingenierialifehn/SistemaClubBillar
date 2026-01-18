<?php
require_once('./../../config.php');
if (isset($_GET['id']) && $_GET['id'] > 0) {
	$qry = $conn->query("SELECT m.*, c.name as `category` from `menu_list` m inner join category_list c on m.category_id = c.id where m.id = '{$_GET['id']}' and m.delete_flag = 0 ");
	if ($qry->num_rows > 0) {
		foreach ($qry->fetch_assoc() as $k => $v) {
			$$k = $v;
		}
	} else {
		echo '<script>alert("ID menú no es válido"); location.replace("./?page=menus")</script>';
	}
} else {
	echo '<script>alert("ID menú es requerido"); location.replace("./?page=menus")</script>';
}
?>
<style>
	#uni_modal .modal-footer { display: none; }

	.view-container { background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); border-radius: 12px; padding: 2rem; border: 1px solid #e2e8f0; }
	.view-header { text-align: center; margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 2px solid #e5e7eb; }
	.view-title { font-size: 1.5rem; font-weight: 700; color: #0d5016; margin-bottom: 0.5rem; }
	.view-subtitle { color: #64748b; font-size: 0.875rem; }

	.info-item { margin-bottom: 1.5rem; padding: 1rem; background: #fff; border-radius: 8px; border: 1px solid #e5e7eb; transition: all .2s ease; }
	.info-item:hover { box-shadow: 0 4px 15px rgba(0,0,0,.05); transform: translateY(-2px); }
	.info-label { font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem; display: flex; align-items: center; }
	.info-label i { margin-right: .5rem; color: #0d5016; }
	.info-value { color: #1f2937; font-size: 1rem; line-height: 1.6; padding-left: 1.5rem; }

	.status-badge { padding: 0.5rem 1rem; border-radius: 20px; font-weight: 600; font-size: 0.875rem; display: inline-flex; align-items: center; transition: all .2s ease; }
	.status-active { background: linear-gradient(135deg, #10b981, #059669); color: #fff; box-shadow: 0 4px 15px rgba(16,185,129,.3); }
	.status-inactive { background: linear-gradient(135deg, #ef4444, #dc2626); color: #fff; box-shadow: 0 4px 15px rgba(239,68,68,.3); }

	.price-badge { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 2px solid #0d5016; border-radius: 8px; padding: .35rem .75rem; font-weight: 700; color: #0d5016; display: inline-flex; align-items: center; }
	.price-badge i { margin-right: .4rem; color: #0d5016; }

	.close-btn { background: linear-gradient(135deg, #6b7280, #4b5563); color: #fff; border: none; border-radius: 8px; padding: .75rem 1.5rem; font-weight: 500; transition: all .2s ease; cursor: pointer; display: inline-flex; align-items: center; }
	.close-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 15px rgba(107,114,128,.3); }
	.divider { height: 2px; background: linear-gradient(90deg, transparent, #e5e7eb, transparent); margin: 2rem 0; }
</style>

<div class="view-container">
	<div class="view-header">
		<h2 class="view-title">
			<i class="fas fa-utensils mr-2 text-billiard-green"></i>
			Información de Menú
		</h2>
		<p class="view-subtitle">Detalles completos del menú seleccionado</p>
	</div>

	<div class="space-y-4">
		<div class="info-item">
			<div class="info-label"><i class="fas fa-layer-group"></i>Categoría</div>
			<div class="info-value"><?= isset($category) ? $category : "" ?></div>
		</div>

		<div class="info-item">
			<div class="info-label"><i class="fas fa-hashtag"></i>Código</div>
			<div class="info-value"><?= isset($code) ? $code : "" ?></div>
		</div>

		<div class="info-item">
			<div class="info-label"><i class="fas fa-tag"></i>Nombre</div>
			<div class="info-value"><?= isset($name) ? $name : "" ?></div>
		</div>

		<div class="info-item">
			<div class="info-label"><i class="fas fa-money-bill-wave"></i>Precio</div>
			<div class="info-value">
				<span class="price-badge"><i class="fas fa-coins"></i>L. <?= isset($price) ? number_format($price, 2) : "0.00" ?></span>
			</div>
		</div>

		<div class="info-item">
			<div class="info-label"><i class="fas fa-align-left"></i>Descripción</div>
			<div class="info-value"><?= isset($description) ? str_replace(["\n\r", "\n", "\r"], "<br>", htmlspecialchars_decode($description)) : '' ?></div>
		</div>

		<div class="info-item">
			<div class="info-label"><i class="fas fa-toggle-on"></i>Estado</div>
			<div class="info-value">
				<?php if ($status == 1) : ?>
					<span class="status-badge status-active"><i class="fas fa-check-circle mr-2"></i>Disponible</span>
				<?php else : ?>
					<span class="status-badge status-inactive"><i class="fas fa-times-circle mr-2"></i>Indisponible</span>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="divider"></div>

	<div class="flex justify-end">
		<button class="close-btn" type="button" data-dismiss="modal">
			<i class="fas fa-times mr-2"></i>
			Cerrar
		</button>
	</div>
</div>