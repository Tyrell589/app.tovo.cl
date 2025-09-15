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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE variable SET var_estadomenuonline=%s,var_nombreonline=%s, var_menusonido=%s, var_listarproductosmenuonline=%s  Where var_codigo=1",
      $var_estadomenuonline = isset($_POST['var_estadomenuonline']) ? 1 : 0,
                   GetSQLValueString($_POST['var_nombreonline'], "text"),
                           $var_menusonido = isset($_POST['var_menusonido']) ? 1 : 0,
           $var_listarproductosmenuonline = isset($_POST['var_listarproductosmenuonline']) ? 1 : 0);


  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "online-menu.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form2")) {
  $updateSQL = sprintf("UPDATE variable SET var_correodel=%s, var_telefonodel=%s, var_whatsapponline=%s, var_direcciondel=%s, var_horario=%s  Where var_codigo=1",
                       GetSQLValueString($_POST['var_correodel'], "text"),
                       GetSQLValueString($_POST['var_telefonodel'], "text"),
                       GetSQLValueString($_POST['var_whatsapponline'], "text"),
                        GetSQLValueString($_POST['var_direcciondel'], "text"),
                        GetSQLValueString($_POST['var_horario'], "text"),
                       GetSQLValueString(1, "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  $updateGoTo = "online-menu.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}





if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form5")) {
  $updateSQL = sprintf("UPDATE variable SET  var_facebookonline=%s,var_instagramonline=%s  Where var_codigo=1",
     GetSQLValueString($_POST['var_facebookonline'], "text"),
      GetSQLValueString($_POST['var_instagramonline'], "text"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

  $updateGoTo = "online-menu.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}


if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form3")) {
  $updateSQL = sprintf("UPDATE variable SET var_montominimo=%s, var_estadomonmin=%s  Where var_codigo=1",
      GetSQLValueString($_POST['var_montominimo'], "double"),
      $var_estadomonmin = isset($_POST['var_estadomonmin']) ? 1 : 0);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  

  $updateGoTo = "online-menu.php";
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





<?php    
/*
 * PHP QR Code encoder
 *
 * Exemplatory usage
 *
 * PHP QR Code is distributed under LGPL 3
 * Copyright (C) 2010 Dominik Dzienia <deltalab at poczta dot fm>
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 3 of the License, or any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA
 */
    
    //echo "<h1>PHP QR Code</h1><hr/>";
    
    //set it to writable location, a place for temp generated PNG files
    $PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
    
    //html PNG location prefix
    $PNG_WEB_DIR = 'temp/';

    include "phpqrcode/qrlib.php";    
    
    //ofcourse we need rights to create temp dir
    if (!file_exists($PNG_TEMP_DIR))
        mkdir($PNG_TEMP_DIR);
    
    
    $filename = $PNG_TEMP_DIR.'test.png';
    
    //processing form input
    //remember to sanitize user input in real-life solution !!!
    $errorCorrectionLevel = 'H';
    if (isset($_REQUEST['level']) && in_array($_REQUEST['level'], array('L','M','Q','H')))
        $errorCorrectionLevel = $_REQUEST['level'];    

    $matrixPointSize = 10;
    if (isset($_REQUEST['size']))
        $matrixPointSize = min(max((int)$_REQUEST['size'], 1), 10);


    if (isset($_REQUEST['data'])) { 
    
        //it's very important!
        if (trim($_REQUEST['data']) == '')
            die('data cannot be empty! <a href="?">back</a>');
            
        // user data
        $filename = $PNG_TEMP_DIR.'test'.md5($_REQUEST['data'].'|'.$errorCorrectionLevel.'|'.$matrixPointSize).'.png';
        QRcode::png($_REQUEST['data'], $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
        
    } else {    
    
        //default data
        // echo 'You can provide data in GET parameter: <a href="?data=like_that">like that</a><hr/>';    
        QRcode::png(''.htmlentities($row_consultavariable["var_https"], ENT_COMPAT, "utf-8").'://'.htmlentities($row_consultavariable["var_subdominio"], ENT_COMPAT, "utf-8").'.'.htmlentities($row_consultavariable["var_dominio"], ENT_COMPAT, "utf-8").'.'.htmlentities($row_consultavariable["var_com"], ENT_COMPAT, "utf-8").'/menu.php', $filename, $errorCorrectionLevel, $matrixPointSize, 2);    
        
    }    
        
    //display generated file
    //echo '<img src="'.$PNG_WEB_DIR.basename($filename).'" /><hr/>';  
    
    //config form
    // echo '<form action="online-menu.php" method="post">
    //     Data:&nbsp;<input name="data" value="'.(isset($_REQUEST['data'])?htmlspecialchars($_REQUEST['data']):'https://app.turestobar.com/menu.php').'" />&nbsp;
    //     ECC:&nbsp;<select name="level">
    //         <option value="L"'.(($errorCorrectionLevel=='L')?' selected':'').'>L - smallest</option>
    //         <option value="M"'.(($errorCorrectionLevel=='M')?' selected':'').'>M</option>
    //         <option value="Q"'.(($errorCorrectionLevel=='Q')?' selected':'').'>Q</option>
    //         <option value="H"'.(($errorCorrectionLevel=='H')?' selected':'').'>H - best</option>
    //     </select>&nbsp;
    //     Size:&nbsp;<select name="size">';
        
    // for($i=1;$i<=10;$i++)
    //     echo '<option value="'.$i.'"'.(($matrixPointSize==$i)?' selected':'').'>'.$i.'</option>';
        
    // echo '</select>&nbsp;
    //     <input type="submit" value="GENERATE"></form><hr/>';


        
    // benchmark
    //QRtools::timeBenchmark();    

    ?>
<ert-online-menu class="ng-scope  ng-isolate-scope ">
   <div id="body">
  <main>

  <div class="wrapper-title"><div class="content"><h1><span>Tienda Online</span></h1></div></div>
<div class="wrapper">
  <?php include("includes/sidebar-online.php"); ?>
 <div class="content">





            <div class="form-group"  style="display: none;">
                <label for="codigo">Contenido del código QR</label>
                <textarea placeholder="Escribe el contenido del código QR" id="codigo" cols="30"
                          rows="5" class="form-control"><?php echo htmlentities($row_consultavariable['var_https'], ENT_COMPAT, 'utf-8'); ?>://<?php echo htmlentities($row_consultavariable['var_subdominio'], ENT_COMPAT, 'utf-8'); ?>.<?php echo htmlentities($row_consultavariable['var_dominio'], ENT_COMPAT, 'utf-8'); ?>.<?php echo htmlentities($row_consultavariable['var_com'], ENT_COMPAT, 'utf-8'); ?>/menu.php</textarea>
            </div>
 
            <button class="btn btn-warning btn-sm" id="btnLimpiarLog"  style="display: none;">Limpiar
                log
            </button>
            <pre id="estado" style="display: none;"></pre>



<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post">
   <div class="settings-module">
      <h4>Configuración básica</h4>
      <div class="settings-wrapper">
         <div class="settings-box">
            <h5>Publica tu menú de forma online</h5>
            <p>Al habilitar este setting tu menú quedará disponible en una URL para que tus clientes puedan realizar pedidos desde allí.</p>
            <p>Para ello, también tienes que habilitar la opción "Menú Online" en las categorías de productos que deseas publicar.</p>
            <ul class="list items edit">

               <li>
                  <div class="item"><strong>URL de publicación: </strong><span class="item-label"><a href="<?php echo htmlentities($row_consultavariable['var_https'], ENT_COMPAT, 'utf-8'); ?>://<?php echo htmlentities($row_consultavariable['var_subdominio'], ENT_COMPAT, 'utf-8'); ?>.<?php echo htmlentities($row_consultavariable['var_dominio'], ENT_COMPAT, 'utf-8'); ?>.<?php echo htmlentities($row_consultavariable['var_com'], ENT_COMPAT, 'utf-8'); ?>/menu.php" target="_blank" class="ng-binding "><?php echo htmlentities($row_consultavariable['var_https'], ENT_COMPAT, 'utf-8'); ?>://<?php echo htmlentities($row_consultavariable['var_subdominio'], ENT_COMPAT, 'utf-8'); ?>.<?php echo htmlentities($row_consultavariable['var_dominio'], ENT_COMPAT, 'utf-8'); ?>.<?php echo htmlentities($row_consultavariable['var_com'], ENT_COMPAT, 'utf-8'); ?>/menu.php </a></span><a class="button-icon ng-isolate-scope" href="<?php echo $PNG_WEB_DIR.basename($filename)?>" download="menú-online-<?php echo htmlentities($row_consultavariable['var_dominio'], ENT_COMPAT, 'utf-8'); ?>.png" title="Descargar QR" type="button"><span class="icon icon-print-qr"></span></a></div>
               </li>



<li><label><span>Imprimir QR: </span><select class="input ng-pristine   ng-valid  ng-not-empty  ng-touched  " id="listaDeImpresoras"></select><button class="button-icon ng-isolate-scope" style="position: absolute;margin-left: 2.2rem;padding-right: 6px;padding-left: 8px;" title="Imprimir QR" id="btnImprimir" type="button"><span class="icon icon-print-qr"></span></button></label></li>



               <li>
                  <div class="item"><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  "  name="var_estadomenuonline" value="1"  id="var_estadomenuonline" <?php 
  if ($row_consultavariable['var_estadomenuonline']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span><strong>Habilitar</strong></span></label></div>
               </li>


            </ul>

               <ul class="list edit">
<li><label><span class="ng-binding ">Nombre del local </span><input value="<?php echo htmlentities($row_consultavariable['var_nombreonline'], ENT_COMPAT, 'utf-8'); ?>"  name="var_nombreonline"" placeholder="<?php if (isset($row_consultavariable["var_nombreonline"])) { ?><?php echo htmlentities($row_consultavariable['var_nombreonline'], ENT_COMPAT, 'utf-8'); ?><?php } else{?><?php echo htmlentities($row_consultavariable['var_nombre'], ENT_COMPAT, 'utf-8'); ?><?php }?>" type="text" class="ng-valid   ng-empty ng-dirty ng-valid-parse   ng-touched  "></label></li>
<hr class="divider">


                  <li><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  "  name="var_menusonido" value="1"  id="var_menusonido" <?php 
  if ($row_consultavariable['var_menusonido']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Activar sonido</span></label></li>
     
               </ul>

               <ul class="list edit">
                  <li><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  "  name="var_listarproductosmenuonline" value="1"  id="var_listarproductosmenuonline" <?php 
  if ($row_consultavariable['var_listarproductosmenuonline']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Mostrar imágenes</span></label></li>
     
               </ul>

          
            <div class="button-container " ng-hide="basicConfigNoChanges()">
               <ert-button disabled="basicConfigAcceptDisabled()" on-click="onAccept()" class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope " id="myButton"  data-loading-text="Cargando...">
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>
            </div>
         </div>
      </div>
   </div>
   <input type="hidden" name="MM_update" value="form1">
</form>


<form action="<?php echo $editFormAction; ?>" name="form2" class="form-horizontal" id="form2" method="post">
   <div class="settings-module">
      <h4>Contacto</h4>
      <div class="settings-wrapper">
         <div class="settings-box">
         <p translate="" class="ng-scope  ng-binding ">Configura la información de contacto que se muestra  en la sección superior de la Tienda Online. El formato del número de WhatsApp puede   verificarse <a href="https://faq.whatsapp.com/general/about-international-phone-number-format" target="_blank">aquí</a></p>
               <ul class="list edit">
                  <li><label><span>Tel. de contacto </span><input maxlength="12" minlength="5" value="<?php echo htmlentities($row_consultavariable['var_telefonodel'], ENT_COMPAT, 'utf-8'); ?>" type="number" name="var_telefonodel" id="var_telefonodel" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ng-valid-minlength ng-valid-maxlength " required="required"></label></li>

                  <li><label><span>WhatsApp </span><input maxlength="14" minlength="5"  name="var_whatsapponline"  type="text" value="<?php echo htmlentities($row_consultavariable['var_whatsapponline'], ENT_COMPAT, 'utf-8'); ?>" class="ng-pristine ng-untouched ng-valid ng-empty ng-valid-minlength ng-valid-maxlength"></label></li>


                  <li><label><span>Email de contacto </span><input value="<?php echo htmlentities($row_consultavariable['var_correodel'], ENT_COMPAT, 'utf-8'); ?>" name="var_correodel" id="var_correodel"  type="email" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-email ng-valid-required " required="required"></label></li>
                  <li><label><span>Dirección </span><input value="<?php echo htmlentities($row_consultavariable['var_direcciondel'], ENT_COMPAT, 'utf-8'); ?>" id="var_direcciondel" name="var_direcciondel" type="text" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "></label></li>

                            <li><label><span>Horario </span><input value="<?php echo htmlentities($row_consultavariable['var_horario'], ENT_COMPAT, 'utf-8'); ?>" id="var_horario" name="var_horario" type="text" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty "></label></li>
               </ul>
    
            <div class="button-container  " ng-hide="contactNoChanges()">
               <ert-button disabled="contactAcceptDisabled()" on-click="onAccept()" class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  id="myButton"  data-loading-text="Cargando...">
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>

            </div>
         </div>
      </div>
   </div>

      <input type="hidden" name="MM_update" value="form2">
</form>


   <form action="<?php echo $editFormAction; ?>" name="form5" class="form-horizontal" id="form5" method="post">
<div class="settings-module" >
   <h4 class="ng-binding ">Redes Sociales</h4>
   <div class="settings-wrapper">
      <div class="settings-box">
         <p class="ng-binding ">Introduce el perfil de las redes sociales de tu   local, de manera que tus clientes puedan contactarse y ver el contenido</p>
 
            <ul class="list edit">
               <li><label><span>Facebook </span><input id="var_facebookonline" name="var_facebookonline" placeholder="Ej. https://facebook.com/miLocal" value="<?php echo htmlentities($row_consultavariable['var_facebookonline'], ENT_COMPAT, 'utf-8'); ?>" type="text" class="ng-pristine  ng-untouched  ng-valid  ng-empty "></label></li>
               <li><label><span>Instagram </span><input  id="var_instagramonline" name="var_instagramonline" placeholder="Ej. https://instagram.com/miLocal" type="text" value="<?php echo htmlentities($row_consultavariable['var_instagramonline'], ENT_COMPAT, 'utf-8'); ?>" class="ng-pristine  ng-untouched  ng-valid  ng-empty "></label></li>
            </ul>
  
         <div class="button-container">
            <ert-button class="ng-isolate-scope ">
               <button class="button ng-isolate-scope " id="myButton"  data-loading-text="Cargando...">
                  <ng-transclude>Guardar</ng-transclude>
               </button>
            </ert-button>
      
         </div>
      </div>
   </div>
</div>
      <input type="hidden" name="MM_update" value="form5">
</form>




   <form action="<?php echo $editFormAction; ?>" name="form3" class="form-horizontal" id="form3" method="post">
   <div class="settings-module">
      <h4>Monto Mínimo</h4>
      <div class="settings-wrapper">
         <div class="settings-box">
         <h5 class="ng-binding ">Habilitar monto mínimo de compra</h5>
           <p class="ng-binding ">Al habilitar esta configuración, se le permitirá   ingresar un monto mínimo de compra exclusivo para delivery en su menú, sin tener en cuenta el costo de envío.</p>
               <ul class="list edit">
                  <li><label class="checkbox"><input ng-model="enableTipControl.value" type="checkbox" class="ng-valid ng-dirty ng-valid-parse   ng-touched   ng-not-empty  " name="var_estadomonmin" value="1"  id="buttoneli" <?php 
  if ($row_consultavariable['var_estadomonmin']==1 )
  echo "checked"; 
else 
  echo ""; ?>> <span>Habilitar</span></label></li>
                  <li><label><span>Monto </span><input 
  step="0.01" 
  min="0"  
 value="<?php echo htmlentities($row_consultavariable['var_montominimo'], ENT_COMPAT, 'utf-8'); ?>" type="number" id="var_montominimo"  name="var_montominimo" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ng-valid-minlength ng-valid-maxlength " ></label></li>
               </ul>
          
            <div class="button-container " >
               <ert-button disabled="deliveryAcceptDisabled()" on-click="onAccept()" class="ng-isolate-scope ">
                  <button class="button ng-isolate-scope "  id="myButton3"  data-loading-text="Cargando...">
                     <ng-transclude>Guardar</ng-transclude>
                  </button>
               </ert-button>
    

          
            </div>
         </div>
      </div>
   </div>   

      <input type="hidden" name="MM_update" value="form3">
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