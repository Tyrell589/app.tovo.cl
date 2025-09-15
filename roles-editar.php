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
?>
<?php
$varDato_datosroles = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosroles = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosroles = sprintf("SELECT * FROM rol WHERE rol.rol_codigo =%s", GetSQLValueString($varDato_datosroles, "int"));
$datosroles = mysql_query($query_datosroles, $conexion_restaurant) or die(mysql_error());
$row_datosroles = mysql_fetch_assoc($datosroles);
$totalRows_datosroles = mysql_num_rows($datosroles);
?>

<?php
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
?>
<script>
  $(document).ready(function(){
     $('#target').hide();
    $("#mostrar").on( "click", function() {
      $('#target').show(); //muestro mediante id
      $('.target').show(); //muestro mediante clase
     });



    $("#muestrabusca").on( "click", function() {
      $('#usu_contrasena').show(); //muestro mediante id
    

     });
   
       $("#muestrabusca").on( "click", function() {
      $('#muestrabusca').hide(); //muestro mediante id
    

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

        $('#input-error').find('span').remove();
    }
    else {
        myButton.disabled=true;
          $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
       
   
               
    }
}

function verificar() {

      if( rol_nombre.value==="" )    
        return false;
      if( rol_cerrarmesas.value==="" )    
        return false;
      if( rol_crearadicioness.value==="" )    
        return false;
      if( rol_cancelaradicioness.value==="" )    
        return false;
      if( rol_listarventass.value==="" )    
        return false;
      if( rol_editarprecioss.value==="" )    
        return false;
      if( rol_editarcostoss.value==="" )    
        return false;
        
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var rol_nombre = document.form1.rol_nombre;
var rol_cerrarmesas = document.form1.rol_cerrarmesas;
var rol_crearadicioness = document.form1.rol_crearadicioness;
var rol_cancelaradicioness = document.form1.rol_cancelaradicioness;
var rol_listarventass = document.form1.rol_listarventass;
var rol_editarprecioss = document.form1.rol_editarprecioss;
var rol_editarcostoss = document.form1.rol_editarcostoss;

rol_nombre.onkeyup = activarBoton;
rol_cerrarmesas.onclick = activarBoton;
rol_crearadicioness.onclick = activarBoton;
rol_cancelaradicioness.onclick = activarBoton;
rol_listarventass.onclick = activarBoton;
rol_editarprecioss.onclick = activarBoton;
rol_editarcostoss.onclick = activarBoton;

document.form1.rol_nombre.focus();



});
</script>
</script>
<aside  id="target2"  ui-view="" class="ng-scope ">
   <ert-users-show user="UsersShowCtrl.currentUser()" class="ng-scope  ng-isolate-scope ">
      <div class="content">
        <?php if ($row_datosroles > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datosroles['rol_nombre']; ?></span><div ert-can="update_ingredients" class="ng-isolate-scope "><ert-icon-edit title="Editar Producto" ui-sref="ingredients.show.edit({ ingredientId: ingredient.id })" class="ng-isolate-scope " href="#!/ingredients/2/edit"><button class="button-icon" id="ocultar" ng-click="onClick()" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Usuario"><a  href="roles-eliminar.php?recordID=<?php echo $row_datosroles['rol_codigo']; ?>" data-confirm='Are you sure you want to delete?'">

<button  class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Usuario"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></h2>
         <section>
            <ul class="list show">
               <li><label><span>Cod. Rol </span><strong class="ng-binding "><?php echo $row_datosroles['rol_codigo']; ?></strong></label></li>
               <li><label><span>Rol </span><strong class="ng-binding "><?php echo $row_datosroles['rol_nombre']; ?></strong></label></li>
               
            
          
            </ul>
         </section>

 <h3 class="margined"><span>Permisos</span></h3>
         <section>
            <h4>Restaurante</h4>
            <ul class="list show permissions compact">
               <!-- ngRepeat: (permission, name) in permissions.restaurant -->
               <li ng-class="{ disabled: !allowedTo(permission) }" ng-repeat="(permission, name) in permissions.restaurant" class="ng-scope <?php 
  if ($row_datosroles['rol_cerrarmesa']==1 )
  echo ""; 
  else 
  echo "disabled"; ?>"><span class="icon icon-<?php 
  if ($row_datosroles['rol_cerrarmesa']==1 )
  echo "check"; 
  else 
  echo "x"; ?> " ng-class="allowedTo(permission) ? 'icon-check' : 'icon-x'"></span> <span class="ng-binding ">Cerrar mesa</span></li>
               <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
               <li ng-class="{ disabled: !allowedTo(permission) }" ng-repeat="(permission, name) in permissions.restaurant" class="ng-scope <?php 
  if ($row_datosroles['rol_crearadiciones']==1 )
  echo ""; 
  else 
  echo "disabled"; ?>"><span class="icon icon-<?php 
  if ($row_datosroles['rol_crearadiciones']==1 )
  echo "check"; 
  else 
  echo "x"; ?>"></span> <span class="ng-binding ">Crear adiciones</span></li>
               <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
               <li ng-class="{ disabled: !allowedTo(permission) }" ng-repeat="(permission, name) in permissions.restaurant" class="ng-scope <?php 
  if ($row_datosroles['rol_cancelaradiciones']==1 )
  echo ""; 
  else 
  echo "disabled"; ?>"><span class="icon icon-<?php 
  if ($row_datosroles['rol_cancelaradiciones']==1 )
  echo "check"; 
  else 
  echo "x"; ?>"></span> <span class="ng-binding ">Cancelar adiciones</span></li>
               <!-- end ngRepeat: (permission, name) in permissions.restaurant -->

                <li ng-class="{ disabled: !allowedTo(permission) }" ng-repeat="(permission, name) in permissions.restaurant" class="ng-scope <?php 
  if ($row_datosroles['rol_editarprecios']==1 )
  echo ""; 
  else 
  echo "disabled"; ?>"><span class="icon icon-<?php 
  if ($row_datosroles['rol_editarprecios']==1 )
  echo "check"; 
  else 
  echo "x"; ?>"></span> <span class="ng-binding ">Modificar precio al adicionar</span></li>
               <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
                <li ng-class="{ disabled: !allowedTo(permission) }" ng-repeat="(permission, name) in permissions.restaurant" class="ng-scope <?php 
  if ($row_datosroles['rol_editarcostos']==1 )
  echo ""; 
  else 
  echo "disabled"; ?>"><span class="icon icon-<?php 
  if ($row_datosroles['rol_editarcostos']==1 )
  echo "check"; 
  else 
  echo "x"; ?>"></span> <span class="ng-binding ">Modificar costo del ingrediente al adicionar</span></li>
               <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
            </ul>
         </section>
         <section>
            <h4>Ventas</h4>
            <ul class="list show permissions compact">
               <!-- ngRepeat: (permission, name) in permissions.sales -->
               <li ng-class="{disabled: !allowedTo(permission)}" ng-repeat="(permission, name) in permissions.sales" class="ng-scope <?php 
  if ($row_datosroles['rol_listarventas']==1 )
  echo ""; 
  else 
  echo "disabled"; ?>"><span class="icon icon-<?php 
  if ($row_datosroles['rol_listarventas']==1 )
  echo "check"; 
  else 
  echo "x"; ?> " ng-class="allowedTo(permission) ? 'icon-check' : 'icon-x'"></span> <span class="ng-binding ">Listar</span></li>
            
            </ul>
         </section>


      </div>
   </ert-users-show>
</aside>



<aside id="target" style="
    display: none;
"  class="ng-scope ">
   <ert-roles-edit master-role="RolesEditCtrl.currentRole()" class="ng-scope  ng-isolate-scope ">
      <div class="sticky-wrapper">
         <div class="content">
            <h2><span class="ng-binding "><?php echo $row_datosroles['rol_nombre']; ?></span></h2>
            <section>
    <form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
                  <ul class="list edit">
                     <li>
                     <label class="required"><span>Nombre </span><input class="input-half ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required ng-valid-pattern " name="rol_nombre"  type="text" id="rol_nombre"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosroles['rol_nombre'], ENT_COMPAT, 'utf-8'); ?>" maxlength="20"  required=""> </label>
                        <div class="input-error ng-inactive " id="input-error"></div>
                      
                     
                  </li>
                 
               </ul>
               <!-- end ngIf: !isSupportUser --><!-- ngIf: isSupportUser -->
             
         </section>

  <h3 class="margined"><span>Permisos</span></h3>
            <section>
               <h4>Restaurante</h4>
               <ul class="list edit">
                  <!-- ngRepeat: (permission, name) in permissions.restaurant -->
                  <li  class="ng-scope "><label class="checkbox setting"><input  type="checkbox" value="0"   id="rol_cerrarmesas" <?php 
  if ($row_datosroles['rol_cerrarmesa']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding ">Cerrar mesa</span></label></li>
                  <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
                
                  <li ng-repeat="(permission, name) in permissions.restaurant" class="ng-scope "><label class="checkbox setting"><input  type="checkbox"   value="0"  id="rol_crearadicioness" <?php 
  if ($row_datosroles['rol_crearadiciones']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding ">Crear adiciones</span></label></li>
                  <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
                  <li  class="ng-scope "><label class="checkbox setting"><input  type="checkbox"  value="0" id="rol_cancelaradicioness" <?php 
  if ($row_datosroles['rol_cancelaradiciones']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding " >Cancelar adiciones</span></label></li>
                  <!-- end ngRepeat: (permission, name) in permissions.restaurant -->

                             <li  class="ng-scope "><label class="checkbox setting"><input  type="checkbox"  value="0" id="rol_editarprecioss" <?php 
  if ($row_datosroles['rol_editarprecios']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding " >Modificar precio al adicionar</span></label></li>
                  <!-- end ngRepeat: (permission, name) in permissions.restaurant -->
                             <li  class="ng-scope "><label class="checkbox setting"><input  type="checkbox"  value="0" id="rol_editarcostoss" <?php 
  if ($row_datosroles['rol_editarcostos']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding " >Modificar costo del ingrediente al adicionar</span></label></li>
                  <!-- end ngRepeat: (permission, name) in permissions.restaurant -->        
               </ul>
            </section>


             <section>
               <h4>Ventas</h4>
               <ul class="list edit">
                  <!-- ngRepeat: (permission, name) in permissions.sales -->
                  <li class="ng-scope "><label class="checkbox setting"><input  type="checkbox"  value="0" id="rol_listarventass" <?php 
  if ($row_datosroles['rol_listarventas']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span class="ng-binding ">Listar</span></label></li>
                  <!-- end ngRepeat: (permission, name) in permissions.sales -->
                 
               </ul>
            </section>

       
      </div>
           <div class="button-container"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='roles.php?recordID=<?php echo $row_datosroles['rol_codigo']; ?>'">Cancelar</a></div>

           <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
    $('#myButton').removeClass(("loading"), 3000);
  });


$('#rol_cerrarmesas').on('change', function(){
   $('#hdncustom1').val(this.checked ? 1 : 0);
});
$('#rol_crearadicioness').on('change', function(){
   $('#hdncustom2').val(this.checked ? 1 : 0);
});
$('#rol_cancelaradicioness').on('change', function(){
   $('#hdncustom3').val(this.checked ? 1 : 0);
});
$('#rol_listarventass').on('change', function(){
   $('#hdncustom4').val(this.checked ? 1 : 0);
});
$('#rol_editarprecioss').on('change', function(){
   $('#hdncustom5').val(this.checked ? 1 : 0);
});
$('#rol_editarcostoss').on('change', function(){
   $('#hdncustom6').val(this.checked ? 1 : 0);
});
});

</script>
  



     <input type="hidden" name="MM_update" value="form1">

<input type="hidden" value="<?php echo $row_datosroles['rol_cerrarmesa']; ?>" id="hdncustom1" name="rol_cerrarmesa" />
<input type="hidden" value="<?php echo $row_datosroles['rol_crearadiciones']; ?>" id="hdncustom2" name="rol_crearadiciones" />
<input type="hidden" value="<?php echo $row_datosroles['rol_cancelaradiciones']; ?>" id="hdncustom3" name="rol_cancelaradiciones" />
<input type="hidden" value="<?php echo $row_datosroles['rol_listarventas']; ?>" id="hdncustom4" name="rol_listarventas" />
<input type="hidden" value="<?php echo $row_datosroles['rol_editarprecios']; ?>" id="hdncustom5" name="rol_editarprecios" />
<input type="hidden" value="<?php echo $row_datosroles['rol_editarcostos']; ?>" id="hdncustom6" name="rol_editarcostos" />
 <input type="hidden" name="MM_update" value="form1">
             
     <input type="hidden" name="rol_codigo" value="<?php echo $row_datosroles['rol_codigo']; ?>">
  </div>



            </form>
      </div>
   </ert-roles-edit>
   </ert-users-edit>
<?php }
else{
?> 
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo">No existe el rol seleccionado.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div>


        <?php }?></aside>




