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
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  WHERE mesa.mes_estado!=1 and bebida.beb_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0  group by mesa.mes_codigo ORDER BY mesa.mes_fechamodificacion ASC";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestadop = "SELECT * FROM mesa INNER JOIN ordenproducto 
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo  WHERE mesa.mes_estado!=1 and plato.pla_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0 group by mesa.mes_codigo ORDER BY mesa.mes_fechamodificacion ASC";
$datosmesasestadop = mysql_query($query_datosmesasestadop, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestadop = mysql_fetch_assoc($datosmesasestadop);
$totalRows_datosmesasestadop = mysql_num_rows($datosmesasestadop);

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
<link href="css/appcocinas.css" rel="stylesheet">
<?php include("includes/findehead.php"); ?>
<script type="text/javascript" src="js/date.js"></script>

<script>

var audio = new Audio();
audio.src='sounds/ding_dong.mp3';
// when the sound has been loaded, execute your code
 setInterval(
    function()
    {
    $('#orderjumbar').load('includes/backend_file_barra.php');}, 15000);
   </script>


      <script>


    </script>

    <script type='text/javascript'>

function onclick(){

}
window.onload = function(){
  document.getElementById('presionar').click();
}</script>
        <div id="orderjumbar"></div>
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





  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ui-sref-active="active" class=""><a ui-sref="tables" href="cocina.php"><span>Cocina</span><span class="room-count status-occupied ng-binding  ng-scope "  ><?php echo $totalRows_datosmesasestadop; ?></span></a></li>
  <li ui-sref-active="active" class="active"><a ui-sref="tables" href="cocina-barra.php"><span>Barra</span><span class="room-count status-occupied ng-binding "  ><?php echo $totalRows_datosmesasestado; ?></span></a></li>



  </ul></div></div>
  <div id="body">

 <main ><?php include("barra-subtop.php"); ?>

<script type="text/javascript">
$(document).ready(function () {
    ajax_call = function() {
url = "<?php echo $url;?>";
hos = "<?php echo $host;?>";
  //Obtenemos el valor de la la url y el host
    var urlnew = url;
    var hostnew = hos;
  var dataString = 'urlnew=' + urlnew + '&hostnew=' + hostnew;
        $.ajax({ //create an ajax request to load_page.php
            type: "GET",
            url: "barra-main.php",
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


<!-- APLICA FILTRO DE BUSQUEDA-->
  <div class="data-filter">
   <div class="data-filter-icon">
      <div class="icon icon-check"></div>
   </div>
   <div class="data-filter-controls checkbox-list">
      <div class="data-filter-options">
         <div class="checkbox-group"><label class="checkbox" onclick="javascript:recargardevbar();"><input onclick="verDetalleMostrarEstPendA(/1/)" <?php 
  if ($row_datosvariabless['var_listarestadococpend']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "> <span class="ng-binding ">Pendiente</span></label> <label onclick="javascript:recargardevbar();" class="checkbox"><input onclick="verDetalleMostrarEstPrepaA(/1/)" <?php 
  if ($row_datosvariabless['var_listarestadococprepa']==1 )
  echo "checked"; 
else 
  echo "";?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "> <span class="ng-binding ">En Preparación</span></label> <label onclick="javascript:recargardevbar();" class="checkbox"><input onclick="verDetalleMostrarEstFinA(/1/)" <?php 
  if ($row_datosvariabless['var_listarestadococfin']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "> <span class="ng-binding ">Terminado</span></label></div>
      </div>
   </div>
</div>

<!-- APLICA FILTRO DE BUSQUEDA-->

<div id="responsecontainer"><?php include("barra-main.php"); ?></div></main> 

  <div ><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
  <div class="toast "    style="display: none"><p>Ingreso de nuevos pedidos.</p></div>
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
<?php
mysql_free_result($datosmesas);

mysql_free_result($datosmesasestado);

mysql_free_result($datosorden);
?>
