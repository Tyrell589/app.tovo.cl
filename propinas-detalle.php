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
$query_datosventas = sprintf("SELECT * FROM orden WHERE orden.ord_codigo = %s  and  ord_propina IS NOT NULL", GetSQLValueString($varDato_datosventas, "int"));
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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaventas = "SELECT ord_codigo FROM orden where ord_codigo='".$_GET['recordID']."' and ord_propina IS NOT NULL";
$consultaventas = mysql_query($query_consultaventas, $conexion_restaurant) or die(mysql_error());
$row_consultaventas = mysql_fetch_assoc($consultaventas);
$totalRows_consultaventas = mysql_num_rows($consultaventas);
?>
    <script>
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar esta venta?");
return rc;
}
</script>
<aside ui-view="" class="ng-scope "><ert-sales-show sale="SalesShowCtrl.currentSale()" class="ng-scope  ng-isolate-scope ">

<div class="content"><h2><span>Propina </span>
</h2>


  <?php if ($totalRows_consultaventas > 0) { // Show if recordset not empty ?>

            <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosventas['ord_fecha'];
$originalDate2 = $row_datosventas['ord_fechacierre'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>
<section><ert-show-sale-info-large sale="sale" class="ng-isolate-scope ">


<ul class="list show">
   <li>
      <label>
         <span>Fecha </span>
         <strong>
            <ert-datetime date="tip.createdAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datosventas['ord_fechacierre']) ) { echo $newDatev2; }else {}?></ert-datetime>
         </strong>
      </label>
   </li>
   <li><label><span>Mesa </span><strong class="ng-binding "><?php echo ObtenerNumeroMesa( $row_datosventas['mes_codigo']); ?></strong></label></li>
   <li><label><span>Camar / Repar </span><strong class="ng-binding "><?php echo ObtenerNombreUsuario($row_datosventas['usu_codigo']); ?></strong></label></li>
   <li><label><span>Cliente </span><strong class="ng-binding "><?php if (isset($row_datosventas['cli_codigo']) ) { echo ObtenerNombresClient($row_datosventas['cli_codigo']); }else {}?></strong></label></li>
   <li><label><span>Medio de Pago </span><strong class="ng-binding "><?php 
     if ($row_datosventas['ord_tipopagoprop']==NULL )
        echo "-"; 
  else 
      echo ObtenerNombreMpago($row_datosventas['ord_tipopagoprop']);

  ?></strong></label></li>
   <li><label><span>Monto </span><strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if (isset($row_datosventas['ord_propina']) ) { echo $row_datosventas['ord_propina']; }else {}?></strong></label></li>
 <li><label><span>Estado</span> <strong class="ng-binding ">
<?php 

  if($row_datosventas['ord_estado']==0 )
  echo "En Curso"; 
  else if ($row_datosventas['ord_estado']==2 )
  echo "Pagando"; 
  else if ($row_datosventas['ord_estado']==1 and $row_datosventas['flg_del']==0)
  echo "Eliminada"; 
else if ($row_datosventas['ord_estado']==1 )
  echo "cerrada"; 
  ?></strong></label></li>
</ul>


</ert-show-sale-info-large></section>
    
    <?php
if ($row_datosventas['ord_total']==0 and $row_datosdetalleventas['orp_eliminadoporusuario']==0 and $row_datoscarrito2['orp_eliminadoporusuario']==0 and $row_datosventas['ord_estado']==1)
{
?>
    

    

<?php }
else{
?> 


       <?php
if (isset($row_datosdetalleventas['orp_codigo']) )
{
?>
     
    
    
<?php
}
?>
    <section ng-show="sale.additions.length"><h3>Venta</h3><section>

<section><ul class="list show"><li><label><span>Hora Inicio </span><strong><ert-datetime date="tip.sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></strong></label></li><li><label><span>Hora Cierre </span><strong><ert-datetime date="tip.sale.closedAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datosventas['ord_fechacierre']) ) { echo $newDatev2; }else {}?></ert-datetime></strong></label></li><li><label><span>Total de la venta </span><strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_total'], 2, ',', '.'); ?></strong></label></li></ul></section>


    <ert-show-sale-items class="sales-view ng-isolate-scope " disable-cancellation="" sale="sale"><ul class="list show items stated additions"><!-- ngRepeat: addition in sale.additions --><!-- end ngRepeat: addition in sale.additions -->
        <?php   $preciototal = 0;?>
         <?php   $preciocarro = 0;?>
        <?php   $precioadiciones = 0;?>
<!-- carrito lista activo -->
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
?>  <?php }?></p></div><?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datosdetalleventas['orp_codigo']."' and flg_del=1";
$datoscarritoadic = mysql_query($query_datoscarritoadic, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic);
$totalRows_datoscarritoadic = mysql_num_rows($datoscarritoadic);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadicsuma = "SELECT sum(adiciones.adi_costo) as suma  FROM adiciones WHERE adiciones.orp_codigo='".$row_datosdetalleventas['orp_codigo']."' and flg_del=1";
$datoscarritoadicsuma = mysql_query($query_datoscarritoadicsuma, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadicsuma = mysql_fetch_assoc($datoscarritoadicsuma);
$totalRows_datoscarritoadicsuma = mysql_num_rows($datoscarritoadicsuma);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO

?>
<ul  class="ng-scope ">
  <?php if ($row_datoscarritoadic) {  do { ?>
    <li ng-repeat="comboAddition in addition.comboAdditions" class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic['ing_codigo']); ?></span></strong> <span class="price ng-binding "><?php if (isset($row_datoscarritoadic['adi_costo']) && $row_datoscarritoadic['adi_costo']!=NULL && $row_datoscarritoadic['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic));}
    else  echo  "" ?>
    </ul></li>
      <?php  if  ($row_datosdetalleventas['pla_codigo']!="") { $preciototal =  $preciototal + $precioadiciones + $row_datosdetalleventas['orp_precio'];} else{$preciototal =  $preciototal + $precioadiciones +  $row_datosdetalleventas['orp_precio']; }?>
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  -->      
<?php if  ($row_datosdetalleventas['pla_codigo']!="") {  $precioadiciones =  $row_datoscarritoadicsuma['suma'];} else   $precioadiciones =   $row_datoscarritoadicsuma['suma'];?>
<!-- echo number_format($precioadiciones, 2, ',', '.'); --> 
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  --> 
    
       <?php  if  ($row_datosdetalleventas['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datosdetalleventas['orp_precio'];} else{$preciototal =  $preciototal +  $row_datosdetalleventas['orp_precio']; }?>
    <?php } while ($row_datosdetalleventas = mysql_fetch_assoc($datosdetalleventas));}
    else  echo  "" ?>
<!-- carrito lista activo -->

<!-- carrito lista eliminados -->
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
?>  <?php }?></p></div><?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic2 = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito2['orp_codigo']."' and flg_del=1";
$datoscarritoadic2 = mysql_query($query_datoscarritoadic2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2);
$totalRows_datoscarritoadic2 = mysql_num_rows($datoscarritoadic2);

?>
<ul  class="ng-scope ">
  <?php if ($row_datoscarritoadic2) {  do { ?>
    <li ng-repeat="comboAddition in addition.comboAdditions" class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic2['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic2['ing_codigo']); ?></span></strong><span class="price ng-binding "><?php if (isset($row_datoscarritoadic2['adi_costo']) && $row_datoscarritoadic2['adi_costo']!=NULL && $row_datoscarritoadic2['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic2['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2));}
    else  echo  "" ?>   </ul></li>
      
    <?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2));}
    else  echo  "" ?>
<!-- carrito lista eliminados -->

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
    

    </ui-view></section>



















    
    <!-- Empieza propina -->
 <?php
if (isset($row_datosventas['ord_propina']) )
{
?>


     <?php }?>
      <?php
}

?>
    
    
    </div></ert-sales-show> <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>Al parecer no existe la venta o se eliminó definitivamente.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?></aside>

<?php
mysql_free_result($datosventas);

mysql_free_result($datosdetalleventas);

mysql_free_result($datosdocumento);
?>
