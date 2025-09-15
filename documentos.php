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

$currentPage = $_SERVER["PHP_SELF"];
$fechadocumento="";
if(isset($_POST["doc_fecha"])){
    $fechadocumento=$_POST["textfield"];
}
$maxRows_datosdocumentos = 100;
$pageNum_datosdocumentos = 0;
if (isset($_GET['pageNum_datosdocumentos'])) {
  $pageNum_datosdocumentos = $_GET['pageNum_datosdocumentos'];
}
$startRow_datosdocumentos = $pageNum_datosdocumentos * $maxRows_datosdocumentos;

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentos = "SELECT * FROM documento where documento.doc_fecha   like '%$fechadocumento%'  ORDER BY documento.doc_fecha DESC";
$query_limit_datosdocumentos = sprintf("%s LIMIT %d, %d", $query_datosdocumentos, $startRow_datosdocumentos, $maxRows_datosdocumentos);
$datosdocumentos = mysql_query($query_limit_datosdocumentos, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentos = mysql_fetch_assoc($datosdocumentos);

if (isset($_GET['totalRows_datosdocumentos'])) {
  $totalRows_datosdocumentos = $_GET['totalRows_datosdocumentos'];
} else {
  $all_datosdocumentos = mysql_query($query_datosdocumentos);
  $totalRows_datosdocumentos = mysql_num_rows($all_datosdocumentos);
}
$totalPages_datosdocumentos = ceil($totalRows_datosdocumentos/$maxRows_datosdocumentos)-1;

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentos2 = "SELECT * FROM documento where documento.doc_fecha   like '%$fechadocumento%'  ORDER BY documento.doc_fecha ASC";
$datosdocumentos2 = mysql_query($query_datosdocumentos2, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentos2 = mysql_fetch_assoc($datosdocumentos2);
$totalRows_datosdocumentos2 = mysql_num_rows($datosdocumentos2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentosb = "SELECT * FROM documento where documento.doc_tipodocumento=0 and documento.doc_fecha   like '%$fechadocumento%'  ORDER BY documento.doc_fecha ASC";
$datosdocumentosb = mysql_query($query_datosdocumentosb, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentosb = mysql_fetch_assoc($datosdocumentosb);
$totalRows_datosdocumentosb = mysql_num_rows($datosdocumentosb);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentosf = "SELECT * FROM documento where documento.doc_tipodocumento=1 and documento.doc_fecha   like '%$fechadocumento%'  ORDER BY documento.doc_fecha ASC";
$datosdocumentosf = mysql_query($query_datosdocumentosf, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentosf = mysql_fetch_assoc($datosdocumentosf);
$totalRows_datosdocumentosf = mysql_num_rows($datosdocumentosf);

$queryString_datosdocumentos = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_datosdocumentos") == false && 
        stristr($param, "totalRows_datosdocumentos") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_datosdocumentos = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_datosdocumentos = sprintf("&totalRows_datosdocumentos=%d%s", $totalRows_datosdocumentos, $queryString_datosdocumentos);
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
<html lang="es" ng-app="app" ng-class="$root.fontSize" class="ng-scope  s2 "><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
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
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>
  <div class="subtop ng-scope "></div>
  
    <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
				  
$row_datosdocumentos3=$row_datosdocumentos2['doc_fecha'];
$newDate = date("d/m/y 00:00:00", strtotime($row_datosdocumentos3));				  
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d 00:00"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hoydia ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );
 
$nuevafecha;                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>


  <div id="body" class="ng-scope "><!-- uiView: undefined --><ui-view name="modal" class="ng-scope "></ui-view><main><div class="wrapper-title"><div class="content"><h1><span>Reportes</span>
  </h1></div></div><div class="wrapper"><div class="sidebar"><ert-stats-sidebar class="ng-isolate-scope "><ul>
   <li ui-sref-active="active" class="active  "><a ui-sref="stats.products" href="documentos.php"><span>Documentos</span></a></li>
   <li ui-sref-active="active" class=""><a ui-sref="stats.products" href="productos.php"><span>Productos</span></a></li>
   <li ui-sref-active="active" class=""><a ui-sref="stats.products" href="estadistica-ventas.php"><span>Ventas</span></a></li>
    </ul></ert-stats-sidebar></div><div class="content"><!-- uiView: undefined --><ui-view class="ng-scope "><ert-stats-products product-stats="ProductStatsCtrl.productsStats" class="ng-scope  ng-isolate-scope "></ert-alert-dialog>
    <div class="data-header wide">
    <div ert-can="list_sales" class="ng-isolate-scope  "><ert-select-date date-columns="dateColumns" ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-linecons-calendar"></div></div><div class="data-filter-controls">
    <div class="data-filter-options"><div class="label-wrapper"> <form  name="form1" id="form1" method="post"  action=""><label ng-show="type == &quot;r&quot;" class="ng-hide "><span>Fecha:</span> <input name="textfield"  id="textfield" class="input ng-pristine  ng-untouched  ng-valid " ng-change="refreshDate()" ng-model="model.t1"  type="date"></label></div>


<ert-button   class="button-light ng-isolate-scope ">
     <button type="submit"name="doc_fecha"  id="doc_fecha" data-loading-text="Cargando..." class="button ng-isolate-scope " autocomplete="on">
  Buscar
</button> <button type="submit"name="f"  id="f" data-loading-text="Cargando..." class="button ng-isolate-scope "autocomplete="on">
 Mostrar todos
</button>
            </ert-button>
</form>



</div></div></div></ert-select-date><ert-sales-filter ng-model="optionsFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "></ert-sales-filter></div></div>
    
    
    
    
    <div class="stats-wrapper">
    
    
    
    
    
    <div class="stats-nav" style="
    border-bottom: none!important;
"><ert-stats-products-summary date-filter="dateFilter" options="options.stats" time-filter="timeFilter" class="ng-isolate-scope "><h3>Documentos</h3><p class="ng-binding "><?php echo $totalRows_datosdocumentosb ?> Boletas y <?php echo $totalRows_datosdocumentosf ?> Facturas entre el <?php echo $newDate; ?> y el <?php echo $nuevafecha; ?>.</p><!--
    <button class='button-icon button-simple' title='Mostrar este gráfico en Resumen'>
      <span class='icon icon-pin'></span>
    </button>
  --></ert-stats-products-summary></div>
  
  
  
  <ert-stats-products-options model="options.stats" on-change="loadData()" class="ng-isolate-scope "></ert-stats-products-options></div><div class="data-wrapper"><!-- ngIf: showStats() --><ert-stats-products-table ng-if="showStats()" ng-show="options.stats.g === ''" options="options" stats-values="statsValuesByGroup()" class="ng-scope  ng-isolate-scope ">
  
  <table class="data">
  <thead>
  <tr>
  <th class="col-stats-index">Tipo</th>
  <th>Cód.</th>
 <th>Fecha</th>
  <th class="col-highlight ng-binding  ng-isolate-scope  " ert-can="view_products_cost">Venta Nº</th>
  <th class="col-numeric ng-isolate-scope  " ert-can="view_products_cost">Serie</th>
  <th class="col-numeric ng-isolate-scope  " ert-can="view_products_cost">Numero</th>
   <th class="col-numeric ng-isolate-scope  " ert-can="view_products_cost">Tipo Pago</th>
  </tr></thead><tbody>
  <!-- ngRepeat: (productId, value) in valuesByProduct() -->
  <?php do { ?>
  <?php if ($row_datosdocumentos > 0) { // Show if recordset not empty ?>

            <?php 
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18

             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosdocumentos['doc_fecha'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

?>
    <tr  onClick=" window.location.href='documentos.php?recordID=<?php echo $row_datosdocumentos['doc_codigo']; ?>'" class="no-clickable ng-scope <?php


if($url=="http://$host/documentos.php?recordID=".$row_datosdocumentos['doc_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" ng-class="{ inactive: !product(productId).active }" ng-repeat="(productId, value) in valuesByProduct()">
      <td  class="col-stats-index clickable" ng-click="toggleVisibility(productId)"><div title="<?php 
  if ($row_datosdocumentos['doc_tipodocumento']==1 )
  echo "Factura"; 
  else 
  echo "Boleta"; 
  
  ?>"  data-toggle="tooltip"  data-placement="top" class="icon-stats-color stats-color-<?php 
	if ($row_datosdocumentos['doc_tipodocumento']==1 )
	echo "2"; 
	else 
	echo "1"; 
	
	?> " ng-class="{ hidden: isHidden(productId) }"></div><span class="ng-binding "><?php 
	if ($row_datosdocumentos['doc_tipodocumento']==1 )
	echo "F"; 
	else 
	echo "B"; 
	
	?></span></td>
      <th class="ng-binding "><?php echo $row_datosdocumentos['doc_codigo']; ?></th
   ><td><p class="ng-binding "><?php echo $newDatev; ?></p></td>
      
      <td class="col-highlight"><strong class="ng-binding " ><a title="Ver Venta Nº <?php echo $row_datosdocumentos['ord_codigo']; ?>"  data-toggle="tooltip"  data-placement="top"  href="ventas.php?recordID=<?php echo $row_datosdocumentos['ord_codigo']; ?>"><?php echo $row_datosdocumentos['ord_codigo']; ?></a></strong></td>
      <td class="col-numeric ng-binding  ng-isolate-scope  " ert-can="view_products_cost"><?php echo str_pad($row_datosdocumentos['doc_serie'], 3, "0", STR_PAD_LEFT) ;  ?></td>
      <td class="col-numeric ng-binding  ng-isolate-scope  " ert-can="view_products_cost"><?php echo str_pad($row_datosdocumentos['doc_numero'], 7, "0", STR_PAD_LEFT) ;  ?></td>
      <td class="col-numeric ng-binding  ng-isolate-scope  " ert-can="view_products_cost">
         <?php
if ($row_datosdocumentos['doc_tipopago']!=NULL && $row_datosdocumentos['doc_tipopago2']==NULL && $row_datosdocumentos['doc_tipopago3']==NULL && $row_datosdocumentos['doc_tipopago4']==NULL && $row_datosdocumentos['doc_tipopago5']==NULL && $row_datosdocumentos['doc_tipopago6']==NULL && $row_datosdocumentos['doc_tipopago7']==NULL && $row_datosdocumentos['doc_tipopago8']==NULL && $row_datosdocumentos['doc_tipopago9']==NULL && $row_datosdocumentos['doc_tipopago10']==NULL && $row_datosdocumentos['doc_tipopago11']==NULL && $row_datosdocumentos['doc_tipopago12']==NULL && $row_datosdocumentos['doc_tipopago13']==NULL && $row_datosdocumentos['doc_tipopago14']==NULL && $row_datosdocumentos['doc_tipopago15']==NULL )
{
?>
<?php echo ObtenerNombreMpago($row_datosdocumentos['doc_tipopago']); ?>

<?php }
else{
?>
<?php echo ObtenerNombreMpago($row_datosdocumentos['doc_tipopago']); echo  " y Otros M. Pagos."; ?>

<?php }?>  
 </td>
      <!--
          <td class='col-numeric'>
            <strong>
              {{ 17766 | ertCurrency }}
            </strong>
          </td>
          <td class='col-icon'>
            <button class='button-icon button-simple'>
              <span class='icon icon-minus'></span>
            </button>
          </td>
        --></tr>
        <?php }
else{
?> 
<div class="stats-wrapper" ><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>No hay registros de documentos.</span> <em>Espere que un usuario genere una venta.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
    <?php } while ($row_datosdocumentos = mysql_fetch_assoc($datosdocumentos)); ?>
  <!-- end ngRepeat: (productId, value) in valuesByProduct() --><!-- end ngRepeat: (productId, value) in valuesByProduct() --></tbody></table>
  <nav>
  <ul class="pager">
    <li><?php if ($pageNum_datosdocumentos > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_datosdocumentos=%d%s", $currentPage, 0, $queryString_datosdocumentos); ?>">Primero</a>
          <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosdocumentos > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_datosdocumentos=%d%s", $currentPage, max(0, $pageNum_datosdocumentos - 1), $queryString_datosdocumentos); ?>">Anterior</a>
          <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosdocumentos < $totalPages_datosdocumentos) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_datosdocumentos=%d%s", $currentPage, min($totalPages_datosdocumentos, $pageNum_datosdocumentos + 1), $queryString_datosdocumentos); ?>">Siguiente</a>
          <?php } // Show if not last page ?></li>
    <li><?php if ($pageNum_datosdocumentos < $totalPages_datosdocumentos) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_datosdocumentos=%d%s", $currentPage, $totalPages_datosdocumentos, $queryString_datosdocumentos); ?>">&Uacute;ltimo</a>
          <?php } // Show if not last page ?></li>
  </ul>
</nav>
  </ert-stats-products-table><!-- end ngIf: showStats() --><!-- ngIf: showStats() --><!-- end ngIf: showStats() --></div></ert-stats-products></ui-view></div></div></main></div>

  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosdocumentos);
?>
