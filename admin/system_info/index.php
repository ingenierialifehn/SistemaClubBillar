<?php if ($_settings->chk_flashdata('success')) : ?>
    <script>
        alert_toast("<?php echo $_settings->flashdata('success') ?>", 'success')
    </script>
<?php endif; ?>

<style>
    .info-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
    }

    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        background-color: transparent;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
    }

    .card-title {
        font-weight: 700;
        color: #334155;
        font-size: 1.25rem;
    }

    .form-control {
        border-radius: 8px;
        padding: 0.6rem 1rem;
        border: 1px solid #e2e8f0;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .btn-indigo {
        background-color: #6366f1;
        color: white;
        border-radius: 8px;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        transition: all 0.2s;
    }

    .btn-indigo:hover {
        background-color: #4f46e5;
        color: white;
        transform: scale(1.02);
    }

    img.preview-img {
        max-height: 150px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        margin-top: 10px;
    }

    .backup-item {
        background: #f8fafc;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 0.75rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid #f1f5f9;
    }

    .nav-pills .nav-link {
        border-radius: 10px;
        padding: 0.8rem 1.5rem;
        font-weight: 600;
        color: #64748b;
        margin-right: 0.5rem;
    }

    .nav-pills .nav-link.active {
        background-color: #6366f1;
        color: white;
    }
</style>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-0 font-weight-bold text-dark"><i class="fas fa-cogs mr-2 text-indigo"></i> Configuración del Sistema</h2>
            <p class="text-muted">Administra la información de tu empresa y los respaldos de seguridad.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3">
            <div class="nav flex-column nav-pills" id="settings-tabs" role="tablist" aria-orientation="vertical">
                <a class="nav-link active" id="general-tab" data-toggle="pill" href="#general" role="tab"><i class="fas fa-info-circle mr-2"></i> General</a>
                <a class="nav-link" id="images-tab" data-toggle="pill" href="#images" role="tab"><i class="fas fa-images mr-2"></i> Imágenes</a>
                <a class="nav-link" id="backups-tab" data-toggle="pill" href="#backups" role="tab"><i class="fas fa-database mr-2"></i> Respaldos</a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content" id="settings-tabsContent">
                <!-- General Settings -->
                <div class="tab-pane fade show active" id="general" role="tabpanel">
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="card-title">Información General</h5>
                        </div>
                        <div class="card-body">
                            <form id="system-frm">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-600">Nombre de la Empresa</label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $_settings->info('name') ?>" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-600">Nombre Corto</label>
                                        <input type="text" class="form-control" name="short_name" value="<?php echo $_settings->info('short_name') ?>" required>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-600">Moneda</label>
                                        <input type="text" class="form-control" name="currency" value="<?php echo  $_settings->info('currency') ? $_settings->info('currency') : 'L.' ?>">
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-600">Idioma</label>
                                        <input type="text" class="form-control" name="language" value="<?php echo  $_settings->info('language') ? $_settings->info('language') : 'Español' ?>">
                                    </div>
                                    <input type="hidden" name="auto_backup_enabled" id="auto_backup_enabled_hidden" value="<?php echo $_settings->info('auto_backup_enabled') == '1' ? '1' : '0' ?>">
                                    <input type="hidden" name="backup_frequency" id="backup_frequency_hidden" value="<?php echo $_settings->info('backup_frequency') ?: 'daily' ?>">
                                </div>
                            </form>
                        </div>
                        <div class="card-footer bg-white border-0 text-right">
                            <button class="btn btn-indigo" form="system-frm"><i class="fas fa-save mr-2"></i> Guardar Cambios</button>
                        </div>
                    </div>
                </div>

                <!-- Images Settings -->
                <div class="tab-pane fade" id="images" role="tabpanel">
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="card-title">Identidad Visual</h5>
                        </div>
                        <div class="card-body">
                            <form id="images-frm">
                                <div class="row">
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-600">Logotipo del Sistema</label>
                                        <div class="custom-file mb-2">
                                            <input type="file" class="custom-file-input" id="customFile1" name="img" onchange="displayImg(this,$(this))">
                                            <label class="custom-file-label" for="customFile1">Seleccionar Archivo</label>
                                        </div>
                                        <div class="text-center">
                                            <img src="<?php echo validate_image($_settings->info('logo')) ?>" alt="" id="cimg" class="preview-img">
                                        </div>
                                    </div>
                                    <div class="col-md-6 form-group">
                                        <label class="font-weight-600">Imagen de Portada</label>
                                        <div class="custom-file mb-2">
                                            <input type="file" class="custom-file-input" id="customFile2" name="cover" onchange="displayImg2(this,$(this))">
                                            <label class="custom-file-label" for="customFile2">Seleccionar Archivo</label>
                                        </div>
                                        <div class="text-center">
                                            <img src="<?php echo validate_image($_settings->info('cover')) ?>" alt="" id="cimg2" class="preview-img w-100">
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer bg-white border-0 text-right">
                            <button class="btn btn-indigo" form="images-frm"><i class="fas fa-upload mr-2"></i> Actualizar Imágenes</button>
                        </div>
                    </div>
                </div>

                <!-- Backups Settings -->
                <div class="tab-pane fade" id="backups" role="tabpanel">
                    <div class="card info-card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Configuración de Respaldos Automáticos</h5>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="auto_backup_switch" <?php echo $_settings->info('auto_backup_enabled') == '1' ? 'checked' : '' ?>>
                                <label class="custom-control-label font-weight-600" for="auto_backup_switch">Habilitar Auto-Respaldos</label>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row align-items-end">
                                <div class="col-md-5 form-group">
                                    <label class="font-weight-600">Frecuencia</label>
                                    <select class="form-control" id="backup_freq_select">
                                        <option value="daily" <?php echo $_settings->info('backup_frequency') == 'daily' ? 'selected' : '' ?>>Diario</option>
                                        <option value="weekly" <?php echo $_settings->info('backup_frequency') == 'weekly' ? 'selected' : '' ?>>Semanal</option>
                                        <option value="monthly" <?php echo $_settings->info('backup_frequency') == 'monthly' ? 'selected' : '' ?>>Mensual</option>
                                    </select>
                                </div>
                                <div class="col-md-7 mb-3">
                                    <div class="bg-light p-3 rounded" style="border-left: 4px solid #6366f1;">
                                        <small class="text-muted d-block text-uppercase font-weight-bold" style="letter-spacing: 0.05em;">Último Respaldo Automático</small>
                                        <span class="text-indigo font-weight-bold" style="font-size: 1.1rem;"><?php echo $_settings->info('last_backup_date') ?: 'Nunca' ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex justify-content-between">
                            <button type="button" class="btn btn-indigo" id="create_manual_backup"><i class="fas fa-magic mr-2"></i> Ejecutar Respaldo Manual Ahora</button>
                            <a href="<?php echo base_url.'admin/system_info/backup_db.php' ?>" class="btn btn-success" target="_blank"><i class="fas fa-download mr-2"></i> Descargar SQL Directo</a>
                        </div>
                    </div>

                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="card-title">Respaldos Almacenados en el Servidor</h5>
                        </div>
                        <div class="card-body" id="backup-list-container">
                            <!-- List will be loaded by JS -->
                            <div class="text-center py-4">
                                <div class="spinner-border text-indigo" role="status">
                                    <span class="sr-only">Cargando...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function displayImg(input, _this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#cimg').attr('src', e.target.result);
                _this.siblings('.custom-file-label').html(input.files[0].name)
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function displayImg2(input, _this) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                _this.siblings('.custom-file-label').html(input.files[0].name)
                $('#cimg2').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function load_backup_list() {
        $.ajax({
            url: _base_url_ + 'classes/SystemSettings.php?f=list_backups',
            method: 'POST',
            dataType: 'json',
            success: function(resp) {
                var container = $('#backup-list-container');
                container.empty();
                if (resp.length > 0) {
                    resp.forEach(function(item) {
                        var html = `
                            <div class="backup-item">
                                <div>
                                    <h6 class="mb-0 font-weight-bold text-dark">${item.name}</h6>
                                    <small class="text-muted"><i class="far fa-calendar-alt mr-1"></i> ${item.date} | <i class="fas fa-hdd mr-1"></i> ${item.size}</small>
                                </div>
                                <div>
                                    <a href="${_base_url_}backups/${item.name}" download class="btn btn-sm btn-outline-success mr-2"><i class="fas fa-download"></i></a>
                                    <button class="btn btn-sm btn-outline-danger delete-backup" data-filename="${item.name}"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        `;
                        container.append(html);
                    });
                } else {
                    container.html('<div class="text-center text-muted py-4">No hay respaldos almacenados.</div>');
                }
            }
        });
    }

    $(document).ready(function() {
        load_backup_list();

        // Sync hidden fields with backup controls
        $('#auto_backup_switch').change(function() {
            $('#auto_backup_enabled_hidden').val(this.checked ? '1' : '0');
        });

        $('#backup_freq_select').change(function() {
            $('#backup_frequency_hidden').val($(this).val());
        });

        $('#system-frm').submit(function(e) {
            e.preventDefault();
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                success: function(resp) {
                    if (resp == 1 || (typeof resp == 'object' && resp.status == 'success')) {
                        location.reload()
                    } else {
                        alert_toast("Ocurrió un error al actualizar la información", "error");
                        end_loader();
                    }
                }
            })
        });

        $('#images-frm').submit(function(e) {
            e.preventDefault();
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
                data: new FormData($(this)[0]),
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                type: 'POST',
                success: function(resp) {
                    if (resp == 1 || (typeof resp == 'object' && resp.status == 'success')) {
                        location.reload()
                    } else {
                        alert_toast("Ocurrió un error al actualizar las imágenes", "error");
                        end_loader();
                    }
                }
            })
        });

        $('#create_manual_backup').click(function() {
            start_loader();
            $.ajax({
                url: _base_url_ + 'classes/SystemSettings.php?f=create_backup',
                method: 'POST',
                dataType: 'json',
                success: function(resp) {
                    if (resp.status == 'success') {
                        alert_toast(resp.message, "success");
                        load_backup_list();
                    } else {
                        alert_toast(resp.message, "error");
                    }
                    end_loader();
                }
            })
        });

        $(document).on('click', '.delete-backup', function() {
            var filename = $(this).attr('data-filename');
            _conf("¿Estás seguro de eliminar el respaldo <b>" + filename + "</b>?", "delete_backup", [filename]);
        });
    });

    function delete_backup(filename) {
        start_loader();
        $.ajax({
            url: _base_url_ + 'classes/SystemSettings.php?f=delete_backup',
            method: 'POST',
            data: {
                filename: filename
            },
            dataType: 'json',
            success: function(resp) {
                if (resp.status == 'success') {
                    alert_toast(resp.message, "success");
                    load_backup_list();
                } else {
                    alert_toast(resp.message, "error");
                }
                end_loader();
            }
        })
    }
</script>