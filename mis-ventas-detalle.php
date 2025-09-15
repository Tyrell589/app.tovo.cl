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

$varDato_datosventas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosventas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas = sprintf("SELECT * FROM orden WHERE orden.ord_codigo = %s", GetSQLValueString($varDato_datosventas, "int"));
$datosventas = mysql_query($query_datosventas, $conexion_restaurant) or die(mysql_error());
$row_datosventas = mysql_fetch_assoc($datosventas);
$totalRows_datosventas = mysql_num_rows($datosventas);

$varDato_datosdetalleventas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosdetalleventas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdetalleventas = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo = %s and ordenproducto.orp_eliminadoporusuario=0", GetSQLValueString($varDato_datosdetalleventas, "int"));
$datosdetalleventas = mysql_query($query_datosdetalleventas, $conexion_restaurant) or die(mysql_error());
$row_datosdetalleventas = mysql_fetch_assoc($datosdetalleventas);
$totalRows_datosdetalleventas = mysql_num_rows($datosdetalleventas);

 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datosventas['ord_codigo']."'  AND ordenproducto.orp_estado=1 and ordenproducto.orp_eliminadoporusuario=1";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);

$varDato_datosdocumento = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosdocumento = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumento = sprintf("SELECT * FROM documento WHERE documento.ord_codigo = %s", GetSQLValueString($varDato_datosdocumento, "int"));
$datosdocumento = mysql_query($query_datosdocumento, $conexion_restaurant) or die(mysql_error());
$row_datosdocumento = mysql_fetch_assoc($datosdocumento);
$totalRows_datosdocumento = mysql_num_rows($datosdocumento);
?>

<aside ui-view="" class="ng-scope "><ert-sales-show sale="SalesShowCtrl.currentSale()" class="ng-scope  ng-isolate-scope ">

<div class="content"><h2><span>Venta <?php echo $row_datosventas['ord_codigo']; ?></span>
</h2>



<section><ert-show-sale-info-large sale="sale" class="ng-isolate-scope ">
<ul class="list show">
<li><label><span>Hora Inicio</span> <strong><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $row_datosventas['ord_fecha']; ?></ert-datetime></strong></label></li><li><label><span>Hora Cierre</span> <strong><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope "><?php echo $row_datosventas['ord_fechacierre']; ?></ert-datetime></strong></label></li><li><label><span>Estado</span> <strong class="ng-binding ">
<?php 

  if($row_datosventas['ord_estado']==0 )
  echo "En Curso"; 
  else if ($row_datosventas['ord_estado']==2 )
  echo "Pagando"; 
  else if ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
  echo "Eliminada"; 
else if ($row_datosventas['ord_estado']==1 )
  echo "cerrada"; 
  ?></strong></label></li><li ng-show="sale.tableId"><label><span>Mesa</span> <strong class="ng-binding "><?php echo ObtenerNumeroMesa( $row_datosventas['mes_codigo']); ?></strong></label></li><li ng-show="sale.people"><label><span>Personas</span> <strong class="ng-binding "><?php echo $row_datosventas['ord_personas']; ?></strong></label></li><li ng-show="sale.userId"><label><span>Mozo</span> <strong class="ng-binding "><?php echo ObtenerNombreUsuario($row_datosventas['usu_codigo']); ?></strong></label></li><li ng-show="sale.guestId"><label><span>Cliente</span> <strong class="ng-binding "><?php if (isset($row_datosventas['cli_codigo']) ) { echo ObtenerNombresClient($row_datosventas['cli_codigo']); }else {}?></strong></label></li><li ng-show="sale.comment" class="ng-hide "><label><span>Comentario</span> <em class="ng-binding "><?php if (isset($row_datosventas['ord_comentario']) ) { echo $row_datosventas['ord_comentario']; }else {}?></em></label></li></ul></ert-show-sale-info-large></section>
    
    
    
       <?php
if (isset($row_datosdetalleventas['orp_codigo']) )
{
?>
     
    <section ng-show="sale.additions.length"><h3>Adiciones</h3><section>
    
<?php
}
?>
    

    <ert-show-sale-items class="sales-view ng-isolate-scope " disable-cancellation="" sale="sale"><ul class="list show items stated additions"><!-- ngRepeat: addition in sale.additions --><!-- end ngRepeat: addition in sale.additions -->
    
     <?php   $preciototal = 0;?>
  <?php if ($row_datosdetalleventas) {  do { ?>
    
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope <?php 
	if ($row_datosventas['ord_estado']==1 )
	echo " status-paid "; 
	else 
	echo ""; 
	
	?>"><div class="item"><span class="count ng-binding "><?php echo $row_datosdetalleventas['orp_cantidad']; ?></span> <strong class="item-label"><span title="" class="ng-binding "><?php  if ($row_datosdetalleventas['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datosdetalleventas['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datosdetalleventas['beb_codigo']);}?></span></strong> 
  <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdetalleventas['pla_codigo']!="") {  echo ObtenerNombrePrecio ($row_datosdetalleventas['pla_codigo']); } else{ echo ObtenerNombrePrecioBebida ($row_datosdetalleventas['beb_codigo']);}?></span>
  <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdetalleventas['pla_codigo']!="") {  echo $row_datosdetalleventas['orp_cantidad'] * ObtenerNombrePrecio ($row_datosdetalleventas['pla_codigo']);} else echo  $row_datosdetalleventas['orp_cantidad'] * ObtenerNombrePrecioBebida ($row_datosdetalleventas['beb_codigo']);?></span> <!-- ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "></p></div></li>
    
      <?php  if  ($row_datosdetalleventas['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datosdetalleventas['orp_cantidad'] * ObtenerNombrePrecio ($row_datosdetalleventas['pla_codigo']);} else{$preciototal =  $preciototal +  $row_datosdetalleventas['orp_cantidad'] * ObtenerNombrePrecioBebida ($row_datosdetalleventas['beb_codigo']); }?>
    <?php } while ($row_datosdetalleventas = mysql_fetch_assoc($datosdetalleventas));}
    else  echo  "" ?>

    <?php if ($row_datoscarrito2) {  do { ?>
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope canceled">
    <div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito2['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding ">
     <?php  if ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="") echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);?>
    <?php   if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="") echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if   ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="")  echo ObtenerNombrePrecio ($row_datoscarrito2['pla_codigo']);?>
     <?php  if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="")  echo ObtenerNombrePrecioBebida ($row_datoscarrito2['beb_codigo']);?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  echo $row_datoscarrito2['orp_cantidad'] * ObtenerNombrePrecio ($row_datoscarrito2['pla_codigo']);} else echo  $row_datoscarrito2['orp_cantidad'] * ObtenerNombrePrecioBebida ($row_datoscarrito2['beb_codigo']);?></span> <!-- ngIf: !disableCancellation --><button disabled class="button-icon button-simple ng-scope  ng-isolate-scope" ert-can="cancel_additions" ng-class="{ loading: isAdditionInProgress(addition) }" ng-click="cancelAddition(addition)" ng-disabled="cancelAdditionDisabled(addition)" ng-if="!disableCancellation"><span   class="icon icon-x"></span></button><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "></p></div></li>
      
    <?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2));}
    else  echo  "" ?>
         <?php
if (isset($row_datosventas['ord_descuento']) )
{
?>
<li class="bill-subtotal  " ng-show="sale.discounts.length"><div class="item"><span class="item-label">Subtotal</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>
<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Descuento  <?php
if (isset($row_datosventas['ord_porcentaje']) )
{
?><?php echo number_format($row_datosventas['ord_porcentaje'], 2, ',', '.'); ?> %<?php
}

?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?>-<?php echo number_format($row_datosventas['ord_descuento'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>
    
    <!-- end ngRepeat: addition in sale.additions --><!-- ngRepeat: discount in sale.discounts --></ul></ert-show-sale-items>
    

    
    <ert-sale-total sale="sale" class="ng-isolate-scope ">
    <div class="total"><span>Total:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_total'], 2, ',', '.'); ?></strong></div></ert-sale-total>
    
    </section></section>
    
    
    
    

    
   
    
    
    
    
    </div></ert-sales-show></aside>

<?php
mysql_free_result($datosventas);

mysql_free_result($datosdetalleventas);

mysql_free_result($datosdocumento);
?>
