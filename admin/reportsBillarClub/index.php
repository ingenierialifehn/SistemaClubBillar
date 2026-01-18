<?php
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");
?>
<style>
  .reports-header { background: linear-gradient(135deg, #0d5016 0%, #06280a 100%); color: #fff; border-radius: 14px; padding: 1.5rem; box-shadow: 0 10px 25px rgba(6,40,10,.25); }
  .reports-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.06); overflow: hidden; }
  .reports-legend { font-weight: 800; color: #0d5016; }
  .label { display:block; font-weight:600; color:#374151; margin-bottom:.35rem; font-size:.9rem; }
  .input { width:100%; padding:.6rem .85rem; border:2px solid #e5e7eb; border-radius:10px; transition: all .2s; }
  .input:focus { outline:none; border-color:#0d5016; box-shadow:0 0 0 3px rgba(13,80,22,.12); }
  .btn-filter { background: linear-gradient(135deg, #10b981, #059669); color:#fff; border:none; border-radius:10px; padding:.6rem 1rem; font-weight:600; display:inline-flex; align-items:center; gap:.5rem; }
  .btn-filter:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(16,185,129,.3); }
  .btn-print { background: linear-gradient(135deg, #fbbf24, #f59e0b); color:#1f2937; border:none; border-radius:10px; padding:.5rem .9rem; font-weight:700; display:inline-flex; align-items:center; gap:.5rem; }
  .btn-print:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(245,158,11,.35); }
  .report-table { width:100%; background:#fff; border-radius:12px; overflow:hidden; }
  .report-table thead { background: linear-gradient(135deg, #0d5016, #06280a); color:#fff; }
  .report-table th, .report-table td { padding:.75rem; border-bottom:1px solid #f3f4f6; }
  .report-table tbody tr:hover { background: linear-gradient(135deg, #f0fdf4, #dcfce7); transition: background .2s; }
  .total-cell { font-weight:800; color:#0d5016; }
</style>

<div class="space-y-6">
  <div class="reports-header">
    <div class="flex items-center">
      <i class="fas fa-calendar-check mr-3 text-yellow-400"></i>
      <h2 class="text-2xl font-extrabold">Reporte de Reservas del Club Billar</h2>
    </div>
    <p class="text-green-200 mt-1">Filtra por rango de fechas y exporta a impresión</p>
  </div>

  <div class="reports-card p-6">
    <fieldset>
      <legend class="reports-legend mb-4 flex items-center gap-2">
        <i class="fas fa-filter text-billiard-green"></i>
        Filtro
      </legend>
      <form action="" id="filter-form">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
          <div>
            <label for="fecha_inicio" class="label">Fecha de Inicio</label>
            <input type="date" class="input" name="fecha_inicio" id="fecha_inicio" value="<?= $date ?>" required>
          </div>
          <div>
            <label for="fecha_fin" class="label">Fecha de Fin</label>
            <input type="date" class="input" name="fecha_fin" id="fecha_fin" value="<?= $date ?>" required>
          </div>
          <div>
            <button type="submit" class="btn-filter"><i class="fa fa-filter"></i> Filtrar</button>
          </div>
        </div>
      </form>
    </fieldset>
  </div>

  <div class="reports-card">
    <div class="flex justify-end p-4">
      <button class="btn-print" type="button" id="print"><i class="fa fa-print"></i> Imprimir</button>
    </div>
    <div class="p-6 pt-0">
      <div class="overflow-x-auto" id="printout">
        <table class="report-table">
          <colgroup>
            <col width="10%"><col width="15%"><col width="20%"><col width="20%"><col width="20%"><col width="15%">
          </colgroup>
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th class="text-center">Fecha</th>
              <th class="text-center">Número de Mesa</th>
              <th class="text-center">Hora Inicio</th>
              <th class="text-center">Hora Fin</th>
              <th class="text-center">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $g_total = 0;
            $i = 1;
            if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])) {
                $fecha_inicio = $_GET['fecha_inicio'];
                $fecha_fin = $_GET['fecha_fin'];
            } else {
                // Si no se han enviado, se utilizan las fechas actuales como predeterminadas
                $fecha_inicio = date('Y-m-d'); // Fecha actual
                $fecha_fin = date('Y-m-d'); // Fecha actual
            }
            $host = 'localhost';  // Tu servidor de base de datos
            $db = 'billar_db';  // El nombre de tu base de datos
            $user = 'root';  // El nombre de usuario de la base de datos
            $pass = 'root';  // La contraseña del usuario

            // Crear la conexión con mysqli
            $conn = new mysqli($host, $user, $pass, $db);

            // Verificar la conexión
            if ($conn->connect_error) {
                die("Error de conexión: " . $conn->connect_error);
            }   
            $stock = $conn->query("SELECT * FROM `reservas` 
            WHERE date(hora_inicio) BETWEEN '{$fecha_inicio}' AND '{$fecha_fin}' 
            ORDER BY abs(unix_timestamp(hora_inicio)) ASC;
            ");
            while ($row = $stock->fetch_assoc()) :
             $g_total += $row['total_pago'];
            ?>
              <tr>
                <td class="text-center align-middle"><?= $i++ ?></td>
                <td class="align-middle"><?= date("d/m/Y", strtotime($row['hora_inicio'])) ?></td>
                <td class="align-middle"><?= $row['mesa_id'] ?></td>
                <td class="align-middle"><?= date("h:i A", strtotime($row['hora_inicio'])) ?></td>
                <td class="align-middle"><?= date("h:i A", strtotime($row['hora_fin'])) ?></td>
                <td class="text-right align-middle">L. <?= number_format($row['total_pago'], 2) ?></td>
              </tr>
            <?php endwhile; ?>
            <?php if ($stock->num_rows <= 0) : ?>
              <tr>
                <td class="py-2 text-center" colspan="6">Sin registros encontrados</td>
              </tr>
            <?php endif; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="5" class="text-center">Total de Ventas</th>
              <th class="text-right total-cell">L. <?= format_num($g_total, 2) ?></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

<noscript id="print-header">
    <div>
        <style>
            html {
                min-height: unset !important;
            }
        </style>
        <div class="d-flex w-100 align-items-center">
            <div class="col-2 text-center">
                <img src="<?= validate_image($_settings->info('logo')) ?>" alt="" class="rounded-circle border" style="width: 5em;height: 5em;object-fit:cover;object-position:center center">
            </div>
            <div class="col-8">
                <div style="line-height:1em">
                    <div class="text-center font-weight-bold h5 mb-0">
                        <large><?= $_settings->info('name') ?></large>
                    </div>
                    <div class="text-center font-weight-bold h5 mb-0">
                        <large>Reporte de Reservas</large>
                    </div>
                    <div class="text-center font-weight-bold h5 mb-0"><?= date("F d, Y", strtotime($date)) ?></div>
                    <div class="text-center font-weight-bold h5 mb-0">Reporte desde el <?= date("F d Y", strtotime($fecha_inicio)) ?> hasta el <?= date("F d Y", strtotime($fecha_fin)) ?></div>
                </div>
            </div>
        </div>
        <hr>
    </div>
</noscript>
<script>
    function print_r() {
        var h = $('head').clone()
        var el = $('#printout').clone()
        var ph = $($('noscript#print-header').html()).clone()
        h.find('title').text("Reporte Club Billar - Print View")
        var nw = window.open("", "_blank", "width=" + ($(window).width() * .8) + ",left=" + ($(window).width() * .1) + ",height=" + ($(window).height() * .8) + ",top=" + ($(window).height() * .1))
        nw.document.querySelector('head').innerHTML = h.html()
        nw.document.querySelector('body').innerHTML = ph[0].outerHTML
        nw.document.querySelector('body').innerHTML += el[0].outerHTML
        nw.document.close()
        start_loader()
        setTimeout(() => {
            nw.print()
            setTimeout(() => {
                nw.close()
                end_loader()
            }, 200);
        }, 300);
    }
    $(function() {
        $('#filter-form').submit(function(e) {
            e.preventDefault()
            location.href = './?page=reportsBillarClub&' + $(this).serialize()
        })
        $('#print').click(function() {
            print_r()
        })

    })
</script>