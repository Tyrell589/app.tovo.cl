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



$varDato_datoscategoriamesadetalle = "0";
if (isset($_GET["recordID"])) {
  $varDato_datoscategoriamesadetalle = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriamesadetalle = sprintf("SELECT * FROM categoriamesa WHERE cme_codigo!=99 and cme_codigo!=120   and cme_codigo=%s", GetSQLValueString($varDato_datoscategoriamesadetalle, "int"));
$datoscategoriamesadetalle = mysql_query($query_datoscategoriamesadetalle, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriamesadetalle = mysql_fetch_assoc($datoscategoriamesadetalle);
$totalRows_datoscategoriamesadetalle = mysql_num_rows($datoscategoriamesadetalle);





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


<aside id="target2" ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><div class="content ng-scope "><h2><span class="ng-binding "><?php echo $row_datoscategoriamesadetalle['cme_nombre']; ?></span><div ert-can="update_ingredients" class="ng-isolate-scope "><ert-icon-edit title="Editar Producto" ui-sref="ingredients.show.edit({ ingredientId: ingredient.id })" class="ng-isolate-scope " href="#!/ingredients/2/edit"><button class="button-icon" id="ocultar" ng-click="onClick()" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div ert-can="destroy_ingredients" class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Producto"><a <?php 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT * FROM mesa where cme_codigo='".$row_datoscategoriamesadetalle['cme_codigo']."'";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);

  if ($row_datoscategoriamesadetalle['cme_codigo']==$row_datosplatos2['cme_codigo']) 
  echo "data-confirmm='Are you sure you want to delete?'"; 
else 
 
  echo "href='salon-eliminar.php?recordID=".$row_datoscategoriamesadetalle['cme_codigo']."'"; ?> <?php 
  if ($row_datoscategoriamesadetalle['cme_codigo']==$row_datosplatos2['cme_codigo'] ) 
  echo ""; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>>

<button    class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Producto"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2><section><ert-product-info product="product" class="ng-isolate-scope "><div class="product-info"><ul class="list show"><li><label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datoscategoriamesadetalle['cme_nombre']; ?></strong></label></li>
<!-- ngIf: !isCombo(product) -->


</ul></div></ert-product-info></section>



<!-- end ngIf: ingredient.proportions.length --></div></ui-view></ert-ingredients-show></aside>


<aside id="target" style="
    display: none;
"  ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><ert-ingredients-show-edit ingredient="IngredientsShowEditCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><div class="content"><h2><span class="ng-binding "><?php echo $row_datoscategoriamesadetalle['cme_nombre']; ?></span></h2><section>


<form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >

<ul class="list edit"><li><label class="required"><span>Nombre </span><input name="cme_nombre"  type="text" id="cme_nombre" ng-model="ingredient.name" required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datoscategoriamesadetalle['cme_nombre'], ENT_COMPAT, 'utf-8'); ?>" maxlength="45"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ng-valid-maxlength "></label><div class="input-error ng-inactive " ng-messages="form.name.$error"></div></li>


<!-- end ngIf: !isCombo(product) --></ul>





<div class="button-container outdent"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='salon.php?recordID=<?php echo $row_datoscategoriamesadetalle['cme_codigo']; ?>'">Cancelar</a>

  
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
    if( cme_nombre.value==="" )
        return false;
    
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cme_nombre = document.form1.cme_nombre;

cme_nombre.onkeyup  = activarBoton;

</script>

<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });




});

</script>

 <input type="hidden" name="MM_update" value="form1">
      <input type="hidden" name="cme_codigo" value="<?php echo $row_datoscategoriamesadetalle['cme_codigo']; ?>">
  </div></form></section></div></ert-ingredients-show-edit></ui-view></ert-ingredients-show></aside>



