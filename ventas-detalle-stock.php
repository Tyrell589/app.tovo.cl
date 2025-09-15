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
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datosventas['ord_codigo']."' and ordenproducto.orp_eliminadoporusuario=1";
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

$varDato_datosmstock = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmstock = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmstock = sprintf("SELECT * FROM movimientostock WHERE movimientostock.ord_codigo = %s ORDER BY mos_fecha DESC", GetSQLValueString($varDato_datosmstock, "int"));
$datosmstock = mysql_query($query_datosmstock, $conexion_restaurant) or die(mysql_error());
$row_datosmstock = mysql_fetch_assoc($datosmstock);
$totalRows_datosmstock = mysql_num_rows($datosmstock);

?>

<aside ui-view="" class="ng-scope "><ert-sales-show sale="SalesShowCtrl.currentSale()" class="ng-scope  ng-isolate-scope ">

<div class="content">
<h2><span>Movimiento de stock</span></h2>

  <?php if ($totalRows_datosventas > 0) { // Show if recordset not empty ?>

          <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosmstock['mos_fecha'];

$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

?>
<section><ul class="list show"><li><label><span>Evento</span> <strong class="ng-binding "><?php 

  if($row_datosmstock['mos_tipo']==1 )
  echo "Adición Creada"; 
  else if ($row_datosmstock['mos_tipo']==2 )
  echo "Ajuste Manual"; 
  else if ($row_datosmstock['mos_tipo']==0)
  echo "Adición Cancelada"; ; 
  ?></strong></label></li><li><label><span>Producto</span> <strong class="ng-binding "><?php if (isset($row_datosmstock['beb_codigo'])) {  echo ObtenerNombreBebida($row_datosmstock['beb_codigo']); } elseif (isset($row_datosmstock['pla_codigo'])) {  echo ObtenerNombreProducto($row_datosmstock['pla_codigo']); }elseif  (isset($row_datosmstock['ing_codigo'])) {echo ObtenerNombreIngrediente($row_datosmstock['ing_codigo']);}?></strong></label></li><li><label><span>Stock Anterior</span> <strong class="ng-binding "><?php echo $row_datosmstock['mos_stockanterior']; ?> unid.</strong></label></li><li><label><span>Stock Actual</span> <strong class="ng-binding "><?php echo $row_datosmstock['mos_stockactual']; ?> unid.</strong></label></li><li><label><span>Diferencia</span> <strong class="ng-binding "><?php echo $row_datosmstock['mos_diferencia']; ?> unid.</strong></label></li><li><label><span>Fecha</span> <strong class="ng-binding "><?php echo $newDatev; ?></strong></label></li><li><label><span>Usuario</span> <strong class="ng-binding "><?php echo ObtenerNombreUsuario( $row_datosmstock['usu_codigo']); ?></strong></label></li></ul></section>





<h3 class="margined"><span>Venta</span></h3>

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
         <?php   $preciocarro = 0;?>
   <?php if ($row_datoscarrito2) {  do { ?>
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope canceled">
   <div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito2['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding ">
     <?php  if ($row_datoscarrito2['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);}?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datoscarrito2['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito2['beb_codigo']), 2, ',', '.');}?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  $preciocarro =$row_datoscarrito2['orp_precio'];} else  $preciocarro = $row_datoscarrito2['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarrito2['orp_descripcion']; ?> <?php

if (isset($row_datoscarrito2['orp_textodelete']))
{
?><span ng-show="addition.cancellationComment" class="ng-binding   ">- CANCELADO: <?php echo $row_datoscarrito2['orp_textodelete']; ?> </span><?php }
else{
?>  <?php }?></p></div></li>
      <?php  if  ($row_datoscarrito2['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito2['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito2['orp_precio']; }?>
    <?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2));}
    else  echo  "" ?>

  <?php if ($row_datosdetalleventas) {  do { ?>
    
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope <?php 
  if ($row_datosventas['ord_estado']==1 )
  echo " status-paid "; 
  else 
  echo ""; 
  
  ?>"><div class="item"><span class="count ng-binding "><?php echo $row_datosdetalleventas['orp_cantidad']; ?></span> <strong class="item-label"><span title="" class="ng-binding ">
     <?php  if ($row_datosdetalleventas['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datosdetalleventas['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datosdetalleventas['beb_codigo']);}?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdetalleventas['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datosdetalleventas['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datosdetalleventas['beb_codigo']), 2, ',', '.');}?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdetalleventas['pla_codigo']!="") {  $preciocarro =$row_datosdetalleventas['orp_precio'];} else  $preciocarro = $row_datosdetalleventas['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datosdetalleventas['orp_descripcion']; ?> <?php

if (isset($row_datosdetalleventas['orp_textodelete']))
{
?><span ng-show="addition.cancellationComment" class="ng-binding   ">- CANCELADO: <?php echo $row_datosdetalleventas['orp_textodelete']; ?> </span><?php }
else{
?>  <?php }?></p></div></li>
    
       <?php  if  ($row_datosdetalleventas['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datosdetalleventas['orp_precio'];} else{$preciototal =  $preciototal +  $row_datosdetalleventas['orp_precio']; }?>
    <?php } while ($row_datosdetalleventas = mysql_fetch_assoc($datosdetalleventas));}
    else  echo  "" ?>

    <!-- end ngRepeat: addition in sale.additions --><!-- ngRepeat: discount in sale.discounts --></ul></ert-show-sale-items>
    
    
    <ert-sale-total sale="sale" class="ng-isolate-scope ">
    <div class="total"><span>Total:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_total'], 2, ',', '.'); ?></strong></div></ert-sale-total>
    
    </section></section>
    
    
    
  <?php
if ($row_datosventas['ord_totalpago1']!=NULL)
{
?>
  <section ng-show="sale.payments.length"><!-- uiView: undefined --><ui-view class="ng-scope "><h3><span>Pagos</span><div ert-can="update_sales" class="ng-isolate-scope  "></div></h3><section><ert-show-payments payments="sale.payments" class="ng-isolate-scope "><ul class="list show items payment"><!-- ngRepeat: payment in payments -->

<!-- PAGO 1 -->
 <?php
if (isset($row_datosventas['ord_totalpago1']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago1'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>

<!-- PAGO 2 -->
 <?php
if (isset($row_datosventas['ord_totalpago2']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago2']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago2'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 3 -->
 <?php
if (isset($row_datosventas['ord_totalpago3']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago3']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago3'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 4 -->
 <?php
if (isset($row_datosventas['ord_totalpago4']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago4']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago4'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 5 -->
 <?php
if (isset($row_datosventas['ord_totalpago5']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago5']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago5'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 6 -->
 <?php
if (isset($row_datosventas['ord_totalpago6']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago6']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago6'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 7 -->
 <?php
if (isset($row_datosventas['ord_totalpago7']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago7']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago7'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 8 -->
 <?php
if (isset($row_datosventas['ord_totalpago8']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago8']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago8'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 9 -->
 <?php
if (isset($row_datosventas['ord_totalpago9']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago9']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago9'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 10 -->
 <?php
if (isset($row_datosventas['ord_totalpago10']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago10']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago10'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 11 -->
 <?php
if (isset($row_datosventas['ord_totalpago11']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago11']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago11'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 12 -->
 <?php
if (isset($row_datosventas['ord_totalpago12']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago12']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago12'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 13 -->
 <?php
if (isset($row_datosventas['ord_totalpago13']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago13']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago13'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 14 -->
 <?php
if (isset($row_datosventas['ord_totalpago14']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago14']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago14'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 15 -->
 <?php
if (isset($row_datosventas['ord_totalpago15']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago15']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_totalpago15'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

  <!-- end ngRepeat: payment in payments --></ul></ert-show-payments></section></ui-view></section>

<?php }
else{
?> 

 





 <?php }?>

   
    
    
    
    
    </div></ert-sales-show>

<?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>Al parecer no existe la venta o se eliminó definitivamente.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
  </aside>

<?php
mysql_free_result($datosventas);

mysql_free_result($datosdetalleventas);

mysql_free_result($datosdocumento);
?>
