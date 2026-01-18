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
      <i class="fas fa-shopping-bag mr-3 text-yellow-400"></i>
      <h2 class="text-2xl font-extrabold">Reporte de Compras</h2>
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
            <input type="date" class="input" name="fecha_inicio" id="fecha_inicio" value="<?= isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : date("Y-m-d") ?>" required>
          </div>
          <div>
            <label for="fecha_fin" class="label">Fecha de Fin</label>
            <input type="date" class="input" name="fecha_fin" id="fecha_fin" value="<?= isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : date("Y-m-d") ?>" required>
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
    <div class="p-6 pt-0" id="printout">
      <div>
        <table class="report-table" id="report-table">
          <colgroup>
            <col width="10%"><col width="15%"><col width="20%"><col width="20%"><col width="20%"><col width="15%">
          </colgroup>
          <thead>
            <tr>
              <th class="text-center">#</th>
              <th class="text-center">Fecha</th>
              <th class="text-center">Factura</th>
              <th class="text-center">Proveedor</th>
              <th class="text-center">Registrado por</th>
              <th class="text-center">Total</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $g_total = 0;
            $detailed_content = ""; // To store HTML for detailed print
            $i = 1;
            if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])) {
                $fecha_inicio = $_GET['fecha_inicio'];
                $fecha_fin = $_GET['fecha_fin'];
            } else {
                $fecha_inicio = date('Y-m-d');
                $fecha_fin = date('Y-m-d');
            }
            // Add time to cover entire day
            $start_datetime = $fecha_inicio . " 00:00:00";
            $end_datetime = $fecha_fin . " 23:59:59";
            
            $purchases = $conn->query("SELECT * FROM `purchase_list` 
            WHERE date_created BETWEEN '{$start_datetime}' AND '{$end_datetime}' 
            ORDER BY abs(unix_timestamp(date_created)) ASC;");
            
            while ($row = $purchases->fetch_assoc()) :
                $user = $conn->query("SELECT username FROM `users` where id= '{$row['user_id']}'");
                $row['processed_by'] = "N/A";
                if ($user && $user->num_rows > 0) {
                    $row['processed_by'] = $user->fetch_array()[0];
                }
                $g_total += $row['total_amount'];

                // Prepare detailed content for printing
                ob_start();
                ?>
                <div class="purchase-detail-block mt-4 mb-5 p-3 border rounded shadow-sm bg-white" style="page-break-inside: avoid;">
                    <div class="row border-bottom pb-2 mb-2">
                        <div class="col-6"><strong>Factura:</strong> <?php echo $row['code'] ?></div>
                        <div class="col-6 text-right"><strong>Fecha:</strong> <?php echo date("d/m/Y", strtotime($row['date_created'])) ?></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12"><strong>Proveedor:</strong> <?php echo $row['supplier'] ?></div>
                    </div>
                    <table class="table table-sm table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Cant.</th>
                                <th class="text-center">Presentación</th>
                                <th class="text-right">Costo</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $items = $conn->query("SELECT pi.*, p.name as product FROM purchase_items pi INNER JOIN menu_list p ON pi.product_id = p.id where pi.purchase_id = '{$row['id']}'");
                            while($i_row = $items->fetch_assoc()):
                            ?>
                            <tr>
                                <td><?php echo $i_row['product'] ?></td>
                                <td class="text-center"><?php echo format_num($i_row['quantity']) ?></td>
                                <td class="text-center"><?php echo $i_row['unit'] ?> (<?php echo $i_row['conversion'] ?>)</td>
                                <td class="text-right"><?php echo format_num($i_row['cost']) ?></td>
                                <td class="text-right"><?php echo format_num($i_row['cost'] * $i_row['quantity']) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <td colspan="4" class="text-right">Total Factura:</td>
                                <td class="text-right">L. <?php echo number_format($row['total_amount'], 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php
                $detailed_content .= ob_get_clean();
            ?>
              <tr>
                <td class="text-center align-middle"><?= $i++ ?></td>
                <td class="align-middle"><?= date("d/m/Y h:i A", strtotime($row['date_created'])) ?></td>
                <td class="align-middle"><?= $row['code'] ?></td>
                <td class="align-middle"><?= $row['supplier'] ?></td>
                <td class="align-middle"><?= $row['processed_by'] ?></td>
                <td class="text-right align-middle">L. <?= number_format($row['total_amount'], 2) ?></td>
                <td class="text-center align-middle">
                    <button class="btn btn-sm btn-flat btn-default border view_data" type="button" data-id="<?php echo $row['id'] ?>"><i class="fa fa-eye text-primary"></i> Ver</button>
                </td>
              </tr>
            <?php endwhile; ?>
            <?php if ($purchases->num_rows <= 0) : ?>
              <tr>
                <td class="py-2 text-center" colspan="7">Sin registros encontrados</td>
              </tr>
            <?php endif; ?>
          </tbody>
          <tfoot>
            <tr>
              <th colspan="5" class="text-center">Total de Compras</th>
              <th class="text-right total-cell">L. <?= format_num($g_total, 2) ?></th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <!-- Detailed Print Section (Hidden) -->
    <div id="printout_detailed" class="d-none">
        <div class="detailed-report-wrap">
            <h3 class="text-center border-bottom pb-3 mb-4">REPORTE DETALLADO DE COMPRAS</h3>
            <div class="summary-box mb-4 p-3 bg-light border rounded">
                <div class="row">
                    <div class="col-6"><strong>Periodo:</strong> <?= date("d/m/Y", strtotime($fecha_inicio)) ?> - <?= date("d/m/Y", strtotime($fecha_fin)) ?></div>
                    <div class="col-6 text-right"><strong>Total General:</strong> L. <?= format_num($g_total, 2) ?></div>
                </div>
            </div>
            <?php echo $detailed_content; ?>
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
                        <large>Reporte de Compras</large>
                    </div>
                    <div class="text-center font-weight-bold h5 mb-0">Reporte desde el <?= date("F d Y", strtotime($fecha_inicio)) ?> hasta el <?= date("F d Y", strtotime($fecha_fin)) ?></div>
                </div>
            </div>
        </div>
        <hr>
    </div>
</noscript>
<script>
    function print_r(mode = 'normal') {
        var h = $('head').clone()
        var target = mode == 'detailed' ? '#printout_detailed' : '#printout'
        var el = $(target).clone()
        var ph = $($('noscript#print-header').html()).clone()
        
        if(mode == 'detailed'){
            ph.find('.h5:contains("Reporte de Compras")').text("Reporte Detallado de Compras")
        }

        h.find('title').text("Reporte de Compras - Vista de Impresión")
        var nw = window.open("", "_blank", "width=" + ($(window).width() * .8) + ",left=" + ($(window).width() * .1) + ",height=" + ($(window).height() * .8) + ",top=" + ($(window).height() * .1))
        nw.document.querySelector('head').innerHTML = h.html()
        nw.document.querySelector('body').innerHTML = ph[0].outerHTML
        nw.document.querySelector('body').innerHTML += el[0].outerHTML
        
        // Remove d-none if it was detailed
        if(mode == 'detailed'){
            $(nw.document.body).find('#printout_detailed').removeClass('d-none')
        }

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
        $('#report-table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            columnDefs: [
                { orderable: false, targets: [6] }
            ],
            order: [0, 'asc'],
            "paging": false,
            "info": false
        });
        $('#filter-form').submit(function(e) {
            e.preventDefault()
            location.href = './?page=reports/purchases&' + $(this).serialize()
        })
        $('#print').click(function() {
            Swal.fire({
                title: 'Opciones de Impresión',
                text: "¿Qué tipo de reporte deseas generar?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d5016',
                cancelButtonColor: '#fbbf24',
                confirmButtonText: '<i class="fa fa-list"></i> Detallado',
                cancelButtonText: '<i class="fa fa-print"></i> Normal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    print_r('detailed')
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    print_r('normal')
                }
            })
        })
        $('.view_data').click(function(){
            uni_modal("Detalles de Compra","purchases/view_purchase.php?id="+$(this).attr('data-id'),"modal-lg")
        })
    })
</script>
