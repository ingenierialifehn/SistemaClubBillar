<?php
require_once('initialize.php');
require_once('classes/DBConnection.php');
$db = new DBConnection();
$conn = $db->conn;

// Desactivar chequeo de llaves foráneas y modo estricto temporalmente
$conn->query('SET FOREIGN_KEY_CHECKS = 0');
$conn->query("SET SQL_MODE = ''");
$conn->query('TRUNCATE TABLE `menu_list`');
$conn->query('TRUNCATE TABLE `category_list`');
$conn->query('SET FOREIGN_KEY_CHECKS = 1');

echo 'Tablas vaciadas correctamente.<br>';

// Insertar Categorías
$conn->query("INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `date_created`, `description`) VALUES ('11', 'Bebidas', '0', '1', NULL, 'Refrescos y Cervezas')");
$conn->query("INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `date_created`, `description`) VALUES ('12', 'Churros', '0', '1', NULL, 'Churros\r\n')");
$conn->query("INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `date_created`, `description`) VALUES ('13', 'Sopas Instantaneas', '0', '1', NULL, 'Sopas')");
$conn->query("INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `date_created`, `description`) VALUES ('14', 'Cigarros', '0', '1', NULL, 'Cigarros')");
$conn->query("INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `date_created`, `description`) VALUES ('15', 'asdfadsf', '1', '1', NULL, '3434')");
echo 'Categorías sincronizadas: 5<br>';

// Insertar Productos
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('16', NULL, 'Salva Vida', '', '25.00', '408', '0', '11', '1', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('17', NULL, 'Imperial', '', '25.00', '129', '0', '11', '2', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('18', NULL, 'BLUE MOON', '', '40.00', '8', '0', '11', '3', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('19', NULL, 'Ultra', '', '45.00', '223', '0', '11', '4', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('20', NULL, 'CHURRO', '', '10.00', '124', '0', '12', '5', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('21', NULL, 'Sopa ', '', '30.00', '110', '0', '13', '6', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('22', NULL, 'Belmont Rojo', '', '5.00', '268', '0', '14', '7', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('23', NULL, 'Belmont Verde', '', '5.00', '340', '0', '14', '8', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('24', NULL, 'ADRENALINA', 'adsfafd', '50.00', '164', '0', '11', '9', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('25', NULL, 'Marinero', 'afdasf', '25.00', '96', '0', '11', '10', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('26', NULL, 'Barena', '', '30.00', '212', '0', '11', '11', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('27', NULL, 'Coors Light', '', '30.00', '342', '0', '11', '12', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('28', NULL, 'Miller Lite', '', '30.00', '185', '0', '11', '13', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('29', NULL, 'Lipton', '', '30.00', '69', '0', '11', '14', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('30', NULL, 'REPUBLICA', '', '20.00', '0', '0', '11', '15', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('31', NULL, 'REFRESCOS', '', '30.00', '304', '0', '11', '16', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('32', NULL, 'HEINEKEN', '', '40.00', '57', '0', '11', '0', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('33', NULL, 'TEQUILA', '', '50.00', '19', '0', '11', '17', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('34', NULL, 'RON FLOR', '', '50.00', '19', '0', '11', '18', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('35', NULL, 'MILLER DRAFT', '', '45.00', '326', '0', '11', '19', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('36', NULL, 'DOBLE QLIC', '', '5.00', '80', '0', '14', '20', '1')");
$conn->query("INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES ('37', NULL, 'AGUA', '', '20.00', '11', '0', '11', '21', '1')");
echo 'Productos sincronizados: 22<br>';

echo '<strong>Sincronización completada con éxito.</strong>';
?>