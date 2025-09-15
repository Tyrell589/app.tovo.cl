<?php if (!isset($_SESSION)) {
  session_start();
}?>
<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$compat_path = dirname(__FILE__) . '/../includes/mysql_compat.php';
if (file_exists($compat_path)) {
 include($compat_path);
}
$hostname_conexion_restaurant = "localhost";
$database_conexion_restaurant = "tovocl_appu";
$username_conexion_restaurant = "root";
$password_conexion_restaurant = "";
$conexion_restaurant = mysql_pconnect($hostname_conexion_restaurant, $username_conexion_restaurant, $password_conexion_restaurant) or trigger_error(mysql_error(),E_USER_ERROR); 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoszonahoraria= "SELECT var_timezone FROM variable where var_codigo=1";
$datoszonahoraria = mysql_query($query_datoszonahoraria, $conexion_restaurant) or die(mysql_error());
$row_datoszonahoraria = mysql_fetch_assoc($datoszonahoraria);
$totalRows_datoszonahoraria = mysql_num_rows($datoszonahoraria);
   //Establecemos zona horaria por defecto
date_default_timezone_set("".$row_datoszonahoraria['var_timezone']."");
mysql_query("SET NAMES 'utf8mb4'");
mysql_query("SET CHARACTER SET 'utf8mb4'");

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