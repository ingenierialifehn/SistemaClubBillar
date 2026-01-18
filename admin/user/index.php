<?php
$user = $conn->query("SELECT * FROM users where id ='" . $_settings->userdata('id') . "'");
foreach ($user->fetch_array() as $k => $v) {
	$meta[$k] = $v;
}
?>
<?php if ($_settings->chk_flashdata('success')) : ?>
	<script>
		alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
	</script>
<?php endif; ?>
<style>
 .form-field { margin-bottom: 1rem; }
 .form-label { display:block; font-weight:600; color:#374151; margin-bottom:.35rem; font-size:.9rem; }
 .form-input { width:100%; padding:.7rem 1rem; border:2px solid #e5e7eb; border-radius:10px; font-size:.95rem; transition: all .2s ease; background:#fff; }
 .form-input:focus { outline:none; border-color:#0d5016; box-shadow:0 0 0 3px rgba(13,80,22,.12); }
 .form-container { background: linear-gradient(135deg,#f8fafc,#f1f5f9); border:1px solid #e2e8f0; border-radius:14px; padding:1.25rem; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
 .header { display:flex; align-items:center; gap:.5rem; margin-bottom: .75rem; color:#0d5016; font-weight:800; }
 .btn-primary { background: linear-gradient(135deg,#10b981,#059669); color:#fff; border:none; border-radius:10px; padding:.6rem 1rem; font-weight:700; display:inline-flex; align-items:center; gap:.5rem; }
 .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(16,185,129,.3); }
 img#cimg { height: 15vh; width: 15vh; object-fit: cover; border-radius: 9999px; border: 3px solid #e5e7eb; }
</style>

<div class="form-container">
	<div class="header"><i class="fas fa-user-shield"></i> Perfil de Usuario</div>
	<div id="msg"></div>
	<form action="" id="manage-user">
		<input type="hidden" name="id" value="<?php echo $_settings->userdata('id') ?>">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
			<div class="form-field">
				<label for="firstname" class="form-label">Nombre</label>
				<input type="text" name="firstname" id="firstname" class="form-input" value="<?php echo isset($meta['firstname']) ? $meta['firstname'] : '' ?>" required>
			</div>
			<div class="form-field">
				<label for="middlename" class="form-label">Segundo Nombre</label>
				<input type="text" name="middlename" id="middlename" class="form-input" value="<?php echo isset($meta['middlename']) ? $meta['middlename'] : '' ?>">
			</div>
			<div class="form-field">
				<label for="lastname" class="form-label">Apellido</label>
				<input type="text" name="lastname" id="lastname" class="form-input" value="<?php echo isset($meta['lastname']) ? $meta['lastname'] : '' ?>" required>
			</div>
		</div>

		<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
			<div class="form-field md:col-span-2">
				<label for="username" class="form-label">Usuario</label>
				<input type="text" name="username" id="username" class="form-input" value="<?php echo isset($meta['username']) ? $meta['username'] : '' ?>" required autocomplete="off">
			</div>
			<div class="form-field">
				<label for="password" class="form-label">Contraseña</label>
				<input type="password" name="password" id="password" class="form-input" value="" autocomplete="off">
				<small><i>Deja este campo en blanco si no deseas cambiar la contraseña de tu usuario</i></small>
			</div>
		</div>


		<div class="mt-3">
			<button class="btn-primary" form="manage-user"><i class="fas fa-save"></i> Actualizar</button>
		</div>
	</form>
</div>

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
					location.reload()
				} else {
					$('#msg').html('<div class="err-msg">Usuario ya existe</div>')
					end_loader()
				}
			}
		})
	})
</script>