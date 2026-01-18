<?php 
// Queries for Dashboard Data

// 1. Total Sales Today
$sales_today = $conn->query("SELECT coalesce(SUM(total_amount),0) FROM order_list WHERE date(date_created) = CURDATE()")->fetch_array()[0];

// 2. Active Tournaments
$active_tournaments = $conn->query("SELECT id FROM tournaments WHERE status = 0")->num_rows;

// 3. Occupied Tables (Mesas en uso)
$occupied_tables = 0;
$check_tables = $conn->query("SHOW TABLES LIKE 'reservas'");
if($check_tables->num_rows > 0){
    $occupied_tables = $conn->query("SELECT id FROM reservas WHERE estado = 'Iniciada'")->num_rows;
}


// 4. Products Low Stock
$low_stock = $conn->query("SELECT id FROM menu_list WHERE stock < 10 AND status = 1")->num_rows;


// --- Chart Data Preparation ---

// A. Sales Last 7 Days
$sales_labels = [];
$sales_data = [];
$qry = $conn->query("SELECT DATE(date_created) as day, SUM(total_amount) as total FROM order_list WHERE date_created >= DATE_SUB(NOW(), INTERVAL 7 DAY) GROUP BY DATE(date_created) ORDER BY day ASC");
while($row = $qry->fetch_assoc()){
    $sales_labels[] = date("d/m", strtotime($row['day']));
    $sales_data[] = $row['total'];
}

// B. Top 5 Best Selling Products
$prod_labels = [];
$prod_data = [];
$qry = $conn->query("SELECT m.name, SUM(oi.quantity) as sold FROM order_items oi JOIN menu_list m ON oi.menu_id = m.id GROUP BY oi.menu_id ORDER BY sold DESC LIMIT 5");
while($row = $qry->fetch_assoc()){
    $prod_labels[] = $row['name'];
    $prod_data[] = $row['sold'];
}

// C. Most Played Tables
$table_labels = [];
$table_data = [];
if($check_tables->num_rows > 0){
    $qry = $conn->query("SELECT m.numero_mesa, COUNT(r.id) as usage_count FROM reservas r JOIN mesas m ON r.mesa_id = m.id GROUP BY r.mesa_id ORDER BY usage_count DESC LIMIT 6");
    if($qry){
        while($row = $qry->fetch_assoc()){
            $table_labels[] = "Mesa " . $row['numero_mesa'];
            $table_data[] = $row['usage_count'];
        }
    }
}


// D. Tournament Status Breakdown
$tourn_active_count = $active_tournaments;
$tourn_finished_count = $conn->query("SELECT id FROM tournaments WHERE status != 0")->num_rows;

?>

<h1 class="text-dark"></h1>
<hr class="border-billiard-green">

<!-- Summary Cards -->
<div class="row">
    <!-- Sales Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-gradient-success">
            <div class="inner">
                <h3><?php echo format_num($sales_today, 2) ?></h3>
                <p>Ventas de Hoy</p>
            </div>
            <div class="icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <a href="<?php echo base_url ?>admin/?page=sales" class="small-box-footer">Ver Ventas <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- Tournaments Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-gradient-primary">
            <div class="inner">
                <h3><?php echo $active_tournaments ?></h3>
                <p>Torneos Activos</p>
            </div>
            <div class="icon">
                <i class="fas fa-trophy"></i>
            </div>
            <a href="<?php echo base_url ?>admin/?page=torneos" class="small-box-footer">Ver Torneos <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- Tables Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-gradient-info">
            <div class="inner">
                <h3><?php echo $occupied_tables ?></h3>
                <p>Mesas Ocupadas</p>
            </div>
            <div class="icon">
                <i class="fas fa-circle"></i> <!-- Representing a ball or table spot -->
            </div>
            <a href="<?php echo base_url ?>admin/?page=mesasbillar" class="small-box-footer">Ver Mesas <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <!-- Low Stock Card -->
    <div class="col-lg-3 col-6">
        <div class="small-box bg-gradient-danger">
            <div class="inner">
                <h3><?php echo $low_stock ?></h3>
                <p>Productos Stock Bajo</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <a href="<?php echo base_url ?>admin/?page=menus" class="small-box-footer">Ver Inventario <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="row">
    <div class="col-md-8">
        <div class="card card-success">
            <div class="card-header">
                <h3 class="card-title">Ventas (Últimos 7 Días)</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="card-body">
                <div class="chart">
                    <canvas id="salesChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Estado de Torneos</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="tournamentChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Top 5 Productos Vendidos</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="productsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Frecuencia de Uso de Mesas</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i></button>
                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="tablesChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        // --- Sales Chart (Line) ---
        var areaChartCanvas = $('#salesChart').get(0).getContext('2d')
        var areaChartData = {
            labels  : <?php echo json_encode($sales_labels) ?>,
            datasets: [
                {
                    label               : 'Ventas',
                    backgroundColor     : 'rgba(60,141,188,0.9)',
                    borderColor         : 'rgba(60,141,188,0.8)',
                    pointRadius          : false,
                    pointColor          : '#3b8bba',
                    pointStrokeColor    : 'rgba(60,141,188,1)',
                    pointHighlightFill  : '#fff',
                    pointHighlightStroke: 'rgba(60,141,188,1)',
                    data                : <?php echo json_encode($sales_data) ?>
                }
            ]
        }
        var areaChartOptions = {
            maintainAspectRatio : false,
            responsive : true,
            legend: {
                display: false
            },
            scales: {
                xAxes: [{
                    gridLines : {
                        display : false,
                    }
                }],
                yAxes: [{
                    gridLines : {
                        display : false,
                    }
                }]
            }
        }
        new Chart(areaChartCanvas, {
            type: 'line',
            data: areaChartData,
            options: areaChartOptions
        })

        // --- Tournament Chart (Donut) ---
        var donutChartCanvas = $('#tournamentChart').get(0).getContext('2d')
        var donutData        = {
            labels: [
                'Activos',
                'Finalizados',
            ],
            datasets: [
                {
                    data: [<?php echo $tourn_active_count ?>, <?php echo $tourn_finished_count ?>],
                    backgroundColor : ['#00c0ef', '#00a65a'],
                }
            ]
        }
        var donutOptions     = {
            maintainAspectRatio : false,
            responsive : true,
        }
        new Chart(donutChartCanvas, {
            type: 'doughnut',
            data: donutData,
            options: donutOptions
        })

        // --- Products Chart (Bar) ---
        var barChartCanvas = $('#productsChart').get(0).getContext('2d')
        var barChartData = {
            labels  : <?php echo json_encode($prod_labels) ?>,
            datasets: [
                {
                    label               : 'Cantidad Vendida',
                    backgroundColor     : '#f39c12',
                    borderColor         : '#e67e22',
                    pointRadius         : false,
                    pointColor          : '#f39c12',
                    pointStrokeColor    : '#c1c7d1',
                    pointHighlightFill  : '#fff',
                    pointHighlightStroke: 'rgba(220,220,220,1)',
                    data                : <?php echo json_encode($prod_data) ?>
                }
            ]
        }
        var barChartOptions = {
            responsive              : true,
            maintainAspectRatio     : false,
            datasetFill             : false,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
        new Chart(barChartCanvas, {
            type: 'bar',
            data: barChartData,
            options: barChartOptions
        })

        // --- Tables Chart (Bar Horizontal or Vertical) ---
        var tableChartCanvas = $('#tablesChart').get(0).getContext('2d')
        var tableChartData = {
            labels  : <?php echo json_encode($table_labels) ?>,
            datasets: [
                {
                    label               : 'Veces Usada',
                    backgroundColor     : '#17a2b8',
                    borderColor         : '#17a2b8',
                    data                : <?php echo json_encode($table_data) ?>
                }
            ]
        }
        new Chart(tableChartCanvas, {
            type: 'bar',
            data: tableChartData,
            options: {
                responsive: true, 
                maintainAspectRatio: false,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            stepSize: 1
                        }
                    }]
                }
            }
        })
    })
</script>