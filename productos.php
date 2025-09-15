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
$varDato_datosturnosi = "0";
if (isset($_GET["turnos"])) {
  $varDato_datosturnosi = $_GET["turnos"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosturnosi = sprintf("SELECT * FROM turno WHERE turno.tur_codigo= %s", GetSQLValueString($varDato_datosturnosi, "int"));
$datosturnosi = mysql_query($query_datosturnosi, $conexion_restaurant) or die(mysql_error());
$row_datosturnosi = mysql_fetch_assoc($datosturnosi);
$totalRows_datosturnosi = mysql_num_rows($datosturnosi);




if ( isset($_GET['desde'] ) ){
 if (isset( $row_datosturnosi['tur_inicio'])) {  $inicio=$row_datosturnosi['tur_inicio']; }else {   $inicio='00:00:00';}
  if (isset( $row_datosturnosi['tur_fin'])) {   $fin=$row_datosturnosi['tur_fin']; }else {   $fin='23:59:00';}

} else {
$inicio = '00:00:00'; 
$fin = '23:59:59';


}


$desde=date("Y-m-d");
$turnos=0;
$categorias=0;
$fecha = date('Y-m-j');
$hasta = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$hasta = date ( 'Y-m-d' , $hasta );
$fechaorden="";
$hoydia = "";
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );

$inicios =  date ( 'H:i' , strtotime($inicio ));
$fins = date ( 'H:i' , strtotime($fin ));

if(isset($_GET["f"])){
    
    $desde = $_GET['desde'];
$hasta = $_GET['hasta'];
$producto = $_GET['producto'];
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
if (isset($_REQUEST['producto'])) {
$_GET['producto']; 
} else {
$_GET['producto']= "";
}
if ( isset($_GET['producto'] ) ){
   $producto = $_GET['producto'];
} else {
   $producto = '';
}
if (isset($_REQUEST['turnos'])) {
$_GET['turnos']; 
} else {
$_GET['turnos']= "";
}
if ( isset($_GET['turnos'] ) ){
   $turnos = $_GET['turnos'];
} else {
   $turnos = '';
}
if ( isset($_GET['categorias'] ) ){
   $categorias = $_GET['categorias'];
} else {
   $categorias = '';
}
if (isset($_REQUEST['inicio'])) {
$_GET['inicio']; 
} else {
$_GET['inicio']= "";
}
if (isset($_REQUEST['fin'])) {
$_GET['fin']; 
} else {
$_GET['fin']= "";
}
//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
  $desde = $hasta;
}

if(isset($hasta)==false){
  $hasta = $desde;
}
if(isset($inicio)==false){
  $inicio = $fin;
}

if(isset($fin)==false){
  $fin = $inicio;
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentos = "SELECT DISTINCT ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN plato ON ordenproducto.pla_codigo=plato.pla_codigo INNER JOIN categoriaplato ON plato.cat_codigo=categoriaplato.cat_codigo INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo where ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin'  and categoriaplato.cat_nombre  LIKE '%$categorias%'  and '$categorias'!='' and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and categoriaplato.cat_nombre LIKE '%$categorias%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 and categoriaplato.cat_nombre  LIKE '%$categorias%'  GROUP BY ordenproducto.beb_codigo,ordenproducto.pla_codigo 
union
SELECT DISTINCT ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN bebida ON ordenproducto.beb_codigo=bebida.beb_codigo INNER JOIN categoriabebida ON bebida.cbe_codigo=categoriabebida.cbe_codigo INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo where ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin'  and categoriabebida.cbe_nombre  LIKE '%$categorias%'  and '$categorias'!='' and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and categoriabebida.cbe_nombre LIKE '%$categorias%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 and categoriabebida.cbe_nombre  LIKE '%$categorias%'  GROUP BY ordenproducto.beb_codigo,ordenproducto.beb_codigo
ORDER BY suma DESC ";
$datosdocumentos = mysql_query($query_datosdocumentos, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentos = mysql_fetch_assoc($datosdocumentos);
$totalRows_datosdocumentos = mysql_num_rows($datosdocumentos);




//CONSULTA TURNOS

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaturnos = "SELECT * FROM turno ORDER BY turno.tur_nombre ASC";
$consultaturnos = mysql_query($query_consultaturnos, $conexion_restaurant) or die(mysql_error());
$row_consultaturnos = mysql_fetch_assoc($consultaturnos);
$totalRows_consultaturnos = mysql_num_rows($consultaturnos);



//MOSTRAR CATEGORIAS LIST
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos = "SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE  plato.pla_estado=1 GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC";
$datoscategoriaproductos = mysql_query($query_datoscategoriaproductos, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos);
$totalRows_datoscategoriaproductos = mysql_num_rows($datoscategoriaproductos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductosb = "SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE  bebida.beb_estado=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC";
$datoscategoriaproductosb = mysql_query($query_datoscategoriaproductosb, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb);
$totalRows_datoscategoriaproductosb = mysql_num_rows($datoscategoriaproductosb);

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
          


$newDate = date("d/m/Y", strtotime($desde));    
$newDate2 = date("d/m/Y", strtotime($hasta));      
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y' , $nuevafecha );
 
$nuevafecha;                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>


  <div id="body" class="ng-scope "><!-- uiView: undefined --><ui-view name="modal" class="ng-scope "></ui-view><main><div class="wrapper-title"><div class="content"><h1><span>Reportes</span><div ert-can="export_sales" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " href="javascript:reporteProductosmasvendidosPDF();" title="Exportar"><span class="icon icon-export"></span></a></div>
  </h1></div></div><div class="wrapper"><div class="sidebar"><ert-stats-sidebar class="ng-isolate-scope "><ul>
   <li ui-sref-active="active" class="  "><a ui-sref="stats.products" href="documentos.php"><span>Documentos</span></a></li>
   <li ui-sref-active="active" class="active"><a ui-sref="stats.products" href="productos.php"><span>Productos</span></a></li>
  <li ui-sref-active="active" class=""><a ui-sref="stats.products" href="estadistica-ventas.php"><span>Ventas</span></a></li>
    </ul></ert-stats-sidebar></div><div class="content"><!-- uiView: undefined --><ui-view class="ng-scope "><ert-stats-products product-stats="ProductStatsCtrl.productsStats" class="ng-scope  ng-isolate-scope "></ert-alert-dialog>
    <div class="data-header wide"><form  name="form1" id="form1" method="get"  action="">
    <div ert-can="list_sales" class="ng-isolate-scope  "><ert-select-date date-columns="dateColumns" ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-linecons-calendar"></div></div><div class="data-filter-controls">
    <div class="data-filter-options"><div class="label-wrapper"> <label class="ng-hide "><span>Desde:</span> <input  name="desde" id="bd-desde" value="<?php echo $desde;?>" class="input ng-pristine  ng-untouched  ng-valid "  ng-change="refreshDate()" ng-model="model.t1"   type="date"></label>


<label class="ng-hide "><span>Hasta:</span> <input name="hasta"  id="bd-hasta"   class="input ng-pristine  ng-untouched  ng-valid "  value="<?php echo $hasta;?>"  type="date"></label>

<label><select  name="turnos" id="turnos" onChange="mostrar(this.value);" class="input ng-pristine   ng-valid  ng-empty  ng-touched  " ><option  value="0" id="turnos0"  class="input ng-pristine   ng-valid  ng-empty  ng-touched "  ><?php if ($_GET['turnos']==0)  { echo "Turno"; }else {echo "Todos";}?></option>

<?php
do {  
?>
        

<option value="<?php echo $row_consultaturnos['tur_codigo']?>" <?php if ($turnos==$row_consultaturnos['tur_codigo']) {echo "SELECTED";} ?>><?php echo $row_consultaturnos['tur_nombre']?></option>

              <?php
} while ($row_consultaturnos = mysql_fetch_assoc($consultaturnos));
  $rows = mysql_num_rows($consultaturnos);
  if($rows > 0) {
      mysql_data_seek($consultaturnos, 0);
    $row_consultaturnos = mysql_fetch_assoc($consultaturnos);
  }
?>

</select></label>

</div>

<button type="submit" name="f"  id="f" data-loading-text="Cargando..." class="button button-action" autocomplete="on" style="
    margin-bottom: 10px;    
">
  Consultar
</button><!--  <button   onClick="'window.location.href='ventas.php'" data-loading-text="Cargando..." class="button button-action" autocomplete="on">
 Mostrar todos
</button> -->





</div></div></div></ert-select-date><ert-sales-filter ng-model="optionsFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "></ert-sales-filter>








<div class="data-filter"><div class="data-filter-icon"><div class="icon icon-filter"></div></div><div class="data-filter-controls"><div class="data-filter-search"><label ng-class="{ active: search }"><span class="icon icon-search"></span><ert-autocomplete class="adder-product autocomplete ng-isolate-scope " focus="focus.onStockableItemSearch" input-search="inputSearch" items="stockableItems" placeholder="Producto" selected-item="resource"><input name="producto" class="input   ng-valid  ng-isolate-scope   ng-dirty   ng-touched           ng-empty   " autofocus id="bs-prodsproductosmasvendidos"  placeholder="Buscar productos..." autocomplete="off" >



</ert-autocomplete>

</label>
<label><select  name="categorias" id="bs-prodscat" class="input ng-pristine   ng-valid  ng-empty  ng-touched  " ><option  value="" id="catpro"  class="input ng-pristine   ng-valid  ng-empty  ng-touched "  ><?php if ($_GET['turnos']==0)  { echo "Todas las categorías"; }else {echo "Todos";}?></option>

        
 <optgroup label="Categorías">

                                        <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductosb > 0) { // Show if recordset not empty ?>
             
                       <option value="<?php echo $row_datoscategoriaproductosb['cbe_nombre']?>" <?php if ($categorias==$row_datoscategoriaproductosb['cbe_nombre']) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaproductosb['cbe_nombre']?></option>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductosb = mysql_fetch_assoc($datoscategoriaproductosb)); ?>
                           <!----><!----><!----><!---->
                                                    <?php do  { ?>
   <?php if ($totalRows_datoscategoriaproductos > 0) { // Show if recordset not empty ?>
            

                       <option value="<?php echo $row_datoscategoriaproductos['cat_nombre']?>" <?php if ($categorias==$row_datoscategoriaproductos['cat_nombre']) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaproductos['cat_nombre']?></option>
<?php } else{ ?><?php }?><?php } while ($row_datoscategoriaproductos = mysql_fetch_assoc($datoscategoriaproductos)); ?>
                        </optgroup>

</select></label>
</div></div></div></ert-stock-movements-filter>



</form>
</div></div>
    
    
    
      <div class="registros" id="agrega-registrosproductosmasvendidos"></div>
            <div class="registros" id="ocultate">
    <div class="stats-wrapper" style="
    background: #fff;
    border: 1px solid #ddd;
    margin-bottom: 18px;
    font-size: 1.1rem;
    border-radius: 5px;  " ¿><div class="stats-nav" style="
    border-bottom: none!important;
"><ert-stats-products-summary date-filter="dateFilter" options="options.stats" time-filter="timeFilter" class="ng-isolate-scope "><h3>PRODUCTOS</h3><p class="ng-binding "><?php echo $totalRows_datosdocumentos ?> productos más vendidos entre el  <?php echo $newDate; ?> y el <?php echo $newDate2; ?>.</p></ert-stats-products-summary></div>

  <ert-stats-products-options model="options.stats" on-change="loadData()" class="ng-isolate-scope "></ert-stats-products-options></div>

  <div class="data-wrapper"><!-- ngIf: showStats() --><ert-stats-products-table ng-if="showStats()" ng-show="options.stats.g === ''" options="options" stats-values="statsValuesByGroup()" class="ng-scope  ng-isolate-scope ">



  <table class="data"  >
  <thead>
  <tr>
  <th class="col-stats-index"></th>
  <th style="
    padding-left: 0;
">Cód.</th>
 <th>Producto</th>
  <th class="col-highlight ng-binding  ng-isolate-scope  " ert-can="view_products_cost">Ventas</th>
  <th class="col-numeric ng-isolate-scope  " ert-can="view_products_cost">Precio</th>

  </tr></thead><tbody>
  <!-- ngRepeat: (productId, value) in valuesByProduct() -->
  <?php do { ?>
  <?php if ($row_datosdocumentos > 0) { // Show if recordset not empty ?>
    <tr class="no-clickable ng-scope status-notification-stock" ng-class="{ inactive: !product(productId).active }" ng-repeat="(productId, value) in valuesByProduct()">
      <th class="col-icon"><span class="notification-icon icon"></span></th>

      <th class="ng-binding "><?php echo $row_datosdocumentos['beb_codigo']; ?><?php echo $row_datosdocumentos['pla_codigo']; ?></th
   ><td><p class="ng-binding "><?php  if ($row_datosdocumentos['pla_codigo']!="" && $row_datosdocumentos['beb_codigo']=="") echo ObtenerNombreProducto ($row_datosdocumentos['pla_codigo']);?>
    <?php   if ($row_datosdocumentos['beb_codigo']!="" && $row_datosdocumentos['pla_codigo']=="") echo  ObtenerNombreBebida($row_datosdocumentos['beb_codigo']);?></p></td>
      
      <td class="col-highlight"><strong class="ng-binding " ><?php  if ($row_datosdocumentos['pla_codigo']!="" && $row_datosdocumentos['beb_codigo']=="") echo $row_datosdocumentos['suma'];?>
    <?php   if ($row_datosdocumentos['beb_codigo']!="" && $row_datosdocumentos['pla_codigo']=="") echo $row_datosdocumentos['suma']?></strong></td>
      <td class="col-numeric ng-binding  ng-isolate-scope  " ert-can="view_products_cost"><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdocumentos['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datosdocumentos['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datosdocumentos['beb_codigo']), 2, ',', '.');}?></td>
      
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
<div class="stats-wrapper" ><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>No hay datos para mostrar con los filtros seleccionados.</span> <em>Intenta elegir un rango de fecha más amplio.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
    <?php } while ($row_datosdocumentos = mysql_fetch_assoc($datosdocumentos)); ?>
  <!-- end ngRepeat: (productId, value) in valuesByProduct() --><!-- end ngRepeat: (productId, value) in valuesByProduct() --></tbody></table>

  </ert-stats-products-table><!-- end ngIf: showStats() --><!-- ngIf: showStats() --><!-- end ngIf: showStats() --></div></ert-stats-products></ui-view></div></div></div></main></div>

  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="js/myjava.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosdocumentos);
?>
