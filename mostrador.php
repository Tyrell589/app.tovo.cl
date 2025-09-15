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


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasm = "SELECT mes_codigo FROM mesa ORDER BY mesa.mes_codigo DESC ";
$datosmesasm = mysql_query($query_datosmesasm, $conexion_restaurant) or die(mysql_error());
$row_datosmesasm = mysql_fetch_assoc($datosmesasm);
$totalRows_datosmesasm = mysql_num_rows($datosmesasm);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_categoriamesa = "SELECT * FROM categoriamesa WHERE cme_codigo=99 and cme_codigo=120";
$categoriamesa = mysql_query($query_categoriamesa, $conexion_restaurant) or die(mysql_error());
$row_categoriamesa = mysql_fetch_assoc($categoriamesa);
$totalRows_categoriamesa = mysql_num_rows($categoriamesa);










 
?>
<?php


 if($_SESSION['MM_IdRol'] == "4") 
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
function asegurar()
{
rc=confirm("?Seguro que desea eliminar?");
return rc;
}

</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ui-sref-active="active" class=""><a ui-sref="tables" href="./"><span>Mesas</span></a></li>
<li ui-sref-active="active" class="active"><a href="mostrador.php" id="recargadodeliveryonlinemostrador">
 <?php include("includes/backend_filenotiredmostrador.php"); ?></a>
 </li> 
<li ui-sref-active="active" class="" >
  <a href="delivery.php" id="recargadodeliveryonline">
    <?php include("includes/backend_filenotired.php"); ?>
  </a>
</li>



  </ul></div></div>
  
  
  
  <div id="body">
  
  <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18


?>
  
<main ><?php include("mostrador-subtop.php"); ?>

<script type="text/javascript">
$(document).ready(function () {
    ajax_call = function() {
url = "<?php echo $url;?>";
hos = "<?php echo $host;?>";
fullUrl = "<?php echo $fullUrl;?>";
  //Obtenemos el valor de la la url y el host
    var urlnew = url;
    var hostnew = hos;
        var fullUrlnew = fullUrl;
  var dataString = 'urlnew=' + urlnew + '&hostnew=' + hostnew  + '&fullUrlnew=' + fullUrlnew;
        $.ajax({ //create an ajax request to load_page.php
            type: "GET",
            url: "mostrador-main.php",
             data: dataString,
              
            success: function (data) {
                $("#responsecontainer").html(data);

            }
        });
    };
    var interval = 10000;
    setInterval(ajax_call, interval);
});
</script>
<div id="responsecontainer"><?php include("mostrador-main.php"); ?></div></main> 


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
  <div id="div-resultsmostrador"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Crea un nuevo pedido</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>

<div class="registros" id="div-resultsmostradorMostrar"></div>
<div id="ocultaventanaventas"><?php include("ventas-detalle.php"); ?></div>
  <?php
}
?>
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="js/myjava.js"></script>
    <script src="js/app.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
/*mysql_free_result($datosventas);*/

mysql_free_result($datosestadomesas);
?>
