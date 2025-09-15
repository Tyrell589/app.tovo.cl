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
<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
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
            $('body').append('<ert-dialog caption="Eliminar datos" class="confirm ng-isolate-scope   " ng-show="confirmDialog" on-accept="onAcceptConfirmDialog()" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Eliminar datos</strong> <button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="ng-transclude"><p class="ng-scope ">Se eliminarán <strong>todas las ventas, gastos y demás registros relacionados</strong>. Esta acción <strong>no se podrá deshacer</strong>.</p><p class="ng-scope ">Se recomienda realizar un export desde la sección de ventas antes de realizar el borrado.</p><!-- ngIf: showSimpleConfirmation() --><!-- ngIf: showTokenConfirmation() --><p class="ng-scope ">¿Eliminar registros?</p></div></div><div class="button-container"><a class="button button-action ng-isolate-scope "  id="dataConfirmOK">Aceptar</a> <button class="button button-light ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
         $("#dataConfirmOK").click(function(){
    $("#dataConfirmOK").addClass("loading");

  });
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});


</script>

      <script>
$(document).ready(function() {
    $('a[data-confirmm]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModall').length) {
            $('body').append('<ert-dialog caption="ELIMINAR PRODUCTOS" class="confirm ng-isolate-scope   " ng-show="confirmDialog" on-accept="onAcceptConfirmDialog()" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModall" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="modal-dialog overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">ELIMINAR PRODUCTOS</strong> <button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="ng-transclude"><p class="ng-scope ">Se recomienda realizar un export desde la sección de productos antes de realizar el borrado.</p><p class="ng-scope "><strong>IMPORTANTE:</strong> Se eliminarán todos los productos, ingredientes y demás registros relacionados. Esta acción <strong>no se podrá deshacer</strong>.</p><p class="ng-scope ">¿Eliminar registros?</p></div></div><div class="button-container"><a class="button button-action ng-isolate-scope "  id="dataConfirmOKk">Aceptar</a> <button class="button button-light ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModall').find('.modal-body').text($(this).attr('data-confirmm'));
        $('#dataConfirmOKk').attr('href', href);
                 $("#dataConfirmOKk").click(function(){
    $("#dataConfirmOKk").addClass("loading");

  });
        $('#dataConfirmModall').modal({show:true});
        return false;
    });
});
</script>
  <script>



</script>
  <div class="subtop"><div class="subtop-wrapper"></div></div>



   <div id="body">
<main><div class="wrapper"> 
 <?php include("includes/sidebar-cuenta.php"); ?>



<div class="content"><!-- uiView: --><ui-view class="ng-scope "><ert-account-reset class="ng-scope  ng-isolate-scope ">

<h1>Borrado de Datos</h1>

<div class="settings-module"><h4>Ventas y Gastos</h4>
<div class="settings-wrapper">
<div class="settings-box"><h5>Eliminar ventas, gastos y registros relacionados</h5><p>Desde acá se eliminarán <strong>todas las ventas, gastos y demás registros relacionados</strong> tales como Arqueos de Caja, Movimientos de Caja, Movimientos de Stock, Pagos, Descuentos, etc.</p><p>La eliminación de estos registros es útil cuando sólo han sido de prueba y se desea comenzar a operar con datos reales.</p><p>Por seguridad, no se realizará el borrado si la cantidad de ventas <strong class="ng-binding ">supera los 100 registros</strong>,</p><p><strong>No se eliminarán productos ni ingredientes.</strong></p>
<div class="button-container"><ert-button class="button-action ng-isolate-scope " on-click="destroySales()">
<a ui-sref="payments" href="reset-all.php?recordID=1" data-confirm='Are you sure you want to delete?'"><button class="button ng-isolate-scope " ert-focus="focus" ng-class="{ loading: inProgress }" ng-click="onButtonClick()" ng-disabled="buttonDisabled()"><ng-transclude>Eliminar</ng-transclude></button></a></ert-button></div></div>
</div></div>

<div class="settings-module"><h4>Productos</h4>
<div class="settings-wrapper">
<div class="settings-box"><h5>Eliminar productos, ingredientes y registros relacionados</h5><p>Desde acá se eliminarán <strong>todos los productos, ingredientes y demás registros relacionados</strong> tales como Categorías de Productos, Categorías de Ingredientes, Recetas, Sub-productos, Sub-ingredientes, Combos, etc.</p><p>La eliminación de estos registros es útil cuando sólo han sido de prueba y se desea comenzar a operar con datos reales.</p><p>Para poder eliminar los datos, no deben existir ventas en el sistema. Si todavía tienes ventas, puedes borrarlas desde la sección anterior, "Ventas y Gastos".</p>
<div class="button-container"><ert-button class="button-action ng-isolate-scope " on-click="destroyProducts()"><a ui-sref="payments" href="reset-all-productos.php?recordID=1" data-confirmm='Are you sure you want to delete?'"><button class="button ng-isolate-scope " ert-focus="focus" ng-class="{ loading: inProgress }" ng-click="onButtonClick()" ng-disabled="buttonDisabled()"><ng-transclude>Eliminar</ng-transclude></button></a></ert-button></div></div></div></div>

<?php
 if ($_SERVER['REQUEST_URI']=='/reset.php?confirm-fail')
{
?>
<ert-alert-dialog caption="Error" icon-class="icon-x" ng-show="errorDialog" on-accept="errorDialog = false" class="ng-isolate-scope  ng-hide "><div class="overlay"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="icon icon-x " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><ng-messages for="errors" class="ng-scope  ng-inactive "><p>No se han podido eliminar los registros correspondientes.</p><!-- ngMessage: too_many_sales --><p>Contactar a <strong>info@tovo.cl</strong> para solicitar un borrado manual.</p></ng-messages></div></div><div class="button-container"><button class="button button-action ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></ert-alert-dialog>

<?php
  }
  else 
 { ?>

<?php }?>

  <?php
 if ($_SERVER['REQUEST_URI']=='/reset.php?confirm-ok')
{
?>
<ert-alert-dialog caption="¡Eliminación exitosa!" icon-class="icon-check" ng-show="successDialog" on-accept="successDialog = false" class="ng-isolate-scope   "><div class="overlay"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">¡Eliminación exitosa!</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="icon icon-check " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><p class="ng-scope ">¡Los registros se han eliminado correctamente!</p></div></div><div class="button-container"><button class="button button-action ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></ert-alert-dialog>

<?php
  }
  else 
 { ?>

<?php }?>

  <!-- aca empieza para producto -->

<?php
 if ($_SERVER['REQUEST_URI']=='/reset.php?confirm-fail-products')
{
?>
<ert-alert-dialog caption="Error" icon-class="icon-x" ng-show="errorDialog" on-accept="errorDialog = false" class="ng-isolate-scope  ng-hide "><div class="overlay"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="icon icon-x " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><ng-messages for="errors" class="ng-scope  ng-inactive "><p>No se han podido eliminar los registros correspondientes.</p><!-- ngMessage: too_many_sales --><p>Contactar a <strong>info@tovo.cl</strong> para solicitar un borrado manual.</p></ng-messages></div></div><div class="button-container"><button class="button button-action ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></ert-alert-dialog>

<?php
  }
  else 
 { ?>

<?php }?>

  <?php
 if ($_SERVER['REQUEST_URI']=='/reset.php?confirm-ok-products')
{
?>
<ert-alert-dialog caption="¡Eliminación exitosa!" icon-class="icon-check" ng-show="successDialog" on-accept="successDialog = false" class="ng-isolate-scope   "><div class="overlay"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">¡Eliminación exitosa!</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid "><div class="dialog-content"><div class="icon icon-check " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><p class="ng-scope ">¡Los registros se han eliminado correctamente!</p></div></div><div class="button-container"><button class="button button-action ng-isolate-scope " data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></ert-alert-dialog>

<?php
  }
  else 
 { ?>

<?php }?>



</main></div> 

</ui-view></div></div>

  
  


  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>