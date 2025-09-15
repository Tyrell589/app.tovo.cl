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

$varDato_datosinfobebida = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosinfobebida = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosinfobebida = sprintf("SELECT * FROM bebida WHERE bebida.beb_codigo = %s and beb_estado=1", GetSQLValueString($varDato_datosinfobebida, "int"));
$datosinfobebida = mysql_query($query_datosinfobebida, $conexion_restaurant) or die(mysql_error());
$row_datosinfobebida = mysql_fetch_assoc($datosinfobebida);
$totalRows_datosinfobebida = mysql_num_rows($datosinfobebida);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorr   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_GET["recordID"]."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenorr  = mysql_query($query_datosingredientesproductomenorr , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorr  = mysql_fetch_assoc($datosingredientesproductomenorr );
$totalRows_datosingredientesproductomenorr  = mysql_num_rows($datosingredientesproductomenorr );


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenore   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_GET["recordID"]."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenore  = mysql_query($query_datosingredientesproductomenore , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenore  = mysql_fetch_assoc($datosingredientesproductomenore );
$totalRows_datosingredientesproductomenore  = mysql_num_rows($datosingredientesproductomenore );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenoringrer   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_GET["recordID"]."' and ing_control=1 AND ing_stocktotal!='NULL' ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenoringrer = mysql_query($query_datosingredientesproductomenoringrer , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenoringrer = mysql_fetch_assoc($datosingredientesproductomenoringrer );
$totalRows_datosingredientesproductomenoringrer = mysql_num_rows($datosingredientesproductomenoringrer );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_GET["recordID"]."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenor2  = mysql_query($query_datosingredientesproductomenor2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor2  = mysql_fetch_assoc($datosingredientesproductomenor2 );
$totalRows_datosingredientesproductomenor2  = mysql_num_rows($datosingredientesproductomenor2 );


$variable=intval(@($row_datosingredientesproductomenorr['ing_stocktotal']/$row_datosingredientesproductomenorr['ipr_cantidad']));


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {

//VALIDA SI EL USUARIO INGRESADO TIENE PIN
$varDato_datosordenqry = "0";
$varDato_datosordenpin = "0";
if (isset($_POST['usu_codigo'])) {
 $varDato_datosordenqry = $_POST['usu_codigo'];
}
if (isset($_POST['usu_pin'])) {
  $varDato_datosordenpin = $_POST['usu_pin'];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenqry = sprintf("SELECT * FROM usuario WHERE usuario.usu_estado=1 and usuario.usu_codigo!='".$_SESSION['MM_IdUsuario']."'  AND usuario.usu_codigo= %s",GetSQLValueString($varDato_datosordenqry, "int"));
$datosordenqry = mysql_query($query_datosordenqry, $conexion_restaurant) or die(mysql_error());
$row_datosordenqry = mysql_fetch_assoc($datosordenqry);
$totalRows_datosordenqry = mysql_num_rows($datosordenqry);
  if(  $row_datosordenqry["usu_pin"]!=$_POST['usu_pin'] ) {

 
  echo "<link href='css/app.css' rel='stylesheet'><link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='confirm ng-isolate-scope '><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>PIN de Autorización</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Usuario no autorizado</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href=''>Aceptar</a></div></form></div></div></ert-alert-dialog>";



}
elseif(  $row_datosordenqry["usu_pin"]==$_POST['usu_pin'] ) {
{




  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosbebiditas   = "SELECT * FROM bebida WHERE beb_codigo='".$_POST['beb_codigo']."' and beb_estado=1";
$datosbebiditas  = mysql_query($query_datosbebiditas , $conexion_restaurant) or die(mysql_error());
$row_datosbebiditas  = mysql_fetch_assoc($datosbebiditas );
$totalRows_datosbebiditas  = mysql_num_rows($datosbebiditas );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_POST['beb_codigo']."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );




  if($row_datosbebiditas['beb_stocktotal']>=$_POST['orp_cantidad'] or  $_POST['beb_vender']==1 or $row_datosingredientesproductomenor2['ing_stocktotal']>0 && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$_POST['orp_cantidad'] or $totalRows_datosingredientesproductomenor2<=0  && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$_POST['orp_cantidad']) {


  $insertSQL = sprintf("INSERT INTO ordenproducto (usu_codigo, ord_codigo, pla_codigo, beb_codigo, orp_cantidad, orp_precio, orp_descripcion, orp_estado,orp_fechaagregado,mes_codigo) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"),
                       GetSQLValueString($_POST['beb_codigo'], "int"),
                       GetSQLValueString($_POST['orp_cantidad'], "int"),
                       GetSQLValueString($_POST['orp_precio'], "double"),
                       GetSQLValueString($_POST['orp_descripcion'], "text"),
                       GetSQLValueString($_POST['orp_estado'], "int"),
                       GetSQLValueString($_POST['orp_fechaagregado'], "date"),
                       GetSQLValueString($_POST['mes_codigo'], "int"));
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

    $insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo, usu_codigo, ord_codigo,mos_control) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['mos_tipo'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior'], "int"),
                       GetSQLValueString($_POST['mos_stockactual']-$_POST['orp_cantidad'], "int"),
                       GetSQLValueString(-$_POST['orp_cantidad'], "int"),
                       GetSQLValueString($_POST['mos_fecha'], "date"),
                       GetSQLValueString($_POST['beb_codigo'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"),
                       GetSQLValueString($_POST['mos_control'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());





  $sqlii=mysql_query("UPDATE bebida SET beb_stocktotal= beb_stocktotal- '".$_POST['orp_cantidad']."'  WHERE beb_codigo='".$_POST['beb_codigo']."' and beb_control=1");

 $id_pla = $_POST['beb_codigo'];
$plastock = $_POST['orp_cantidad'];
$tipo = $_POST['mos_tipoi'];
$fecha = $_POST['mos_fecha'];
$id_usuario = $_POST['usu_codigo'];

$registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$id_pla' and ing_control=1 AND ing_stocktotal!='NULL'");


if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$actual = $registro2['ing_stocktotal'];
$actuali = $anterior-($anterior+(($plastock*$cantidad/1)-$actual));
$diferencia= ($plastock*$cantidad/1)*-1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo) VALUES ('$tipo','$anterior', '$actuali', '$diferencia', '$fecha', '$id_ingre', '$id_usuario')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal- '".($plastock*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");
}
}else{
 
}  
  $insertGoTo = "generar-orden.php?recordID=".$_GET['mes_codigo']."";
  
  
  header(sprintf("Location: %s", $insertGoTo));
}
else
{



   echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form' action='javascript: return false' class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Sin disponibilidad suficiente.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><p ng-message='product_not_available' class='ng-scope '></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat='error in errors.product_not_available' class='ng-binding  ng-scope '><strong class='ng-binding '>".ObtenerNombreProducto($_POST['beb_codigo']).": </strong>".intval(@($row_datosingredientesproductomenore['ing_stocktotal']/$row_datosingredientesproductomenore['ipr_cantidad']))." unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><button class='button button-action ng-isolate-scope ' data-dismiss='modal' aria-hidden='true' id='desaparecer' style='margin: 13px;'>Aceptar</button></div></form></div></div></ert-alert-dialog>";
}

}

    }    

    }  
//VALIDA SI EL USUARIO INGRESADO TIENE PIN

 $insertGoTo = "generar-orden.php?recordID=".$_GET['mes_codigo']."";



$varDato_datosmesas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = "SELECT * FROM mesa ORDER BY mesa.mes_numero ASC";
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestado = "SELECT * FROM mesa WHERE mesa.mes_estado =0";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriaplato = "SELECT * FROM categoriaplato ORDER BY categoriaplato.cat_nombre";
$datoscategoriaplato = mysql_query($query_datoscategoriaplato, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaplato = mysql_fetch_assoc($datoscategoriaplato);
$totalRows_datoscategoriaplato = mysql_num_rows($datoscategoriaplato);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriabebidas = "SELECT * FROM categoriabebida ORDER BY categoriabebida.cbe_nombre ASC";
$datoscategoriabebidas = mysql_query($query_datoscategoriabebidas, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriabebidas = mysql_fetch_assoc($datoscategoriabebidas);
$totalRows_datoscategoriabebidas = mysql_num_rows($datoscategoriabebidas);

$varCategoria_datosplatos = "0";
if (isset($_GET["cat"])) {
  $varCategoria_datosplatos = $_GET["cat"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos = sprintf("SELECT * FROM plato WHERE plato.cat_codigo = %s", GetSQLValueString($varCategoria_datosplatos, "int"));
$datosplatos = mysql_query($query_datosplatos, $conexion_restaurant) or die(mysql_error());
$row_datosplatos = mysql_fetch_assoc($datosplatos);
$totalRows_datosplatos = mysql_num_rows($datosplatos);

$varCategoria_datosbebidas = "0";
if (isset($_GET["cat"])) {
  $varCategoria_datosbebidas = $_GET["cat"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosbebidas = sprintf("SELECT * FROM bebida WHERE bebida.beb_estado=1 and bebida.cbe_codigo= %s", GetSQLValueString($varCategoria_datosbebidas, "int"));
$datosbebidas = mysql_query($query_datosbebidas, $conexion_restaurant) or die(mysql_error());
$row_datosbebidas = mysql_fetch_assoc($datosbebidas);
$totalRows_datosbebidas = mysql_num_rows($datosbebidas);

$varDato_datosinfoplato = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosinfoplato = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosinfoplato = sprintf("SELECT * FROM plato WHERE plato.pla_codigo = %s", GetSQLValueString($varDato_datosinfoplato, "int"));
$datosinfoplato = mysql_query($query_datosinfoplato, $conexion_restaurant) or die(mysql_error());
$row_datosinfoplato = mysql_fetch_assoc($datosinfoplato);
$totalRows_datosinfoplato = mysql_num_rows($datosinfoplato);

$varUsuario_datosordenuser = "0";
if (isset($_SESSION["MM_IdUsuario"])) {
  $varUsuario_datosordenuser = $_SESSION["MM_IdUsuario"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenuser = sprintf("SELECT * FROM orden WHERE orden.usu_codigo = %s  AND orden.ord_estado = 0 ORDER BY ord_codigo desc", GetSQLValueString($varUsuario_datosordenuser, "int"));
$datosordenuser = mysql_query($query_datosordenuser, $conexion_restaurant) or die(mysql_error());
$row_datosordenuser = mysql_fetch_assoc($datosordenuser);
$totalRows_datosordenuser = mysql_num_rows($datosordenuser);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosverifica = "SELECT ord_codigo, ord_estado,usu_codigo FROM orden WHERE orden.ord_codigo= '".$_GET['ord_codigo']."' and ord_estado!=1";
$datosverifica = mysql_query($query_datosverifica, $conexion_restaurant) or die(mysql_error());
$row_datosverifica = mysql_fetch_assoc($datosverifica);
$totalRows_datosverifica = mysql_num_rows($datosverifica);
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosverificamesa = "SELECT mes_codigo, mes_estado FROM mesa WHERE mesa.mes_codigo= '".$_GET['mes_codigo']."' and mes_estado!=1";
$datosverificamesa = mysql_query($query_datosverificamesa, $conexion_restaurant) or die(mysql_error());
$row_datosverificamesa = mysql_fetch_assoc($datosverificamesa);
$totalRows_datosverificamesa = mysql_num_rows($datosverificamesa);


//Valida que no pida pin a usuario de la misma mesa
 $datosusuariospin = mysql_query("SELECT * FROM usuario WHERE usu_estado=1 and rol_codigo!=4 and usu_pin!='' and usu_codigo='".$row_datosverifica['usu_codigo']."' and usu_codigo!='".$_SESSION['MM_IdUsuario']."'");
 $numberOfRows3=mysql_num_rows($datosusuariospin);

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
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>
<script type="text/javascript" src="js/jquery.js"></script>

 <script>



$(document).ready(function() {
    $('button[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');


        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error al adicionar</strong></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="icon  icon-x  " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><p class="error ng-scope "><strong class="ng-binding ">Sin disponibilidad suficiente.</strong></p><ng-messages for="errors" class="ng-scope   ng-active  "><!-- ngMessage: product_not_available --><p ng-message="product_not_available" class="ng-scope "></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat="error in errors.product_not_available" class="ng-binding  ng-scope "><strong class="ng-binding "><?php echo $row_datosinfobebida['beb_nombre']; ?>: </strong><?php if (isset($row_datosinfobebida['beb_stocktotal']) ) {
   echo $row_datosinfobebida['beb_stocktotal'];
} elseif (isset($row_datosingredientesproductomenor2['ing_codigo']))  {
 echo intval(@($row_datosingredientesproductomenor2['ing_stocktotal']/$row_datosingredientesproductomenor2['ipr_cantidad']));
} else {  echo intval(@($row_datosingredientesproductomenoringrer['ing_stocktotal']/$row_datosingredientesproductomenoringrer['ipr_cantidad'])); } ?> unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class="button-container"><button  name="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal">Aceptar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
         $("button[name=aceptas]").click(function(){
        location.reload();
    });
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>

<script type="text/javascript">



function sumatetodo(){


var orp_cantidad = document.getElementById("orp_cantidad");
var preciazo = document.getElementById("preciazo");

totalprecio =   parseFloat(orp_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));

var div = document.getElementById("totalstockbeb");
totalstockbeb =  contarstock.value - orp_cantidad.value;
div.innerHTML= totalstockbeb;
if ((totalstockbeb<0)) {

      $('#myButton').remove(); //oculto mediante id
      $('#myButtonstock').show(); //oculto mediante id
      $('#myButtonstock2').remove(); //oculto mediante id

}  else {

      
}


}



$(document).ready(function(){



    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
        if ($('#orp_cantidad').val() != 1)
            //Decrementamos su valor
            $('#orp_cantidad').val(parseInt($('#orp_cantidad').val()) - 1);
          



totalprecio =   parseFloat(orp_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));

var div = document.getElementById("totalstockbeb");
totalstockbeb =  contarstock.value - orp_cantidad.value;
div.innerHTML= totalstockbeb;
if ((totalstockbeb<0)) {

      $('#myButton').remove(); //oculto mediante id
      $('#myButtonstock').show(); //oculto mediante id
   $('#myButtonstock2').remove(); //oculto mediante id
}  else {

      
}

    });

    $('#plus').click(function(){
        //Aumentamos el valor del campo
        $('#orp_cantidad').val(parseInt($('#orp_cantidad').val()) + 1);





totalprecio =   parseFloat(orp_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));




var div = document.getElementById("totalstockbeb");
totalstockbeb =  contarstock.value - orp_cantidad.value;
div.innerHTML= totalstockbeb;
if ((totalstockbeb<0)) {

      $('#myButton').remove(); //oculto mediante id
      $('#myButtonstock').show(); //oculto mediante id
   $('#myButtonstock2').remove(); //oculto mediante id
}  else {

      
}


    });

    $('#enviar').click(function(){    

        var quantity = $('#orp_cantidad').val();        
        var dataString = 'orp_cantidad='+quantity;

        $.ajax({
            type: "POST",
            url: "quantity.php",
            data: dataString,
            success: function(data) {
                $('#result').fadeIn(1000).html(data);
            }
        });
    });    
});
</script>
<script type="text/javascript">
// jQuery
$(document).ready(function(){ 
   $('#alternar-respuesta-ej1').on('click',function(){
      $('#respuesta-ej1').toggle();
   });
});
$(document).ready(function(){
  $("#desaparecer").click(function(){
     $('#removerform').remove(); //oculto mediante id
  });
  });
</script>

<script type="text/javascript">


$(document).ready(function() {
    $("button[data-confirmMO]").click(function(ev) {
        var href = $(this).attr("href");
        if (!$("#dataConfirmModalMO").length) {
            $("body").append('<ert-dialog caption="PIN de Autorización" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" ><div class="modal " id="dataConfirmModalMO" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">PIN de Autorización</strong></div><form name="forminsert" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="ng-binding  ng-scope ">Ingrese PIN:</p><ul class="list edit ng-scope "><li><input autofocus class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "  required="" type="number" name="usu_pin2" id="usu_pin2" onInput="validarInput()"  pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==8) return false;"></li></ul></div></div><div class="button-container"><button  name="aceptas" id="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal" disabled>Aceptar</button><button name="cancel" id="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
           // alert("Alert Content");      
        } 

        $("#dataConfirmModalMO").find(".modal-body").text($(this).attr("data-confirmMO"));
        $("#dataConfirmOKMO").attr("href", href);
          $("#usu_pin").val("");
      $("#usu_pin2").val("");
         $("button[name=aceptas]").click(function(){
        $( "#myButton" ).click();
      $(".button").removeClass("loading");
        $("#usu_pin").val("");
      $("#usu_pin2").val("");

        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass("loading");
                  $(".modal").remove();
$(".modal-backdrop").remove();
$("body").removeClass( "modal-open" );
        
    });

        $("#dataConfirmModalMO").modal({show:true});

        return false;
    });
});

function validarInput() {
  document.getElementById("aceptas").disabled = !document.getElementById("usu_pin2").value.length;
// valida texto de pin y lo coloca en el texto pin original
  var txtAltura = document.getElementById("usu_pin2");
txtAltura.addEventListener("keyup", () =>{
    var txtValor = txtAltura.value;
    document.getElementById("usu_pin").value = txtValor;
// valida texto de pin y lo coloca en el texto pin original
});

}
</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs"><li ui-sref-active="active" class=""><a style="
    font-size: 1.1rem;
    /* line-height: 12rem; */
    text-align: center;
" href="generar-orden.php?recordID=<?php echo $_GET['mes_codigo']?>"><span class="icon icon-caret-left" style="
    font-size: 1.5rem;
    vertical-align: middle;
"></span><span  style="
    vertical-align: middle;
"s>Volver</span></a></li></ul></div></div>
  <div id="body">
 <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
    <?php 
if (isset($_REQUEST['recordID']) && isset($_REQUEST['ord_codigo']) && isset($_REQUEST['mes_codigo'])) {
$_GET['recordID']; 
$_GET['ord_codigo'];
$_GET['mes_codigo']; 
} else {
$_GET['recordID']= "";
$_GET['ord_codigo']="";
$_GET['mes_codigo']="";
}
?>
 <?php
 if ($_GET["recordID"]!="" && $_GET["ord_codigo"]!="" && $_GET["mes_codigo"]!="")
{
?>
<?php if ($totalRows_datosinfobebida > 0) { // Show if recordset not empty ?>
<?php if ($totalRows_datosverifica > 0) { // Show if recordset not empty ?>
<?php if ($totalRows_datosverificamesa > 0) { // Show if recordset not empty ?>
<div class="wrapper-title"><div class="content">
  <h1><ert-tables-tabs class="title-tabs-wrapper ng-isolate-scope " current-room-id="currentRoomId">
    <ul class="title-tabs "><!-- ngRepeat: room in rooms -->
      <li  class="ng-scope  active ">
        <a ng-click="setCurrentRoomId(room.id)" data-toggle="tooltip"  href="#home" data-placement="right" title="Total de bebidas"><span class="room-label ng-binding ">Bebidas</span> <!--<span class="room-count status-payment ng-binding  ng-hide " ng-show="statusCount[room.id].payment">0</span>--> <span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].occupied" ><?php echo $totalRows_datosinfobebida; ?></span></a></li>

       
        
        </ul></ert-tables-tabs></h1>
        

</div></div>
<?php 
$ord_codigo = $_GET['ord_codigo']; 
$mes_codigo = $_GET['mes_codigo']; 
?>
<div class="goodsBox">
<section class="attr_img">
      <h3 style="
    margin: 0!important;
"><span class="ng-binding "><?php echo $row_datosinfobebida['beb_nombre']; ?><span class="red"> <?php
// muestro cuando si hay ingredientes relacionados
if (isset($row_datosinfobebida['beb_stocktotal']))
{
?>
<?php echo $row_datosinfobebida['beb_stocktotal']; ?> unid.
<?php }
else{
?> 
<?php if ($row_datosinfobebida["beb_stocktotal"]==NULL && $row_datosingredientesproductomenorr['beb_codigo']==$row_datosinfobebida["beb_codigo"])  { ?>

<?php if($row_datosingredientesproductomenore ) { do { ?>


 <?php if ($row_datosingredientesproductomenore['ing_stocktotal']>0 )  { ?>
<?php echo "0 ";echo "unid."; ?>


<?php }
else{
?>
<?php echo "0 ";echo "unid."; ?>

 <?php }?>

<?php } while ($row_datosingredientesproductomenore  = mysql_fetch_assoc($datosingredientesproductomenore )); }

    else  echo  $variable," unid."; ?>
<?php }
else{
?>

 <?php }?> 
 <?php }?></span></span></h3>
      <div class="img_box bs_bbox">
        <div class="bx-wrapper" style="max-width: 100%;"><div class="bx-viewport" style="width: 100%; overflow: hidden; position: relative; max-height: 500px;">

         <?php if ((isset ($row_datosinfobebida['beb_imagen'])) && ($row_datosinfobebida['beb_imagen']!=""))
{   ?>
 <img class="img-rounded" src="imagenes/bebidas/<?php echo $row_datosinfobebida['beb_imagen']; ?>"  style="display: inline;width: 100%;/* height: 50%; */">
  <?php
  }
  else if ((isset ($row_datosinfobebida['ico_codigo'])) && ($row_datosinfobebida['ico_codigo']!=""))
 { ?>
 <span><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-<?php if (isset($row_datosinfobebida['col_codigo']) ){?><?php echo ObtenertextColor($row_datosinfobebida['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>"  style="
    font-size: 20.8rem;
">
     <?php echo ObtenertextIcono($row_datosinfobebida['ico_codigo']); ?>

</span></ert-product-icon></span>

          <?php
  }
  else 
 { ?>
 <span><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 " ng-class="iconClass()" style="
    font-size: 20.8rem;
"><svg id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
          s22.168-9.943,22.168-22.166C62.168,27.778,52.224,17.832,40,17.832z M40,60.168c-11.121,0-20.168-9.046-20.168-20.166
          c0-11.122,9.047-20.17,20.168-20.17s20.168,9.048,20.168,20.17C60.168,51.122,51.121,60.168,40,60.168z"></path><path fill="#2F2F2F" d="M56.934,39.446c0-3.211-1.926-6.055-4.837-7.309c-0.525-3.899-3.866-6.918-7.907-6.918
          c-1.289,0-2.541,0.329-3.678,0.922c-1.347-1.035-3.025-1.657-4.851-1.657c-4.22,0-7.678,3.291-7.961,7.439
          c-1.58,2.4-2.415,5.193-2.415,8.079c0,1.185,0.141,2.362,0.418,3.5c0.014,0.058,0.045,0.105,0.068,0.158
          c-0.057,0.256-0.097,0.518-0.097,0.789c0,0.792,0.264,1.555,0.742,2.179c-0.143,0.392-0.216,0.805-0.216,1.223
          c0,1.163,0.56,2.238,1.475,2.911c-0.002,0.047-0.003,0.094-0.003,0.141c0,1.995,1.624,3.618,3.62,3.618
          c0.568,0,1.117-0.134,1.619-0.391c0.689,0.353,1.487,0.472,2.249,0.333c0.597,1.195,1.83,2.003,3.225,2.003
          c0.966,0,1.89-0.394,2.565-1.074c0.654-0.032,1.281-0.243,1.82-0.604c1.167,0.78,2.778,0.771,3.975-0.005
          c0.256,0.025,0.515,0.04,0.777,0.04c4.403,0,7.986-3.583,7.986-7.986c0-0.803-0.125-1.594-0.364-2.359
          C56.26,43.104,56.934,41.353,56.934,39.446z M54.934,39.446c0,3.301-2.687,5.986-5.988,5.986c-2.483,0-4.617-1.519-5.517-3.696
          c-0.021-0.076-0.049-0.146-0.088-0.215c-0.048-0.13-0.087-0.263-0.126-0.397c0.322,0.04,0.647,0.067,0.976,0.067
          c4.008,0,7.326-2.97,7.893-6.822C53.822,35.443,54.934,37.338,54.934,39.446z M50.161,32.895c0,0.002,0,0.005,0,0.007
          c0.005,0.102,0.015,0.202,0.015,0.304c0,3.301-2.686,5.986-5.987,5.986c-0.634,0-1.251-0.122-1.843-0.316
          c-0.019-0.007-0.039-0.011-0.058-0.017c-0.417-0.142-0.822-0.316-1.201-0.548c1.568-1.459,2.557-3.535,2.557-5.841
          c0-1.813-0.614-3.48-1.634-4.821c0.693-0.273,1.428-0.429,2.18-0.429C47.385,27.219,49.997,29.739,50.161,32.895z M35.66,26.484
          c3.299,0,5.983,2.685,5.983,5.985c0,3.301-2.684,5.987-5.983,5.987c-3.302,0-5.989-2.686-5.989-5.987
          C29.671,29.169,32.358,26.484,35.66,26.484z M27.367,41.392c-0.05-0.46-0.083-0.923-0.083-1.389c0-1.632,0.314-3.227,0.909-4.716
          c0.279,0.735,0.661,1.418,1.132,2.032c-0.064,0.271-0.105,0.548-0.105,0.833c0,0.222,0.021,0.442,0.063,0.66
          c-0.756,0.558-1.277,1.395-1.433,2.325C27.682,41.208,27.521,41.295,27.367,41.392z M42.002,52.814
          c-0.311,0.37-0.761,0.586-1.275,0.575c-0.01-0.001-0.108-0.013-0.118-0.014c-0.362-0.037-0.706,0.121-0.915,0.412
          c-0.31,0.432-0.788,0.68-1.312,0.68c-0.805,0-1.489-0.608-1.592-1.414c-0.042-0.33-0.245-0.617-0.542-0.767
          c-0.297-0.149-0.649-0.143-0.938,0.021c-0.69,0.384-1.453,0.114-1.781-0.145c-0.364-0.289-0.879-0.288-1.243,0.001
          c-0.206,0.164-0.545,0.358-0.996,0.358c-0.893,0-1.62-0.726-1.62-1.618c0-0.115,0.02-0.245,0.062-0.408
          c0.123-0.475-0.117-0.968-0.565-1.166C28.58,49.07,28.2,48.49,28.2,47.851c0-0.303,0.089-0.603,0.258-0.867
          c0.271-0.423,0.186-0.981-0.198-1.304c-0.372-0.313-0.585-0.762-0.585-1.23c0-0.778,0.557-1.445,1.325-1.586
          c0.491-0.09,0.841-0.529,0.818-1.028c-0.002-0.057-0.009-0.113-0.015-0.117c0-0.66,0.419-1.265,1.042-1.504
          c0.261-0.1,0.468-0.305,0.571-0.564c0.049-0.124,0.069-0.255,0.067-0.385c1.217,0.751,2.645,1.192,4.177,1.192
          c1.331,0,2.583-0.332,3.688-0.91c0.526,0.403,1.099,0.73,1.7,0.989c0.06,0.436,0.158,0.857,0.284,1.268
          c-1.162,1.423-1.799,3.185-1.799,5.033c0,2.327,1.006,4.417,2.6,5.878C42.09,52.751,42.039,52.772,42.002,52.814z M47.52,52.823
          c-3.301,0-5.987-2.685-5.987-5.986c0-1.044,0.291-2.044,0.798-2.936c1.436,2.134,3.864,3.531,6.614,3.531
          c1.662,0,3.206-0.511,4.485-1.382c0.035,0.261,0.075,0.521,0.075,0.787C53.506,50.138,50.821,52.823,47.52,52.823z"></path></g></svg></span></ert-product-icon></span>


<?php }?>
 
       
       
       </div>
</div>
      </div>
<div class="goods_attr">
												<div class="attr_color">
					<strong class="attr_name"><?php echo $row_datosinfobebida['beb_descripcion']; ?></strong>
					
				</div>
											</div>
      <form method="post" name="form1" action="<?php echo $editFormAction; ?>">
<ul class="list show items stated additions" style="margin: 0!important;"><!-- ngRepeat: addition in additions[sale.id] --><li class="status-new ng-scope " ng-repeat="addition in additions[sale.id]"><ert-pending-addition addition="addition" class="ng-isolate-scope "><div class="item"><div class="incrementer">
<a  id="min" style="
    width: 3rem!important;
    border: 1px solid #83c7f5;
    border-radius: 5px 0 0 5px!important;
    position: static;
    width: 3.5rem;
    height: 2.8rem;
    padding: 4px;
    margin: 0px;
    text-align: center;
    border-radius: 5px;
" disabled="" ng-click="decrease(addition)"><div class="icon icon-minus"></div></a>
 <input onKeyUp="sumatetodo();"   name="orp_cantidad"  id="orp_cantidad"  value="1" size="4" class="shy ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-max ng-valid-required " max="99" min="1" ng-model="addition.count" required type="number">


  <a id="plus" style="
    width: 3rem!important;
    width: 3rem;
    border: 1px solid #83c7f5;
    position: static;
    border-radius: 0 5px 5px 0!important;
    width: 3.5rem;
    height: 2.8rem;
    padding: 4px;
    margin: 0px;
    text-align: center;
    border-radius: 5px;
" ng-click="increase(addition)" disabled=""><div class="icon icon-plus"></div></a></div><strong class="item-label ng-binding " title=""><?php echo $row_datosinfobebida['beb_nombre']; ?></strong><!-- ngIf: !inputPriceDisabled() --><div ng-if="!inputPriceDisabled()" class="ng-scope " ><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><input id="totalprecio" name="orp_precio"  step="any" class="input price shy ng-pristine   ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required  ng-touched  " max="9999999.99" min="0"  value="<?php echo $row_datosinfobebida['beb_precio']; ?>" required="" type="number"><div id="totalstockbeb" style="
    display: none;
"><?php echo $row_datosinfobebida['beb_stocktotal']; ?></div> </ert-currency-symbol> </span></div><!-- end ngIf: !inputPriceDisabled() --><!-- ngIf: inputPriceDisabled() --><a href="javascript:void(0);" id="alternar-respuesta-ej1" class="button-icon button-simple"  title="Activar/Desactivar comentario" ><span class="add-icon icon-linecons-comment" ng-class="{ full: addition.comment }"></span></a> </div><div id="respuesta-ej1" style="display:none" class="addition-comment ng-hide " ng-show="showComment"><input name="orp_descripcion" id="orp_descripcion" class="shy ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-empty " ert-focus="focus.onComment" ng-keydown="onCommentKeyDown($event)" ng-model="addition.comment" placeholder="Agrega un comentario aquí...">
   </div></ert-pending-addition></li><!-- end ngRepeat: addition in additions[sale.id] --></ul>
<!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolCrearAdiciones($_SESSION['MM_IdRol']) == "1"){ 
?>
<div class="button-container end status-new  " ng-show="additions[sale.id].length" style="margin: 0!important;">


 <?php if (($row_datosinfobebida['beb_control']!=0))  {   ?>
   <?php if (($row_datosinfobebida['beb_stocktotal']!='NULL'))  {   ?>
 <?php if (($row_datosinfobebida['beb_vender']==0))  {   ?>

  <button style="display:none" id="myButtonstock" data-confirm="Are you sure you want to delete?" class="button button-action" ert-focus="focus" ng-class="{ loading: inProgress }" ng-click="onButtonClick()" ng-disabled="buttonDisabled()"><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>
  <?php
if (($row_datosinfobebida['beb_stocktotal']<=0 && !isset($row_datosingredientesproductomenorr['ipr_codigo'])) || ($row_datosinfobebida['beb_stocktotal']=='NULL' && !isset($row_datosingredientesproductomenorr['ipr_codigo']))){
?>
<button id="myButtonstock2" data-confirm="Are you sure you want to delete?" class="button button-action""><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>
<?php }
else{
?> 
<!-- SOLICITUD DE PIN  -->
<?php
  if(mysql_num_rows($datosusuariospin)>0){
?>
<button  id="myButtonmesamostrarMo" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Confirmarsss</span></ng-transclude></button><button id="myButton"  class="button ng-isolate-scope" type="submit" name="form1"  id="check_out_cart" style="display:none"><ng-transclude>Confirmar</ng-transclude></button>
<?php }
else{
?> 
<button id="myButton"  class="button button-action"><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>

 <?php }?>
<!-- SOLICITUD DE PIN  -->
    <?php }?>
<?php }
else{
?> 
<!-- SOLICITUD DE PIN  -->
<?php
  if(mysql_num_rows($datosusuariospin)>0){
?>
<button  id="myButtonmesamostrarMo" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button><button id="myButton"  class="button ng-isolate-scope" type="submit" name="form1"  id="check_out_cart" style="display:none"><ng-transclude>Confirmar</ng-transclude></button>
<?php }
else{
?> 
<button id="myButton2"  class="button button-action"><ng-transclude><span class="ng-scope ">Confirma1r</span></ng-transclude></button>

 <?php }?>
<!-- SOLICITUD DE PIN  -->
   <?php }?>
<?php }
else{
?> 

<!-- SOLICITUD DE PIN  -->
<?php
  if(mysql_num_rows($datosusuariospin)>0){
?>
<button  id="myButtonmesamostrarMo" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button><button id="myButton"  class="button ng-isolate-scope" type="submit" name="form1"  id="check_out_cart" style="display:none"><ng-transclude>Confirmar</ng-transclude></button>
<?php }
else{
?> 
<button id="myButton2"  class="button button-action"><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>

 <?php }?>
<!-- SOLICITUD DE PIN  -->

   <?php }?>
   <?php }
else{
?> 

<!-- SOLICITUD DE PIN  -->
<?php
  if(mysql_num_rows($datosusuariospin)>0){
?>
<button  id="myButtonmesamostrarMo" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button><button id="myButton"  class="button ng-isolate-scope" type="submit" name="form1"  id="check_out_cart" style="display:none"><ng-transclude>Confirmar</ng-transclude></button>
<?php }
else{
?> 
<button id="myButton2"  class="button button-action"><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>

 <?php }?>
<!-- SOLICITUD DE PIN  -->
   <?php }?>
    <button class="button button-light" ng-click="cancel()"  disabled="" tabindex="3">Cancelar</button>
     <input type="hidden" name="usu_pin" id="usu_pin" value="" />
  <input type="hidden" name="usu_codigo" value="<?php echo $row_datosverifica['usu_codigo']; ?>">
  <input type="hidden" name="ord_codigo" value="<?php echo $ord_codigo; ?>">
    <input name="preciazo"  id="preciazo" value="<?php echo $row_datosinfobebida['beb_precio']; ?>"  type="hidden">
<?php
if (isset($row_datosinfobebida['beb_stocktotal']) )
{
?>
 <input  id="contarstock" name="contarstock" value="<?php echo $row_datosinfobebida['beb_stocktotal']; ?>" type="hidden">
<?php }
else{
?> 

 <?php }?>
  <input type="hidden" name="pla_codigo" value="">
  <input type="hidden" name="beb_codigo" value="<?php echo $row_datosinfobebida['beb_codigo']; ?>">
     <input type="hidden" name="beb_vender" value="<?php echo $row_datosinfobebida['beb_vender']; ?>">


  <input type="hidden" name="orp_estado" value="0">
       <input type="hidden" name="orp_fechaagregado" value="<?php echo $hoy; ?>">
  <input type="hidden" name="mes_codigo" value="<?php echo $mes_codigo; ?>">

  <input type="hidden" name="MM_insert" value="form1">

<input type="hidden" name="mos_tipo" value="1">
  <input type="hidden" name="mos_stockanterior" value="<?php echo $row_datosinfobebida['beb_stocktotal']; ?>">
  <input type="hidden" name="mos_diferencia" value="<?php echo $_POST['orp_cantidad']; ?>">

  <?php 
$_POST['orp_cantidad']=0?>
<?php $stockactual = $row_datosinfobebida['beb_stocktotal']- $_POST['orp_cantidad']?>
    <input type="hidden" name="mos_control" value="<?php echo $row_datosinfobebida['beb_control']; ?>">
    <input type="hidden" name="mos_stockactual" value="<?php echo $stockactual; ?>">
  <input type="hidden" name="usu_codigo" value="<?php echo $row_datosverifica['usu_codigo']; ?>">
    <input type="hidden" name="ord_codigo" value="<?php echo $ord_codigo; ?>">
  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">


<?php if($row_datosingredientesproductomenorr ) { do { ?>

<input type="hidden" id="contarstock" name="contarstock" value="<?php echo intval(@($row_datosingredientesproductomenorr['ing_stocktotal']/$row_datosingredientesproductomenorr['ipr_cantidad'])); ?>">

<?php } while ($row_datosingredientesproductomenorr = mysql_fetch_assoc($datosingredientesproductomenorr)); }
    else  echo  "" ?>

<?php if($row_datosingredientesproductomenoringrer ) { do { ?>

     <input type="hidden" name="mos_tipoi" value="1">
  <input type="hidden" name="mos_stockanteriori" value="<?php echo $row_datosingredientesproductomenoringrer['ing_stocktotal']; ?>">
  <input type="hidden" name="ipr_cantidad" value="<?php echo $row_datosingredientesproductomenoringrer['ipr_cantidad']; ?>">
  <input type="hidden" name="ing_codigo" value="<?php echo $row_datosingredientesproductomenoringrer['ing_codigo']; ?>">
  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">
<?php } while ($row_datosingredientesproductomenoringrer = mysql_fetch_assoc($datosingredientesproductomenoringrer)); }
    else  echo  "" ?>
<?php
} 
?>
<!-- PERMISOS DE ROLES  -->
</form>

</div>
    </section></div>
    <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>No existe la mesa.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
                  <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>No existe la orden.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
         <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>No existe la bebida.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
     <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Error Fatal!</span> <em>Debe selecionar la mesa para tener acceso a esta página.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
<?php include("includes/prepie.php"); ?>
  
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
/*mysql_free_result($datosmesas);*/

mysql_free_result($datosmesasestado);

mysql_free_result($datoscategoriaplato);

mysql_free_result($datoscategoriabebidas);

mysql_free_result($datosmesas);

mysql_free_result($datosplatos);

mysql_free_result($datosbebidas);

mysql_free_result($datosinfoplato);

mysql_free_result($datosordenuser);

mysql_free_result($datosinfobebida);
?>
