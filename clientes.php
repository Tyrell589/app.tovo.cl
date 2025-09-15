<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";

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
    if (($strUsers == "") && true) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "login.php";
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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form2")) {
  $updateSQL = sprintf("UPDATE cliente SET  cli_ruc=%s,cli_nombre=%s, cli_direccion=%s, cli_numero=%s, cli_piso=%s,cli_barrio=%s, cli_comentario=%s, cli_email=%s, cli_telefono=%s, cli_estado=%s  WHERE cli_codigo=%s",
                                  GetSQLValueString($_POST['cli_ruc'], "text"),
                       GetSQLValueString($_POST['cli_nombre'], "text"),
                       GetSQLValueString($_POST['cli_direccion'], "text"),
                       GetSQLValueString($_POST['cli_numero'], "text"),
                       GetSQLValueString($_POST['cli_piso'], "text"),
                       GetSQLValueString($_POST['cli_barrio'], "text"),
                       GetSQLValueString($_POST['cli_comentario'], "text"),
                       GetSQLValueString($_POST['cli_email'], "text"),
                       GetSQLValueString($_POST['cli_telefono'], "text"),
                       GetSQLValueString($_POST['cli_estado'], "int"),
                       GetSQLValueString($_POST['cli_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "clientes.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}
$nombrecli="";
if(isset($_POST["cli_nombre"])){
    $nombrecli=$_POST["textfield"];
}
$currentPage = $_SERVER["PHP_SELF"];

$maxRows_datosclientes = 30;
$pageNum_datosclientes = 0;
if (isset($_GET['pageNum_datosclientes'])) {
  $pageNum_datosclientes = $_GET['pageNum_datosclientes'];
}
$startRow_datosclientes = $pageNum_datosclientes * $maxRows_datosclientes;

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosclientes = "SELECT * FROM cliente where cliente.cli_nombre   like '%$nombrecli%' and cliente.flg_del=1 ORDER BY cliente.cli_nombre ASC";
$query_limit_datosclientes = sprintf("%s LIMIT %d, %d", $query_datosclientes, $startRow_datosclientes, $maxRows_datosclientes);
$datosclientes = mysql_query($query_limit_datosclientes, $conexion_restaurant) or die(mysql_error());
$row_datosclientes = mysql_fetch_assoc($datosclientes);

if (isset($_GET['totalRows_datosclientes'])) {
  $totalRows_datosclientes = $_GET['totalRows_datosclientes'];
} else {
  $all_datosclientes = mysql_query($query_datosclientes);
  $totalRows_datosclientes = mysql_num_rows($all_datosclientes);
}
$totalPages_datosclientes = ceil($totalRows_datosclientes/$maxRows_datosclientes)-1;

$queryString_datosclientes = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_datosclientes") == false && 
        stristr($param, "totalRows_datosclientes") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_datosclientes = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_datosclientes = sprintf("&totalRows_datosclientes=%d%s", $totalRows_datosclientes, $queryString_datosclientes);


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
  
<script>
$(document).ready(function() {
    $('a[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro desea eliminar este cliente?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>

 <script>
$(document).ready(function() {
    $('a[data-confirmm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<ert-dialog caption="Eliminar Cliente" class="confirm ng-isolate-scope " ng-show="confirmDialog" on-accept="onAcceptConfirmDialog()" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong  class="ng-binding  ng-scope ">ELIMINAR CLIENTE</strong><button class="button-icon button-simple" data-dismiss="modal"></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="error ng-scope">El cliente tiene ventas asociadas.</p><p class="ng-scope">¿Deseas eliminarlo de todas formas?</p><p class="ng-scope">Las ventas quedarán sin cliente asignado.</p></div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>


  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class="active"><a ui-sref="payments" href="clientes.php"><span>Clientes</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope ">


 <h1><span>Clientes</span> <button class="button ng-isolate-scope "  <?php if (isset($_GET["recordID"]) ) { echo "disabled";}else {} ?> id="div-btnclientes" ><span class="icon icon-plus"></span> <span>Nuevo Cliente</span></button><div ert-can="export_guests" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadGuests()" filename="clientes.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></ert-guests-header></div></div>


 <div class="wrapper">
 
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope ">

<div class="data-header"><ert-products-filter focus="focus.onProductsFilter" model="search" ng-show="productCategory" class="ng-isolate-scope     ">
<div class="data-filter">
 <form  name="form1" id="form1" method="post"  action="">
<div class="data-filter-controls">
<div class="data-filter-search"><label ng-class="{ active: search }"><span class="icon icon-linecons-search"></span> 
<span>Filtrar por Cliente:</span> 
<input name="textfield"  id="textfield"  placeholder="Introduce el Nombre..." class="input   ng-valid  ng-isolate-scope  ng-touched   ng-dirty    ng-valid-parse " ert-focus="focus" ng-model="model" maxlength="8" type="text">


</label><button type="submit" name="cli_nombre"  id="cli_nombre" data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Buscar
</button></div></div></div></ert-products-filter></div></form>
  <div class="data-wrapper">


<?php 
if (isset($_REQUEST['ord_codigo'])) {
$ord_codigo = $_GET['ord_codigo']; 
} else {
$ord_codigo = "";
}
?>
<?php 
if (isset($_REQUEST['mes_codigo'])) {
$mes_codigo = $_GET['mes_codigo']; 
} else {
$mes_codigo = "";
}
?>

<table class="data stated">
<thead><tr>
<th>Nombre</th>
<th>e-mail</th>
<th>Telefono</th>
<th>Dirección</th>
<th></th>
<!--<th class="col-numeric">Total</th-->
</tr></thead
><tbody>
  <?php if($row_datosclientes) { do { ?>
    <tr class="<?php 
	if ($row_datosclientes['cli_estado']==1 )
	echo ""; 
	else 
	echo "inactive"; ?> <?php


if($url=="http://$host/clientes.php?recordID=".$row_datosclientes['cli_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='clientes.php?recordID=<?php echo $row_datosclientes['cli_codigo']; ?>'">
    <th><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope "><?php echo $row_datosclientes['cli_nombre']; ?></ert-datetime></th>
   
    <td class="ng-binding "><?php echo $row_datosclientes['cli_email']; ?></td>
    <td class="ng-binding "><?php echo $row_datosclientes['cli_telefono']; ?></td>
     
       <td class="ng-binding "><?php echo $row_datosclientes['cli_direccion']; ?></td>
        
       
 <td class="ng-binding "><div ert-can="update_guests" class="ng-isolate-scope   ">


<ert-icon-edit title="Agregar a la orden" class="ng-isolate-scope ">

<?php if ($ord_codigo != "")  { // Show if recordset not empty ?>   
<a class="button-icon button-simple ng-scope  ng-isolate-scope" href="agregar-cli-orden.php?recordID=<?php echo $ord_codigo; ?>&cli_codigo=<?php echo $row_datosclientes['cli_codigo']; ?>&mes_codigo=<?php echo $mes_codigo; ?>" ng-disabled="disabled"><span class="icon icon-delivery-sent" style="
    color: #7fba58;
"></span></a></ert-icon-edit>

<?php }
else{
?> 

        <?php }?>



</td>
    <!--<td class="col-numeric"><strong class="ng-binding ">$25,00</strong></td>--></tr>


    <?php } while ($row_datosclientes = mysql_fetch_assoc($datosclientes));
     } else {
?>  <div class="stats-wrapper" style="
    margin: 15px;
"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>No se encuentran registros de su consulta.</span> <em>Por favor ingrese nuevamente o agregue al cliente.</em></p><!-- end ngIf: !showStats() --></div></div>
   <?php }?>
</tbody>
</table> 

<nav>
  <ul class="pager">
    <li><?php if ($pageNum_datosclientes > 0) { // Show if not first page ?>
        <a href="<?php printf("%s?pageNum_datosclientes=%d%s", $currentPage, 0, $queryString_datosclientes); ?>">Primero</a>
        <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosclientes > 0) { // Show if not first page ?>
        <a href="<?php printf("%s?pageNum_datosclientes=%d%s", $currentPage, max(0, $pageNum_datosclientes - 1), $queryString_datosclientes); ?>">Anterior</a>
        <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosclientes < $totalPages_datosclientes) { // Show if not last page ?>
        <a href="<?php printf("%s?pageNum_datosclientes=%d%s", $currentPage, min($totalPages_datosclientes, $pageNum_datosclientes + 1), $queryString_datosclientes); ?>">Siguiente</a>
        <?php } // Show if not last page ?></li>
    <li><?php if ($pageNum_datosclientes < $totalPages_datosclientes) { // Show if not last page ?>
        <a href="<?php printf("%s?pageNum_datosclientes=%d%s", $currentPage, $totalPages_datosclientes, $queryString_datosclientes); ?>">&Uacute;ltimo</a>
        <?php } // Show if not last page ?></li>
  </ul>
</nav>


</div></ert-guests-table></div></div></main>
<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>

  <?php
 if ($_GET["recordID"]=="")
{
?>
  <div id="div-resultsclientes"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>

<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("clientes-editar.php"); ?>
  <?php
}
?>

  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>