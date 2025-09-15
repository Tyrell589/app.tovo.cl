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
    <meta name="viewport" content="width=device-width, initial-scale=1">
 <!--    <meta name="theme-color" content="#EE6604"> -->
    <meta content="TuRestaurante" name="application-name">
    <link href="imagenes/turestaurante.ico" rel="shortcut icon" type="image/x-icon">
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
<script language="javascript" type="text/javascript">
  var RequestObject = false;
   //directorio donde tenemos el archivo ajax.php
  var Archivo = 'reload-mesas.php';
  // el tiempo X que tardará en actualizarse 
  window.setInterval("actualizacion_reloj()", 10000);
  if (window.XMLHttpRequest) RequestObject = new XMLHttpRequest();
  if (window.ActiveXObject) RequestObject = new ActiveXObject("Microsoft.XMLHTTP");
  function ReqChange() { 
  // Si se ha recibido la información correctamente
    if (RequestObject.readyState==4) {
     // si la información es válida 
     if (RequestObject.responseText.indexOf('invalid') == -1) {
     // Buscamos la div con id online 
       document.getElementById("online").innerHTML = RequestObject.responseText;
     } else { 
      // Por si hay algun error document.getElementById("online").innerHTML = "Error llamando"; 
     }
    } 
  }
  function llamadaAjax() {
        // Mensaje a mostrar mientras se obtiene la información remota...
    document.getElementById("online").innerHTML = ""; 
    // Preparamos la obtención de datos
    RequestObject.open("GET", Archivo+"?"+Math.random() , true);
    RequestObject.onreadystatechange = ReqChange; 
    // Enviamos
    RequestObject.send(null);
  }
  function actualizacion_reloj() {
   llamadaAjax();
 }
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
  <?php include("reload-mesas.php"); ?>

<aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
  <?php include("includes/prepie.php"); ?>
    <div >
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
