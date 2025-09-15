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
 $estimado;

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE arqueodinero SET arq_fechacierre=%s, arq_monto=%s, arq_real='".$_POST['arq_real']."', arq_diferencia=%s, arq_comentario=%s, arq_estado=%s, usu_cierre=%s  WHERE arq_codigo=%s",
                      GetSQLValueString($_POST['arq_fechacierre'], "date"),
                       GetSQLValueString($_POST['arq_monto'], "double"),
                     
                       GetSQLValueString($_POST['arq_real']-$_POST['arq_monto'], "double"),
                       GetSQLValueString($_POST['arq_comentario'], "text"),
                       GetSQLValueString($_POST['arq_estado'], "int"),
                       GetSQLValueString($_SESSION['MM_IdUsuario'], "int"),
                       GetSQLValueString($_POST['arq_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "arqueo-dinero.php?recordID=".$_POST['arq_codigo']."";
  
  header(sprintf("Location: %s", $updateGoTo));
}
$currentPage = $_SERVER["PHP_SELF"];




$fechamovimiento="";
if(isset($_GET["mov_fecha"])){
    $fechamovimiento=$_GET["textfield"];
}

$maxRows_datosmovimientos = 50;
$pageNum_datosmovimientos = 0;
if (isset($_GET['pageNum_datosmovimientos'])) {
  $pageNum_datosmovimientos = $_GET['pageNum_datosmovimientos'];
}
$startRow_datosmovimientos = $pageNum_datosmovimientos * $maxRows_datosmovimientos;

$varDato_datosmovimientos = "0";
if (isset($_GET["editarID"])) {
  $varDato_datosmovimientos = $_GET["editarID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmovimientos = sprintf("SELECT * FROM arqueodinero WHERE arqueodinero.arq_codigo = %s", GetSQLValueString($varDato_datosmovimientos, "int"));
$datosmovimientos = mysql_query($query_datosmovimientos, $conexion_restaurant) or die(mysql_error());
$row_datosmovimientos = mysql_fetch_assoc($datosmovimientos);
$totalRows_datosvmovimientos = mysql_num_rows($datosmovimientos);

$varDato_datosmovimientos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmovimientos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmovimientos = sprintf("SELECT * FROM arqueodinero WHERE arqueodinero.arq_codigo = %s", GetSQLValueString($varDato_datosmovimientos, "int"));
$datosmovimientos = mysql_query($query_datosmovimientos, $conexion_restaurant) or die(mysql_error());
$row_datosmovimientos = mysql_fetch_assoc($datosmovimientos);
$totalRows_datosvmovimientos = mysql_num_rows($datosmovimientos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmovimientos = "SELECT * FROM arqueodinero where arqueodinero.arq_fechaapertura   like '%$fechamovimiento%'  ORDER BY arqueodinero.arq_codigo desc";
$query_limit_datosmovimientos = sprintf("%s LIMIT %d, %d", $query_datosmovimientos, $startRow_datosmovimientos, $maxRows_datosmovimientos);
$datosmovimientos = mysql_query($query_limit_datosmovimientos, $conexion_restaurant) or die(mysql_error());
$row_datosmovimientos = mysql_fetch_assoc($datosmovimientos);

if (isset($_GET['totalRows_datosmovimientos'])) {
  $totalRows_datosmovimientos = $_GET['totalRows_datosmovimientos'];
} else {
  $all_datosmovimientos = mysql_query($query_datosmovimientos);
  $totalRows_datosmovimientos = mysql_num_rows($all_datosmovimientos);
}
$totalPages_datosmovimientos = ceil($totalRows_datosmovimientos/$maxRows_datosmovimientos)-1;

$queryString_datosmovimientos = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_datosmovimientos") == false && 
        stristr($param, "totalRows_datosmovimientos") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_datosmovimientos = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_datosmovimientos = sprintf("&totalRows_datosmovimientos=%d%s", $totalRows_datosmovimientos, $queryString_datosmovimientos);





?>
<?php


 if($_SESSION['MM_IdRol'] == "3" or $_SESSION['MM_IdRol'] == "4") 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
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
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro desea eliminar este arqueo?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;"><li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="ventas" href="ventas.php"><span>Ventas</span></a>
<li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="movimientos-dinero.php"><span>Movimientos de Caja</span></a></li>
<li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope active"><a ui-sref="cashMovements" href="arqueo-dinero.php"><span>Arqueos de Caja</span></a></li>
<li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="propinas.php"><span>Propinas</span></a></li>

  </ul></div></div>
  
  
  
  <div id="body">
  

<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          

?>

  
<main ert-infinite-scroll="" when-scrolled="ctrl.addNextPageData()" class="ng-isolate-scope "><div class="wrapper-title"><div class="content"><ert-cash-movements-header class="ng-isolate-scope "><h1><span>Arqueos de Caja</span> <ert-help-tooltip class="ng-isolate-scope "><a class="help-tooltip ng-hide " ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Para realizar un nuevo arqueo, debe obligatoriamente cerrar el arqueo anterior si existiera.</span></ng-transclude></a></ert-help-tooltip><button <?php 
  if  (isset($row_datosmovimientos['arq_estado']) && $row_datosmovimientos['arq_estado']==1)
  echo "disabled"; 
else 
 
  echo ""; ?> <?php if (isset($_GET["recordID"]) or isset($_GET["editarID"])  or isset($_GET["textfield"])) { echo "disabled";}else {} ?>  id="<?php 
  if  (isset($row_datosmovimientos['arq_estado']) && $row_datosmovimientos['arq_estado']==0)
  echo "div-btnarqueos"; 
else 
 
  echo "#"; ?>"  class="button ng-isolate-scope  " ert-can="create_cash_counts" ui-sref="cashCounts.new" href="#/cash_counts/new"><span class="icon icon-plus"></span> <span>Nuevo Arqueo</span></button></h1></ert-cash-movements-header></div></div>


<div class="wrapper"><div class="content">
    <div class="data-header wide">
    <div ert-can="list_sales" class="ng-isolate-scope  "><ert-select-date date-columns="dateColumns" ng-model="dateFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "><div class="data-filter"><div class="data-filter-icon"><div class="icon icon-calendar"></div></div><div class="data-filter-controls">
    <div class="data-filter-options"><div class="label-wrapper"> <form  name="form2" id="form2" method="get"  action=""><label  class="ng-hide "><span>Fecha:</span> <input name="textfield"  id="textfield" class="input ng-pristine  ng-untouched  ng-valid "  type="date"></label></div>
<ert-button   class="button-light ng-isolate-scope ">
<button type="submit" name="mov_fecha"  id="mov_fecha" data-loading-text="Cargando..."  class="button ng-isolate-scope " autocomplete="on">
  Consultar
</button>

</button> <button type="submit" name="mov_fecha"  id="mov_fecha" data-loading-text="Cargando..." class="button ng-isolate-scope " autocomplete="on">
 Mostrar todos
</button>
  </ert-button>
</form>






</div></div></div></ert-select-date><ert-sales-filter ng-model="optionsFilter" on-change="loadData()" class="ng-pristine  ng-untouched  ng-valid  ng-isolate-scope "></ert-sales-filter></div></div>
<ert-cash-movements-table cash-movements="cashMovements" class="ng-isolate-scope ">









<div class="data-wrapper">
<table class="data stated">
<thead><tr><th>Hora de Apertura </th><th><span class="help-wrapper">Hora de Cierre</span></th><th>Estimado</th><th>Real</th><th>Diferencia</th><th>Estado</th><th class="col-icon"></th></tr></thead><tbody><!-- ngRepeat: cashMovement in cashMovements | object2Array | orderBy:"createdAt":true -->
 <?php do  { ?>
   <?php if ($totalRows_datosmovimientos > 0) { // Show if recordset not empty ?>


<tr onClick=" window.location.href='<?php 
  if ($row_datosmovimientos['arq_estado']==0)
  echo "arqueo-dinero.php?textfield=".$fechamovimiento."&mov_fecha=&recordID=".$row_datosmovimientos['arq_codigo'].""; 
  else 
  echo "arqueo-dinero.php?textfield=".$fechamovimiento."&mov_fecha=&editarID=".$row_datosmovimientos['arq_codigo'].""; ?>'" class="<?php 
if ($row_datosmovimientos['arq_estado']==0 and $row_datosmovimientos['flg_del']==0)
   echo "status-canceled  canceled"; 
  else if ($row_datosmovimientos['arq_real']==NULL)
  echo ""; 
else if ($row_datosmovimientos['arq_diferencia']>0)
  echo "status-closed "; 
else if ($row_datosmovimientos['arq_diferencia']<0)
  echo "status-in_course"; 
  
  ?> <?php


if($url=="http://$host/arqueo-dinero.php?editarID=".$row_datosmovimientos['arq_codigo']."&textfield=".$fechamovimiento."&mov_fecha=" || $url=="http://$host/arqueo-dinero.php?editarID=".$row_datosmovimientos['arq_codigo']."&mov_fecha="  || $url=="http://$host/arqueo-dinero.php?recordID=".$row_datosmovimientos['arq_codigo']."" || $url=="http://$host/arqueo-dinero.php?recordID=".$row_datosmovimientos['arq_codigo']."" ||  $url=="http://$host/arqueo-dinero.php?textfield=".$fechamovimiento."&mov_fecha=&recordID=".$row_datosmovimientos['arq_codigo']."" ||  $url=="http://$host/arqueo-dinero.php?textfield=".$fechamovimiento."&mov_fecha=&editarID=".$row_datosmovimientos['arq_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" >

        <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
     
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosmovimientos['arq_fechaapertura'];
$originalDate2 = $row_datosmovimientos['arq_fechacierre'];
$newDatev = date("d/m/Y", strtotime($originalDate));
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>
<th><p><ert-datetime date="cashCount.openedAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?> <?php echo $row_datosmovimientos['arq_hora']; ?></ert-datetime></p></th>
<td><p><ert-datetime date="cashCount.openedAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datosmovimientos['arq_fechacierre']) ) { echo $newDatev2; }else {}?></ert-datetime></p></td>
<td class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosmovimientos['arq_monto'], 2, ',', '.'); ?></td>
<td class="ng-binding "><?php if (isset($row_datosmovimientos['arq_real']) ) { echo $row_obtenervariable['var_moneda']; }else {}?><?php if (isset($row_datosmovimientos['arq_real']) ) { echo number_format($row_datosmovimientos['arq_real'], 2, ',', '.'); }else {}?></td>
<td><span class="status-label ng-binding "><?php if (isset($row_datosmovimientos['arq_real']) ) { echo $row_obtenervariable['var_moneda']; }else {}?><?php if (isset($row_datosmovimientos['arq_real']) ) { echo number_format($row_datosmovimientos['arq_diferencia'], 2, ',', '.'); }else {}?></span></td>
<td class="ng-binding "><?php 
if ($row_datosmovimientos['arq_estado']==0 and $row_datosmovimientos['flg_del']==0)
   echo "Eliminado"; 
  else if ($row_datosmovimientos['arq_real']==NULL)
  echo "Abierto"; 
else if ($row_datosmovimientos['arq_real']!=NULL)
  echo "Cerrado"; 

  
  ?></td>
<td class="col-icon"></td></tr><!-- end ngRepeat: cashMovement in cashMovements | object2Array | orderBy:"createdAt":true --><!-- end ngRepeat: cashMovement in cashMovements | object2Array | orderBy:"createdAt":true -->

<?php }
else{
  
?> 

        <?php }?>
    <?php } while ($row_datosmovimientos = mysql_fetch_assoc($datosmovimientos)); ?>
</tbody></table>
</div>
<nav>
  <ul class="pager">
    <li><?php if ($pageNum_datosmovimientos > 0) { // Show if not first page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, 0, $queryString_datosmovimientos); ?>">Primero</a>
        <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosmovimientos > 0) { // Show if not first page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, max(0, $pageNum_datosmovimientos - 1), $queryString_datosmovimientos); ?>">Anterior</a>
        <?php } // Show if not first page ?></li>
    <li><?php if ($pageNum_datosmovimientos < $totalPages_datosmovimientos) { // Show if not last page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, min($totalPages_datosmovimientos, $pageNum_datosmovimientos + 1), $queryString_datosmovimientos); ?>">Siguiente</a>
        <?php } // Show if not last page ?></li>
    <li><?php if ($pageNum_datosmovimientos < $totalPages_datosmovimientos) { // Show if not last page ?>
        <a href="<?php printf("%s?pageNum_datosmovimientos=%d%s", $currentPage, $totalPages_datosmovimientos, $queryString_datosmovimientos); ?>">&Uacute;ltimo</a>
        <?php } // Show if not last page ?></li>
  </ul>
</nav>

</ert-cash-movements-table></div></div>
</main>


<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>
<?php 
if (isset($_REQUEST['editarID'])) {
$_GET['editarID']; 
} else {
$_GET['editarID']= "";
}
?>

  <?php
 if ($_GET["recordID"]=="" AND $_GET["editarID"]=="")
{
?>
  <div id="div-resultsarqueos"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("arqueos-detalle.php"); ?>
  <?php
}
?>
 <?php
 if ($_GET["editarID"]!="")
{
?>
  <?php include("arqueos-editar.php"); ?>
  <?php
}
?>
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="js/myjava.js"></script>
  <script src="js/Impresora.js"></script>
        <script src="js/scriptarqueo.js"></script>
               <script src="js/moment.min.js"></script>
               <script src="js/number-format.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosmovimientos);

/*mysql_free_result($datosventas);*/

/*mysql_free_result($datosestadomovimientos);*/
?>
