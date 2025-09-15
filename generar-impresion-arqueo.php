<?php

// if (!isset($_SESSION)) {
//   session_start();
// }
// $MM_authorizedUsers = "1";
// $MM_donotCheckaccess = "true";

// // *** Restrict Access To Page: Grant or deny access to this page
// function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
//   // For security, start by assuming the visitor is NOT authorized. 
//   $isValid = False; 

//   // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
//   // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
//   if (!empty($UserName)) { 
//     // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
//     // Parse the strings into arrays. 
//     $arrUsers = Explode(",", $strUsers); 
//     $arrGroups = Explode(",", $strGroups); 
//     if (in_array($UserName, $arrUsers)) { 
//       $isValid = true; 
//     } 
//     // Or, you may restrict access to only certain users based on their username. 
//     if (in_array($UserGroup, $arrGroups)) { 
//       $isValid = true; 
//     } 
//     if (($strUsers == "") && true) { 
//       $isValid = true; 
//     } 
//   } 
//   return $isValid; 
// }

// $MM_restrictGoTo = "login.php";
// if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
//   $MM_qsChar = "?";
//   $MM_referrer = $_SERVER['PHP_SELF'];
//   if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
//   if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
//   $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
//   $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
//   header("Location: ". $MM_restrictGoTo); 
//   exit;
// }

?>

<?php require_once('Connections/conexion_restaurant.php'); ?>

<html lang="es" style="font-size: 13px;">
<head><meta http-equiv="Content-Type" content="text/html; charset=euc-jp">
<link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="css/extra.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
</head>
<body>
<div class="dialog dialog-close-sale"  style="margin: 0 auto 0 auto; width: 420px;">

<?php //if ($totalRows_datosorden > 0) { // Show if recordset not empty ?>

<?php




//*****************************
//* I N I C I O   T I C K E T *
//*****************************


// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)
date_default_timezone_set("America/Santiago");
// 17:16:18
$hoy = date("d/m/Y");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)
// 17:16:18
$hoyd = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?> 










<!-- <div class="dialog-title"><strong class="ng-binding " style="margin-right: 0!important;">
  Cuenta Mesa #99
  <strong class="ng-binding " style="float: right!important;margin-right: 0!important;">
  Atendido por: CORONA</strong>
</strong>
</div> -->




<div class="dialog-flex" ng-show="totalRemaining || someAdditionsWerePaid">
<div class="dialog-content">
<h3><span>ARQUEO DE CAJA</span></h3>




<ul class="list edit items payment">
  <li ng-repeat="payment in payments" class="ng-scope ">
  <div class="item">
  <span class="item-label">
  HORA APERTURA
  </span> 
  <span class="symbol">
  <?php echo $_GET['horaApertura'];  ?>
  </span>  
  </div>
  </li>
  <li ng-repeat="payment in payments" class="ng-scope ">
  <div class="item">
  <span class="item-label">
  HORA CIERRE
  </span> 
  <span class="symbol">
  <?php echo $_GET['horaCierre'];  ?>
  </span>  
  </div>
  </li>
</ul>


<!-- 
<ul class="list edit items payment">
  <li ng-repeat="payment in payments" class="ng-scope ">
    <p style="margin: 0;" class="dialog-extra-info  " ng-show="partialClose || someAdditionsWerePaid">
      <span class="ng-binding " style="float: right;">         
        Cierre:  <?php echo $_GET['horaCierre'];  ?>    
      </span>
      <span class="ng-binding ">      
        Apertura: <?php echo $_GET['horaApertura'];  ?> 
      </span>
    </p>
  </li>
</ul> -->

<p class="dialog-extra-info ng-hide " ng-show="partialClose || someAdditionsWerePaid">
<span class="ng-binding ">COMENTARIO: <?php echo $_GET['comentario'];  ?></span>
</p>


        
<h3><span>RESUMEN</span></h3>


<ul class="list edit items payment" style="max-height: 100%">

<li>
  <div class="item">
    <span class="item-label ng-binding ">Monto Inicial</span> 
    <span class="price ng-binding "></span>
    <span class="price ng-binding "><?php echo $_GET['montoInicial'];  ?></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="item-label ng-binding ">Ingresos</span> 
    <span class="price ng-binding "></span>
    <span class="price ng-binding "><?php echo $_GET['ingresos'];  ?></span>
  </div>
</li>

<li>
  <div class="item">
    <span class="count"></span> 
    <span class="item-label ng-binding ">Ventas Efectivo</span> 
    <span class="price ng-binding "><?php echo $_GET['ventasEfectivo'];  ?></span>
    <span class="price ng-binding "></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="count"></span> 
    <span class="item-label ng-binding ">Ventas Tarjeta</span> 
    <span class="price ng-binding "><?php echo $_GET['ventasTarjeta'];  ?></span>
    <span class="price ng-binding "></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="count"></span> 
    <span class="item-label ng-binding ">Propinas Efectivo</span> 
    <span class="price ng-binding "><?php echo $_GET['propinasEfectivo'];  ?></span>
    <span class="price ng-binding "></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="count"></span> 
    <span class="item-label ng-binding ">Propinas Tarjeta</span> 
    <span class="price ng-binding "><?php echo $_GET['propinasTarjeta'];  ?></span>
    <span class="price ng-binding "></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="count"></span> 
    <span class="item-label ng-binding ">Movimientos de Caja</span> 
    <span class="price ng-binding "><?php echo $_GET['movsCaja'];  ?></span>
    <span class="price ng-binding "></span>
  </div>
</li>

<li>
  <div class="item">
    <span class="item-label ng-binding">Egresos</span> 
    <span class="price ng-binding"></span>
    <span class="price ng-binding"><?php echo $_GET['egresos'];  ?></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="count"></span> 
    <span class="item-label ng-binding">Movimiento de Caja</span> 
    <span class="price ng-binding"><?php echo $_GET['movCaja'];  ?></span>
    <span class="price ng-binding"></span>
  </div>
</li>

<hr>

<li>
  <div class="item">
    <span class="item-label ng-binding">Estimado en Caja</span> 
    <span class="price ng-binding"></span>
    <span class="price ng-binding"><?php echo $_GET['estCaja'];  ?></span>
  </div>
</li>
<li>
  <div class="item">
    <span class="item-label ng-binding">Real en Caja</span> 
    <span class="price ng-binding"></span>
    <span class="price ng-binding"><?php echo $_GET['realCaja'];  ?></span>
  </div>
</li>

</ul>


</div>
</div>

<div class="dialog-flex" ng-show="totalRemaining">
  <div class="dialog-content">
    <div class="total">
      <strong class="ng-binding " style="float: left;">DIFERENCIA</strong> 
      <strong class="ng-binding "><?php echo $_GET['diferencia'];  ?></strong>
    </div>
  </div>
</div>


<div class="button-container end" style="text-align: left!important;padding: 2px 10px 2px!important;">
<!-- algo -->
</div>


<!-- 
<div class="dialog-title">
  <strong class="ng-binding">
  DOCUMENTO NO VALIDO COMO FACTURA
  </strong>
</div>
 -->
<!--<div class="dialog-title">
  <strong class="ng-binding" style="text-align: center;text-transform: initial;">
  Gracias por su Preferencia
  </strong>
</div>-->


</div>


<script language="LiveScript">
window.print();
// function imprimir(){
// if (parseInt(navigator.appVersion)>4)
//   window.print();
// }
// function checkAGE(){
//   if (!confirm("¿deseas imprimir la orden que elegiste?"))
//        history.go(-1);
//   else setTimeout('print()', 200);
//   return " "
// }
// document.writeln(checkAGE())
</script> 

</body>
</html>

<?php //mysql_free_result($datosdocumentos); ?>


