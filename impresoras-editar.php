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


$varDato_datoscocinas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datoscocinas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscocinas = sprintf("SELECT * FROM impresoras WHERE impresoras.imp_codigo= %s", GetSQLValueString($varDato_datoscocinas, "int"));
$datoscocinas = mysql_query($query_datoscocinas, $conexion_restaurant) or die(mysql_error());
$row_datoscocinas = mysql_fetch_assoc($datoscocinas);
$totalRows_datoscocinas = mysql_num_rows($datoscocinas);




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
              
           $("#imp_nombre").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( imp_nombre.value==="" )    
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var imp_nombre = document.form1.imp_nombre;
imp_nombre.onkeyup =   activarBoton;
imp_estado.onclick  = activarBoton;
document.form1.imp_nombre.focus();



});
</script>
<aside  id="target2"  ui-view="" class="ng-scope ">
   <ert-users-show user="UsersShowCtrl.currentUser()" class="ng-scope  ng-isolate-scope ">
      <div class="content">
        <?php if ($row_datoscocinas > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datoscocinas['imp_nombre']; ?></span><div  class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Impresora"><a <?php 
 echo "href='impresoras-eliminar.php?recordID=".$row_datoscocinas['imp_codigo']."'"; ?>  data-confirm="Are you sure you want to delete?"
>

<button  class="button-icon"  title="Eliminar Impresora"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2>
         <section>
            <ul class="list show">

<li><label><span>Interfaz </span><strong class="ng-binding ">Driver Sistema Operativo</strong></label></li>

               <li><label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datoscocinas['imp_nombre']; ?></strong></label></li>

               <li><label><span>Cocinas </span><strong ng-show="printer.kitchens.length"><!-- ngRepeat: kitchenId in printer.kitchens --><span ng-repeat="kitchenId in printer.kitchens" class="ng-binding  ng-scope ">- <?php echo ObtenerNombreCocinas($row_datoscocinas['coc_codigo']); ?> <br></span><!-- end ngRepeat: kitchenId in printer.kitchens --></strong></label></li>

               <li><label><span>Impresora por defecto </span><strong class="ng-binding "><?php 
  if ($row_datoscocinas['imp_isdefault']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>
              
               <li><label><span>Activo </span><strong class="ng-binding "><?php 
  if ($row_datoscocinas['imp_estado']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>
               
            </ul>
         </section>
      </div>
   </ert-users-show>
</aside>



<?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe la impresora seleccionada.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?>




