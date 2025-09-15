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

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {
  $insertSQL = sprintf("INSERT INTO mesa (mes_numero, mes_estado, cme_codigo,mes_diseno) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['mes_numero'], "text"),
                       GetSQLValueString(1, "int"),
                       GetSQLValueString($_POST['cme_codigo'], "int"),
                       GetSQLValueString($_POST['mes_diseno'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "mesas.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacategoriamesa = "SELECT * FROM categoriamesa where  cme_codigo!=99 and cme_codigo!=120  ORDER BY categoriamesa.cme_nombre DESC";
$consultacategoriamesa = mysql_query($query_consultacategoriamesa, $conexion_restaurant) or die(mysql_error());
$row_consultacategoriamesa = mysql_fetch_assoc($consultacategoriamesa);
$totalRows_consultacategoriamesa = mysql_num_rows($consultacategoriamesa);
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
    if( mes_numero.value==="" )
        return false;
      if( cme_codigo.value==="" )
        return false;
    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var mes_numero = document.form2.mes_numero;
mes_numero.onkeyup = cme_codigo.onchange = activarBoton;



</script>
 

<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nueva Mesa</span></h2>
     
<form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post" onsubmit="javascript:return validaralta();">
  <div class="form-group">
      <label for="mes_numero" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Nº Mesa</span></label>
      
      <div class="col-sm-8">
        <input name="mes_numero" required="" type="text" min="0"  maxlength="4" class="form-control" id="mes_numero" >
        </div>
      
      </div>
 
<div class="form-group">
      <label for="cme_codigo" class="col-sm-3 control-label required" style="text-align: inherit;">Categoria<span></span></label>
    
    <div class="col-sm-8">
      <select name="cme_codigo" required=""  class="form-control" id="cme_codigo"><option value="" class="" selected="selected">-- elegir --</option>
        <?php
do {  
?>
        <option value="<?php echo $row_consultacategoriamesa['cme_codigo']?>"><?php echo $row_consultacategoriamesa['cme_nombre']?></option>
        <?php
} while ($row_consultacategoriamesa = mysql_fetch_assoc($consultacategoriamesa));
  $rows = mysql_num_rows($consultacategoriamesa);
  if($rows > 0) {
      mysql_data_seek($consultacategoriamesa, 0);
    $row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriamesa);
  }
?>
      </select>
      
    </div>
    
  </div>
  <div class="alert alert-danger oculto" role="alert" id="aviso1"><span class="glyphicon glyphicon-remove"></span> Necesitamos saber tu nombre.</div>

     <div class="form-group">
    <label for="mes_diseno" class="col-sm-3 control-label required" style="text-align: inherit;"><span>Diseño Mesa</span></label>
    
    <div class="col-sm-8">
      <select name="mes_diseno" class="form-control" id="mes_diseno">
            <option value="1" <?php if (!(strcmp(1, ""))) {echo "SELECTED";} ?>>Cuadrado</option>
            <option value="0" <?php if (!(strcmp(0, ""))) {echo "SELECTED";} ?>>Rendondeado</option>
          </select>
    </div>
    
  </div>

   
    
     <div class="form-group">
      <div class="col-sm-offset-3 col-sm-8">
        <button type="submit" id="myButton"    data-loading-text="Cargando..." class="button button-action" autocomplete="on">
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
