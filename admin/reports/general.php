<?php
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");
?>
<style>
  .reports-header { background: linear-gradient(135deg, #0d5016 0%, #06280a 100%); color: #fff; border-radius: 14px; padding: 1.5rem; box-shadow: 0 10px 25px rgba(6,40,10,.25); }
  .reports-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.06); overflow: hidden; margin-bottom: 20px; }
  .reports-legend { font-weight: 800; color: #0d5016; }
  .label { display:block; font-weight:600; color:#374151; margin-bottom:.35rem; font-size:.9rem; }
  .input { width:100%; padding:.6rem .85rem; border:2px solid #e5e7eb; border-radius:10px; transition: all .2s; }
  .input:focus { outline:none; border-color:#0d5016; box-shadow:0 0 0 3px rgba(13,80,22,.12); }
  .btn-filter { background: linear-gradient(135deg, #10b981, #059669); color:#fff; border:none; border-radius:10px; padding:.6rem 1rem; font-weight:600; display:inline-flex; align-items:center; gap:.5rem; }
  .btn-filter:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(16,185,129,.3); }
  .btn-print { background: linear-gradient(135deg, #fbbf24, #f59e0b); color:#1f2937; border:none; border-radius:10px; padding:.5rem .9rem; font-weight:700; display:inline-flex; align-items:center; gap:.5rem; }
  .btn-print:hover { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(245,158,11,.35); }
  .report-table { width:100%; background:#fff; border-radius:12px; overflow:hidden; margin-bottom: 15px; }
  .report-table thead { background: linear-gradient(135deg, #0d5016, #06280a); color:#fff; }
  .report-table th, .report-table td { padding:.75rem; border-bottom:1px solid #f3f4f6; }
  .report-table tbody tr:hover { background: linear-gradient(135deg, #f0fdf4, #dcfce7); transition: background .2s; }
  .total-cell { font-weight:800; color:#0d5016; }
  .summary-box { padding: 20px; border-radius: 12px; color: white; margin-bottom: 10px; }
</style>

<div class="space-y-6">
  <div class="reports-header">
    <div class="flex items-center">
      <i class="fas fa-chart-pie mr-3 text-yellow-400"></i>
      <h2 class="text-2xl font-extrabold">Reporte General</h2>
    </div>
    <p class="text-green-200 mt-1">Visión completa de Ventas, Compras e Inventario</p>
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
        <?php
            if (isset($_GET['fecha_inicio']) && isset($_GET['fecha_fin'])) {
                $fecha_inicio = $_GET['fecha_inicio'];
                $fecha_fin = $_GET['fecha_fin'];
            } else {
                $fecha_inicio = date('Y-m-d');
                $fecha_fin = date('Y-m-d');
            }
            $start_datetime = $fecha_inicio . " 00:00:00";
            $end_datetime = $fecha_fin . " 23:59:59";
            
            // 1. Ventas
            $sales_total = 0;
            $sales_qry = $conn->query("SELECT * FROM `order_list` WHERE date(date_created) BETWEEN '{$fecha_inicio}' AND '{$fecha_fin}' ORDER BY date_created ASC");
            $sales_data = [];
            while($row = $sales_qry->fetch_assoc()){
                $sales_total += $row['total_amount'];
                $sales_data[] = $row;
            }

            // 2. Compras (Detalladas por producto)
            $purchases_total = 0;
            $purchases_qry = $conn->query("SELECT p.code, p.date_created, p.total_amount as purchase_total, p.supplier as supplier_text, pi.quantity, pi.cost, pi.unit, m.name as product_name, s.name as supplier_name 
                FROM `purchase_list` p 
                INNER JOIN `purchase_items` pi ON p.id = pi.purchase_id 
                INNER JOIN `menu_list` m ON pi.product_id = m.id 
                LEFT JOIN `supplier_list` s ON p.supplier_id = s.id 
                WHERE p.date_created BETWEEN '{$start_datetime}' AND '{$end_datetime}' 
                ORDER BY p.date_created ASC");
            $purchases_data = [];
            while($row = $purchases_qry->fetch_assoc()){
                // Usar nombre de tabla de proveedores o texto manual
                if(empty($row['supplier_name'])) $row['supplier_name'] = $row['supplier_text'];
                
                $purchases_data[] = $row;
            }
            
            // Calculamos el total de compras basado en el monto total de la factura (evitando duplicar si usamos join)
            // Para el resumen, necesitamos el total real de facturas sin duplicar por items
            $total_purchases_summary = $conn->query("SELECT SUM(total_amount) FROM `purchase_list` WHERE date_created BETWEEN '{$start_datetime}' AND '{$end_datetime}'")->fetch_array()[0];
            $purchases_total = $total_purchases_summary ? $total_purchases_summary : 0;
            
             $net_profit = $sales_total - $purchases_total;

             // 4. Inventario Físico (Todo el stock)
             $inventory_qry = $conn->query("SELECT m.*, c.name as category FROM `menu_list` m INNER JOIN category_list c ON m.category_id = c.id WHERE m.delete_flag = 0 ORDER BY m.stock ASC, m.name ASC");
             $inventory_data = [];
             $low_stock_count = 0;
             while($row = $inventory_qry->fetch_assoc()){
                 $inventory_data[] = $row;
                 if($row['stock'] <= 10) $low_stock_count++;
             }
        ?>
        
        <!-- Summary Cards -->
         <div class="row mb-4">
             <div class="col-md-3">
                 <div class="summary-box bg-gradient-to-br from-blue-500 to-blue-700">
                     <div class="text-xs font-bold uppercase opacity-75">Ventas</div>
                     <div class="text-xl font-bold">L. <?= number_format($sales_total, 2) ?></div>
                 </div>
             </div>
             <div class="col-md-3">
                 <div class="summary-box bg-gradient-to-br from-red-500 to-red-700">
                     <div class="text-xs font-bold uppercase opacity-75">Compras</div>
                     <div class="text-xl font-bold">L. <?= number_format($purchases_total, 2) ?></div>
                 </div>
             </div>
             <div class="col-md-3">
                 <div class="summary-box bg-gradient-to-br from-yellow-500 to-yellow-700 text-dark">
                     <div class="text-xs font-bold uppercase opacity-75">Stock Bajo</div>
                     <div class="text-xl font-bold"><?= $low_stock_count ?> Prod.</div>
                 </div>
             </div>
             <div class="col-md-3">
                 <div class="summary-box bg-gradient-to-br from-gray-700 to-gray-900">
                     <div class="text-xs font-bold uppercase opacity-75">Ganancia Neta</div>
                     <div class="text-xl font-bold">L. <?= number_format($net_profit, 2) ?></div>
                 </div>
             </div>
         </div>

      <div class="row">
        <!-- Sales Table -->
        <div class="col-12 mb-4">
            <h3 class="font-bold text-lg mb-2 text-gray-700 border-b pb-2">Detalle de Ventas</h3>
            <div class="overflow-x-auto">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Transacción</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; foreach($sales_data as $row): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= date("d/m/Y h:i A", strtotime($row['date_created'])) ?></td>
                            <td><?= $row['code'] ?></td>
                            <td class="text-right">L. <?= number_format($row['total_amount'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($sales_data)): ?>
                        <tr><td colspan="4" class="text-center">Sin ventas</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>


        
        <!-- Purchases Table -->
        <div class="col-12 mb-4">
            <h3 class="font-bold text-lg mb-2 text-gray-700 border-b pb-2">Detalle de Compras</h3>
            <div class="overflow-x-auto">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Factura</th>
                            <th>Proveedor</th>
                            <th>Producto</th>
                            <th class="text-center">Cant.</th>
                            <th class="text-right">Costo</th>
                            <th class="text-right">Total Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; foreach($purchases_data as $row): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= date("d/m/Y h:i A", strtotime($row['date_created'])) ?></td>
                            <td><?= $row['code'] ?></td>
                            <td><?= $row['supplier_name'] ?></td>
                            <td class="font-semibold"><?= $row['product_name'] ?></td>
                            <td class="text-center"><?= $row['quantity'] ?> <?= $row['unit'] ?></td>
                            <td class="text-right">L. <?= number_format($row['cost'], 2) ?></td>
                            <td class="text-right font-bold">L. <?= number_format($row['cost'] * $row['quantity'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($purchases_data)): ?>
                        <tr><td colspan="8" class="text-center">Sin compras</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Table -->
        <div class="col-12 mb-4" id="inventory-section">
            <h3 class="font-bold text-lg mb-2 text-gray-700 border-b pb-2">Inventario Físico / Stock Actual</h3>
            <div>
                <table class="report-table" id="inventory-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=1; foreach($inventory_data as $row): 
                            $bg_row = $row['stock'] <= 10 ? 'background: #fff7ed;' : '';
                            $text_stock = $row['stock'] <= 10 ? 'color: #ea580c; font-weight: 800;' : '';
                        ?>
                        <tr style="<?= $bg_row ?>">
                            <td><?= $i++ ?></td>
                            <td><?= $row['code'] ?></td>
                            <td class="font-semibold"><?= $row['name'] ?></td>
                            <td><?= $row['category'] ?></td>
                            <td class="text-center" style="<?= $text_stock ?>">
                                <?= $row['stock'] ?>
                            </td>
                            <td class="text-center">
                                <?php if($row['stock'] <= 10): ?>
                                    <span class="badge badge-warning">Stock Bajo</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Suficiente</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($inventory_data)): ?>
                        <tr><td colspan="6" class="text-center">Sin productos registrados</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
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
            .summary-box { border: 1px solid #000; padding: 10px; margin-bottom: 10px; color: black !important; }
        </style>
        <div class="d-flex w-100 align-items-center">
            <div class="col-2 text-center">
                <img src="<?= base_url . 'uploads/billareslarepublica.png' ?>" alt="" class="" style="width: 7em; height: 7em; object-fit:contain; object-position:center center">
            </div>
            <div class="col-8">
                <div style="line-height:1.2em">
                    <div class="text-center font-weight-bold h3 mb-0">
                        <?= $_settings->info('name') ?>
                    </div>
                    <div class="text-center font-weight-bold h4 mb-0">
                        Reporte General de Operaciones
                    </div>
                    <div class="text-center font-weight-bold mb-0">
                        Período: <?= date("d/m/Y", strtotime($fecha_inicio)) ?> al <?= date("d/m/Y", strtotime($fecha_fin)) ?>
                    </div>
                    <div class="text-center text-muted small">Generado el: <?= date("d/m/Y h:i A") ?></div>
                </div>
            </div>
        </div>
        <hr>
        <style>
            @media print {
                .summary-box { 
                    border: 1px solid #ddd !important; 
                    background-color: #f8fafc !important; 
                    color: black !important;
                    -webkit-print-color-adjust: exact;
                }
                .report-table { 
                    border-collapse: collapse !important; 
                    width: 100% !important; 
                    margin-bottom: 20px !important;
                }
                .report-table th { 
                    background-color: #0d5016 !important; 
                    color: white !important; 
                    border: 1px solid #06280a !important;
                    -webkit-print-color-adjust: exact;
                }
                .report-table td { 
                    border: 1px solid #ddd !important; 
                }
                .text-right { text-align: right !important; }
                .text-center { text-align: center !important; }
                .font-bold { font-weight: bold !important; }
                h3 { 
                    margin-top: 20px !important; 
                    border-bottom: 2px solid #0d5016 !important;
                    padding-bottom: 5px !important;
                    color: #0d5016 !important;
                }
                .badge { border: 1px solid #999 !important; padding: 2px 5px !important; }
                .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_paginate, .dataTables_wrapper .dataTables_info {
                    display: none !important;
                }
                .summary-box div { color: black !important; }
            }
        </style>
    </div>
</noscript>
<script>
    function print_r() {
        var h = $('head').clone()
        var el = $('#printout').clone()
        // el.find('#inventory-section').remove() // Ahora incluimos el inventario
        var ph = $($('noscript#print-header').html()).clone()
        h.find('title').text("Reporte General - Vista de Impresión")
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
            location.href = './?page=reports/general&' + $(this).serialize()
        })
        $('#print').click(function() {
            print_r()
        })
        $('#inventory-table').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Spanish.json"
            },
            paging: false,
            info: false,
            order: [[4, 'asc']]
        });
    })
</script>
