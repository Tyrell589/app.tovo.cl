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



if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {
  $insertSQL = sprintf("INSERT INTO rol (rol_nombre) VALUES (%s)",
                       GetSQLValueString(replace_specials_characters($_POST['rol_nombre']), "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());
  $insertGoTo = "roles.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));

}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaroles = "SELECT * FROM rol ORDER BY rol.rol_nombre ASC";
$consultaroles = mysql_query($query_consultaroles, $conexion_restaurant) or die(mysql_error());
$row_consultaroles = mysql_fetch_assoc($consultaroles);
$totalRows_consultaroles = mysql_num_rows($consultaroles);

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
    if( rol_nombre.value==="" )
        return false;
   
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var rol_nombre = document.form2.rol_nombre;

rol_nombre.onkeyup =  activarBoton;



</script>
<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Rol</span></h2>

  <form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post" onsubmit="javascript:return validaralta();">
    <div class="form-group">
      <label for="cat_codigo" class="col-sm-3 control-label required" style="text-align: inherit;" >Nombre<span></span></label>
      <div class="col-sm-8">
        <input name="rol_nombre" required type="text" class="form-control" id="rol_nombre" >
        </div>
      
      </div>
    <div class="alert alert-danger oculto" role="alert" id="aviso1"><span class="glyphicon glyphicon-remove"></span> Necesitamos saber tu nombre.</div>
   
    


      <div class="form-group">
      <div class="col-sm-offset-3 col-sm-8">
        <button type="submit" id="myButton"  data-loading-text="Cargando..." class="button button-action" autocomplete="on">
  Guardar
</button>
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
    <input type="hidden" class="form-control" id="MM_insert" name="MM_insert" value="form2">
    <input type="hidden" name="MM_insert" value="form2" />
  </form>
</section></div></ert-guests-new></aside>
<?php
mysql_free_result($consultaroles);
?>
