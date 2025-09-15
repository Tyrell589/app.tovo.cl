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

$currentPage = $_SERVER["PHP_SELF"];

$maxRows_datosmensajes = 50;
$pageNum_datosmensajes = 0;
if (isset($_GET['pageNum_datosmensajes'])) {
  $pageNum_datosmensajes = $_GET['pageNum_datosmensajes'];
}
$startRow_datosmensajes = $pageNum_datosmensajes * $maxRows_datosmensajes;

$varUsuario_datosmensajes = "0";
if (isset($_SESSION["MM_IdUsuario"])) {
  $varUsuario_datosmensajes = $_SESSION["MM_IdUsuario"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajes = sprintf("SELECT * FROM mensaje WHERE  flg_del=1 ORDER BY men_codigo desc", GetSQLValueString($varUsuario_datosmensajes, "int"));
$query_limit_datosmensajes = sprintf("%s LIMIT %d, %d", $query_datosmensajes, $startRow_datosmensajes, $maxRows_datosmensajes);
$datosmensajes = mysql_query($query_limit_datosmensajes, $conexion_restaurant) or die(mysql_error());
$row_datosmensajes = mysql_fetch_assoc($datosmensajes);

if (isset($_GET['totalRows_datosmensajes'])) {
  $totalRows_datosmensajes = $_GET['totalRows_datosmensajes'];
} else {
  $all_datosmensajes = mysql_query($query_datosmensajes);
  $totalRows_datosmensajes = mysql_num_rows($all_datosmensajes);
}
$totalPages_datosmensajes = ceil($totalRows_datosmensajes/$maxRows_datosmensajes)-1;

$queryString_datosmensajes = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_datosmensajes") == false && 
        stristr($param, "totalRows_datosmensajes") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_datosmensajes = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_datosmensajes = sprintf("&totalRows_datosmensajes=%d%s", $totalRows_datosmensajes, $queryString_datosmensajes);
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
  <div id="body"><main ert-infinite-scroll="" when-scrolled="addNextPageData()" class="ng-isolate-scope "><div class="wrapper-title"><div class="content"><h1><span>Mensajes</span><a  class="button ng-isolate-scope  " ert-can="create_cash_movements" ui-sref="cashMovements.new" href="actualizar-estadomensajes.php?recordID=1&redirect=<?php echo $url;?>"><span class="icon icon-check"></span> <span>Marcar todas como leídas</span></a></h1></div></div><div class="wrapper"><div class="content"><ert-notifications-table notifications="notifications" class="ng-isolate-scope "><div class="data-wrapper"><table class="data stated tall notifications"><thead><tr><th class="col-icon"></th><th>Asunto</th><th></th><th class="col-date">Fecha</th></tr></thead>
  
  
  
  <tbody><tbody><!-- ngRepeat: product in products | orderBy: "name" -->
          <?php  if ($row_datosmensajes) { do { ?>
                  <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18

$originalDate2 = $row_datosmensajes['men_fecha'];
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>
    <tr  onClick=" window.location.href='mensajes.php?recordID=<?php echo $row_datosmensajes['men_codigo']; ?>'" class="ng-scope   status-notification-stock  <?php


if($url=="http://$host/mensajes.php?recordID=".$row_datosmensajes['men_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?> <?php 
  if ($row_datosmensajes['men_leido']=='si')
  echo ""; 
  else 
  echo "unread"; ?>" href="#/notifications/3"><th class="col-icon"><span class="notification-icon icon"></span></th><td><p><strong class="ng-binding "><?php echo $row_datosmensajes['men_asunto']; ?></strong></p></td><td class="extract"><span class="ng-binding "><?php echo strip_tags(substr($row_datosmensajes['men_texto'], 0, 55)); ?></span></td><td class="col-date ng-binding "><?php if (isset($row_datosmensajes['men_fecha']) ) { echo $newDatev2; }else {}?><span class="unread-dot"></span></td></tr>
   <?php } while ($row_datosmensajes = mysql_fetch_assoc($datosmensajes)); }
  
  else  echo  ""  ?>
                               
                                                              
                                                      

  <!-- end ngRepeat: product in products | orderBy: "name" --><!-- end ngRepeat: product in products | orderBy: "name" --></tbody><!-- ngRepeat: notification in notifications --></tbody></table>


  <nav>
  <ul class="pager">
    <li><?php if ($pageNum_datosmensajes > 0) { // Show if not first page ?>
                                        <a href="<?php printf("%s?pageNum_datosmensajes=%d%s", $currentPage, 0, $queryString_datosmensajes); ?>">Primero</a>
                                        <?php } // Show if not first page ?></li>
                                   <li><?php if ($pageNum_datosmensajes > 0) { // Show if not first page ?>
                                        <a href="<?php printf("%s?pageNum_datosmensajes=%d%s", $currentPage, max(0, $pageNum_datosmensajes - 1), $queryString_datosmensajes); ?>">Anterior</a>
                                        <?php } // Show if not first page ?></li>
                                    <li><?php if ($pageNum_datosmensajes < $totalPages_datosmensajes) { // Show if not last page ?>
                                        <a href="<?php printf("%s?pageNum_datosmensajes=%d%s", $currentPage, min($totalPages_datosmensajes, $pageNum_datosmensajes + 1), $queryString_datosmensajes); ?>">Siguiente</a>
                                        <?php } // Show if not last page ?></li>
                                    <li><?php if ($pageNum_datosmensajes < $totalPages_datosmensajes) { // Show if not last page ?>
                                        <a href="<?php printf("%s?pageNum_datosmensajes=%d%s", $currentPage, $totalPages_datosmensajes, $queryString_datosmensajes); ?>">&Uacute;ltimo</a>
                                        <?php } // Show if not last page ?></li>
                                  </ul>
</nav>
  </div></ert-notifications-table></div></div></main><!-- uiView:  -->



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
  <div id="div-resultsstock"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("mensajes-detalle.php"); ?>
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

