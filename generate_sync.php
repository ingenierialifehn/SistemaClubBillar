<?php
require_once('initialize.php');
require_once('classes/DBConnection.php');

$db = new DBConnection();
$conn = $db->conn;

$categories = $conn->query("SELECT * FROM category_list")->fetch_all(MYSQLI_ASSOC);
$products = $conn->query("SELECT * FROM menu_list")->fetch_all(MYSQLI_ASSOC);

$script = "<?php\n";
$script .= "require_once('initialize.php');\n";
$script .= "require_once('classes/DBConnection.php');\n";
$script .= "\$db = new DBConnection();\n";
$script .= "\$conn = \$db->conn;\n\n";

$script .= "// Desactivar chequeo de llaves foráneas y modo estricto temporalmente\n";
$script .= "\$conn->query('SET FOREIGN_KEY_CHECKS = 0');\n";
$script .= "\$conn->query(\"SET SQL_MODE = ''\");\n";
$script .= "\$conn->query('TRUNCATE TABLE `menu_list`');\n";
$script .= "\$conn->query('TRUNCATE TABLE `category_list`');\n";
$script .= "\$conn->query('SET FOREIGN_KEY_CHECKS = 1');\n\n";

$script .= "echo 'Tablas vaciadas correctamente.<br>';\n\n";

$script .= "// Insertar Categorías\n";
foreach ($categories as $cat) {
    $cols = implode('`, `', array_keys($cat));
    $vals = implode("', '", array_map(function($v) use ($conn) { 
        if ($v === null) return null;
        return $conn->real_escape_string($v); 
    }, array_values($cat)));
    
    // Tratamiento especial para nulos en SQL
    $vals_sql = array_map(function($v) use ($conn) {
        if ($v === null) return "NULL";
        return "'" . $conn->real_escape_string($v) . "'";
    }, array_values($cat));
    $vals_string = implode(", ", $vals_sql);

    $script .= "\$conn->query(\"INSERT INTO `category_list` (`$cols`) VALUES ($vals_string)\");\n";
}
$script .= "echo 'Categorías sincronizadas: " . count($categories) . "<br>';\n\n";

$script .= "// Insertar Productos\n";
foreach ($products as $prod) {
    $cols = implode('`, `', array_keys($prod));
    $vals_sql = array_map(function($v) use ($conn) {
        if ($v === null) return "NULL";
        return "'" . $conn->real_escape_string($v) . "'";
    }, array_values($prod));
    $vals_string = implode(", ", $vals_sql);

    $script .= "\$conn->query(\"INSERT INTO `menu_list` (`$cols`) VALUES ($vals_string)\");\n";
}
$script .= "echo 'Productos sincronizados: " . count($products) . "<br>';\n\n";
$script .= "echo '<strong>Sincronización completada con éxito.</strong>';\n";
$script .= "?>";

file_put_contents('sync_categories_products.php', $script);
echo "Script 'sync_categories_products.php' regenerado con éxito.";
?>
