<?php
require_once('../../config.php');
if(isset($_GET['id']) && $_GET['id'] > 0){
    $qry = $conn->query("SELECT * from `supplier_list` where id = '{$_GET['id']}' ");
    if($qry->num_rows > 0){
        foreach($qry->fetch_assoc() as $k => $v){
            $$k=$v;
        }
    }
}
?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="text-gray-600 text-sm font-semibold">Nombre del Proveedor</div>
            <div class="text-xl font-bold text-gray-800"><?php echo isset($name) ? $name : '' ?></div>
        </div>
        <div class="col-md-6 text-right">
            <div class="text-gray-600 text-sm font-semibold">Estado</div>
            <div>
                <?php if($status == 1): ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        Activo
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                        Inactivo
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="bg-gray-50 rounded-xl p-4 mb-4 border border-gray-100">
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="text-gray-500 text-xs uppercase tracking-wide font-semibold mb-1">Persona de Contacto</div>
                <div class="text-gray-900 font-medium"><?php echo isset($contact_person) ? $contact_person : 'N/A' ?></div>
            </div>
            <div class="col-md-6">
                <div class="text-gray-500 text-xs uppercase tracking-wide font-semibold mb-1">Número de Contacto</div>
                <div class="text-gray-900 font-medium"><?php echo isset($contact) ? $contact : 'N/A' ?></div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="text-gray-500 text-xs uppercase tracking-wide font-semibold mb-1">Dirección</div>
                <div class="text-gray-900"><?php echo isset($address) ? $address : 'N/A' ?></div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer bg-white px-0 pb-0 pt-2 border-t border-gray-100 sm:flex sm:flex-row-reverse">
    <button type="button" class="w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" data-dismiss="modal">
        Cerrar
    </button>
</div>
