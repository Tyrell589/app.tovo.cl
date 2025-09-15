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


$varDato_datosturnos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosturnos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosturnos = sprintf("SELECT * FROM turno WHERE turno.tur_codigo= %s", GetSQLValueString($varDato_datosturnos, "int"));
$datosturnos = mysql_query($query_datosturnos, $conexion_restaurant) or die(mysql_error());
$row_datosturnos = mysql_fetch_assoc($datosturnos);
$totalRows_datosturnos = mysql_num_rows($datosturnos);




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
              
           $("#tur_nombre").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

       if( tur_nombre.value==="" )    
        return false;
      if( tur_inicio.value==="" )    
        return false;
      if( tur_fin.value==="" )    
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var tur_nombre = document.form1.tur_nombre;
var tur_inicio = document.form1.tur_inicio;
var tur_fin = document.form1.tur_fin;


tur_nombre.onkeyup = tur_inicio.onchange = activarBoton;

tur_inicio.onchange = tur_fin.onchange = activarBoton;

document.form1.tur_nombre.focus();



});
</script>

<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)


$tur_inicio=$row_datosturnos['tur_inicio'];
$tur_inicios = date("H:i", strtotime($tur_inicio)); 

$tur_fin=$row_datosturnos['tur_fin'];
$tur_fines = date("H:i", strtotime($tur_fin)); 

?>
<aside  id="target2"  ui-view="" class="ng-scope ">
   <ert-users-show user="UsersShowCtrl.currentUser()" class="ng-scope  ng-isolate-scope ">
      <div class="content">
        <?php if ($row_datosturnos > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datosturnos['tur_nombre']; ?></span><div class="ng-isolate-scope "><ert-icon-edit title="Editar Turno"  class="ng-isolate-scope " ><button class="button-icon" id="ocultar" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div  class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Turno"><a <?php 

 
 echo "href='turnos-eliminar.php?recordID=".$row_datosturnos['tur_codigo']."'"; ?> data-confirm="Are you sure you want to delete?"; ?>


<button  class="button-icon"  title="Eliminar Turno"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2>
         <section>
            <ul class="list show">
               <li><label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datosturnos['tur_nombre']; ?></strong></label></li>
              
               <li><label><span>Hora de inicio </span><strong class="ng-binding "><?php echo $tur_inicios; ?></strong></label></li>

  <li><label><span>Hora de Fin </span><strong class="ng-binding "><?php echo $tur_fines; ?></strong></label></li>
               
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
         <h2><span class="ng-binding "><?php echo $row_datosturnos['tur_nombre']; ?></span></h2>
         <section>
        <form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
               <!-- ngIf: !isSupportUser -->
               <ul class="list edit ng-scope " ng-if="!isSupportUser">
                  <li>
                     <label class="required"><span>Nombre </span><input class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-maxlength   ng-touched  " name="tur_nombre"  type="text" id="tur_nombre"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosturnos['tur_nombre'], ENT_COMPAT, 'utf-8'); ?>" maxlength="20" autocomplete="off"> </label>
                        <div class="input-error ng-inactive " id="input-error"></div>
                      
                     </li>
              <li><label class="required"><span class="ng-binding ">Inicio </span><input name="tur_inicio" id="tur_inicio" required="" value="<?php echo htmlentities($row_datosturnos['tur_inicio'], ENT_COMPAT, 'utf-8'); ?>" type="time" class="ng-pristine    ng-empty ng-invalid ng-invalid-required   ng-touched  "></label></li>
<li><label class="required"><span class="ng-binding ">Fin </span><input name="tur_fin" id="tur_fin" required="" type="time" value="<?php echo htmlentities($row_datosturnos['tur_fin'], ENT_COMPAT, 'utf-8'); ?>" class="ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  "></label></li>




               </ul>
               <!-- end ngIf: !isSupportUser --><!-- ngIf: isSupportUser -->
             
<div class="button-container outdent"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='turnos.php?recordID=<?php echo $row_datosturnos['tur_codigo']; ?>'">Cancelar</a>
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
    $('#myButton').removeClass(("loading"), 3000);
  });


$('#tur_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});

});

</script>
  



     <input type="hidden" name="MM_update" value="form1">

 <input type="hidden" name="MM_update" value="form1">
             
     <input type="hidden" name="tur_codigo" value="<?php echo $row_datosturnos['tur_codigo']; ?>">
  </div>



            </form>
         </section>
       
      </div>
   </ert-users-edit>
<?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe el turno seleccionado.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>




