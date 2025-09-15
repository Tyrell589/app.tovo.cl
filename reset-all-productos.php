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
if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "" && $totalRows_ordenes<=0)) {


  $sSQL1="TRUNCATE TABLE ingrediente";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());

  $sSQL2="TRUNCATE TABLE categoriaingrediente";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());

   $sSQL6="TRUNCATE TABLE ingredienteproducto";
mysql_query($sSQL6, $conexion_restaurant) or die(mysql_error());

 $sSQL3="TRUNCATE TABLE plato";
mysql_query($sSQL3, $conexion_restaurant) or die(mysql_error());

  $sSQL4="TRUNCATE TABLE bebida";
mysql_query($sSQL4, $conexion_restaurant) or die(mysql_error());

   $sSQL5="TRUNCATE TABLE categoriaplato";
mysql_query($sSQL5, $conexion_restaurant) or die(mysql_error());

   $sSQL6="TRUNCATE TABLE categoriabebida";
mysql_query($sSQL6, $conexion_restaurant) or die(mysql_error());

   $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=NULL";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());

  $deleteGoTo = "reset.php?confirm-ok-products";
  header(sprintf("Location: %s", $deleteGoTo));
}
else {
  $deleteGoTo = "reset.php?confirm-fail-products";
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