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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form2")) {
  $updateSQL = sprintf("UPDATE mesa SET mes_numero=%s, cme_codigo=%s, mes_diseno=%s WHERE cme_codigo!=99 and cme_codigo!=120   and mes_codigo=%s",
                       GetSQLValueString($_POST['mes_numero'], "text"),
                        GetSQLValueString($_POST['cme_codigo'], "int"),
                          GetSQLValueString($_POST['mes_diseno'], "int"),
                       GetSQLValueString($_POST['mes_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "mesas.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$varDato_datosmesas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE cme_codigo!=99 and cme_codigo!=120  and mesa.mes_codigo = %s", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacategoriamesa = "SELECT * FROM categoriamesa where cme_codigo!=99 and cme_codigo!=120  ORDER BY categoriamesa.cme_nombre ASC";
$consultacategoriamesa = mysql_query($query_consultacategoriamesa, $conexion_restaurant) or die(mysql_error());
$row_consultacategoriamesa = mysql_fetch_assoc($consultacategoriamesa);
$totalRows_consultacategoriamesa = mysql_num_rows($consultacategoriamesa);
?>
<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <!-- InstanceBeginEditable name="doctitle" -->
    <title>Restaurant</title>
    <!-- InstanceEndEditable -->
  <!-- Bootstrap -->
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="css/extra.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
<?php include("includes/findehead.php"); ?>
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->
</head>
  <body>
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
    <script>
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
</script>
  <div class="subtop">
    <div class="subtop-wrapper"><ul class="subtop-tabs">
      <li ui-sref-active="active" class="active"><a ui-sref="payments" href="mesas.php"><span>Mantenimiento de Mesas</span></a></li>
            <li ui-sref-active="active" class=""><a ui-sref="payments" href="salon.php"><span>Mantenimiento de Salón</span></a></li>
    </ul></div></div>
  <div id="body">
  
 <main>
  <div class="wrapper-title">
    <div class="content"><ert-guests-header class="ng-isolate-scope ">
  <h1><span>Editar Mesa</span> <button class="button ng-isolate-scope  " ert-can="create_guests" id="div-btnmesas"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nueva Mesa</span></button></h1>
</ert-guests-header></div></div>
  <div class="wrapper"> <?php include("includes/sidebar-admin.php"); ?><div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope ">
  <div class="data-wrapper">
   
<form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post" onsubmit="javascript:return validaralta();">
  <div class="form-group">
    <label for="mes_numero" class="col-sm-2 control-label required">Nº Mesa</label>
    
    <div class="col-sm-8">
      <input name="mes_numero" value="<?php echo htmlentities($row_datosmesas['mes_numero'], ENT_COMPAT, 'utf-8'); ?>" required type="text" min="0" maxlength="4"  class="form-control" id="mes_numero" >
      </div>
    
    </div>
  <div class="alert alert-danger oculto" role="alert" id="aviso1"><span class="glyphicon glyphicon-remove"></span> Necesitamos saber tu nombre.</div>



<div class="form-group">
    <label for="cme_codigo" class="col-sm-2 control-label required">Categoria<span></span></label>
    
    <div class="col-sm-8">
      <select name="cme_codigo"   class="form-control" id="cme_codigo">            
        <?php
do {  
?>
            <option value="<?php echo $row_consultacategoriamesa['cme_codigo']?>" <?php if (!(strcmp($row_consultacategoriamesa['cme_codigo'], htmlentities($row_datosmesas['cme_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultacategoriamesa['cme_nombre']?></option>
        <?php
} while ($row_consultacategoriamesa = mysql_fetch_assoc($consultacategoriamesa));
  $rows = mysql_num_rows($consultacategoriamesa);
  if($rows > 0) {
      mysql_data_seek($consultacategoriamesa, 0);
    $row_consultacategoriamesa = mysql_fetch_assoc($consultacategoriamesa);
  }
?>
        </select>
      
      </div>
    
    </div>
  <div class="form-group">
    <label for="mes_diseno" class="col-sm-2 control-label">Diseño Mesa</label>
    
    <div class="col-sm-8">
      <select name="mes_diseno" class="form-control" id="mes_diseno">
        <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosmesas['mes_diseno'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Cuadrado</option>
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosmesas['mes_diseno'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Redondeado</option>
        </select>
      </div>
    
    </div>

  
  
  <div class="form-group">
    <div class="col-sm-offset-2 col-sm-10">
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
<input type="hidden" name="MM_update" value="form2">
      <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesas['mes_codigo']; ?>">
</form>
  
 </div></ert-guests-table></div></div></main>


  <div id="div-resultsmesas"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosmesas);
?>
