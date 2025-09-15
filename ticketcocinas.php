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

$ord_codigo = $_POST['ord_codigo'];

$varDato_datoscarrito = "0";
if (isset($ord_codigo)) {
  $varDato_datoscarrito = $ord_codigo;
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo=%s and ordenproducto.orp_eliminadoporusuario=0 and orp_impresion=0",GetSQLValueString($varDato_datoscarrito, "int"));
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datoscarrito['ord_codigo']."'  AND ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=1 and orp_impresion=0";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);
 

$varDato_datosorden = "0";
if (isset($ord_codigo)) {
  $varDato_datosorden = $ord_codigo;
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE  orden.ord_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);



//MOSTRAR TODOS LOS PRODUCTOS DE LA ORDEN PARA LA IMPRESION 28122020

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoST = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON plato.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY plato.coc_codigo,impresoras.imp_codigo, cocinas.coc_codigo
union 
         
SELECT   *
    FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo
            INNER JOIN cocinas 
            ON bebida.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY bebida.coc_codigo,impresoras.imp_codigo, cocinas.coc_codigo",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoST = mysql_query($query_datoscarritoST, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoST = mysql_fetch_assoc($datoscarritoST);
$totalRows_datoscarritoST = mysql_num_rows($datoscarritoST);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoSTpla = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON plato.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY plato.coc_codigo,impresoras.imp_codigo, cocinas.coc_codigo",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoSTpla = mysql_query($query_datoscarritoSTpla, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoSTpla = mysql_fetch_assoc($datoscarritoSTpla);
$totalRows_datoscarritoSTpla = mysql_num_rows($datoscarritoSTpla);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoSTbeb = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo
            INNER JOIN cocinas 
            ON bebida.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY bebida.coc_codigo,impresoras.imp_codigo, cocinas.coc_codigo",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoSTbeb = mysql_query($query_datoscarritoSTbeb, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoSTbeb = mysql_fetch_assoc($datoscarritoSTbeb);
$totalRows_datoscarritoSTbeb = mysql_num_rows($datoscarritoSTbeb);


 //TERMINAR MOSTRAR TODOS LOS PRODUCTOS DE LA ORDEN PARA LA IMPRESION 28122020


$varDato_datosorden = "0";
if (isset($ord_codigo)) {
  $varDato_datosorden =$ord_codigo;
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumentos =  sprintf("SELECT  * FROM documento WHERE documento.ord_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosdocumentos = mysql_query($query_datosdocumentos, $conexion_restaurant) or die(mysql_error());
$row_datosdocumentos = mysql_fetch_assoc($datosdocumentos);
$totalRows_datosdocumentos = mysql_num_rows($datosdocumentos);
?>
<?php


require __DIR__ . '/ticket/autoload.php'; //Nota: si renombraste la carpeta a algo diferente de "ticket" cambia el nombre en esta línea
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

/*
	Este ejemplo imprime un
	ticket de venta desde una impresora térmica
*/


/*
    Aquí, en lugar de "POS" (que es el nombre de mi impresora)
	escribe el nombre de la tuya. Recuerda que debes compartirla
	desde el panel de control
*/
/*
    OBTENGO EL NOMBRE DE LA IMPRESORA
*/	
$nom_impre=$row_datoscarritoST["imp_nombre"];
$nombre_impresora = $nom_impre; 


$connector = new WindowsPrintConnector($nombre_impresora);
$printer = new Printer($connector);
#Mando un numero de respuesta para saber que se conecto correctamente.
echo 1;
/*
	Vamos a imprimir un logotipo
	opcional. Recuerda que esto
	no funcionará en todas las
	impresoras

	Pequeña nota: Es recomendable que la imagen no sea
	transparente (aunque sea png hay que quitar el canal alfa)
	y que tenga una resolución baja. En mi caso
	la imagen que uso es de 250 x 250
*/

# Vamos a alinear al centro lo próximo que imprimamos
$printer->setJustification(Printer::JUSTIFY_CENTER);

/*
	Intentaremos cargar e imprimir
	el logo
	pongo xxx ya que no imprimiremos el logo. pero si se requiere se cambia xxx por la imagen guardada. recordar
	que el logo debe ser de 250x250 calidad baja
*/
try{
	$logo = EscposImage::load("imagenes/xxx.png", false);
    $printer->bitImage($logo);
}catch(Exception $e){/*No hacemos nada si hay error*/}

/*
	Ahora vamos a imprimir un encabezado con los datos del restaurante
*/

$printer->setJustification(Printer::JUSTIFY_LEFT);
$printer->text("Venta: # ".$row_datosorden['ord_codigo']."\n");
include('ini.php');

$originalDate = $row_datosorden['ord_fecha'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));
$printer->text("".$newDatev."\n");
$printer->text("Mesa: ".ObtenerNumeroMesa( $row_datosorden['mes_codigo'])."\n");
$printer->text("Personas: ".$row_datosorden['ord_personas']."\n");
$printer->text("Camar/Repar: ".ObtenerNombreUsuario( $row_datosorden['usu_codigo'])."\n");


?>
   <?php  do { ?>
    <?php if ($row_datoscarritoST > 0) { // Show if recordset not empty ?>
<?php
$printer->text("".$row_datoscarritoST['coc_nombre']."\n");
  ?>
              <?php }?>
    <?php } while ($row_datoscarritoST = mysql_fetch_assoc($datoscarritoST));?>
<?php
$printer->text("--------------------------------" . "\n");
/*
	Ahora vamos a imprimir los
	productos
*/
	/*Alinear a la izquierda para la cantidad y el nombre*/

 $preciototal = 0.00;
 $preciocarro = 0;?>
   <?php  do { ?>
    <?php if ($row_datoscarrito > 0) { // Show if recordset not empty ?>
<?php
	$printer->setJustification(Printer::JUSTIFY_LEFT);
  ?>
  <?php

$printer->setTextSize(2, 2);
$printer->setFont(Printer::FONT_B);
$printer->feed();
  ?>
<?php 
 if ($row_datoscarrito['pla_codigo']!="") { 
$printer->text("".$row_datoscarrito['orp_cantidad']." ".ObtenerNombreProducto($row_datoscarrito['pla_codigo'])." ".$row_datoscarrito['orp_descripcion']."\n");
} else { 
$printer->text("".$row_datoscarrito['orp_cantidad']." ".ObtenerNombreBebida($row_datoscarrito['beb_codigo'])." ".$row_datoscarrito['orp_descripcion']."\n");
}?>

<?php  if  ($row_datoscarrito['pla_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito['orp_precio'];} else{$preciototal =  $preciototal +  $row_datoscarrito['orp_precio']; }?>
    <?php }
else{
?> 

<?php


	$printer->setJustification(Printer::JUSTIFY_LEFT);
    $printer->text("La mesa no contiene adiciones.\n");?>
        <?php }?>
    <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));?>


 <?php 



/*
	Podemos poner también un pie de página
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->text(""."\n");




/*Alimentamos el papel 3 veces*/
$printer->feed(3);

/*
	Cortamos el papel. Si nuestra impresora
	no tiene soporte para ello, no generará
	ningún error
*/
$printer->cut();

/*
	Por medio de la impresora mandamos un pulso.
	Esto es útil cuando la tenemos conectada
	por ejemplo a un cajón
*/
$printer->pulse();

/*
	Para imprimir realmente, tenemos que "cerrar"
	la conexión con la impresora. Recuerda incluir esto al final de todos los archivos
*/
$printer->close();

?>
