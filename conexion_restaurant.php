<?php if (!isset($_SESSION)) {
  session_start();
}?>
<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"


	$hostname_conexion_restaurant = 'localhost';
	$username_conexion_restaurant = 'cloudres_app14u';
	$password_conexion_restaurant = '22018924';
	$database_conexion_restaurant = 'cloudres_appv14';

	$conexion_restaurant = mysql_connect($hostname_conexion_restaurant, $username_conexion_restaurant, $password_conexion_restaurant) or die ('Ocurrio un error al conectarse al servidor mysql');
	mysql_select_db($database_conexion_restaurant);


?>
<?php 
if (is_file("includes/funciones.php")){
 include("includes/funciones.php");
}
else
 {
	 include("../includes/funciones.php");
	}
?>