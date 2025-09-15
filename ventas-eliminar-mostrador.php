<?php require_once('Connections/conexion_restaurant.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}


                  // 17:16:18
$hoy = date("Y/m/d H:i:s");   

if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "")) {
  $deleteSQL = sprintf("UPDATE orden SET  ord_estado=1,ord_fechacierre='".$hoy."', ord_estadomostrador=4, flg_del=0 WHERE ord_mostrador=1 and ord_codigo=%s",
                       GetSQLValueString($_GET['recordID'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($deleteSQL, $conexion_restaurant) or die(mysql_error());

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden  = "SELECT * FROM orden  WHERE ord_codigo='".$_GET['recordID']."'";
$datosorden  = mysql_query($query_datosorden , $conexion_restaurant) or die(mysql_error());
$row_datosorden  = mysql_fetch_assoc($datosorden);
$totalRows_datosorden  = mysql_num_rows($datosorden );

 $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=0 WHERE mes_codigo='".$row_datosorden['mes_codigo']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());


  $deleteGoTo = "mostrador.php";

  header(sprintf("Location: %s", $deleteGoTo));
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>


</body>
</html>