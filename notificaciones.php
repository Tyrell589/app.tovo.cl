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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti2 = "SELECT * FROM bebida WHERE bebida.beb_stocktotal<= bebida.beb_stockminimo and bebida.beb_estado=1 and bebida.beb_control=1";
$datosstocknoti2 = mysql_query($query_datosstocknoti2, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti2 = mysql_fetch_assoc($datosstocknoti2);
$totalRows_datosstocknoti2 = mysql_num_rows($datosstocknoti2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti3 = "SELECT * FROM plato WHERE plato.pla_stocktotal<= plato.pla_stockminimo and plato.pla_estado=1 and plato.pla_control=1";
$datosstocknoti3 = mysql_query($query_datosstocknoti3, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti3 = mysql_fetch_assoc($datosstocknoti3);
$totalRows_datosstocknoti3 = mysql_num_rows($datosstocknoti3);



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

  <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"></ul></div></div>
  <div id="body"><main ert-infinite-scroll="" when-scrolled="addNextPageData()" class="ng-isolate-scope "><div class="wrapper-title"><div class="content"><h1><span>Notificaciones</span></h1></div></div><div class="wrapper"><div class="content"><ert-notifications-table notifications="notifications" class="ng-isolate-scope "><div class="data-wrapper">

<?php
if (isset($row_datosstocknoti2['beb_codigo']) or isset($row_datosstocknoti3['pla_codigo'])) 
{
?>
  


    <table class="data stated tall notifications"><thead><tr><th class="col-icon"></th><th>Asunto</th><th></th><th class="col-date">Fecha</th></tr></thead>
  
  
  
<tbody><!-- ngRepeat: product in products | orderBy: "name" -->
  <?php if($row_datosstocknoti2) { do { ?>
    <tr  onClick=" window.location.href='notificaciones.php?recordID=<?php echo $row_datosstocknoti2['beb_codigo']; ?>'" style="display: <?php 
  if (  $row_datosstocknoti2['beb_stocktotal']!=NULL)
  echo ""; 
else 
 
  echo "none!important";
   ?>;" ng-class="trCss(notification)" ng-repeat="notification in notifications" ui-sref-active="active" ui-sref="notifications.show({ notificationId: notification.id })" class="ng-scope   status-notification-stock  <?php


if($url=="http://$host/notificaciones.php?recordID=".$row_datosstocknoti2['beb_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" href="#/notifications/3"><th class="col-icon"><span class="notification-icon icon"></span></th><td><p><strong class="ng-binding ">Se está agotando "<?php echo $row_datosstocknoti2['beb_nombre']; ?>"</strong></p></td><td class="extract"><span class="ng-binding ">¡Hola! Queremos comunicarte que el producto <?php echo $row_datosstocknoti2['beb_nombre']; ?> está próximo a...</span></td><td class="col-date ng-binding "><script type="text/javascript"> var meses = new Array ("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"); var f=new Date(); document.write(f.getDate() + " de " + meses[f.getMonth()] + " de " + f.getFullYear()); </script><span class="unread-dot"></span></td></tr>
   <?php } while ($row_datosstocknoti2 = mysql_fetch_assoc($datosstocknoti2));}
    else  echo  "" ?>
<!-- empieza notificacion para platos -->

<?php if($row_datosstocknoti3) { do { ?>
    <tr  onClick=" window.location.href='notificaciones.php?recordIDs=<?php echo $row_datosstocknoti3['pla_codigo']; ?>'" style="display: <?php 
  if (  $row_datosstocknoti3['pla_stocktotal']!=NULL)
  echo ""; 
else 
 
  echo "none!important";
   ?>;" ng-class="trCss(notification)" ng-repeat="notification in notifications" ui-sref-active="active" ui-sref="notifications.show({ notificationId: notification.id })" class="ng-scope   status-notification-stock  <?php


if($url=="http://$host/notificaciones.php?recordIDs=".$row_datosstocknoti3['pla_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" href="#/notifications/3"><th class="col-icon"><span class="notification-icon icon"></span></th><td><p><strong class="ng-binding ">Se está agotando "<?php echo $row_datosstocknoti3['pla_nombre']; ?>"</strong></p></td><td class="extract"><span class="ng-binding ">¡Hola! Queremos comunicarte que el producto <?php echo $row_datosstocknoti3['pla_nombre']; ?> está próximo a...</span></td><td class="col-date ng-binding "><script type="text/javascript"> var meses = new Array ("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"); var f=new Date(); document.write(f.getDate() + " de " + meses[f.getMonth()] + " de " + f.getFullYear()); </script><span class="unread-dot"></span></td></tr>
   <?php } while ($row_datosstocknoti3 = mysql_fetch_assoc($datosstocknoti3));}
    else  echo  "" ?>



<!-- ngRepeat: notification in notifications --></tbody></table>

<?php
  }
  else 
 { ?>
  <div class="stats-wrapper" style="
    margin: 15px;
">
<div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo _1tkg3">No se registraron nuevas notificaciones.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div></div>

<?php }?>

</div></ert-notifications-table></div></div></main><!-- uiView:  -->



<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>
<?php 
if (isset($_REQUEST['recordIDs'])) {
$_GET['recordIDs']; 
} else {
$_GET['recordIDs']= "";
}
?>
  <?php
 if ($_GET["recordID"]==""  && $_GET["recordIDs"]=="")
{
?>
  <div id="div-resultsstock"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("notificaciones-detalle.php"); ?>
  <?php
}
?>


  <?php
 if ($_GET["recordIDs"]!="")
{
?>
  <?php include("notificaciones-detalle.php"); ?>
  <?php
}
?>


<!--   <aside ui-view="" class="ng-scope ">
  
  
  
  
  <ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside> -->


  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>

