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


$varDato_datostipopago = "0";
if (isset($_GET["recordID"])) {
  $varDato_datostipopago = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datostipopago = sprintf("SELECT * FROM tipopago WHERE tipopago.tpa_codigo= %s", GetSQLValueString($varDato_datostipopago, "int"));
$datostipopago = mysql_query($query_datostipopago, $conexion_restaurant) or die(mysql_error());
$row_datostipopago = mysql_fetch_assoc($datostipopago);
$totalRows_datostipopago = mysql_num_rows($datostipopago);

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



</script>
<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
              
           $("#tpa_nombre").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( tpa_nombre.value==="" )    
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var tpa_nombre = document.form1.tpa_nombre;
tpa_nombre.onkeyup =   activarBoton;
tpa_estado.onclick  = activarBoton;
document.form1.tpa_nombre.focus();



});
</script>
<aside  id="target2"  ui-view="" class="ng-scope ">
   <ert-users-show user="UsersShowCtrl.currentUser()" class="ng-scope  ng-isolate-scope ">
      <div class="content">
        <?php if ($row_datostipopago > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datostipopago['tpa_nombre']; ?></span><div class="ng-isolate-scope "><ert-icon-edit title="Editar M. de Pago"  class="ng-isolate-scope " ><button class="button-icon" id="ocultar" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div  class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar M. de Pago"><a <?php 


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos2 = "SELECT * FROM orden where ord_tipopago='".$row_datostipopago['tpa_codigo']."' or ord_tipopago2='".$row_datostipopago['tpa_codigo']."'";
$datosplatos2 = mysql_query($query_datosplatos2, $conexion_restaurant) or die(mysql_error());
$row_datosplatos2 = mysql_fetch_assoc($datosplatos2);
$totalRows_datosplatos2 = mysql_num_rows($datosplatos2);

  if ($row_datostipopago['tpa_codigo']==$row_datosplatos2['ord_tipopago'] or $row_datostipopago['tpa_codigo']==$row_datosplatos2['ord_tipopago2']) 
  echo "data-confirmm='Are you sure you want to delete?'"; 
else 
 
  echo "href='medios-pago-eliminar.php?recordID=".$row_datostipopago['tpa_codigo']."'"; ?> <?php 
  if ($row_datostipopago['tpa_codigo']==$row_datosplatos2['ord_tipopago'] or $row_datostipopago['tpa_codigo']==$row_datosplatos2['ord_tipopago2']) 
  echo ""; 
else 
 
  echo "data-confirm='Are you sure you want to delete?'"; ?>  <?php 
  if ($row_datostipopago['flg_del']==1 ) 
  echo "disabled"; 
else 
 
  echo ""; ?>
>


<button  class="button-icon"  title="Eliminar M. de Pago"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2>
         <section>
            <ul class="list show">
               <li><label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datostipopago['tpa_nombre']; ?></strong></label></li>
              
               <li><label><span>Activo </span><strong class="ng-binding "><?php 
  if ($row_datostipopago['tpa_estado']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>
               
            </ul>
         </section>
      </div>
   </ert-users-show>
</aside>



<aside  id="target" style="
    display: none;
"  ui-view="" class="ng-scope ">
   <ert-users-edit user="UsersEditCtrl.currentUser()" class="ng-scope  ng-isolate-scope ">
      <div class="content">
         <h2><span class="ng-binding "><?php echo $row_datostipopago['tpa_nombre']; ?></span></h2>
         <section>
        <form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
               <!-- ngIf: !isSupportUser -->
               <ul class="list edit ng-scope " ng-if="!isSupportUser">
                  <li>
                     <label class="required"><span>Nombre </span><input class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-maxlength   ng-touched   <?php 
  if ($row_datostipopago['tpa_codigo']==0 )
  echo "desactivede"; 
else 
  echo ""; ?> " <?php 
  if ($row_datostipopago['tpa_codigo']==0 )
  echo "readonly"; 
else 
  echo ""; ?> name="tpa_nombre"  type="text" id="tpa_nombre"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datostipopago['tpa_nombre'], ENT_COMPAT, 'utf-8'); ?>" maxlength="20" autocomplete="off"> </label>
                        <div class="input-error ng-inactive " id="input-error"></div>
                      
                     </li>
               <li><label><span>Activo </span><label class="checkbox"><input type="checkbox" value="0"   id="tpa_estado"  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datostipopago['tpa_estado']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li>

 <?php
if ($row_datostipopago['tpa_codigo']==0 )
{
?>

<p><em>Este es un medio de pago del sistema. No se puede cambiar el nombre ni tampoco desactivar.</em></p>
<?php
  }
  else 
 { ?><?php }?>
               </ul>
               <!-- end ngIf: !isSupportUser --><!-- ngIf: isSupportUser -->
             
<div class="button-container outdent"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='medios-pago.php?recordID=<?php echo $row_datostipopago['tpa_codigo']; ?>'">Cancelar</a>
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
    $('#myButton').removeClass(("loading"), 3000);
  });


$('#tpa_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});

});

</script>
  



     <input type="hidden" name="MM_update" value="form1">


<input type="hidden" value="<?php echo $row_datostipopago['tpa_estado']; ?>" id="hdncustom8" name="tpa_estado" />
 <input type="hidden" name="MM_update" value="form1">
             
     <input type="hidden" name="tpa_codigo" value="<?php echo $row_datostipopago['tpa_codigo']; ?>">
  </div>



            </form>
         </section>
       
      </div>
   </ert-users-edit>
<?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe el usuario seleccionado.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>




