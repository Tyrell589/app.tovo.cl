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


$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form3")) {
  $insertSQL = sprintf("INSERT INTO cliente (cli_ruc, cli_nombre, cli_direccion, cli_numero, cli_piso, cli_barrio, cli_comentario, cli_email, cli_telefono, cli_estado) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                      
                       GetSQLValueString($_POST['cli_ruc'], "text"),
                       GetSQLValueString($_POST['cli_nombre'], "text"),
                       GetSQLValueString($_POST['cli_direccion'], "text"),
                       GetSQLValueString($_POST['cli_numero'], "text"),
                       GetSQLValueString($_POST['cli_piso'], "text"),
                       GetSQLValueString($_POST['cli_barrio'], "text"),
                       GetSQLValueString($_POST['cli_comentario'], "text"),
                       GetSQLValueString($_POST['cli_email'], "text"),
                       GetSQLValueString($_POST['cli_telefono'], "text"),
                       GetSQLValueString($_POST['cli_estado'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "clientes.php";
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
               $('#input-error').find('span').remove(); 
               $("#cli_nombre").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
             
    }
    else {
        myButton.disabled=true;
         $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
            $("#cli_nombre").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
          
               
    }
}

function verificar() {
    if( cli_nombre.value==="" )
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var cli_nombre = document.form3.cli_nombre;
cli_nombre.onkeyup = activarBoton;
document.form3.cli_nombre.focus();

});
</script>


<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Cliente</span></h2>
<form name="form3"  id="form3"  class="ng-pristine   ng-invalid ng-invalid-required" method="post" action="<?php echo $editFormAction; ?>" >
  <?php 
if (isset($_REQUEST['ord_codigo'])) {
$ord_codigo = $_GET['ord_codigo']; 
} else {
$ord_codigo = "";
}
?>
<?php 
if (isset($_REQUEST['mes_codigo'])) {
$mes_codigo = $_GET['mes_codigo']; 
} else {
$mes_codigo = "";
}
?>
<ul class="list edit">
    <li>
        <label class="required"><span>Nombre </span>
            <input autocomplete="off" name="cli_nombre" id="cli_nombre" required type="text"  class="ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  ">
        </label>
        <div class="input-error ng-inactive " id="input-error"></div>

    </li>
    <li>
        <label><span>Email </span>
            <input autocomplete="off" name="cli_email" id="cli_email" type="email" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-email ">
        </label>
    </li>
    <li>
        <label><span>Teléfono </span>
            <input autocomplete="off" name="cli_telefono" type="text" id="cli_telefono" class="ng-pristine  ng-untouched  ng-valid  ng-empty ">
        </label>
    </li>
    <li>
        <label><span>Dirección </span>
            <input autocomplete="off" name="cli_direccion" placeholder="Calle" type="text" id="cli_direccion" class="ng-pristine  ng-untouched  ng-valid  ng-empty ">
        </label>
        <label class="newline">
            <input autocomplete="off" class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty " name="cli_numero" id="cli_numero"  placeholder="Número">
            <input autocomplete="off" class="input-half ng-pristine  ng-untouched  ng-valid  ng-empty "  name="cli_piso" id="cli_piso"  placeholder="Piso / Depto">
        </label>
        <label class="newline">
            <input  name="cli_barrio" id="cli_barrio" autocomplete="off" placeholder="Barrio" class="ng-pristine  ng-untouched  ng-valid  ng-empty ">
        </label>
    </li>
    <li>
        <label><span>Comentario </span>
            <input  autocomplete="off" name="cli_comentario" id="cli_comentario"  class="ng-pristine  ng-untouched  ng-valid  ng-empty ">
        </label>
    </li>
    <li>
        <label><span>Nro. Tributario </span>
            <input  autocomplete="off" name="cli_ruc" placeholder="CUIT, RFC, RUC" oninput="maxLengthCheckRuc(this)" type="number" maxlength = "20" min="20" max="99999999999999999999"  id="cli_ruc"  class="ng-pristine  ng-untouched  ng-valid  ng-empty ">
        </label>
    </li>
     <script>
  function maxLengthCheckRuc(object)
  {
    if (object.value.length > object.maxLength)
      object.value = object.value.slice(0, object.maxLength)
  }
</script>
  
    <li style="display:none">
        <label><span>Medio de Pago</span>
            <ert-select-items items="paymentTypes" model="guest.paymentTypeId" class="ng-isolate-scope ">
                <select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required "  ng-change="onChange()" ng-disabled="disabled" ng-model="model" ng-options="item.id as (item.label || item.name) for item in (items | object2Array | filter: { active: &quot;!false&quot; }) | orderBy:&quot;name&quot;" ng-required="required">
                    <option value="" class="ng-binding   " selected="selected"></option>
                    <option label="Cheque" value="number:5">Cheque</option>
                    <option label="Cta. Cte." value="number:2">Cta. Cte.</option>
                    <option label="Efectivo" value="number:1">Efectivo</option>
                    <option label="Tarj. Crédito" value="number:3">Tarj. Crédito</option>
                    <option label="Tarj. Débito" value="number:4">Tarj. Débito</option>
                    <option label="Voucher" value="number:6">Voucher</option>
                </select>
            </ert-select-items>
        </label>
    </li>
    <li style="display:none">
        <label style="display:none"><span>Descuento </span>
            <input class="input-half percent ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-min ng-valid-max ng-valid-step " max="100" min="1" ng-model="guest.discountPercentage" placeholder="Porcent." step="0.01" type="number"> <span class="symbol">%</span></label>
    </li>
    <li style="display:none">
        <label><span>Tiene Cta. Cte.</span>
            <label class="checkbox">
                <input ng-model="guest.hasCurrentAccount" type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty "> <span></span></label>
        </label>
    </li>
    <li>
        <label><span>Activo</span>
            <label class="checkbox">
                <input type="checkbox" value="1"   id="cli_estado" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " checked> <span></span></label>
        </label>
    </li>
</ul>
<div class="button-container outdent"><button class="button button-action"  type="submit" id="myButton"  data-loading-text="Cargando..."  autocomplete="on">Guardar</button> <button class="button button-light" onclick="window.location.href='clientes.php'">Cancelar</button>



<script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});

$('#cli_estado').on('change', function(){
   $('#hdncustom8').val(this.checked ? 1 : 0);
});

</script>
    </div>

  <input type="hidden" value="1" id="hdncustom8" name="cli_estado" />
   <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form3">
    <input type="hidden" name="MM_insert" value="form3" />
</div></form>
</section></div></ert-guests-new></aside>

