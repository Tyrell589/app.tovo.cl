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



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listacupon = "SELECT * FROM cupon where flg_del=1 ORDER BY cupon.cup_codigo ASC";
$listacupon = mysql_query($query_listacupon, $conexion_restaurant) or die(mysql_error());
$row_listacupon = mysql_fetch_assoc($listacupon);
$totalRows_listacupon = mysql_num_rows($listacupon);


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




<ert-online-menu class="ng-scope  ng-isolate-scope ">
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class=""></li></ul></div></div>
  <div id="body">
  
 <main class="side-panel-opened "><div class="wrapper-title"><div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Tienda Online</span> </h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-online.php"); ?>
 <div class="content">

<div class="settings-module  " >
   <!-- ngIf: showPlusOnlineMenuBanner -->
   
   <!-- end ngIf: showPlusOnlineMenuBanner -->
  <!--  <h4 class="ng-binding ">Beneficios</h4> -->
   <div class="settings-wrapper">
      <div class="settings-box container">
         <h5 class="ng-binding ">Cupones</h5>
         <p class="ng-binding ">Crea cupones de descuento para incentivar a tus clientes a realizar compras en tu tienda online.</p>

         <!-- ngIf: valueOnlineMenu.coupons.enabled -->
         <div class="table-container ng-scope " ng-if="valueOnlineMenu.coupons.enabled">
            <hr class="divider">
            <div class="table-scroll">
               <!-- ngIf: (coupons | object2Array).length > 0 -->
               <table ng-if="(coupons | object2Array).length > 0" class="ng-scope ">
                  <tbody>
                     <tr>
                        <!-- ngIf: couponsV2Enabled -->
                        <th class="th-sm ng-binding  ng-scope " ng-if="couponsV2Enabled">Activar</th>
                        <!-- end ngIf: couponsV2Enabled -->
                        <th class="th-xl ng-binding ">Nombre</th>
                        <th class="th-lg ng-binding ">Código</th>
                        <th class="th-md ng-binding ">Descuento</th>
                        <th class="th-sm ng-binding ">Cantidad de usos</th>
                        <th class="th-xs"></th>
                     </tr>
                               <?php if($row_listacupon) { do { ?>
                     <tr class="item ng-scope " ng-repeat="coupon in coupons | object2Array">
           
                        <td class="ng-scope "><label class="checkbox setting"><input  name="cup_codigo"  onclick="verDetalleCuponEst(/<?php echo $row_listacupon['cup_codigo']; ?>/)"  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "  <?php 
  if ($row_listacupon['cup_estado']==1 )
  echo "checked='checked'"; 
else 
  echo ""; ?>  value="<?php echo $row_listacupon['cup_codigo']; ?>"> <span></span></label></td>
                        <!-- end ngIf: couponsV2Enabled -->
                        <td class="ng-binding "><?php echo $row_listacupon['cup_nombre']; ?></td>
                        <td class="ng-binding "><?php echo $row_listacupon['cup_numcodigo']; ?></td>
                        <td class="ng-binding "><?php if ($row_listacupon['cup_tipodescuento']==0){ ?><?php echo $row_obtenervariable['var_moneda']; ?><?php } else{
?> <?php }?><?php echo $row_listacupon['cup_valor']; ?><?php if ($row_listacupon['cup_tipodescuento']==1)  { ?>%<?php } else{
?> <?php }?></td>
                        <td class="ng-binding "><?php echo $row_listacupon['cup_usos']; ?></td>
                        <td><a href="cupon-eliminar.php?recordID=<?php echo $row_listacupon['cup_codigo']; ?>" data-confirm="Are you sure you want to delete?" "="">

<button class="button-icon" title="Eliminar cupón"><span class="icon icon-trash"></span></button>
</a></td>
                      
                     </tr>
                      <?php } while ($row_listacupon = mysql_fetch_assoc($listacupon)); }
    else  echo  "" ?>
                     <!-- end ngRepeat: coupon in coupons | object2Array -->
                  </tbody>
               </table>
               <!-- end ngIf: (coupons | object2Array).length > 0 -->
            </div>
         </div>
         <!-- end ngIf: valueOnlineMenu.coupons.enabled --><!-- ngIf: valueOnlineMenu.enabled && valueOnlineMenu.coupons.enabled --><button class="button button-action ng-binding  ng-scope "   id="div-btn2">Crear cupón</button><!-- end ngIf: valueOnlineMenu.enabled && valueOnlineMenu.coupons.enabled -->
        
      </div>
   </div>
</div>

 </div></div></main>


  <div id="div-results2"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div>


</div></ert-online-menu>
  <?php include("includes/prepie.php"); ?>


<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="js/myjava.js"></script>

  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>