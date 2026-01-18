<?php 
require_once('../../config.php');
if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM purchase_list where id = '{$_GET['id']}'");
    if($qry->num_rows >0){
        foreach($qry->fetch_array() as $k => $v){
            $$k = $v;
        }
    }
}
?>
<style>
    /* Force hide the default modal footer because we have our own buttons */
    #uni_modal .modal-footer {
        display: none !important;
    }
    
    .pos-container {
        height: auto;
        display: flex;
        gap: 1rem;
        flex-direction: column;
    }
    .card { border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: none; }
    .table thead { background: #f3f4f6; color: #374151; }
    .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; }
    .btn-add { background: #10b981; color: white; border: none; }
    .btn-add:hover { background: #059669; }
    
    .select2-container--default .select2-selection--single {
        border-radius: 0.5rem;
        height: 38px;
        border: 1px solid #ced4da;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
</style>

<div class="container-fluid">
    <form action="" id="purchase-form">
        <input type="hidden" name="id" value="<?= isset($id) ? $id : '' ?>">
        <input type="hidden" name="total_amount" value="<?= isset($total_amount) ? $total_amount : 0 ?>">
        
        <div class="row">
            <!-- Details Column -->
            <div class="col-md-5">
                <div class="card p-4 mb-3 border">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Datos de Factura</h3>
                    
                    <div class="form-group mb-3">
                        <label for="code" class="font-semibold text-gray-600">Número de Factura / Recibo</label>
                        <input type="text" name="code" id="code" class="form-control rounded-lg" value="<?= isset($code) ? $code : '' ?>" required>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="supplier_id" class="font-semibold text-gray-600">Proveedor</label>
                        <select name="supplier_id" id="supplier_id" class="form-control select2 rounded-lg" required>
                            <option value="" disabled selected>Seleccione proveedor...</option>
                            <?php 
                            $suppliers = $conn->query("SELECT * FROM supplier_list WHERE status = 1 AND delete_flag = 0 ORDER BY name ASC");
                            while($row = $suppliers->fetch_assoc()):
                            ?>
                            <option value="<?= $row['id'] ?>" <?= isset($supplier_id) && $supplier_id == $row['id'] ? 'selected' : '' ?>><?= $row['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group mb-3">
                        <label for="remarks" class="font-semibold text-gray-600">Notas / Comentarios</label>
                        <textarea name="remarks" id="remarks" rows="3" class="form-control rounded-lg"><?= isset($remarks) ? $remarks : '' ?></textarea>
                    </div>
                </div>

                 <div class="d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-secondary rounded-lg mr-2" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-lg font-bold shadow-lg" style="background: linear-gradient(135deg, #db2777, #be185d);">
                        <i class="fa fa-save mr-2"></i> Guardar Compra
                    </button>
                </div>
            </div>
            
            <!-- Items Column -->
            <div class="col-md-7">
                <div class="card p-4 border h-100">
                    <h3 class="text-lg font-bold text-gray-700 mb-4 border-b pb-2">Productos</h3>
                    
                    <div class="row align-items-end mb-4 bg-gray-50 p-2 rounded-lg border border-gray-200 mx-0">
                        <div class="col-sm-8 mb-2">
                            <label class="font-semibold text-gray-600 text-sm">Producto</label>
                            <select id="product_sel" class="form-control select2 rounded-lg">
                                <option value="" disabled selected>Seleccione producto...</option>
                                <?php 
                                $products = $conn->query("SELECT * FROM menu_list WHERE status = 1 AND delete_flag = 0 ORDER BY name ASC");
                                while($row = $products->fetch_assoc()):
                                ?>
                                <option value="<?= $row['id'] ?>" data-name="<?= $row['name'] ?>"><?= $row['name'] ?> (Stock: <?= $row['stock'] ?>)</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-sm-4 mb-2">
                            <label class="font-semibold text-gray-600 text-sm">Acción</label>
                            <button type="button" class="btn btn-add w-100 rounded-lg font-bold" id="add_item">
                                <i class="fa fa-plus-circle"></i> Agregar
                            </button>
                        </div>
                        
                        <div class="col-sm-4 mb-2">
                            <label class="font-semibold text-gray-600 text-sm">Presentación</label>
                            <select id="unit_preset" class="form-control rounded-lg">
                                <option value="Unidad" data-conv="1" selected>Unidad (1)</option>
                                <option value="Sixpack" data-conv="6">Sixpack (6)</option>
                                <option value="Caja 12" data-conv="12">Caja x12</option>
                                <option value="Caja 18" data-conv="18">Caja x18</option>
                                <option value="Caja 24" data-conv="24">Caja x24</option>
                                <option value="Ristra" data-conv="12">Ristra (12)</option>
                                <option value="Paquetón (10x12)" data-conv="120">Paquetón (10x12)</option>
                                <option value="Paquetón (10x20)" data-conv="200">Paquetón (10x20)</option>
                                <option value="Otro" data-conv="1">Otro / Manual</option>
                            </select>
                        </div>
                        <div class="col-sm-2 mb-2">
                           <label class="font-semibold text-gray-600 text-sm">Conv.</label>
                           <input type="number" id="conversion_input" class="form-control rounded-lg" value="1" min="1" readonly>
                        </div>
                        
                        <div class="col-sm-3 mb-2">
                            <label class="font-semibold text-gray-600 text-sm">Cantidad</label>
                            <input type="number" id="qty_input" class="form-control rounded-lg" value="1" min="1">
                        </div>
                        <div class="col-sm-3 mb-2">
                            <label class="font-semibold text-gray-600 text-sm">Costo</label>
                            <input type="number" id="cost_input" class="form-control rounded-lg" value="0.00" step="any">
                        </div>
                    </div>
                    
                    <div class="table-responsive flex-grow-1" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-striped" id="item-list">
                            <thead>
                                <tr class="text-center">
                                    <th width="5%"></th>
                                    <th width="40%">Producto</th>
                                    <th width="15%">Unidad</th>
                                    <th width="10%">Cant.</th>
                                    <th width="15%">Costo</th>
                                    <th width="15%">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Javascript will populate this -->
                            </tbody>    
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right text-lg">Total Compra:</th>
                                    <th class="text-right text-lg text-pink-600 font-bold" id="gtotal">L. 0.00</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function calc_total(){
        var total = 0;
        $('#item-list tbody tr').each(function(){
            var qty = $(this).find('input[name="quantity[]"]').val();
            var cost = $(this).find('input[name="cost[]"]').val();
            var row_total = parseFloat(qty) * parseFloat(cost);
            $(this).find('.row-total').text(parseFloat(row_total).toLocaleString('en-US', {style:'decimal', minimumFractionDigits:2, maximumFractionDigits:2}));
            total += row_total;
        })
        $('#gtotal').text('L. ' + parseFloat(total).toLocaleString('en-US', {style:'decimal', minimumFractionDigits:2, maximumFractionDigits:2}));
        $('input[name="total_amount"]').val(total);
    }

    $(document).ready(function(){
        // Hide default modal footer if visible
        $('#uni_modal .modal-footer').hide();

        // Initialize Select2 with parent modal properly
        $('.select2').each(function(){
            $(this).select2({
                placeholder: "Seleccione una opción",
                width: '100%',
                dropdownParent: $('#uni_modal')
            });
        });
        
        $('#unit_preset').change(function(){
            var conv = $('option:selected', this).attr('data-conv');
            var val = $(this).val();
            $('#conversion_input').val(conv);
            if(val == 'Otro') {
                $('#conversion_input').removeAttr('readonly').focus();
            } else {
                $('#conversion_input').attr('readonly', true);
            }
        });

        $('#add_item').click(function(){
            var pid = $('#product_sel').val();
            var pname = $('#product_sel option:selected').text();
            var qty = $('#qty_input').val();
            var cost = $('#cost_input').val();
            var unit = $('#unit_preset').val();
            var conv = $('#conversion_input').val();
            
            if(!pid){
                alert_toast("Seleccione un producto primero", 'warning');
                return false;
            }
            if(qty <= 0){
                alert_toast("Cantidad inválida", 'warning');
                return false;
            }
            if(cost < 0){
                alert_toast("Costo inválido", 'warning');
                return false;
            }
            
            // Check if exists
            var tr = $('#item-list tbody tr[data-id="'+pid+'"]');
            if(tr.length > 0){
                var current_qty = tr.find('input[name="quantity[]"]').val();
                tr.find('input[name="quantity[]"]').val(parseFloat(current_qty) + parseFloat(qty));
                // Note: Updating unit/conversion for existing item is complex, for now assuming same item = same unit.
                // Or simply append a new row for different units of same product?
                // Given the logic, it's safer to just append new row if the unit type is different, but here we simply sum up quantities which might be wrong if units differ.
                // Simple fix: Check if unit matches. If not, add new row.
                
                var current_unit = tr.find('input[name="unit[]"]').val();
                if(current_unit == unit && tr.find('input[name="conversion[]"]').val() == conv){
                     tr.find('input[name="quantity[]"]').val(parseFloat(current_qty) + parseFloat(qty));
                     tr.find('input[name="cost[]"]').val(cost);
                } else {
                    // Different unit, add new row
                     create_row(pid, pname, qty, cost, unit, conv);
                }
                
            } else {
                create_row(pid, pname, qty, cost, unit, conv);
            }
            
            // Reset Detail inputs
            $('#product_sel').val('').trigger('change');
            $('#qty_input').val(1);
            $('#cost_input').val('0.00');
            // Reset unit
            $('#unit_preset').val('Unidad').trigger('change');
            
            calc_total();
        });
        
        function create_row(pid, pname, qty, cost, unit, conv){
            var tr = $('<tr data-id="'+pid+'">');
            tr.append('<td class="text-center align-middle"><button class="btn btn-sm btn-outline-danger btn-flat rem-item" type="button"><i class="fa fa-times"></i></button></td>');
            tr.append('<td class="align-middle">'+pname+'<input type="hidden" name="product_id[]" value="'+pid+'"><input type="hidden" name="unit[]" value="'+unit+'"><input type="hidden" name="conversion[]" value="'+conv+'"></td>');
            tr.append('<td class="align-middle">'+unit+' ('+conv+')</td>');
            tr.append('<td class="align-middle"><input type="number" name="quantity[]" class="form-control form-control-sm text-center" value="'+qty+'" required></td>');
            tr.append('<td class="align-middle"><input type="number" step="any" name="cost[]" class="form-control form-control-sm text-right" value="'+cost+'" required></td>');
            tr.append('<td class="text-right align-middle row-total font-weight-bold">0.00</td>');
            
            tr.find('.rem-item').click(function(){
                tr.remove();
                calc_total();
            });
            tr.find('input').on('change input', function(){
                calc_total();
            });
            
            $('#item-list tbody').append(tr);
        }

        $('#purchase-form').submit(function(e){
            e.preventDefault();
            if($('#item-list tbody tr').length <= 0){
                alert_toast("Agregue al menos un producto a la lista", 'warning');
                return false;
            }
            start_loader();
            $.ajax({
                url:_base_url_+"classes/Master.php?f=save_purchase",
                method:'POST',
                data:$(this).serialize(),
                dataType:'json',
                error:err=>{
                    console.log(err);
                    alert_toast("Ocurrió un error", 'error');
                    end_loader();
                },
                success:function(resp){
                    if(resp.status == 'success'){
                        alert_toast(resp.msg, 'success');
                        setTimeout(function(){
                            location.reload();
                        }, 1000);
                    }else{
                        alert_toast(resp.msg, 'error');
                        end_loader();
                    }
                }
            })
        });
    })
</script>
