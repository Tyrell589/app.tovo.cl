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


                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
 

$ord_textrechazo = isset($_POST['ord_textrechazo']) ? $_POST['ord_textrechazo'] : '';







if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "")) {

  $deleteSQL = sprintf("UPDATE orden SET   ord_estado=1,ord_fechacierre='".$hoy."', ord_estadomostrador=4,ord_textrechazo='".$ord_textrechazo."', flg_del=0 WHERE ord_mostrador=1 and ord_mostradormenuonline=1 and ord_codigo=%s",
                       GetSQLValueString($_GET['recordID'], "int"));

     $deleteSQL5 = mysql_query("UPDATE ordenproducto SET ordenproducto.orp_eliminadoporusuario=1 WHERE ordenproducto.ord_codigo='".$_GET['recordID']."'");


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden  = "SELECT * FROM orden  WHERE ord_codigo='".$_GET['recordID']."'";
$datosorden  = mysql_query($query_datosorden , $conexion_restaurant) or die(mysql_error());
$row_datosorden  = mysql_fetch_assoc($datosorden);
$totalRows_datosorden  = mysql_num_rows($datosorden );

  //VALIDAR SI EL CARRITO TIENE CUPONES ACTIVOS APLICADOS
//    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
// $query_datoscupon = "SELECT * FROM cupon INNER JOIN ordenproductomenu ON cupon.cup_codigo=ordenproductomenu.cup_codigo where ordenproductomenu.ord_codigo='".$_GET['recordID']."'";
// $datoscupon = mysql_query($query_datoscupon, $conexion_restaurant) or die(mysql_error());
// $row_datoscupon = mysql_fetch_assoc($datoscupon);
// $totalRows_datoscupon = mysql_num_rows($datoscupon);
  //VALIDAR SI EXISTEN CUPONES


 $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=0 WHERE mes_codigo='".$row_datosorden['mes_codigo']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());

  $usuario_nombre = mysql_real_escape_string(ObtenerCorreoCliente($row_datosorden['cli_codigo'])); 
            $usuario_nombre = trim($usuario_nombre); 
              $sql = mysql_query("SELECT * FROM cliente WHERE  cli_codigo='".$row_datosorden['cli_codigo']."'");  
              // and cli_estado=0 and flg_del=0 QUITO ESTA RESTRICCION
               $sqli = mysql_query("SELECT * FROM variable"); 
                $rows = mysql_fetch_assoc($sqli); 
      $sqlis = mysql_query("SELECT * FROM orden where ord_codigo='".$_GET['recordID']."' "); 
                $rowsorden = mysql_fetch_assoc($sqlis); 

     $sqliscupon = mysql_query("SELECT * FROM cupon INNER JOIN ordenproductomenu ON cupon.cup_codigo=ordenproductomenu.cup_codigo where ordenproductomenu.ord_codigo='".$_GET['recordID']."'"); 
                $rowsordencupon = mysql_fetch_assoc($sqliscupon);    
                $totalCupones = mysql_num_rows($sqliscupon); // ← AQUÍ tienes el total        

            if(mysql_num_rows($sql)) { 
                $row = mysql_fetch_assoc($sql); 
                // $num_caracteres = "10"; // asignamos el número de caracteres que va a tener la nueva contraseña 
                // $nueva_clave = substr(md5(rand()),0,$num_caracteres); // generamos una nueva contraseña de forma aleatoria 
                // $usuario_nombre = $row['usu_email']; 
                // $usuario_clave = $nueva_clave; // la nueva contraseña que se enviará por correo al usuario 
                // $usuario_clave2 = $usuario_clave; // encriptamos la nueva contraseña para guardarla en la BD 

                $usuario_email = $row['cli_email']; 
                // actualizamos los datos (contraseña) del usuario que solicitó su contraseña 
                // mysql_query("UPDATE usuario SET usu_contrasena='".$usuario_clave2."' WHERE usu_email='".$usuario_nombre."'"); 
      
$originalDate = $rowsorden['ord_fecha'];
$newDatev = date("d/m/Y H:i", strtotime($originalDate));


 

// Enviamos  email al aliado el nuevo el mensaje 
    $emailusuario=$row['cli_email'] . ', '; // atención a la coma
               // Asunto
    $asunto = utf8_decode('Pedido Cancelado');

               // Cuerpo o mensaje
    $mensaje = utf8_decode('
<!DOCTYPE html>

<html>

<head>

<meta charset="utf-8">

<meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">

<link href="https://fonts.googleapis.com/css?family=Barlow:100,200,300,
400,500,600,700,800,900;display=swap" rel="stylesheet">

<style>

  @media screen and (max-width: 600px) {

    h1, h2 { font-size: 39px !important; }

  }

</style>

</head>

<body style="font-family: Barlow, Roboto, sans-serif;
 font-size: 16px; margin: 0; overflow-x: hidden; padding: 0;">

<div style="border: 1px solid #EDECED; margin: 50px auto; max-width: 650px; padding: 0; width: 100%;">

<main>

<header style="background: #ef464d; text-align: center;">

<h1 style="color: #FFF; font-weight: 500; margin: 0; padding: 20px;">

'.((($rows['var_nombreonline']!='')?(''.$rows['var_nombreonline'].''):(''.$rows['var_nombre'].''))).'

</h1>

</header>

<div style="padding: 10px;">

<div style="background: #fff; margin: 0; padding: 40px 38px; text-align:
center;">

<h2 style="color: #ef464d; font-size: 50px; font-weight: bold; line-height: 1; margin: 5px 0; padding: 0;">

Pedido cancelado

</h2>

</div>

<div style="text-align: left; max-width: 500px; margin: 0 auto;">

<p style="margin-top: 0;">

Hola

<strong>'.$row['cli_nombre'].'</strong>,

</p>

<p style="margin-top: 0;">

Lo sentimos, pero tu pedido ha sido cancelado.

Para más información puedes

llamar al <strong>'.$rows['var_telefonodel'].'</strong>

o

escribir a <strong>'.$rows['var_correodel'].'</strong>

</p>

'.((($_POST['ord_textrechazo']!='')?('<p style="margin-top: 0;"><strong>Motivo: </strong>'.$ord_textrechazo.'</p>'):(''))).'



</div>

<div class="order" style="margin: 30px auto; max-width: 300px; padding:
 0; text-align: left;">

<div class="data">

<p style="margin: 12px 0; padding: 0;">

<strong>Local: </strong>

'.((($rows['var_nombreonline']!='')?(''.$rows['var_nombreonline'].''):(''.$rows['var_nombre'].''))).'

</p>

<p style="margin: 12px 0; padding: 0;">

<strong>Fecha:</strong>

'.$newDatev.' hs

</p>

<p style="margin: 12px 0; padding: 0;">

<strong>Pedido: </strong>

'.$rowsorden['ord_codigo'].'

</p>

<p style="margin: 12px 0; padding: 0;">

<strong>Tipo:</strong>

retiro en el local

</p>

<p style="margin: 12px 0; padding: 0;">

<strong>Dirección: </strong>

'.$row['cli_direccion'].' '.$row['cli_numero'].' '.$row['cli_piso'].' '.$row['cli_barrio'].'

</p>

</div>

<ul style="list-style: none; margin: 40px 0; padding: 0;">');


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenj  = "SELECT * FROM ordenproductomenu where ord_codigo='".$_GET['recordID']."' ";
$datosordenj  = mysql_query($query_datosordenj , $conexion_restaurant) or die(mysql_error());
$row_datosordenj  = mysql_fetch_assoc($datosordenj);
$totalRows_datosordenj  = mysql_num_rows($datosordenj );



if($row_datosordenj) { do {


$mensaje .= utf8_decode('
<li style="display: flex; margin: 5px 0; padding: 0;">

<div class="product" style="margin: 0; padding: 0; text-align: left; width: 70%;">

<span>('.$row_datosordenj['opm_cantidad'].')</span>

<span>'.((($row_datosordenj['pla_codigo']!="" && $row_datosordenj['beb_codigo']=="")?(''.ObtenerNombreProducto($row_datosordenj['pla_codigo']).''):(''))).''.((($row_datosordenj['beb_codigo']!="" && $row_datosordenj['pla_codigo']=="")?(''.ObtenerNombreBebida($row_datosordenj['beb_codigo']).''):(''))).'</span>


</div>

<div class="price" style="margin: 0; padding: 0; text-align: right; width: 29%;">

<span>'.$rows['var_moneda'].' '.number_format($row_datosordenj['opm_precio'], 2, ',', '.').'</span>

</div>

</li>');
} while($row_datosordenj = mysql_fetch_assoc($datosordenj)); }



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenjsuma  = "SELECT  sum(ordenproductomenu.opm_precio) as suma FROM ordenproductomenu  where  ordenproductomenu.ord_codigo='".$_GET['recordID']."'";
$datosordenjsuma  = mysql_query($query_datosordenjsuma , $conexion_restaurant) or die(mysql_error());
$row_datosordenjsuma  = mysql_fetch_assoc($datosordenjsuma);
$totalRows_datosordenjsuma  = mysql_num_rows($datosordenjsuma );

$preciototal = $row_datosordenjsuma['suma'];
$descuentoTotal = 0;

if (isset($rowsordencupon['cup_codigo'])) {
  $descuentoTotal = ($rowsordencupon['cup_tipodescuento'] == 0)
    ? $rowsordencupon['cup_valor']
    : ($preciototal * $rowsordencupon['cup_valor'] / 100);
}
$totalsuma=$row_datosordenjsuma['suma']+$rowsorden['ord_costoenvio']  - $descuentoTotal;


$mensaje .= utf8_decode('

'. (
  (isset($rowsordencupon['cup_codigo']) && $totalCupones > 0) ?
  ('<li style="display: flex; margin: 5px 0; padding: 0;">
    <div class="product" style="margin: 0; padding: 0; text-align: left; width: 70%;color: #d32f2f;">
      <span>Descuento</span>
    </div>
    <div class="price" style="margin: 0; padding: 0; text-align: right; width: 29%; color: #d32f2f;">
      <span>' . $rows['var_moneda'] . ' -' . number_format(
        ($rowsordencupon['cup_tipodescuento'] == 0
          ? $rowsordencupon['cup_valor']
          : ($preciototal * $rowsordencupon['cup_valor'] / 100)
        ),
        2, ',', '.'
      ) . '</span>
    </div>
  </li>')
  : ''
)
.'



'.(((isset($rowsorden['ord_costoenvio']))?('<li style="display: flex; margin: 5px 0; padding: 0;">

<div class="product" style="margin: 0; padding: 0; text-align: left; width: 70%;"><span>

Costo de Envío

</span>

</div>

<div class="price" style="margin: 0; padding: 0; text-align: right; width: 29%;">

<span>'.$rows['var_moneda'].' '.number_format($rowsorden['ord_costoenvio'], 2, ',', '.').'</span>

</div>

</li>'):(''))).'


<hr style="border:solid .3px #d1d1d1;border-radius:5px;margin:10px 0;padding:0">

<li class="total" style="display: flex; margin: 5px 0; padding: 0;">

<span class="product" style="margin: 0; padding: 0; text-align: left; width: 70%;">

Total

</span>

<span class="price" style="font-weight: 700; margin: 0; padding: 0; text-align: right; width: 29%;">');



$mensaje .= utf8_decode('

'.$rows['var_moneda'].' '.number_format($totalsuma, 2, ',', '.').'');

$mensaje .= utf8_decode('</span>

</li>

</ul>

</div>

</div>

</main>

</div>

</body>

</html>');
           // Cabecera que especifica que es un HMTL
$cabeceras  = 'MIME-Version: 1.0' . "\r\n";
$cabeceras .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
 
// Cabeceras adicionales
$cabeceras .= 'From: '.((($rows['var_nombreonline']!='')?(''.$rows['var_nombreonline'].''):(''.$rows['var_nombre'].''))).' <no-reply@'.$rows['var_dominio'].'.'.$rows['var_com'].'>' . "\r\n";
$cabeceras .= 'Bcc: '.((($rows['var_nombreonline']!='')?(''.$rows['var_nombreonline'].''):(''.$rows['var_nombre'].''))).' <'.$rows['var_correorechazo'].'>' . "\r\n";
 
// enviamos el correo!
 $enviar_email = mail($emailusuario, $asunto,$mensaje, $cabeceras);



}




  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($deleteSQL, $conexion_restaurant) or die(mysql_error());




}

    $deleteGoTo = "mostrador.php";

  
  header(sprintf("Location: %s", $deleteGoTo));

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
<?php echo ObtenerCorreoCliente($row_datosorden['cli_codigo']); ?>
</body>
</html>