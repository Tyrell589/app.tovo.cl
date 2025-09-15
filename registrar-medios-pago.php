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
  $insertSQL = sprintf("INSERT INTO tipopago (tpa_nombre, tpa_estado) VALUES (%s,  %s)",
                       GetSQLValueString($_POST['tpa_nombre'], "text"),
                    GetSQLValueString($_POST['tpa_estado'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "medios-pago.php";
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

tpa_nombre.onkeyup = activarBoton;

document.form1.tpa_nombre.focus();



});
</script>

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>NUEVO MEDIO DE PAGO</span></h2>
<section>
<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
      <ul class="list edit">
         <li>
            <label class="required"><span>Nombre </span><input class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-maxlength   ng-touched   " name="tpa_nombre" name="tpa_nombre" maxlength="20"  required="" autocomplete="off"> </label><!-- ngIf: form.short_login.$dirty -->
                 <div class="input-error ng-inactive " id="input-error"></div>
         </li>
         <li><label><span>Activo </span><label class="checkbox"><input type="checkbox" value="1" name="tpa_estado"  id="tpa_estado"  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " checked> <span></span></label></label></li>
      </ul>
      <div class="button-container outdent">

       <button type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Guardar
</button>
<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");

  });

});



$('#tpa_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});


</script>

       <button class="button button-light"  onclick="window.location.href='medios-pago.php'">Cancelar</button></div>
<input type="hidden" value="1" id="hdncustom8" name="tpa_estado" />
        <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
  <input type="hidden" name="MM_insert" value="form1" />
   </form>
</section>

</section>









</div></ert-guests-new></aside>
<?php
mysql_free_result($consultaroles);
?>
