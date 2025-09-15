<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "acceso-prohibido.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_ordenes = "SELECT * FROM orden where ord_estado!=0";
$ordenes = mysql_query($query_ordenes, $conexion_restaurant) or die(mysql_error());
$row_ordenes = mysql_fetch_assoc($ordenes);
$totalRows_ordenes = mysql_num_rows($ordenes);
if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "" && $totalRows_ordenes<=100)) { //&& $totalRows_ordenes<=100


  $sSQL1="TRUNCATE TABLE arqueodinero";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());

  $sSQL2="TRUNCATE TABLE documento";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());

 $sSQL3="TRUNCATE TABLE orden";
mysql_query($sSQL3, $conexion_restaurant) or die(mysql_error());

  $sSQL4="TRUNCATE TABLE ordenproducto";
mysql_query($sSQL4, $conexion_restaurant) or die(mysql_error());

   $sSQL5="TRUNCATE TABLE movimientodinero";
mysql_query($sSQL5, $conexion_restaurant) or die(mysql_error());

   $sSQL6="TRUNCATE TABLE movimientostock";
mysql_query($sSQL6, $conexion_restaurant) or die(mysql_error());

   $sSQL7="TRUNCATE TABLE ordenproductomenu";
mysql_query($sSQL7, $conexion_restaurant) or die(mysql_error());

   $sSQL8="TRUNCATE TABLE mensaje";
mysql_query($sSQL8, $conexion_restaurant) or die(mysql_error());

   $sSQL9="TRUNCATE TABLE adiciones";
mysql_query($sSQL9, $conexion_restaurant) or die(mysql_error());

 $sSQL10="TRUNCATE TABLE cupon";
mysql_query($sSQL10, $conexion_restaurant) or die(mysql_error());

 $sSQL11="TRUNCATE TABLE kdscocina";
mysql_query($sSQL11, $conexion_restaurant) or die(mysql_error());


   $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=NULL";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());

   $sSQLmes="DELETE FROM mesa WHERE cme_codigo=99 or cme_codigo=120";
mysql_query($sSQLmes, $conexion_restaurant) or die(mysql_error());
// Obtener el último ID existente
$result = mysql_query("SELECT MAX(cme_codigo) AS max_id FROM mesa", $conexion_restaurant);
$row = mysql_fetch_assoc($result);
$last_id = $row['max_id'];

// Si no hay registros, establecer el AUTO_INCREMENT en 1
$new_auto_increment = $last_id ? $last_id + 1 : 1;

// Resetear el AUTO_INCREMENT
mysql_query("ALTER TABLE mesa AUTO_INCREMENT = $new_auto_increment", $conexion_restaurant) or die(mysql_error());


// Eliminar todos los registros excepto el cliente con cli_codigo=1
$sSQLcli = "DELETE FROM cliente WHERE cli_codigo != 1";
mysql_query($sSQLcli, $conexion_restaurant) or die(mysql_error());

// Obtener el último ID existente (en este caso, será 1)
$result = mysql_query("SELECT MAX(cli_codigo) AS max_id FROM cliente", $conexion_restaurant);
$row = mysql_fetch_assoc($result);
$last_id = $row['max_id'];

// Si no hay registros, establecer el AUTO_INCREMENT en 1
$new_auto_increment = $last_id ? $last_id + 1 : 1;

// Resetear el AUTO_INCREMENT para que continúe desde el último ID
mysql_query("ALTER TABLE cliente AUTO_INCREMENT = $new_auto_increment", $conexion_restaurant) or die(mysql_error());


   $sSQLhora="UPDATE horarios_restaurante
SET hora_apertura = '08:00', hora_cierre = '23:00'";
mysql_query($sSQLhora, $conexion_restaurant) or die(mysql_error());

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());


// Eliminar todos los registros excepto los que tienen coc_codigo = 1 o coc_codigo = 2
$sSQLcoco = "DELETE FROM cocinas WHERE coc_codigo != 1 AND coc_codigo != 2";
mysql_query($sSQLcoco, $conexion_restaurant) or die(mysql_error());
// Obtener el último ID existente
$result = mysql_query("SELECT MAX(coc_codigo) AS max_id FROM cocinas", $conexion_restaurant);
$row = mysql_fetch_assoc($result);
$last_id = $row['max_id'];

// Si no hay registros, establecer el AUTO_INCREMENT en 1
$new_auto_increment = $last_id ? $last_id + 1 : 1;

// Resetear el AUTO_INCREMENT
mysql_query("ALTER TABLE cocinas AUTO_INCREMENT = $new_auto_increment", $conexion_restaurant) or die(mysql_error());


// Eliminar todos los registros excepto los que tienen rol_codigo = 1, 2, 3 o 4
$sSQLroles = "DELETE FROM rol WHERE rol_codigo NOT IN (1, 2, 3, 4)";
mysql_query($sSQLroles, $conexion_restaurant) or die(mysql_error());

// Obtener el último ID existente (máximo rol_codigo)
$result = mysql_query("SELECT MAX(rol_codigo) AS max_id FROM rol", $conexion_restaurant);
$row = mysql_fetch_assoc($result);
$last_id = $row['max_id'];

// Si no hay registros, establecer el AUTO_INCREMENT en 1
$new_auto_increment = $last_id ? $last_id + 1 : 1;

// Resetear el AUTO_INCREMENT
mysql_query("ALTER TABLE rol AUTO_INCREMENT = $new_auto_increment", $conexion_restaurant) or die(mysql_error());


  $deleteGoTo = "reset.php?confirm-ok";
  header(sprintf("Location: %s", $deleteGoTo));
}
else {
  $deleteGoTo = "reset.php?confirm-fail";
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