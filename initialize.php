<?php
$dev_data = array('id' => '-1', 'firstname' => 'Fernando', 'lastname' => 'Caceres', 'username' => 'nandohn2003', 'password' => '4b67deeb9aba04a5b54632ad19934f26', 'last_login' => '', 'date_updated' => '', 'date_added' => '');
if (!defined('base_url')) {
    // Detect protocol
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    
    // In Docker, the app usually runs at the root (/)
    // In XAMPP, it might run in a subdirectory like /aplicacionesjfcc/SistemaClubBillar/
    
    // Get the script path and directory
    $script_path = $_SERVER['SCRIPT_NAME'];
    $base_dir = str_replace('\\', '/', dirname($script_path));
    
    // If the path contains /admin, remove it to get the project root
    if (strpos($base_dir, '/admin') !== false) {
        $base_dir = preg_replace('/\/admin.*/', '', $base_dir);
    }
    
    // Clean up the base directory path
    $base_dir = rtrim($base_dir, '/') . '/';
    
    // Final Base URL
    define('base_url', $protocol . '://' . $host . $base_dir);
}
if (!defined('base_app')) define('base_app', str_replace('\\', '/', __DIR__) . '/');
// if(!defined('dev_data')) define('dev_data',$dev_data);
if (!defined('DB_SERVER')) define('DB_SERVER', getenv('DB_HOST') ?: "localhost:3308");
if (!defined('DB_USERNAME')) define('DB_USERNAME', getenv('DB_USER') ?: "root");
if (!defined('DB_PASSWORD')) define('DB_PASSWORD', getenv('DB_PASS') ?: "root");
if (!defined('DB_NAME')) define('DB_NAME', getenv('DB_NAME') ?: "billares_inventario");
