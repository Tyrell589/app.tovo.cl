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

$varDato_datoscarrito = "0";
if (isset($_GET["recordID"])) {
  $varDato_datoscarrito = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo=%s and ordenproducto.orp_eliminadoporusuario=0",GetSQLValueString($varDato_datoscarrito, "int"));
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datoscarrito['ord_codigo']."'  AND ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=1";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);
 

$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE  orden.ord_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentos =  sprintf("SELECT  * FROM documento WHERE documento.ord_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosdocumentos = mysql_query($query_datosdocumentos, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentos = mysql_fetch_assoc($datosdocumentos);
$totalRows_datosdocumentos = mysql_num_rows($datosdocumentos);
?>
<?php
//------    CONVERTIR NUMEROS A LETRAS         ---------------
//------    Máxima cifra soportada: 18 dígitos con 2 decimales
//------    999,999,999,999,999,999.99
// NOVECIENTOS NOVENTA Y NUEVE MIL NOVECIENTOS NOVENTA Y NUEVE BILLONES
// NOVECIENTOS NOVENTA Y NUEVE MIL NOVECIENTOS NOVENTA Y NUEVE MILLONES
// NOVECIENTOS NOVENTA Y NUEVE MIL NOVECIENTOS NOVENTA Y NUEVE PESOS 99/100 M.N.
//------    Creada por:                        ---------------
//------             ULTIMINIO RAMOS GALÁN     ---------------
//------            uramos@gmail.com           ---------------
//------    10 de junio de 2009. México, D.F.  ---------------
//------    PHP Version 4.3.1 o mayores (aunque podría funcionar en versiones anteriores, tendrías que probar)
function numtoletras($xcifra)
{
    $xarray = array(0 => "Cero",
        1 => "UN", "DOS", "TRES", "CUATRO", "CINCO", "SEIS", "SIETE", "OCHO", "NUEVE",
        "DIEZ", "ONCE", "DOCE", "TRECE", "CATORCE", "QUINCE", "DIECISEIS", "DIECISIETE", "DIECIOCHO", "DIECINUEVE",
        "VEINTI", 30 => "TREINTA", 40 => "CUARENTA", 50 => "CINCUENTA", 60 => "SESENTA", 70 => "SETENTA", 80 => "OCHENTA", 90 => "NOVENTA",
        100 => "CIENTO", 200 => "DOSCIENTOS", 300 => "TRESCIENTOS", 400 => "CUATROCIENTOS", 500 => "QUINIENTOS", 600 => "SEISCIENTOS", 700 => "SETECIENTOS", 800 => "OCHOCIENTOS", 900 => "NOVECIENTOS"
    );
//
    $xcifra = trim($xcifra);
    $xlength = strlen($xcifra);
    $xpos_punto = strpos($xcifra, ".");
    $xaux_int = $xcifra;
    $xdecimales = "00";
    if (!($xpos_punto === false)) {
        if ($xpos_punto == 0) {
            $xcifra = "0" . $xcifra;
            $xpos_punto = strpos($xcifra, ".");
        }
        $xaux_int = substr($xcifra, 0, $xpos_punto); // obtengo el entero de la cifra a covertir
        $xdecimales = substr($xcifra . "00", $xpos_punto + 1, 2); // obtengo los valores decimales
    }
 
    $XAUX = str_pad($xaux_int, 18, " ", STR_PAD_LEFT); // ajusto la longitud de la cifra, para que sea divisible por centenas de miles (grupos de 6)
    $xcadena = "";
    for ($xz = 0; $xz < 3; $xz++) {
        $xaux = substr($XAUX, $xz * 6, 6);
        $xi = 0;
        $xlimite = 6; // inicializo el contador de centenas xi y establezco el límite a 6 dígitos en la parte entera
        $xexit = true; // bandera para controlar el ciclo del While
        while ($xexit) {
            if ($xi == $xlimite) { // si ya llegó al límite máximo de enteros
                break; // termina el ciclo
            }
 
            $x3digitos = ($xlimite - $xi) * -1; // comienzo con los tres primeros digitos de la cifra, comenzando por la izquierda
            $xaux = substr($xaux, $x3digitos, abs($x3digitos)); // obtengo la centena (los tres dígitos)
            for ($xy = 1; $xy < 4; $xy++) { // ciclo para revisar centenas, decenas y unidades, en ese orden
                switch ($xy) {
                    case 1: // checa las centenas
                        if (substr($xaux, 0, 3) < 100) { // si el grupo de tres dígitos es menor a una centena ( < 99) no hace nada y pasa a revisar las decenas
                             
                        } else {
                            $key = (int) substr($xaux, 0, 3);
                            if (TRUE === array_key_exists($key, $xarray)){  // busco si la centena es número redondo (100, 200, 300, 400, etc..)
                                $xseek = $xarray[$key];
                                $xsub = subfijo($xaux); // devuelve el subfijo correspondiente (Millón, Millones, Mil o nada)
                                if (substr($xaux, 0, 3) == 100)
                                    $xcadena = " " . $xcadena . " CIEN " . $xsub;
                                else
                                    $xcadena = " " . $xcadena . " " . $xseek . " " . $xsub;
                                $xy = 3; // la centena fue redonda, entonces termino el ciclo del for y ya no reviso decenas ni unidades
                            }
                            else { // entra aquí si la centena no fue numero redondo (101, 253, 120, 980, etc.)
                                $key = (int) substr($xaux, 0, 1) * 100;
                                $xseek = $xarray[$key]; // toma el primer caracter de la centena y lo multiplica por cien y lo busca en el arreglo (para que busque 100,200,300, etc)
                                $xcadena = " " . $xcadena . " " . $xseek;
                            } // ENDIF ($xseek)
                        } // ENDIF (substr($xaux, 0, 3) < 100)
                        break;
                    case 2: // checa las decenas (con la misma lógica que las centenas)
                        if (substr($xaux, 1, 2) < 10) {
                             
                        } else {
                            $key = (int) substr($xaux, 1, 2);
                            if (TRUE === array_key_exists($key, $xarray)) {
                                $xseek = $xarray[$key];
                                $xsub = subfijo($xaux);
                                if (substr($xaux, 1, 2) == 20)
                                    $xcadena = " " . $xcadena . " VEINTE " . $xsub;
                                else
                                    $xcadena = " " . $xcadena . " " . $xseek . " " . $xsub;
                                $xy = 3;
                            }
                            else {
                                $key = (int) substr($xaux, 1, 1) * 10;
                                $xseek = $xarray[$key];
                                if (20 == substr($xaux, 1, 1) * 10)
                                    $xcadena = " " . $xcadena . " " . $xseek;
                                else
                                    $xcadena = " " . $xcadena . " " . $xseek . " Y ";
                            } // ENDIF ($xseek)
                        } // ENDIF (substr($xaux, 1, 2) < 10)
                        break;
                    case 3: // checa las unidades
                        if (substr($xaux, 2, 1) < 1) { // si la unidad es cero, ya no hace nada
                             
                        } else {
                            $key = (int) substr($xaux, 2, 1);
                            $xseek = $xarray[$key]; // obtengo directamente el valor de la unidad (del uno al nueve)
                            $xsub = subfijo($xaux);
                            $xcadena = " " . $xcadena . " " . $xseek . " " . $xsub;
                        } // ENDIF (substr($xaux, 2, 1) < 1)
                        break;
                } // END SWITCH
            } // END FOR
            $xi = $xi + 3;
        } // ENDDO
 
        if (substr(trim($xcadena), -5, 5) == "ILLON") // si la cadena obtenida termina en MILLON o BILLON, entonces le agrega al final la conjuncion DE
            $xcadena.= " DE";
 
        if (substr(trim($xcadena), -7, 7) == "ILLONES") // si la cadena obtenida en MILLONES o BILLONES, entoncea le agrega al final la conjuncion DE
            $xcadena.= " DE";
 
        // ----------- esta línea la puedes cambiar de acuerdo a tus necesidades o a tu país -------
        if (trim($xaux) != "") {
            switch ($xz) {
                case 0:
                    if (trim(substr($XAUX, $xz * 6, 6)) == "1")
                        $xcadena.= "UN BILLON ";
                    else
                        $xcadena.= " BILLONES ";
                    break;
                case 1:
                    if (trim(substr($XAUX, $xz * 6, 6)) == "1")
                        $xcadena.= "UN MILLON ";
                    else
                        $xcadena.= " MILLONES ";
                    break;
                case 2:
                    if ($xcifra < 1) {
                        $xcadena = "CERO $xdecimales/100";
                    }
                    if ($xcifra >= 1 && $xcifra < 2) {
                        $xcadena = "UN $xdecimales/100";
                    }
                    if ($xcifra >= 2) {
                        $xcadena.= " $xdecimales/100"; //
                    }
                    break;
            } // endswitch ($xz)
        } // ENDIF (trim($xaux) != "")
        // ------------------      en este caso, para México se usa esta leyenda     ----------------
        $xcadena = str_replace("VEINTI ", "VEINTI", $xcadena); // quito el espacio para el VEINTI, para que quede: VEINTICUATRO, VEINTIUN, VEINTIDOS, etc
        $xcadena = str_replace("  ", " ", $xcadena); // quito espacios dobles
        $xcadena = str_replace("UN UN", "UN", $xcadena); // quito la duplicidad
        $xcadena = str_replace("  ", " ", $xcadena); // quito espacios dobles
        $xcadena = str_replace("BILLON DE MILLONES", "BILLON DE", $xcadena); // corrigo la leyenda
        $xcadena = str_replace("BILLONES DE MILLONES", "BILLONES DE", $xcadena); // corrigo la leyenda
        $xcadena = str_replace("DE UN", "UN", $xcadena); // corrigo la leyenda
    } // ENDFOR ($xz)
    return trim($xcadena);
}
 
// END FUNCTION
 
function subfijo($xx)
{ // esta función regresa un subfijo para la cifra
    $xx = trim($xx);
    $xstrlen = strlen($xx);
    if ($xstrlen == 1 || $xstrlen == 2 || $xstrlen == 3)
        $xsub = "";
    //
    if ($xstrlen == 4 || $xstrlen == 5 || $xstrlen == 6)
        $xsub = "MIL";
    //
    return $xsub;
}
 
// END FUNCTION
?>
<html lang="es" style="
    font-size: 13px;
">
<head>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="css/extra.css" rel="stylesheet">
<link href="css/app.css" rel="stylesheet">
</head>
  <body>
<div class="dialog dialog-close-sale"  style="
    margin: 0 auto 0 auto; width: 420px;
">
<?php if ($totalRows_datosorden > 0) { // Show if recordset not empty ?>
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
$hoyd = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
  <?php
if (isset($row_obtenervariable['var_razon']) )
{
?>
<div class="dialog-title" style="padding: 0px 5px!important;"><strong class="ng-binding " style="
    text-align: center!important;"><?php echo $row_obtenervariable['var_razon']; ?></strong></div>
    <?php
}
?>
       <?php
if (isset($row_obtenervariable['var_nombre']) )
{
?>
<div class="dialog-title" style="padding: 0px 5px!important;"><strong class="ng-binding " style="
    text-align: center!important;"><?php echo $row_obtenervariable['var_nombre']; ?></strong></div>
    <?php
}
?>
       <?php
if (isset($row_obtenervariable['var_direccion']) )
{
?>
<div class="dialog-title" style="padding: 0px 5px!important;"><strong class="ng-binding " style="
    text-align: center!important;"><?php echo $row_obtenervariable['var_direccion']; ?></strong></div>
        <?php
}
?>
<?php
if (isset($row_obtenervariable['var_tributario']) )
{
?>
<div class="dialog-title" style="padding: 0px 5px!important;"><strong class="ng-binding " style="
    text-align: center!important;">RUC: <?php echo $row_obtenervariable['var_tributario']; ?></strong></div>
    <?php
}
?>
<div class="dialog-title"><strong class="ng-binding " style="
    margin-right: 0!important;
">Cuenta Mesa #<?php echo ObtenerNumeroMesa( $row_datosorden['mes_codigo']); ?><strong class="ng-binding " style="
    float: right!important;
    margin-right: 0!important;
">Atendido por: <?php echo ObtenerNombreUsuario( $row_datosorden['usu_codigo']); ?></strong></strong></div>
<div class="dialog-flex" ng-show="totalRemaining || someAdditionsWerePaid">
<div class="dialog-content">
<h3><span>Tipo de documento</span> </h3>
<ul class="list edit items payment"><!-- ngRepeat: payment in payments --><li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label"><?php 
	if ($row_datosdocumentos['doc_tipodocumento']==1 )
	echo "Factura"; 
	else 
	echo "Boleta"; ?></strong> <span class="symbol"><ert-currency-symbol class="ng-binding ">Fecha: <?php  echo $hoy; ?></ert-currency-symbol></span>  </div></li><!-- end ngRepeat: payment in payments --></ul>
<ul class="list edit items payment"><li ng-repeat="payment in payments" class="ng-scope "><p style="
    margin: 0;
" class="dialog-extra-info  " ng-show="partialClose || someAdditionsWerePaid"><span class="ng-binding " style="float: right;">Número: <?php echo str_pad($row_datosdocumentos['doc_numero']+1, 7, "0", STR_PAD_LEFT) ;  ?></span><span class="ng-binding ">Serie:  <?php echo str_pad(1, 3, "0", STR_PAD_LEFT) ;  ?></span> </p></li></ul>


<p class="dialog-extra-info ng-hide " ng-show="partialClose || someAdditionsWerePaid">
<span class="ng-binding ">Señor(es): <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerNombresClient($row_datosorden['cli_codigo']); }else {}?> <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerApellidoPaternoClient($row_datosorden['cli_codigo']);}else {} ?> <?php if (isset($row_datosorden['cli_codigo']) ) {  echo ObtenerApellidoMaternoClient($row_datosorden['cli_codigo']);}else {} ?></span> <span class="ng-binding " style="float: right;">DNI: <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerdniClient($row_datosorden['cli_codigo']);}else {} ?></span>
<span class="ng-binding ">Dirección: <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerDireccionClient($row_datosorden['cli_codigo']);}else {} ?></span>
<span class="ng-binding ">RUC: <?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerRUCClient($row_datosorden['cli_codigo']);}else {} ?></span>

</p>
<script type="text/javascript"> 
function cambiarprecio()
{
  var seleccion=document.getElementById('select1');

  document.getElementById('text3').value=seleccion.options[seleccion.selectedIndex].id;
   if (seleccion.value=="1"){
           divC = document.getElementById("nCuenta");
           divC.style.display = "";

           divT = document.getElementById("nTargeta");
           divT.style.display = "none";
           divIGV = document.getElementById("nIgv");
           divIGV.style.display = "";



      }else{

           divC = document.getElementById("nCuenta");
           divC.style.display="none";

           divT = document.getElementById("nTargeta");
           divT.style.display = "";
           divIGV = document.getElementById("nIgv");
           divIGV.style.display = "none";
           
      }
}


function imprimir(){
  if (parseInt(navigator.appVersion)>4)
    window.print();
}

</script>
<SCRIPT LANGUAGE="LiveScript">
function checkAGE()
{
  if (!confirm("¿deseas imprimir la orden que elegiste?"))
       history.go(-1);
  else setTimeout('print()', 200);
  return " "
}
document.writeln(checkAGE())
</SCRIPT> 


        
<h3><span>Adiciones</span></h3>
<ul class="list edit items stated additions" ng-class="{ clickable: partialClose }" style="    max-height:none!important;">

 <?php   $preciototal = 0.00;?>

  <?php  do { ?>
  <?php if ($row_datoscarrito > 0) { // Show if recordset not empty ?>
<li class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito['orp_cantidad']; ?></span> <strong class="item-label ng-binding "><?php  if ($row_datoscarrito['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito['beb_codigo']);}?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datoscarrito['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito['beb_codigo']), 2, ',', '.');}?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['pla_codigo']!="") {  $preciocarro =$row_datoscarrito['orp_precio'];} else  $preciocarro = $row_datoscarrito['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span></div></li>

 <?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito['orp_precio']; }?>
    <?php }
else{
?> 
<div class="dialog-content" ng-show="!totalRemaining &amp;&amp; !someAdditionsWerePaid"><p><em><!-- ngIf: isLocalSale() --><span ng-if="isLocalSale()" class="ng-scope ">La mesa no contiene adiciones.</span><!-- end ngIf: isLocalSale() --> <!-- ngIf: isTakeAwaySale() --></em></p></div>

        <?php }?>
    <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));?>
        <?php   $totalprop = (($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'])*$row_obtenervariable['var_propina_porc']/100);?>
    <?php   $IGVConstants = ($row_obtenervariable['var_igv']/100)+1;?>
    <?php   $Subtotal = ($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']+$totalprop)/$IGVConstants;?>
<?php   $IGV = ($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']+$totalprop)-$Subtotal;?>


<li class="bill-subtotal no-clickable ng-scope " ng-if="sale.discounts.length || !partialClose"  style="display:none;"><div class="item">
<span class="item-label">Subtotal</span><span class="price ng-binding "><span  id="nTargeta" style="display:none;"></span><span  id="nCuenta" style="display:none;"></span></span></div></li>
<li class="bill-subtotal  " ng-show="sale.discounts.length"><div class="item"><span class="item-label">Importe Total</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>
<!-- Empieza descuento -->
 <?php
if (isset($row_datosorden['ord_descuento']) )
{
?>
<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Descuento  <?php
if (isset($row_datosorden['ord_porcentaje']) )
{
?><?php echo number_format($row_datosorden['ord_porcentaje'], 2, ',', '.'); ?> %<?php
}

?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?>-<?php echo number_format($row_datosorden['ord_descuento'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>
<!-- termina descuento -->
<!-- Empieza costo envio -->
 <?php
if (isset($row_datosorden['ord_costoenvio']) )
{
?>
<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Costo de envío  </span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?> <?php echo number_format($row_datosorden['ord_costoenvio'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>
<!-- termina costo envio -->
<!-- Empieza propina -->
 <?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0)
{
?>

<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Propina sugerida   <?php echo $row_obtenervariable['var_propina_porc']; ?> %</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo $totalprop; ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>
<!-- termina propina -->

 <?php
if ($row_datosdocumentos['doc_tipodocumento']==1 )
{
?>
<li  id="nIgv"  class="bill-modifier no-clickable ng-scope " ng-repeat="discount in sale.discounts | filter: { canceled: &quot;!true&quot; }" ng-show="discount.percentage || !partialClose"><div class="item"><span class="item-label ng-binding ">IGV <?php echo $row_obtenervariable['var_igv']; ?> %</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($IGV, 2, ',', '.');?></span></div></li>
<li  id="nIgv2"  class="bill-modifier no-clickable ng-scope " ng-repeat="discount in sale.discounts | filter: { canceled: &quot;!true&quot; }" ng-show="discount.percentage || !partialClose"><div class="item"><span class="item-label ng-binding ">SubTotal con IGV</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($Subtotal, 2, ',', '.'); ?></span></div></li>
  <?php
}

?>
</ul></div>



</div><div class="dialog-flex" ng-show="totalRemaining"><div class="dialog-content"><div class="total"><span class="ng-binding ">Total a pagar:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0)
{
?><?php echo number_format($preciototal-$row_datosorden['ord_descuento']+$totalprop, 2, ',', '.'); ?><?php }
else{
?><?php echo number_format($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'], 2, ',', '.'); ?><?php }?></strong></div></div></div>
<div class="button-container end" style="text-align: left!important;padding: 2px 18px 2px!important;"><?php
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0)
{
?><?php echo numtoletras($preciototal-$row_datosorden['ord_descuento']+$totalprop); ?><?php }
else{
?><?php echo numtoletras($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']); ?><?php }?></div>
<div class="dialog-title"><strong class="ng-binding ">DOCUMENTO NO VALIDO COMO FACTURA</strong></div>
<div class="dialog-title"><strong class="ng-binding " style="text-align: center;text-transform: initial;">Gracias por su Preferencia</strong></div>
</div>


<script>
 
function suma(){
var sum1 = document.getElementById("sum1");
var sum2 = document.getElementById("sum2");

var div = document.getElementById("resultado");
resultado = parseInt(sum2.value) - parseInt(sum1.value);
div.innerHTML= resultado;
}

</script>
 <?php }
else{
?> 
<div class="stats-wrapper" ><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>No exite el ticket. Verifique nuevamente</em></p><!-- end ngIf: !showStats() --></div></div>

        <?php }?>
          </body>
<!-- InstanceEnd --></html>
<?php




mysql_free_result($datosdocumentos);
?>
