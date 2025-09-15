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



$varDato_datosingredientesdetalle = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesdetalle = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesdetalle = sprintf("SELECT * FROM ingrediente WHERE ing_codigo=%s", GetSQLValueString($varDato_datosingredientesdetalle, "int"));
$datosingredientesdetalle = mysql_query($query_datosingredientesdetalle, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesdetalle = mysql_fetch_assoc($datosingredientesdetalle);
$totalRows_datosingredientesdetalle = mysql_num_rows($datosingredientesdetalle);

$varDato_datosingredientesproducto = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproducto = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproducto  = sprintf("SELECT * FROM ingredienteproducto WHERE ing_codigo=%s", GetSQLValueString($varDato_datosingredientesproducto , "int"));
$datosingredientesproducto = mysql_query($query_datosingredientesproducto, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproducto = mysql_fetch_assoc($datosingredientesproducto);
$totalRows_datosingredientesproducto = mysql_num_rows($datosingredientesproducto);


$varDato_datosingredientesproductopla = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproductopla = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductopla  = sprintf("SELECT * FROM ingredienteproducto INNER JOIN plato ON ingredienteproducto.pla_codigo=plato.pla_codigo WHERE ing_codigo=%s", GetSQLValueString($varDato_datosingredientesproductopla , "int"));
$datosingredientesproductopla = mysql_query($query_datosingredientesproductopla, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductopla = mysql_fetch_assoc($datosingredientesproductopla);
$totalRows_datosingredientesproductopla = mysql_num_rows($datosingredientesproductopla);

$varDato_datosingredientesproductobeb = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproductobeb = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductobeb  = sprintf("SELECT * FROM ingredienteproducto INNER JOIN bebida  ON ingredienteproducto.beb_codigo=bebida.beb_codigo WHERE ing_codigo=%s", GetSQLValueString($varDato_datosingredientesproductobeb , "int"));
$datosingredientesproductobeb= mysql_query($query_datosingredientesproductobeb, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductobeb = mysql_fetch_assoc($datosingredientesproductobeb);
$totalRows_datosingredientesproductobeb = mysql_num_rows($datosingredientesproductobeb);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaingredientes = "SELECT * FROM categoriaingrediente ORDER BY categoriaingrediente.cin_nombre ASC";
$datoscategoriaingredientes = mysql_query($query_datoscategoriaingredientes, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaingredientes = mysql_fetch_assoc($datoscategoriaingredientes);
$totalRows_datoscategoriaingredientes = mysql_num_rows($datoscategoriaingredientes);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaunidad = "SELECT * FROM unidad ORDER BY unidad.uni_nombre ASC";
$consultaunidad = mysql_query($query_consultaunidad, $conexion_restaurant) or die(mysql_error());
$row_consultaunidad = mysql_fetch_assoc($consultaunidad);
$totalRows_consultaunidad = mysql_num_rows($consultaunidad);


?>

<script>
  $(document).ready(function(){
     $('#target').hide();
    $("#mostrar").on( "click", function() {
      $('#target').show(); //muestro mediante id
      $('.target').show(); //muestro mediante clase
     });
    $("#ocultar").on( "click", function() {
      $('#target2').hide(); //oculto mediante id
       target.style.display = "";
      $('.target').hide(); //muestro mediante clase
    });
  });
</script>



<aside id="target2" ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><div class="content ng-scope ">

    <?php if ($row_datosingredientesdetalle > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datosingredientesdetalle['ing_nombre']; ?></span><div ert-can="update_ingredients" class="ng-isolate-scope "><ert-icon-edit title="Editar Ingrediente" ui-sref="ingredients.show.edit({ ingredientId: ingredient.id })" class="ng-isolate-scope " href="#!/ingredients/2/edit"><button class="button-icon" id="ocultar" ng-click="onClick()" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div ert-can="destroy_ingredients" class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope " on-click="destroyIngredient(ingredient)" title="Eliminar Ingrediente"><a  
<?php 
 if (isset($row_datosingredientesproducto['pla_codigo']))
  echo "href='ingredientes-eliminar.php?recordID=".$row_datosingredientesdetalle['ing_codigo']."'"; 
else 
 
  echo ""; ?>

<?php 
  if (isset($row_datosingredientesproducto['pla_codigo']))
  echo "data-confirmm='Are you sure you want to delete?'"; 
else 
 
  echo "href='ingredientes-eliminar.php?recordID=".$row_datosingredientesdetalle['ing_codigo']."'"; ?> <?php 
  if ($row_datosingredientesproducto['pla_codigo'])
  echo ""; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>><button     class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Ingrediente"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2><section>
<ul class="list show">
<li><label><span>Es adición </span><strong class="ng-binding "><?php 
  if ($row_datosingredientesdetalle['ing_adicion']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label>
</li>
<li><label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datosingredientesdetalle['ing_nombre']; ?></strong></label></li>
<li><label><span>Unidad </span><strong class="ng-binding "><?php echo ObtenerNombreUnidad($row_datosingredientesdetalle['uni_codigo']); ?></strong></label></li>
<li><label><span>Categoría </span><strong class="ng-binding "><?php echo ObtenerNombreCategoriaIngrediente($row_datosingredientesdetalle['cin_codigo']); ?></strong></label></li>
<li ert-can="view_ingredients_cost" class="ng-isolate-scope "><label><span>Costo </span><strong class="ng-binding "><?php
if (isset($row_datosingredientesdetalle['ing_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosingredientesdetalle['ing_costo'], 2, ',', '.'); ?><?php
}

?></strong></label></li>
<li style="display:none"><label><span>Proveedor </span><strong class="ng-binding "></strong></label></li>
<li><label><span>Control de Stock </span><strong class="ng-binding "><?php 
  if ($row_datosingredientesdetalle['ing_control']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label>
</li></ul><!-- ngIf: !ingredient.ingredientProportions.length -->

<div style="display:none"  class="ng-scope  ng-isolate-scope "><button class="button button-light">Agregar ingredientes</button></div><!-- end ngIf: !ingredient.ingredientProportions.length -->
</section><!-- ngIf: ingredient.ingredientProportions.length --><!-- ngIf: ingredient.proportions.length -->

<div ng-if="ingredient.proportions.length" class="ng-scope ">

<?php
//
if (isset($row_datosingredientesproducto['pla_codigo']) || isset($row_datosingredientesproducto['beb_codigo']))
{
?>
<h3><span>Productos Asociados</span></h3>
<?php }
else{
?> 


 <?php }?>
<?php
//aca muestro con el flg 1 cuando el ingrediente esta relacionado a un producto
if ($row_datosingredientesdetalle['flg_del']==1)
{
?>
<section><ul class="list show items ingredients"><!-- ngRepeat: proportion in ingredient.proportions -->
  <?php if($row_datosingredientesproductopla) { do { ?>
<li ng-repeat="proportion in ingredient.proportions" class="ng-scope "><div class="item"><strong class="item-label"><a class="link ng-binding " ui-sref="products.show({ productId: proportion.productId })" href="<?php if (isset($row_datosingredientesproductopla['pla_codigo']) ) { echo "productoslista.php";}else { echo  "productoslistabebidas.php";} ?>?categoriaproducto=<?php echo $row_datosingredientesproductopla['cat_codigo']; ?>&recordID=<?php echo $row_datosingredientesproductopla['pla_codigo']; ?>"><?php  if ($row_datosingredientesproductopla['pla_codigo']!="" && $row_datosingredientesproductopla['beb_codigo']=="") echo ObtenerNombreProducto ($row_datosingredientesproductopla['pla_codigo']);?>
 </a></strong><span class="measure ng-binding "><?php echo $row_datosingredientesproductopla['ipr_cantidad']; ?> </span><span class="symbol ng-binding ">unid.</span></div></li>

<?php } while ($row_datosingredientesproductopla = mysql_fetch_assoc($datosingredientesproductopla)); }
    else  echo  "" ?>
  <?php if($row_datosingredientesproductobeb) { do { ?>
<li ng-repeat="proportion in ingredient.proportions" class="ng-scope "><div class="item"><strong class="item-label"><a class="link ng-binding " ui-sref="products.show({ productId: proportion.productId })" href="<?php if (isset($row_datosingredientesproductobeb['pla_codigo']) ) { echo "productoslista.php";}else { echo  "productoslistabebidas.php";} ?>?categoriaproducto=<?php echo $row_datosingredientesproductobeb['cbe_codigo']; ?>&recordID=<?php echo $row_datosingredientesproductobeb['beb_codigo']; ?>">
    <?php   if ($row_datosingredientesproductobeb['beb_codigo']!="" && $row_datosingredientesproductobeb['pla_codigo']=="") echo  ObtenerNombreBebida($row_datosingredientesproductobeb['beb_codigo']);?> </a></strong><span class="measure ng-binding "><?php echo $row_datosingredientesproductobeb['ipr_cantidad']; ?> </span><span class="symbol ng-binding ">unid.</span></div></li>

<?php } while ($row_datosingredientesproductobeb = mysql_fetch_assoc($datosingredientesproductobeb)); }
    else  echo  "" ?>


</ul>
</section>





</div>
<?php }
else{
?> 
 <?php }?>


 <h3 class="margined"><span class="ng-binding ">Configuración avanzada</span></h3>
<section><h4 class="ng-binding ">Añadir costo del Ingrediente a la "Orden"</h4><ul class="list show permissions compact">

<?php
//aca muestro con el flg 1 cuando el ingrediente esta relacionado a un producto
if ($row_datosingredientesdetalle['ing_mostrarcosto']==1)
{
?>

<li><span class="icon icon-check " ng-class="paymentType.supervised ? 'icon-check' : 'icon-x'"></span> <span class="ng-binding ">Costo del ingrediente añadido</span></li>
<?php }
else{
?> 

<li><span class="icon icon-x " ng-class="paymentType.supervised ? 'icon-check' : 'icon-x'"></span> <span class="ng-binding ">Costo del ingrediente sin añadir</span></li>
 <?php }?>


</ul></section>



<!-- end ngIf: ingredient.proportions.length --></div></ui-view></ert-ingredients-show></aside>


<aside id="target" style="
    display: none;
"  ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><ert-ingredients-show-edit ingredient="IngredientsShowEditCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><div class="sticky-wrapper"><div class="content"><h2><span class="ng-binding "><?php echo $row_datosingredientesdetalle['ing_nombre']; ?></span></h2>


<form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
<ul class="list edit">

<li id="ocultateadic"><label><span>Es adición</span><label class="checkbox"><input  type="checkbox" value="<?php echo htmlentities($row_datosingredientesdetalle['ing_adicion'], ENT_COMPAT, 'utf-8'); ?>"  id="ing_adicion"  class="ng-pristine  ng-untouched  ng-valid  ng-empty "  onchange="javascript:showContent()" <?php 
  if ($row_datosingredientesdetalle['ing_adicion']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li>

<li><label class="required"><span>Nombre </span><input name="ing_nombre"  type="text" id="ing_nombre" ng-model="ingredient.name" required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosingredientesdetalle['ing_nombre'], ENT_COMPAT, 'utf-8'); ?>"></label><!-- ngIf: form.name.$dirty --></li>

<li><label class="required"><span>Categoría:</span><ert-select-items items="ingredientCategories" model="ingredient.ingredientCategoryId" required="" class="ng-isolate-scope ">
<select class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required " name="cin_codigo" id="cin_codigo" required="required">
<option value="" class="ng-binding   "></option>
 <?php
do {  
?>

            <option value="<?php echo $row_datoscategoriaingredientes['cin_codigo']?>" <?php if (!(strcmp($row_datoscategoriaingredientes['cin_codigo'], htmlentities($row_datosingredientesdetalle['cin_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaingredientes['cin_nombre']?></option>

        <?php
} while ($row_datoscategoriaingredientes = mysql_fetch_assoc($datoscategoriaingredientes));
  $rows = mysql_num_rows($datoscategoriaingredientes);
  if($rows > 0) {
      mysql_data_seek($datoscategoriaingredientes, 0);
    $row_datoscategoriaingredientes = mysql_fetch_assoc($datoscategoriaingredientes);
  }
?>
</select>


</ert-select-items></label></li><li><label class="required"><span>Unidad</span><ert-select-items items="units" model="ingredient.unitId" required="" class="ng-isolate-scope ">
<select  name="uni_codigo" id="uni_codigo" class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required " name="" ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required" required="required">
<option value="" class="ng-binding   "></option>

<?php
do {  
?>

            <option value="<?php echo $row_consultaunidad['uni_codigo']?>" <?php if (!(strcmp($row_consultaunidad['uni_codigo'], htmlentities($row_datosingredientesdetalle['uni_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultaunidad['uni_nombre']?></option>

        <?php
} while ($row_consultaunidad = mysql_fetch_assoc($consultaunidad));
  $rows = mysql_num_rows($consultaunidad);
  if($rows > 0) {
      mysql_data_seek($consultaunidad, 0);
    $row_consultaunidad = mysql_fetch_assoc($consultaunidad);
  }
?>


</select></ert-select-items></label></li><li><label><span>Costo </span><input name="ing_costo"  id="ing_costo" min="0"  step="any"  ng-model="ingredient.cost" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " value="<?php echo htmlentities($row_datosingredientesdetalle['ing_costo'], ENT_COMPAT, 'utf-8'); ?>"></label><div class="input-error ng-inactive " ng-messages="form.cost.$error"><!-- ngMessagesInclude: ert-error-messages-tpl --><!-- ngMessage: compareTo -->
  <!-- ngMessage: not_unique -->
  <!-- ngMessage: number -->
  <!-- ngMessage: required -->
  <!-- ngMessage: admin_user_not_present -->
  <!-- ngMessage: min -->
  <!-- ngMessage: max -->
  <!-- ngMessage: maxlength -->
  <!-- ngMessage: pattern -->
  <!-- ngMessage: noCurrentAccount -->
  <!-- ngMessage: hasStock --></div></li>

  <li style="display:none"><label><span>Proveedor</span><ert-select-items items="providers" model="ingredient.providerId" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " name="" ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required"><option value="" class="ng-binding   " selected="selected"></option>

  <option label="Proveedor Ejemplo" value="number:2">Proveedor Ejemplo</option></select></ert-select-items></label></li><li id="ocultate"><label><span>Control de Stock</span><label class="checkbox"><input type="checkbox" value="0" onchange="javascript:showContentc()"   id="ing_control"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosingredientesdetalle['ing_control']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li>


 <h3 class="margined"><span class="ng-binding ">Configuración avanzada</span></h3>
<section><h4 class="ng-binding ">Añadir costo del Ingrediente a la "Orden"</h4><ul class="list edit"><li><label class="checkbox setting"><input  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="0"  id="ing_mostrarcosto" <?php 
  if ($row_datosingredientesdetalle['ing_mostrarcosto']==1 )
  echo "checked"; 
else 
  echo ""; ?> <?php 
  if ($row_datosingredientesdetalle['ing_control']==1 )
  echo "disabled"; 
else 
  echo ""; ?>> <span class="ng-binding ">Añadir costo</span></label></li><li class="ng-hide "><!-- <p><em class="ng-binding ">Este es un medio de pago del sistema. No se puede cambiar  el nombre.</em></p>--></li>

<li class="clarification"><p class="ng-binding ">Si activa la opción, el costo de este ingrediente será agregado como adición al precio del producto y se sumara al precio final de la "Orden", siempre y cuando sea una adición. De lo contrario sólo mostrara el costo.</p></li>

</ul></section>
      
      </div>
<div class="button-container"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='ingredientes.php?categoriaingrediente=<?php echo $row_datosingredientesdetalle['cin_codigo']; ?>&recordID=<?php echo $row_datosingredientesdetalle['ing_codigo']; ?>'">Cancelar</a></div>

  <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });
//VALIDO QUE CUANDO SE SELCCIONA CONTROL STOCK, TODO LOS DEMAS SE DESACTIVE Y SE COLOQUE 1
$('#ing_control').on('change', function(){
   $('#hdncustom7').val(this.checked ? 1 : 0); // input control se activa o desactiva 
   $("#hdncustom8").prop('checked', false); // checkbox de adicion se deselcciona
   $("#ing_mostrarcosto").prop('checked', false); // checkbox de añadir costo se desacativa
   $('#hdncustom9').val(this.checked ? 0 : 0); // input de mostrar costo se pone en 0 desactivado
   $("#ing_adicion").prop('checked', false); // checkbox de adicion se deselcciona
  //$("#ing_mostrarcosto").prop('disabled', true);
   $('#hdncustom8').val(this.checked ? 0 : 0); //input adicion se desactiva totalmente
     document.getElementById('ing_mostrarcosto').disabled = document.getElementById('ing_control').checked; //  checkbox de mostrar costo se descativa y se vuelve a
     //$("#ing_mostrarcosto").children().prop('disabled', true);
});
$('#ing_mostrarcosto').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});

$('#ing_adicion').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
  $('#hdncustom7').val(this.checked ? 0 : 0);
     $("#ing_control").prop('checked', false);
     $("#ing_mostrarcosto").prop('checked', false); // checkbox de añadir costo se desacativa
   $('#hdncustom9').val(this.checked ? 0 : 0); // input de mostrar costo se pone en 0 desactivado
    document.getElementById('ing_mostrarcosto').disabled = document.getElementById('ing_control').checked; //  checkbox de mostrar costo se descativa y se vuelve a
    // document.getElementById('ing_mostrarcosto').disabled = document.getElementById('ing_adicion').checked;
});

});
   function showContent() {
        element = document.getElementById("ocultate");
        check = document.getElementById("ing_adicion");
        if (check.checked) {
            element.style.display='none';


        }
        else {
            element.style.display='block';
               
        }
    }


   function showContentc() {
        element = document.getElementById("ocultateadic");
        check = document.getElementById("ing_control");
        if (check.checked) {
            element.style.display='none';


        }
        else {
            element.style.display='block';
               
        }
    }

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
    if( ing_nombre.value==="" )
        return false;
    if( cin_codigo.value==="" )
        return false;
        if( uni_codigo.value==="" )
        return false;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var ing_nombre = document.form1.ing_nombre;
var cin_codigo = document.form1.cin_codigo;
var uni_codigo = document.form1.uni_codigo;
var ing_mostrarcosto = document.form1.ing_mostrarcosto;
ing_nombre.onkeyup = cin_codigo.onchange  = activarBoton;

ing_nombre.onkeyup = uni_codigo.onchange  = activarBoton;
ing_costo.onkeyup  = activarBoton;
ing_control.onclick  = activarBoton;
ing_adicion.onclick  = activarBoton;
ing_mostrarcosto.onclick  = activarBoton;
</script>


<input type="hidden" value="<?php echo $row_datosingredientesdetalle['ing_control']; ?>" id="hdncustom7" name="ing_control" />
<input type="hidden" value="<?php echo $row_datosingredientesdetalle['ing_adicion']; ?>" id="hdncustom8" name="ing_adicion" />
<input type="hidden" value="<?php echo $row_datosingredientesdetalle['ing_mostrarcosto']; ?>" id="hdncustom9" name="ing_mostrarcosto" />

 <input type="hidden" name="MM_update" value="form1">
      <input type="hidden" name="ing_codigo" value="<?php echo $row_datosingredientesdetalle['ing_codigo']; ?>">
  </div></form></div></ert-ingredients-show-edit></ui-view></ert-ingredients-show><?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe el ingrediente seleccionado.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>