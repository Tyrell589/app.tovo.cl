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
  $updateSQL = sprintf("UPDATE plato SET cat_codigo=%s, pla_nombre=%s, pla_descripcion=%s, pla_imagen=%s, pla_precio=%s, pla_estado=%s WHERE pla_codigo=%s",
                       GetSQLValueString($_POST['cat_codigo'], "int"),
                       GetSQLValueString($_POST['pla_nombre'], "text"),
                       GetSQLValueString($_POST['pla_descripcion'], "text"),
                       GetSQLValueString($_POST['pla_imagen'], "text"),
                       GetSQLValueString($_POST['pla_precio'], "double"),
                       GetSQLValueString($_POST['pla_estado'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "platos.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$varDato_datosplatos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosplatos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos = sprintf("SELECT * FROM plato WHERE plato.pla_codigo = %s", GetSQLValueString($varDato_datosplatos, "int"));
$datosplatos = mysql_query($query_datosplatos, $conexion_restaurant) or die(mysql_error());
$row_datosplatos = mysql_fetch_assoc($datosplatos);
$totalRows_datosplatos = mysql_num_rows($datosplatos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultacategoriaplato = "SELECT * FROM categoriaplato ORDER BY categoriaplato.cat_nombre ASC";
$consultacategoriaplato = mysql_query($query_consultacategoriaplato, $conexion_restaurant) or die(mysql_error());
$row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriaplato);
$totalRows_consultacategoriaplato = mysql_num_rows($consultacategoriaplato);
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
function subirimagenplato()
{
  self.name = 'opener';
  remote = open('gestionimagenplato.php', 'remote', 'width=700,height=350,location=no,scrollbars=yes,menubars=no,toolbars=no,resizable=yes,fullscreen=no, status=yes');
  remote.focus();
  }

</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ui-sref-active="active" class="active"><a ui-sref="payments" href="platos.php"><span>Mantenimiento de Platos</span></a></li><li ui-sref-active="active" class=""><a ui-sref="payments" href="Bebidas.php"><span>Mantenimiento de Bebidas</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Editar Platos</span> <button class="button ng-isolate-scope  " ert-can="create_guests" id="div-btnplatos"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nuevo Plato</span></button><div ert-can="export_guests" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadGuests()" filename="clientes.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">
 
  
<form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post" onsubmit="javascript:return validaralta();">
  
  <div class="form-group">
    <label for="cat_codigo" class="col-sm-2 control-label required">Categoria<span></span></label>
    
    <div class="col-sm-8">
      <select name="cat_codigo"   class="form-control" id="cat_codigo">            
        <?php
do {  
?>
            <option value="<?php echo $row_consultacategoriaplato['cat_codigo']?>" <?php if (!(strcmp($row_consultacategoriaplato['cat_codigo'], htmlentities($row_datosplatos['cat_codigo'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>><?php echo $row_consultacategoriaplato['cat_nombre']?></option>
        <?php
} while ($row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriaplato));
  $rows = mysql_num_rows($consultacategoriaplato);
  if($rows > 0) {
      mysql_data_seek($consultacategoriaplato, 0);
    $row_consultacategoriaplato = mysql_fetch_assoc($consultacategoriaplato);
  }
?>
        </select>
      
      </div>
    
    </div>
  <div class="alert alert-danger oculto" role="alert" id="aviso1"><span class="glyphicon glyphicon-remove"></span> Necesitamos saber tu nombre.</div>
  
  
  <div class="form-group">
    <label for="pla_nombre" class="col-sm-2 control-label required"><span>Nombre</span></label>
    
    <div class="col-sm-8">
      <input name="pla_nombre" value="<?php echo htmlentities($row_datosplatos['pla_nombre'], ENT_COMPAT, 'utf-8'); ?>" required type="text" class="form-control" id="pla_nombre" >
      </div>
    
    </div>
  <div class="form-group">
    <label for="pla_descripcion" class="col-sm-2 control-label">Descripción</label>
    <div class="col-sm-8">
      <input name="pla_descripcion" value="<?php echo htmlentities($row_datosplatos['pla_descripcion'], ENT_COMPAT, 'utf-8'); ?>" type="text" class="form-control" id="pla_descripcion" >
      </div>
    </div>
  <div class="form-group">
    <label for="pla_imagen"  class="col-sm-2 control-label required">Imágen<span></span></label>
    
    <div class="col-sm-8">
      <input name="pla_imagen" value="<?php echo htmlentities($row_datosplatos['pla_imagen'], ENT_COMPAT, 'utf-8'); ?>" readonly required type="text" class="form-control" id="pla_imagen" >
      
      </div>
    
    </div>
  
  <div class="form-group">
    
    <div class="col-sm-offset-2 col-sm-10">
      
      <input name="button"  type="button" class="btn btn-success" id="button" onclick= "javascript:subirimagenplato();" value="Subir Imagen" /> 
      
      </div>
    </div>
  
  <div class="form-group">
    <label  for="pla_precio" class="col-sm-2 control-label required">Precio<span></span></label>
    
    <div class="col-sm-8">
      
      
      <div class="input-group">
        <span class="input-group-addon">S/.</span>
        <input  min="0" name="pla_precio" step="any" value="<?php echo htmlentities($row_datosplatos['pla_precio'], ENT_COMPAT, 'utf-8'); ?>" required="" type="number" id="pla_precio" type="number" class="form-control" aria-label="Amount (to the nearest dollar)">
        <span class="input-group-addon">.00</span>
  </div>
      </div>
    
    </div>
  <div class="form-group">
    <label for="pla_estado" class="col-sm-2 control-label required">Estado<span></span></label>
    
    <div class="col-sm-8">
      <select name="pla_estado" class="form-control" id="pla_estado" >
        <option value="1" <?php if (!(strcmp(1, htmlentities($row_datosplatos['pla_estado'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Activo</option>
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_datosplatos['pla_estado'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>Inactivo</option>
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
     <input type="hidden" name="pla_codigo" value="<?php echo $row_datosplatos['pla_codigo']; ?>">
</form>


</div></ert-guests-table></div></div></main>

  <div id="div-resultsplatos"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>



  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosplatos);
?>
>
<?php
