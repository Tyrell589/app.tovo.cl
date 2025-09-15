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
<?php require_once('Connections/conexion_restaurant.php'); 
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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO bebida (beb_nombre, cbe_codigo, beb_precio, beb_costo,  beb_descripcion, beb_imagen, beb_estado, beb_control, beb_vender,beb_menu,coc_codigo,beb_cocina) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['beb_nombre'], "text"),
                       GetSQLValueString($_POST['cbe_codigo'], "int"),
                       GetSQLValueString($_POST['beb_precio'], "double"),
                       GetSQLValueString($_POST['beb_costo'], "double"),
                       GetSQLValueString($_POST['beb_descripcion'], "text"),
                       GetSQLValueString($_POST['beb_imagen'], "text"),
                       GetSQLValueString($_POST['beb_estado'], "int"),
                       GetSQLValueString($_POST['beb_control'], "int"),
                       GetSQLValueString($_POST['beb_vender'], "int"),
                       GetSQLValueString($_POST['beb_menu'], "int"),
                        GetSQLValueString($_POST['coc_codigo'], "int"),
                        GetSQLValueString($_POST['beb_cocina'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "productoslistabebidas.php?categoriaproducto=".$_POST['cbe_codigo']."";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacategoriabebida = "SELECT * FROM categoriabebida ORDER BY categoriabebida.cbe_nombre ASC";
$consultacategoriabebida = mysql_query($query_consultacategoriabebida, $conexion_restaurant) or die(mysql_error());
$row_consultacategoriabebida = mysql_fetch_assoc($consultacategoriabebida);
$totalRows_consultacategoriabebida = mysql_num_rows($consultacategoriabebida);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacocinas = "SELECT * FROM cocinas ORDER BY cocinas.coc_nombre ASC";
$consultacocinas = mysql_query($query_consultacocinas, $conexion_restaurant) or die(mysql_error());
$row_consultacocinas = mysql_fetch_assoc($consultacocinas);
$totalRows_consultacocinas = mysql_num_rows($consultacocinas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaunidad = "SELECT * FROM unidad ORDER BY unidad.uni_nombre ASC";
$consultaunidad = mysql_query($query_consultaunidad, $conexion_restaurant) or die(mysql_error());
$row_consultaunidad = mysql_fetch_assoc($consultaunidad);
$totalRows_consultaunidad = mysql_num_rows($consultaunidad);

?>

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
    if( beb_nombre.value==="" )
        return false;
    if( cbe_codigo.value==="" )
        return false;
        if( beb_precio.value==="" )
        return false;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var beb_nombre = document.form1.beb_nombre;
var cbe_codigo = document.form1.cbe_codigo;
var beb_precio = document.form1.beb_precio;
beb_nombre.onkeyup = cbe_codigo.onchange  = activarBoton;

beb_nombre.onkeyup = beb_precio.onkeyup  = activarBoton;

</script>
  <script>
function subirimagenbebida()
{
  self.name = 'opener';
  remote = open('gestionimagenproductoslistabebidas.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }

</script>

<aside ui-view="" class="ng-scope "><ert-product-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Producto</span></h2><section><form autocomplete="off"  action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" onsubmit="javascript:return validaralta();" class="ng-pristine   ng-invalid ng-invalid-required  "><ul class="list edit">


<li><label class="required"><span>Nombre </span><input name="beb_nombre" id="beb_nombre" required=""  class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-maxlength   ng-touched  "></label><!-- ngIf: form.name.$dirty --></li>

<li><label class="required"><span>Categoría:</span><ert-select-items items="ingredientCategories" label="-- elegir --" model="ingredient.ingredientCategoryId" required="" class="ng-isolate-scope ">

<select class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " name="cbe_codigo" id="cbe_codigo" required="required">

<option value="" class="ng-binding   " selected="selected">-- elegir --</option>
<?php
do {  
?>
<option value="<?php echo $row_consultacategoriabebida['cbe_codigo']?>"><?php echo $row_consultacategoriabebida['cbe_nombre']?></option>

        <?php
} while ($row_consultacategoriabebida = mysql_fetch_assoc($consultacategoriabebida));
  $rows = mysql_num_rows($consultacategoriabebida);
  if($rows > 0) {
      mysql_data_seek($consultacategoriabebida, 0);
    $row_consultacategoriabebida = mysql_fetch_assoc($consultacategoriabebida);
  }
?>
</select></ert-select-items></label></li>


<li><label class="required"><span>Precio </span><input max="9999999.99" min="0" name="beb_precio" id="beb_precio"  step="any"   required="" type="number" class="ng-pristine  ng-untouched   ng-empty ng-valid-min ng-valid-max ng-invalid ng-invalid-required  "></label><!-- ngIf: form.price.$dirty --></li><!-- ngIf: !isCombo(product) -->

<li ng-if="!isCombo(product)" class="ng-scope "><label><span>Costo </span><input max="9999999.99" min="0" step="any" name="beb_costo" id="beb_costo" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-min ng-valid-max "></label><div class="input-error ng-inactive " ng-messages="form.cost.$error">
</div></li>
<!-- end ngIf: !isCombo(product) -->
<li style="display:none" ng-if="!isCombo(product)" class="ng-scope "><label><span>Proveedor</span><ert-select-items items="providers" model="product.providerId" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " name="" ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required"><option value="" class="ng-binding   " selected="selected"></option><option label="Proveedor Ejemplo" value="number:2">Proveedor Ejemplo</option></select></ert-select-items></label></li><!-- end ngIf: !isCombo(product) -->



<li><label ><span>Cocina:</span><ert-select-items items="ingredientCategories" label="-- elegir --" model="ingredient.ingredientCategoryId" required="" class="ng-isolate-scope ">

<select class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " name="coc_codigo" id="coc_codigo" >

<option value="" class="ng-binding   " selected="selected"></option>
<?php
do {  
?>
<option value="<?php echo $row_consultacocinas['coc_codigo']?>"><?php echo $row_consultacocinas['coc_nombre']?></option>

        <?php
} while ($row_consultacocinas = mysql_fetch_assoc($consultacocinas));
  $rows = mysql_num_rows($consultacocinas);
  if($rows > 0) {
      mysql_data_seek($consultacocinas, 0);
    $row_consultacocinas = mysql_fetch_assoc($consultacocinas);
  }
?>
</select></ert-select-items></label></li>

<li class="ng-scope "><label><span>Mostrar en Módulo Cocina </span><select  name="beb_cocina" class="input ng-pristine   ng-valid  ng-empty  ng-touched" ><option label="Si" value="1">Si</option><option label="No" value="0">No</option></select></label></li>


<li><label><span>Descripción </span><input name="beb_descripcion" type="text"  id="beb_descripcion" class="ng-pristine  ng-untouched  ng-valid  ng-empty "></label></li>



<li class="ng-scope "><label><span>Menú Online </span><select  name="beb_menu" class="input ng-pristine   ng-valid  ng-empty  ng-touched" ><option label="Si" value="1">Si</option><option label="No" value="0">No</option></select></label></li>

<li><label><span>Activo</span><label class="checkbox"><input type="checkbox" value="1"   id="beb_estado" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " checked> <span></span></label></label></li>

<li ng-if="!isCombo(product)" class="ng-scope "><label><span>Control de Stock</span><label class="checkbox"><input type="checkbox" value="0"   id="beb_control" class="ng-pristine  ng-untouched  ng-valid  ng-empty "> <span></span></label></label></li>

<!-- end ngIf: !isCombo(product) --><!-- ngIf: !isCombo(product) --><li ng-if="!isCombo(product)" class="ng-scope "><label><span>Permitir vender sin disponibilidad</span><label class="checkbox"><input type="checkbox" value="0"   id="beb_vender" class="ng-pristine  ng-untouched  ng-valid  ng-empty "> <span></span></label></label></li><!-- end ngIf: !isCombo(product) --></ul><div class="button-container outdent"><button class="button button-action"  type="submit" id="myButton"  data-loading-text="Cargando...""  autocomplete="on">Guardar</button> <button class="button button-light" onclick="window.location.href='productoslistabebidas.php'">Cancelar</button>



<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});

$('#beb_control').on('change', function(){
   $('#hdncustom7').val(this.checked ? 1 : 0);
});
$('#beb_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});
$('#beb_vender').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});
</script>
<input type="hidden" value="0" id="hdncustom7" name="beb_control" />
<input type="hidden" value="1" id="hdncustom8" name="beb_estado" />
<input type="hidden" value="0" id="hdncustom9" name="beb_vender" />
   <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
    <input type="hidden" name="MM_insert" value="form1" />
</div></form></section></div></ert-product-new></aside>

