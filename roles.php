<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "1";
$MM_donotCheckaccess = "false";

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
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "acceso-prohibido.php";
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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE rol SET rol_nombre=%s, rol_cerrarmesa=%s, rol_crearadiciones=%s, rol_cancelaradiciones=%s, rol_listarventas=%s, rol_editarprecios=%s, rol_editarcostos=%s
   WHERE rol_codigo=%s",
                       GetSQLValueString($_POST['rol_nombre'], "text"),
                       GetSQLValueString($_POST['rol_cerrarmesa'], "int"),
                       GetSQLValueString($_POST['rol_crearadiciones'], "int"),
                       GetSQLValueString($_POST['rol_cancelaradiciones'], "int"),
                       GetSQLValueString($_POST['rol_listarventas'], "int"),
                       GetSQLValueString($_POST['rol_editarprecios'], "int"),
                       GetSQLValueString($_POST['rol_editarcostos'], "int"),
                       GetSQLValueString($_POST['rol_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "roles.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listarroles = "SELECT * FROM rol ORDER BY rol.rol_codigo ASC";
$listarroles = mysql_query($query_listarroles, $conexion_restaurant) or die(mysql_error());
$row_listarroles = mysql_fetch_assoc($listarroles);
$totalRows_listarroles = mysql_num_rows($listarroles);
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
$(document).ready(function() {
    $('a[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<ert-dialog caption="Eliminar datos" class="confirm ng-isolate-scope   " ng-show="confirmDialog" on-accept="onAcceptConfirmDialog()" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación</strong> <button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="ng-transclude"><!-- ngIf: showSimpleConfirmation() --><!-- ngIf: showTokenConfirmation() --><p class="ng-scope ">¿Seguro?</p></div></div><div class="button-container"><a class="button button-action ng-isolate-scope "  id="dataConfirmOK">Aceptar</a> <button class="button button-light ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
<?php
 if ($_SERVER['REQUEST_URI']=='/roles.php?confirm-fail')
{
?>
<ert-alert-dialog caption="Error" icon-class="icon-x" ng-show="errorDialog" on-accept="errorDialog = false" class="ng-isolate-scope  ng-hide "><div class="overlay"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="icon icon-x " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><ng-messages for="errors" class="ng-scope  ng-inactive "><p>No se ha podido eliminar el registro correspondiente.</p><!-- ngMessage: too_many_sales --><p>El rol que intenta eliminar es un fundamental para el buen funcionamiento del <strong>Sistema</strong> y por lo tanto no se puede eliminar.</p></ng-messages></div></div><div class="button-container"><button class="button button-action ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></ert-alert-dialog>

<?php
  }
  else 
 { ?>

<?php }?>
    <script>
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
</script>
  <div class="subtop">
    <div class="subtop-wrapper"><ul class="subtop-tabs">
      <li ui-sref-active="active" class=""><a ui-sref="payments" href="roles.php"><span>Mantenimiento de Roles</span></a></li>
    </ul></div></div>
  <div id="body">
  
 <main>
  <div class="wrapper-title">
    <div class="content"><ert-guests-header class="ng-isolate-scope ">
  <h1><span>Roles</span><button class="button ng-isolate-scope  " ert-can="create_guests" <?php if (isset($_GET["recordID"]) ) { echo "disabled";}else {} ?> id="div-btnroles"  ui-sref="guests.new" href="#/guests/new"><span class="icon icon-plus"></span> <span>Nuevo Rol</span></button></h1>
</ert-guests-header></div></div>
  <div class="wrapper"> <?php include("includes/sidebar-admin.php"); ?><div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope ">
  <div class="data-wrapper">
  
  <table class="data"><thead>

 <tr>
  <th>Codigo de Rol</th>
<th>Nombres de Rol</th>
<th class="col-icon"></th>
</tr>
</thead><tbody><!-- ngRepeat: guest in guests | object2Array | orderBy:'name' -->
  <?php do { ?>
    <tr class="ng-scope <?php 
  if ($row_listarroles['flg_del']==1 )
  echo ""; 
  else 
  echo "inactive"; ?> <?php


if($url=="http://$host/roles.php?recordID=".$row_listarroles['rol_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='roles.php?recordID=<?php echo $row_listarroles['rol_codigo']; ?>'">
      <th class="ng-binding "><?php echo $row_listarroles['rol_codigo']; ?></th>
      <th class="ng-binding "><?php echo $row_listarroles['rol_nombre']; ?></th>
        <td class="col-icon"></td>
    </tr>
    <?php } while ($row_listarroles = mysql_fetch_assoc($listarroles)); ?>
  <!-- end ngRepeat: guest in guests | object2Array | orderBy:'name' --></tbody></table></div></ert-guests-table></div></div></main>



<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>

  <?php
 if ($_GET["recordID"]=="")
{
?>
  <div id="div-resultsroles"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("roles-editar.php"); ?>
  <?php
}
?>

  <?php include("includes/prepie.php"); ?>
<?php
mysql_free_result($listarroles);
?>
<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>