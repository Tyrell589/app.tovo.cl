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
<?php require_once('Connections/conexion_restaurant.php'); 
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




if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form4")) {
  $updateSQL = sprintf("UPDATE variable SET  var_correconfirm=%s,var_correorechazo=%s,var_estadocorreoconfirm=%s,var_estadocorreorechazo=%s  Where var_codigo=1",
     GetSQLValueString($_POST['var_correconfirm'], "text"),
      GetSQLValueString($_POST['var_correorechazo'], "text"),
       $var_estadocorreoconfirm = isset($_POST['var_estadocorreoconfirm']) ? 1 : 0,
 $var_estadocorreorechazo = isset($_POST['var_estadocorreorechazo']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

  $updateGoTo = "online-ordenes.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultavariable = "SELECT *  FROM variable where var_codigo=1";
$consultavariable = mysql_query($query_consultavariable, $conexion_restaurant) or die(mysql_error());
$row_consultavariable = mysql_fetch_assoc($consultavariable);
$totalRows_consultavariable = mysql_num_rows($consultavariable);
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
  <body class="ng-scope">
  <!-- InstanceBeginEditable name="Contenido" -->
  <?php include("includes/postbody.php"); ?>
  
  <div class="subtop"><div class="subtop-wrapper"></div></div>


<script>
$(document).ready(function(){
   $('#buttoneli').click(function(){
          var button = document.getElementById("buttoneli");
$("#myButton").removeAttr("disabled");
$('#var_costoenviomenu').attr("value", "");
      });
   


   $('#buttoneliccoconfirm').click(function(){
          var button = document.getElementById("buttoneliccoconfirm");
$("#myButton").removeAttr("disabled");
$('#var_correconfirm').attr("value", "");
      });
   



   $('#buttoneliccorechazo').click(function(){
          var button = document.getElementById("buttoneliccorechazo");
$("#myButton").removeAttr("disabled");
$('#var_correorechazo').attr("value", "");
      });
   



});






</script>



<ert-online-menu class="ng-scope  ng-isolate-scope ">
   <div id="body">
  <main>

  <div class="wrapper-title"><div class="content"><h1><span>Tienda Online</span></h1></div></div>
<div class="wrapper">
  <?php include("includes/sidebar-online.php"); ?>
 <div class="content">






   <form action="<?php echo $editFormAction; ?>" name="form4" class="form-horizontal" id="form4" method="post">
   <div class="settings-module">
      <h4>Mails de copia</h4>
      <div class="settings-wrapper">
         <div class="settings-box">
       
               <br>
               <ul class="list edit">
                  <li><label class="checkbox"><input  type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty " name="var_estadocorreoconfirm" value="<?php 
  if ($row_consultavariable['var_estadocorreoconfirm']==1 )
  echo "1"; 
else 
  echo "0"; ?>"  id="buttoneliccoconfirm" <?php 
  if ($row_consultavariable['var_estadocorreoconfirm']==1 )
  echo "checked"; 
else 
  echo ""; ?>>  <span>Enviar copia de mail de confirmación (CCO)</span></label></li>
                  <li><label><span>Enviar copia a </span><input name="var_correconfirm"  placeholder="email@ejemplo.com" type="email" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-email ng-valid-required " value="<?php echo htmlentities($row_consultavariable['var_correconfirm'], ENT_COMPAT, 'utf-8'); ?>" id="var_correconfirm"></label></li>



                  <li><label class="checkbox"><input type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-empty " name="var_estadocorreorechazo" value="<?php 
  if ($row_consultavariable['var_estadocorreorechazo']==1 )
  echo "1"; 
else 
  echo "0"; ?>" id="buttoneliccorechazo"  <?php 
  if ($row_consultavariable['var_estadocorreorechazo']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Enviar copia de mail de rechazo (CCO)</span></label></li>
                  <li><label><span>Enviar copia a </span><input name="var_correorechazo"  id="var_correorechazo" placeholder="email@ejemplo.com" type="email" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-email ng-valid-required " value="<?php echo htmlentities($row_consultavariable['var_correorechazo'], ENT_COMPAT, 'utf-8'); ?>" ></label></li>
               </ul>
      
            <div class="button-container  " ng-hide="emailCopyNoChanges()">
               <ert-button  class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  id="myButton"  >
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>


            </div>
         </div>
      </div>


         <input type="hidden" name="MM_update" value="form4">
</form>



</div></main></div></ert-online-menu>
  
  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
     <script src="js/Impresora.js"></script>
     <script src="js/scriptqr.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>