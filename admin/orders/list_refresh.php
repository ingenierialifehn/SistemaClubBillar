<?php
$config_path = realpath(__DIR__ . '/../../config.php');
if ($config_path) {
    require_once($config_path);
} else {
    // Si no está en ../../ (vía AJAX), buscamos la ruta absoluta desde el root del proyecto
    require_once(dirname(__DIR__, 2) . '/config.php');
}

$uwhere = "";
$date_from = isset($_GET['date_from']) ? $_GET['date_from'] : date("Y-m-d");
$date_to = isset($_GET['date_to']) ? $_GET['date_to'] : date("Y-m-d");
$see_all = isset($_GET['all']) ? true : false;

if (!$see_all) {
    $uwhere = " WHERE date(date_created) BETWEEN '{$date_from}' AND '{$date_to}' ";
}

if ($_settings->userdata('type') != '1') {
    $uwhere .= (empty($uwhere) ? " WHERE " : " AND ") . " user_id = '{$_settings->userdata('id')}' ";
}

$i = 1;
$qry = $conn->query("SELECT * FROM `order_list` {$uwhere} order by abs(unix_timestamp(date_created)) desc ");
if($qry && $qry->num_rows > 0):
    while ($row = $qry->fetch_assoc()) :
?>
    <tr>
        <td class="text-center font-semibold text-gray-600"><?php echo $i++; ?></td>
        <td>
            <div class="flex items-center space-x-2">
                <i class="fas fa-calendar text-billiard-green"></i>
                <span class="text-gray-700">
                    <?php 
                        $months = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
                        $date = strtotime($row['date_created']);
                        echo date("d", $date) . " de " . $months[date("n", $date)-1] . " del " . date("Y", $date) . " " . date("h:i A", $date);
                    ?>
                </span>
            </div>
        </td>
        <td>
            <div class="flex items-center space-x-2">
                <i class="fas fa-receipt text-blue-500"></i>
                <span class="font-mono text-gray-800 font-semibold"><?= $row['code'] ?></span>
            </div>
        </td>
        <td>
            <div class="flex items-center space-x-2">
                <i class="fas fa-user text-purple-500"></i>
                <span class="text-gray-800 font-medium"><?= $row['cliente'] ?></span>
            </div>
        </td>
        <td class="text-right">
            <div class="flex items-center justify-end space-x-2">
                <i class="fas fa-money-bill-wave text-green-500"></i>
                <span class="text-lg font-bold text-billiard-green">L. <?= number_format($row['total_amount'], 2) ?></span>
            </div>
        </td>
        <td class="text-center">
            <?php
            switch ($row['status']) {
                case 0:
                    echo '<span class="status-badge status-open"><i class="fas fa-clock mr-2"></i>Cuenta Abierta</span>';
                    break;
                case 1:
                    echo '<span class="status-badge status-paid"><i class="fas fa-check-circle mr-2"></i>Pagado</span>';
                    break;
                default:
                    echo '<span class="status-badge status-na"><i class="fas fa-question-circle mr-2"></i>N/A</span>';
                    break;
            }
            ?>
        </td>
        <td class="text-center">
            <div class="flex items-center justify-center space-x-1">
                <?php if($row['status'] == 0 || $_settings->userdata('type') == 1): ?>
                    <button class="action-btn pay pagar_receipt" 
                            data-id="<?php echo $row['id'] ?>" 
                            title="Editar/Pagar">
                        <i class="fas fa-credit-card"></i>
                    </button>
                <?php endif; ?>
                <button class="action-btn view view_receipt" 
                        href="javascript:void(0)" 
                        data-id="<?php echo $row['id'] ?>" 
                        title="Imprimir Recibo">
                    <i class="fas fa-receipt"></i>
                </button>
                <?php if($_settings->userdata('type') == 1): ?>
                    <button class="action-btn delete delete_data" 
                            href="javascript:void(0)" 
                            data-id="<?php echo $row['id'] ?>" 
                            title="Eliminar Factura">
                        <i class="fas fa-trash"></i>
                    </button>
                <?php endif; ?>
            </div>
        </td>
    </tr>
<?php 
    endwhile; 
else:
?>
    <tr>
        <td colspan="7" class="text-center text-gray-500 py-4">No hay facturas registradas.</td>
    </tr>
<?php endif; ?>
