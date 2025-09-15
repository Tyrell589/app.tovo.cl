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

date_default_timezone_set("America/Lima");
                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)

$beb_codigo = $_GET['beb_codigo']; 
$ord_codigo = $_GET['ord_codigo']; 
$orp_cantidad = $_GET['orp_cantidad']; 
$orp_textodelete = $_POST['orp_textodelete']; 

$varDato_datosinfobebida = "0";
if (isset($_GET["beb_codigo"])) {
  $varDato_datosinfobebida = $_GET["beb_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosinfobebida = sprintf("SELECT * FROM bebida WHERE bebida.beb_codigo = '".$beb_codigo."'", GetSQLValueString($varDato_datosinfobebida, "int"));
$datosinfobebida = mysql_query($query_datosinfobebida, $conexion_restaurant) or die(mysql_error());
$row_datosinfobebida = mysql_fetch_assoc($datosinfobebida);
$totalRows_datosinfobebida = mysql_num_rows($datosinfobebida);

$varDato_datosinfobebidam = "0";
if (isset($_GET["beb_codigo"])) {
  $varDato_datosinfobebidam = $_GET["beb_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosinfobebidam = sprintf("SELECT * FROM movimientostock WHERE movimientostock.beb_codigo = '".$beb_codigo."' and movimientostock.ord_codigo='".$ord_codigo."'", GetSQLValueString($varDato_datosinfobebidam, "int"));
$datosinfobebidam = mysql_query($query_datosinfobebidam, $conexion_restaurant) or die(mysql_error());
$row_datosinfobebidam = mysql_fetch_assoc($datosinfobebidam);
$totalRows_datosinfobebidam = mysql_num_rows($datosinfobebidam);



if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "")) {

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_GET['beb_codigo']."' and ing_control=1 AND ing_stocktotal!='NULL'";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );



                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

 $id_pla = $_GET['beb_codigo'];
$bebstock = $_GET['orp_cantidad']; ;
$tipo = 0;
$fecha = $hoy;
$id_usuario = $_SESSION['MM_IdUsuario'];

$registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$id_pla' and ing_control=1 AND ing_stocktotal>=0");



if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$actual = $registro2['ing_stocktotal'];
$actuali = $anterior+(($bebstock*$cantidad/1));
$diferencia= ($bebstock*$cantidad/1)*1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo) VALUES ('$tipo','$anterior', '$actuali', '$diferencia', '$fecha', '$id_ingre', '$id_usuario')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal+ '".($bebstock*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");

}
}else{



    $deleteSQL5 = mysql_query("UPDATE bebida SET beb_stocktotal=beb_stocktotal  + '".$bebstock."' WHERE beb_codigo='".$id_pla."'");


$insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo, usu_codigo,ord_codigo,mos_control) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($row_datosinfobebida['beb_stocktotal'], "int"),
                       GetSQLValueString($row_datosinfobebida['beb_stocktotal']+$bebstock, "int"),
                       GetSQLValueString($bebstock*-1, "int"),
                       GetSQLValueString($hoy, "date"),
                       GetSQLValueString($beb_codigo, "int"),
                       GetSQLValueString($_SESSION['MM_IdUsuario'], "int"),
                       GetSQLValueString($ord_codigo, "int"),
                       GetSQLValueString($row_datosinfobebida['beb_control'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());
  
}


 
  }


if ((isset($_GET['recordID'])) && ($_GET['recordID'] != "")) {
  $deleteSQL = sprintf("UPDATE ordenproducto SET ordenproducto.orp_eliminadoporusuario=1,ordenproducto.orp_textodelete='".$orp_textodelete."'  WHERE orp_codigo=%s",
                       GetSQLValueString($_GET['recordID'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($deleteSQL, $conexion_restaurant) or die(mysql_error());

}

    $deleteGoTo = "generar-orden.php?recordID=".$_GET['mes_codigo']."";

  
  header(sprintf("Location: %s", $deleteGoTo));


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
Usted ha eliminado un plato
</body>
</html>