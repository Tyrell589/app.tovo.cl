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
  $insertSQL = sprintf("INSERT INTO movimientodinero (mov_fecha, mov_monto, mov_tipo, mov_comentario,usu_codigo,tpa_codigo) VALUES (%s,%s,%s,%s,%s,%s)",
                      
                       GetSQLValueString($_POST['mov_fecha'], "date"),
                       GetSQLValueString($_POST['mov_monto'], "double"),
                       GetSQLValueString($_POST['mov_tipo'], "int"),
                       GetSQLValueString($_POST['mov_comentario'], "text"),
                       GetSQLValueString($_SESSION["MM_IdUsuario"], "int"),
                       GetSQLValueString($_POST['tpa_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "movimientos-dinero.php";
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


$hoyd = date("Y/m/d H:i:s");   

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
    if( mov_monto.value==="" )
        return false;
    if( mov_tipo.value==="" )
        return false;
       if( tpa_codigo.value==="" )
        return false;
    return true;


}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var mov_monto = document.form1.mov_monto;
var mov_tipo = document.form1.mov_tipo;
var tpa_codigo = document.form1.tpa_codigo;
var mov_comentario = document.form1.mov_tipo;
mov_comentario.onkeyup = mov_tipo.onkeyup = activarBoton;
mov_comentario.onkeyup = mov_monto.onkeyup = activarBoton;
mov_comentario.onkeyup = tpa_codigo.onchange = activarBoton;
</script>

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Movimiento</span></h2>

<section>
<form action="<?php echo $editFormAction; ?>" autocomplete="off" name="form1" novalidate="" id="form1" method="post" class="ng-pristine   ng-valid-min ng-invalid ng-invalid-required  ">
<ul class="list edit"><li><label class="required">
<span>Monto</span> 
<input required min="0" name="mov_monto"  id="mov_monto" ng-model="cashMovement.amount" required="" type="number" class="ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-invalid ng-invalid-required   ng-touched  " autofocus></label><!-- ngIf: form.amount.$dirty --></li>
<li><label class="required">
<span>Tipo</span><ert-select-items items="cashMovementTypes" model="cashMovement.type" name="cashMovementType" required="" class="ng-isolate-scope "><select required class="input ng-pristine  ng-untouched   ng-empty ng-invalid ng-invalid-required  " name="mov_tipo" id="mov_tipo"  required="required">
<option label="Ingreso" value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Ingreso</option><option label="Egreso" value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>Egreso</option></select></ert-select-items></label><!-- ngIf: form.cashMovementType.$dirty --></li>

<li><label class="required"><span>Medio de pago</span><ert-select-items  label="" name="paymentType" required="" class="ng-isolate-scope ">




<select name="tpa_codigo" id="tpa_codigo" class="input ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required "  required="required"><?php
do {  
?><option label="<?php echo $row_consultatipopagos['tpa_nombre']?>" value="<?php echo $row_consultatipopagos['tpa_codigo']?>"><?php echo $row_consultatipopagos['tpa_nombre']?></option>
        <?php
} while ($row_consultatipopagos = mysql_fetch_assoc($consultatipopagos));
  $rows = mysql_num_rows($consultatipopagos);
  if($rows > 0) {
      mysql_data_seek($consultatipopagos, 0);
    $row_consultatipopagos = mysql_fetch_assoc($consultatipopagos);
  }
?></select>

</ert-select-items></label><!-- ngIf: form.paymentType.$dirty --></li>



<li><label><span>Comentario</span> <textarea name="mov_comentario"   id="mov_comentario" ng-maxlength="255" class="ng-pristine   ng-valid  ng-empty ng-valid-maxlength  ng-touched  "></textarea></label></li></ul>
<div class="button-container outdent">


<div class="form-group">
    <div class="col-sm-offset-3 col-sm-8">
<button type="submit" id="myButton"    data-loading-text="Cargando..." class="button button-action" autocomplete="on">Guardar</button></div>

 <input type="hidden" name="mov_fecha" value="<?php  echo $hoyd; ?>" />
  <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form1">

  <input type="hidden" name="MM_insert" value="form1" />
  <script>
  $("button").click(function() {
    var $btn = $(this);
    $btn.button('loading');
    // simulating a timeout
    setTimeout(function () {
        $btn.button('reset');
    }, 1000);
});

</script>
    </div>
  </div>
</form>



</section></div></ert-guests-new></aside>

