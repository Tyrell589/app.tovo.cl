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
if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_POST['beb_codigo']."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );

if( $_POST['beb_stocktotal'] <= intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])) OR $totalRows_datosingredientesproductomenor<=0) {

  $updateSQL = sprintf("UPDATE bebida SET beb_stockminimo=%s, beb_stocktotal=%s WHERE beb_codigo=%s",
                       GetSQLValueString($_POST['beb_stockminimo'], "int"),
                       GetSQLValueString($_POST['beb_stocktotal'], "int"),
                       GetSQLValueString($_POST['beb_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


  $insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo, usu_codigo) VALUES (%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['mos_tipo'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior']+($_POST['beb_stocktotal']-$_POST['mos_stockactual']), "int"),
                       GetSQLValueString(($_POST['mos_stockactual']-$_POST['beb_stocktotal'])*-1, "int"),
                       GetSQLValueString($_POST['mos_fecha'], "date"),
                       GetSQLValueString($_POST['beb_codigo'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());

 $id_beb = $_POST['beb_codigo'];
$bebstock = $_POST['beb_stocktotal'];
$tipo = $_POST['mos_tipoi'];
$fecha = $_POST['mos_fecha'];
$id_usuario = $_POST['usu_codigo'];

$registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$id_beb' and ing_control=1 AND ing_stocktotal!='NULL'");


if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$actual = $registro2['ing_stocktotal'];
$actuali = $anterior-($anterior+(($bebstock*$cantidad/1)-$actual));
$diferencia= ($bebstock*$cantidad/1)*-1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo) VALUES ('$tipo','$anterior', '$actuali', '$diferencia', '$fecha', '$id_ingre', '$id_usuario')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal- '".($bebstock*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");
}
}else{
 
}  
  $updateGoTo = "control-stock.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));

}
else
{



   echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>Error</strong></div><form style='margin-block-end: 0;' name='form' action='javascript: return false' class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><ng-messages  class='ng-scope   ng-active  '><!-- ngMessage: not_enough_ingredients --><p class='error ng-binding  ng-scope '>- Ingredientes insuficientes. El stock no debe exceder la disponibilidad del producto.</p><!-- ngMessage: not_enough_products --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><button class='button button-action ng-isolate-scope ' data-dismiss='modal' aria-hidden='true' id='desaparecer' style='margin: 13px;'>Aceptar</button></div></form></div></div></ert-alert-dialog>";
}
}


if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form2")) {


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$_POST['pla_codigo']."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );

if(  $_POST['pla_stocktotal'] <= intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])) OR $totalRows_datosingredientesproductomenor<=0) {

  $updateSQL = sprintf("UPDATE plato SET pla_stockminimo=%s, pla_stocktotal=%s WHERE pla_codigo=%s",
                       GetSQLValueString($_POST['pla_stockminimo'], "int"),
                       GetSQLValueString($_POST['pla_stocktotal'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


  $insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, pla_codigo, usu_codigo) VALUES (%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['mos_tipo'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior']+($_POST['pla_stocktotal']-$_POST['mos_stockactual']), "int"),
                       GetSQLValueString(($_POST['mos_stockactual']-$_POST['pla_stocktotal'])*-1, "int"),
                       GetSQLValueString($_POST['mos_fecha'], "date"),
                       GetSQLValueString($_POST['pla_codigo'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());

$id_pla = $_POST['pla_codigo'];
$plastock = $_POST['pla_stocktotal'];
$tipo = $_POST['mos_tipoi'];
$fecha = $_POST['mos_fecha'];
$id_usuario = $_POST['usu_codigo'];

$registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='$id_pla' and ing_control=1 AND ing_stocktotal!='NULL'");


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
  $updateGoTo = "control-stock.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));

}
else
{



   echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>Error</strong></div><form style='margin-block-end: 0;' name='form' action='javascript: return false' class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><ng-messages  class='ng-scope   ng-active  '><!-- ngMessage: not_enough_ingredients --><p class='error ng-binding  ng-scope '>- Ingredientes insuficientes. El stock no debe exceder la disponibilidad del producto.</p><!-- ngMessage: not_enough_products --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><button class='button button-action ng-isolate-scope ' data-dismiss='modal' aria-hidden='true' id='desaparecer' style='margin: 13px;'>Aceptar</button></div></form></div></div></ert-alert-dialog>";
}

}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form3")) {
  $updateSQL = sprintf("UPDATE ingrediente SET ing_stockminimo=%s, ing_stocktotal=%s WHERE ing_codigo=%s",
                       GetSQLValueString($_POST['ing_stockminimo'], "double"),
                       GetSQLValueString($_POST['ing_stocktotal'], "double"),
                       GetSQLValueString($_POST['ing_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());


  $insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo) VALUES (%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['mos_tipo'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior'], "double"),
                       GetSQLValueString($_POST['mos_stockanterior']+($_POST['ing_stocktotal']-$_POST['mos_stockactual']), "double"),
                       GetSQLValueString(($_POST['mos_stockactual']-$_POST['ing_stocktotal'])*-1, "double"),
                       GetSQLValueString($_POST['mos_fecha'], "date"),
                       GetSQLValueString($_POST['ing_codigo'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());

  
  $updateGoTo = "control-stock.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstock = "SELECT * FROM bebida where beb_control=1 and beb_estado=1 ORDER BY bebida.beb_nombre ASC";
$datosstock = mysql_query($query_datosstock, $conexion_restaurant) or die(mysql_error());
$row_datosstock = mysql_fetch_assoc($datosstock);
$totalRows_datosstock = mysql_num_rows($datosstock);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstock2 = "SELECT * FROM plato where pla_control=1 and pla_estado=1 ORDER BY plato.pla_nombre ASC";
$datosstock2 = mysql_query($query_datosstock2, $conexion_restaurant) or die(mysql_error());
$row_datosstock2 = mysql_fetch_assoc($datosstock2);
$totalRows_datosstock2 = mysql_num_rows($datosstock2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstock3 = "SELECT * FROM ingrediente where ing_control=1 and ing_estado=1 ORDER BY ingrediente.ing_nombre ASC";
$datosstock3 = mysql_query($query_datosstock3, $conexion_restaurant) or die(mysql_error());
$row_datosstock3 = mysql_fetch_assoc($datosstock3);
$totalRows_datosstock3 = mysql_num_rows($datosstock3);





?>
<?php


 if($_SESSION['MM_IdRol'] == "3" or $_SESSION['MM_IdRol'] == "4") 
            { 
             header ("Location: acceso-prohibido.php");
            } 
            else
            { 
                
            } 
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
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
$(document).ready(function(){
  $("#desaparecer").click(function(){
     $('#removerform').remove(); //oculto mediante id
  });
  });
</script>

  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope"><a ng-click="resetSearch()" ui-sref="products" href="productoslista.php"><span>Platos</span></a></li>
    <li ert-can="list_products" ui-sref-active="active" class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="productoslistabebidas.php"><span>Bebidas</span></a></li>
    <li  class="ng-isolate-scope "><a ng-click="resetSearch()" ui-sref="products" href="categorias.php"><span>Cat. de Productos</span></a></li>
<li ert-can="list_ingredients" ui-sref-active="active" class="ng-isolate-scope"><a ng-click="resetIngredientSearch()" ui-sref="ingredients" href="ingredientes.php"><span>Ingredientes</span></a></li>
<li ert-can="list_product_categories" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="ingredientCategories" href="categoriaingredientes.php"><span>Cat. de Ingredientes</span></a></li>
  <li ert-can="list_stock" ui-sref-active="active" class="ng-isolate-scope active"><a ui-sref="stock" href="control-stock.php"><span>Control de Stock</span></a></li><li ert-can-state="cashMovements" ui-sref-active="active" class="ng-isolate-scope"><a ui-sref="cashMovements" href="movimientos-stock.php"><span>Movimientos de Stock</span></a></li></ul></div></div>
  
  
  
  <div id="body">
  
<main><div class="wrapper-title"><div class="content"><h1><span>Control de Stock</span><div ert-can="export_stock" class="ng-isolate-scope  "><a class="button-icon ng-isolate-scope " ert-download-file="downloadStock()" filename="stock.xls" ng-class="{ loading: submitting }" ng-disabled="submitting" title="Exportar"><span class="icon icon-export"></span></a></div></h1></div></div><div class="wrapper"><div class="content">

<div class="data-wrapper" style="min-height: 0!important;padding: 0 18px 0px;"><!-- ngIf: showStats() --><ert-stats-products-table ng-if="showStats()" ng-show="options.stats.g === ''" options="options" stats-values="statsValuesByGroup()" class="ng-scope  ng-isolate-scope "><table class="data"><thead><tr><th>Rangos</th>
<th></th><th></th>
</tr></thead><tbody><!-- ngRepeat: (productId, value) in valuesByProduct() --><tr class="no-clickable ng-scope " ng-class="{ inactive: !product(productId).active }" ng-repeat="(productId, value) in valuesByProduct()"><td class="col-stats-index clickable" ng-click="toggleVisibility(productId)"><div class="icon-stats-color stats-color-5" ng-class="{ hidden: isHidden(productId) }"></div><span class="ng-binding ">Stock Normal</span></td><td class="col-stats-index clickable" ng-click="toggleVisibility(productId)"><div class="icon-stats-color stats-color-1" ng-class="{ hidden: isHidden(productId) }"></div><span class="ng-binding " style="color: #FF943A;opacity: inherit;">Stock Crítico</span></td><td class="col-stats-index clickable" ng-click="toggleVisibility(productId)"><div class="icon-stats-color stats-color-15" ng-class="{ hidden: isHidden(productId) }"></div><span class="ng-binding " style="color: #f77;opacity: initial;">Stock Negativo</span></td><!--
          <td class='col-numeric'>
            <strong>
              {{ 17766 | ertCurrency }}
            </strong>
          </td>
          <td class='col-icon'>
            <button class='button-icon button-simple'>
              <span class='icon icon-minus'></span>
            </button>
          </td>
        --></tr><!-- end ngRepeat: (productId, value) in valuesByProduct() --></tbody></table></ert-stats-products-table><!-- end ngIf: showStats() --><!-- ngIf: showStats() --><!-- end ngIf: showStats() --></div>


<div class="data-wrapper split"><!-- ngIf: products.length --><ert-stock-products-table ng-if="products.length" products="products" class="ng-scope  ng-isolate-scope ">





<h3>Productos </h3>
<table class="data stated">
<thead>
<tr><th></th>
<th>Producto</th>
<th>Stock</th>
<th>Disponible</th></tr>
</thead><tbody><!-- ngRepeat: product in products | orderBy: "name" -->


  <?php if($row_datosstock) { do { ?>
<?php  
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorbeb   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo=".$row_datosstock['beb_codigo']." and ing_control=1 AND ing_stocktotal>=0  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenorbeb  = mysql_query($query_datosingredientesproductomenorbeb , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorbeb  = mysql_fetch_assoc($datosingredientesproductomenorbeb );
$totalRows_datosingredientesproductomenorbeb  = mysql_num_rows($datosingredientesproductomenorbeb );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorbeb2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo=".$row_datosstock['beb_codigo']." and ing_control=1 and  ing_stocktotal<=0 LIMIT 1";
$datosingredientesproductomenorbeb2  = mysql_query($query_datosingredientesproductomenorbeb2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorbeb2  = mysql_fetch_assoc($datosingredientesproductomenorbeb2 );
$totalRows_datosingredientesproductomenorbeb2  = mysql_num_rows($datosingredientesproductomenorbeb2 );
 $sumita = 0;?>

    <tr class="ng-scope <?php if (isset($row_datosingredientesproductomenorbeb['beb_codigo'])) { ?>
<?php 

  if ( intval(@($row_datosingredientesproductomenorbeb['ing_stocktotal']/$row_datosingredientesproductomenorbeb['ipr_cantidad']))<=0 or $row_datosstock['beb_stocktotal']<=0 && $row_datosstock['beb_stocktotal']!=NULL) 

  echo "status-negative";
else 
     if ( intval(@($row_datosingredientesproductomenorbeb['ing_stocktotal']/$row_datosingredientesproductomenorbeb['ipr_cantidad']))<$row_datosstock['beb_stockminimo']  OR $row_datosstock['beb_stocktotal']<$row_datosstock['beb_stockminimo'] && $row_datosstock['beb_stocktotal']!=NULL)
  echo "status-alert";
else
  if (intval(@($row_datosingredientesproductomenorbeb['ing_stocktotal']/$row_datosingredientesproductomenorbeb['ipr_cantidad'])>0) or $row_datosstock['beb_stocktotal']>=$row_datosstock['beb_stockminimo'] && $row_datosstock['beb_stocktotal']!=NULL)
  echo "status-positive";  ?>


<?php }
else{
?>
<?php 

  if ( $row_datosstock['beb_stocktotal']==NULL  )
  echo ""; 
else
  if ( $row_datosstock['beb_stocktotal']<=0  ) 

  echo "status-negative";
else 
 if ( $row_datosstock['beb_stocktotal']<$row_datosstock['beb_stockminimo']  )
  echo "status-alert";
else
  if ($row_datosstock['beb_stocktotal']>=$row_datosstock['beb_stockminimo']  )
  echo "status-positive"; ?>

 <?php }?> <?php


if($url=="http://$host/control-stock.php?recordID=".$row_datosstock['beb_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='control-stock.php?recordID=<?php echo $row_datosstock['beb_codigo']; ?>'"><th class="ng-binding "></th><td><p class="ng-binding "><?php echo $row_datosstock['beb_nombre']; ?></p></td><td><strong class="ng-binding "><?php if (isset($row_datosstock["beb_stocktotal"]) ) { ?>
<?php echo $row_datosstock['beb_stocktotal']; ?> unid.
<?php }
else{
?>
<?php echo "-"; ?>
   <?php }?>
</strong></td>
<td><!-- ngIf: product.proportions.length --> <!-- ngIf: !product.proportions.length --><strong class="status-label ng-binding  ng-scope " ng-if="!product.proportions.length"><?php
// muestro cuando si hay ingredientes relacionados
if (isset($row_datosstock['beb_stocktotal']))
{
?>

<?php echo $row_datosstock['beb_stocktotal']; ?> unid.




<?php }
else{
?> 

<?php if ($row_datosstock["beb_stocktotal"]==NULL && $row_datosingredientesproductomenorbeb['beb_codigo']==$row_datosstock["beb_codigo"])  { ?>

<?php if($row_datosingredientesproductomenorbeb2 ) { do { ?>

<?php 
$resultadostock=intval($row_datosingredientesproductomenorbeb2['ing_stocktotal']/$row_datosingredientesproductomenorbeb2['ipr_cantidad']);
 ?> 
 <?php if ($row_datosingredientesproductomenorbeb2['ing_stocktotal']>0 )  { ?>
<?php echo "0 ";echo "unid."; ?>


<?php }
else{
?>
<?php echo "0 ";echo "unid."; ?>

 <?php }?>

<?php } while ($row_datosingredientesproductomenorbeb2  = mysql_fetch_assoc($datosingredientesproductomenorbeb2 )); }
    else  echo  intval(@($row_datosingredientesproductomenorbeb['ing_stocktotal']/$row_datosingredientesproductomenorbeb['ipr_cantidad']))," unid."; ?>
<?php }
else{
?>
<?php echo "-"; ?>
 <?php }?> 
 <?php }?></strong><!-- end ngIf: !product.proportions.length --></td></tr>
    <?php } while ($row_datosstock = mysql_fetch_assoc($datosstock)); }
    else  echo  "" ?>

 <?php if($row_datosstock2) { do { ?>

  <?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorpla   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=".$row_datosstock2['pla_codigo']." and ing_control=1 AND ing_stocktotal>=0  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenorpla  = mysql_query($query_datosingredientesproductomenorpla , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorpla  = mysql_fetch_assoc($datosingredientesproductomenorpla );
$totalRows_datosingredientesproductomenorpla  = mysql_num_rows($datosingredientesproductomenorpla );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorpla2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo=".$row_datosstock2['pla_codigo']." and ing_control=1 and  ing_stocktotal<=0 LIMIT 1";
$datosingredientesproductomenorpla2  = mysql_query($query_datosingredientesproductomenorpla2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorpla2  = mysql_fetch_assoc($datosingredientesproductomenorpla2 );
$totalRows_datosingredientesproductomenorpla2  = mysql_num_rows($datosingredientesproductomenorpla2 );

 $sumita2 = 0;?>
    <tr  ng-class="availabilityStatus(product)" ng-repeat="product in products | orderBy: &quot;name&quot;" ui-sref-active="active"  class="ng-scope 
<?php if (isset($row_datosingredientesproductomenorpla['pla_codigo'])) { ?>
<?php 

  if (intval(@($row_datosingredientesproductomenorpla['ing_stocktotal']/$row_datosingredientesproductomenorpla['ipr_cantidad']))<=0 or $row_datosstock2['pla_stocktotal']<=0 && $row_datosstock2['pla_stocktotal']!=NULL) 

  echo "status-negative";
else 
     if ( intval(@($row_datosingredientesproductomenorpla['ing_stocktotal']/$row_datosingredientesproductomenorpla['ipr_cantidad']))<$row_datosstock2['pla_stockminimo']  OR $row_datosstock2['pla_stocktotal']<$row_datosstock2['pla_stockminimo'] && $row_datosstock2['pla_stocktotal']!=NULL)
  echo "status-alert";
else
  if (intval(@($row_datosingredientesproductomenorpla['ing_stocktotal']/$row_datosingredientesproductomenorpla['ipr_cantidad']))>0 or $row_datosstock2['pla_stocktotal']>=$row_datosstock2['pla_stockminimo'] && $row_datosstock2['pla_stocktotal']!=NULL)
  echo "status-positive";  ?>

<?php }
else{
?>
<?php 

  if ( $row_datosstock2['pla_stocktotal']==NULL  )
  echo ""; 
else
  if ( $row_datosstock2['pla_stocktotal']<=0  ) 

  echo "status-negative";
else 
 if ( $row_datosstock2['pla_stocktotal']<$row_datosstock2['pla_stockminimo']  )
  echo "status-alert";
else
  if ($row_datosstock2['pla_stocktotal']>=$row_datosstock2['pla_stockminimo']  )
  echo "status-positive"; ?>

 <?php }?>
     <?php


if($url=="http://$host/control-stock.php?recordIDs=".$row_datosstock2['pla_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='control-stock.php?recordIDs=<?php echo $row_datosstock2['pla_codigo']; ?>'"><th class="ng-binding "></th><td><p class="ng-binding "><?php echo $row_datosstock2['pla_nombre']; ?></p></td><td><strong class="ng-binding "><?php if (isset($row_datosstock2["pla_stocktotal"]) ) { ?>
<?php echo $row_datosstock2['pla_stocktotal']; ?> unid.
<?php }
else{
?>
<?php echo "-"; ?>
   <?php }?>
</strong></td>
<td><!-- ngIf: product.proportions.length --> <!-- ngIf: !product.proportions.length --><strong class="status-label ng-binding  ng-scope " ng-if="!product.proportions.length"><?php
// muestro cuando si hay ingredientes relacionados
if (isset($row_datosstock2['pla_stocktotal']))
{
?>
<?php echo $row_datosstock2['pla_stocktotal']; ?> unid.
<?php }
else{
?> 
<?php if ($row_datosstock2["pla_stocktotal"]==NULL && $row_datosingredientesproductomenorpla['pla_codigo']==$row_datosstock2["pla_codigo"])  { ?>

<?php if($row_datosingredientesproductomenorpla2 ) { do { ?>

<?php 
$resultadostock=intval($row_datosingredientesproductomenorpla2['ing_stocktotal']/$row_datosingredientesproductomenorpla2['ipr_cantidad']);
 ?> 
 <?php if ($row_datosingredientesproductomenorpla2['ing_stocktotal']>0 )  { ?>
<?php echo "0 ";echo "unid."; ?>


<?php }
else{
?>
<?php echo "0 ";echo "unid."; ?>

 <?php }?>

<?php } while ($row_datosingredientesproductomenorpla2  = mysql_fetch_assoc($datosingredientesproductomenorpla2 )); }
    else  echo  intval(@($row_datosingredientesproductomenorpla['ing_stocktotal']/$row_datosingredientesproductomenorpla['ipr_cantidad']))," unid."; ?>
<?php }
else{
?>
<?php echo "-"; ?>
 <?php }?> 
 <?php }?></strong><!-- end ngIf: !product.proportions.length --></td></tr>
    <?php } while ($row_datosstock2 = mysql_fetch_assoc($datosstock2)); }
    else  echo  "" ?>


  <!-- end ngRepeat: product in products | orderBy: "name" --><!-- end ngRepeat: product in products | orderBy: "name" --></tbody></table></ert-stock-products-table>


<ert-stock-products-table products="filteredProducts" class="ng-isolate-scope ">
<h3>Ingredientes </h3>
<table class="data stated">
<thead>
<tr><th></th>
<th>Producto</th>
<th>Stock</th>
<th>Disponible</th>
</tr>
</thead><tbody><!-- ngRepeat: product in products | orderBy: "name" -->
  <?php if($row_datosstock3) { do { ?>
    <tr class="ng-scope <?php 
 if ( $row_datosstock3['ing_stocktotal']==NULL  )
  echo ""; 
else
  if ( $row_datosstock3['ing_stocktotal']<=0  ) 

  echo "status-negative";
else 
 if ( $row_datosstock3['ing_stocktotal']<$row_datosstock3['ing_stockminimo']  )
  echo "status-alert";
else
  if ($row_datosstock3['ing_stocktotal']>=$row_datosstock3['ing_stockminimo']  )
  echo "status-positive";
 ?> <?php


if($url=="http://$host/control-stock.php?recordIDIs=".$row_datosstock3['ing_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" onClick=" window.location.href='control-stock.php?recordIDIs=<?php echo $row_datosstock3['ing_codigo']; ?>'"><th class="ng-binding "></th><td><p class="ng-binding "><?php echo $row_datosstock3['ing_nombre']; ?></p></td>
<td><strong class="ng-binding "><?php if (isset($row_datosstock3["ing_stocktotal"]) ) { ?>
<?php echo ROUND($row_datosstock3['ing_stocktotal'], 3); ?> <?php echo ObtenerNombreUnidad($row_datosstock3['uni_codigo']); ?>
<?php }
else{
?>
<?php echo "-"; ?>
   <?php }?>
</strong></td>
<td><!-- ngIf: product.proportions.length --> <!-- ngIf: !product.proportions.length --><strong class="status-label ng-binding  ng-scope " ng-if="!product.proportions.length"><?php if (isset($row_datosstock3["ing_stocktotal"]) ) { ?>
<?php echo ROUND($row_datosstock3['ing_stocktotal'], 3); ?> <?php echo ObtenerNombreUnidad($row_datosstock3['uni_codigo']); ?>
<?php }
else{
?>
<?php echo "-"; ?>
   <?php }?></strong><!-- end ngIf: !product.proportions.length --></td></tr>
    <?php } while ($row_datosstock3 = mysql_fetch_assoc($datosstock3)); }
    else  echo  "" ?>
  <!-- end ngRepeat: product in products | orderBy: "name" --><!-- end ngRepeat: product in products | orderBy: "name" --></tbody></table></ert-stock-products-table>



  <!-- end ngIf: products.length --><!-- ngIf: ingredients.length --></div></div></div></main>



<?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>
<?php 
if (isset($_REQUEST['recordIDs'])) {
$_GET['recordIDs']; 
} else {
$_GET['recordIDs']= "";
}
?>
<?php 
if (isset($_REQUEST['recordIDIs'])) {
$_GET['recordIDIs']; 
} else {
$_GET['recordIDIs']= "";
}
?>

  <?php
 if ($_GET["recordID"]=="" && $_GET["recordIDs"]=="" && $_GET["recordIDIs"]=="")
{
?>
  <div id="div-resultsstock"><aside ui-view="" class="ng-scope "><ert-select-item-clarification class="ng-isolate-scope "><div class="content"><p class="help-select-item"><span class="icon icon-caret-left"></span> <span class="ng-binding ">Selecciona un ítem del listado</span></p></div></ert-select-item-clarification></aside></div></div>
<?php
}
?>
  <?php
 if ($_GET["recordID"]!="")
{
?>
  <?php include("stock-editar.php"); ?>
  <?php
}
?>
  <?php
 if ($_GET["recordIDs"]!="")
{
?>
  <?php include("stock-editarplatos.php"); ?>
  <?php
}
?>
  <?php
 if ($_GET["recordIDIs"]!="")
{
?>
  <?php include("stock-editaringredientes.php"); ?>
  <?php
}
?>


  <?php include("includes/prepie.php"); ?>

<script src="bootstrap/js/jquery-1.11.3.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
mysql_free_result($datosstock);
?>
