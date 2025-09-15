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



$varDato_datosproductosdetalle = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosproductosdetalle = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosproductosdetalle = sprintf("SELECT * FROM plato WHERE pla_codigo=%s", GetSQLValueString($varDato_datosproductosdetalle, "int"));
$datosproductosdetalle = mysql_query($query_datosproductosdetalle, $conexion_restaurant) or die(mysql_error());
$row_datosproductosdetalle = mysql_fetch_assoc($datosproductosdetalle);
$totalRows_datosproductosdetalle = mysql_num_rows($datosproductosdetalle);

$varDato_datosingredientesproducto = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproducto = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproducto  = sprintf("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=%s", GetSQLValueString($varDato_datosingredientesproducto , "int"));
$datosingredientesproducto = mysql_query($query_datosingredientesproducto, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproducto = mysql_fetch_assoc($datosingredientesproducto);
$totalRows_datosingredientesproducto = mysql_num_rows($datosingredientesproducto);


$varDato_datosingredientesproductos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosingredientesproductos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductos = sprintf("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=%s", GetSQLValueString($varDato_datosingredientesproductos , "int"));
$datosingredientesproductos = mysql_query($query_datosingredientesproductos, $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos);
$totalRows_datosingredientesproductos = mysql_num_rows($datosingredientesproductos);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaproductos= "SELECT * FROM categoriaplato ORDER BY categoriaplato.cat_nombre ASC";
$datoscategoriaproductos= mysql_query($query_datoscategoriaproductos, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaproductos= mysql_fetch_assoc($datoscategoriaproductos);
$totalRows_datoscategoriaproductos= mysql_num_rows($datoscategoriaproductos);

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



<script>
  $(document).ready(function(){
     $('#target').hide();
    $("#mostrar").on( "click", function() {
      $('#target').show(); //muestro mediante id
      $('.target').show(); //muestro mediante clase
     });


   $('#resultadomuestrame').hide();
    $("#muestrame1").on( "click", function() {
      $('#resultadomuestrame').show(); //muestro mediante id
    $('#muestrame1').hide();

     });

       $('#resultadomuestrame1').hide();
    $("#muestrabusca").on( "click", function() {
      $('#resultadomuestra').show(); //muestro mediante id
    

     });
    $("#muestrabuscacerrar").on( "click", function() {
      $('#resultadomuestrame').hide(); //muestro mediante id
      $('#muestrame1').show();

     });
    $("#ocultar").on( "click", function() {
      $('#target2').hide(); //oculto mediante id
       target.style.display = "";
      $('.target').hide(); //muestro mediante clase
    });
     $("#ocultar2").on( "click", function() {
      $('#target2').hide(); //oculto mediante id
       target.style.display = "";
      $('.target').hide(); //muestro mediante clase
    });
      $("#ocultar3").on( "click", function() {
      $('#target2').hide(); //oculto mediante id
       target.style.display = "";
      $('.target').hide(); //muestro mediante clase
    });
  });

$(document).ready(function(){
   $('#button').click(function(){
          var button = document.getElementById("myButton2");
$("#myButton2").removeAttr("disabled");
      });
   
});

$(document).ready(function(){
   $('#buttoneli').click(function(){
          var button = document.getElementById("buttoneli");
$("#myButton2").removeAttr("disabled");
$('#pla_imagen').attr("value", "");
      });
   
});
$(document).ready(function(){
   $('#buttoneliicon').click(function(){
          var button = document.getElementById("buttoneliicon");
$("#myButton2").removeAttr("disabled");
$('#colcodigo').attr("value", "");
$('#icocodigo').attr("value", "");
      });
   
});
$(document).ready(function(){
   $('#myModalicon').click(function(){
          var button = document.getElementById("myButton2");
$("#myButton2").removeAttr("disabled");

      });
   
});

$(document).ready(function(){
   $('#buttoneliimag').click(function(){
          var button = document.getElementById("buttoneliimag");
$('#pla_imagen').attr("value", "");
      });
   
});
</script>
  <script>
function subirimagenplato()
{
  self.name = 'opener';
  remote = open('gestionimagenproductoslista.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }

</script>


<aside id="target2" ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><div class="content ng-scope ">

        <?php if ($row_datosproductosdetalle > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datosproductosdetalle['pla_nombre']; ?></span><div ert-can="update_ingredients" class="ng-isolate-scope "><ert-icon-edit title="Editar Producto" ui-sref="ingredients.show.edit({ ingredientId: ingredient.id })" class="ng-isolate-scope " href="#!/ingredients/2/edit"><button class="button-icon" id="ocultar" ng-click="onClick()" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div ert-can="destroy_ingredients" class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Producto"><a <?php 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT * FROM ordenproducto where pla_codigo='".$row_datosproductosdetalle['pla_codigo']."'";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);

  if ($row_datosproductosdetalle['pla_codigo']==$row_datosplatos2['pla_codigo']) 
  echo "data-confirmm='Are you sure you want to delete?'"; 
else 
 
  echo "href='productoslista-eliminar.php?recordID=".$row_datosproductosdetalle['pla_codigo']."'"; ?> <?php 
  if ($row_datosproductosdetalle['pla_codigo']==$row_datosplatos2['pla_codigo'] ) 
  echo ""; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>>

<button    <?php 
  if ($row_datosproductosdetalle['flg_del']==1 ) 
  echo "disabled"; 
else 
 
  echo ""; ?> class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Producto"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2><section class="side-details product-info"><ert-product-info product="product" class="ng-isolate-scope "><div class="product-description ng-binding "><?php
if (isset($row_datosproductosdetalle['pla_descripcion']) )
{
?><?php echo $row_datosproductosdetalle['pla_descripcion']; ?><?php
}

?></div><div class="product-info"><ul class="list show"><li><label><span>Categoría </span><strong class="ng-binding "><?php echo ObtenerNombreCategoriaPlato($row_datosproductosdetalle['cat_codigo']); ?></strong></label></li>
<!-- ngIf: !isCombo(product) -->
<li ert-can="view_products_cost" ng-if="!isCombo(product)" class="ng-scope  ng-isolate-scope "><label><span>Costo </span><strong class="ng-binding ">


<?php
if (isset($row_datosproductosdetalle['pla_costo']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosproductosdetalle['pla_costo'], 2, ',', '.'); ?><?php }
else{
?> 


<?php   $sumita = 0;?>
<?php if($row_datosingredientesproductos) { do { ?>
<?php 

$sumita =  $sumita + $row_datosingredientesproductos['ipr_cantidad']*$row_datosingredientesproductos['ing_costo'];
 ?>
<?php } while ($row_datosingredientesproductos = mysql_fetch_assoc($datosingredientesproductos)); }
    else  echo  "" ?>
<?php
if ( $sumita==0 )
{
?>

<?php }
else{
?> 
<?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($sumita, 2, ',', '.'); ?>
 <?php }?>


 <?php }?>


</strong></label></li>
<!-- end ngIf: !isCombo(product) --><li><label><span>Precio </span><strong class="ng-binding "><?php
if (isset($row_datosproductosdetalle['pla_precio']) )
{
?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosproductosdetalle['pla_precio'], 2, ',', '.'); ?><?php
}

?></strong></label></li>




<!-- ngIf: product.kitchenId && !isCombo(product) --><li><label><span>Activo </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['pla_estado']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li><!-- ngIf: !isCombo(product) -->



<li><label><span>Menú Online </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['pla_menu']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>


<li><label><span>Carta QR </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['pla_menuqr']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>

<li><label><span>Cocina </span><strong class="ng-binding "><?php
if (isset($row_datosproductosdetalle['coc_codigo']) )
{
?><?php echo ObtenerNombreCocinas($row_datosproductosdetalle['coc_codigo']); ?><?php
}

?></strong></label></li>


<li><label><span>Mostrar en Módulo Cocina </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['pla_cocina']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>

<li style="display:none" class="ng-scope "><label><span>Proveedor </span><strong class="ng-binding "></strong></label></li><!-- end ngIf: !isCombo(product) --><!-- ngIf: !isCombo(product) -->

<li ng-if="!isCombo(product)" class="ng-scope "><label><span>Control de Stock </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['pla_control']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li><!-- end ngIf: !isCombo(product) --><!-- ngIf: !isCombo(product) --><li ng-if="!isCombo(product)" class="ng-scope "><label><span>Permitir vender sin disponibilidad </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['pla_vender']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li><!-- end ngIf: !isCombo(product) -->



<!-- end ngIf: !isCombo(product) --><li><label><span>Tiempo de preparación (minutos)   </span><strong class="ng-binding "><?php
if (isset($row_datosproductosdetalle['pla_timepreparacion']) )
{
?><?php echo $row_datosproductosdetalle['pla_timepreparacion']; ?> min.<?php
}

?></strong></label></li>

<li  class="ng-scope "><label><span class="ng-binding ">Foto</span><div><div class="image-container image-default">


<?php
if (isset($row_datosproductosdetalle['pla_imagen']) )
{
?>
 <img class="product-image" src="imagenes/platos/<?php echo $row_datosproductosdetalle['pla_imagen']; ?>">
<?php
  }
  else 
 { ?>
<img class="product-image"  src="imagenes/assets/img/icons/no-image-9d5aef09d0.png"> 

<?php }?>

<button class="link-portal ng-binding  ng-isolate-scope " type="button" id="ocultar2">Establecer imagen</button></div></div></label></li>

<li><label><span class="ng-binding">Ícono</span><div><div class="image-container image-default"><!-- ngIf: product --><ert-product-v2-icon class="ng-scope ng-isolate-scope"><span class="product-icon product-color-<?php if (isset($row_datosproductosdetalle['col_codigo']) ){?><?php echo ObtenertextColor($row_datosproductosdetalle['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>" ng-class="iconClass()"><?php
if (isset($row_datosproductosdetalle['ico_codigo']) )
{
?>
<?php echo ObtenertextIcono($row_datosproductosdetalle['ico_codigo']); ?>
<?php
  }
  else 
 { ?>
<svg id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
          s22.168-9.943,22.168-22.166C62.168,27.778,52.224,17.832,40,17.832z M40,60.168c-11.121,0-20.168-9.046-20.168-20.166
          c0-11.122,9.047-20.17,20.168-20.17s20.168,9.048,20.168,20.17C60.168,51.122,51.121,60.168,40,60.168z"></path><path fill="#2F2F2F" d="M56.934,39.446c0-3.211-1.926-6.055-4.837-7.309c-0.525-3.899-3.866-6.918-7.907-6.918
          c-1.289,0-2.541,0.329-3.678,0.922c-1.347-1.035-3.025-1.657-4.851-1.657c-4.22,0-7.678,3.291-7.961,7.439
          c-1.58,2.4-2.415,5.193-2.415,8.079c0,1.185,0.141,2.362,0.418,3.5c0.014,0.058,0.045,0.105,0.068,0.158
          c-0.057,0.256-0.097,0.518-0.097,0.789c0,0.792,0.264,1.555,0.742,2.179c-0.143,0.392-0.216,0.805-0.216,1.223
          c0,1.163,0.56,2.238,1.475,2.911c-0.002,0.047-0.003,0.094-0.003,0.141c0,1.995,1.624,3.618,3.62,3.618
          c0.568,0,1.117-0.134,1.619-0.391c0.689,0.353,1.487,0.472,2.249,0.333c0.597,1.195,1.83,2.003,3.225,2.003
          c0.966,0,1.89-0.394,2.565-1.074c0.654-0.032,1.281-0.243,1.82-0.604c1.167,0.78,2.778,0.771,3.975-0.005
          c0.256,0.025,0.515,0.04,0.777,0.04c4.403,0,7.986-3.583,7.986-7.986c0-0.803-0.125-1.594-0.364-2.359
          C56.26,43.104,56.934,41.353,56.934,39.446z M54.934,39.446c0,3.301-2.687,5.986-5.988,5.986c-2.483,0-4.617-1.519-5.517-3.696
          c-0.021-0.076-0.049-0.146-0.088-0.215c-0.048-0.13-0.087-0.263-0.126-0.397c0.322,0.04,0.647,0.067,0.976,0.067
          c4.008,0,7.326-2.97,7.893-6.822C53.822,35.443,54.934,37.338,54.934,39.446z M50.161,32.895c0,0.002,0,0.005,0,0.007
          c0.005,0.102,0.015,0.202,0.015,0.304c0,3.301-2.686,5.986-5.987,5.986c-0.634,0-1.251-0.122-1.843-0.316
          c-0.019-0.007-0.039-0.011-0.058-0.017c-0.417-0.142-0.822-0.316-1.201-0.548c1.568-1.459,2.557-3.535,2.557-5.841
          c0-1.813-0.614-3.48-1.634-4.821c0.693-0.273,1.428-0.429,2.18-0.429C47.385,27.219,49.997,29.739,50.161,32.895z M35.66,26.484
          c3.299,0,5.983,2.685,5.983,5.985c0,3.301-2.684,5.987-5.983,5.987c-3.302,0-5.989-2.686-5.989-5.987
          C29.671,29.169,32.358,26.484,35.66,26.484z M27.367,41.392c-0.05-0.46-0.083-0.923-0.083-1.389c0-1.632,0.314-3.227,0.909-4.716
          c0.279,0.735,0.661,1.418,1.132,2.032c-0.064,0.271-0.105,0.548-0.105,0.833c0,0.222,0.021,0.442,0.063,0.66
          c-0.756,0.558-1.277,1.395-1.433,2.325C27.682,41.208,27.521,41.295,27.367,41.392z M42.002,52.814
          c-0.311,0.37-0.761,0.586-1.275,0.575c-0.01-0.001-0.108-0.013-0.118-0.014c-0.362-0.037-0.706,0.121-0.915,0.412
          c-0.31,0.432-0.788,0.68-1.312,0.68c-0.805,0-1.489-0.608-1.592-1.414c-0.042-0.33-0.245-0.617-0.542-0.767
          c-0.297-0.149-0.649-0.143-0.938,0.021c-0.69,0.384-1.453,0.114-1.781-0.145c-0.364-0.289-0.879-0.288-1.243,0.001
          c-0.206,0.164-0.545,0.358-0.996,0.358c-0.893,0-1.62-0.726-1.62-1.618c0-0.115,0.02-0.245,0.062-0.408
          c0.123-0.475-0.117-0.968-0.565-1.166C28.58,49.07,28.2,48.49,28.2,47.851c0-0.303,0.089-0.603,0.258-0.867
          c0.271-0.423,0.186-0.981-0.198-1.304c-0.372-0.313-0.585-0.762-0.585-1.23c0-0.778,0.557-1.445,1.325-1.586
          c0.491-0.09,0.841-0.529,0.818-1.028c-0.002-0.057-0.009-0.113-0.015-0.117c0-0.66,0.419-1.265,1.042-1.504
          c0.261-0.1,0.468-0.305,0.571-0.564c0.049-0.124,0.069-0.255,0.067-0.385c1.217,0.751,2.645,1.192,4.177,1.192
          c1.331,0,2.583-0.332,3.688-0.91c0.526,0.403,1.099,0.73,1.7,0.989c0.06,0.436,0.158,0.857,0.284,1.268
          c-1.162,1.423-1.799,3.185-1.799,5.033c0,2.327,1.006,4.417,2.6,5.878C42.09,52.751,42.039,52.772,42.002,52.814z M47.52,52.823
          c-3.301,0-5.987-2.685-5.987-5.986c0-1.044,0.291-2.044,0.798-2.936c1.436,2.134,3.864,3.531,6.614,3.531
          c1.662,0,3.206-0.511,4.485-1.382c0.035,0.261,0.075,0.521,0.075,0.787C53.506,50.138,50.821,52.823,47.52,52.823z"></path></g></svg>

<?php }?></span></ert-product-v2-icon><!-- end ngIf: product --><button class="link-portal ng-binding ng-isolate-scope" ert-can="update_products" ng-click="openIconDialog()" type="button" id="ocultar3">Cambiar ícono</button></div></div></label></li>



</ul></div></ert-product-info></section>


<?php
// muestro cuando no hay ingredientes relacionados
if (isset($row_datosingredientesproducto['pla_codigo']))
{
?>

<?php }
else{
?> 
<div ert-can="update_products" ng-if="!product.proportions.length &amp;&amp; !product.productProportions.length &amp;&amp; !product.comboGroups.length" class="ng-scope  ng-isolate-scope "><!-- ngIf: !isCombo(product) --><div ng-if="!isCombo(product)" class="ng-scope "><button id="muestrame1" class="button button-light" ng-click="editProportions()">Agregar ingredientes</button></div><!-- end ngIf: !isCombo(product) --><!-- ngIf: isCombo(product) --></div>


<div ng-if="product.proportions.length" class="ng-scope " id="resultadomuestrame" style="display: none;"><h3><span>Ingredientes </span><button id="muestrabuscacerrar" class="button-icon ng-isolate-scope " ert-can="update_products" ng-click="editProportions()"><span class="icon icon-x"></span></button></h3><section class="side-details product-info"><ert-product-proportions product="product" class="ng-isolate-scope ">

<div class="adder" id="resultadomuestra"><ert-autocomplete class="adder-product autocomplete ng-isolate-scope " focus="focus" placeholder="Buscar ingrediente..." ><input class="input   ng-valid  ng-isolate-scope   ng-dirty   ng-touched           ng-empty   " autofocus id="bs-prodsingredientes"  placeholder="Buscar ingrediente..." autocomplete="off" >

<ul ><div class="registros" id="agrega-registrosingredientes"></div></ul>
</ert-autocomplete></div>

<form method="post" name="form2" action="<?php echo $editFormAction; ?>">
<div class="registros" id="agrega-registrosingredientes2"></div>

 <input type="hidden" name="pla_codigo" id="pla_codigo" value="<?php echo $row_datosproductosdetalle['pla_codigo']; ?>">
  <input type="hidden" name="MM_insert" value="form2">

 </form>

 <?php }?>



<?php
// muestro cuando si hay ingredientes relacionados
if (isset($row_datosingredientesproducto['pla_codigo']))
{
?>



<div ng-if="product.proportions.length" class="ng-scope "><h3><span>Ingredientes </span><button id="muestrabusca" class="button-icon ng-isolate-scope " ert-can="update_products" ng-click="editProportions()"><span class="icon icon-edit"></span></button></h3><section><ert-product-proportions product="product" class="ng-isolate-scope ">

<div class="adder" id="resultadomuestra" style="display: none;"><ert-autocomplete class="adder-product autocomplete ng-isolate-scope " focus="focus" placeholder="Buscar ingrediente..." ><input class="input   ng-valid  ng-isolate-scope   ng-dirty   ng-touched           ng-empty   " autofocus id="bs-prodsingredientes"  placeholder="Buscar ingrediente..." autocomplete="off" >

<ul ><div class="registros" id="agrega-registrosingredientes"></div></ul>
</ert-autocomplete></div>

<form method="post" name="form2" action="<?php echo $editFormAction; ?>">
<div class="registros" id="agrega-registrosingredientes2"></div>

 <input type="hidden" name="pla_codigo" id="pla_codigo" value="<?php echo $row_datosproductosdetalle['pla_codigo']; ?>">
  <input type="hidden" name="MM_insert" value="form2">

 </form>


<ul class="list show items ingredients"><!-- ngRepeat: proportion in product.proportions -->
  <?php if($row_datosingredientesproducto) { do { ?>
<li ng-repeat="proportion in product.proportions" class="ng-scope "><div class="item"><strong class="item-label"><a class="link ng-binding "  href="ingredientes.php?categoriaingrediente=<?php echo $row_datosingredientesproducto['cin_codigo']; ?>&recordID=<?php echo $row_datosingredientesproducto['ing_codigo']; ?>"><?php echo ObtenerNombreIngrediente($row_datosingredientesproducto['ing_codigo']); ?> </a></strong><span class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosingredientesproducto['ing_costo']*$row_datosingredientesproducto['ipr_cantidad'], 2, ',', '.'); ?> </span><strong class="measure ng-binding "><?php echo $row_datosingredientesproducto['ipr_cantidad']; ?> </strong><span class="symbol ng-binding "><?php echo ObtenerNombreUnidad($row_datosingredientesproducto['uni_codigo']); ?></span>

<a  href="ingredientesproductos-eliminar.php?recordID=<?php echo $row_datosingredientesproducto['ipr_codigo']; ?>&cat_codigo=<?php echo $row_datosproductosdetalle['cat_codigo']; ?>&pla_codigo=<?php echo $row_datosproductosdetalle['pla_codigo']; ?>"><button onclick="javascript:return asegurar(); " class="button-icon button-simple ng-scope  ng-isolate-scope  " ert-can="cancel_additions" ng-class="{ loading: isAdditionInProgress(addition) }" ng-click="cancelAddition(addition)" ng-disabled="cancelAdditionDisabled(addition)" ng-if="!disableCancellation"><span class="icon icon-x"></span></button></a>


</div></li>

<?php } while ($row_datosingredientesproducto = mysql_fetch_assoc($datosingredientesproducto)); }
    else  echo  "" ?>
<!-- end ngRepeat: proportion in product.proportions --><!-- ngRepeat: proportion in product.productProportions --><!-- ngRepeat: comboGroup in product.comboGroups --></ul>




</ert-product-proportions></section></div>

<?php }
else{
?> 



 <?php }?>
<!-- end ngIf: ingredient.proportions.length --></div></ui-view></ert-ingredients-show></aside>


<aside id="target" style="
    display: none;
"  ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><ert-ingredients-show-edit ingredient="IngredientsShowEditCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><div class="content"><h2><span class="ng-binding "><?php echo $row_datosproductosdetalle['pla_nombre']; ?></span></h2><section>


<form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >

<ul class="list edit"><li><label class="required"><span>Nombre </span><input name="pla_nombre"  type="text" id="pla_nombre" ng-model="ingredient.name" required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosproductosdetalle['pla_nombre'], ENT_COMPAT, 'utf-8'); ?>" maxlength="45"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ng-valid-maxlength "></label><div class="input-error ng-inactive " ng-messages="form.name.$error"></div></li>
<li><label class="required"><span>Categoría:</span>
<select class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required " name="cat_codigo" id="cat_codigo" required="required">
<option value="" class="">-- elegir --</option>
 <?php
do {  
?>

            <option value="<?php echo $row_datoscategoriaproductos['cat_codigo']?>" <?php if (!(strcmp($row_datoscategoriaproductos['cat_codigo'], htmlentities($row_datosproductosdetalle['cat_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_datoscategoriaproductos['cat_nombre']?></option>

        <?php
} while ($row_datoscategoriaproductos= mysql_fetch_assoc($datoscategoriaproductos));
  $rows = mysql_num_rows($datoscategoriaproductos);
  if($rows > 0) {
      mysql_data_seek($datoscategoriaproductos, 0);
    $row_datoscategoriaproductos= mysql_fetch_assoc($datoscategoriaproductos);
  }
?>
</select>


</label></li>




<li><label class="required"><span>Precio </span><input name="pla_precio"  id="pla_precio" min="0" step="any"  ng-model="ingredient.cost" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " value="<?php echo htmlentities($row_datosproductosdetalle['pla_precio'], ENT_COMPAT, 'utf-8'); ?>" required="" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required "></label><div class="input-error ng-inactive " ng-messages="form.price.$error"></div></li><!-- ngIf: !isCombo(product) --><li ng-if="!isCombo(product)" class="ng-scope "><label><span>Costo </span><input name="pla_costo"  id="pla_costo" min="0" step="any"  ng-model="ingredient.cost" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " value="<?php echo htmlentities($row_datosproductosdetalle['pla_costo'], ENT_COMPAT, 'utf-8'); ?>" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-min ng-valid-max "></label><div class="input-error ng-inactive " ng-messages="form.cost.$error"></div></li><!-- end ngIf: !isCombo(product) -->



<li ng-if="!isCombo(product)" class="ng-scope "  style="display:none"><label><span>Proveedor</span><ert-select-items items="providers" model="product.providerId" class="ng-isolate-scope "><select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " name="" ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required"><option value="" class="ng-binding   " selected="selected"></option><option label="Proveedor Ejemplo" value="number:2">Proveedor Ejemplo</option></select></ert-select-items></label></li><!-- end ngIf: !isCombo(product) -->


<li><label ><span>Cocina:</span>
<select class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required " name="coc_codigo" id="coc_codigo" >
<option value="" class=""></option>
 <?php
do {  
?>

            <option value="<?php echo $row_consultacocinas['coc_codigo']?>" <?php if (!(strcmp($row_consultacocinas['coc_codigo'], htmlentities($row_datosproductosdetalle['coc_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultacocinas['coc_nombre']?></option>

        <?php
} while ($row_consultacocinas= mysql_fetch_assoc($consultacocinas));
  $rows = mysql_num_rows($consultacocinas);
  if($rows > 0) {
      mysql_data_seek($consultacocinas, 0);
    $row_consultacocinas= mysql_fetch_assoc($consultacocinas);
  }
?>
</select>


</label></li>

<li class="ng-scope "><label><span>Mostrar en Módulo Cocina </span>

   <select  class="input ng-pristine   ng-valid  ng-empty  ng-touched" name="pla_cocina" id="pla_cocina">
        <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosproductosdetalle['pla_cocina'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Si</option>
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosproductosdetalle['pla_cocina'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>No</option>
        </select>
</label></li>

<li><label><span>Descripción </span><input name="pla_descripcion"  id="pla_descripcion" value="<?php echo htmlentities($row_datosproductosdetalle['pla_descripcion'], ENT_COMPAT, 'utf-8'); ?>" class="ng-pristine  ng-untouched  ng-valid  ng-empty "></label></li>


<li class="ng-scope "><label><span>Menú Online </span>

   <select name="pla_menu" class="input ng-pristine   ng-valid  ng-empty  ng-touched" >
        <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosproductosdetalle['pla_menu'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Si</option>
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosproductosdetalle['pla_menu'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>No</option>
        </select>
</label></li>

<li class="ng-scope "><label><span>Carta QR </span>

   <select name="pla_menuqr" class="input ng-pristine   ng-valid  ng-empty  ng-touched" >
        <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosproductosdetalle['pla_menuqr'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Si</option>
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosproductosdetalle['pla_menuqr'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>No</option>
        </select>
</label></li>


<li><label><span>Foto </span><ert-help-tooltip class="ng-isolate-scope ">
         <a class="help-tooltip ng-hide " ng-show="$root.displayHelp">
            <span>
               <ng-transclude>Elija entre colocar una foto o ícono. Si elige la foto se borrará lo que se haya elegido como ícono. Si elige ícono se borrará la foto que haya subido.</ng-transclude>
            </span>
         </a>
      </ert-help-tooltip><input name="pla_imagen" readonly="readonly" type="text"  id="pla_imagen" class="input-half ng-pristine   ng-valid  ng-not-empty ng-valid-required  ng-touched   "  value="<?php echo htmlentities($row_datosproductosdetalle['pla_imagen'], ENT_COMPAT, 'utf-8'); ?>" ></ert-product-icon></span><a  class="link" title="Subir Imagen" id="button" onclick= "javascript:subirimagenplato();" style="
    padding: 0 0 0px 10px;
"><span>Subir</span></a> - <a class="link" title="Eliminar Imagen" id="buttoneli"  ><span>Eliminar</span></a></label></li>


<li><label><span>Ícono </span></span>  <a class="link"  data-toggle="modal" data-target="#myModalicon" >Cambiar ícono</a> - <a class="link" title="Eliminar Ícono" id="buttoneliicon"  ><span>Eliminar</span></a></label></li>


<li><label class=""><span>Tiempo de preparación (minutos)  </span><ert-help-tooltip class="ng-isolate-scope ">
         <a class="help-tooltip ng-hide " ng-show="$root.displayHelp">
            <span>
               <ng-transclude>Monitor de cocina (KDS). Establece el tiempo de preparación para el producto. En caso de que el tiempo preestablecido se haya excedido, el estado del producto cambiará color rojo indicando el tiempo 'Demorado'.</ng-transclude>
            </span>
         </a>
      </ert-help-tooltip><input name="pla_timepreparacion"  id="pla_timepreparacion" min="0"   type="number" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " value="<?php echo htmlentities($row_datosproductosdetalle['pla_timepreparacion'], ENT_COMPAT, 'utf-8'); ?>" type="number" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max  "></label><div class="input-error ng-inactive " ng-messages="form.price.$error"></div></li>


<li><label><span>Activo</span><label class="checkbox"><input type="checkbox" value="0"   id="pla_estado"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosproductosdetalle['pla_estado']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li><!-- ngIf: !isCombo(product) --><li ng-if="!isCombo(product)" class="ng-scope "><label><span>Control de Stock</span><label class="checkbox"><input type="checkbox" value="0"   id="pla_control"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosproductosdetalle['pla_control']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label><div class="input-error ng-inactive " ng-messages="form.stockControl.$error"></div></label></li><!-- end ngIf: !isCombo(product) --><!-- ngIf: !isCombo(product) --><li ng-if="!isCombo(product)" class="ng-scope "><label><span>Permitir vender sin disponibilidad</span><label class="checkbox"><input type="checkbox" value="0"   id="pla_vender"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosproductosdetalle['pla_vender']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li><!-- end ngIf: !isCombo(product) --></ul>





<div class="button-container outdent"><button class="button button-action" type="submit" id="myButton2"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='productoslista.php?categoriaproducto=<?php echo $row_datosproductosdetalle['cat_codigo']; ?>&recordID=<?php echo $row_datosproductosdetalle['pla_codigo']; ?>'">Cancelar</a>

  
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
    if( pla_nombre.value==="" )
        return false;
    if( cat_codigo.value==="" )
        return false;
        if( pla_precio.value==="" )
        return false;
    return true;


}

var myButton = document.getElementById("myButton2");
myButton.disabled = true;
var pla_nombre = document.form1.pla_nombre;
var cat_codigo = document.form1.cat_codigo;
var pla_precio = document.form1.pla_precio;
var pla_menu = document.form1.pla_menu;
var pla_menuqr = document.form1.pla_menuqr;
var pla_timepreparacion = document.form1.pla_timepreparacion;
pla_nombre.onkeyup = cat_codigo.onchange  = activarBoton;
pla_nombre.onkeyup = pla_menu.onchange  = activarBoton;
pla_nombre.onkeyup = pla_menuqr.onchange  = activarBoton;
pla_nombre.onkeyup = pla_precio.onkeyup  = activarBoton;
pla_descripcion.onkeyup  = activarBoton;
pla_costo.onkeyup  = activarBoton;
pla_control.onclick  = activarBoton;
pla_estado.onclick  = activarBoton;
pla_vender.onclick  = activarBoton;
coc_codigo.onclick  = activarBoton;
pla_cocina.onclick  = activarBoton;
pla_timepreparacion.onkeyup  = activarBoton;



</script>

<script>
$(document).ready(function(){
  $("#myButton2").click(function(){
    $("#myButton2").addClass("loading");
  });



$('#pla_control').on('change', function(){
   $('#hdncustom7').val(this.checked ? 1 : 0);
});
$('#pla_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});
$('#pla_vender').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});
});



</script>
  <input type="hidden" name="col_codigo" id="icocodigo" value="<?php echo htmlentities($row_datosproductosdetalle['col_codigo'], ENT_COMPAT, 'utf-8'); ?>">
         <input type="hidden" name="ico_codigo" id="colcodigo" value="<?php echo htmlentities($row_datosproductosdetalle['ico_codigo'], ENT_COMPAT, 'utf-8'); ?>">
<input type="hidden" value="<?php echo $row_datosproductosdetalle['pla_control']; ?>" id="hdncustom7" name="pla_control" />
<input type="hidden" value="<?php echo $row_datosproductosdetalle['pla_vender']; ?>" id="hdncustom9" name="pla_vender" />
<input type="hidden" value="<?php echo $row_datosproductosdetalle['pla_estado']; ?>" id="hdncustom8" name="pla_estado" />
 <input type="hidden" name="MM_update" value="form1">
      <input type="hidden" name="pla_codigo" value="<?php echo $row_datosproductosdetalle['pla_codigo']; ?>">
  </div>
<div class="modal " id="myModalicon" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-left: 0!important;">
  <div class="modal-dialog overlay" role="document" style="padding-left: 0!important;">
    
    <?php include("generar-vista-iconos.php"); ?>
       

     
    </div>
  </div>
</div>



  </form></section></div></ert-ingredients-show-edit></ui-view></ert-ingredients-show><?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe el producto seleccionado.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>
  <!-- Modal de platos y bebidas-->



