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
  $updateSQL = sprintf("UPDATE orden SET ord_estado=%s, ord_total=%s, ord_propina=%s, ord_fechacierre=%s  WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['ord_estado'], "text"),
                       GetSQLValueString($_POST['ord_total'], "double"),
                       GetSQLValueString($_POST['ord_propina'], "double"),
                       GetSQLValueString($_POST['ord_fechacierre'], "date"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  


  $updateGoTo = "index.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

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
$query_datoscarrito = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."' and ordenproducto.orp_eliminadoporusuario=0";
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);


 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE   ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."'  AND ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=1";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);




 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2c = "SELECT * FROM ordenproducto WHERE   ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."' ";
$datoscarrito2c = mysql_query($query_datoscarrito2c, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2c = mysql_fetch_assoc($datoscarrito2c);
$totalRows_datoscarrito2c = mysql_num_rows($datoscarrito2c);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdoc = "SELECT * FROM documento WHERE documento.ord_codigo='".$row_datosorden['ord_codigo']."'";
$datosdoc = mysql_query($query_datosdoc, $conexion_restaurant) or die(mysql_error());
$row_datosdoc = mysql_fetch_assoc($datosdoc);
$totalRows_datosdoc = mysql_num_rows($datosdoc);



$varDato_datosproductosdetalle = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosproductosdetalle = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosproductosdetalle = sprintf("SELECT * FROM orden WHERE mes_codigo=%s", GetSQLValueString($varDato_datosproductosdetalle, "int"));
$datosproductosdetalle = mysql_query($query_datosproductosdetalle, $conexion_restaurant) or die(mysql_error());
$row_datosproductosdetalle = mysql_fetch_assoc($datosproductosdetalle);
$totalRows_datosproductosdetalle = mysql_num_rows($datosproductosdetalle);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultausudel = "SELECT * FROM usuario WHERE usu_repartidor=1 ORDER BY usuario.usu_login ASC";
$consultausudel = mysql_query($query_consultausudel, $conexion_restaurant) or die(mysql_error());
$row_consultausudel = mysql_fetch_assoc($consultausudel);
$totalRows_consultausudel = mysql_num_rows($consultausudel);





?>
<ert-show-sale-items class="sales-view ng-isolate-scope " sale="sale"><ul class="list show items stated additions"><!-- ngRepeat: addition in sale.additions -->
 <!-- MUESTRA EL MODAL PARA ELIMINAR COSTO DELIVERY -->
<script>
$(document).ready(function() {
    $('a[data-confirmeen]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModali').length) {
            $('body').append('<div class="modal " id="dataConfirmModali" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro desea cancelar este costo de envío?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOKi">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModali').find('.modal-body').text($(this).attr('data-confirmeen'));
        $('#dataConfirmOKi').attr('href', href);
        $('#dataConfirmModali').modal({show:true});
        return false;
    });
});
</script>
 <!-- MUESTRA EL MODAL PARA ELIMINAR DESCUENTO -->
<script>
$(document).ready(function() {
    $('a[data-confirmeede]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModale').length) {
            $('body').append('<div class="modal " id="dataConfirmModale" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro desea cancelar este descuento?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOKe">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModale').find('.modal-body').text($(this).attr('data-confirmeede'));
        $('#dataConfirmOKe').attr('href', href);
        $('#dataConfirmModale').modal({show:true});
        return false;
    });
});
</script>
<!-- MUESTRA EL MODAL PARA ELIMINAR BEBIDAS Y PLATOS -->
  <div id="div-resultseliminarp"></div>
  <div id="div-resultseliminar"></div>
  <!-- MUESTRA EL MODAL PARA AGREGAR INGREDIENTES -->
  <div id="div-resultsagregaringredientep"></div>
  <div id="div-resultsagregaringrediente"></div>
<!-- MUESTRA EL MODAL PARA MOSTRAR CLIENTES -->
  <div id="div-resultsclientes"></div>

<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
 <?php   $preciototal = 0;?>
 <?php   $preciocarro = 0;?>
  <?php   $precioadiciones = 0;?>

<!-- carrito lista activo -->
  <?php if ($row_datoscarrito) {  do { ?>
    <li  class="addition ng-scope   <?php 
  if ($row_datoscarrito['orp_eliminadoporusuario']==1 )
  echo "canceled"; 
else 
  echo ""; ?>">
    <div class="item">

<?php if ($row_obtenervariable['var_estadoscocinakds'] == 1): ?>
    <div class="addition-status-buttons ng-scope">
<?php if ($row_datoscarrito['orp_preparacion'] == 0): ?>
        <button class="button-icon ng-scope button-simple" disabled>
            <img 

                src="imagenes/cocinakds/icon-status-pending-87676206a9.svg" 
                alt="Pendiente de preparación" 
                title="Pendiente de preparación" 

                class="icon ng-scope">
        </button>
        <?php endif; ?>

        <?php if ($row_datoscarrito['orp_preparacion'] == 1): ?>
        <button class="button-icon ng-scope button-simple" disabled>
            <img 

                src="imagenes/cocinakds/icon-status-in-course-c7e55ce7c9.svg" 
                alt="En preparación" 
                title="En preparación" 

                class="icon ng-scope">
        </button>
        <?php endif; ?>

               <?php if ($row_datoscarrito['orp_preparacion'] == 2 && $row_datoscarrito['orp_entregado'] == 0): ?>
        <button class="button-icon ng-scope button-stated item-status-ready"  onclick="verDetalleCocinakds(/<?php echo $row_datoscarrito['orp_codigo']; ?>/)">
            <img 

                src="imagenes/cocinakds/icon-status-ready-simple-acd41fda5e.svg" 
                alt="Terminado" 
                title="Terminado" 

                class="icon ng-scope">
        </button>
        <?php endif; ?>

                   <?php if ($row_datoscarrito['orp_preparacion'] == 2 && $row_datoscarrito['orp_entregado'] == 1): ?>
        <button class="button-icon ng-scope  button-simple "  disabled="disabled">
            <img 

                src="imagenes/cocinakds/icon-status-served-9ec5e6bec8.svg" 
                alt="Entregado" 
                title="Entregado" 

                class="icon ng-scope ">
        </button>
        <?php endif; ?>
    </div>
<?php endif; ?>



    <span class="count ng-binding "><?php echo $row_datoscarrito['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding " ><?php  if ($row_datoscarrito['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito['beb_codigo']);}?></span>
     <!-- ADICIONAR INGREDIENTES --><a  onclick="verDetalleAgregarIngredientep(/<?php echo $row_datoscarrito["orp_codigo"]; ?>/)" ><button title="Adicionar" class="button-icon button-simple ng-scope  ng-isolate-scope  " ><span  class="icon icon-plus"></span></button></a><!-- end ADICIONAR INGREDIENTES  -->
     </strong>

     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datoscarrito['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito['beb_codigo']), 2, ',', '.');}?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['pla_codigo']!="") {  $preciocarro =$row_datoscarrito['orp_precio'];} else  $preciocarro = $row_datoscarrito['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?>
     </span><?php
if ($row_obtenervariable['var_impresion']==0)
{
?>

<?php
  }
  else 
 { ?>

<label class="checkbox setting"> 

    
<input  name="orp_codigo"  onclick="verDetalleImpresion(/<?php echo $row_datoscarrito['orp_codigo']; ?>/)"  type="checkbox" <?php 
  if ($row_datoscarrito['orp_impresion']==0 )
  echo "checked='checked'"; 
else 
  echo ""; ?>  value="<?php echo $row_datoscarrito['orp_codigo']; ?>"><span class="ng-binding "> <div id="contenidoAjax"></div></span>



</label>
<?php }?>
<!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolCancelarAdiciones($_SESSION['MM_IdRol']) == "1"){ 
?>
 <!-- ngIf: !disableCancellation --><a  onclick="verDetalleEliminar<?php  if ($row_datoscarrito['pla_codigo']!="") { echo 'p';} else{ }?>(/<?php echo $row_datoscarrito["orp_codigo"]; ?>/)" ><button  class="button-icon button-simple ng-scope  ng-isolate-scope  "  ert-can="cancel_additions" ng-class="{ loading: isAdditionInProgress(addition) }" ng-click="cancelAddition(addition)" ng-disabled="cancelAdditionDisabled(addition)" ng-if="!disableCancellation"><span  class="icon icon-x"></span></button></a><!-- end ngIf: !disableCancellation -->
<?php
} 
?>
<!-- PERMISOS DE ROLES  -->

</div><div class="addition-comment ng-hide <?php if ($row_obtenervariable['var_estadoscocinakds'] == 1): ?>addition-with-buttons<?php endif; ?>" ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarrito['orp_descripcion']; ?> <?php

if (isset($row_datoscarrito['orp_textodelete']))
{
?><span class="ng-binding   ">- CANCELADO: <?php echo $row_datoscarrito['orp_textodelete']; ?> </span><?php }
else{
?>  <?php }?></p></div>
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
  	<li ng-repeat="comboAddition in addition.comboAdditions" class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic['ing_codigo']); ?></span></strong> <span class="price ng-binding "><?php if (isset($row_datoscarritoadic['adi_costo']) && $row_datoscarritoadic['adi_costo']!=NULL && $row_datoscarritoadic['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic));}
    else  echo  "" ?>
  	</ul></li>
      <?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal + $precioadiciones + $row_datoscarrito['orp_precio'];} else{$preciototal =  $preciototal + $precioadiciones +  $row_datoscarrito['orp_precio']; }?>
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  -->      
<?php if  ($row_datoscarrito['pla_codigo']!="") {  $precioadiciones =  $row_datoscarritoadicsuma['suma'];} else   $precioadiciones =   $row_datoscarritoadicsuma['suma'];?>
<!-- echo number_format($precioadiciones, 2, ',', '.'); --> 
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  --> 
    <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));}
    else  echo  "" ?>
<!-- carrito lista activo -->

<!-- carrito lista eliminados -->
<?php if ($row_datoscarrito2) {  do { ?>
    <li class="ng-scope  canceled">
    <div class="item">

<?php if ($row_obtenervariable['var_estadoscocinakds'] == 1): ?>
    <div class="addition-status-buttons ng-scope">
<?php if ($row_datoscarrito2['orp_preparacion'] == 0): ?>
        <button class="button-icon ng-scope button-simple" disabled>
            <img 

                src="imagenes/cocinakds/icon-status-pending-87676206a9.svg" 
                alt="Pendiente de preparación" 
                title="Pendiente de preparación" 

                class="icon ng-scope">
        </button>
        <?php endif; ?>

        <?php if ($row_datoscarrito2['orp_preparacion'] == 1): ?>
        <button class="button-icon ng-scope button-simple" disabled>
            <img 

                src="imagenes/cocinakds/icon-status-in-course-c7e55ce7c9.svg" 
                alt="En preparación" 
                title="En preparación" 

                class="icon ng-scope">
        </button>
        <?php endif; ?>

               <?php if ($row_datoscarrito2['orp_preparacion'] == 2 && $row_datoscarrito2['orp_entregado'] == 0): ?>
        <button class="button-icon ng-scope button-stated item-status-ready"  onclick="verDetalleCocinakds(/<?php echo $row_datoscarrito2['orp_codigo']; ?>/)">
            <img 

                src="imagenes/cocinakds/icon-status-ready-simple-acd41fda5e.svg" 
                alt="Terminado" 
                title="Terminado" 

                class="icon ng-scope">
        </button>
        <?php endif; ?>

                   <?php if ($row_datoscarrito2['orp_preparacion'] == 2 && $row_datoscarrito2['orp_entregado'] == 1): ?>
        <button class="button-icon ng-scope  button-simple "  disabled="disabled">
            <img 

                src="imagenes/cocinakds/icon-status-served-9ec5e6bec8.svg" 
                alt="Entregado" 
                title="Entregado" 

                class="icon ng-scope ">
        </button>
        <?php endif; ?>
    </div>
<?php endif; ?>



    <span class="count ng-binding "><?php echo $row_datoscarrito2['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding ">
     <?php  if ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="") echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);?>
    <?php   if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="") echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if   ($row_datoscarrito2['pla_codigo']!="" && $row_datoscarrito2['beb_codigo']=="")  echo number_format(ObtenerNombrePrecio ($row_datoscarrito2['pla_codigo']), 2, ',', '.');?>
     <?php  if ($row_datoscarrito2['beb_codigo']!="" && $row_datoscarrito2['pla_codigo']=="")  echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito2['beb_codigo']), 2, ',', '.');?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  $preciocarro =$row_datoscarrito2['orp_precio'];} else  $preciocarro = $row_datoscarrito2['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><button disabled class="button-icon button-simple ng-scope  ng-isolate-scope" ert-can="cancel_additions" ng-class="{ loading: isAdditionInProgress(addition) }" ng-click="cancelAddition(addition)" ng-disabled="cancelAdditionDisabled(addition)" ng-if="!disableCancellation"><span   class="icon icon-x"></span></button><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide <?php if ($row_obtenervariable['var_estadoscocinakds'] == 1): ?>addition-with-buttons<?php endif; ?>" ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarrito2['orp_descripcion']; ?> <?php
// muestro cuando no hay ingredientes relacionados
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
    else  echo  "" ?>  	</ul></li>
      
    <?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2));}
    else  echo  "" ?>
<!-- carrito lista eliminados -->

 <?php
if (isset($row_datosorden['ord_descuento']) )
{
?>
<li class="bill-subtotal  " ng-show="sale.discounts.length"><div class="item"><span class="item-label">Subtotal</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal+$precioadiciones, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><button class="button-icon button-simple ng-scope " disabled="disabled" ng-if="!disableCancellation"><span class="icon icon-empty"></span></button><!-- end ngIf: !disableCancellation --></div></li>
<li class="bill-modifier ng-scope " ><div class="item"><span class="item-label ng-binding ">Descuento  <?php
if (isset($row_datosorden['ord_porcentaje']) )
{
?><?php echo number_format($row_datosorden['ord_porcentaje'], 2, ',', '.'); ?> %<?php
}

?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?>-<?php echo number_format($row_datosorden['ord_descuento'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><a data-confirmeede="Are you sure you want to delete?" href="descuento-eliminar.php?recordID=<?php echo $row_datosorden["ord_codigo"]; ?>&mes_codigo=<?php echo $row_datosorden["mes_codigo"]; ?>"><button  class="button-icon button-simple ng-scope  ng-isolate-scope  " "><span class="icon icon-x"></span></button></a><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>


 <?php
if (isset($row_datosorden['ord_costoenvio']) )
{
?>


<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Costo de envío </span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_costoenvio'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><a  data-confirmeen="Are you sure you want to delete?" href="costoenvio-eliminar.php?recordID=<?php echo $row_datosorden["ord_codigo"]; ?>&mes_codigo=<?php echo $row_datosorden["mes_codigo"]; ?>"><button class="button-icon button-simple ng-scope  ng-isolate-scope  " ><span class="icon icon-x"></span></button></a><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>

  <!-- end ngRepeat: addition in sale.additions --><!-- end ngRepeat: addition in sale.additions --><!-- ngRepeat: discount in sale.discounts --></ul></ert-show-sale-items>


<script type="text/javascript"> function rellenar(campo1,campo2){ 

ptotal = "<?php echo $preciototal+$precioadiciones; ?>";
    //Obtenemos el valor del campo nombre
    var pptotal = ptotal;
  a = document.getElementById(campo1).value; iva = a*pptotal/100; total = parseFloat(iva); document.getElementById(campo2).value = total; } </script> 
<div id="respuesta-descuento" style="display:none">    
<form action="<?php echo $editFormAction; ?>" method="post" name="form4" id="form4" ><ul class="list edit items stated additions"><!-- ngRepeat: discount in discounts[sale.id] --><li class="bill-modifier status-new ng-scope " ng-repeat="discount in discounts[sale.id]"><div class="item"><div class="item-label"><span>Descuento:</span> <input name="ord_porcentaje" id="ord_porcentaje" value="" onkeyup="rellenar('ord_porcentaje','ord_descuento')" class="percent ng-pristine   ng-valid  ng-isolate-scope  ng-empty ng-valid-min ng-valid-max  ng-touched  " max="100" min="1" step="any"  placeholder="Porcent." type="number"> <span class="symbol">%</span></div><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span> <input class="price ng-pristine  ng-untouched   ng-isolate-scope  ng-empty ng-valid-min ng-invalid ng-invalid-required  " step="any"  min="0"  placeholder="Monto" required="" value="<?php echo $row_datosorden['ord_descuento']; ?>" type="number" name="ord_descuento" id="ord_descuento"></div></li><!-- end ngRepeat: discount in discounts[sale.id] --></ul><div class="button-container status-new  " ng-show="discounts[sale.id].length"><ert-button class="button-action ng-isolate-scope " ><button class="button ng-isolate-scope " ert-focus="focus" ng-class="{ loading: inProgress }" ng-click="onButtonClick()"  ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button></ert-button><ert-button class="button-light ng-isolate-scope " ><a ref="#" id="alternar-respuesta-descuento2" class="button ng-isolate-scope " ert-focus="focus"  ><ng-transclude><span class="ng-scope ">Cancelar</span></ng-transclude></a></ert-button></div>   

<input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">



  <input type="hidden" name="MM_update" value="form4">

 </form>
  </div>
  
<ert-sale-total sale="sale" class="ng-isolate-scope "><div class="total"><span>Total:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal+$precioadiciones-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'], 2, ',', '.'); ?></strong></div></ert-sale-total>
      <?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2"){ 
?>







<div class="button-container ">



<div class="opposite ng-isolate-scope" ert-can="create_discounts"><ert-icon-add-discount disabled="disabledAddDiscount(sale)" sale="sale" class="ng-isolate-scope"><button  id="alternar-respuesta-descuento" <?php if ($row_datosorden['ord_codigo']==$row_datoscarrito2c['ord_codigo']){?>  <?php }else{?> disabled="disabled" <?php }?> class="button-icon" ert-add-pending-discount="" ng-disabled="disabled" title="Agregar Descuento"><span class="icon icon-discount"></span></button></ert-icon-add-discount></div>

<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
<!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolCerrarMesa($_SESSION['MM_IdRol']) == "1"){ 
?>
 <?php
 if ($row_datosorden['ord_codigo']!=$row_datosdoc['ord_codigo'])
{
?>
<?php
if ($row_datosorden['ord_delivery']==0) 
{
?>
  <button type="button" class="button ng-binding  ng-isolate-scope  "  data-loading-text="Cargando..." data-toggle="modal" data-target="#myModal"><span class="h1-icon icon-linecons-lock"></span>
<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>

 Cerrar Pedido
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
</button>



<?php
  }
  else 
 { ?>

<div class=""><ert-button class="button-stated status-delivery-sent ng-isolate-scope " disabled="markAsSentDisabled(sale)" on-click="tryMarkAsSent(sale)"><button  type="button" <?php if ($row_datosorden['ord_codigo']==$row_datoscarrito2c['ord_codigo']){?>  <?php }else{?> disabled="disabled" <?php }?> class="button ng-isolate-scope "  data-loading-text="Cargando..." data-toggle="modal" data-target="#myModal"><ng-transclude>Listo para entregar</ng-transclude></button></ert-button></div>
  <?php }?>


  <?php
}

?>


<?php
} 
?>
<!-- PERMISOS DE ROLES  -->
</form>

<?php
} 
?>
</div>
<!--Empieza validacion de actualizar deliver -->
<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>

<br>
<h3><span>Detalles del envío </span></h3>
<form action="<?php echo $editFormAction; ?>" method="post" name="formeditadelivery" id="formeditadelivery">
<ul class="list edit"><li ng-hide="deliverymenEmpty()"><label><span>Repartidor </span><select class="shy ng-pristine   ng-valid  ng-not-empty  ng-touched  " name="usu_codigo" id="usu_codigo"><option value="0" class="">Ninguno</option>

<?php
do {  
?>

            <option value="<?php echo $row_consultausudel['usu_codigo']?>" <?php if (!(strcmp($row_consultausudel['usu_codigo'], htmlentities($row_datosproductosdetalle['usu_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo ObtenerNombreUsuario($row_consultausudel['usu_codigo'])?></option>

        <?php
} while ($row_consultausudel= mysql_fetch_assoc($consultausudel));
  $rows = mysql_num_rows($consultausudel);
  if($rows > 0) {
      mysql_data_seek($consultausudel, 0);
    $row_consultausudel= mysql_fetch_assoc($consultausudel);
  }
?>



</select></label></li><li><label><span>Tiempo estimado </span><select  name="ord_timedelivery" id="ord_timedelivery" class="shy ng-pristine   ng-valid  ng-not-empty  ng-touched  " ng-model="actualEstimatedTime" ng-options="dt.id as dt.value for dt in deliveryTimeValues"><option value="" class="">Sin estimación</option>

         <option value="<?php echo $row_datosproductosdetalle['ord_timedelivery']?>" <?php if (!(strcmp($row_datosproductosdetalle['ord_timedelivery'], htmlentities($row_datosproductosdetalle['ord_timedelivery'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_datosproductosdetalle['ord_timedelivery']?> minutos</option>


<option label="10 minutos" value="10">10 minutos</option><option label="20 minutos" value="20">20 minutos</option><option label="30 minutos" value="30">30 minutos</option><option label="40 minutos" value="40">40 minutos</option><option label="50 minutos" value="50">50 minutos</option><option label="1 hora" value="60">1 hora</option><option label="1 hora y media" value="90">1 hora y media</option><option label="2 horas" value="120">2 horas</option><option label="2 horas y media" value="150">2 horas y media</option><option label="3 horas" value="180">3 horas</option><option label="3 horas y media" value="210">3 horas y media</option><option label="4 horas" value="240">4 horas</option><option label="6 horas" value="360">6 horas</option><option label="12 horas" value="720">12 horas</option><option label="24 horas" value="1440">24 horas</option><option label="48 horas" value="2880">48 horas</option></select></label></li>


<li><label><span>Costo de envío </span><input name="ord_costoenvio" id="ord_costoenvio" class="price ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-valid-max ng-invalid ng-invalid-required   ng-touched  " placeholder="Monto" step="any"  type="number" value="<?php echo htmlentities($row_datosproductosdetalle['ord_costoenvio'], ENT_COMPAT, 'utf-8'); ?>"></label></li>

</ul>

<div class="button-container status-new  " ng-show="discounts[sale.id].length"><ert-button class="button-action ng-isolate-scope " ><button class="button ng-isolate-scope " id="myButtone"  data-loading-text="Cargando..."  autocomplete="on"  ><ng-transclude><span class="ng-scope ">Guardar</span></ng-transclude></button>
</div>   
<input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">

  <input type="hidden" name="MM_update" value="formeditadelivery">
</form>

<script type="text/javascript" language="javascript">

function activarBotone() {
    if(verificare()) {
        myButtone.disabled=false
    }
    else {
        myButtone.disabled=true
    }
}

function verificare() {


        
    return true;


}

var myButtone = document.getElementById("myButtone");
myButtone.disabled = true;
var usu_codigo = document.formeditadelivery.usu_codigo;
var ord_timedelivery = document.formeditadelivery.ord_timedelivery;
var ord_costoenvio = document.formeditadelivery.ord_costoenvio;

usu_codigo.onchange = ord_timedelivery.onchange = ord_costoenvio.onkeyup = activarBotone;


</script>
<?php
  }
  else 
 { ?>


  <?php }?>
<!-- Termina validacion de delivery-->



<!-- Modal de carrito-->
<div class="modal " id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-left: 0!important;">
  <div class="modal-dialog overlay" role="document" style="padding-left: 0!important;">
    
  
       <?php include("generar-comprobante-modal.php"); ?>

     
    </div>
  </div>
</div>


<!-- Modal de platos y bebidas-->
<div class="modal " id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-left: 0!important;">
  <div class="modal-dialog overlay" role="document" style="padding-left: 0!important;">
    
    <?php include("generar-comprobante-modal-productos.php"); ?>
       

     
    </div>
  </div>
</div>


<script type="text/javascript">
// jQuery
$(document).ready(function(){ 
   $('#alternar-respuesta-descuento').on('click',function(){
      $('#respuesta-descuento').toggle();
   });
});
</script>
<script type="text/javascript">
// jQuery
$(document).ready(function(){ 
   $('#alternar-respuesta-descuento2').on('click',function(){
      $('#respuesta-descuento').toggle();
   });
});
                    $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });


$(document).ready(function(){ 
   $('#select1').on('click',function(){
        $("#myButton").removeClass("loading");
   });
});

$(document).ready(function(){ 
   $('#sum4').on('keyup',function(){
        $("#myButton").removeClass("loading");
   });
});
</script>
<?php
mysql_free_result($datoscarrito);

mysql_free_result($datosdoc);
mysql_free_result($datosorden);
?>
