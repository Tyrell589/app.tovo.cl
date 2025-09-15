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
$query_datosmesasestado = "SELECT * FROM mesa INNER JOIN ordenproducto 
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo  WHERE mesa.mes_estado!=1 and plato.pla_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0 group by mesa.mes_codigo ORDER BY mesa.mes_fechamodificacion ASC";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestadob = "SELECT * FROM mesa INNER JOIN ordenproducto 
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  WHERE mesa.mes_estado!=1 and bebida.beb_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0  group by mesa.mes_codigo ORDER BY mesa.mes_fechamodificacion ASC";
$datosmesasestadob = mysql_query($query_datosmesasestadob, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestadob = mysql_fetch_assoc($datosmesasestadob);
$totalRows_datosmesasestadob = mysql_num_rows($datosmesasestadob);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosvariabless = sprintf("SELECT * FROM variable WHERE var_codigo = 1");
$datosvariabless = mysql_query($query_datosvariabless, $conexion_restaurant) or die(mysql_error());
$row_datosvariabless = mysql_fetch_assoc($datosvariabless);
$totalRows_datosvariabless = mysql_num_rows($datosvariabless);



?>
<?php


 if($_SESSION['MM_IdRol'] == "3") 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
?>
<!DOCTYPE html>
<html lang="es" class="ng-scope s2"><!-- InstanceBegin template="/Templates/principal.dwt.php" codeOutsideHTMLIsLocked="false" -->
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
<link href="css/appcocinas.css" rel="stylesheet">
<?php include("includes/findehead.php"); ?>
<script type="text/javascript" src="js/date.js"></script>


<div id="orderjumcoc"></div>
<?php
if ($row_datosvariabless['var_sonidokds']==1) 
{
?>
<script>
var audio = new Audio();
audio.src = 'sounds/ding_dong.mp3';

// Diagnóstico: Mostrar en consola si entra al intervalo
setInterval(function () {
    console.log("⏱ Ejecutando llamada a backend_file_cocina.php...");

    $.get('includes/backend_file_cocina.php', function (data) {
        console.log("📦 Contenido recibido:", data);

        $('#orderjumcoc').html(data);

        if (data.trim() !== "") {
            console.log("🔔 Contenido no vacío detectado.");
        } else {
            console.log("⚠️ Contenido vacío (no se disparará sonido).");
        }
    });
}, 10000);

</script>
<?php }?>
<script type='text/javascript'>
function onclick() {}
window.onload = function () {
    document.getElementById('presionar').click();
};
</script>



    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
  <!-- InstanceBeginEditable name="head" -->
<!-- InstanceEndEditable -->
</head>
  <body class="ng-scope ">   <!-- alert-layout-->
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
  <script type="text/javascript" src="js/date.js"></script>
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

<li ui-sref-active="active" class="">
  <a ui-sref="tables" href="cocina.php">
    <span>Monitor de Cocina</span>
    <span class="room-count status-occupied ng-binding ng-scope" id="contador-cocina">
      <?php echo $totalRows_datosmesasestado; ?>
    </span>
  </a>
</li>

<li ui-sref-active="active" class="" style="display:none">
  <a ui-sref="tables" href="cocina-barra.php">
    <span>Barra</span>
    <span class="room-count status-occupied ng-binding" id="contador-barra">
      <?php echo $totalRows_datosmesasestadob; ?>
    </span>
  </a>
</li>




  </ul></div></div>
  
  




<div ert-account-can="kds" class="ng-scope ng-isolate-scope">
   <!-- ngIf: !KdsCtrl.v3Enabled() --><!-- ngIf: KdsCtrl.v3Enabled() -->
   <ert-kds-v3 ng-if="KdsCtrl.v3Enabled()" class="ng-scope">
      <div class="hide-sub-top-bar ng-isolate-scope" ert-account-can="kds" id="body">
         <!-- ngIf: path -->
         <ert-web-v3-iframe  class="ng-scope ng-isolate-scope"><iframe class="web-v3" src="frame-cocina.php"  allow="clipboard-read" id="v3-iframe" allowfullscreen ></iframe></ert-web-v3-iframe>
         <!-- end ngIf: path -->
      </div>
   </ert-kds-v3>
   <!-- end ngIf: KdsCtrl.v3Enabled() -->
</div>





<script>
function actualizarContadores() {
  $.getJSON("estados-mesas.php", function(data) {
    $("#contador-cocina").text(data.cocina);
    $("#contador-barra").text(data.barra);
  });
}

// Ejecuta al cargar y luego cada 5 segundos
actualizarContadores();
setInterval(actualizarContadores, 5000);
</script>

  <?php include("includes/prepie.php"); ?>
  <script src="js/myjava.js"></script>
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
    <script src="js/app.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>

