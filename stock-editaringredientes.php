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



$varDato_datosingredientes = "0";
if (isset($_GET["recordIDIs"])) {
  $varDato_datosingredientes = $_GET["recordIDIs"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientes = sprintf("SELECT * FROM ingrediente WHERE ingrediente.ing_codigo= %s and ing_control=1", GetSQLValueString($varDato_datosingredientes, "int"));
$datosingredientes = mysql_query($query_datosingredientes, $conexion_restaurant) or die(mysql_error());
$row_datosingredientes = mysql_fetch_assoc($datosingredientes);
$totalRows_datosingredientes = mysql_num_rows($datosingredientes);
?>


<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span><?php echo $row_datosingredientes['ing_nombre']; ?></span></h2>
  <?php if ($totalRows_datosingredientes > 0) { // Show if recordset not empty ?>
<form action="<?php echo $editFormAction; ?>" name="form3" class="form-horizontal" id="form3" method="post" onsubmit="javascript:return validaralta();">
<section>
<ul class="list edit">
<li><label><span>Disponibilidad </span><strong><span class="ng-binding ">
<?php if (isset($row_datosingredientes["ing_stocktotal"]) ) { ?>
<?php echo htmlentities(ROUND($row_datosingredientes['ing_stocktotal'],3), ENT_COMPAT, ''); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo "-"; ?>
 <?php }?>

</span></strong><em ng-show="masterProduct.stock !== null" class="ng-hide "><?php if (isset($row_datosingredientes["ing_stocktotal"]) ) { ?>
<?php echo "(en stock)"; ?>
<?php }
else{
?>
<?php echo ""; ?>
 <?php }?></em></label></li>


<li><label><span>Stock </span>

<input name="ing_stocktotal" class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-max ng-valid-maxlength " max="999999.999" maxlength="10" autocomplete="off" step="any" value="<?php if (isset($row_datosingredientes['ing_stocktotal']) ) { echo htmlentities(ROUND($row_datosingredientes['ing_stocktotal'],3), ENT_COMPAT, '');}else {} ?>" type="number" id="ing_stocktotal"> <span class="append ng-binding "><?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?></span></label><!-- ngIf: form.stock.$dirty --></li><li><label><span>Stock Mínimo </span><input class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-max ng-valid-maxlength " step="any" max="999999.999" maxlength="10" name="ing_stockminimo" value="<?php if (isset($row_datosingredientes['ing_stockminimo']) ) { echo htmlentities(ROUND($row_datosingredientes['ing_stockminimo'],3), ENT_COMPAT, '');}else {} ?>"  class="form-control" id="ing_stockminimo"  type="number" autocomplete="off"> <span class="append ng-binding "><?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?></span></label><!-- ngIf: form.minStock.$dirty --></li></ul>
 <div class="button-container outdent"><ert-button class="button-action ng-isolate-scope " disabled="acceptDisabled()" on-click="onAccept()"><button class="button ng-isolate-scope " type="submit" id="myButton"    data-loading-text="Cargando..." disabled="disabled">Guardar</button></ert-button><ert-button class="button-light ng-isolate-scope " on-click="onCancel()"></ert-button></div>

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
<script type="text/javascript" language="javascript">
  function activarBoton() {
    if(verificar()) {
        myButton.disabled=false
    }
    else {
        myButton.disabled=true
    }
}

function verificar() {
    if( ing_stocktotal.value==="" )
        return true;
    if( ing_stockminimo.value==="" )
        return true;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var ing_stocktotal = document.form3.ing_stocktotal;
var ing_stockminimo = document.form3.ing_stockminimo;
ing_stocktotal.onkeyup = ing_stockminimo.onkeyup  = activarBoton;
ing_stocktotal.onkeyup  = activarBoton;
ing_stockminimo.onkeyup  = activarBoton;

</script>
 <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
        </div>
      </div>
     <input type="hidden" name="MM_update" value="form3" />
        <input type="hidden" name="ing_codigo" value="<?php echo $row_datosingredientes['ing_codigo']; ?>" />


        <input type="hidden" name="mos_tipo" value="2">
  <input type="hidden" name="mos_stockanterior" value="<?php echo $row_datosingredientes['ing_stocktotal']; ?>">



  <input type="hidden" name="mos_diferencia" value="<?php echo $_POST['mos_diferencia']; ?>">

  <?php 
$_POST['mos_diferencia']=0?>
<?php $stockactual = $row_datosingredientes['ing_stocktotal']+ $_POST['mos_diferencia']?>


    <input type="hidden" name="mos_stockactual" value="<?php echo $stockactual; ?>">
  <input type="hidden" name="ing_codigo" value="<?php echo $row_datosingredientes['ing_codigo']; ?>">
  <input type="hidden" name="usu_codigo" value="<?php echo $_SESSION['MM_IdUsuario']; ?>">

  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">





  <input type="hidden" name="MM_insert" value="form3">
  </form>
</section></div></ert-guests-new><?php }
else{
?> 
<section ><p>Este producto no tiene habilitado el Control de Stock. Puede habilitarlo desde la sección de ingredientes en la administración.</p></section>


        <?php }?></aside>
<?php
mysql_free_result($datosingredientes);
?>
