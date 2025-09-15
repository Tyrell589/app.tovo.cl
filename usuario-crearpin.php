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

$usu_pin = $_POST['usu_pin']; 

if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "" && $_GET['recordID']>0) ) {
  $deleteSQL = sprintf("UPDATE usuario SET  usuario.usu_pin='".$usu_pin."' WHERE usu_codigo=%s",
                       GetSQLValueString($_GET['recordID'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($deleteSQL, $conexion_restaurant) or die(mysql_error());

   $deleteGoTo = "usuario.php?recordID=".$_GET['recordID']."";
  header(sprintf("Location: %s", $deleteGoTo));
}
else {
  $deleteGoTo = "usuario.php?recordID=error";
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
Usted ha eliminado un plato
</body>
</html>