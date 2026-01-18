<?php
require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT p.*, s.name as supplier_name FROM purchase_list p LEFT JOIN supplier_list s ON p.supplier_id = s.id where p.id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
    // Fallback if supplier_id is 0 but supplier text is saved (old records or manual entry)
    if(empty($supplier_name) && isset($supplier)){
        $supplier_name = $supplier;
    }
}
?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="text-gray-600 text-sm font-semibold">Código de Factura</div>
            <div class="text-lg font-bold text-gray-800"><?php echo isset($code) ? $code : '' ?></div>
        </div>
        <div class="col-md-6 text-right">
            <div class="text-gray-600 text-sm font-semibold">Fecha</div>
            <div class="text-gray-800"><?php echo isset($date_created) ? date("d/m/Y H:i", strtotime($date_created)) : '' ?></div>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-gray-600 text-sm font-semibold">Proveedor</div>
            <div class="text-lg text-gray-800"><?php echo isset($supplier_name) ? $supplier_name : 'N/A' ?></div>
        </div>
    </div>

    <?php if(isset($remarks) && !empty($remarks)): ?>
    <div class="row mb-4">
        <div class="col-12">
            <div class="text-gray-600 text-sm font-semibold">Comentarios/Notas</div>
            <div class="p-3 bg-gray-50 rounded text-gray-700"><?php echo $remarks ?></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="table-responsive rounded-lg border border-gray-200">
        <table class="table table-hover table-striped mb-0">
            <colgroup>
                <col width="10%">
                <col width="30%">
                <col width="20%">
                <col width="20%">
                <col width="20%">
            </colgroup>
            <thead class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700">
                <tr class="text-left">
                    <th class="p-3">Cant.</th>
                    <th class="p-3">Producto</th>
                    <th class="p-3">Presentación</th>
                    <th class="p-3 text-right">Costo Unit.</th>
                    <th class="p-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $tp = 0;
                $items = $conn->query("SELECT pi.*, p.name as product FROM purchase_items pi INNER JOIN menu_list p ON pi.product_id = p.id where pi.purchase_id = '{$id}'");
                while($row = $items->fetch_assoc()):
                    $tp += ($row['cost'] * $row['quantity']);
                ?>
                <tr class="border-b border-gray-100">
                    <td class="p-3 align-middle text-center"><?php echo format_num($row['quantity']) ?></td>
                    <td class="p-3 align-middle">
                        <span class="font-medium text-gray-800"><?php echo $row['product'] ?></span>
                    </td>
                    <td class="p-3 align-middle text-sm text-gray-600">
                        <?php echo $row['unit'] ?> 
                        <?php if($row['conversion'] > 1): ?>
                            <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full ml-1">x<?php echo $row['conversion'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="p-3 align-middle text-right"><?php echo format_num($row['cost']) ?></td>
                    <td class="p-3 align-middle text-right font-semibold"><?php echo format_num($row['cost'] * $row['quantity']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="bg-gray-50">
                    <td colspan="4" class="p-3 text-right font-bold text-gray-700 uppercase">Total</td>
                    <td class="p-3 text-right font-bold text-xl text-green-600"><?php echo format_num($tp) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="modal-footer bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
    <button type="button" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" data-dismiss="modal">
        Cerrar
    </button>
</div>
