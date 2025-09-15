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
$numeromesa="";
if(isset($_POST["mes_numero"])){
    $numeromesa=$_POST["textfield"];
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = "SELECT * FROM mesa  where mesa.mes_numero   like '%$numeromesa%' and mesa.cme_codigo=1 ORDER BY mesa.mes_numero ASC";
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasm = "SELECT * FROM mesa  where mesa.mes_numero   like '%$numeromesa%' and mesa.cme_codigo=2 ORDER BY mesa.mes_numero ASC ";
$datosmesasm = mysql_query($query_datosmesasm, $conexion_restaurant) or die(mysql_error());
$row_datosmesasm = mysql_fetch_assoc($datosmesasm);
$totalRows_datosmesasm = mysql_num_rows($datosmesasm);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestado = "SELECT * FROM mesa WHERE mesa.mes_estado =0 and mesa.cme_codigo=1 or mesa.mes_estado =2 and mesa.cme_codigo=1";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestadom = "SELECT * FROM mesa WHERE mesa.mes_estado =0 and mesa.cme_codigo=2 or mesa.mes_estado =2 and mesa.cme_codigo=2";
$datosmesasestadom = mysql_query($query_datosmesasestadom, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestadom = mysql_fetch_assoc($datosmesasestadom);
$totalRows_datosmesasestadom = mysql_num_rows($datosmesasestadom);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);
?>
<?php


 if($_SESSION['MM_IdRol'] == "4") 
            { 
             header ("Location: cocina.php");
            } 
            elseif($_SESSION['MM_IdRol'] != "4") 
            { 
                
            } 
?>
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
  <script type="text/javascript" src="js/date.js"></script>
  
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>

  <div class="subtop"><ert-tables-subtop class="subtop-wrapper ng-isolate-scope ">
  <ul class="subtop-tabs" style="height: 4rem;">
  <li ui-sref-active="active" class="active    "><a ui-sref="tables" data-toggle="tab" href="#mesas"><span>Mesas</span></a></li>
 <li ui-sref-active="active" class=""><a ui-sref="take_away_sales" data-toggle="tab" href="#mostrador"><span>Mostrador</span></a></li>
  </ul></ert-tables-subtop><ert-tables-search class="subtop-search ng-isolate-scope " current-room-id="currentRoomId" focus="focus">
  <form name="form1"  id="form1" method="post"  action="" novalidate class="ng-valid-min              ng-pristine ng-invalid ng-invalid-required      ">
  <label><div class="icon icon-linecons-search"></div>
  <input  name="textfield"  id="textfield" ert-focus="focus.onTableSearch" min="0" ng-blur="onInputBlur()" ng-model="tableSearch" placeholder="Ir a mesa" autofocus required title="Ctrl-F" type="number" class="ng-isolate-scope  ng-valid-min             ng-pristine ng-invalid ng-invalid-required      ng-touched  "></label>
  <button style="display:none" type="submit" name="mes_numero"  id="mes_numero" data-loading-text="Cargando..." class="button button-action" autocomplete="on">

  </form></ert-tables-search></div>
  <div id="body">

 <main class="inicio">   <div class="tab-content">
   <div  class="tab-pane fade in active" id="mesas">

<div class="title--recompensas">
      <span class="icon-recompensado"><span title="Mesas" class="fa fa-cubes"></span>Salón <span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].occupied" ><?php echo $totalRows_datosmesasestado; ?></span> <span class="room-label ng-binding " style="float: right!important"><span title="Leyenda de mesas" class="fa fa-exclamation-circle"></span>
        <div title="" data-toggle="tooltip" data-placement="left" class="icon-stats-color stats-color-verde " ng-class="{ hidden: isHidden(productId) }" data-original-title="Libre"></div> 
        <div title="" data-toggle="tooltip" data-placement="left" class="icon-stats-color stats-color-rojo " ng-class="{ hidden: isHidden(productId) }" data-original-title="Ocupado"></div> 
        <div title="" data-toggle="tooltip" data-placement="left" class="icon-stats-color stats-color-celeste " ng-class="{ hidden: isHidden(productId) }" data-original-title="En proceso de pago"></div></span></span>
      <!--box-extra-info-->
    </div>
    <div class="box-acciones box-acciones--bits">
<div class="wrapper table-grid-wrapper" id="div-btncantidadpersonas">
<div class="contentini" ng-style="{ fontSize: getFullZoom() }" style="font-size: calc(0.5em);">
  <?php if($row_datosmesas) { do { ?>
    <div  class="table-grid" ng-style="{ fontSize: getZoom(), height: getFullHeight() }" style="font-size: 6vw; height: 1em;"><!-- ngRepeat: table in tables | object2Array | filter: { roomId: currentRoomId } : true -->
      <ert-table ng-repeat="table in tables | object2Array | filter: { roomId: currentRoomId } : true" table="table" class="ng-scope  ng-isolate-scope ">
        <div class="table-placeholder  <?php 
  if ($row_datosmesas['mes_estado']==1 )
  echo "status-free"; 
else 
  if ($row_datosmesas['mes_estado']==2 )
  echo "status-payment"; 
  else 
  echo " status-occupied"; ?> <?php 
  if ($row_datosmesas['mes_diseno']==1 )
  echo ""; 
else 
  echo "table-large table-round"; ?>" ng-class="css()" ng-style="{ top: top(), left: left() }" ui-sref-active="active" style="top: 0em; left: 0em;">
          <a class="table" ui-sref="tables.show({ tableId: table.id })" href="<?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
  echo "generar-orden.php?recordID=".$row_datosmesas["mes_codigo"].""; 
  else 
  echo "seleccionarmesa.php?recordID=".$row_datosmesas["mes_codigo"].""; ?>" ><div class="table-indicators"><div class="table-number"><span class="ng-binding "><?php echo $row_datosmesas['mes_numero']; ?></span></div>
<div class="table-waiter"><span ng-hide="!table.sale" class="ng-binding  ng-hide "><?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
  echo ObtenerNombreUsuario( $row_datosmesas['usu_codigo']);
  else 
  ?></span></div>
            <div class="table-count"><span ng-hide="!table.sale" class="ng-binding  ng-hide "><?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
echo $row_datosmesas['mes_personas']; 
  else 
  ?></span> 
            <span class="table-count-reservation ng-binding  ng-hide "></span></div></div></a></div></ert-table>
      </div>
    <?php } while ($row_datosmesas = mysql_fetch_assoc($datosmesas));

     } else {
?>  <div class="stats-wrapper" style="
    margin: 15px;
"><div class="stats-content"><p ng-if="!showStats()" class="ng-scope "><span>No hay registros de mesas con ese número.</span> <em>Por favor ingrese nuevamente o avise a un administrador para que agregue una mesa.</em></p><!-- end ngIf: !showStats() --></div></div>
   <?php }?> 
</div></div>    </div></div>







 <div  class="tab-pane fade" id="mostrador"><div class="title--recompensas">
      <span class="icon-recompensado"><span title="Mesas" class="fa fa-cubes"></span>Mostrador <span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].occupied" ><?php echo $totalRows_datosmesasestadom; ?></span> <span class="room-label ng-binding " style="float: right!important"><span title="Leyenda de mesas" class="fa fa-exclamation-circle"></span>
        <div title="" data-toggle="tooltip" data-placement="left" class="icon-stats-color stats-color-verde " ng-class="{ hidden: isHidden(productId) }" data-original-title="Libre"></div> 
        <div title="" data-toggle="tooltip" data-placement="left" class="icon-stats-color stats-color-rojo " ng-class="{ hidden: isHidden(productId) }" data-original-title="Ocupado"></div> 
        <div title="" data-toggle="tooltip" data-placement="left" class="icon-stats-color stats-color-celeste " ng-class="{ hidden: isHidden(productId) }" data-original-title="En proceso de pago"></div></span></span>
      <!--box-extra-info-->
    </div>
    <div class="box-acciones box-acciones--bits"><div class="wrapper table-grid-wrapper" id="div-btncantidadpersonas">
<div class="contentini" ng-style="{ fontSize: getFullZoom() }" style="font-size: calc(0.5em);">
  <?php if($row_datosmesasm) { do { ?>
    <div  class="table-grid" ng-style="{ fontSize: getZoom(), height: getFullHeight() }" style="font-size: 6vw; height: 1em;">
      <ert-table ng-repeat="table in tables | object2Array | filter: { roomId: currentRoomId } : true" table="table" class="ng-scope  ng-isolate-scope ">
        <div class="table-placeholder  <?php 
  if ($row_datosmesasm['mes_estado']==1 )
  echo "status-free"; 
else 
  if ($row_datosmesasm['mes_estado']==2 )
  echo "status-payment"; 
  else 
  echo " status-occupied"; ?> <?php 
  if ($row_datosmesasm['mes_diseno']==1 )
  echo ""; 
else 
  echo "table-large table-round"; ?>" ng-class="css()" ng-style="{ top: top(), left: left() }" ui-sref-active="active" style="top: 0em; left: 0em;">
          <a class="table" ui-sref="tables.show({ tableId: table.id })" href="<?php 
  if ($row_datosmesasm['mes_estado']==0 || $row_datosmesasm['mes_estado']==2)
  echo "generar-orden.php?recordID=".$row_datosmesasm["mes_codigo"].""; 
  else 
  echo "seleccionarmesa.php?recordID=".$row_datosmesasm["mes_codigo"].""; ?>" ><div class="table-indicators"><div class="table-number"><span class="ng-binding "><?php echo $row_datosmesasm['mes_numero']; ?></span></div>
<div class="table-waiter"><span ng-hide="!table.sale" class="ng-binding  ng-hide "><?php 
  if ($row_datosmesasm['mes_estado']==0 || $row_datosmesasm['mes_estado']==2)
  echo ObtenerNombreUsuario( $row_datosmesasm['usu_codigo']);
  else 
  ?></span></div>
            <div class="table-count"><span ng-hide="!table.sale" class="ng-binding  ng-hide "><?php 
  if ($row_datosmesasm['mes_estado']==0 || $row_datosmesasm['mes_estado']==2)
echo $row_datosmesasm['mes_personas']; 
  else 
  ?></span> 
            <span class="table-count-reservation ng-binding  ng-hide " ng-hide="!table.reservations.length"></span></div></div></a></div></ert-table></div>
    <?php } while ($row_datosmesasm = mysql_fetch_assoc($datosmesasm));

     } else {
?>  <div class="stats-wrapper" style="
    margin: 15px;
"><div class="stats-content"><p ng-if="!showStats()" class="ng-scope "><span>No hay registros de mesas con ese número.</span> <em>Por favor ingrese nuevamente o avise a un administrador para que agregue una mesa.</em></p><!-- end ngIf: !showStats() --></div></div></div>
   <?php }?> 
</div></div></div></div></main>

  <div ><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
  <?php include("includes/prepie.php"); ?>
  
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>


<?php
mysql_free_result($datosmesas);

mysql_free_result($datosmesasestado);

mysql_free_result($datosorden);
?>
