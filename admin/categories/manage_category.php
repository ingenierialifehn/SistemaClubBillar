<?php
require_once('./../../config.php');
if (isset($_GET['id']) && $_GET['id'] > 0) {
	$qry = $conn->query("SELECT * from `category_list` where id = '{$_GET['id']}' and `delete_flag` = 0 ");
	if ($qry->num_rows > 0) {
		foreach ($qry->fetch_assoc() as $k => $v) {
			$$k = $v;
		}
	}
}
?>

<style>
	.form-field {
		margin-bottom: 1.5rem;
	}
	
	.form-label {
		display: block;
		font-weight: 600;
		color: #374151;
		margin-bottom: 0.5rem;
		font-size: 0.875rem;
	}
	
	.form-input {
		width: 100%;
		padding: 0.75rem 1rem;
		border: 2px solid #e5e7eb;
		border-radius: 8px;
		font-size: 0.875rem;
		transition: all 0.3s ease;
		background: white;
	}
	
	.form-input:focus {
		outline: none;
		border-color: #0d5016;
		box-shadow: 0 0 0 3px rgba(13, 80, 22, 0.1);
	}
	
	.form-select {
		width: 100%;
		padding: 0.75rem 1rem;
		border: 2px solid #e5e7eb;
		border-radius: 8px;
		font-size: 0.875rem;
		transition: all 0.3s ease;
		background: white;
		cursor: pointer;
	}
	
	.form-select:focus {
		outline: none;
		border-color: #0d5016;
		box-shadow: 0 0 0 3px rgba(13, 80, 22, 0.1);
	}
	
	.form-textarea {
		width: 100%;
		padding: 0.75rem 1rem;
		border: 2px solid #e5e7eb;
		border-radius: 8px;
		font-size: 0.875rem;
		transition: all 0.3s ease;
		background: white;
		resize: vertical;
		min-height: 100px;
	}
	
	.form-textarea:focus {
		outline: none;
		border-color: #0d5016;
		box-shadow: 0 0 0 3px rgba(13, 80, 22, 0.1);
	}
	
	.err-msg {
		background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
		border: 2px solid #ef4444;
		color: #991b1b;
		padding: 1rem;
		border-radius: 8px;
		margin-bottom: 1rem;
		font-weight: 500;
		box-shadow: 0 4px 15px rgba(239, 68, 68, 0.1);
		animation: slideDown 0.3s ease-out;
	}
	
	@keyframes slideDown {
		from {
			opacity: 0;
			transform: translateY(-10px);
		}
		to {
			opacity: 1;
			transform: translateY(0);
		}
	}
	
	.form-container {
		background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
		border-radius: 12px;
		padding: 2rem;
		border: 1px solid #e2e8f0;
	}
	
	.form-header {
		margin-bottom: 2rem;
		text-align: center;
	}
	
	.form-title {
		font-size: 1.5rem;
		font-weight: 700;
		color: #0d5016;
		margin-bottom: 0.5rem;
	}
	
	.form-subtitle {
		color: #64748b;
		font-size: 0.875rem;
	}
</style>

<div class="form-container">
	<div class="form-header">
		<h2 class="form-title">
			<i class="fas fa-layer-group mr-2 text-billiard-green"></i>
			<?php echo isset($id) ? 'Editar Categoría' : 'Nueva Categoría'; ?>
		</h2>
		<p class="form-subtitle">
			<?php echo isset($id) ? 'Modifica los datos de la categoría existente' : 'Completa los datos para crear una nueva categoría'; ?>
		</p>
	</div>
	
	<form action="" id="category-form">
		<input type="hidden" name="id" value="<?php echo isset($id) ? $id : '' ?>">
		<input type="hidden" name="delete_flag" value="0">
		
		<div class="form-field">
			<label for="name" class="form-label">
				<i class="fas fa-tag mr-2 text-billiard-green"></i>
				Nombre de la Categoría
			</label>
			<input type="text" 
				   name="name" 
				   id="name" 
				   class="form-input" 
				   value="<?php echo isset($name) ? $name : ''; ?>" 
				   placeholder="Ej: Bebidas, Comidas, Postres..."
				   required />
		</div>
		
		<div class="form-field">
			<label for="description" class="form-label">
				<i class="fas fa-align-left mr-2 text-billiard-green"></i>
				Descripción
			</label>
			<textarea name="description" 
					  id="description" 
					  class="form-textarea" 
					  placeholder="Describe brevemente los productos de esta categoría..."
					  required><?php echo isset($description) ? $description : ''; ?></textarea>
		</div>
		
		<div class="form-field">
			<label for="status" class="form-label">
				<i class="fas fa-toggle-on mr-2 text-billiard-green"></i>
				Estado
			</label>
			<select name="status" id="status" class="form-select" required>
				<option value="1" <?= isset($status) && $status == 1 ? 'selected' : '' ?>>
					<i class="fas fa-check-circle mr-2"></i>
					Activo
				</option>
				<option value="0" <?= isset($status) && $status == 0 ? 'selected' : '' ?>>
					<i class="fas fa-times-circle mr-2"></i>
					Inactivo
				</option>
			</select>
		</div>
	</form>
</div>

<script>
	$(document).ready(function() {
		$('#category-form').submit(function(e) {
			e.preventDefault();
			var _this = $(this)
			$('.err-msg').remove();
			start_loader();
			$.ajax({
				url: _base_url_ + "classes/Master.php?f=save_category",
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
						uni_modal("<i class='fa fa-th-list'></i> Información Categoría ", "categories/view_category.php?id=" + resp.cid)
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