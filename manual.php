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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE impresoras SET imp_nombre=%s, imp_estado=%s WHERE imp_codigo=%s and imp_codigo!=1 and imp_codigo!=2",
                       GetSQLValueString($_POST['imp_nombre'], "text"),
                       GetSQLValueString($_POST['imp_estado'], "int"),
                       GetSQLValueString($_POST['imp_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "impresoras.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_listaimpresoras = "SELECT * FROM impresoras ORDER BY impresoras.imp_codigo ASC";
$listaimpresoras = mysql_query($query_listaimpresoras, $conexion_restaurant) or die(mysql_error());
$row_listaimpresoras = mysql_fetch_assoc($listaimpresoras);
$totalRows_listaimpresoras = mysql_num_rows($listaimpresoras);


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




  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class="active"><a ui-sref="payments" href="configuracion.php"><span>Configuración general</span></a></li></ul></div></div>
  <div id="body">
  
 <main><div class="wrapper-title">




  <div class="content"><ert-guests-header class="ng-isolate-scope "><h1><span>Impresoras</span> 

</h1></ert-guests-header></div></div><div class="wrapper">
  <?php include("includes/sidebar-admin.php"); ?>
 <div class="content">





<ert-extension-check class="ng-isolate-scope">

<div class="data-wrapper">


    <div class="settings-wrapper"><div class="settings-box" style="
    max-width: 600px;
    flex: 0 0 680px;
"><h5>Ejecutar programa al inicio de Windows</h5><p>En este post te mostraré cómo hacer que un ejecutable sea abierto al iniciar Windows, agregando su acceso directo a un directorio especial llamado Startup folder.</p>

  <p>Gracias a esto, tan pronto la computadora encienda, el ejecutable será abierto, sin importar su procedencia.</p>


    <h5>Paso 1: poner ejecutable en carpeta segura.</h5>

    <p>Al ejecutable que vamos a abrir al inicio debemos colocarlo en una carpeta segura o que sepamos que no será muy frecuentada; por ejemplo, no hay que ponerlo en Descargas o en Documentos, sino en una carpeta más protegida.</p>

      <p>En mi caso lo voy a colocar en C:\Restaurante en donde Restaurante es una carpeta que acabo de crear.</p>

    <p>Dentro de la carpeta he colocado el ejecutable, para tickets</p>

<div class="settings-help promo" style="
        max-width: 45rem
"><img src="imagenes/1.png" style="
    width: auto;
"></div>


    <p></p>
      <p>Nota: si el programa que deseas ejecutar al inicio ya se encuentra en Program Files (u otro folder) o si crees que nadie lo va a eliminar, este paso no es necesario.</p>

    <h5>Paso 2: crear acceso directo en el escritorio.</h5>

<p>Una vez que ya tenemos el archivo copiado en la ruta, es hora de crear un acceso directo. Para ello hacemos click derecho y seleccionamos Enviar a escritorio (crear acceso directo)</p>
<p>Con esto hemos creado un acceso directo a nuestro programa, que por ahora vive en el escritorio pero que vamos a copiar a otro directorio.</p>

    <h5>Paso 3: abrir directorio startup.</h5>
<p>Ahora hay que abrir el directorio en donde vamos a colocar nuestro acceso directo; para no perderte ubicándolo simplemente presiona</strong> Windows + R </strong>y en la ventana que aparece ejecuta: <strong>shell:startup</strong></p>

<p>Como se ve en la imagen:</p>


<div class="settings-help promo" style="
        max-width: 45rem
"><img src="imagenes/2.png" style="
    width: auto;
"></div>
    <p></p>
<p>Listo, ahora cada que la computadora encienda, nuestro ejecutable será abierto. Si quieres puedes reiniciar tu computadora y comprobarlo.</p>
    <h5>Comprobando ejecución al inicio</h5>

<p>En mi caso reinicié mi computadora y efectivamente el plugin se ejecutó. Además, en el Administrador de tareas en la pestaña de Inicio, mi plugin estaba listado:</p>


<div class="settings-help promo" style="
        max-width: 45rem
"><img src="imagenes/3.png" style="
    width: auto;
"></div>
   <p></p>
<p>Así que todo funciona a la perfección y con esto podemos agregar cualquier ejecutable al iniciar Windows.<p>
     <!-- ngIf: needInstall && extensionEnabled && nativeAppEnabled --></div></div></div></ert-extension-check>









</div></div></main>



  <div id="div-resultimpresoras"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Lea con atención</span></p></div></ert-select-item-clarification></aside></div></div>

  
  <?php include("includes/prepie.php"); ?>
<?php
mysql_free_result($listaimpresoras);
?>
   <script src="js/jquery.js"></script>
<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="js/myjava.js"></script>
    <script src="js/Impresora.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>