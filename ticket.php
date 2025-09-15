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

$printer->text("\n"."".$row_obtenervariable['var_razon']."" . "\n");
$printer->text("".$row_obtenervariable['var_nombre']."" . "\n");
$printer->text("".$row_obtenervariable['var_direccion']."" . "\n");
$printer->text("".$row_obtenervariable['var_telefono']."" . "\n");
#incluimos el ini para detectar automaticamente la zona horaria 
include('ini.php');

$printer->text(date("d/m/Y H:i:s") . "\n");
$printer->text("--------------------------------" . "\n");
$printer->setJustification(Printer::JUSTIFY_LEFT);
$printer->text("Mesa: ".ObtenerNumeroMesa( $row_datosorden['mes_codigo'])."\n");
$printer->text("Personas: ".$row_datosorden['ord_personas']."\n");
$printer->text("ID: #".$row_datosorden['ord_codigo']."\n");
$printer->text("Camar/Repar: ".ObtenerNombreUsuario( $row_datosorden['usu_codigo'])."\n");
$originalDate = $row_datosorden['ord_fecha'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));
$printer->text("Fecha/Hora: ".$newDatev."\n");
$printer->text("--------------------------------" . "\n");
$printer->setJustification(Printer::JUSTIFY_LEFT);
$printer->text("CANT  DESCRIPCION    P.U   IMP.\n");
$printer->text("--------------------------------"."\n");
?>
<?php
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
 if ($row_datoscarrito['pla_codigo']!="") { 
$printer->text("".$row_datoscarrito['orp_cantidad']." ".ObtenerNombreProducto($row_datoscarrito['pla_codigo'])." ".$row_datoscarrito['orp_descripcion']."\n");
} else { 
$printer->text("".$row_datoscarrito['orp_cantidad']." ".ObtenerNombreBebida($row_datoscarrito['beb_codigo'])." ".$row_datoscarrito['orp_descripcion']."\n");
}?>

<?php
	$printer->setJustification(Printer::JUSTIFY_RIGHT);
  ?>
<?php if  ($row_datoscarrito['pla_codigo']!="") {  $printer->text("".$row_obtenervariable['var_moneda']."".number_format(ObtenerNombrePrecio ($row_datoscarrito['pla_codigo']), 2, ',', '.')."  ");  } else{ $printer->text("".$row_obtenervariable['var_moneda']."".number_format(ObtenerNombrePrecioBebida ($row_datoscarrito['beb_codigo']), 2, ',', '.')."  ");}?>
<?php if  ($row_datoscarrito['pla_codigo']!="") {  $preciocarro =$row_datoscarrito['orp_precio'];} else  $preciocarro = $row_datoscarrito['orp_precio'];?>
<?php 
/*IMPRIMIMOS EL MONTO TOTAL DEL PRODUCTO*/
$printer->text( "".$row_obtenervariable['var_moneda']."".number_format($preciocarro, 2, ',', '.')."\n"); ?>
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
	VALIDA LOS DESCUENTOS SI EXISTEN
*/

 $totalprop = (($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'])*$row_obtenervariable['var_propina_porc']/100);?>
    <?php   $IGVConstants = ($row_obtenervariable['var_igv']/100)+1;?>
    <?php   $Subtotal = ($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']+$totalprop)/$IGVConstants;?>
<?php   $IGV = ($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio']+$totalprop)-$Subtotal;?>


 <?php 
/*
	Terminamos de imprimir
	los productos, ahora va el total, subtotal, decuentos, propinas
*/
$printer->text("--------------------------------"."\n");
$printer->setJustification(Printer::JUSTIFY_RIGHT);;
$printer->text( "SUBTOTAL: ".$row_obtenervariable['var_moneda']."".number_format($preciototal, 2, ',', '.')."\n");
?>

 <?php
 /* Empieza descuento */
if (isset($row_datosorden['ord_descuento']) )
{
?>
 <?php
if (isset($row_datosorden['ord_porcentaje']) )
{
?><?php $printer->text( "DESCUENTO ".$row_datosorden['ord_porcentaje']."%: -");  ?><?php
}

?><?php $printer->text( "".$row_obtenervariable['var_moneda']."".number_format($row_datosorden['ord_descuento'], 2, ',', '.')."\n");  ?>

  <?php
}
 /* Termina descuento */
?>
 <?php
  /* Empieza costo envio  */
if (isset($row_datosorden['ord_costoenvio']) )
{
?>
<?php $printer->text( "COSTO ENVIO: ");  ?><?php $printer->text( "".$row_obtenervariable['var_moneda']."".number_format($row_datosorden['ord_costoenvio'], 2, ',', '.')."\n");  ?>
  <?php
}
 /* Termina costo envio  */
?>
 <?php
  /* Empieza propina */
if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0)
{
?>
<?php $printer->text( "PROPINA SUGERIDA ".$row_obtenervariable['var_propina_porc']."%: ");  ?><?php $printer->text( "".$row_obtenervariable['var_moneda']."".number_format($totalprop, 2, ',', '.')."\n");  ?>

  <?php
}
 /* Termina propina  */
?>
<?php
 /*$printer->text("IVA: $16.00\n"); */

if ($row_obtenervariable['var_propina']==1 && $row_datosorden['ord_delivery']==0)
{
?><?php $printer->text("****TOTAL A PAGAR: ".$row_obtenervariable['var_moneda']."".number_format($preciototal-$row_datosorden['ord_descuento']+$totalprop, 2, ',', '.')."\n"); ?><?php }
else{
?><?php $printer->text("****TOTAL A PAGAR: ".$row_obtenervariable['var_moneda']."".number_format($preciototal-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'], 2, ',', '.')."\n"); ?><?php }?>

 <?php 



/*
	Podemos poner también un pie de página
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->text(""."\n");
$printer->text("DOCUMENTO NO VALIDO COMO FACTURA\n");
$printer->text(""."\n");
$printer->text("***Gracias por su compra***\n");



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