<?php
require_once('../../config.php');

// Database configuration
$host = DB_SERVER;
// Check if host contains port
if (strpos($host, ':') !== false) {
    list($host, $port) = explode(':', $host);
} else {
    $port = 3306; // Default
}
$user = DB_USERNAME;
$pass = DB_PASSWORD;
$name = DB_NAME;

$conn = new mysqli($host, $user, $pass, $name, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->select_db($name);
$conn->query("SET NAMES 'utf8'");

$tables = array();
$result = $conn->query('SHOW TABLES');
while($row = $result->fetch_row()){
    $tables[] = $row[0];
}

$return = '';
foreach($tables as $table){
    $result = $conn->query('SELECT * FROM '.$table);
    $num_fields = $result->field_count;
    
    $return .= 'DROP TABLE IF EXISTS '.$table.';';
    $row2 = $conn->query('SHOW CREATE TABLE '.$table);
    $row2 = $row2->fetch_row();
    $return .= "\n\n".$row2[1].";\n\n";
    
    for ($i = 0; $i < $num_fields; $i++){
        while($row = $result->fetch_row()){
            $return.= 'INSERT INTO '.$table.' VALUES(';
            for($j=0; $j < $num_fields; $j++){
                $row[$j] = addslashes($row[$j]);
                if (isset($row[$j])) { $return.= '"'.$row[$j].'"' ; } else { $return.= '""'; }
                if ($j < ($num_fields-1)) { $return.= ','; }
            }
            $return.= ");\n";
        }
    }
    $return.="\n\n\n";
}

$filename = 'backup_'.date('Y-m-d_H-i-s').'.sql';

header('Content-Type: application/octet-stream');
header("Content-Transfer-Encoding: Binary"); 
header("Content-disposition: attachment; filename=\"".$filename."\""); 
echo $return; 
exit;
?>
