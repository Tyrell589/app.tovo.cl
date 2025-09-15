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
$query_datosproductosdetalle = sprintf("SELECT * FROM cliente WHERE cli_codigo=%s", GetSQLValueString($varDato_datosproductosdetalle, "int"));
$datosproductosdetalle = mysql_query($query_datosproductosdetalle, $conexion_restaurant) or die(mysql_error());
$row_datosproductosdetalle = mysql_fetch_assoc($datosproductosdetalle);
$totalRows_datosproductosdetalle = mysql_num_rows($datosproductosdetalle);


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



<aside id="target2" ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><div class="content ng-scope ">
  <?php if ($totalRows_datosproductosdetalle > 0) { // Show if recordset not empty ?>

<h2><span class="ng-binding "><?php echo $row_datosproductosdetalle['cli_nombre']; ?></span><div ert-can="update_ingredients" class="ng-isolate-scope "><ert-icon-edit title="Editar Cliente"  class="ng-isolate-scope " "><button class="button-icon" id="ocultar" ng-click="onClick()" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div ert-can="destroy_ingredients" class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Cliente"><a <?php 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT * FROM orden where cli_codigo='".$row_datosproductosdetalle['cli_codigo']."'";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);

  if ($row_datosproductosdetalle['cli_codigo']==$row_datosplatos2['cli_codigo']) 
  echo "data-confirmm='Are you sure you want to delete?'"; 
else 
 
  echo "href='clientes-eliminar.php?recordID=".$row_datosproductosdetalle['cli_codigo']."'"; ?> 
<?php 
  if ($row_datosproductosdetalle['cli_codigo']==$row_datosplatos2['cli_codigo'] ) 
  echo "href='clientes-eliminar.php?recordID=".$row_datosproductosdetalle['cli_codigo']."'"; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>>

<button     class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Cliente"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2>


<section><ert-product-info product="product" class="ng-isolate-scope "><div class="product-description ng-binding "></div><div class="product-info">

<ul class="list show">
    <li>
        <label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datosproductosdetalle['cli_nombre']; ?></strong></label>
    </li>
    <li>
        <label><span>Email </span><strong class="ng-binding "><?php echo $row_datosproductosdetalle['cli_email']; ?></strong></label>
    </li>
    <li>
        <label><span>Teléfono </span><strong class="ng-binding "><?php echo $row_datosproductosdetalle['cli_telefono']; ?></strong></label>
    </li>
    <li>
        <label><span>Dirección </span><strong class="ng-binding "><?php echo $row_datosproductosdetalle['cli_direccion']; ?> <?php echo $row_datosproductosdetalle['cli_numero']; ?> <?php echo $row_datosproductosdetalle['cli_piso']; ?> <?php echo $row_datosproductosdetalle['cli_barrio']; ?></strong></label>
    </li>
    <li>
        <label><span>Comentario </span><strong class="ng-binding "><?php echo $row_datosproductosdetalle['cli_comentario']; ?></strong></label>
    </li>
    <li>
        <label><span>Nro. Tributario </span><strong class="ng-binding "><?php echo $row_datosproductosdetalle['cli_ruc']; ?></strong></label>
    </li>
   
    <li>
        <label><span>Activo </span><strong class="ng-binding "><?php 
  if ($row_datosproductosdetalle['cli_estado']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label>
    </li>
</ul>



</div></ert-product-info></section>



<!-- end ngIf: ingredient.proportions.length --></div></ui-view></ert-ingredients-show></aside>


<aside id="target" style="
    display: none;
"  ui-view="" class="ng-scope "><ert-ingredients-show ingredient="IngredientsShowCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><!-- uiView: --><ui-view class="ng-scope "><ert-ingredients-show-edit ingredient="IngredientsShowEditCtrl.currentIngredient()" class="ng-scope  ng-isolate-scope "><div class="content"><h2><span class="ng-binding "><?php echo $row_datosproductosdetalle['cli_nombre']; ?></span></h2><section>


<form action="<?php echo $editFormAction; ?>" name="form2"  id="form2" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >

<ul class="list edit">
    <li>
        <label class="required"><span>Nombre </span>
            <input autocomplete="off" name="cli_nombre" id="cli_nombre" required type="text"  class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  " value="<?php echo htmlentities($row_datosproductosdetalle['cli_nombre'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
        <div class="input-error ng-inactive " id="input-error"></div>

    </li>
    <li>
        <label><span>Email </span>
            <input autocomplete="off" name="cli_email" id="cli_email" type="email" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-email " value="<?php echo htmlentities($row_datosproductosdetalle['cli_email'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
    </li>
    <li>
        <label><span>Teléfono </span>
            <input autocomplete="off" name="cli_telefono" type="text" id="cli_telefono" class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="<?php echo htmlentities($row_datosproductosdetalle['cli_telefono'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
    </li>
    <li>
        <label><span>Dirección </span>
            <input autocomplete="off" name="cli_direccion" placeholder="Calle" type="text" id="cli_direccion" class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="<?php echo htmlentities($row_datosproductosdetalle['cli_direccion'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
        <label class="newline">
            <input autocomplete="off" class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty " name="cli_numero" id="cli_numero"  placeholder="Número" value="<?php echo htmlentities($row_datosproductosdetalle['cli_numero'], ENT_COMPAT, 'utf-8'); ?>">
            <input autocomplete="off" class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty "  name="cli_piso" id="cli_piso"  placeholder="Piso / Depto" value="<?php echo htmlentities($row_datosproductosdetalle['cli_piso'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
        <label class="newline">
            <input  name="cli_barrio" id="cli_barrio" autocomplete="off" placeholder="Barrio" class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="<?php echo htmlentities($row_datosproductosdetalle['cli_barrio'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
    </li>
    <li>
        <label><span>Comentario </span>
            <input  autocomplete="off" name="cli_comentario" id="cli_comentario"  class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="<?php echo htmlentities($row_datosproductosdetalle['cli_comentario'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
    </li>
    <li>
        <label><span>Nro. Tributario </span>
            <input  autocomplete="off" name="cli_ruc" placeholder="CUIT, RFC, RUC" oninput="maxLengthCheckRuc(this)" type="number" maxlength = "20" min="20" max="99999999999999999999"  id="cli_ruc"  class="ng-pristine  ng-untouched  ng-valid  ng-empty " value="<?php echo htmlentities($row_datosproductosdetalle['cli_ruc'], ENT_COMPAT, 'utf-8'); ?>">
        </label>
    </li>
     <script>
  function maxLengthCheckRuc(object)
  {
    if (object.value.length > object.maxLength)
      object.value = object.value.slice(0, object.maxLength)
  }
</script>
  
    <li style="display:none">
        <label><span>Medio de Pago</span>
            <ert-select-items items="paymentTypes" model="guest.paymentTypeId" class="ng-isolate-scope ">
                <select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required "  ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required">
                    <option value="" class="ng-binding   " selected="selected"></option>
                    <option label="Cheque" value="number:5">Cheque</option>
                    <option label="Cta. Cte." value="number:2">Cta. Cte.</option>
                    <option label="Efectivo" value="number:1">Efectivo</option>
                    <option label="Tarj. Crédito" value="number:3">Tarj. Crédito</option>
                    <option label="Tarj. Débito" value="number:4">Tarj. Débito</option>
                    <option label="Voucher" value="number:6">Voucher</option>
                </select>
            </ert-select-items>
        </label>
    </li>
    <li style="display:none">
        <label style="display:none"><span>Descuento </span>
            <input class="input-half percent ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-min ng-valid-max ng-valid-step " max="100" min="1" ng-model="guest.discountPercentage" placeholder="Porcent." step="0.01" type="number"> <span class="symbol">%</span></label>
    </li>
    <li style="display:none">
        <label><span>Tiene Cta. Cte.</span>
            <label class="checkbox">
                <input ng-model="guest.hasCurrentAccount" type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty "> <span></span></label>
        </label>
    </li>
<li><label><span>Activo</span><label class="checkbox"><input type="checkbox" value="0"   id="cli_estado"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosproductosdetalle['cli_estado']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li>
</ul>



<div class="button-container outdent"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='clientes.php?recordID=<?php echo $row_datosproductosdetalle['cli_codigo']; ?>'">Cancelar</a>

  
<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
               $('#input-error').find('span').remove(); 
               $("#cli_nombre").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
             
    }
    else {
        myButton.disabled=true;
         $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
            $("#cli_nombre").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
          
               
    }
}

function verificar() {
    if( cli_nombre.value==="" )
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cli_nombre = document.form2.cli_nombre;
cli_nombre.onkeyup = activarBoton;
document.form2.cli_nombre.focus();

var myButton = document.getElementById("myButton");
myButton.disabled = true;

cli_email.onkeyup  = activarBoton;
cli_telefono.onkeyup  = activarBoton;
cli_direccion.onkeyup  = activarBoton;
cli_numero.onkeyup  = activarBoton;
cli_piso.onkeyup  = activarBoton;
cli_barrio.onkeyup  = activarBoton;
cli_comentario.onkeyup  = activarBoton;
cli_ruc.onkeyup  = activarBoton;
cli_estado.onclick  = activarBoton;



});
</script>


<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });




$('#cli_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});

});

</script>

<input type="hidden" value="<?php echo $row_datosproductosdetalle['cli_estado']; ?>" id="hdncustom8" name="cli_estado" />
 <input type="hidden" name="MM_update" value="form2">
      <input type="hidden" name="cli_codigo" value="<?php echo $row_datosproductosdetalle['cli_codigo']; ?>">
  </div></form></section></div></ert-ingredients-show-edit></ui-view></ert-ingredients-show><?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe el cliente seleccionado.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>



