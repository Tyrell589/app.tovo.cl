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


// *** Redirect if username exists
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO arqueodinero (arq_fechaapertura, arq_hora,arq_montoinicial, arq_monto, arq_diferencia,usu_codigo) VALUES (%s,%s,%s,%s,%s,%s)",
                      
                       GetSQLValueString($_POST['arq_fechaapertura'], "date"),
                       GetSQLValueString($_POST['arq_hora'], "date"),
                       GetSQLValueString($_POST['arq_monto'], "double"),
GetSQLValueString($_POST['arq_monto'], "double"),
                       GetSQLValueString(-$_POST['arq_monto'], "double"),
                       GetSQLValueString($_SESSION["MM_IdUsuario"], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "arqueo-dinero.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}


?>


<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)


$hoyd = date("d/m/Y");      
$horahoyd = date("H:i:s"); 
?>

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
    if( arq_fechaapertura.value==="" )
        return false;
    if( arq_monto.value==="" )
        return false;
      if( arq_monto.value<0 )
        return false;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var arq_fechaapertura = document.form1.arq_fechaapertura;
var arq_hora = document.form1.arq_hora;
var arq_monto = document.form1.arq_monto;
arq_fechaapertura.onkeyup = arq_monto.onkeyup = activarBoton;

arq_monto.onkeyup = arq_monto.onkeyup = activarBoton;

</script>
<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>NUEVO ARQUEO DE CAJA</span></h2>

<section>
<form action="<?php echo $editFormAction; ?>" autocomplete="off" name="form1" novalidate="" id="form1" method="post" class="ng-pristine   ng-valid-min ng-invalid ng-invalid-required  ">
<ul class="list edit">
<li><label class="required"><span>Hora de Apertura</span> 
<input class="input-half ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required " ng-model="cashCount.openedAt" required type="date" name="arq_fechaapertura" id="arq_fechaapertura" value="<?php echo date("Y-m-d");?>"> 

<input class="input-half ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required " ng-model="cashCount.openedAt" required name="arq_hora" id="arq_hora" value="<?php  echo $horahoyd; ?>" type="time"><ert-help-tooltip class="ng-isolate-scope ">
<a class="help-tooltip" ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Hora a partir de la cual se empiazan a tener en cuenta los ingresos y egresos en este arqueo de caja. Se puede usar ingresar hora anterior a la actual para que se tengan en cuenta ventas que se realizaron más temprano cuando todavía no estaba el arqueo abierto.</span></ng-transclude></a></ert-help-tooltip></label></li>

<li><label class="required"><span>Monto Inicial</span> <input  required autofocus min="0" required min="0" name="arq_monto"  id="arq_monto" ng-model="cashCount.init"  type="number" class="ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-invalid ng-invalid-required   ng-touched  "><ert-help-tooltip class="ng-isolate-scope "><a class="help-tooltip" ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Monto inicial en caja al momento de abrir el arqueo.</span></ng-transclude></a></ert-help-tooltip></label><!-- ngIf: form.init.$dirty --></li><li><div class="input-error ng-inactive " ng-messages-multiple="" ng-messages="baseErrors"><!-- ngMessage: cash_count_open --></div></li></ul>


<div class="button-container outdent">


<div class="form-group">
    <div class="col-sm-offset-3 col-sm-8">
<button type="submit"  id="myButton"    class="button button-action" autocomplete="on">Guardar</button></div>

 
  <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">

  <input type="hidden" name="MM_insert" value="form1" />
       <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});
</script>
    </div>
  </div>
</form>



</section></div></ert-guests-new></aside>

