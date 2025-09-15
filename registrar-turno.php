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
  $insertSQL = sprintf("INSERT INTO turno (tur_nombre, tur_inicio, tur_fin) VALUES (%s,  %s,  %s)",
                       GetSQLValueString($_POST['tur_nombre'], "text"),
                       GetSQLValueString($_POST['tur_inicio'], "date"),
                       GetSQLValueString($_POST['tur_fin'], "date"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "turnos.php";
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

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>NUEVO TURNO</span></h2>
<section>
<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
      <ul class="list edit">
         <li>
            <label class="required"><span>Nombre </span><input class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-maxlength   ng-touched   " name="tur_nombre" id="tur_nombre" maxlength="20"  required="" autocomplete="off"> </label><!-- ngIf: form.short_login.$dirty -->
                 <div class="input-error ng-inactive " id="input-error"></div>
         </li>
         <li><label class="required"><span class="ng-binding ">Inicio </span><input name="tur_inicio" id="tur_inicio" required="" type="time" class="ng-pristine    ng-empty ng-invalid ng-invalid-required   ng-touched  "></label></li>
<li><label class="required"><span class="ng-binding ">Fin </span><input name="tur_fin" id="tur_fin" required="" type="time" class="ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  "></label></li>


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


</script>

       <button class="button button-light"  onclick="window.location.href='turnos.php'" type="button">Cancelar</button></div>
        <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">
  <input type="hidden" name="MM_insert" value="form1" />
   </form>
</section>

</section>









</div></ert-guests-new></aside>
<?php
mysql_free_result($consultaroles);
?>
