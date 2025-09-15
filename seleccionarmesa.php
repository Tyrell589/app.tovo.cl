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

// *** Redirect if username exists
$MM_flag="MM_insert";
if (isset($_POST[$MM_flag])) {
  $MM_dupKeyRedirect="seleccionarmesa.php";
  $loginUsername = $_POST['mes_codigo'];
  $LoginRS__query = sprintf("SELECT mes_codigo, ord_estado FROM orden WHERE mes_codigo=%s and ord_estado!=1", GetSQLValueString($loginUsername, "text"));
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $LoginRS=mysql_query($LoginRS__query, $conexion_restaurant) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);

  //if there is a row in the database, the username was found - can not add the requested username
  if($loginFoundUser){
    $MM_qsChar = "?";
    //append the username to the redirect page
    if (substr_count($MM_dupKeyRedirect,"?") >=1) $MM_qsChar = "&";
    $MM_dupKeyRedirect = $MM_dupKeyRedirect . $MM_qsChar ."recordID=".$loginUsername;
    header ("Location: $MM_dupKeyRedirect");
    exit;
  }
}
 $editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}
$varDato_datosmesas = "0";
$varDato_datosmesasm = "0";
$varDato_datosmesasnulo = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
  $varDato_datosmesasm = $_GET["recordID"];
  $varDato_datosmesasnulo = $_GET["recordID"];
}

$numeromesa="";
if(isset($_POST["mes_numero"])){
    $numeromesa=$_POST["textfield"];
}


$varDato_datosmesas = "0";
$varDato_datosmesasm = "0";
$varDato_datosmesasnulo = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
  $varDato_datosmesasm = $_GET["recordID"];
  $varDato_datosmesasnulo = $_GET["recordID"];
}

$numeromesa="";
if(isset($_POST["mes_numero"])){
    $numeromesa=$_POST["textfield"];
}


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
$varDato_datosorden = "0";
$varDato_datosordenpin = "0";
if (isset($_POST['usu_codigo'])) {
  $varDato_datosorden = $_POST['usu_codigo'];
}
if (isset($_POST['usu_pin'])) {
  $varDato_datosordenpin = $_POST['usu_pin'];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM usuario WHERE usuario.usu_estado=1 and usuario.usu_codigo!='".$_SESSION['MM_IdUsuario']."'  AND usuario.usu_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);
  if(  $row_datosorden["usu_pin"]!=$_POST['usu_pin'] ) {

 
  echo "<link href='css/app.css' rel='stylesheet'><link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='confirm ng-isolate-scope '><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>PIN de Autorización</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Usuario no autorizado</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='seleccionarmesa.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";



}
elseif(  $row_datosorden["usu_pin"]==$_POST['usu_pin'] ) {
{


  $insertSQL = sprintf("INSERT INTO orden (usu_codigo, ord_fecha, ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado, mes_codigo,ord_fechamnodificacion) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_fecha'], "date"),
                       GetSQLValueString($_POST['ord_hora'], "date"),
                       GetSQLValueString($_POST['ord_personas'], "int"),
                       GetSQLValueString($_POST['ord_comentario'], "text"),
                        GetSQLValueString($_POST['cli_codigo'], "int"),
                       GetSQLValueString($_POST['ord_estado'], "text"),
                       GetSQLValueString($_POST['mes_codigo'], "int"),
                       GetSQLValueString($_POST['ord_fecha'], "date"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

  $insertGoTo = "generar-orden.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

if ((isset($_POST["ord_personas"] ))) {

$hoydiad = date("Y/m/d H:i:s"); 
$sql="UPDATE mesa SET mes_estado=0, mes_personas='".$_POST['ord_personas']."',usu_codigo='".$_POST['usu_codigo']."', mes_fechamodificacion='".$hoydiad."' WHERE mes_codigo=$varDato_datosmesas";
mysql_query($sql, $conexion_restaurant) or die(mysql_error());}

 }



 }



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasnulo = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s and mesa.mes_estado=1  and cme_codigo!=99 and cme_codigo!=120", GetSQLValueString($varDato_datosmesasnulo, "int"));
$datosmesasnulo = mysql_query($query_datosmesasnulo, $conexion_restaurant) or die(mysql_error());
$row_datosmesasnulo = mysql_fetch_assoc($datosmesasnulo);
$totalRows_datosmesasnulo = mysql_num_rows($datosmesasnulo);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s and mesa.cme_codigo=1  and cme_codigo!=99 and cme_codigo!=120", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasm = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s and mesa.cme_codigo=2 and cme_codigo!=99 and cme_codigo!=120", GetSQLValueString($varDato_datosmesasm, "int"));
$datosmesasm = mysql_query($query_datosmesasm, $conexion_restaurant) or die(mysql_error());
$row_datosmesasm = mysql_fetch_assoc($datosmesasm);
$totalRows_datosmesasm = mysql_num_rows($datosmesasm);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = "SELECT * FROM mesa where mesa.cme_codigo=1  and cme_codigo!=99 and cme_codigo!=120 ORDER BY mesa.mes_numero ASC";
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasm = "SELECT * FROM mesa where mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120 ORDER BY mesa.mes_numero ASC ";
$datosmesasm = mysql_query($query_datosmesasm, $conexion_restaurant) or die(mysql_error());
$row_datosmesasm = mysql_fetch_assoc($datosmesasm);
$totalRows_datosmesasm = mysql_num_rows($datosmesasm);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestado = "SELECT * FROM mesa WHERE mesa.mes_estado =0 and mesa.cme_codigo=1  and cme_codigo!=99 and cme_codigo!=120 or mesa.mes_estado =2 and mesa.cme_codigo=1  and cme_codigo!=99";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestadom = "SELECT * FROM mesa WHERE mesa.mes_estado =0 and mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120 or mesa.mes_estado =2 and mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120";
$datosmesasestadom = mysql_query($query_datosmesasestadom, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestadom = mysql_fetch_assoc($datosmesasestadom);
$totalRows_datosmesasestadom = mysql_num_rows($datosmesasestadom);
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_categoriamesa = "SELECT * FROM categoriamesa where cme_codigo!=99 and cme_codigo!=120";
$categoriamesa = mysql_query($query_categoriamesa, $conexion_restaurant) or die(mysql_error());
$row_categoriamesa = mysql_fetch_assoc($categoriamesa);
$totalRows_categoriamesa = mysql_num_rows($categoriamesa);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_categoriamesa3 = "SELECT * FROM categoriamesa where cme_codigo!=99 and cme_codigo!=120";
$categoriamesa3 = mysql_query($query_categoriamesa, $conexion_restaurant) or die(mysql_error());
$row_categoriamesa3 = mysql_fetch_assoc($categoriamesa3);
$totalRows_categoriamesa3 = mysql_num_rows($categoriamesa3);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscaja = "SELECT * FROM arqueodinero where arq_estado=1";
$datoscaja = mysql_query($query_datoscaja, $conexion_restaurant) or die(mysql_error());
$row_datoscaja = mysql_fetch_assoc($datoscaja);
$totalRows_datoscaja = mysql_num_rows($datoscaja);
?>

<!DOCTYPE html>
<html lang="es"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
 <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
    <meta content="TuRestaurante" name="application-name">
    <link href="imagenes/turestaurante.ico" rel="shortcut icon" type="image/x-icon">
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
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>
  <div class="subtop"><ert-tables-subtop class="subtop-wrapper ng-isolate-scope ">
  <ul class="subtop-tabs" style="height: 4rem;">
  
  <li ui-sref-active="active" class="active    "><a ui-sref="tables" ><span>Mesas</span></a></li>
 <li ui-sref-active="active" class=""><a href="mostrador.php" id="recargadodeliveryonlinemostrador">
 <?php include("includes/backend_filenotiredmostrador.php"); ?></a>
 </li> 
<li ui-sref-active="active" class="" >
  <a href="delivery.php" id="recargadodeliveryonline">
    <?php include("includes/backend_filenotired.php"); ?>
  </a>
</li>
</ul>

   <?php
 if ($totalRows_datoscaja==1)
{
?>
        <?php 
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18

             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate2 = $row_datoscaja['arq_fechaapertura'];

$newDatev2 = date("d/m/Y", strtotime($originalDate2));
?>
  <div class="actions action-select v6-category">
        <span class="active">Caja aperturada desde:  <?php echo $newDatev2; ?> <?php echo $row_datoscaja['arq_hora']; ?></span>
        <ol style="display: none;">
                      <li class="active">
              <a href="arqueo-dinero.php">Ir a cerrar caja</a>
            </li>
                  </ol>
              

      </div>
      <?php
  }
  else 
 { ?>

<div class="actions action-select v6-category">
        <span class="active">Aún no ha realizado la apertura de caja</span>
        <ol style="display: none;">
                      <li class="active">
              <a href="arqueo-dinero.php">Ir a realizar Apertura de caja</a>
            </li>
                  </ol>
              

      </div>

  <?php }?>
<div  class="content-right" style="
    margin: 5px 10px 0 5px;
    float: right;
"><a class="button-icon ng-isolate-scope  btn btn--green-l fl-r crear-post " onclick="javascript:recargar();"><span class="icon icon-reload"></span> Acualizar</a></div>

  </ert-tables-subtop><ert-tables-search class="subtop-search ng-isolate-scope " current-room-id="currentRoomId" focus="focus">
 </ert-tables-search></div>

      <div id="body">
        <?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>
 <?php
 if ($_GET["recordID"]!="")
{
?>
<?php if ($totalRows_datosmesasnulo > 0) { // Show if recordset not empty ?>
  <?php include("reload-mesas.php"); ?>


 <?php include("registrar-cantidadpersonas.php"); ?>

 <?php }
else{
?> 
<div class="stats-wrapper" ><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo" style="
    padding: 20px!important;
    height: 100%;
    width: 40%;
">La mesa que solicitaste fue ocupada o se desactivó desde administración. Por favor verifique nuevamente mas tarde.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div></div>

        <?php }?>
           <?php }
else{
?> 
<div class="stats-wrapper" ><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo" style="
    padding: 20px!important;
    height: 100%;
    width: 40%;
">La mesa selccionada no exite</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div></div>

        <?php }?>
 
  <?php include("includes/prepie.php"); ?>
  
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
    <script src="js/app.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php

mysql_free_result($datosmesasestado);

?>
