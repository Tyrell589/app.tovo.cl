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
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE usuario SET usu_nombre=%s, usu_apellidopat=%s, usu_apellidomat=%s, usu_fechacre=%s, usu_estado=%s, rol_codigo=%s, usu_email=%s, usu_login=%s, usu_contrasena=%s, usu_repartidor=%s, usu_telefono=%s WHERE usu_codigo=%s",
                       GetSQLValueString($_POST['usu_nombre'], "text"),
                       GetSQLValueString($_POST['usu_apellidopat'], "text"),
                       GetSQLValueString($_POST['usu_apellidomat'], "text"),
                       GetSQLValueString($_POST['usu_fechacre'], "date"),
                       GetSQLValueString($_POST['usu_estado'], "text"),
                       GetSQLValueString($_POST['rol_codigo'], "int"),
                       GetSQLValueString($_POST['usu_email'], "text"),
                       GetSQLValueString(replace_specials_characters($_POST['usu_login']), "text"),
                       GetSQLValueString($_POST['usu_contrasena'], "text"),
                       GetSQLValueString($_POST['usu_repartidor'], "int"),
                      GetSQLValueString($_POST['usu_telefono'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "usuario.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listausuario = "SELECT * FROM usuario ORDER BY usuario.rol_codigo ASC";
$listausuario = mysql_query($query_listausuario, $conexion_restaurant) or die(mysql_error());
$row_listausuario = mysql_fetch_assoc($listausuario);
$totalRows_listausuario = mysql_num_rows($listausuario);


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
 if ($_SERVER['REQUEST_URI']=='/usuario.php?confirm-fail')
{
?>
<ert-alert-dialog caption="Error" icon-class="icon-x" ng-show="errorDialog" on-accept="errorDialog = false" class="ng-isolate-scope  ng-hide "><div class="overlay"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="icon icon-x " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><ng-messages for="errors" class="ng-scope  ng-inactive "><p>No se ha podido eliminar el registro correspondiente.</p><!-- ngMessage: too_many_sales --><p>El usuario que intenta eliminar es un <strong>Administrador</strong> y único usuario que no puede eliminar.</p></ng-messages></div></div><div class="button-container"><button class="button button-action ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></ert-alert-dialog>

<?php
  }
  else 
 { ?>

<?php }?>




  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class=""><a ui-sref="payments" href="usuario.php"><span>Mantenimiento de Usuarios</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Usuarios</span> <button class="button ng-isolate-scope "  <?php if (isset($_GET["recordID"]) ) { echo "disabled";}else {} ?>  id="div-btn1"  ui-sref="guests.new" ><span class="icon icon-plus"></span> <span>Nuevo Usuario</span></button></h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content"><ert-guests-table guests="guests" class="ng-isolate-scope "><div class="data-wrapper">
<table class="data">
<thead><tr>
<th>Usuario</th>
<th>Rol</th>
<th>Nombre</th>
<th>Último Login</th>
<th class="col-icon"><ert-table-options-menu class="ng-isolate-scope "><div class="data-menu  " ng-class="{ open: active }"><button class="button-icon button-simple dropdown-toggle" ng-click="toggleActive()"><span class="icon icon-menu"></span></button><ng-transclude><dl class="ng-scope "><dt>Opciones</dt><dd><label class="checkbox"><input ng-model="tableOptions.showInactive" type="checkbox" class="ng-valid   ng-not-empty ng-dirty ng-valid-parse   ng-touched  "> <span>Mostrar usuarios inactivos</span></label></dd></dl></ng-transclude></div></ert-table-options-menu></th>
<!--<th class="col-numeric">Total</th-->
</tr></thead
><tbody>
  <?php if($row_listausuario) { do { ?>
    <?php

                  // 17:16:18         
$row_listausuarios=$row_listausuario['usu_lastlogin'];
$newDate = date("d/m/y H:i:s", strtotime($row_listausuarios));             
?>
    <tr class="ng-scope <?php 
  if ($row_listausuario['usu_estado']==1 )
  echo ""; 
  else 
  echo "inactive"; ?> <?php


if($url=="http://$host/usuario.php?recordID=".$row_listausuario['usu_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='usuario.php?recordID=<?php echo $row_listausuario['usu_codigo']; ?>'">
    <th class="ng-binding "><?php echo $row_listausuario['usu_login']; ?></th>
    <td class="ng-binding "><strong class="ng-binding "><?php echo ObtenerNombreRoles( $row_listausuario['rol_codigo']); ?></strong></td>
   <td class="ng-binding"><?php echo $row_listausuario['usu_nombre']; ?></td>
   <td><ert-datetime date="user.lastSignInAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_listausuario['usu_lastlogin']) ) { echo $newDate; }else {}?></ert-datetime></td>
    <td class="ng-binding "><div ert-can="update_guests" class="ng-isolate-scope   ">

</td>
    <!--<td class="col-numeric"><strong class="ng-binding ">$25,00</strong></td>--></tr>
  <?php } while ($row_listausuario = mysql_fetch_assoc($listausuario)); }
    else  echo  "No hay Registros de usuarios aún" ?>
</tbody>
</table></div></ert-guests-table></div></div></main>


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
  <div id="div-results"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("usuario-editar.php"); ?>
  <?php
}
?>
  
  <?php include("includes/prepie.php"); ?>
<?php
mysql_free_result($listausuario);
?>
<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="js/myjava.js"></script>

  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>