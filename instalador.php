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
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE impresoras SET imp_nombre=%s, imp_estado=%s WHERE imp_codigo=%s and imp_codigo!=1 and imp_codigo!=2",
                       GetSQLValueString($_POST['imp_nombre'], "text"),
                       GetSQLValueString($_POST['imp_estado'], "int"),
                       GetSQLValueString($_POST['imp_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "impresoras.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listaimpresoras = "SELECT * FROM impresoras ORDER BY impresoras.imp_codigo ASC";
$listaimpresoras = mysql_query($query_listaimpresoras, $conexion_restaurant) or die(mysql_error());
$row_listaimpresoras = mysql_fetch_assoc($listaimpresoras);
$totalRows_listaimpresoras = mysql_num_rows($listaimpresoras);


?>
<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <!-- InstanceBeginEditable name="doctitle" -->
    <title>Restaurant</title>
    <!-- InstanceEndEditable -->
  <!-- Bootstrap -->
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="css/extra.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
<?php include("includes/findehead.php"); ?>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->
</head>
  <body>
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>




  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class="active"><a ui-sref="payments" href="configuracion.php"><span>Configuración general</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title">




  <div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Impresoras</span> 

</h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content">





<ert-extension-check class="ng-isolate-scope">

<div class="data-wrapper">


    <div class="settings-wrapper"><div class="settings-box"><h5>Instalación de impresoras</h5><p>Para poder hacer uso de las impresoras es necesario tener instalado el <strong>Plugin de Tovo</strong> para su Sistema Operativo.</p><p>Por ahora solo <strong>Chrome</strong> y <strong>Firefox</strong> son soportados para poder imprimir, pero se puede usar cualquier navegador en computadoras que no tengan impresoras conectadas en donde se quiera imprimir.</p><p>Instala el Plugin y luego refresca la página con F5.</p><p>No está de más mencionar que la versión para 32 bits funciona en arquitecturas de 32 y 64 bits; pero la versión de 64 bits solo funciona en arquitecturas de 64 bits</p>


<p>Si ya lo descargaste una vez, guardalo en un lugar seguro y cada ve que entres a este módulo vuelve a ejecutarlo.</p>



<p>Asegurate que los nombres del archivo ejecutado sean los nombres correctos <strong>plugin_64_bits</strong> o <strong>plugin_32_bits</strong></p>

<p>A continuación se brindan los enlaces para descargar e instalar el componente.</p>


<p>Opcional: Manual para ejecutar el plugin al inicio de Windows. <a ui-sref="admin.printers" href="manual.php">Click aquí.</a></p>
      <ul class="list items">


      <li><div class="item"><strong>Plugin  64 Bits</strong><span class="item-label"></span></button> </span><span ng-hide="extensionEnabled" class=""><a href="plugin/plugin_64_bits.exe" target="_blank"><button class="button button-action" ng-click="checkExtensionInstalation()">Instalar Extensión</button></a></span></div></li>

<li><div class="item"><strong>Plugin  32 Bits</strong><span class="item-label"></span> </button> </span><span ng-hide="extensionEnabled" class=""><a href="plugin/plugin_32_bits.exe" target="_blank"><button class="button button-action" ng-click="checkExtensionInstalation()">Instalar Extensión</button></a></span></div></li>






    </ul><!-- ngIf: needInstall && extensionEnabled && nativeAppEnabled --></div></div></div></ert-extension-check>









</div></div></main>



  <div id="div-resultimpresoras"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Lea con atención</span></p></div></ert-select-item-clarification></aside></div></div>

  
  <?php include("includes/prepie.php"); ?>
<?php
mysql_free_result($listaimpresoras);
?>
   <script src="js/jquery.js"></script>
<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="js/myjava.js"></script>
    <script src="js/Impresora.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>