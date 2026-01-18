<?php
require_once('./../../config.php');
if (isset($_GET['id']) && $_GET['id'] > 0) {
	$qry = $conn->query("SELECT * from `menu_list` where id = '{$_GET['id']}' and `delete_flag` = 0 ");
	if ($qry->num_rows > 0) {
		foreach ($qry->fetch_assoc() as $k => $v) {
			$$k = $v;
		}
	}
} else {
    // Generar código aleatorio de 6 dígitos para nuevos productos
    $code = mt_rand(100000, 999999);
}
?>
<style>
 	.form-field { margin-bottom: 1.25rem; }
 	.form-label { display:block; font-weight:600; color:#374151; margin-bottom:0.5rem; font-size:0.9rem; }
 	.form-input, .form-select, .form-textarea { width:100%; padding:0.75rem 1rem; border:2px solid #e5e7eb; border-radius:10px; font-size:0.95rem; transition:all .2s ease; background:#fff; }
 	.form-input:focus, .form-select:focus, .form-textarea:focus { outline:none; border-color:#0d5016; box-shadow:0 0 0 3px rgba(13,80,22,.12); }
 	.form-textarea { min-height:110px; resize:vertical; }
 	.err-msg { background:linear-gradient(135deg,#fef2f2,#fee2e2); border:2px solid #ef4444; color:#991b1b; padding:0.85rem 1rem; border-radius:10px; margin-bottom:1rem; font-weight:500; box-shadow:0 4px 12px rgba(239,68,68,.12); }
 	.form-container { background:linear-gradient(135deg,#f8fafc,#f1f5f9); border:1px solid #e2e8f0; border-radius:14px; padding:1.5rem; }
 	.form-header { text-align:center; margin-bottom:1rem; }
 	.form-title { font-size:1.35rem; font-weight:800; color:#0d5016; margin-bottom:.25rem; }
 	.form-subtitle { color:#64748b; font-size:.9rem; }
</style>

<div class="form-container">
 	<div class="form-header">
 		<h2 class="form-title">
 			<i class="fas fa-boxes mr-2 text-billiard-green"></i>
 			<?php echo isset($id) ? 'Editar Producto' : 'Nuevo Producto'; ?>
 		</h2>
 		<p class="form-subtitle"><?php echo isset($id) ? 'Modifica los datos del producto' : 'Completa la información del nuevo producto'; ?></p>
 	</div>

 	<form action="" id="menu-form">
 		<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
 		<input type="hidden" name="delete_flag" value="0">

 		<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 			<div class="form-field">
 				<label for="category_id" class="form-label">
 					<i class="fas fa-layer-group mr-2 text-billiard-green"></i>
 					Categoría
 				</label>
 				<select name="category_id" id="category_id" class="form-select" required>
 					<option value="" <?= isset($category_id) ? 'selected' : '' ?>></option>
 					<?php
 					$categories = $conn->query("SELECT * FROM `category_list` where delete_flag = 0 and `status` = 1 ");
 					while ($row = $categories->fetch_assoc()) :
 					?>
 						<option value="<?= $row['id'] ?>" <?= isset($category_id) && $category_id == $row['id'] ? 'selected' : '' ?>><?= $row['name'] ?></option>
 					<?php endwhile; ?>
 				</select>
 			</div>

 			<div class="form-field">
 				<label for="code" class="form-label">
 					<i class="fas fa-hashtag mr-2 text-billiard-green"></i>
 					Código
 				</label>
 				<input type="text" name="code" id="code" class="form-input" value="<?php echo isset($code) ? $code : ''; ?>" required />
 			</div>

 			<div class="form-field">
 				<label for="name" class="form-label">
 					<i class="fas fa-tag mr-2 text-billiard-green"></i>
 					Nombre del Producto
 				</label>
 				<input type="text" name="name" id="name" class="form-input" value="<?php echo isset($name) ? $name : ''; ?>" required />
 			</div>

 			<div class="form-field">
 				<label for="status" class="form-label">
 					<i class="fas fa-toggle-on mr-2 text-billiard-green"></i>
 					Estado
 				</label>
 				<select name="status" id="status" class="form-select" required>
 					<option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>Disponible</option>
 					<option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>Indisponible</option>
 				</select>
 			</div>

 			<div class="form-field">
 				<label for="price" class="form-label">
 					<i class="fas fa-money-bill-wave mr-2 text-billiard-green"></i>
 					Precio (L.)
 				</label>
 				<input type="number" step="any" name="price" id="price" class="form-input text-right" value="<?php echo isset($price) ? $price : ''; ?>" required />
 			</div>

 			<div class="form-field">
 				<label for="stock" class="form-label">
 					<i class="fas fa-boxes mr-2 text-billiard-green"></i>
 					Stock
 				</label>
 				<input type="number" step="any" name="stock" id="stock" class="form-input text-right" value="<?php echo isset($stock) ? $stock : ''; ?>" required />
 			</div>

 			<div class="form-field md:col-span-2">
 				<label for="description" class="form-label">
 					<i class="fas fa-align-left mr-2 text-billiard-green"></i>
 					Descripción
 				</label>
 				<textarea rows="2" name="description" id="description" class="form-textarea" placeholder="Describa el producto..." required><?php echo isset($description) ? $description : ''; ?></textarea>
 			</div>
 		</div>
 	</form>
 </div>

<script>
	$(document).ready(function() {
		$('#uni_modal').on('shown.bs.modal', function() {
			$('#category_id').select2({
				placeholder: "Selecciona Categoría aquí",
				width: '100%',
				dropdownParent: $('#uni_modal')
			})
		})

		$('#menu-form').submit(function(e) {
			e.preventDefault();
			var _this = $(this)
			$('.err-msg').remove();
			start_loader();
			$.ajax({
				url: _base_url_ + "classes/Master.php?f=save_menu",
				data: new FormData($(this)[0]),
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				type: 'POST',
				dataType: 'json',
				error: err => {
					console.log(err)
					alert_toast("Ocurrió un error", 'error');
					end_loader();
				},
				success: function(resp) {
					if (typeof resp == 'object' && resp.status == 'success') {
						alert_toast(resp.msg, 'success')
						uni_modal("<i class='fa fa-th-list'></i> Información Menú ", "menus/view_menu.php?id=" + resp.iid)
						$('#uni_modal').on('hide.bs.modal', function() {
							location.reload()
						})
					} else if (resp.status == 'failed' && !!resp.msg) {
						var el = $('<div>')
						el.addClass("err-msg").text(resp.msg)
						_this.prepend(el)
						el.show('slow')
						$(".form-container").scrollTop(0);
						end_loader()
					} else {
						alert_toast("Ocurrió un error", 'error');
						end_loader();
						console.log(resp)
					}
				}
			})
		})
	})
</script>