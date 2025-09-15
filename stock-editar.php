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



$varDato_datosproductosdetalle = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosproductosdetalle = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosproductosdetalle = sprintf("SELECT * FROM bebida WHERE beb_codigo=%s and beb_estado=1", GetSQLValueString($varDato_datosproductosdetalle, "int"));
$datosproductosdetalle = mysql_query($query_datosproductosdetalle, $conexion_restaurant) or die(mysql_error());
$row_datosproductosdetalle = mysql_fetch_assoc($datosproductosdetalle);
$totalRows_datosproductosdetalle = mysql_num_rows($datosproductosdetalle);


$varDato_datosbebidas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosbebidas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosbebidas = sprintf("SELECT * FROM bebida WHERE bebida.beb_codigo= %s and beb_control=1 and beb_estado=1", GetSQLValueString($varDato_datosbebidas, "int"));
$datosbebidas = mysql_query($query_datosbebidas, $conexion_restaurant) or die(mysql_error());
$row_datosbebidas = mysql_fetch_assoc($datosbebidas);
$totalRows_datosbebidas = mysql_num_rows($datosbebidas);

$varDato_datosingredientesproducto = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproducto = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproducto  = sprintf("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo=%s", GetSQLValueString($varDato_datosingredientesproducto , "int"));
$datosingredientesproducto = mysql_query($query_datosingredientesproducto, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproducto = mysql_fetch_assoc($datosingredientesproducto);
$totalRows_datosingredientesproducto = mysql_num_rows($datosingredientesproducto);


$varDato_datosingredientesproductomenor = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproductomenor  = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = sprintf("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo=%s and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1", GetSQLValueString($varDato_datosingredientesproductomenor  , "int"));
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );

$varDato_datosingredientesproductomenoringre = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproductomenoringre  = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenoringre   = sprintf("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo=%s and ing_control=1 AND ing_stocktotal!='NULL'", GetSQLValueString($varDato_datosingredientesproductomenoringre  , "int"));
$datosingredientesproductomenoringre  = mysql_query($query_datosingredientesproductomenoringre , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenoringre  = mysql_fetch_assoc($datosingredientesproductomenoringre );
$totalRows_datosingredientesproductomenoringre  = mysql_num_rows($datosingredientesproductomenoringre );
?>
 <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span><?php echo $row_datosbebidas['beb_nombre']; ?></span></h2>
  <?php if ($totalRows_datosbebidas > 0) { // Show if recordset not empty ?>

    <?php $varDato_datosingredientesproductomenor2 = "0";
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorbeb2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo=".$row_datosbebidas['beb_codigo']." and ing_control=1 and  ing_stocktotal<=0 ";
$datosingredientesproductomenorbeb2  = mysql_query($query_datosingredientesproductomenorbeb2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorbeb2  = mysql_fetch_assoc($datosingredientesproductomenorbeb2 );
$totalRows_datosingredientesproductomenorbeb2  = mysql_num_rows($datosingredientesproductomenorbeb2 ); ?>


<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post" onsubmit="javascript:return validaralta();">
<section>
<ul class="list edit">
<li><label><span>Disponibilidad </span><?php
// muestro cuando si hay ingredientes relacionados
if (isset($row_datosbebidas['beb_stocktotal']))
{
?>

<strong><span class="ng-binding "><?php echo $row_datosbebidas['beb_stocktotal']; ?> unid.</span></strong><em ng-show="shouldShowInStock()">(en stock) </em>




<?php }
else{
?> 


<?php if ($row_datosbebidas["beb_stocktotal"]==NULL && $row_datosingredientesproductomenor['beb_codigo']==$row_datosbebidas["beb_codigo"])  { ?>

<?php if($row_datosingredientesproductomenorbeb2 ) { do { ?>

<?php 
$resultadostock=intval($row_datosingredientesproductomenorbeb2['ing_stocktotal']/$row_datosingredientesproductomenorbeb2['ipr_cantidad']);
 ?> 
 <?php if ($row_datosingredientesproductomenorbeb2['ing_stocktotal']>0 )  { ?>
  <strong><span class="ng-binding "><?php echo "0 ";echo "unid."; ?></span></strong><em ng-show="shouldShowToPrepare()" class="ng-hide ">(a preparar)</em>




<?php }
else{
?>
 <strong><span class="ng-binding "><?php echo "0 ";echo "unid."; ?></span></strong><em ng-show="shouldShowToPrepare()" class="ng-hide ">(a preparar)</em>

 <?php }?>

<?php } while ($row_datosingredientesproductomenorbeb2  = mysql_fetch_assoc($datosingredientesproductomenorbeb2 )); }
    else  echo  "<strong><span class='ng-binding '>",intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad']))," unid.","</span></strong><em  class='ng-hide'>(a preparar)</em>"; ?>
<?php }
else{
?>

<?php echo "-"; ?>
 <?php }?> 

 <?php }?>

</label></li>


<li><label><span>Stock </span>

<input name="beb_stocktotal" class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-max ng-valid-maxlength " max="999999.999" maxlength="10" value="<?php echo htmlentities($row_datosbebidas['beb_stocktotal'], ENT_COMPAT, ''); ?>" type="number" id="beb_stocktotal"> <span class="append ng-binding ">unid.</span></label><!-- ngIf: form.stock.$dirty --></li><li><label><span>Stock Mínimo </span><input class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-max ng-valid-maxlength " max="999999.999" maxlength="10" name="beb_stockminimo" value="<?php echo htmlentities($row_datosbebidas['beb_stockminimo'], ENT_COMPAT, ''); ?>"  class="form-control" id="beb_stockminimo"  type="number"> <span class="append ng-binding ">unid.</span></label><!-- ngIf: form.minStock.$dirty --></li>
<li><label><span>Permitir vender sin disponibilidad </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['beb_vender']==1 )
  echo "Si"; 
else 
  echo "No"; ?></strong></label></li>

</ul>
  <div class="button-container outdent"><ert-button class="button-action ng-isolate-scope " disabled="acceptDisabled()" on-click="onAccept()">
 <?php if (isset($row_datosingredientesproducto['beb_codigo']))  {   ?>
   <script>
$(document).ready(function() {
    $('button[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');


        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmar </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form   class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><div ng-show="stockDelta() > 0" class="ng-scope   "><p><strong>¡Bajará el stock de ingredientes!</strong></p><p>Al <strong>aumentar</strong> el stock de este producto, disminuirá el stock de sus ingredientes.</p><p>En caso <strong>deje vacio los campos</strong>, el stock de sus ingredientes se mantendrán.</p></div><p class="ng-scope ">¿Desea continuar?</p></div></div><div class="button-container"><button  name="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal">Aceptar</button> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
            $("button[name=aceptas]").click(function(){
    $(document).ready(function(){
            document.getElementById("myButton").click();
        });

    });
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
<button   data-confirm="Are you sure you want to delete?" class="button button-action" data-loading-text="Cargando..." ><ng-transclude><span class="ng-scope " >Guardar</span></ng-transclude></button>
<button style="display:none" type="submit" id="myButton"   class="button button-action"  ><ng-transclude><span class="ng-scope " >Guardar</span></ng-transclude></button>
  <?php }
else{
?> 

 <button class="button ng-isolate-scope " type="submit" id="myButton"    data-loading-text="Cargando..." ><ng-transclude>Guardar</ng-transclude></button>

     <?php }?>

 </ert-button><ert-button class="button-light ng-isolate-scope " on-click="onCancel()"></ert-button></div>
    


<?php
// muestro cuando si hay ingredientes relacionados
if (isset($row_datosingredientesproducto['beb_codigo']))
{
?>



<div ng-if="product.proportions.length" class="ng-scope "><h3><span>Ingredientes </span></h3><section><ert-product-proportions product="product" class="ng-isolate-scope ">



<ul class="list show items ingredients"><!-- ngRepeat: proportion in product.proportions -->
  <?php if($row_datosingredientesproducto) { do { ?>
<li ng-repeat="proportion in product.proportions" class="ng-scope "><div class="item"><strong class="item-label"><a class="link ng-binding "  href="ingredientes.php?categoriaingrediente=<?php echo $row_datosingredientesproducto['cin_codigo']; ?>&recordID=<?php echo $row_datosingredientesproducto['ing_codigo']; ?>"><?php echo ObtenerNombreIngrediente($row_datosingredientesproducto['ing_codigo']); ?> </a></strong><span class="measure ng-binding  "><?php echo $row_datosingredientesproducto['ipr_cantidad']; ?> </span><span class="symbol ng-binding "><?php echo ObtenerNombreUnidad($row_datosingredientesproducto['uni_codigo']); ?></span>



</div></li>

<?php } while ($row_datosingredientesproducto = mysql_fetch_assoc($datosingredientesproducto)); }
    else  echo  "" ?>
<!-- end ngRepeat: proportion in product.proportions --><!-- ngRepeat: proportion in product.productProportions --><!-- ngRepeat: comboGroup in product.comboGroups --></ul>


<?php if($row_datosingredientesproductomenoringre ) { do { ?>
  <input type="hidden" name="MM_update" value="form1" />



        <input type="hidden" name="mos_tipoi" value="2">
  <input type="hidden" name="mos_stockanteriori" value="<?php echo $row_datosingredientesproductomenoringre['ing_stocktotal']; ?>">

  <input type="hidden" name="mos_diferenciai" value="<?php echo $_POST['mos_diferencia']; ?>">
  <?php 
$_POST['mos_diferencia']=0?>
<?php $stockactual2 = ($row_datosingredientesproductomenoringre['ing_stocktotal']+ $_POST['mos_diferencia']);?>


  <input type="hidden" name="ipr_cantidad" value="<?php echo $row_datosingredientesproductomenoringre['ipr_cantidad']; ?>">
    <input type="hidden" name="mos_stockactuali" value="<?php echo $stockactual2; ?>">
  <input type="hidden" name="ing_codigo" value="<?php echo $row_datosingredientesproductomenoringre['ing_codigo']; ?>">
  <input type="hidden" name="usu_codigo" value="<?php echo $_SESSION['MM_IdUsuario']; ?>">

  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">

  <input type="hidden" name="MM_insert" value="form1">

<?php } while ($row_datosingredientesproductomenoringre  = mysql_fetch_assoc($datosingredientesproductomenoringre )); }
    else  echo  "" ?>



</ert-product-proportions></section></div>

<?php }
else{
?> 



 <?php }?>


<script>
  $("button").click(function() {
    var $btn = $(this);
    $btn.addClass("loading");
    // simulating a timeout
    setTimeout(function () {
        $btn.removeClass('loading');
    }, 1000);
});

</script>

        </div>
      </div>
     <input type="hidden" name="MM_update" value="form1" />
        <input type="hidden" name="beb_codigo" value="<?php echo $row_datosbebidas['beb_codigo']; ?>" />


        <input type="hidden" name="mos_tipo" value="2">
  <input type="hidden" name="mos_stockanterior" value="<?php echo $row_datosbebidas['beb_stocktotal']; ?>">



  <input type="hidden" name="mos_diferencia" value="<?php echo $_POST['mos_diferencia']; ?>">

  <?php 
$_POST['mos_diferencia']=0?>
<?php $stockactual = $row_datosbebidas['beb_stocktotal']+ $_POST['mos_diferencia']?>


    <input type="hidden" name="mos_stockactual" value="<?php echo $stockactual; ?>">
  <input type="hidden" name="beb_codigo" value="<?php echo $row_datosbebidas['beb_codigo']; ?>">
  <input type="hidden" name="usu_codigo" value="<?php echo $_SESSION['MM_IdUsuario']; ?>">

  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">





  <input type="hidden" name="MM_insert" value="form1">
  </form>
</section></div></ert-guests-new><?php }
else{
?> 
<section ><p>Este producto no tiene habilitado el Control de Stock. Puede habilitarlo desde la sección de bebidas en la administración.</p></section>


        <?php }?></aside>
<?php
mysql_free_result($datosbebidas);
?>
