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

$desde=date("Y-m-d");
$fecha = date('Y-m-j');
$hasta = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$hasta = date ( 'Y-m-d' , $hasta );
$fechaorden="";
$hoydia = "";
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );

if(isset($_GET["f"])){
    
    $desde = $_GET['desde'];
$hasta = $_GET['hasta'];
}


if (isset($_REQUEST['desde'])) {
$_GET['desde']; 
} else {
$_GET['desde']= "";
}
if (isset($_REQUEST['hasta'])) {
$_GET['hasta']; 
} else {
$_GET['hasta']= "";
}

//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
  $desde = $hasta;
}

if(isset($hasta)==false){
  $hasta = $desde;
}






$currentPage = $_SERVER["PHP_SELF"];

//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
  $desde = $hasta;
}

if(isset($hasta)==false){
  $hasta = $desde;
}
$maxRows_datosmovimientos = 30;
$pageNum_datosmovimientos = 0;
if (isset($_GET['pageNum_datosmovimientos'])) {
  $pageNum_datosmovimientos = $_GET['pageNum_datosmovimientos'];
}
$startRow_datosmovimientos = $pageNum_datosmovimientos * $maxRows_datosmovimientos;

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmovimientos = "SELECT * FROM movimientostock WHERE   mos_fecha like '%$desde%' or mos_fecha BETWEEN '$desde' AND '$hasta' and mos_control=1 ORDER BY mos_fecha DESC";


$query_limit_datosmovimientos = sprintf("%s LIMIT %d, %d", $query_datosmovimientos, $startRow_datosmovimientos, $maxRows_datosmovimientos);
$datosmovimientos = mysql_query($query_limit_datosmovimientos, $conexion_restaurant) or die(mysql_error());
$row_datosmovimientos = mysql_fetch_assoc($datosmovimientos);

if (isset($_GET['totalRows_datosmovimientos'])) {
  $totalRows_datosmovimientos = $_GET['totalRows_datosmovimientos'];
} else {
  $all_datosmovimientos = mysql_query($query_datosmovimientos);
  $totalRows_datosmovimientos = mysql_num_rows($all_datosmovimientos);
}
$totalPages_datosmovimientos = ceil($totalRows_datosmovimientos/$maxRows_datosmovimientos)-1;

$queryString_datosmovimientos = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_datosmovimientos") == false && 
        stristr($param, "totalRows_datosmovimientos") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_datosmovimientos = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_datosmovimientos = sprintf("&totalRows_datosmovimientos=%d%s", $totalRows_datosmovimientos, $queryString_datosmovimientos);
?>
<?php


 if($_SESSION['MM_IdRol'] == "3" or $_SESSION['MM_IdRol'] == "4") 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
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
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope"><a ng-click="resetSearch()" ui-sref="products" href="productoslista.php"><span>Platos</span></a></li>
    <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="productoslistabebidas.php"><span>Bebidas</span></a></li>
        <li  class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="categorias.php"><span>Cat. de Productos</span></a></li>
<li ert-can="list_ingredients" ui-sref-active="active" class="ng-isolate-scope"><a ng-click="resetIngredientSearch()" ui-sref="ingredients" href="ingredientes.php"><span>Ingredientes</span></a></li>
<li ert-can="list_product_categories" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="ingredientCategories" href="categoriaingredientes.php"><span>Cat. de Ingredientes</span></a></li>
  <li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope "><a ui-sref="stock" href="control-stock.php"><span>Control de Stock</span></a></li><li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope active   "><a ui-sref="cashMovements" href="movimientos-stock.php"><span>Movimientos de Stock</span></a></li></ul></div></div>
  
  
  
  <div id="body">
  <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          


$newDate = date("d/m/y 00:00", strtotime($desde));    
$newDate2 = date("d/m/y 00:00", strtotime($hasta));      
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d 00:00"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00' , $nuevafecha );
 
$nuevafecha;                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<main ert-infinite-scroll="" when-scrolled="addNextPageData()" class="ng-isolate-scope "><div class="wrapper-title"><div class="content"><h1><span>Movimientos de Stock</span><div ert-can="export_stock_movements" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadStockMovements()" filename="movimientos_de_stock.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></div></div>

<div class="wrapper"><div class="content">
<div class="data-header"><div ert-can="list_sales" class="ng-isolate-scope  "><ert-select-date date-columns="dateColumns" ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-calendar"></div></div><div class="data-filter-controls"><!-- ngIf: dateColumns -->



<!-- end ngIf: dateColumns --><div class="data-filter-options"><div class="label-wrapper"><form  name="form1" id="form1" method="get"  action=""><label ng-show="type == &quot;r&quot;" class="ng-hide "><span>Desde:</span> <input  name="desde" id="bd-desde" value="<?php echo $desde;?>" class="input ng-pristine  ng-untouched  ng-valid "  ng-change="refreshDate()" ng-model="model.t1"  type="date"></label>


<label ng-show="type == &quot;r&quot;" class="ng-hide "><span>Hasta:</span> <input name="hasta"  id="bd-hasta"   class="input ng-pristine  ng-untouched  ng-valid "  value="<?php echo $hasta;?>" ng-change="refreshDate()" ng-model="model.t1"  type="date"></label>
</div>

<button type="submit" name="f"  id="f"  data-loading-text="Cargando..." class="button button-action" autocomplete="on" style="
    margin-bottom: 10px;    
">
  Consultar
</button><!--  <button   onClick="'window.location.href='ventas.php'" data-loading-text="Cargando..." class="button button-action" autocomplete="on">
 Mostrar todos
</button> -->

</form>



</div></div></div></ert-select-date><ert-sales-filter ng-model="optionsFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope ">

</ert-sales-filter></div>
<div class="data-summary" ng-class="{ extended: extended }"><p><ert-date-time-summary count="stockMovementsSummary.count" date-filter="dateFilter" class="ng-isolate-scope "><em><i ng-show="dateFilter.t1" class="">Del </i><i ng-show="dateFilter.t1" class=""><ert-date date="dateFilter.t1" class="ng-binding  ng-isolate-scope "> <?php echo $newDate; ?> </ert-date></i><i ng-show="dateFilter.t2" class="">al </i><i ng-show="dateFilter.t2" class=""><ert-date date="dateFilter.t2" class="ng-binding  ng-isolate-scope "> <?php echo $newDate2; ?> </ert-date></i></em><em class="ng-binding "><?php echo $totalRows_datosmovimientos;?> registros</em></ert-date-time-summary></p></div>


</div>





<ert-stock-movements-table stock-movements="stockMovements" class="ng-isolate-scope ">
<div class="data-wrapper">
<table class="data stated">
<thead><tr>
<th class="col-icon"></th>
<th>Evento</th>
<th>Producto</th>
<th>Stock Anterior</th>
<th>Stock Actual</th>
<th class="col-highlight">Diferencia</th>
<th>Fecha</th></tr></thead>

<tbody><!-- ngRepeat: stockMovement in stockMovements -->

  <?php if($row_datosmovimientos) { do { ?>

          <?php
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosmovimientos['mos_fecha'];

$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientes = "SELECT * FROM ingrediente WHERE ingrediente.ing_codigo='".$row_datosmovimientos['ing_codigo']."'";
$datosingredientes = mysql_query($query_datosingredientes, $conexion_restaurant) or die(mysql_error());
$row_datosingredientes = mysql_fetch_assoc($datosingredientes);
$totalRows_datosingredientes = mysql_num_rows($datosingredientes);

?>
<tr onClick="<?php if (isset($row_datosmovimientos['ord_codigo']) ) { echo "window.location.href='movimientos-stock.php?recordID=".$row_datosmovimientos['ord_codigo']."&desde=".$desde."&hasta=".$hasta."&f='";}else {echo "window.location.href='movimientos-stock.php?recordIDs=".$row_datosmovimientos['mos_codigo']."&desde=".$desde."&hasta=".$hasta."&f='";} ?>"  class="ng-scope <?php 
if ($row_datosmovimientos['mos_tipo']==1)
   echo "status-movement-down"; 
 else if ( $row_datosmovimientos['mos_diferencia']<0)
  echo "status-movement-down status-movement-manual"; 
  else if ($row_datosmovimientos['mos_tipo']==0)
  echo "status-movement-up"; 
  else if  ($row_datosmovimientos['mos_tipo']==2)
  echo "status-movement-up  status-movement-manual"; 
  ?> <?php


if($url=="http://$host/movimientos-stock.php?recordID=".$row_datosmovimientos['ord_codigo']."&desde=".$desde."&hasta=".$hasta."&f=" || $url=="http://$host/movimientos-stock.php?recordIDs=".$row_datosmovimientos['mos_codigo']."&desde=".$desde."&hasta=".$hasta."&f=")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" >
<th><span class="icon icon-status <?php 

  if($row_datosmovimientos['mos_tipo']==1 )
  echo "icon-direction-down"; 
else if ( $row_datosmovimientos['mos_diferencia']<0)
  echo "icon-direction-down"; 
  else if ($row_datosmovimientos['mos_tipo']==2 )
  echo "icon-direction-up"; 
  else if ($row_datosmovimientos['mos_tipo']==0)
  echo "icon-direction-up"; 

  ?>" ng-class="getIconDirectionClass(stockMovement)"></span></th>
<td><strong class="ng-binding "><?php 

  if($row_datosmovimientos['mos_tipo']==1 )
  echo "Adición Creada"; 
  else if ($row_datosmovimientos['mos_tipo']==2 )
  echo "Ajuste Manual"; 
  else if ($row_datosmovimientos['mos_tipo']==0)
  echo "Adición Cancelada"; ; 
  ?> </strong></td>
<td><p class="ng-binding "><?php if (isset($row_datosmovimientos['beb_codigo'])) {  echo ObtenerNombreBebida($row_datosmovimientos['beb_codigo']); } elseif (isset($row_datosmovimientos['pla_codigo'])) {  echo ObtenerNombreProducto($row_datosmovimientos['pla_codigo']); }elseif  (isset($row_datosmovimientos['ing_codigo'])) {echo ObtenerNombreIngrediente($row_datosmovimientos['ing_codigo']);}?></p></td>
<td><span class="ng-binding "><?php if (isset($row_datosmovimientos["ing_codigo"]) ) { ?>
<?php echo number_format($row_datosmovimientos['mos_stockanterior'], 3, ',', '.'); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo number_format($row_datosmovimientos['mos_stockanterior'], 3, ',', '.'); ?> unid.
 <?php }?></span></td>
<td><span class="ng-binding "><?php if (isset($row_datosmovimientos["ing_codigo"]) ) { ?>
<?php echo number_format($row_datosmovimientos['mos_stockactual'], 3, ',', '.'); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo number_format($row_datosmovimientos['mos_stockactual'], 3, ',', '.'); ?> unid.
 <?php }?></span></td>
<td class="col-highlight"><strong class="ng-binding "><?php if (isset($row_datosmovimientos["ing_codigo"]) ) { ?>
<?php echo number_format($row_datosmovimientos['mos_diferencia'], 3, ',', '.'); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo number_format($row_datosmovimientos['mos_diferencia'], 3, ',', '.'); ?> unid.
 <?php }?></strong></td>
<td><span class="ng-binding "><?php echo $newDatev; ?></span></td></tr>

    <?php } while ($row_datosmovimientos = mysql_fetch_assoc($datosmovimientos));

     } else {
?>  <div class="stats-wrapper" style="
    margin: 15px;
"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No se registraron movimientos de productos.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div></div>
   <?php }?> 

<!-- end ngRepeat: stockMovement in stockMovements -->


<!-- 
<tr ng-class="[getStatusMovementTypeClass(stockMovement), { &quot;status-movement-manual&quot;: stockMovementIsManual(stockMovement) }]" ng-repeat="stockMovement in stockMovements" ui-sref-active="active" ui-sref="stockMovements.show({ stockMovementId: stockMovement.id })" class="ng-scope    status-movement-up status-movement-manual   " href="#/stock_movements/110"><th><span class="icon icon-status icon-direction-up " ng-class="getIconDirectionClass(stockMovement)"></span></th><td><strong class="ng-binding ">Ajuste Manual</strong></td><td><p class="ng-binding ">Refresco</p></td><td><span class="ng-binding ">-20,00 unid.</span></td><td><span class="ng-binding ">30,00 unid.</span></td><td class="col-highlight"><strong class="ng-binding ">50,00 unid.</strong></td><td><span class="ng-binding ">mar. 22 mar. - 10:00 hs</span></td></tr><tr ng-class="[getStatusMovementTypeClass(stockMovement), { &quot;status-movement-manual&quot;: stockMovementIsManual(stockMovement) }]" ng-repeat="stockMovement in stockMovements" ui-sref-active="active" ui-sref="stockMovements.show({ stockMovementId: stockMovement.id })" class="ng-scope    status-movement-down   " href="#/stock_movements/109"><th><span class="icon icon-status icon-direction-down " ng-class="getIconDirectionClass(stockMovement)"></span></th><td><strong class="ng-binding ">Adición Creada</strong></td><td><p class="ng-binding ">Refresco</p></td><td><span class="ng-binding ">-19,00 unid.</span></td><td><span class="ng-binding ">-20,00 unid.</span></td><td class="col-highlight"><strong class="ng-binding ">-1,00 unid.</strong></td><td><span class="ng-binding ">mar. 22 mar. - 09:21 hs</span></td></tr> end ngRepeat: stockMovement in stockMovements <tr  ng-repeat="stockMovement in stockMovements" ui-sref-active="active" ui-sref="stockMovements.show({ stockMovementId: stockMovement.id })" class="ng-scope    status-movement-down   " href="#/stock_movements/108"><th><span class="icon icon-status icon-direction-down " ng-class="getIconDirectionClass(stockMovement)"></span></th><td><strong class="ng-binding ">Adición Creada</strong></td><td><p class="ng-binding ">Cerveza</p></td><td><span class="ng-binding ">23,00 unid.</span></td><td><span class="ng-binding ">22,00 unid.</span></td><td class="col-highlight"><strong class="ng-binding ">-1,00 unid.</strong></td><td><span class="ng-binding ">mar. 22 mar. - 09:21 hs</span></td></tr> -->



</tbody>

</table>


<nav>
  <ul class="pager">
    <li><?php if ($pageNum_datosmovimientos > 0) { // Show if not first page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, 0, $queryString_datosmovimientos); ?>">Primero</a>
        <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosmovimientos > 0) { // Show if not first page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, max(0, $pageNum_datosmovimientos - 1), $queryString_datosmovimientos); ?>">Anterior</a>
        <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosmovimientos < $totalPages_datosmovimientos) { // Show if not last page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, min($totalPages_datosmovimientos, $pageNum_datosmovimientos + 1), $queryString_datosmovimientos); ?>">Siguiente</a>
        <?php } // Show if not last page ?></li>
    <li><?php if ($pageNum_datosmovimientos < $totalPages_datosmovimientos) { // Show if not last page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, $totalPages_datosmovimientos, $queryString_datosmovimientos); ?>">&Uacute;ltimo</a>
        <?php } // Show if not last page ?></li>
  </ul>
</nav>



</div></ert-stock-movements-table></div></div></main>



<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>
<?php 
if (isset($_REQUEST['recordIDs'])) {
$_GET['recordIDs']; 
} else {
$_GET['recordIDs']= "";
}
?>

  <?php
 if ($_GET["recordID"]==""  && $_GET["recordIDs"]=="")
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
<?php include("ventas-detalle-stock.php"); ?>
  <?php
}
?>
<?php
 if ($_GET["recordIDs"]!="")
{
?>
  <?php include("ventas-detalle-stock-manuales.php"); ?>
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
