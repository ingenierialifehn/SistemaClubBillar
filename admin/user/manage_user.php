<?php
require_once('../../config.php');
if (isset($_GET['id'])) {
	$user = $conn->query("SELECT * FROM users where id ='{$_GET['id']}' ");
	foreach ($user->fetch_array() as $k => $v) {
		$meta[$k] = $v;
	}
}
?>
<?php if (isset($_settings) && $_settings->chk_flashdata('success')) : ?>
	<script>
		alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
	</script>
<?php endif; ?>
<style>
 .form-field { margin-bottom: 1rem; }
 .form-label { display:block; font-weight:600; color:#374151; margin-bottom:.35rem; font-size:.9rem; }
 .form-input, .form-select { width:100%; padding:.7rem 1rem; border:2px solid #e5e7eb; border-radius:10px; font-size:.95rem; transition: all .2s ease; background:#fff; }
 .form-input:focus, .form-select:focus { outline:none; border-color:#0d5016; box-shadow:0 0 0 3px rgba(13,80,22,.12); }
 .form-container { background: linear-gradient(135deg,#f8fafc,#f1f5f9); border:1px solid #e2e8f0; border-radius:14px; padding:1.25rem; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
 .header { text-align:center; margin-bottom: .5rem; }
 .title { font-size:1.25rem; font-weight:800; color:#0d5016; }
 .btn-primary { background: linear-gradient(135deg,#10b981,#059669); color:#fff; border:none; border-radius:10px; padding:.6rem 1rem; font-weight:700; display:inline-flex; align-items:center; gap:.5rem; }
 .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(16,185,129,.3); }
 .btn-secondary { background: #fff; border:2px solid #e5e7eb; border-radius:10px; padding:.6rem 1rem; font-weight:600; color:#374151; }
 .btn-secondary:hover { background:#f9fafb; }
 img#cimg { height: 15vh; width: 15vh; object-fit: cover; border-radius: 9999px; border: 3px solid #e5e7eb; }
</style>

<div class="container-fluid">
	<div id="msg"></div>
	<form action="" id="manage-user">
		<input type="hidden" name="id" value="<?= isset($meta['id']) ? $meta['id'] : '' ?>">
		<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
			<div class="form-field">
				<label class="form-label" for="firstname">Nombre</label>
				<input class="form-input" type="text" name="firstname" id="firstname" value="<?php echo isset($meta['firstname']) ? $meta['firstname'] : '' ?>" required>
			</div>
			<div class="form-field">
				<label class="form-label" for="middlename">Segundo Nombre</label>
				<input class="form-input" type="text" name="middlename" id="middlename" value="<?php echo isset($meta['middlename']) ? $meta['middlename'] : '' ?>">
			</div>
			<div class="form-field">
				<label class="form-label" for="lastname">Apellido</label>
				<input class="form-input" type="text" name="lastname" id="lastname" value="<?php echo isset($meta['lastname']) ? $meta['lastname'] : '' ?>" required>
			</div>
			<div class="form-field">
				<label class="form-label" for="username">Usuario</label>
				<input class="form-input" type="text" name="username" id="username" value="<?php echo isset($meta['username']) ? $meta['username'] : '' ?>" required autocomplete="off">
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
			<div class="form-field">
				<label class="form-label" for="password"><?= isset($meta['id']) ? "Nueva Contraseña" : "Contraseña" ?></label>
				<input class="form-input" type="password" name="password" id="password" value="" autocomplete="off" <?= !isset($meta['id']) ? 'required' : '' ?>>
				<?php if (isset($meta['id'])) : ?>
					<small><i>Deja en blanco este campo si no deseas cambiar la contraseña.</i></small>
				<?php endif; ?>
			</div>
			<div class="form-field">
				<label class="form-label" for="type">Tipo</label>
				<select class="form-select" name="type" id="type" required>
					<option value="1" <?php echo isset($meta['type']) && $meta['type'] == 1 ? 'selected' : '' ?>>Super Administrador</option>
					<option value="2" <?php echo isset($meta['type']) && $meta['type'] == 2 ? 'selected' : '' ?>>Administrador</option>
				</select>
			</div>
		</div>

		<div class="mt-4">
			<label class="form-label font-bold border-b pb-2 mb-3">Accesos Permitidos</label>
			<div class="grid grid-cols-2 md:grid-cols-4 gap-3">
				<?php 
				$perms = isset($meta['permissions']) ? explode(',', $meta['permissions']) : [];
				$modules = [
					'sales/manage_sale' => 'POS',
					'orders' => 'Facturas',
					'torneos' => 'Torneos',
					'marcador' => 'Marcador',
					'categories' => 'Categorías',
					'menus' => 'Productos',
					'purchases' => 'Compras',
					'suppliers' => 'Proveedores',
					'reports' => 'Reporte Ventas',
					'reports/purchases' => 'Reporte Compras',
					'reports/general' => 'Reporte General',
					'reportsBillarClub' => 'Reporte Club Billar',
					'user/list' => 'Usuarios',
					'system_info' => 'Configuración'
				];
				foreach($modules as $key => $label):
				?>
				<div class="flex items-center gap-2 p-2 rounded hover:bg-gray-100 transition-colors">
					<input type="checkbox" name="permissions[]" value="<?= $key ?>" id="perm_<?= str_replace(['/', ' '], '_', $key) ?>" <?= in_array($key, $perms) ? 'checked' : '' ?> class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
					<label for="perm_<?= str_replace(['/', ' '], '_', $key) ?>" class="text-sm cursor-pointer select-none"><?= $label ?></label>
				</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="mt-2 text-xs text-gray-500 italic">
			* El Super Administrador siempre tiene acceso total.
		</div>

	</form>
</div>

<script>
	$('#manage-user').submit(function(e) {
		e.preventDefault();
		start_loader()
		$.ajax({
			url: _base_url_ + 'classes/Users.php?f=save',
			data: new FormData($(this)[0]),
			cache: false,
			contentType: false,
			processData: false,
			method: 'POST',
			type: 'POST',
			success: function(resp) {
				if (resp == 1) {
					location.href = './?page=user/list'
				} else {
					$('#msg').html('<div class="err-msg">Usuario existe actualmente</div>')
					end_loader()
				}
			}
		})
	})
</script>