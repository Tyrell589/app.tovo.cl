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


$varDato_datosusuarios = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosusuarios = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosusuarios = sprintf("SELECT * FROM usuario WHERE usuario.usu_codigo= %s", GetSQLValueString($varDato_datosusuarios, "int"));
$datosusuarios = mysql_query($query_datosusuarios, $conexion_restaurant) or die(mysql_error());
$row_datosusuarios = mysql_fetch_assoc($datosusuarios);
$totalRows_datosusuarios = mysql_num_rows($datosusuarios);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaroles = "SELECT * FROM rol ORDER BY rol.rol_nombre ASC";
$consultaroles = mysql_query($query_consultaroles, $conexion_restaurant) or die(mysql_error());
$row_consultaroles = mysql_fetch_assoc($consultaroles);
$totalRows_consultaroles = mysql_num_rows($consultaroles);
?>
    <?php

                  // 17:16:18         
$row_listausuarios2=$row_datosusuarios['usu_lastlogin'];
$newDate2 = date("d/m/y H:i:s", strtotime($row_listausuarios2));             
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
              
           $("#usu_login").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( usu_login.value==="" )    
        return false;
          if( usu_contrasena.value==="" )
        return false;
         if( rol_codigo.value==="" )
        return false;
              if( usu_email.value==="" )
        return false;
     if( usu_nombre.value==="" )
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var usu_login = document.form1.usu_login;
var usu_contrasena = document.form1.usu_contrasena;
var rol_codigo = document.form1.rol_codigo;
var usu_email = document.form1.usu_email;
var usu_nombre = document.form1.usu_nombre;

usu_login.onkeyup = usu_contrasena.onkeyup =  activarBoton;
usu_login.onkeyup = rol_codigo.onchange = activarBoton;
usu_login.onkeyup = usu_email.onkeyup = activarBoton;
usu_login.onkeyup = usu_nombre.onkeyup = activarBoton;
usu_telefono.onkeyup  = activarBoton;
usu_estado.onclick  = activarBoton;
usu_repartidor.onclick  = activarBoton;
document.form1.usu_login.focus();



});
</script>
<aside  id="target2"  ui-view="" class="ng-scope ">
   <ert-users-show user="UsersShowCtrl.currentUser()" class="ng-scope  ng-isolate-scope ">
      <div class="content">
        <?php if ($row_datosusuarios > 0) { // Show if recordset not empty ?>
<h2><span class="ng-binding "><?php echo $row_datosusuarios['usu_login']; ?></span><div ert-can="update_ingredients" class="ng-isolate-scope "><ert-icon-edit title="Editar Usuario" ui-sref="ingredients.show.edit({ ingredientId: ingredient.id })" class="ng-isolate-scope " href="#!/ingredients/2/edit"><button class="button-icon" id="ocultar" ng-click="onClick()" ng-disabled="disabled"><span class="icon icon-edit"></span></button></ert-icon-edit></div><div ert-can="destroy_ingredients" class="ng-isolate-scope "><ert-icon-button class="icon-trash ng-isolate-scope "  title="Eliminar Usuario"><a  href="usuario-eliminar.php?recordID=<?php echo $row_datosusuarios['usu_codigo']; ?>" data-confirm='Are you sure you want to delete?'">

<button  class="button-icon" ng-click="destroyCategory(category)" ng-disabled="::!isEmpty(category)" title="Eliminar Usuario"  ><span class="icon icon-trash"></span></button>
</a></ert-icon-button></div></h2>
         <section>
            <ul class="list show">
               <li><label><span>Usuario </span><strong class="ng-binding "><?php echo $row_datosusuarios['usu_login']; ?></strong></label></li>
               <li><label><span>Rol </span><strong class="ng-binding "><?php echo ObtenerNombreRoles($row_datosusuarios['rol_codigo']); ?></strong></label></li>
               <li><label><span>PIN </span><strong class="ng-binding "><?php 
  if ($row_datosusuarios['usu_pin']!=NULL )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>

               <li><label><span>E-mail </span><strong class="ng-binding "><?php echo $row_datosusuarios['usu_email']; ?></strong></label></li>
               <li><label><span>Nombre </span><strong class="ng-binding "><?php echo $row_datosusuarios['usu_nombre']; ?></strong></label></li>
               <li><label><span>Teléfono </span><strong class="ng-binding "><?php echo $row_datosusuarios['usu_telefono']; ?></strong></label></li>
              
               <li><label><span>Es repartidor </span><strong class="ng-binding "><?php 
  if ($row_datosusuarios['usu_repartidor']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>
               <li><label><span>Activo </span><strong class="ng-binding "><?php 
  if ($row_datosusuarios['usu_estado']==1 )
  echo "Si"; 
  else 
  echo "No"; ?></strong></label></li>
               <li>
                  <label>
                     <span>Último Login </span>
                     <strong>
                        <ert-datetime date="user.lastSignInAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datosusuarios['usu_lastlogin']) ) { echo $newDate2; }else {}?></ert-datetime>
                     </strong>
                  </label>
               </li>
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
         <h2><span class="ng-binding "><?php echo $row_datosusuarios['usu_login']; ?></span></h2>
         <section>
        <form action="<?php echo $editFormAction; ?>" name="form1"  id="form1" method="post" class="ng-pristine  ng-valid  ng-valid-required " autocomplete="off"  >
               <!-- ngIf: !isSupportUser -->
               <ul class="list edit ng-scope " ng-if="!isSupportUser">
                  <li>
                     <label class="required"><span>Usuario </span><input class="input-half ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required ng-valid-pattern " name="usu_login"  type="text" id="usu_login"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosusuarios['usu_login'], ENT_COMPAT, 'utf-8'); ?>" maxlength="20"  required=""> </label>
                        <div class="input-error ng-inactive " id="input-error"></div>
                      
                     
                  </li>
                  <li><label class="required"><span>Clave </span><input id="usu_contrasena" style="display: none;" class="input-half ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required ng-valid-pattern " name="usu_contrasena"  type="text" id="usu_contrasena"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosusuarios['usu_contrasena'], ENT_COMPAT, 'utf-8'); ?>" maxlength="30"  required=""><a class="link" id="muestrabusca">Modificar</a></label>


                  <li>
                     <label class="required">
                        <span>Rol </span>
                        <select class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty "  name="rol_codigo"   id="rol_codigo">
                       
                            <?php
do {  
?>
            <option value="<?php echo $row_consultaroles['rol_codigo']?>" <?php if (!(strcmp($row_consultaroles['rol_codigo'], htmlentities($row_datosusuarios['rol_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultaroles['rol_nombre']?></option>
        <?php
} while ($row_consultaroles = mysql_fetch_assoc($consultaroles));
  $rows = mysql_num_rows($consultaroles);
  if($rows > 0) {
      mysql_data_seek($consultaroles, 0);
    $row_consultaroles = mysql_fetch_assoc($consultaroles);
  }
?>
                        </select>
                     </label>
                     <!-- ngIf: form.role_id.$dirty -->
                  </li>

  <li><label class=""><span>PIN </span><input id="usu_pines" style="display: none;" class="input-half ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required ng-valid-pattern " name="usu_pines"  type="text"  class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-not-empty ng-valid-required " value="<?php echo htmlentities($row_datosusuarios['usu_pin'], ENT_COMPAT, 'utf-8'); ?>" maxlength="8"><a onclick="verDetalleCrearPin(/<?php echo $row_datosusuarios["usu_codigo"]; ?>/)" class="link pr-1 ng-binding " id="muestrabuscamodipin">Modificar</a><a onclick="verDetalleEliminarpin(/<?php echo $row_datosusuarios["usu_codigo"]; ?>/)" class="link ng-binding " >Eliminar</a></label>


                  <li>


                
                  <li>
                     <label class="required"><span>E-mail </span><input name="usu_email" type="email" required="" id="usu_email" value="<?php echo htmlentities($row_datosusuarios['usu_email'], ENT_COMPAT, 'utf-8'); ?>"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-email ng-valid-required "></label><!-- ngIf: form.email.$dirty -->
                  </li>
                  <li>
                     <label class="required"><span>Nombre </span><input name="usu_nombre" type="text" required=""  id="usu_nombre" value="<?php echo htmlentities($row_datosusuarios['usu_nombre'], ENT_COMPAT, 'utf-8'); ?>" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required "></label><!-- ngIf: form.name.$dirty -->
                  </li>
                  <li><label><span>Teléfono </span><input name="usu_telefono" type="text"  id="usu_telefono" value="<?php echo htmlentities($row_datosusuarios['usu_telefono'], ENT_COMPAT, 'utf-8'); ?>" class="ng-pristine  ng-untouched  ng-valid  ng-empty "></label></li>
               
                  <li>
                     <label><span>Es repartidor </span><label class="checkbox"><input  value="0"   id="usu_repartidor"  type="checkbox"  class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosusuarios['usu_repartidor']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label><!-- ngIf: form.admin.$dirty -->
                  </li>
                  <li><label><span>Activo </span><label class="checkbox"><input type="checkbox" value="0"   id="usu_estado"  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " <?php 
  if ($row_datosusuarios['usu_estado']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span></span></label></label></li>
               </ul>
               <!-- end ngIf: !isSupportUser --><!-- ngIf: isSupportUser -->
             
<div class="button-container outdent"><button class="button button-action" type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <a class="button button-light" onclick="window.location.href='usuario.php?recordID=<?php echo $row_datosusuarios['usu_codigo']; ?>'">Cancelar</a>
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
    $('#myButton').removeClass(("loading"), 3000);
  });


$('#usu_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});
$('#usu_repartidor').on('change', function(){
   $('#hdncustom9').val(this.checked ? 1 : 0);
});
});

</script>
  



     <input type="hidden" name="MM_update" value="form1">

<input type="hidden" value="<?php echo $row_datosusuarios['usu_repartidor']; ?>" id="hdncustom9" name="usu_repartidor" />
<input type="hidden" value="<?php echo $row_datosusuarios['usu_estado']; ?>" id="hdncustom8" name="usu_estado" />
 <input type="hidden" name="MM_update" value="form1">
             
     <input type="hidden" name="usu_codigo" value="<?php echo $row_datosusuarios['usu_codigo']; ?>">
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

        <!-- MUESTRA EL MODAL PARA ELIMINAR PIN -->
  <div id="div-resultseliminarpin"></div>
        <!-- MUESTRA EL MODAL PARA CREAR PIN -->
  <div id="div-resultscrearpin"></div>



