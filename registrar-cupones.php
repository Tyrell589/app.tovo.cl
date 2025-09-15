<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "true";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && true) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "login.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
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




$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO cupon (cup_nombre, cup_numcodigo, cup_valor, cup_tipodescuento, cup_montominimo, cup_horaapertura, cup_horacierre, cup_lunes, cup_martes, cup_miercoles, cup_jueves, cup_viernes, cup_sabado, cup_domingo, cup_estadolunes,cup_estadomartes,cup_estadomiercoles,cup_estadojueves,cup_estadoviernes,cup_estadosabado,cup_estadodomingo) VALUES (%s,%s,  %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['cup_nombre'], "text"),
                       GetSQLValueString($_POST['cup_numcodigo'], "text"),
                        GetSQLValueString($_POST['cup_valor'], "double"),
                       GetSQLValueString($_POST['cup_tipodescuento'], "int"),
                       GetSQLValueString($_POST['cup_montominimo'], "double"),
                       GetSQLValueString($_POST['cup_horaapertura'], "text"),
                       GetSQLValueString($_POST['cup_horacierre'], "text"),
                       GetSQLValueString($_POST['cup_lunes'], "text"),
                      GetSQLValueString($_POST['cup_martes'], "text"),
                      GetSQLValueString($_POST['cup_miercoles'], "text"),
                      GetSQLValueString($_POST['cup_jueves'], "text"),
                      GetSQLValueString($_POST['cup_viernes'], "text"),
                      GetSQLValueString($_POST['cup_sabado'], "text"),
                      GetSQLValueString($_POST['cup_domingo'], "text"),
                      GetSQLValueString($_POST['cup_estadolunes'], "int"),
                      GetSQLValueString($_POST['cup_estadomartes'], "int"),
                      GetSQLValueString($_POST['cup_estadomiercoles'], "int"),
                      GetSQLValueString($_POST['cup_estadojueves'], "int"),
                      GetSQLValueString($_POST['cup_estadoviernes'], "int"),
                      GetSQLValueString($_POST['cup_estadosabado'], "int"),
                      GetSQLValueString($_POST['cup_estadodomingo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "online-cupones.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}


?>


<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
              


    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( cup_nombre.value==="" )    
        return false;
          if( cup_numcodigo.value==="" )
        return false;
         if( cup_valor.value==="" )
        return false;
              if( cup_tipodescuento.value==="" )
        return false;
     
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cup_nombre = document.form1.cup_nombre;
var cup_numcodigo = document.form1.cup_numcodigo;
var cup_valor = document.form1.cup_valor;
var cup_tipodescuento = document.form1.cup_tipodescuento;


cup_nombre.onkeyup = cup_nombre.onkeyup =  activarBoton;
cup_numcodigo.onkeyup = cup_numcodigo.onchange = activarBoton;
cup_valor.onkeyup = cup_valor.onkeyup = activarBoton;
cup_tipodescuento.onkeyup = cup_tipodescuento.onchange = activarBoton;
document.form1.cup_nombre.focus();



});



//end function setInputFilter
</script>
<style type="text/css">
   *:before,
*:after {
  box-sizing: content-box !important;
}

   
</style>
<aside ui-view="" class="ng-scope ">









 <ert-coupons-new class="ng-isolate-scope ">
      <div class="content">
         <h2><span class="ng-binding ">Nuevo cupón </span></h2>
         <section class="section-content">
    <form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
      <ul class="list edit">
               <ul class="list edit">
                  <li>
                     <label class="required"><span class="ng-binding ">Nombre </span><input name="cup_nombre" maxlength="25"  id="cup_nombre" required="" type="text" class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-maxlength   ng-touched  " autocomplete="off"></label>
                     <div class="input-error ng-inactive " id="input-error"></div>
                  </li>
                  <li>
                     <label class="required"><span class="ng-binding ">Código </span><input name="cup_numcodigo" id="cup_numcodigo" maxlength="15"  required="" type="text" class="ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required ng-valid-maxlength  " autocomplete="off"></label>
                     <div class="input-error ng-inactive " id="input-error2"></div>
                  </li>
                  <li>
                     <label class="required">
                        <span class="ng-binding ">Descuento </span><input class="input-half ng-pristine    ng-empty ng-valid-min ng-valid-step ng-invalid ng-invalid-required   ng-touched  " min="1" id="cup_valor" name="cup_valor"  required="" step="0.1" type="number" autocomplete="off">
                        <ert-select-items class="input-sm ng-isolate-scope "  label=""   required="">
                           <select class="input ng-pristine  ng-untouched   ng-empty input-sm ng-invalid ng-invalid-required  " name="cup_tipodescuento" id="cup_tipodescuento"  required="required">
                              <option value="" class="ng-binding   " selected="selected"></option>
                              <option label="%"  value="1">%</option>
                              <option label="S/" value="0"><?php echo $row_obtenervariable['var_moneda']; ?></option>
                           </select>
                        </ert-select-items>
                     </label>
                     <div class="input-error ng-inactive " id="input-error3"></div>
                     <div class="input-error ng-inactive " id="input-error4"></div>
                  </li>
                  <!-- ngIf: couponsV2Enabled -->
                  <li ng-if="couponsV2Enabled" class="ng-scope "><label><span class="ng-binding ">Días y horarios habilitados </span><span  class="ng-binding ">Lunes a domingo<br>De 00:00 a 23:59</span> <a data-loading-text="Cargando..." data-toggle="modal" data-target="#myModal" class="button-link ng-binding " >Editar</a></label></li>
                  <!-- end ngIf: couponsV2Enabled --><!-- ngIf: couponsV2Enabled -->
                  <li ng-if="couponsV2Enabled" class="ng-scope ">
                     <label>
                        <span class="ng-binding ">Monto mínimo</span>
                        <div class="input-wrapper">
                           <div class="input-container"><span class="symbol-disabled ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?> </span><input class="input-prefix ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-step " min="0" name="cup_montominimo" id="cup_montominimo" step="0.1" type="number"></div>
                        </div>
                     </label>
                  </li>
                  <!-- end ngIf: couponsV2Enabled -->
               </ul>
        
            <div class="button-container outdent">
              <ert-button class="button-action ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  disabled="disabled"  type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>
               <ert-button class="button-light ng-isolate-scope " >
                  <button class="button ng-isolate-scope "  onclick="window.location.href='online-cupones.php'">
                     <ng-transclude>Cancelar</ng-transclude>
                  </button>
               </ert-button>
            </div>


<ert-dialog accept-text="Guardar" caption="Días y horarios habilitados" class="schedule-dialog ng-isolate-scope " " >
<div class="modal " id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="padding-left: 0!important;">
   <div class="overlay" >
      <div class="dialog" >
         <div class="dialog-title">
            <strong class="ng-binding">Días y horarios habilitados</strong>
            <button class="button-icon button-simple" data-dismiss="modal"><span class="icon icon-x"></span></button>
         </div>

         <div class="dialog-content">
            <div class="ng-transclude">
               <div class="content ng-scope">
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Dom</span>
                        <input class="day-checkbox" name="cup_domingo" value="DO" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Lun</span>
                        <input class="day-checkbox" name="cup_lunes" value="LU" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Mar</span>
                        <input class="day-checkbox" name="cup_martes" value="MA" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Mie</span>
                        <input class="day-checkbox" name="cup_miercoles" value="MI" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Jue</span>
                        <input class="day-checkbox" name="cup_jueves" value="JU" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Vie</span>
                        <input class="day-checkbox" name="cup_viernes" value="VI" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
                  <div class="schedule-days ng-scope">
                     <label class="fd-checkbox">
                        <span class="label ng-binding">Sab</span>
                        <input class="day-checkbox" name="cup_sabado" value="SA" type="checkbox" checked>
                        <span class="checkmark"></span>
                     </label>
                  </div>
               </div>

               <div class="schedule-time ng-scope">
                  <span class="ng-binding">De</span>
                  <input class="input-half" name="cup_horaapertura" value="00:00" type="time">
                  <span class="ng-binding">hasta</span>
                  <input class="input-half" name="cup_horacierre" value="23:59" type="time">
               </div>
            </div>
         </div>
         <div class="button-container" ng-show="!wrapper"><button class="button button-action ng-binding  ng-isolate-scope " data-dismiss="modal"">Aceptar</button> ></div>
      </div>
   </div>
</ert-dialog>

<!-- Inputs hidden -->
<input type="hidden" id="estadodomingo" name="cup_estadodomingo" value="1">
<input type="hidden" id="estadolunes" name="cup_estadolunes" value="1">
<input type="hidden" id="estadomartes" name="cup_estadomartes" value="1">
<input type="hidden" id="estadomiercoles" name="cup_estadomiercoles" value="1">
<input type="hidden" id="estadojueves" name="cup_estadojueves" value="1">
<input type="hidden" id="estadoviernes" name="cup_estadoviernes" value="1">
<input type="hidden" id="estadosabado" name="cup_estadosabado" value="1">



<!-- Script para manejar los checkboxes -->



        <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
  <input type="hidden" name="MM_insert" value="form1" />
   </form>


         </section>
      </div>
     

   </ert-coupons-new>
<script>
setTimeout(function () {
  const checkboxes = document.querySelectorAll('ert-dialog .day-checkbox');

  checkboxes.forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
      const dia = checkbox.name.replace('cup_', '').toLowerCase();
      const hiddenInput = document.getElementById('estado' + dia);

      if (hiddenInput) {
        hiddenInput.value = checkbox.checked ? '1' : '0';
     //   console.log(`✔️ estado${dia} = ${hiddenInput.value}`);
      } else {
        //console.warn(`❌ No se encontró el input hidden con id="estado${dia}"`);
      }
    });

    // Ejecutar evento al inicio para sincronizar estado
    checkbox.dispatchEvent(new Event('change'));
  });
}, 300); // pequeño retardo para asegurar que el DOM ya cargó


document.addEventListener('DOMContentLoaded', function () {
  const overlay = document.querySelector('ert-dialog .overlay');
  const botonEditar = document.getElementById('muestrabuscadias');
  const cerrarBtn = document.querySelector('ert-dialog .button-icon');

  // Asegurarse que el modal esté oculto al inicio
  if (overlay) {
    overlay.style.display = 'none';
  }

  // Mostrar el modal al hacer clic en "Editar"
  botonEditar.addEventListener('click', function (e) {
    e.preventDefault();
    if (overlay) {
      overlay.style.display = 'block';
    }
  });

  // Cerrar el modal al hacer clic en la "X"
  cerrarBtn.addEventListener('click', function () {
    if (overlay) {
      overlay.style.display = 'none';
    }
  });
});


</script>


<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
$('#myButton').removeClass(("loading"), 3000);
  });

});





</script>


</aside>
