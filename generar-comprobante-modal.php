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




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."' AND ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0");
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."'  AND ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=1";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);

$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE orden.ord_estado!=1  AND orden.mes_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentos = "SELECT  * FROM documento ORDER BY doc_numero desc";
$datosdocumentos = mysql_query($query_datosdocumentos, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentos = mysql_fetch_assoc($datosdocumentos);
$totalRows_datosdocumentos = mysql_num_rows($datosdocumentos);


?>


<div class="dialog dialog-close-sale">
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
$hoyd = date("Y/m/d H:i:s");
$hoy = date("Y/m/d H:i:s");     

$hoymuestra = date("d/m/Y H:i");                 // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>

<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1" class="ng-pristine  ng-valid  ng-valid-required ng-valid-min "><div class="dialog-title">

<strong ng-if="isLocalSale()" ng-show="!sale.guestId" class="ng-binding  ng-scope ">Cerrar <?php
if ($row_datosorden['ord_delivery']==1 || $row_datosorden['ord_mostrador']==1) 
{
?>Pedido <?php echo $row_datosorden['ord_codigo']; ?><?php
  }
  else 
 { ?>Mesa <?php echo ObtenerNumeroMesa( $row_datosorden['mes_codigo']); ?><?php }?>
</strong>
<button class="button-icon button-simple" data-dismiss="modal"><span class="icon icon-x"></span></button></div>
    <?php if ($row_datoscarrito > 0) { // Show if recordset not empty ?>
<div class="dialog-flex" ng-show="totalRemaining || someAdditionsWerePaid">
<div class="dialog-content">




        
<h3><span>Adiciones</span></h3>
<ul class="list edit items stated additions" ng-class="{ clickable: partialClose }">

 <?php   $preciototal = 0.00;?>
  <?php   $preciocarro = 0;?>
 <?php   $precioadiciones = 0;?>

  <?php  do { ?>
    <!-- carrito lista activo -->
    <?php if ($row_datoscarrito > 0) { // Show if recordset not empty ?>
<li  class="addition ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito['orp_cantidad']; ?></span> <strong class="item-label ng-binding "><?php  if ($row_datoscarrito['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito['beb_codigo']);}?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datoscarrito['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito['beb_codigo']), 2, ',', '.');}?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['pla_codigo']!="") {  $preciocarro =$row_datoscarrito['orp_precio'];} else  $preciocarro = $row_datoscarrito['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span></div>

<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito['orp_codigo']."' and flg_del=1";
$datoscarritoadic = mysql_query($query_datoscarritoadic, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic);
$totalRows_datoscarritoadic = mysql_num_rows($datoscarritoadic);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadicsuma = "SELECT sum(adiciones.adi_costo) as suma  FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito['orp_codigo']."' and flg_del=1";
$datoscarritoadicsuma = mysql_query($query_datoscarritoadicsuma, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadicsuma = mysql_fetch_assoc($datoscarritoadicsuma);
$totalRows_datoscarritoadicsuma = mysql_num_rows($datoscarritoadicsuma);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO

?>

<ul  class="ng-scope ">
  <?php if ($row_datoscarritoadic) {  do { ?>
    <li class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic['ing_codigo']); ?></span></strong> <span class="price ng-binding "><?php if (isset($row_datoscarritoadic['adi_costo']) && $row_datoscarritoadic['adi_costo']!=NULL && $row_datoscarritoadic['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic));}
    else  echo  "" ?>
    </ul></li>
      <?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal + $precioadiciones + $row_datoscarrito['orp_precio'];} else{$preciototal =  $preciototal + $precioadiciones +  $row_datoscarrito['orp_precio']; }?>
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  -->      
<?php if  ($row_datoscarrito['pla_codigo']!="") {  $precioadiciones =  $row_datoscarritoadicsuma['suma'];} else   $precioadiciones =   $row_datoscarritoadicsuma['suma'];?>
<!-- echo number_format($precioadiciones, 2, ',', '.'); --> 
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  -->     


    <?php }
else{
?> 
<div class="dialog-content" ng-show="!totalRemaining &amp;&amp; !someAdditionsWerePaid"><p><em><!-- ngIf: isLocalSale() --><span ng-if="isLocalSale()" class="ng-scope ">La mesa no contiene adiciones.</span><!-- end ngIf: isLocalSale() --> <!-- ngIf: isTakeAwaySale() --></em></p></div>

        <?php }?>
    <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));?>
<!-- carrito lista activo -->

<!-- carrito lista eliminados -->
    <?php if ($row_datoscarrito2) {  do { ?>
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope canceled">
    <div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito2['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding ">
      <?php  if ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="") echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);?>
    <?php   if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="") echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if   ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="")  echo number_format(ObtenerNombrePrecio ($row_datoscarrito2['pla_codigo']), 2, ',', '.');?>
     <?php  if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="")  echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito2['beb_codigo']), 2, ',', '.');?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  $preciocarro =$row_datoscarrito2['orp_precio'];} else  $preciocarro = $row_datoscarrito2['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "></p></div>


<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic2= "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito2['orp_codigo']."' and flg_del=1";
$datoscarritoadic2 = mysql_query($query_datoscarritoadic2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2);
$totalRows_datoscarritoadic2 = mysql_num_rows($datoscarritoadic2);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadicsuma2 = "SELECT sum(adiciones.adi_costo) as suma  FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito2['orp_codigo']."' and flg_del=1";
$datoscarritoadicsuma2 = mysql_query($query_datoscarritoadicsuma2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadicsuma2 = mysql_fetch_assoc($datoscarritoadicsuma2);
$totalRows_datoscarritoadicsuma2 = mysql_num_rows($datoscarritoadicsuma2);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO

?>
<ul  class="ng-scope ">
  <?php if ($row_datoscarritoadic2) {  do { ?>
    <li ng-repeat="comboAddition in addition.comboAdditions" class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic2['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic2['ing_codigo']); ?></span></strong> <span class="price ng-binding "><?php if (isset($row_datoscarritoadic2['adi_costo']) && $row_datoscarritoadic2['adi_costo']!=NULL && $row_datoscarritoadic2['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic2['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2));}
    else  echo  "" ?>
    </ul></li>
   

      
    <?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2));}
    else  echo  "" ?>
<!-- carrito lista eliminados -->

        <?php   $totalprop = (($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'])*$row_obtenervariable['var_propina_porc']/100);?>
    <?php   $IGVConstants = ($row_obtenervariable['var_igv']/100);?>
<?php   $IGV = ($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$totalprop+$row_datosorden['ord_costoenvio'])*$IGVConstants;?>
   <?php   $Subtotal = ($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$totalprop+$row_datosorden['ord_costoenvio']);?>

<li class="bill-subtotal no-clickable ng-scope " ng-if="sale.discounts.length || !partialClose"  style="display:none;"><div class="item">
<span class="item-label">Subtotal</span><span class="price ng-binding "><span  id="nTargeta" style="display:none;"></span><span  id="nCuenta" style="display:none;"></span></span></div></li>
<li class="bill-subtotal no-clickable ng-scope" ng-show="sale.discounts.length"><div class="item"><span class="item-label">Subtotal</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal+$precioadiciones, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>
<!-- Empieza descuento -->
 <?php
if (isset($row_datosorden['ord_descuento']) )
{
?>
<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Descuento  <?php
if (isset($row_datosorden['ord_porcentaje']) )
{
?><?php echo number_format($row_datosorden['ord_porcentaje'], 2, ',', '.'); ?> %<?php
}

?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?>-<?php echo number_format($row_datosorden['ord_descuento'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>
<!-- termina descuento -->
<!-- Empieza costo envio -->
 <?php
if (isset($row_datosorden['ord_costoenvio']) )
{
?>
<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Costo de envío  </span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?> <?php echo number_format($row_datosorden['ord_costoenvio'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>
<!-- termina costo envio -->
<!-- Empieza propina -->
 <?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?>

<li class="bill-modifier no-clickable ng-scope" ng-if="tipsEnabled()">
   <div class="item">
      <span class="item-label">
         Propina <span  class="ng-binding "><?php echo $row_obtenervariable['var_propina_porc']; ?>%</span></span><select name="ord_tipopagoprop" id="mppropina" class="shy price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required "  required=""><?php
do {  
?><option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?></select>
<span class="symbol">
         <ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol>
      </span>
      <input name="ord_propina" onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum4" class="shy price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min validanumericos" min="0" step="any"  placeholder="Monto" type="number" value="<?php echo $totalprop; ?>"  style="
    width: 5rem;
">
<button type="button" id="resetprop" class="button-icon button-simple" ><span class="icon icon-x"></span></button>

   </div>
</li>
<li class="bill-modifier no-clickable ng-scope" id="targetpropinas"><div class="item"><em>Sin propinas asignadas</em></div></li>

  <?php
}

?>
<!-- termina propina -->

<li  id="nIgv" style="display:none;" class="bill-modifier no-clickable ng-scope " ng-repeat="discount in sale.discounts | filter: { canceled: &quot;!true&quot; }" ng-show="discount.percentage || !partialClose"><div class="item"><span class="item-label ng-binding ">IGV <?php echo $row_obtenervariable['var_igv']; ?> %</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($IGV, 2, ',', '.');?></span></div></li>
<li  id="nIgv2" style="display:none;" class="bill-modifier no-clickable ng-scope " ng-repeat="discount in sale.discounts | filter: { canceled: &quot;!true&quot; }" ng-show="discount.percentage || !partialClose"><div class="item"><span class="item-label ng-binding ">SubTotal con IGV</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($Subtotal, 2, ',', '.'); ?></span></div></li>
</ul></div>



<div class="dialog-content aside flex margined">


<div ng-if="tipsEnabled()" class="ng-scope "><h3><span>Tipo de documento</span> </h3>
<ul class="list edit items payment"><!-- ngRepeat: payment in payments --><li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label">
<select  name="doc_tipodocumento"  id="select1" onChange="cambiarprecio()" required="" title="Se necesita el tipo de documento"  class="ng-pristine  ng-untouched  ng-valid  ng-valid-required ">
        <option value="">Seleccione...</option>
          <option value="0" id="B<?php echo str_pad($row_datosdocumentos['doc_numero']+1, 7, "0", STR_PAD_LEFT) ;  ?>" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>Boleta</option>
          <option value="1" id="F<?php echo str_pad($row_datosdocumentos['doc_numero']+1, 7, "0", STR_PAD_LEFT) ;  ?>" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Factura</option>
          
          
        </select></strong> <span class="symbol"><ert-currency-symbol class="ng-binding "><p style="
    margin: 0.6rem;
" class="dialog-extra-info  " ng-show="partialClose || someAdditionsWerePaid"><span class="ng-binding " style="float: right;">Serie/Num: <?php echo str_pad(1, 3, "0", STR_PAD_LEFT) ;  ?> <input   id="text3" value="" readonly="readonly" style="
    width: 80px;
    height: 19px;
    border: 0px solid #bbb;
    color: #888;
    background-color: #f6f6f6;
    font-size: 1rem;
    line-height: 1.6rem;
    "/></span> </p></ert-currency-symbol></span>  </div></li><!-- end ngRepeat: payment in payments --></ul>



<p class="dialog-extra-info ng-hide " ng-show="partialClose || someAdditionsWerePaid" style="
    margin: 0.4rem;
">
<span class="ng-binding ">Señor(es): <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerNombresClient($row_datosorden['cli_codigo']); }else {}?> <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerApellidoPaternoClient($row_datosorden['cli_codigo']);}else {} ?> <?php if (isset($row_datosorden['cli_codigo']) ) {  echo ObtenerApellidoMaternoClient($row_datosorden['cli_codigo']);}else {} ?></span>
<span class="ng-binding ">Dirección: <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerDireccionClient($row_datosorden['cli_codigo']);}else {} ?></span>
<span class="ng-binding ">RUC: <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerRUCClient($row_datosorden['cli_codigo']);}else {} ?></span>

</p>
<script type="text/javascript"> 
function cambiarprecio()
{
  var seleccion=document.getElementById('select1');

  document.getElementById('text3').value=seleccion.options[seleccion.selectedIndex].id;
   if (seleccion.value=="1"){
           divC = document.getElementById("nCuenta");
           divC.style.display = "";

           divT = document.getElementById("nTargeta");
           divT.style.display = "none";
           divIGV = document.getElementById("nIgv");
           divIGV.style.display = "";
                  divT = document.getElementById("nTargeta");
           divT.style.display = "none";
           divIGV = document.getElementById("nIgv2");
           divIGV.style.display = "";

$("#sum4").prop("readonly", true); //para desactivar cuando cambiamos a factura


      }else{

           divC = document.getElementById("nCuenta");
           divC.style.display="none";

           divT = document.getElementById("nTargeta");
           divT.style.display = "";
           divIGV = document.getElementById("nIgv");
           divIGV.style.display = "none";
             divT = document.getElementById("nTargeta");
           divT.style.display = "";
           divIGV = document.getElementById("nIgv2");
           divIGV.style.display = "none";

$("#sum4").prop("readonly", false); //para desactivar cuando cambiamos a factura
           
      }
}

//SCRIPT PARA CAMBIAR TIPO PAGO PROPINA CON EL MEDIO DE PAGO 1 O VICERSA

$(function() { //run on document.ready
  $("#mppropina").change(function() { //this occurs when select 1 changes
    $("#mpago").val($(this).val());
  });
});

$(function() { //run on document.ready
  $("#mpago").change(function() { //this occurs when select 1 changes
    $("#mppropina").val($(this).val());
  });
});
// TERMINA SCRIPT PARA CAMBIAR TIPO PAGO PROPINA CON EL MEDIO DE PAGO 1 O VICERSA



//PARA MOSTRAR Y OCULTAR MEDIOS DE PAGO
$(document).ready(function(){
   $('#target1').hide();
   $('#target2').hide();
   $('#target3').hide();
   $('#target4').hide();
   $('#target5').hide();
   $('#target6').hide();
   $('#target7').hide();
   $('#target8').hide();
   $('#target9').hide();
   $('#target10').hide();
   $('#target11').hide();
   $('#target12').hide();
   $('#target13').hide();
   $('#target14').hide();
   $('#targetpropinas').hide();
   $('#mostrarinfoerror').hide();
   $('#mostrarinfonoalcanza').hide();
   $("#mostrar").on( "click", function() {
     // $('#target1').show(); //muestro mediante id
   //   $('.target1').show(); //muestro mediante clase
     //  mostrar.disabled=true;
    //sum5.disabled=false;//activar selected de tipo pago 2
     //   sum6.disabled=false;//activar input de tipo pago 2
        //     myButton.disabled=true;

     });
    $("#ocultar").on( "click", function() {
      $('#target1').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target1').hide(); //muestro mediante clase
      document.getElementById('sum5').value=0;//formateo a 0 el campo de segundo medio de pago
       // mostrar.disabled=false;
        myButton.disabled=true;
        sum5.disabled=true;//desactivar selected de tipo pago 2
        sum6.disabled=true;//desactivar input de tipo pago 2

    });
     $("#ocultar2").on( "click", function() {
      $('#target2').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target2').hide(); //muestro mediante clase
      document.getElementById('sum7').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum7.disabled=true;//desactivar selected de tipo pago 3
        sum8.disabled=true;//desactivar input de tipo pago 3

    });
  $("#ocultar3").on( "click", function() {
      $('#target3').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target3').hide(); //muestro mediante clase
      document.getElementById('sum9').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum9.disabled=true;//desactivar selected de tipo pago 4
        sum10.disabled=true;//desactivar input de tipo pago 4

    });
  $("#ocultar4").on( "click", function() {
      $('#target4').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target4').hide(); //muestro mediante clase
      document.getElementById('sum11').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum11.disabled=true;//desactivar selected de tipo pago 5
        sum12.disabled=true;//desactivar input de tipo pago 5

    });
  $("#ocultar5").on( "click", function() {
      $('#target5').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target5').hide(); //muestro mediante clase
      document.getElementById('sum13').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum13.disabled=true;//desactivar selected de tipo pago 6
        sum14.disabled=true;//desactivar input de tipo pago 6

    });
  $("#ocultar6").on( "click", function() {
      $('#target6').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target6').hide(); //muestro mediante clase
      document.getElementById('sum15').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum15.disabled=true;//desactivar selected de tipo pago 7
        sum16.disabled=true;//desactivar input de tipo pago 7

    });
  $("#ocultar7").on( "click", function() {
      $('#target7').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target7').hide(); //muestro mediante clase
      document.getElementById('sum17').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum17.disabled=true;//desactivar selected de tipo pago 8
        sum18.disabled=true;//desactivar input de tipo pago 8

    });
  $("#ocultar8").on( "click", function() {
      $('#target8').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target8').hide(); //muestro mediante clase
      document.getElementById('sum19').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum19.disabled=true;//desactivar selected de tipo pago 9
        sum20.disabled=true;//desactivar input de tipo pago 9

    });
  $("#ocultar9").on( "click", function() {
      $('#target9').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target9').hide(); //muestro mediante clase
      document.getElementById('sum21').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum21.disabled=true;//desactivar selected de tipo pago 10
        sum22.disabled=true;//desactivar input de tipo pago 10

    });
  $("#ocultar10").on( "click", function() {
      $('#target10').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target10').hide(); //muestro mediante clase
      document.getElementById('sum23').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum23.disabled=true;//desactivar selected de tipo pago 11
        sum24.disabled=true;//desactivar input de tipo pago 11

    });
  $("#ocultar11").on( "click", function() {
      $('#target11').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target11').hide(); //muestro mediante clase
      document.getElementById('sum25').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum25.disabled=true;//desactivar selected de tipo pago 12
        sum26.disabled=true;//desactivar input de tipo pago 12

    });
  $("#ocultar12").on( "click", function() {
      $('#target12').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target12').hide(); //muestro mediante clase
      document.getElementById('sum27').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum27.disabled=true;//desactivar selected de tipo pago 13
        sum28.disabled=true;//desactivar input de tipo pago 13

    });
  $("#ocultar13").on( "click", function() {
      $('#target13').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target13').hide(); //muestro mediante clase
      document.getElementById('sum29').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum29.disabled=true;//desactivar selected de tipo pago 14
        sum30.disabled=true;//desactivar input de tipo pago 14

    });
  $("#ocultar14").on( "click", function() {
      $('#target14').hide(); //oculto mediante id
          $('#mostrarinfo').hide(); //oculto mediante id
      $('.target14').hide(); //muestro mediante clase
      document.getElementById('sum31').value=0;//formateo a 0 el campo de segundo medio de pago
      //  mostrar.disabled=false;
        myButton.disabled=true;
        sum31.disabled=true;//desactivar selected de tipo pago 15
        sum32.disabled=true;//desactivar input de tipo pago 15

    });



  });

  $(document).ready(function(){
    $("#mostrar").click(function(){
     // $('#target1').show();
     // $('.target1').show("slow");
     });
    $("#ocultar").click(function(){
  //    $('#target1').hide();
   //   $('.target1').hide("fast");
     });
  });


  // Script para aumentar medios de pago hasta 15 -->

var counter=1;
var cuatro=4;
function addPayment(){
if(counter<15){
  // document.getElementById('target'+ counter).innerHTML += "<input type='radio'>";
    $('#target'+ counter).show(); //muestro mediante id

conteo5=counter+cuatro;
conteo6=conteo5+1;

document.getElementById('sum'+ conteo5).disabled=false;
document.getElementById('sum'+ conteo6).disabled=false;
             myButton.disabled=true;
counter++;
cuatro++;

}
else{
    document.getElementById("mostrar").disabled=true;
     $('#target1').show();

}
sum5.disabled=false;//activar selected de tipo pago 2
sum6.disabled=false;//activar input de tipo pago 2

 document.getElementById("mostrar").disabled=false;

}
//VALIDACION DE NEGATIVOS
// Select your input element.
$(function(){

  $('.validanumericos').keypress(function(e) {
  if(isNaN(this.value + String.fromCharCode(e.charCode))) 

     return false;
  })
  .on("cut copy paste",function(e){
  e.preventDefault();
  });

});


// var theTotal'.$registro2['beb_codigo'].' = 0;
// $("#sumaprod'.$registro2['beb_codigo'].'").click(function() {

// theTotal'.$registro2['beb_codigo'].' = Number(theTotal'.$registro2['beb_codigo'].') + 1;
//    $(".product-count").text(theTotal'.$registro2['beb_codigo'].');  
//       $("#cantidad").val(theTotal'.$registro2['beb_codigo'].');    

// });

</script></div>

<h3><span>Pago </span><button type="button" id="mostrar" class="button-icon" onClick="addPayment()" title="Agregar Modo de pago" ><span class="icon icon-plus"></span></button></h3><ul class="list edit items payment"><!-- ngRepeat: payment in payments -->

<li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label">
<select name="doc_tipopago" id="mpago" required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required ">

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  



</select>

</strong> <span class="symbol">



 <?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?>
<ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span> <input onblur="if(this.value == ''){this.value='0'}" name="ord_totalpago1"  onKeyUp="suma();"  id="sum1" required class="price ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-required validanumericos" min="0" step="any"
 placeholder="Monto" value="<?php echo $preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$totalprop+$row_datosorden['ord_costoenvio']; ?>"  type="number">




 <?php }
else{
?> 

<ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span> <input onblur="if(this.value == ''){this.value='0'}"  name="ord_totalpago1" onKeyUp="suma();"  id="sum2"  required class="price ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-required validanumericos" min="0" step="any" placeholder="Monto" value="<?php echo $preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']; ?>"  type="number" >

 <?php }?>
</div>
</li>


<!-- empieza medio de pago 2 -->
<li class="ng-scope " id="target1"   ><div class="item"><strong class="item-label">
<select name="doc_tipopago2" id="sum6"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum5" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago2" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 3 -->
<li class="ng-scope"  id='target2'><div class="item"><strong class="item-label">
<select name="doc_tipopago3" id="sum8"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum7" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago3" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0"> <button type="button" id="ocultar2" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 4 -->
<li class="ng-scope"  id='target3'><div class="item"><strong class="item-label">
<select name="doc_tipopago4" id="sum10"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum9" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago4" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar3" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 5 -->
<li class="ng-scope"  id='target4'><div class="item"><strong class="item-label">
<select name="doc_tipopago5" id="sum12"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum11" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago5"  placeholder="Monto" required="" type="number" value="0"> <button type="button" id="ocultar4" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 6 -->
<li class="ng-scope"  id='target5'><div class="item"><strong class="item-label">
<select name="doc_tipopago6" id="sum14"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum13" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago6" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar5" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 7 -->
<li class="ng-scope"  id='target6'><div class="item"><strong class="item-label">
<select name="doc_tipopago7" id="sum16"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum15" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago7" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar6" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 8 -->
<li class="ng-scope"  id='target7'><div class="item"><strong class="item-label">
<select name="doc_tipopago8" id="sum18"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum17" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago8" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar7" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 9 -->
<li class="ng-scope"  id='target8'><div class="item"><strong class="item-label">
<select name="doc_tipopago9" id="sum20"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum19" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago9" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar8" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 10 -->
<li class="ng-scope"  id='target9'><div class="item"><strong class="item-label">
<select name="doc_tipopago10" id="sum22"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum21" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago10" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar9" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 11 -->
<li class="ng-scope"  id='target10'><div class="item"><strong class="item-label">
<select name="doc_tipopago11" id="sum24"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum23" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago11" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0"> <button type="button" id="ocultar10" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 12 -->
<li class="ng-scope"  id='target11'><div class="item"><strong class="item-label">
<select name="doc_tipopago12" id="sum26"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum25" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago12" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar11" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 13 -->
<li class="ng-scope"  id='target12'><div class="item"><strong class="item-label">
<select name="doc_tipopago13" id="sum28"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum27" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago13" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar12" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 14 -->
<li class="ng-scope"  id='target13'><div class="item"><strong class="item-label">
<select name="doc_tipopago14" id="sum30"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum29" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago14" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar13" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>

<!-- empieza medio de pago 15 -->
<li class="ng-scope"  id='target14'><div class="item"><strong class="item-label">
<select name="doc_tipopago15" id="sum32"  disabled  required="" class="ng-pristine  ng-untouched  ng-valid  ng-valid-required " >

 <?php
do {  
?>
        <option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?>  
</select>  

</strong><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span><input onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"  id="sum31" disabled required class="price ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required validanumericos" max="9999999" min="0" step="any" name="ord_totalpago15" ng-model="payment.amount" placeholder="Monto" required="" type="number" value="0" > <button type="button" id="ocultar14" class="button-icon button-simple" ng-click="removePayment(payment)"><span class="icon icon-x"></span></button></div></li>


<li ng-repeat="payment in payments" class="ng-scope " id="mostrarinfo"  style="display: none;" >
<div class="input-error ng-scope " ng-if="tipsError"><div><span>Si elige 2 ó más medios de pago debe cuadrar con el total</span></div></div>
</li>

<li ng-repeat="payment in payments" class="ng-scope " id="mostrarinfonoalcanza"  style="display: none;" >
<div class="input-error ng-scope " ng-if="tipsError"><div><span>Los pagos no alcanzan para las propinas</span></div></div>
</li>

<li ng-repeat="payment in payments" class="ng-scope " id="mostrarinfoerror"  style="display: none;" >
<div class="input-error ng-scope " ng-if="tipsError"><div><span ng-message="number" class="ng-scope ">
Debes completar con un número
</span></div></div>
</li>


<!-- termina medio de pago 2 para propina -->





<!-- end ngRepeat: payment in payments --></ul>
<!--<p class="dialog-extra-info ng-hide " ng-show="partialClose || someAdditionsWerePaid"><span class="ng-binding ">Total venta: $120,00</span> <span class="ng-binding ">Restante: $120,00</span></p>--></div></div><div class="dialog-flex" ng-show="totalRemaining"><div class="dialog-content"><div class="total"><span class="ng-binding ">Total a pagar:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><ert-sale-cashback ng-attr-tip="tip" partial-close="partialClose" payments="payments" sale="sale" class="ng-binding  ng-isolate-scope " id="resultadoconprop" ><?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?><?php echo number_format($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$totalprop+$row_datosorden['ord_costoenvio'], 2, ',', '.'); ?><?php }
else{
?><?php echo number_format($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'], 2, ',', '.'); ?><?php }?>
</ert-sale-cashback></strong></div></div><div class="dialog-content aside margined"><div class="cashback"><span>Vuelto:</span> <strong><ert-sale-cashback ng-attr-tip="tip" partial-close="partialClose" payments="payments" sale="sale" class="ng-binding  ng-isolate-scope " ><?php echo $row_obtenervariable['var_moneda']; ?><ert-sale-cashback ng-attr-tip="tip" partial-close="partialClose" payments="payments" sale="sale" class="ng-binding  ng-isolate-scope " id="resultado" >0,00</ert-sale-cashback></ert-sale-cashback></strong></div></div></div>
 <?php }
else{
?> 
<div class="dialog-content" ><p><em><!-- ngIf: isLocalSale() --><span class="ng-scope ">La mesa no contiene adiciones. </span><!-- end ngIf: isLocalSale() --><!-- ngIf: isTakeAwaySale() --></em></p></div>
<input type="hidden" name="doc_tipodocumento" value="NULL" />
<input type="hidden" name="doc_tipopago" value="NULL" />
<input type="hidden" name="doc_tipopago2" value="NULL" />
        <?php }?>


<div class="button-container end"><button id="myButton"  type="submit" <?php 
  if  ($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']<0)
  echo "disabled"; 
else 
 
  echo ""; ?> 
<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>

<?php echo "class='button button-stated status-delivery-sent ng-isolate-scope '"; ?>

<?php
  }
  elseif ($row_datosorden['ord_mostrador']==1) 
 { ?>

<?php echo "class='button button-action ng-isolate-scope'"; ?>
<?php
  }
  else
 { ?>
<?php echo "class='button button-action ng-isolate-scope'"; ?>
  <?php }?>><!-- ngIf: isLocalSale() --><span ng-if="isLocalSale()" class="ng-binding  ng-scope "> <?php
 if ($row_datosorden['ord_codigo']!=$row_datosdoc['ord_codigo'])
{
?>
<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>

Listo para entregar
<?php
  }
  else if ($row_datosorden['ord_mostrador']==1) 
 { ?>

 Cerrar Pedido
 <?php
  }
  else
 { ?>

 Cerrar Mesa <?php echo ObtenerNumeroMesa( $row_datosorden['mes_codigo']); ?>
  <?php }?>


  <?php
}

?></span><!-- end ngIf: isLocalSale() --> <!-- ngIf: isTakeAwaySale() --></button> <button class="button button-light"  data-dismiss="modal">Cancelar</button></div>
 <?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?>
<input onblur="if(this.value == ''){this.value='0'}"   style="display:none"  onKeyUp="suma();" type="number" id="sum1" value="<?php echo ($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'])+$totalprop; ?>">


<input onblur="if(this.value == ''){this.value='0'}"   style="display:none"  onKeyUp="suma();" type="number" id="sum3" value="<?php echo $preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']; ?>" >
  <?php }
else{
?> 
<input onblur="if(this.value == ''){this.value='0'}"   style="display:none"  onKeyUp="suma();" type="number" id="sum1" value="<?php echo $preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']; ?>">
 <?php }?>

<input type="hidden" name="doc_serie" value="1" />
  <input type="hidden" name="doc_numero" value="<?php echo $row_datosdocumentos['doc_numero']+1; ?>" />
  <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>" />
  <input type="hidden" name="doc_fecha" value="<?php  echo $hoyd; ?>" />
   <input type="hidden" name="ord_estado" value="1" />
 <?php
if ($row_datosorden['ord_delivery']==1)
{
?>
     <input type="hidden" name="ord_estadodelivery" value="1" />
      <?php }
else if ($row_datosorden['ord_mostrador']==1){
?> 
    <input type="hidden" name="ord_estadomostrador" value="1" />
      <?php }
else {
?> 

 <?php }?>
  <input type="hidden" name="ord_fechacierre" value="<?php  echo $hoy; ?>" />
  <input type="hidden" name="ord_total" value="<?php echo $preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']; ?>" />
  <input type="hidden" name="MM_update" value="form1" />
  <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>" />
  <input type="hidden" name="MM_insert" value="form1" />
</form></div>

 <?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0)
{
?>

<script type="text/javascript" language="javascript">


</script>


<script>

function suma(){
var sum1 = document.getElementById("sum1");
var sum2 = document.getElementById("sum2");
var sum3 = document.getElementById("sum3");
var sum4 = document.getElementById("sum4");
var sum5 = document.getElementById("sum5");
//EMPIEZA NUEVOS PAGOS HASTA EL 15
var sum7 = document.getElementById("sum7");
var sum9 = document.getElementById("sum9");
var sum11 = document.getElementById("sum11");
var sum13 = document.getElementById("sum13");
var sum15 = document.getElementById("sum15");
var sum17 = document.getElementById("sum17");
var sum19 = document.getElementById("sum19");
var sum21 = document.getElementById("sum21");
var sum23 = document.getElementById("sum23");
var sum25 = document.getElementById("sum25");
var sum27 = document.getElementById("sum27");
var sum29 = document.getElementById("sum29");
var sum31 = document.getElementById("sum31");
//TERMINA NUEVOS PAGOS HASTA EL 15



var div = document.getElementById("resultado");
resultado =  parseFloat(sum1.value) - (parseFloat(sum3.value) + parseFloat(sum4.value) - parseFloat(sum5.value) - parseFloat(sum7.value) - parseFloat(sum9.value) - parseFloat(sum11.value) - parseFloat(sum13.value) - parseFloat(sum15.value) - parseFloat(sum17.value) - parseFloat(sum19.value) - parseFloat(sum21.value) - parseFloat(sum23.value) - parseFloat(sum25.value) - parseFloat(sum27.value) - parseFloat(sum29.value) - parseFloat(sum31.value));
div.innerHTML= parseFloat(resultado).toFixed(2) ;



var div = document.getElementById("resultadoconprop");
resultadoconprop = parseFloat(sum3.value) + parseFloat(sum4.value);
div.innerHTML= parseFloat(resultadoconprop).toFixed(2) ;



var myButton = document.getElementById("myButton");


if (parseFloat(sum1.value)<parseFloat(sum4.value)) {
   myButton.disabled=true;
   $('#mostrarinfonoalcanza').show(); //oculto mediante id
}  else {
   myButton.disabled=false;
      $('#mostrarinfonoalcanza').hide(); //oculto mediante id

}

if (sum5.value <= 0) { // si, se ejecuta

if (resultado>=0) {

  
   myButton.disabled=false;



}  else {
   myButton.disabled=true;

}


}else if(sum5.value >= 0){ // es un else, no se ejecuta
 if ((div.innerHTML==parseFloat(sum1.value)  +  parseFloat(sum5.value) +  parseFloat(sum7.value) +  parseFloat(sum9.value) +  parseFloat(sum11.value) +  parseFloat(sum13.value) +  parseFloat(sum15.value) +  parseFloat(sum17.value) +  parseFloat(sum19.value) +  parseFloat(sum21.value) +  parseFloat(sum23.value) +  parseFloat(sum25.value) +  parseFloat(sum27.value) +  parseFloat(sum29.value) +  parseFloat(sum31.value))) {
    myButton.disabled=false;
      $('#mostrarinfo').hide(); //oculto mediante id

}  else {
    myButton.disabled=true;
      $('#mostrarinfo').show(); //oculto mediante id
}
}




}




//RESETEAR PROPINA
  $("#resetprop").click(function(){
     myButton.disabled=true;
    $("#sum4").val("0");
     $("#sum1").val("0");
   //  div.innerHTML= parseFloat(resultadoconprop).toFixed(2) ;
     //$('#resultadoconprop').val(parseFloat(resultadoconprop).toFixed(2));

    var getVal = $("#sum3").val();
    $("#resultadoconprop").html(parseFloat(getVal).toFixed(2));
      $("#resultado").html(parseFloat(0).toFixed(2));
        $("#nIgv .price").html(parseFloat(0).toFixed(2));
      $("#nIgv2 .price").html(parseFloat(0).toFixed(2));
      //    $('#targetpropinas').show(); //oculto mediante id
  });



</script>
  <?php }
else{
?> 
<script>
 
 
function suma(){
var sum1 = document.getElementById("sum1");
var sum2 = document.getElementById("sum2");
var sum5 = document.getElementById("sum5");
//EMPIEZA NUEVOS PAGOS HASTA EL 15
var sum7 = document.getElementById("sum7");
var sum9 = document.getElementById("sum9");
var sum11 = document.getElementById("sum11");
var sum13 = document.getElementById("sum13");
var sum15 = document.getElementById("sum15");
var sum17 = document.getElementById("sum17");
var sum19 = document.getElementById("sum19");
var sum21 = document.getElementById("sum21");
var sum23 = document.getElementById("sum23");
var sum25 = document.getElementById("sum25");
var sum27 = document.getElementById("sum27");
var sum29 = document.getElementById("sum29");
var sum31 = document.getElementById("sum31");
//TERMINA NUEVOS PAGOS HASTA EL 15

var div = document.getElementById("resultado");

resultado =  parseFloat(sum2.value) - (parseFloat(sum1.value) - parseFloat(sum5.value) - parseFloat(sum7.value) - parseFloat(sum9.value) - parseFloat(sum11.value) - parseFloat(sum13.value) - parseFloat(sum15.value) - parseFloat(sum17.value) - parseFloat(sum19.value) - parseFloat(sum21.value) - parseFloat(sum23.value) - parseFloat(sum25.value) - parseFloat(sum27.value) - parseFloat(sum29.value) - parseFloat(sum31.value));


div.innerHTML= parseFloat(resultado).toFixed(2) ;
var myButton = document.getElementById("myButton");


if (sum5.value <= 0) { // si, se ejecuta
if (resultado>=0) {
   myButton.disabled=false;
}  else {
   myButton.disabled=true;
}
}else if(sum5.value >= 0){ // es un else, no se ejecuta
 if ((div.innerHTML==0)) {
    myButton.disabled=false;
      $('#mostrarinfo').hide(); //oculto mediante id
}  else {
    myButton.disabled=true;
      $('#mostrarinfo').show(); //oculto mediante id
}
}





}

</script>

 <?php }?>


<?php
mysql_free_result($datosdocumentos);
?>
