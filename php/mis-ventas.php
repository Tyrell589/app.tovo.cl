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

date_default_timezone_set("America/Lima");
$desde="";
$hasta="";
$fechaorden="";
$hoydia = "";
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );

if(isset($_POST["ord_fecha"])){
    
    $desde = $_POST['desde'];
$hasta = $_POST['hasta'];

}


//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
  $desde = $hasta;
}

if(isset($hasta)==false){
  $hasta = $desde;
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas = "SELECT * FROM orden WHERE ord_fecha>='".$hoydia."'  or  orden.usu_codigo = ".$_SESSION["MM_IdUsuario"]."  and ord_fecha BETWEEN '$desde' AND '$hasta' ORDER BY orden.ord_fecha DESC";
$datosventas = mysql_query($query_datosventas, $conexion_restaurant) or die(mysql_error());
$row_datosventas = mysql_fetch_assoc($datosventas);
$totalRows_datosventas = mysql_num_rows($datosventas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas2 = "SELECT * FROM orden where ord_fecha>='".$hoydia."'  or   orden.usu_codigo = ".$_SESSION["MM_IdUsuario"]."  and ord_fecha BETWEEN '$desde' AND '$hasta'  ORDER BY orden.ord_fecha ASC";
$datosventas2 = mysql_query($query_datosventas2, $conexion_restaurant) or die(mysql_error());
$row_datosventas2 = mysql_fetch_assoc($datosventas2);
$totalRows_datosventas2 = mysql_num_rows($datosventas2);
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);

$query_datosestadomesas = "SELECT * FROM mesa";
$datosestadomesas = mysql_query($query_datosestadomesas, $conexion_restaurant) or die(mysql_error());
$row_datosestadomesas = mysql_fetch_assoc($datosestadomesas);
$totalRows_datosestadomesas = mysql_num_rows($datosestadomesas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasper = "SELECT sum(ord_personas) as suma from orden where flg_del=1 and ord_fecha>='".$hoydia."'  or  orden.usu_codigo = ".$_SESSION["MM_IdUsuario"]."  and ord_fecha BETWEEN '$desde' AND '$hasta' and flg_del=1 and ord_estado=1 and flg_del=1";
$datosventasper = mysql_query($query_datosventasper, $conexion_restaurant) or die(mysql_error());
$row_datosventasper = mysql_fetch_assoc($datosventasper);
$totalRows_datosventasper = mysql_num_rows($datosventasper);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasper = "SELECT sum(ord_personas) as suma from orden where flg_del=1 and ord_fecha>='".$hoydia."'  or  orden.usu_codigo = ".$_SESSION["MM_IdUsuario"]."  and ord_fecha BETWEEN '$desde' AND '$hasta' and flg_del=1 and ord_estado=1 and flg_del=1";
$datosventasper = mysql_query($query_datosventasper, $conexion_restaurant) or die(mysql_error());
$row_datosventasper = mysql_fetch_assoc($datosventasper);
$totalRows_datosventasper = mysql_num_rows($datosventasper);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotal = "SELECT sum(ord_total) as suma1 from orden where flg_del=1 and ord_fecha>='".$hoydia."'  or  orden.usu_codigo = ".$_SESSION["MM_IdUsuario"]."  and ord_fecha BETWEEN '$desde' AND '$hasta' and flg_del=1 and ord_estado=1 and flg_del=1";
$datosventastotal = mysql_query($query_datosventastotal, $conexion_restaurant) or die(mysql_error());
$row_datosventastotal = mysql_fetch_assoc($datosventastotal);
$totalRows_datosventastotal = mysql_num_rows($datosventastotal);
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
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
</script>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope  active   "><a ui-sref="stock" href="#/stock"><span>Ventas</span></a></li></ul></div></div>
  
  
  
  <div id="body">
  
  <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)
date_default_timezone_set("America/Lima");
                  // 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)
date_default_timezone_set("America/Lima");
                  // 17:16:18
$row_datosventas2=$row_datosventas2['ord_fecha'];

$newDate = date("d/m/y 00:00:00", strtotime($row_datosventas2));    
$newDate2 = date("d/m/y 00:00:00", strtotime($hasta));      
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d 00:00"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );
 
?>

  <?php $row_ticketpromedio  =0; ?>
<?php 
if(($row_datosventasper!=0)) { 

$row_ticketpromedio  = @(($row_ticketpromedio + $row_datosventastotal['suma1'])/$row_datosventasper['suma']);


}
else{
//do something else if it is zero
} ?>
<?php if ($row_ticketpromedio['doc_codigo']!="") {  $row_ticketpromedio  = ($row_ticketpromedio + $row_datosventastotal['suma1'])/$row_datosventasper['suma']; } else{}?>
<main ert-infinite-scroll="" when-scrolled="addNextPageData()" class="ng-isolate-scope "><div class="content"><h1><span>Ventas</span><div ert-can="export_sales" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadSales()" filename="ventas.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1><div class="data-header"><div ert-can="list_sales" class="ng-isolate-scope  "><ert-select-date date-columns="dateColumns" ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-calendar"></div></div><div class="data-filter-controls"><!-- ngIf: dateColumns -->



<!-- end ngIf: dateColumns --><div class="data-filter-options"><div class="label-wrapper"><form  name="form1" id="form1" method="post"  action=""><label ng-show="type == &quot;r&quot;" class="ng-hide "><span>Desde:</span> <input  name="desde" id="bd-desde" value="<?php echo date("Y-m-d");?>" class="input ng-pristine  ng-untouched  ng-valid "  ng-change="refreshDate()" ng-model="model.t1" style="width:10rem"  type="date"></label>


<label ng-show="type == &quot;r&quot;" class="ng-hide "><span>Hasta:</span> <input name="hasta"  id="bd-hasta"   class="input ng-pristine  ng-untouched  ng-valid "  value="<?php echo date("Y-m-d", strtotime("$hoydia + 1 day"));?>" ng-change="refreshDate()" ng-model="model.t1" style="width:10rem" type="date"></label>
</div>

<button type="submit" name="ord_fecha"  id="ord_fecha" data-loading-text="Cargando..." class="button button-action" autocomplete="on" style="
    margin-bottom: 10px;
">
  Buscar
</button><!--  <button   onClick="'window.location.href='ventas.php'" data-loading-text="Cargando..." class="button button-action" autocomplete="on">
 Mostrar todos
</button> -->

</form>


</div></div></div></ert-select-date><ert-sales-filter ng-model="optionsFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><!--<div class="data-filter"><div class="data-filter-icon"><div class="icon icon-filter"></div></div><div class="data-filter-controls"><div class="data-filter-options"><label ng-class="{ active: model.ss }"><ert-select-filter items="saleStates" label="Estado de Venta" model="model.ss" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid " ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array) | orderBy:&quot;name&quot;"><option ng-show="model" value="" class="ng-binding    ng-hide " selected="selected">Estado de Venta</option><option label="Eliminada" value="number:4">Eliminada</option><option label="Cerrada" value="number:3">Cerrada</option><option label="En curso" value="number:2">En curso</option><option label="Pagando" value="number:5">Pagando</option><option label="Pendiente" value="number:1">Pendiente</option></select></ert-select-filter></label><label ng-class="{ active: model.st }"><ert-select-filter items="saleTypes" label="Tipo de Venta" model="model.st" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid " ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array) | orderBy:&quot;name&quot;"><option ng-show="model" value="" class="ng-binding    ng-hide " selected="selected">Tipo de Venta</option><option label="Local" value="number:1">Local</option><option label="Mostrador" value="number:4">Mostrador</option></select></ert-select-filter></label><label ng-class="{ active: model.w }"><ert-select-filter items="waiters" label="Camarero" model="model.w" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid " ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array) | orderBy:&quot;name&quot;"><option ng-show="model" value="" class="ng-binding    ng-hide " selected="selected">Camarero</option><option label="jesuss" value="number:13286">jesuss</option><option label="ttt" value="number:13179">ttt</option></select></ert-select-filter></label><label ng-class="{ active: model.g }"><ert-select-filter items="guests" label="Cliente" model="model.g" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid " ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array) | orderBy:&quot;name&quot;"><option ng-show="model" value="" class="ng-binding    ng-hide " selected="selected">Cliente</option><option label="Cliente Ejemplo" value="number:1">Cliente Ejemplo</option><option label="gggg" value="number:2">gggg</option><option label="Jesus" value="number:3">Jesus</option></select></ert-select-filter></label><label ng-class="{ active: model.pt }"><ert-select-filter items="paymentTypes" label="Medio de Pago" model="model.pt" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid " ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array) | orderBy:&quot;name&quot;"><option ng-show="model" value="" class="ng-binding    ng-hide " selected="selected">Medio de Pago</option><option label="Tarjeta" value="number:2">Tarjeta</option><option label="Efectivo" value="number:1">Efectivo</option><option label="Cta. Cte." value="number:3">Cta. Cte.</option></select></ert-select-filter></label></div></div></div>--></ert-sales-filter></div><div ert-can="view_sales_summary" class="ng-isolate-scope  "><ert-sales-summary date-filter="::dateFilter" options-filter="::optionsFilter" sales-summary="salesSummary" class="ng-isolate-scope "><div class="data-summary" ng-class="{ extended: extended }"><p><em><i ng-show="dateFilter.t1" class="">Desde:<ert-datetime date="dateFilter.t1" class="ng-binding  ng-isolate-scope "><?php echo $newDate; ?></ert-datetime></i> <i ng-show="dateFilter.t2" class="">Hasta:<ert-datetime date="dateFilter.t2" class="ng-binding  ng-isolate-scope "><?php echo $newDate2; ?></ert-datetime></i></em> <em class="ng-binding "><?php echo $totalRows_datosventas?> registros</em></p><p><span>Personas</span> <strong class="ng-binding "><?php echo $row_datosventasper['suma']; ?></strong></p><p><span>Ticket promedio</span> <strong class="ng-binding ">S/. <?php echo number_format($row_ticketpromedio, 2, ',', '.'); ?></strong></p><p><span>Total</span> <strong class="ng-binding ">S/. <?php echo number_format($row_datosventastotal['suma1'], 2, ',', '.'); ?> </strong></p><button disabled class="button-extend" ng-click="toggleExtension()"><span>Más info</span> <span class="icon icon-caret-down"></span></button></div></ert-sales-summary></div></div>

<ert-sales-table sales="sales" class="ng-isolate-scope "><div class="data-wrapper">
 
    <table class="data stated"><thead><tr><th>Hora Inicio</th>
      <th>Hora Cierre</th>
      <th>Estado</th>
      <th>Mesa</th>
      <th>Mozo</th>
      <th>Cliente</th>
      <th class="col-numeric">Total</th><th class="col-icon"></th></tr></thead>
      <tbody><!-- ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true --> 
     <?php do  { ?>
   <?php if ($totalRows_datosventas > 0) { // Show if recordset not empty ?>
      <tr onClick=" window.location.href='mis-ventas.php?recordID=<?php echo $row_datosventas['ord_codigo']; ?>'" class="<?php 
if ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
	 echo "status-canceled  canceled"; 
	else if ($row_datosventas['ord_estado']==2 )
	echo "status-payment_process"; 
	else if  ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
  echo "status-canceled canceled "; 
else if ($row_datosventas['ord_estado']==1 )
  echo "status-closed"; 
else if ($row_datosventas['ord_estado']==0 )
  echo "status-in_course"; 
	?> <?php


if($url=="http://$host/mis-ventas.php?recordID=".$row_datosventas['ord_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" ng-class="{ canceled: isSaleCanceled(sale) }" ng-repeat="sale in sales | object2Array | orderBy:&quot;createdAt&quot;:true" ui-sref-active="active" ui-sref="sales.show({ saleId: sale.id })" href="#/sales/64"><th>
  <ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope ">
  <?php echo $row_datosventas['ord_fecha']; ?></ert-datetime></th
><td><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope "><?php echo $row_datosventas['ord_fechacierre']; ?></ert-datetime></td>
        <td><span class="status-label ng-binding "><?php 

	if($row_datosventas['ord_estado']==0 )
	echo "En Curso"; 
	else if ($row_datosventas['ord_estado']==2 )
	echo "Pagando"; 
	else if ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
  echo "Eliminada"; 
else if ($row_datosventas['ord_estado']==1 )
  echo "cerrada"; 
	?> </span></td>
        <td class="ng-binding "><?php echo ObtenerNumeroMesa($row_datosventas['mes_codigo']); ?></td>
        <td class="ng-binding "><?php echo ObtenerNombreUsuario( $row_datosventas['usu_codigo']); ?></td>
        <td class="ng-binding "><?php if (isset($row_datosventas['cli_codigo']) ) { echo ObtenerNombresClient($row_datosventas['cli_codigo']); }else {}?></td>
        <td class="col-numeric"><strong class="ng-binding ">S/. <?php echo number_format($row_datosventas['ord_total'], 2, ',', '.'); ?></strong></td>
        <td class="col-icon"></td></tr><!-- end ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true -->  
		<?php }
else{
  
?> 

        <?php }?>
    <?php } while ($row_datosventas = mysql_fetch_assoc($datosventas)); ?>
        </tbody>
    </table>
  
</div></ert-sales-table></div></main>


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
  <div id="div-resultsstock"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("mis-ventas-detalle.php"); ?>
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
<?php
/*mysql_free_result($datosventas);*/

mysql_free_result($datosestadomesas);

/*mysql_free_result($datosventas);*/
?>
