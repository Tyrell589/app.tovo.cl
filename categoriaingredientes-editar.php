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



$varDato_datoscategoriaingredientes = "0";
if (isset($_GET["recordID"])) {
  $varDato_datoscategoriaingredientes = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaingredientes = sprintf("SELECT * FROM categoriaingrediente WHERE cin_codigo=%s", GetSQLValueString($varDato_datoscategoriaingredientes, "int"));
$datoscategoriaingredientes = mysql_query($query_datoscategoriaingredientes, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaingredientes = mysql_fetch_assoc($datoscategoriaingredientes);
$totalRows_datoscategoriaingredientes = mysql_num_rows($datoscategoriaingredientes);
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


<aside  id="target2" ui-view="" class="ng-scope"><ert-ingredient-categories-show category="IngredientCategoriesShowCtrl.currentCategory()" class="ng-scope ng-isolate-scope"><div class="content">
    <?php if ($row_datoscategoriaingredientes > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding"><?php echo $row_datoscategoriaingredientes['cin_nombre']; ?></span><div ert-can="update_product_categories" class="ng-isolate-scope"><ert-icon-edit title="Editar Categoría" ui-sref="ingredientCategories.edit({ ingredientCategoryId: category.id })" class="ng-isolate-scope" href="#" ><button class="button-icon" ng-click="onClick()" ng-disabled="disabled"  id="ocultar"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div ert-can="destroy_product_categories" class="ng-isolate-scope"><a  <?php 
 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT COUNT(cin_codigo)  AS Total FROM ingrediente where cin_codigo='".$row_datoscategoriaingredientes['cin_codigo']."' GROUP BY cin_codigo;";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);


  if (isset($row_datosplatos2['Total']) ) 
  echo ""; 
else 
 
  echo "href='categoriaingredientes-eliminar.php?recordID=".$row_datoscategoriaingredientes['cin_codigo']."'"; ?> <?php 
  if (isset($row_datosplatos2['Total']) )
  echo ""; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>><button    <?php 
  if (isset($row_datosplatos2['Total']) )
  echo "disabled"; 
else 
 
  echo ""; ?> class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Categoría"  ><span class="icon icon-trash"></span></button>
</a></div></h2><ul class="list show"><li><label><span>Nombre </span><strong class="ng-binding"><?php echo $row_datoscategoriaingredientes['cin_nombre']; ?></strong></label></li></ul></div>
</aside>

<aside   id="target"  style="
    display: none;
" ui-view="" class="ng-scope"><ert-ingredient-categories-edit category="IngredientCategoriesEditCtrl.currentCategory()" class="ng-scope  ng-isolate-scope "><div class="content"><h2><span class="ng-binding "><?php echo $row_datoscategoriaingredientes['cin_nombre']; ?></span></h2><section>
<form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
<ul class="list edit">
<li><label class="required"><span>Nombre </span><input ert-focus="focus.onName" name="cin_nombre" type="text" id="cin_nombre" ng-model="category.name" required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datoscategoriaingredientes['cin_nombre'], ENT_COMPAT, 'utf-8'); ?>"></label><!-- ngIf: form.name.$dirty --></li>
</ul>
<div class="button-container outdent"><button  type="submit"  class="button button-action" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a  onclick="window.location.href='categoriaingredientes.php?recordID=<?php echo $row_datoscategoriaingredientes['cin_codigo']; ?>'" class="button button-light" ng-click="onCancel()">Cancelar</a>
 <input type="hidden" name="MM_update" value="form1">
      <input type="hidden" name="cin_codigo" value="<?php echo $row_datoscategoriaingredientes['cin_codigo']; ?>">

  <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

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
    if( cin_nombre.value==="" )
        return false;
   
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cin_nombre = document.form1.cin_nombre;

cin_nombre.onkeyup = cin_nombre.onkeyup = activarBoton;

</script>

</div></form></section></div></ert-ingredient-categories-edit><?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe la categoria seleccionada.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>
