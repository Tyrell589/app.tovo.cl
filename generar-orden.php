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
 // formateo el carrito temporal
           unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal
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



$varDato_datosmesas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmesas = $_GET["recordID"];
}




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = sprintf("SELECT * FROM mesa WHERE mesa.mes_codigo = %s", GetSQLValueString($varDato_datosmesas, "int"));
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);

$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE  orden.ord_estado!=1   AND orden.mes_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO documento (doc_tipodocumento, doc_tipopago, doc_tipopago2, doc_tipopago3, doc_tipopago4, doc_tipopago5, doc_tipopago6, doc_tipopago7, doc_tipopago8, doc_tipopago9, doc_tipopago10, doc_tipopago11, doc_tipopago12, doc_tipopago13, doc_tipopago14, doc_tipopago15, ord_codigo, doc_serie, doc_numero, doc_fecha) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['doc_tipodocumento'], "int"),
                       GetSQLValueString($_POST['doc_tipopago'], "int"),
                       GetSQLValueString($_POST['doc_tipopago2'], "int"),
                       GetSQLValueString($_POST['doc_tipopago3'], "int"),
                       GetSQLValueString($_POST['doc_tipopago4'], "int"),
                       GetSQLValueString($_POST['doc_tipopago5'], "int"),
                       GetSQLValueString($_POST['doc_tipopago6'], "int"),
                       GetSQLValueString($_POST['doc_tipopago7'], "int"),
                       GetSQLValueString($_POST['doc_tipopago8'], "int"),
                       GetSQLValueString($_POST['doc_tipopago9'], "int"),
                       GetSQLValueString($_POST['doc_tipopago10'], "int"),
                       GetSQLValueString($_POST['doc_tipopago11'], "int"),
                       GetSQLValueString($_POST['doc_tipopago12'], "int"),
                       GetSQLValueString($_POST['doc_tipopago13'], "int"),
                       GetSQLValueString($_POST['doc_tipopago14'], "int"),
                       GetSQLValueString($_POST['doc_tipopago15'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"),
                       GetSQLValueString($_POST['doc_serie'], "int"),
                       GetSQLValueString($_POST['doc_numero'], "int"),
                       GetSQLValueString($_POST['doc_fecha'], "date"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL, $conexion_restaurant) or die(mysql_error());

$registro = mysql_query("SELECT * FROM orden where ord_codigo='".$_POST['ord_codigo']."'");
if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $deliveryind = $registro2['ord_delivery'];
$mostradorind = $registro2['ord_mostrador'];


if($deliveryind ==1) 
            { 
$updateGoTo = "delivery.php?recordID=".$_POST['ord_codigo']."";

  header(sprintf("Location: %s", $updateGoTo));
            } 
            else if($mostradorind ==1) 
            { 
$updateGoTo = "mostrador.php?recordID=".$_POST['ord_codigo']."";

  header(sprintf("Location: %s", $updateGoTo));
            } 
            else
            
            { 


$updateGoTo = "./";

  header(sprintf("Location: %s", $updateGoTo));
            } 


}
}

}
if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form2")) {

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatitos   = "SELECT * FROM plato WHERE pla_codigo='".$_POST['pla_codigo']."' and pla_estado=1";
$datosplatitos  = mysql_query($query_datosplatitos , $conexion_restaurant) or die(mysql_error());
$row_datosplatitos  = mysql_fetch_assoc($datosplatitos );
$totalRows_datosplatitos  = mysql_num_rows($datosplatitos );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$_POST['pla_codigo']."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$_POST['pla_codigo']."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenor2  = mysql_query($query_datosingredientesproductomenor2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor2  = mysql_fetch_assoc($datosingredientesproductomenor2 );
$totalRows_datosingredientesproductomenor2  = mysql_num_rows($datosingredientesproductomenor2 );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorcal   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$_POST['pla_codigo']."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenorcal  = mysql_query($query_datosingredientesproductomenorcal , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorcal  = mysql_fetch_assoc($datosingredientesproductomenorcal );
$totalRows_datosingredientesproductomenorcal  = mysql_num_rows($datosingredientesproductomenorcal );

if($row_datosplatitos['pla_stocktotal']>=$_POST['orp_cantidad'] or  $_POST['pla_vender']==1  or  $row_datosplatitos['pla_control']==0 && $row_datosplatitos['pla_stocktotal']!=NULL or $row_datosingredientesproductomenor2['ing_stocktotal']>0 OR  $row_datosplatitos['pla_control']==0 && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$_POST['orp_cantidad']  OR  $row_datosplatitos['pla_control']==0 or $totalRows_datosingredientesproductomenor2<=0  && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$_POST['orp_cantidad'] OR  $row_datosplatitos['pla_control']==0) {



//$index = 1;
//while($index <= 3){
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

// $index++;}




    $insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo,pla_codigo, usu_codigo, ord_codigo, mos_control) VALUES (%s, %s, %s,%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['mos_tipo'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior'], "int"),
                       GetSQLValueString($_POST['mos_stockactual']-$_POST['orp_cantidad'], "int"),
                       GetSQLValueString(-$_POST['orp_cantidad'], "int"),
                       GetSQLValueString($_POST['mos_fecha'], "date"),
                       GetSQLValueString($_POST['beb_codigo'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"),
                       GetSQLValueString($_POST['mos_control'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());

//$sqlopm = mysql_query("UPDATE ordenproductomenu SET flg_del=1 WHERE opm_codigo='".$_POST['opm_codigo']."'");

 $sqlopm=mysql_query("UPDATE ordenproductomenu SET flg_del=1  WHERE pla_codigo='".$_POST['pla_codigo']."' and ord_codigo='".$_POST['ord_codigo']."' and  opm_codigo='".$_POST['opm_codigo']."'");


$sqli=mysql_query("UPDATE bebida SET beb_stocktotal= beb_stocktotal- '".$_POST['orp_cantidad']."'  WHERE beb_codigo='".$_POST['beb_codigo']."' and beb_control=1");

  $sqlii=mysql_query("UPDATE plato SET pla_stocktotal= pla_stocktotal- '".$_POST['orp_cantidad']."'  WHERE pla_codigo='".$_POST['pla_codigo']."' and pla_control=1");

  $id_pla = $_POST['pla_codigo'];
$plastock = $_POST['orp_cantidad'];
$tipo = $_POST['mos_tipo'];
$fecha = $_POST['mos_fecha'];
$id_usuario = $_POST['usu_codigo'];
$id_ordene = $_POST['ord_codigo'];


$registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='$id_pla' and ing_control=1");


if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$actual = $registro2['ing_stocktotal'];
$minimo = $registro2['ing_stockminimo'];
$nombreing = $registro2['ing_nombre'];
$codigounidad = $registro2['uni_codigo'];
$actuali = $anterior-($anterior+(($plastock*$cantidad/1)-$actual));
$diferencia= ($plastock*$cantidad/1)*-1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo, ord_codigo) VALUES ('$tipo','$anterior', '$actuali', '$diferencia', '$fecha', '$id_ingre', '$id_usuario','$id_ordene')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal- '".($plastock*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");



if($actual- ($plastock*$cantidad/1)<$minimo  ) 
            { 

                            $fecha = date("Y/m/d H:i:s");
    $sql = "INSERT INTO mensaje (men_leido,men_fecha,men_asunto,men_texto,cod_ingre) VALUES ('no','".$fecha."','  
Se está agotando ".$nombreing."','Queremos comunicarte que el producto <strong>".$nombreing."</strong> está próximo a agotarse, solo quedan <strong>".($actuali)." ".ObtenerNombreUnidad($codigounidad)."</strong>.','".$id_ingre."')";
    mysql_query($sql,$conexion_restaurant);
            } 
            else
            { 

            } 


}
}else{
 
}  
  $insertGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";
  
  
  header(sprintf("Location: %s", $insertGoTo));

}
else
{



   echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form' action='javascript: return false' class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Sin disponibilidad suficiente.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><p ng-message='product_not_available' class='ng-scope '></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat='error in errors.product_not_available' class='ng-binding  ng-scope '><strong class='ng-binding '>".ObtenerNombreProducto($_POST['pla_codigo']).": </strong>".((isset($row_datosplatitos['pla_stocktotal']))?(''.$row_datosplatitos['pla_stocktotal'].''):(''.((isset($row_datosingredientesproductomenorcal['ing_codigo']))?(''.intval(@($row_datosingredientesproductomenorcal['ing_stocktotal']/$row_datosingredientesproductomenorcal['ipr_cantidad'])).''):(''.intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])).'')).''))." unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><button class='button button-action ng-isolate-scope ' data-dismiss='modal' aria-hidden='true' id='desaparecer' style='margin: 13px;'>Aceptar</button></div></form></div></div></ert-alert-dialog>";
}

}

// $insertGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";


if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form3")) {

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

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_POST['beb_codigo']."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenor2  = mysql_query($query_datosingredientesproductomenor2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor2  = mysql_fetch_assoc($datosingredientesproductomenor2 );
$totalRows_datosingredientesproductomenor2  = mysql_num_rows($datosingredientesproductomenor2 );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorcal   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$_POST['beb_codigo']."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenorcal  = mysql_query($query_datosingredientesproductomenorcal , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorcal  = mysql_fetch_assoc($datosingredientesproductomenorcal );
$totalRows_datosingredientesproductomenorcal  = mysql_num_rows($datosingredientesproductomenorcal );


  if($row_datosbebiditas['beb_stocktotal']>=$_POST['orp_cantidad'] or  $_POST['beb_vender']==1 or  $row_datosbebiditas['beb_control']==0 && $row_datosbebiditas['beb_stocktotal']!=NULL or $row_datosingredientesproductomenor2['ing_stocktotal']>0 OR  $row_datosbebiditas['beb_control']==0 && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$_POST['orp_cantidad'] OR  $row_datosbebiditas['beb_control']==0 or $totalRows_datosingredientesproductomenor2<=0  && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$_POST['orp_cantidad'] OR  $row_datosbebiditas['beb_control']==0) {

 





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


    $insertSQL1 = sprintf("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo,pla_codigo, usu_codigo, ord_codigo, mos_control) VALUES (%s, %s, %s,%s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['mos_tipo'], "int"),
                       GetSQLValueString($_POST['mos_stockanterior'], "int"),
                       GetSQLValueString($_POST['mos_stockactual']-$_POST['orp_cantidad'], "int"),
                       GetSQLValueString(-$_POST['orp_cantidad'], "int"),
                       GetSQLValueString($_POST['mos_fecha'], "date"),
                       GetSQLValueString($_POST['beb_codigo'], "int"),
                       GetSQLValueString($_POST['pla_codigo'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"),
                       GetSQLValueString($_POST['mos_control'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQL1, $conexion_restaurant) or die(mysql_error());
  
//$sqlopm=mysql_query("UPDATE ordenproductomenu SET flg_del=1  WHERE beb_codigo='".$_POST['beb_codigo']."' and ord_codigo='".$_POST['ord_codigo']."'");

 $sqlopm=mysql_query("UPDATE ordenproductomenu SET flg_del=1  WHERE beb_codigo='".$_POST['beb_codigo']."' and ord_codigo='".$_POST['ord_codigo']."' and  opm_codigo='".$_POST['opm_codigo']."'");

$sqli=mysql_query("UPDATE bebida SET beb_stocktotal= beb_stocktotal- '".$_POST['orp_cantidad']."'  WHERE beb_codigo='".$_POST['beb_codigo']."' and beb_control=1");

$sqlii=mysql_query("UPDATE plato SET pla_stocktotal= pla_stocktotal- '".$_POST['orp_cantidad']."'  WHERE pla_codigo='".$_POST['pla_codigo']."' and pla_control=1");

  $id_beb = $_POST['beb_codigo'];
$bebstock = $_POST['orp_cantidad'];
$tipo = $_POST['mos_tipo'];
$fecha = $_POST['mos_fecha'];
$id_usuario = $_POST['usu_codigo'];
$id_ordene = $_POST['ord_codigo'];
$registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$id_beb' and ing_control=1");


if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$minimo = $registro2['ing_stockminimo'];
$nombreing = $registro2['ing_nombre'];
$codigounidad = $registro2['uni_codigo'];
$actual = $registro2['ing_stocktotal'];
$actuali = $anterior-($anterior+(($bebstock*$cantidad/1)-$actual));
$diferencia= ($bebstock*$cantidad/1)*-1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo, ord_codigo) VALUES ('$tipo','$anterior', '$actuali', '$diferencia', '$fecha', '$id_ingre', '$id_usuario','$id_ordene')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal- '".($bebstock*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");

if($actual- ($bebstock*$cantidad/1)<$minimo  ) 
            { 
  
                            $fecha = date("Y/m/d H:i:s");
    $sql = "INSERT INTO mensaje (men_leido,men_fecha,men_asunto,men_texto,cod_ingre) VALUES ('no','".$fecha."','  
Se está agotando ".$nombreing."','Queremos comunicarte que el producto <strong>".$nombreing."</strong> está próximo a agotarse, solo quedan <strong>".($actuali)." ".ObtenerNombreUnidad($codigounidad)."</strong>.','".$id_ingre."')";
    mysql_query($sql,$conexion_restaurant);
            } 
            else
            { 

            } 


}
}else{
 
}  
  $insertGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";
  
  
  header(sprintf("Location: %s", $insertGoTo));

}
else
{



  echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form' action='javascript: return false' class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Sin disponibilidad suficiente.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><p ng-message='product_not_available' class='ng-scope '></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat='error in errors.product_not_available' class='ng-binding  ng-scope '><strong class='ng-binding '>".ObtenerNombreBebida($_POST['beb_codigo']).": </strong>".((isset($row_datosbebiditas['beb_stocktotal']))?(''.$row_datosbebiditas['beb_stocktotal'].''):(''.((isset($row_datosingredientesproductomenorcal['ing_codigo']))?(''.intval(@($row_datosingredientesproductomenorcal['ing_stocktotal']/$row_datosingredientesproductomenorcal['ipr_cantidad'])).''):(''.intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])).'')).''))." unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><button class='button button-action ng-isolate-scope ' data-dismiss='modal' aria-hidden='true' id='desaparecer' style='margin: 13px;'>Aceptar</button></div></form></div></div></ert-alert-dialog>";
}

}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE orden SET ord_estado=%s, ord_total=%s, ord_propina=%s, ord_fechacierre=%s, ord_tipopago='".$_POST['doc_tipopago']."', ord_tipopago2=%s, ord_tipopago3=%s, ord_tipopago4=%s, ord_tipopago5=%s, ord_tipopago6=%s, ord_tipopago7=%s, ord_tipopago8=%s, ord_tipopago9=%s, ord_tipopago10=%s, ord_tipopago11=%s, ord_tipopago12=%s, ord_tipopago13=%s, ord_tipopago14=%s, ord_tipopago15=%s, ord_tipopagoprop=%s, ord_totalpago1=%s, ord_totalpago2=%s, ord_totalpago3=%s, ord_totalpago4=%s, ord_totalpago5=%s, ord_totalpago6=%s, ord_totalpago7=%s, ord_totalpago8=%s, ord_totalpago9=%s, ord_totalpago10=%s, ord_totalpago11=%s, ord_totalpago12=%s, ord_totalpago13=%s, ord_totalpago14=%s, ord_totalpago15=%s, ord_estadodelivery=%s, ord_estadomostrador=%s   WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['ord_estado'], "text"),
                       GetSQLValueString($_POST['ord_total'], "double"),
                       GetSQLValueString($_POST['ord_propina'], "double"),
                       GetSQLValueString($_POST['ord_fechacierre'], "date"),
                       GetSQLValueString($_POST['doc_tipopago2'], "int"),
                       GetSQLValueString($_POST['doc_tipopago3'], "int"),
                       GetSQLValueString($_POST['doc_tipopago4'], "int"),
                       GetSQLValueString($_POST['doc_tipopago5'], "int"),
                       GetSQLValueString($_POST['doc_tipopago6'], "int"),
                       GetSQLValueString($_POST['doc_tipopago7'], "int"),
                       GetSQLValueString($_POST['doc_tipopago8'], "int"),
                       GetSQLValueString($_POST['doc_tipopago9'], "int"),
                       GetSQLValueString($_POST['doc_tipopago10'], "int"),
                       GetSQLValueString($_POST['doc_tipopago11'], "int"),
                       GetSQLValueString($_POST['doc_tipopago12'], "int"),
                       GetSQLValueString($_POST['doc_tipopago13'], "int"),
                       GetSQLValueString($_POST['doc_tipopago14'], "int"),
                       GetSQLValueString($_POST['doc_tipopago15'], "int"),
                        GetSQLValueString($_POST['ord_tipopagoprop'], "int"),
                     GetSQLValueString((($_POST['ord_totalpago1']-($_POST['ord_totalpago1']-$_POST['ord_total']))-$_POST['ord_totalpago2']-$_POST['ord_totalpago3']-$_POST['ord_totalpago4']-$_POST['ord_totalpago5']-$_POST['ord_totalpago6']-$_POST['ord_totalpago7']-$_POST['ord_totalpago8']-$_POST['ord_totalpago9']-$_POST['ord_totalpago10']-$_POST['ord_totalpago11']-$_POST['ord_totalpago12']-$_POST['ord_totalpago13']-$_POST['ord_totalpago14']-$_POST['ord_totalpago15']), "double"),
                         GetSQLValueString($_POST['ord_totalpago2'], "double"),
                         GetSQLValueString($_POST['ord_totalpago3'], "double"),
                         GetSQLValueString($_POST['ord_totalpago4'], "double"),
                         GetSQLValueString($_POST['ord_totalpago5'], "double"),
                         GetSQLValueString($_POST['ord_totalpago6'], "double"),
                         GetSQLValueString($_POST['ord_totalpago7'], "double"),
                         GetSQLValueString($_POST['ord_totalpago8'], "double"),
                         GetSQLValueString($_POST['ord_totalpago9'], "double"),
                         GetSQLValueString($_POST['ord_totalpago10'], "double"),
                         GetSQLValueString($_POST['ord_totalpago11'], "double"),
                         GetSQLValueString($_POST['ord_totalpago12'], "double"),
                         GetSQLValueString($_POST['ord_totalpago13'], "double"),
                         GetSQLValueString($_POST['ord_totalpago14'], "double"),
                         GetSQLValueString($_POST['ord_totalpago15'], "double"),
                          GetSQLValueString($_POST['ord_estadodelivery'], "int"),
                           GetSQLValueString($_POST['ord_estadomostrador'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  
   $sql="UPDATE ordenproducto SET orp_estado=1 WHERE ord_codigo='".$_POST['ord_codigo']."'";
mysql_query($sql, $conexion_restaurant) or die(mysql_error());

 $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=0 WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());

  

$registro = mysql_query("SELECT * FROM orden where ord_codigo='".$_POST['ord_codigo']."'");
if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $deliveryind = $registro2['ord_delivery'];
    $mostradorind = $registro2['ord_mostrador'];


if($deliveryind ==1) 
            { 
$updateGoTo = "delivery.php?recordID=".$_POST['ord_codigo']."";

  header(sprintf("Location: %s", $updateGoTo));
            } 
            else  if($mostradorind ==1) 
            { 
$updateGoTo = "mostrador.php?recordID=".$_POST['ord_codigo']."";

  header(sprintf("Location: %s", $updateGoTo));
            } 
            else
            
            { 


$updateGoTo = "./";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
            } 


}

}

}
if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form4")) {
  $updateSQL = sprintf("UPDATE orden SET ord_descuento=%s, ord_porcentaje=%s WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['ord_descuento'], "double"),
                       GetSQLValueString($_POST['ord_porcentaje'], "double"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  


  $updateGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "formeditadelivery")) {
  $updateSQL = sprintf("UPDATE orden SET ord_timedelivery=%s, usu_codigo=%s, ord_costoenvio=%s WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['ord_timedelivery'], "int"),
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_costoenvio'], "double"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  



}


//EDITA LA INFORMACION DE LA ORDEN
if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "formeditorden")) {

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
$query_datosordenqry = sprintf("SELECT * FROM usuario WHERE usuario.usu_estado=1 and usuario.usu_codigo!='".$_SESSION['MM_IdUsuario']."'   AND usuario.usu_codigo= %s",GetSQLValueString($varDato_datosordenqry, "int"));
$datosordenqry = mysql_query($query_datosordenqry, $conexion_restaurant) or die(mysql_error());
$row_datosordenqry = mysql_fetch_assoc($datosordenqry);
$totalRows_datosordenqry = mysql_num_rows($datosordenqry);
  if(  $row_datosordenqry["usu_pin"]!=$_POST['usu_pin'] ) {

 
  echo "<link href='css/app.css' rel='stylesheet'><link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='confirm ng-isolate-scope '><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>PIN de Autorización</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Usuario no autorizado</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";



}
elseif(  $row_datosordenqry["usu_pin"]==$_POST['usu_pin'] ) {
{


  $updateSQL = sprintf("UPDATE orden SET  usu_codigo=%s, ord_personas=%s, ord_comentario=%s, cli_codigo=%s   WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString($_POST['ord_personas'], "int"),
                       GetSQLValueString($_POST['ord_comentario'], "text"),
                       GetSQLValueString($_POST['cli_codigo'], "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  
   $sql="UPDATE ordenproducto SET usu_codigo='".$_POST['usu_codigo']."' WHERE ord_codigo='".$_POST['ord_codigo']."'";
mysql_query($sql, $conexion_restaurant) or die(mysql_error());

 $sSQL="UPDATE  mesa SET mes_personas='".$_POST['ord_personas']."', usu_codigo='".$_POST['usu_codigo']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());




  $updateGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}
//VALIDA SI EL USUARIO INGRESADO TIENE PIN
 } 
}
//TERMINA EDITA LA INFORMACION DE LA ORDEN

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "formeditordenmovermesa")) {
//VALIDA SI EL USUARIO INGRESADO TIENE PIN
$varDato_datosordenqry = "0";
$varDato_datosordenpin = "0";
if (isset($_POST['mes_codigo'])) {
  $varDato_datosordenqry = ObtenerUsuarioMesa($_POST['mes_codigo']);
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
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";



}
elseif(  $row_datosordenqry["usu_pin"]==$_POST['usu_pin'] ) {
{

//MUEVE LA MESA CUANDO LA MESA ESTA OCUPADA O PAGANDO
  if(ObtenerEstadoMesa($_POST['mes_codigo'])==0 or ObtenerEstadoMesa($_POST['mes_codigo'])==2) {
  
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordene = "SELECT * FROM orden WHERE  orden.ord_estado!=1   AND orden.mes_codigo= '".$_POST['mes_codigo']."'";
$datosordene = mysql_query($query_datosordene, $conexion_restaurant) or die(mysql_error());
$row_datosordene = mysql_fetch_assoc($datosordene);
$totalRows_datosordene = mysql_num_rows($datosordene);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorpdescripcion = "SELECT orp_descripcion FROM ordenproducto WHERE  ordenproducto.mes_codigo= '".$_GET['recordID']."'";
$datosorpdescripcion = mysql_query($query_datosorpdescripcion, $conexion_restaurant) or die(mysql_error());
$row_datosorpdescripcion = mysql_fetch_assoc($datosorpdescripcion);
$totalRows_datosorpdescripcion = mysql_num_rows($datosorpdescripcion);

// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");
$hoy = date("Y/m/d H:i:s");     

$hoymuestra = date("d/m/Y H:i");  


  $updateSQL = sprintf("UPDATE orden SET  ord_comentario=%s, ord_estado=%s, ord_fechacierre=%s, ord_tipopago=%s, ord_tipopago2=%s, ord_totalpago1=%s, ord_mostrador=%s, flg_del=%s   WHERE ord_codigo=%s",
                       GetSQLValueString("Mezclado a mesa ".ObtenerNumeroMesa($_POST['mes_codigo'])."", "text"),
                        GetSQLValueString(1, "int"),
                        GetSQLValueString($hoy, "date"),
                        GetSQLValueString(0, "int"),
                        GetSQLValueString(0, "int"),
                          GetSQLValueString(0.00, "double"),
                           GetSQLValueString(0, "int"),
                             GetSQLValueString(0, "int"),
                       GetSQLValueString($row_datosorden['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  
   $sql="UPDATE ordenproducto SET mes_codigo='".$_POST['mes_codigo']."', ord_codigo='".$row_datosordene['ord_codigo']."', orp_descripcion = CONCAT('".$row_datosorpdescripcion['orp_descripcion']."',' ', '- Viene de mesa ".ObtenerNumeroMesa($_GET['recordID']).".') WHERE ord_codigo='".$_POST['ord_codigo']."'";
mysql_query($sql, $conexion_restaurant) or die(mysql_error());


 $sSQL1="UPDATE  mesa SET  mes_personas='".$row_datosmesas['mes_personas']."'+'".$row_datosordene['ord_personas']."',usu_codigo='".$row_datosmesas['usu_codigo']."' WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());


 $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=NULL WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());

 $sSQL2="UPDATE  orden SET usu_codigo='".$row_datosmesas['usu_codigo']."', ord_personas='".$row_datosmesas['mes_personas']."'+'".$row_datosordene['ord_personas']."' WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());


  $updateGoTo = "generar-orden.php?recordID=".$_POST['mes_codigo']."";
 
  header(sprintf("Location: %s", $updateGoTo));


}
  else
{ 
  //ACTUALIZA CUANDO LA MESA ESTA LIBRE.
  $updateSQL = sprintf("UPDATE orden SET  mes_codigo=%s,ord_mostrador=%s   WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['mes_codigo'], "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());

  
   $sql="UPDATE ordenproducto SET mes_codigo='".$_POST['mes_codigo']."' WHERE ord_codigo='".$_POST['ord_codigo']."'";
mysql_query($sql, $conexion_restaurant) or die(mysql_error());


 $sSQL1="UPDATE  mesa SET mes_estado=0, mes_personas='".$row_datosmesas['mes_personas']."',usu_codigo='".$row_datosmesas['usu_codigo']."' WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());


 $sSQL="UPDATE  mesa SET mes_estado=1, mes_personas=NULL, usu_codigo=NULL WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());



  $updateGoTo = "generar-orden.php?recordID=".$_POST['mes_codigo']."";
 
  header(sprintf("Location: %s", $updateGoTo));

} 
} 
//VALIDA SI EL USUARIO INGRESADO TIENE PIN
 } 
}




//INICIO MODULO DE SEPARAR MESA 14-01-2024
include('Connections/conexion.php');
  //////////////////////// PRESIONAR EL BOTÓN //////////////////////////
        if(isset($_POST['formeditordensepararmesa'])){
//VALIDA SI EL USUARIO INGRESADO TIENE PIN
$varDato_datosordenqry = "0";
$varDato_datosordenpin = "0";
if (isset($_POST['mes_codigo'])) {
 $varDato_datosordenqry = ObtenerUsuarioMesa($_POST['mes_codigo']);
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
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";



}
elseif(  $row_datosordenqry["usu_pin"]==$_POST['usu_pin'] ) {
{



//MUEVE LA MESA CUANDO LA MESA ESTA OCUPADA O PAGANDO Y NO HAY REGISTROS EN CARRITO 
  if(ObtenerEstadoMesa($_POST['mes_codigo'])==0 && isset($_POST['nada_item']) && isset($_POST['formeditordensepararmesa']) or ObtenerEstadoMesa($_POST['mes_codigo'])==2  && isset($_POST['nada_item']) && isset($_POST['formeditordensepararmesa'])) {
  
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordene = "SELECT * FROM orden WHERE  orden.ord_estado!=1   AND orden.mes_codigo= '".$_POST['mes_codigo']."'";
$datosordene = mysql_query($query_datosordene, $conexion_restaurant) or die(mysql_error());
$row_datosordene = mysql_fetch_assoc($datosordene);
$totalRows_datosordene = mysql_num_rows($datosordene);





  $updateSQL = sprintf("UPDATE orden SET  usu_codigo=%s, ord_fecha=%s, ord_hora=%s, ord_personas=%s, ord_comentario=%s,cli_codigo=%s, ord_estado=%s,ord_mostrador=%s    WHERE mes_codigo=%s and ord_estado!=1 and ord_codigo='".$row_datosordene['ord_codigo']."'",
                               GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(date("H:i:s"), "date"),
                       GetSQLValueString($row_datosordene['ord_personas']+$_POST['ord_personas'], "int"),
                        GetSQLValueString("Mezclado a mesa ".ObtenerNumeroMesa($_POST['mes_codigo'])." desde mesa ".ObtenerNumeroMesa($_GET['recordID']).".", "text"),
                        GetSQLValueString($_POST['cli_codigo'], "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($_POST['mes_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result12 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());



  

//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS

 $sSQL="UPDATE  mesa SET  mes_personas='".$row_datosordene['ord_personas']."'+'".$_POST['ord_personas']."',usu_codigo='".$_POST['usu_codigo']."'  WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());
//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS
//ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS
 $sSQL1="UPDATE  mesa SET  mes_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());


 $sSQL2="UPDATE  orden SET ord_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());
  //ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS




  $updateGoTo = "generar-orden.php?recordID=".$_POST['mes_codigo']."";
 
  header(sprintf("Location: %s", $updateGoTo));


}
  else
{ 

  //////////////////////// SI NO EXISTE ARRAY EJECUTA ESTE QUERY //////////////////////////
        if(isset($_POST['formeditordensepararmesa']) && isset($_POST['nada_item']) && ObtenerEstadoMesa($_POST['mes_codigo'])==1) {


//EDITA LA INFORMACION DE LA ORDEN
//INSERTA NUEVA ORDEN AL NO TENER NINGUN PRODUCTO EN LA LISTA DE PEDIDOS  
    $insertSQLneword = sprintf("INSERT INTO orden (usu_codigo, ord_fecha, ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado,ord_mostrador, mes_codigo) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(date("H:i:s"), "date"),
                       GetSQLValueString($_POST['ord_personas'], "int"),
                        GetSQLValueString("Viene de mesa ".ObtenerNumeroMesa($_GET['recordID']).".", "text"),
                        GetSQLValueString($_POST['cli_codigo'], "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($_POST['mes_codigo'], "int"));
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($insertSQLneword, $conexion_restaurant) or die(mysql_error());
 //INSERTA NUEVA ORDEN AL NO TENER NINGUN PRODUCTO EN LA LISTA DE PEDIDOS 

  

//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS
$sql="UPDATE ordenproducto SET mes_codigo='".$_POST['mes_codigo']."' WHERE ord_codigo='".$_POST['ord_codigo']."'";
mysql_query($sql, $conexion_restaurant) or die(mysql_error());


 $sSQL1="UPDATE  mesa SET mes_estado=0, mes_personas='".$_POST['ord_personas']."',usu_codigo='".$_POST['usu_codigo']."' WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());
//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS

//ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS
 $sSQL="UPDATE  mesa SET  mes_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());
 $sSQL2="UPDATE  orden SET ord_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());
  //ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS


  $updateGoTo = "generar-orden.php?recordID=".$_POST['mes_codigo']."";
 
  header(sprintf("Location: %s", $updateGoTo));


}
  else
{ 



   

     //   $items1 = ($_POST['usu_codigo']);
        $items2 = ($_POST['ord_codigo']);
        $items3 = ($_POST['pla_codigo']);
        $items4 = ($_POST['beb_codigo']);
        $items5 = ($_POST['orp_cantidad']);
       // $items6 = ($_POST['ord_personas']);
      //  $items7 = ($_POST['cli_codigo']);
        $items8 = ($_POST['orp_estado']);
        $items9 = ($_POST['orp_fechaagregado']);
     //   $items10= ($_POST['mes_codigo']);
        $items11= ($_POST['mos_tipo']);
        $items12= ($_POST['mos_stockanterior']);
        $items13= ($_POST['mos_fecha']);
        $items14= ($_POST['mos_control']);
        $items15= ($_POST['pla_vender']);
        $items16= ($_POST['beb_vender']);
        $items17 = ($_POST['orp_precio']);

        while(true) {

            //// RECUPERAR LOS VALORES DE LOS ARREGLOS ////////
    ///////////// SEPARAR VALORES DE ARRAYS////////////////////)
         //   $item1 = current($items1);
            $item2 = current($items2);
            $item3 = current($items3);
            $item4 = current($items4);
            $item5 = current($items5);
        //    $item6 = current($items6);
          //  $item7 = current($items7);
            $item8 = current($items8);
            $item9 = current($items9);
        //    $item10 = current($items10);
            $item11 = current($items11);
            $item12 = current($items12);
            $item13 = current($items13);
            $item14 = current($items14);
            $item15 = current($items15);
            $item16 = current($items16);
            $item17 = current($items17);


if (empty($item8) && empty($item17) ) {


    unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal

                      // Up! Next Value

  echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Error desconocido. Por favor, revise su conexión a internet o póngase en contacto con el departamento de soporte.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>"; 

     /*SE AGREGA UNA ACTUALIZACION PARA QUE ELIMINE PRODUCTOS EN 0 */
$sqlis=mysql_query("DELETE FROM ordenproducto  where orp_cantidad<=0");

 /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA 11/04/2021*/
   $updateGoTo = "generar-orden.php?recordID=".$_POST['mes_codigo']."";
 
  header(sprintf("Location: %s", $updateGoTo));
   /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA*/

          // formateo el carrito temporal
           unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal


                      // Up! Next Value
       //     $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
            $item5 = next( $items5 );
          //  $item6 = next( $items6 );
         //   $item7 = next( $items7 );
            $item8 = next( $items8 );
            $item9 = next( $items9 );
         //   $item10 = next( $items10 ); 
            $item11 = next($items11);
            $item12 = next($items12);
            $item13 = next($items13);
            $item14 = next($items14);
            $item15 = next($items15);
            $item16 = next($items16);
            $item17 = next($items17);
            
            // Check terminator
            if( $item2 === false && $item3 === false && $item4 === false && $item5 === false   && $item8 === false && $item9 === false && $item11 === false && $item12 === false && $item13 === false && $item14 === false && $item15 === false && $item16 === false && $item17 === false) break; 
            
  }else{
 //////// PRIMERO VALIDO SI EXISTEN PRODUCTOS BEBIDAS CON STOCK DISPONIBLE////////////////



            ////// ASIGNARLOS A VARIABLES ///////////////////
          //  $usu_codigo=(( $item1 !== false) ? $item1 : ", &nbsp;");
            $ord_codigo=(( $item2 !== false) ? $item2 : ", &nbsp;");
            $pla_codigo=(( $item3 !== false) ? $item3 : ", &nbsp;");
            $beb_codigo=(( $item4 !== false) ? $item4 : ", &nbsp;");
            $orp_cantidad=(( $item5 !== false) ? $item5 : ", &nbsp;");
         //   $ord_personas=(( $item6 !== false) ? $item6 : ", &nbsp;");
          //  $cli_codigo=(( $item7 !== false) ? $item7 : ", &nbsp;");
            $orp_estado=(( $item8 !== false) ? $item8 : ", &nbsp;");
            $orp_fechaagregado=(( $item9 !== false) ? $item9 : ", &nbsp;");
           // $mes_codigo=(( $item10 !== false) ? $item10 : ", &nbsp;");
            //vALORES PARA MOVIMIENTOS STOCK
            $mos_tipo=(( $item11 !== false) ? $item11 : ", &nbsp;");
            $mos_stockanterior=(( $item12 !== false) ? $item12 : ", &nbsp;");
            $mos_fecha=(( $item13 !== false) ? $item13 : ", &nbsp;");
            $mos_control=(( $item14 !== false) ? $item14 : ", &nbsp;");
            $pla_vender=(( $item15 !== false) ? $item15 : ", &nbsp;");
            $beb_vender=(( $item16 !== false) ? $item16 : ", &nbsp;");
            $orp_precio=(( $item17 !== false) ? $item17 : ", &nbsp;");
//print_r($item3);


////MUEVE LA MESA CUANDO LA MESA ESTA OCUPADA O PAGANDO Y SI HAY REGISTROS EN CARRITO 
  if(ObtenerEstadoMesa($_POST['mes_codigo'])==0 && !isset($_POST['nada_item']) && isset($_POST['formeditordensepararmesa']) or ObtenerEstadoMesa($_POST['mes_codigo'])==2  && !isset($_POST['nada_item']) && isset($_POST['formeditordensepararmesa'])) {

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordene = "SELECT * FROM orden WHERE  orden.ord_estado!=1   AND orden.mes_codigo= '".$_POST['mes_codigo']."'";
$datosordene = mysql_query($query_datosordene, $conexion_restaurant) or die(mysql_error());
$row_datosordene = mysql_fetch_assoc($datosordene);
$totalRows_datosordene = mysql_num_rows($datosordene);



//ACTUALIZA  ORDEN EXISTENTE 
 $updateSQL = sprintf("UPDATE orden SET  usu_codigo=%s, ord_fecha=%s, ord_hora=%s, ord_personas=%s, ord_comentario=%s,cli_codigo=%s, ord_estado=%s,ord_mostrador=%s    WHERE mes_codigo=%s and ord_estado!=1  and ord_codigo='".$row_datosordene['ord_codigo']."'",
                               GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(date("H:i:s"), "date"),
                       GetSQLValueString($row_datosordene['ord_personas']+$_POST['ord_personas'], "int"),
                        GetSQLValueString("Mezclado a mesa ".ObtenerNumeroMesa($_POST['mes_codigo'])." desde mesa ".ObtenerNumeroMesa($_GET['recordID']).".", "text"),
                        GetSQLValueString($_POST['cli_codigo'], "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($_POST['mes_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
//ACTUALIZA  ORDEN EXISTENTE 

//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS

 $sSQLv="UPDATE  mesa SET  mes_personas='".$row_datosordene['ord_personas']."'+'".$_POST['ord_personas']."',usu_codigo='".$_POST['usu_codigo']."'  WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQLv, $conexion_restaurant) or die(mysql_error());
//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS
//ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS
 $sSQL1v="UPDATE  mesa SET  mes_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL1v, $conexion_restaurant) or die(mysql_error());


 $sSQL2v="UPDATE  orden SET ord_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL2v, $conexion_restaurant) or die(mysql_error());
  //ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS


}
  else
{ 


//INSERTA NUEVA ORDEN AL NO TENER NINGUN PRODUCTO EN LA LISTA DE PEDIDOS  
    $insertSQLnewordr = sprintf("INSERT INTO orden (usu_codigo, ord_fecha, ord_hora, ord_personas, ord_comentario,cli_codigo, ord_estado,ord_mostrador, mes_codigo) VALUES (%s, %s, %s, %s, %s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['usu_codigo'], "int"),
                       GetSQLValueString(date("Y/m/d H:i:s"), "date"),
                       GetSQLValueString(date("H:i:s"), "date"),
                       GetSQLValueString($_POST['ord_personas'], "int"),
                        GetSQLValueString("Viene de mesa ".ObtenerNumeroMesa($_GET['recordID']).".", "text"),
                        GetSQLValueString($_POST['cli_codigo'], "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString(0, "int"),
                       GetSQLValueString($_POST['mes_codigo'], "int"));
  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1b = mysql_query($insertSQLnewordr, $conexion_restaurant) or die(mysql_error());
 //INSERTA NUEVA ORDEN AL NO TENER NINGUN PRODUCTO EN LA LISTA DE PEDIDOS 
}

   



 //// SI BEBIDAS  ESTA EN EL ARRAY EJECUTAS ESTO////// 
///&& ObtenerEstadoMesa($mes_codigo)==1
 if($item3===""    )

        {  

//// CONCATENAR LOS VALORES EN ORDEN PARA SU FUTURA INSERCIÓN ////////
 $registro = mysql_query("SELECT * FROM orden  WHERE mes_codigo='".$_POST['mes_codigo']."'");
 if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
 $ord_codigonuevo = $registro2['ord_codigo'];
}
}


 $valores='("'.$_POST['usu_codigo'].'","'.$ord_codigonuevo.'","'.$beb_codigo.'","'.$orp_cantidad.'","'.$orp_precio*$orp_cantidad.'","Viene de mesa '.ObtenerNumeroMesa($_GET['recordID']).'.","'.$orp_estado.'","'.$orp_fechaagregado.'","'.$_POST['mes_codigo'].'"),';

//////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
$valoresQ= substr($valores, 0, -1);
            
///////// 1 QUERY DE INSERCIÓN ////////////////////////////
 $sql = "INSERT INTO ordenproducto  (usu_codigo, ord_codigo, beb_codigo, orp_cantidad, orp_precio, orp_descripcion, orp_estado,orp_fechaagregado,mes_codigo) 
          VALUES $valoresQ";
$sqlRes=$con->query($sql) or mysql_error();

// 2 ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS
$sSQL1="UPDATE  mesa SET mes_estado=0, mes_personas='".$row_datosordene['ord_personas']."'+'".$_POST['ord_personas']."',usu_codigo='".$_POST['usu_codigo']."' WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());
//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS

// 3 ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS
 $sSQL="UPDATE  mesa SET  mes_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());
 $sSQL2="UPDATE  orden SET ord_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());
  //ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS


 //////// 6 ACTUALIZA STOCK DE INGREDIENTES RELACIONADOS AL PRODUCTO//////
//  $registro = mysql_query("SELECT * FROM ordenproducto  WHERE ord_codigo='".$ord_codigo."'");
//  if(mysql_num_rows($registro)>0){
//   while($registro2 = mysql_fetch_array($registro)){
//  $orp_codigonuevo = $registro2['ord_codigo'];
// }
// }
          $registro = mysql_query("SELECT * FROM ordenproducto  WHERE mes_codigo='".$row_datosmesas['mes_codigo']."' AND ord_codigo='".$ord_codigo."'");
          $registrodelca = mysql_query("SELECT * FROM ordenproducto  WHERE orp_cantidad<=0");
         // $registropla = mysql_query("SELECT * FROM ordenproducto WHERE ord_codigo='".$_POST['ord_codigo']."'");


/// DESCUENTA CANTIDAD DE PRODUCTOS 
if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $orp_codigo = $registro2['orp_codigo'];
$orp_cantidadd = $registro2['orp_cantidad'];
$beb_codigos = $registro2['beb_codigo'];
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
if($orp_cantidad*$orp_cantidadd<=0) {

$sqli=mysql_query("DELETE FROM ordenproducto  where beb_codigo='".$beb_codigo."' and  orp_codigo='".$orp_codigo."' AND ord_codigo='".$ord_codigonuevo."'");

}else  {

$sqli=mysql_query("UPDATE ordenproducto SET orp_cantidad=orp_cantidad -'".$orp_cantidad."', orp_precio=orp_cantidad *'".$orp_precio."' where orp_codigo='".$orp_codigo."' and beb_codigo='".$beb_codigo."'");


}
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
}

}
/// DESCUENTA CANTIDAD DE PRODUCTOS 

   }else  {


}
 //// SI BEBIDAS  ESTA EN EL ARRAY EJECUTAS ESTO////// 

/// ELIMINA PRODUCTOS CUANDO SU CANTIDAD SEA 0 aplica para todo
$sqlis=mysql_query("DELETE FROM ordenproducto  where orp_cantidad<=0");
// if(mysql_num_rows($registrodelca)>0){
//   while($registro3 = mysql_fetch_array($registrodelca)){
// $sqlis=mysql_query("DELETE FROM ordenproducto  where orp_cantidad<=0");
// }
//    }else  {
// $sqlis=mysql_query("DELETE FROM ordenproducto  where orp_cantidad<=0");
// }
/// ELIMINA PRODUCTOS CUANDO SU CANTIDAD SEA 0 

 //// SI PLATOS  ESTA EN EL ARRAY EJECUTAS ESTO////// 
///&& ObtenerEstadoMesa($mes_codigo)==1
 if($item4===""    )

        {  

//// CONCATENAR LOS VALORES EN ORDEN PARA SU FUTURA INSERCIÓN ////////
 $registro = mysql_query("SELECT * FROM orden  WHERE mes_codigo='".$_POST['mes_codigo']."'");
 if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
 $ord_codigonuevo = $registro2['ord_codigo'];
}
}


 $valores='("'.$_POST['usu_codigo'].'","'.$ord_codigonuevo.'","'.$pla_codigo.'","'.$orp_cantidad.'","'.$orp_precio*$orp_cantidad.'","Viene de mesa '.ObtenerNumeroMesa($_GET['recordID']).'.","'.$orp_estado.'","'.$orp_fechaagregado.'","'.$_POST['mes_codigo'].'"),';

//////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
$valoresQ= substr($valores, 0, -1);
            
///////// 1 QUERY DE INSERCIÓN ////////////////////////////
 $sql = "INSERT INTO ordenproducto  (usu_codigo, ord_codigo, pla_codigo, orp_cantidad, orp_precio,orp_descripcion, orp_estado,orp_fechaagregado,mes_codigo) 
          VALUES $valoresQ";
$sqlRes=$con->query($sql) or mysql_error();

// 2 ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS
$sSQL1="UPDATE  mesa SET mes_estado=0, mes_personas='".$row_datosordene['ord_personas']."'+'".$_POST['ord_personas']."',usu_codigo='".$_POST['usu_codigo']."' WHERE mes_codigo='".$_POST['mes_codigo']."'";
mysql_query($sSQL1, $conexion_restaurant) or die(mysql_error());
//ACTUALIZA  MESA NUEVA CON LOS DATOS NUEVOS

// 3 ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS
 $sSQL="UPDATE  mesa SET  mes_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL, $conexion_restaurant) or die(mysql_error());
 $sSQL2="UPDATE  orden SET ord_personas='".$row_datosmesas['mes_personas']."'-'".$_POST['ord_personas']."' WHERE mes_codigo='".$_GET['recordID']."'";
mysql_query($sSQL2, $conexion_restaurant) or die(mysql_error());
  //ACTUALIZA  MESA ORIGEN  RESTANDO LOS LOS DATOS NUEVOS


 //////// 6 ACTUALIZA STOCK DE INGREDIENTES RELACIONADOS AL PRODUCTO//////
          $registro = mysql_query("SELECT * FROM ordenproducto  WHERE mes_codigo='".$row_datosmesas['mes_codigo']."' AND ord_codigo='".$ord_codigo."'");
         // $registropla = mysql_query("SELECT * FROM ordenproducto WHERE ord_codigo='".$_POST['ord_codigo']."'");


//// DESCUENTA CANTIDAD DE PRODUCTOS 
if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $orp_codigo = $registro2['orp_codigo'];
$orp_cantidadd = $registro2['orp_cantidad'];
$pla_codigos = $registro2['pla_codigo'];
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
if($orp_cantidad*$orp_cantidadd<=0) {

$sqli=mysql_query("DELETE FROM ordenproducto  where pla_codigo='".$pla_codigo."' and  orp_codigo='".$orp_codigo."' AND ord_codigo='".$ord_codigonuevo."'");

}else  {

$sqli=mysql_query("UPDATE ordenproducto SET orp_cantidad=orp_cantidad -'".$orp_cantidad."', orp_precio=orp_cantidad *'".$orp_precio."' where orp_codigo='".$orp_codigo."' and pla_codigo='".$pla_codigo."'");


}
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
}

}
/// DESCUENTA CANTIDAD DE PRODUCTOS  


   }else  {


}
 //// SI PLATOS  ESTA EN EL ARRAY EJECUTAS ESTO////// 


//////// INSERTA MOVIMIENTO STOCK -  SIN CAMBIAR EL STOCK ORGINAL//////
            $stockactual=$mos_stockanterior-$orp_cantidad;
 if($item3==="")

        {  
          //////// 2 INSERTA MOVIMIENTO STOCK//////
            $valores2='('.$mos_tipo.',"'.$mos_stockanterior.'","'.$stockactual.'","-'.$orp_cantidad.'","'.$mos_fecha.'","'.$beb_codigo.'","'.$_POST['usu_codigo'].'","'.$ord_codigonuevo.'","1"),';
            $valoresQ2= substr($valores2, 0, -1);
        $insertSQL2 = "INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo, usu_codigo, ord_codigo, mos_control) 
          VALUES $valoresQ2";
             $sqlRes2=$con->query($insertSQL2) or mysql_error();
 //////// 6 ACTUALIZA STOCK DE INGREDIENTES RELACIONADOS AL PRODUCTO//////
          $registro = mysql_query("SELECT * FROM ordenproducto  WHERE mes_codigo='".$row_datosmesas['mes_codigo']."' AND ord_codigo='".$ord_codigo."'");
         // $registropla = mysql_query("SELECT * FROM ordenproducto WHERE ord_codigo='".$_POST['ord_codigo']."'");

/// DESCUENTA CANTIDAD DE PRODUCTOS 
if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $orp_codigo = $registro2['orp_codigo'];
$orp_cantidadd = $registro2['orp_cantidad'];
$beb_codigos = $registro2['beb_codigo'];
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
if(@($orp_cantidad*$orp_cantidadd)<=0) {

$sqli=mysql_query("DELETE FROM movimientostock  where  ord_codigo='".$ord_codigonuevo."'");


}else  {

}
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
}

}
/// DESCUENTA CANTIDAD DE PRODUCTOS 


}else if($item3!==""){

          //////// 2 INSERTA MOVIMIENTO STOCK//////
            $valores2='('.$mos_tipo.',"'.$mos_stockanterior.'","'.$stockactual.'","-'.$orp_cantidad.'","'.$mos_fecha.'","'.$pla_codigo.'","'.$_POST['usu_codigo'].'","'.$ord_codigonuevo.'","1"),';
            $valoresQ2= substr($valores2, 0, -1);
        $insertSQL2 = "INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, pla_codigo, usu_codigo, ord_codigo, mos_control) 
          VALUES $valoresQ2";
             $sqlRes2=$con->query($insertSQL2) or mysql_error();
 //////// 6 ACTUALIZA STOCK DE INGREDIENTES RELACIONADOS AL PRODUCTO//////
          $registro = mysql_query("SELECT * FROM ordenproducto  WHERE mes_codigo='".$row_datosmesas['mes_codigo']."' AND ord_codigo='".$ord_codigo."'");
         // $registropla = mysql_query("SELECT * FROM ordenproducto WHERE ord_codigo='".$_POST['ord_codigo']."'");

/// DESCUENTA CANTIDAD DE PRODUCTOS 
if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
    $orp_codigo = $registro2['orp_codigo'];
$orp_cantidadd = $registro2['orp_cantidad'];
$pla_codigos = $registro2['pla_codigo'];
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
if(@($orp_cantidad*$orp_cantidadd)<=0) {

$sqli=mysql_query("DELETE FROM movimientostock  where  ord_codigo='".$ord_codigonuevo."'");


}else  {

}
// SI ES 0 EL RESULTADO ME ELIMINAS EL RGISTRO DE LA ORDEN PRINCIPAL
}

}
/// DESCUENTA CANTIDAD DE PRODUCTOS 

 }

//////// INSERTA MOVIMIENTO STOCK -  SIN CAMBIAR EL STOCK ORGINAL//////

 /*SE AGREGA UNA ACTUALIZACION PARA QUE ELIMINE PRODUCTOS EN 0 */
$sqlis=mysql_query("DELETE FROM ordenproducto  where orp_cantidad<=0");

 /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA 11/04/2021*/
   $updateGoTo = "generar-orden.php?recordID=".$_POST['mes_codigo']."";
 
  header(sprintf("Location: %s", $updateGoTo));
   /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA*/

          // formateo el carrito temporal
           unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal

                      // Up! Next Value
       //     $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
            $item5 = next( $items5 );
          //  $item6 = next( $items6 );
         //   $item7 = next( $items7 );
            $item8 = next( $items8 );
            $item9 = next( $items9 );
         //   $item10 = next( $items10 ); 
            $item11 = next($items11);
            $item12 = next($items12);
            $item13 = next($items13);
            $item14 = next($items14);
            $item15 = next($items15);
            $item16 = next($items16);
            $item17 = next($items17);
            
            // Check terminator
            if( $item2 === false && $item3 === false && $item4 === false && $item5 === false   && $item8 === false && $item9 === false && $item11 === false && $item12 === false && $item13 === false && $item14 === false && $item15 === false && $item16 === false && $item17 === false) break; 
            

             
  
}
 }
  }   
 
    }    

    }  
//VALIDA SI EL USUARIO INGRESADO TIENE PIN
 } 
}

//MODULO DE SEPARAR MESA 14-01-2024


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
$query_datoscategoriaplato = "SELECT * FROM categoriaplato ORDER BY categoriaplato.cat_nombre";
$datoscategoriaplato = mysql_query($query_datoscategoriaplato, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriaplato = mysql_fetch_assoc($datoscategoriaplato);
$totalRows_datoscategoriaplato = mysql_num_rows($datoscategoriaplato);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscategoriabebidas = "SELECT * FROM categoriabebida ORDER BY categoriabebida.cbe_nombre ASC";
$datoscategoriabebidas = mysql_query($query_datoscategoriabebidas, $conexion_restaurant) or die(mysql_error());
$row_datoscategoriabebidas = mysql_fetch_assoc($datoscategoriabebidas);
$totalRows_datoscategoriabebidas = mysql_num_rows($datoscategoriabebidas);
 



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdoc = "SELECT * FROM documento WHERE documento.ord_codigo='".$row_datosorden['ord_codigo']."'";
$datosdoc = mysql_query($query_datosdoc, $conexion_restaurant) or die(mysql_error());
$row_datosdoc = mysql_fetch_assoc($datosdoc);
$totalRows_datosdoc = mysql_num_rows($datosdoc);



//////agregar multiples productos
include('Connections/conexion.php');
  //////////////////////// PRESIONAR EL BOTÓN //////////////////////////
        if(isset($_POST['forminsert'])){

//VALIDA SI EL USUARIO INGRESADO TIENE PIN
$varDato_datosordenqry = "0";
$varDato_datosordenpin = "0";
if (isset($_POST['usu_codigos'])) {
 $varDato_datosordenqry = $_POST['usu_codigos'];
}
if (isset($_POST['usu_pin'])) {
  $varDato_datosordenpin = $_POST['usu_pin'];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenqry = sprintf("SELECT * FROM usuario WHERE usuario.usu_estado=1   and usuario.usu_codigo!='".$_SESSION['MM_IdUsuario']."'  AND usuario.usu_codigo= %s",GetSQLValueString($varDato_datosordenqry, "int"));
$datosordenqry = mysql_query($query_datosordenqry, $conexion_restaurant) or die(mysql_error());
$row_datosordenqry = mysql_fetch_assoc($datosordenqry);
$totalRows_datosordenqry = mysql_num_rows($datosordenqry);
//and usuario.rol_codigo!=4 and usuario.usu_pin!=''

  if(  $row_datosordenqry["usu_pin"]!=$_POST['usu_pin'] ) {

 
  echo "<link href='css/app.css' rel='stylesheet'><link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='confirm ng-isolate-scope '><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>PIN de Autorización</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Usuario no autorizado</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";



}
elseif(  $row_datosordenqry["usu_pin"]==$_POST['usu_pin'] ) {
{




        $items1 = ($_POST['usu_codigo']);
        $items2 = ($_POST['ord_codigo']);
        $items3 = ($_POST['pla_codigo']);
        $items4 = ($_POST['beb_codigo']);
        $items5 = ($_POST['orp_cantidad']);
        $items6 = ($_POST['orp_precio']);
        $items7 = ($_POST['orp_descripcion']);
        $items8 = ($_POST['orp_estado']);
        $items9 = ($_POST['orp_fechaagregado']);
        $items10= ($_POST['mes_codigo']);
        $items11= ($_POST['mos_tipo']);
        $items12= ($_POST['mos_stockanterior']);
        $items13= ($_POST['mos_fecha']);
        $items14= ($_POST['mos_control']);
        $items15= ($_POST['pla_vender']);
        $items16= ($_POST['beb_vender']);


        while(true) {

            //// RECUPERAR LOS VALORES DE LOS ARREGLOS ////////
    ///////////// SEPARAR VALORES DE ARRAYS////////////////////)
            $item1 = current($items1);
            $item2 = current($items2);
            $item3 = current($items3);
            $item4 = current($items4);
            $item5 = current($items5);
            $item6 = current($items6);
            $item7 = current($items7);
            $item8 = current($items8);
            $item9 = current($items9);
            $item10 = current($items10);
            $item11 = current($items11);
            $item12 = current($items12);
            $item13 = current($items13);
            $item14 = current($items14);
            $item15 = current($items15);
            $item16 = current($items16);


if (empty($item3) && empty($item4) ) {


    unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal

                      // Up! Next Value
            $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
            $item5 = next( $items5 );
            $item6 = next( $items6 );
            $item7 = next( $items7 );
            $item8 = next( $items8 );
            $item9 = next( $items9 );
            $item10 = next( $items10 ); 
            $item11 = next($items11);
            $item12 = next($items12);
            $item13 = next($items13);
            $item14 = next($items14);
            $item15 = next($items15);
            $item15 = next($items16);
         
            
            // Check terminator
            if($item1 === false && $item2 === false && $item3 === false && $item4 === false && $item5 === false && $item6 === false && $item7 === false && $item8 === false && $item9 === false && $item10 === false && $item11 === false && $item12 === false && $item13 === false && $item14 === false && $item15 === false && $item16 === false) break; 
  echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>No se pudo agregar la adición. Por favor, revise su conexión a internet o póngase en contacto con el departamento de soporte.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>"; 
            
  }else{
 //////// PRIMERO VALIDO SI EXISTEN PRODUCTOS BEBIDAS CON STOCK DISPONIBLE////////////////

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosbebiditas   = "SELECT * FROM bebida WHERE beb_codigo='".$item4."' and beb_estado=1";
$datosbebiditas  = mysql_query($query_datosbebiditas , $conexion_restaurant) or die(mysql_error());
$row_datosbebiditas  = mysql_fetch_assoc($datosbebiditas );
$totalRows_datosbebiditas  = mysql_num_rows($datosbebiditas );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$item4."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$item4."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenor2  = mysql_query($query_datosingredientesproductomenor2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor2  = mysql_fetch_assoc($datosingredientesproductomenor2 );
$totalRows_datosingredientesproductomenor2  = mysql_num_rows($datosingredientesproductomenor2 );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorcal   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$item4."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenorcal  = mysql_query($query_datosingredientesproductomenorcal , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorcal  = mysql_fetch_assoc($datosingredientesproductomenorcal );
$totalRows_datosingredientesproductomenorcal  = mysql_num_rows($datosingredientesproductomenorcal );


if($row_datosbebiditas['beb_stocktotal']>=$item5 or  $item16==1 or  $row_datosbebiditas['beb_control']==0 && $row_datosbebiditas['beb_stocktotal']!=NULL or $row_datosingredientesproductomenor2['ing_stocktotal']>0 OR  $row_datosbebiditas['beb_control']==0 && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$item5 OR  $row_datosbebiditas['beb_control']==0 or $totalRows_datosingredientesproductomenor2<=0  && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$item5 OR  $row_datosbebiditas['beb_control']==0) {


 //////// SEGUNDO VALIDO SI EXISTEN PRODUCTOS PLATOS CON STOCK DISPONIBLE////////////////

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatitos   = "SELECT * FROM plato WHERE pla_codigo='".$item3."' and pla_estado=1";
$datosplatitos  = mysql_query($query_datosplatitos , $conexion_restaurant) or die(mysql_error());
$row_datosplatitos  = mysql_fetch_assoc($datosplatitos );
$totalRows_datosplatitos  = mysql_num_rows($datosplatitos );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$item3."' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenor2   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$item3."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenor2  = mysql_query($query_datosingredientesproductomenor2 , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenor2  = mysql_fetch_assoc($datosingredientesproductomenor2 );
$totalRows_datosingredientesproductomenor2  = mysql_num_rows($datosingredientesproductomenor2 );

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientesproductomenorcal   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$item3."' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenorcal  = mysql_query($query_datosingredientesproductomenorcal , $conexion_restaurant) or die(mysql_error());
$row_datosingredientesproductomenorcal  = mysql_fetch_assoc($datosingredientesproductomenorcal );
$totalRows_datosingredientesproductomenorcal  = mysql_num_rows($datosingredientesproductomenorcal );

if($row_datosplatitos['pla_stocktotal']>=$item5 or  $item15==1  or  $row_datosplatitos['pla_control']==0 && $row_datosplatitos['pla_stocktotal']!=NULL or $row_datosingredientesproductomenor2['ing_stocktotal']>0 OR  $row_datosplatitos['pla_control']==0 && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$item5  OR  $row_datosplatitos['pla_control']==0 or $totalRows_datosingredientesproductomenor2<=0  && @($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])>=$item5 OR  $row_datosplatitos['pla_control']==0) {


            ////// ASIGNARLOS A VARIABLES ///////////////////
            $usu_codigo=(( $item1 !== false) ? $item1 : ", &nbsp;");
            $ord_codigo=(( $item2 !== false) ? $item2 : ", &nbsp;");
            $pla_codigo=(( $item3 !== false) ? $item3 : ", &nbsp;");
            $beb_codigo=(( $item4 !== false) ? $item4 : ", &nbsp;");
            $orp_cantidad=(( $item5 !== false) ? $item5 : ", &nbsp;");
            $orp_precio=(( $item6 !== false) ? $item6 : ", &nbsp;");
            $orp_descripcion=(( $item7 !== false) ? $item7 : ", &nbsp;");
            $orp_estado=(( $item8 !== false) ? $item8 : ", &nbsp;");
            $orp_fechaagregado=(( $item9 !== false) ? $item9 : ", &nbsp;");
            $mes_codigo=(( $item10 !== false) ? $item10 : ", &nbsp;");
            //vALORES PARA MOVIMIENTOS STOCK
            $mos_tipo=(( $item11 !== false) ? $item11 : ", &nbsp;");
            $mos_stockanterior=(( $item12 !== false) ? $item12 : ", &nbsp;");
            $mos_fecha=(( $item13 !== false) ? $item13 : ", &nbsp;");
            $mos_control=(( $item14 !== false) ? $item14 : ", &nbsp;");
            $pla_vender=(( $item15 !== false) ? $item15 : ", &nbsp;");
            $beb_vender=(( $item16 !== false) ? $item16 : ", &nbsp;");


//print_r($item3);



         


 if($item3==="")

        {  
        //// CONCATENAR LOS VALORES EN ORDEN PARA SU FUTURA INSERCIÓN ////////
            $valores='('.$usu_codigo.',"'.$ord_codigo.'","'.$beb_codigo.'","'.$orp_cantidad.'","'.$orp_precio.'","'.$orp_descripcion.'","'.$orp_estado.'","'.$orp_fechaagregado.'","'.$mes_codigo.'"),';

            //////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
            $valoresQ= substr($valores, 0, -1);
            
            ///////// 1 QUERY DE INSERCIÓN ////////////////////////////
            $sql = "INSERT INTO ordenproducto  (usu_codigo, ord_codigo, beb_codigo, orp_cantidad, orp_precio, orp_descripcion, orp_estado,orp_fechaagregado,mes_codigo) 
          VALUES $valoresQ";
            $sqlRes=$con->query($sql) or mysql_error();
      }else if($item3!==""){
    //// CONCATENAR LOS VALORES EN ORDEN PARA SU FUTURA INSERCIÓN ////////
            $valores='('.$usu_codigo.',"'.$ord_codigo.'","'.$pla_codigo.'","'.$orp_cantidad.'","'.$orp_precio.'","'.$orp_descripcion.'","'.$orp_estado.'","'.$orp_fechaagregado.'","'.$mes_codigo.'"),';

            //////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
            $valoresQ= substr($valores, 0, -1);
            
            ///////// 1 QUERY DE INSERCIÓN ////////////////////////////
            $sql = "INSERT INTO ordenproducto  (usu_codigo, ord_codigo, pla_codigo, orp_cantidad, orp_precio, orp_descripcion, orp_estado,orp_fechaagregado,mes_codigo) 
          VALUES $valoresQ";
            $sqlRes=$con->query($sql) or mysql_error();
            

 }



            $stockactual=$mos_stockanterior-$orp_cantidad;
      

 if($item3==="")

        {  
          //////// 2 INSERTA MOVIMIENTO STOCK//////
            $valores2='('.$mos_tipo.',"'.$mos_stockanterior.'","'.$stockactual.'","-'.$orp_cantidad.'","'.$mos_fecha.'","'.$beb_codigo.'","'.$usu_codigo.'","'.$ord_codigo.'","1"),';
            $valoresQ2= substr($valores2, 0, -1);
        $insertSQL2 = "INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, beb_codigo, usu_codigo, ord_codigo, mos_control) 
          VALUES $valoresQ2";
      }else if($item3!==""){

   //////// 2 INSERTA MOVIMIENTO STOCK//////
            $valores2='('.$mos_tipo.',"'.$mos_stockanterior.'","'.$stockactual.'","-'.$orp_cantidad.'","'.$mos_fecha.'","'.$pla_codigo.'","'.$usu_codigo.'","'.$ord_codigo.'","1"),';
            $valoresQ2= substr($valores2, 0, -1);
         $insertSQL2 = "INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha,pla_codigo, usu_codigo, ord_codigo, mos_control) 
          VALUES $valoresQ2";
            

 }

          $sqlRes2=$con->query($insertSQL2) or mysql_error();

          //////// 3 ACTUALIZA SI VIENE DE DELIVERY//////
          $insertSQL3 = "UPDATE ordenproductomenu SET flg_del=1  WHERE pla_codigo='".$pla_codigo."' and ord_codigo='".$ord_codigo."'";
          $insertSQL6 = "UPDATE ordenproductomenu SET flg_del=1  WHERE beb_codigo='".$beb_codigo."' and ord_codigo='".$ord_codigo."'";
          $sqlRes3=$con->query($insertSQL3) or mysql_error();
          //////// 4 ACTUALIZA STOCK DE BEBIDAS SI EXISTE//////
          $insertSQL4 = "UPDATE bebida SET beb_stocktotal= beb_stocktotal- '".$orp_cantidad."'  WHERE beb_codigo='".$beb_codigo."' and beb_control=1";
          $sqlRes4=$con->query($insertSQL4) or mysql_error();
          //////// 5 ACTUALIZA STOCK DE PLATOS SI EXISTE//////
          $insertSQL5 = "UPDATE plato SET pla_stocktotal= pla_stocktotal- '".$orp_cantidad."'  WHERE pla_codigo='".$pla_codigo."' and pla_control=1";
          $sqlRes5=$con->query($insertSQL5) or mysql_error();

          //////// 6 ACTUALIZA STOCK DE INGREDIENTES RELACIONADOS AL PRODUCTO//////
          $registro = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE pla_codigo='".$pla_codigo."' and ing_control=1");
          $registrobeb = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='".$beb_codigo."' and ing_control=1");
          

            

if(mysql_num_rows($registro)>0){
  while($registro2 = mysql_fetch_array($registro)){
$id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$actual = $registro2['ing_stocktotal'];
$minimo = $registro2['ing_stockminimo'];
$nombreing = $registro2['ing_nombre'];
$codigounidad = $registro2['uni_codigo'];
$actuali = $anterior-($anterior+(($orp_cantidad*$cantidad/1)-$actual));
$diferencia= ($orp_cantidad*$cantidad/1)*-1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo, ord_codigo) VALUES ('$mos_tipo','$anterior', '$actuali', '$diferencia', '$mos_fecha', '$id_ingre', '$usu_codigo','$ord_codigo')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal- '".($orp_cantidad*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");



if($actual- ($orp_cantidad*$cantidad/1)<$minimo  ) 
            { 
       
                            $mos_fecha = date("Y/m/d H:i:s");
    $sql = "INSERT INTO mensaje (men_leido,men_fecha,men_asunto,men_texto,cod_ingre) VALUES ('no','".$mos_fecha."','  
Se está agotando ".$nombreing."','Queremos comunicarte que el producto <strong>".$nombreing."</strong> está próximo a agotarse, solo quedan <strong>".($actuali)." ".ObtenerNombreUnidad($codigounidad)."</strong>.','".$id_ingre."')";
    mysql_query($sql,$conexion_restaurant);
            } 
            else
            { 

            } 

}
}else{
 
}
//BEBIDAS
if(mysql_num_rows($registrobeb)>0){
  while($registro2 = mysql_fetch_array($registrobeb)){
$id_ingre = $registro2['ing_codigo'];
$cantidad = $registro2['ipr_cantidad'];
$anterior = $registro2['ing_stocktotal'];
$actual = $registro2['ing_stocktotal'];
$minimo = $registro2['ing_stockminimo'];
$nombreing = $registro2['ing_nombre'];
$codigounidad = $registro2['uni_codigo'];
$actuali = $anterior-($anterior+(($orp_cantidad*$cantidad/1)-$actual));
$diferencia= ($orp_cantidad*$cantidad/1)*-1;

    $insertSQL1 = mysql_query("INSERT INTO movimientostock (mos_tipo, mos_stockanterior, mos_stockactual, mos_diferencia, mos_fecha, ing_codigo, usu_codigo, ord_codigo) VALUES ('$mos_tipo','$anterior', '$actuali', '$diferencia', '$mos_fecha', '$id_ingre', '$usu_codigo','$ord_codigo')");


$sqli=mysql_query("UPDATE ingrediente SET ing_stocktotal= ing_stocktotal- '".($orp_cantidad*$cantidad/1)."'  WHERE ing_codigo='".$id_ingre."' and ing_control=1");



if($actual- ($orp_cantidad*$cantidad/1)<$minimo  ) 
            { 
         
                            $mos_fecha = date("Y/m/d H:i:s");
    $sql = "INSERT INTO mensaje (men_leido,men_fecha,men_asunto,men_texto,cod_ingre) VALUES ('no','".$mos_fecha."','  
Se está agotando ".$nombreing."','Queremos comunicarte que el producto <strong>".$nombreing."</strong> está próximo a agotarse, solo quedan <strong>".($actuali)." ".ObtenerNombreUnidad($codigounidad)."</strong>.','".$id_ingre."')";
    mysql_query($sql,$conexion_restaurant);
            } 
            else
            { 

            } 

}
}else{
 
}  

 /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA 11/04/2021*/
   $updateGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";
 
  header(sprintf("Location: %s", $updateGoTo));
   /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA*/

          // formateo el carrito temporal
           unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal

                      // Up! Next Value
            $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
            $item5 = next( $items5 );
            $item6 = next( $items6 );
            $item7 = next( $items7 );
            $item8 = next( $items8 );
            $item9 = next( $items9 );
            $item10 = next( $items10 ); 
            $item11 = next($items11);
            $item12 = next($items12);
            $item13 = next($items13);
            $item14 = next($items14);
            $item15 = next($items15);
            $item16 = next($items16);
         
            
            // Check terminator
            if($item1 === false && $item2 === false && $item3 === false && $item4 === false && $item5 === false && $item6 === false && $item7 === false && $item8 === false && $item9 === false && $item10 === false && $item11 === false && $item12 === false && $item13 === false && $item14 === false && $item15 === false && $item16 === false) break;

             
   }
else
  //ESTE ELSE ES LO QUE VALIDO SI NO ENCUENTRO STOCK DE PRODUCTOS
{



   echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Sin disponibilidad suficiente.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><p ng-message='product_not_available' class='ng-scope '></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat='error in errors.product_not_available' class='ng-binding  ng-scope '><strong class='ng-binding '>".$row_datosplatitos['pla_nombre'].": </strong>".((isset($row_datosplatitos['pla_stocktotal']))?(''.$row_datosplatitos['pla_stocktotal'].''):(''.((isset($row_datosingredientesproductomenorcal['ing_codigo']))?(''.intval(@($row_datosingredientesproductomenorcal['ing_stocktotal']/$row_datosingredientesproductomenorcal['ipr_cantidad'])).''):(''.intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])).'')).''))." unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";
   // formateo el carrito temporal
           unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal

                      // Up! Next Value
            $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
            $item5 = next( $items5 );
            $item6 = next( $items6 );
            $item7 = next( $items7 );
            $item8 = next( $items8 );
            $item9 = next( $items9 );
            $item10 = next( $items10 ); 
            $item11 = next($items11);
            $item12 = next($items12);
            $item13 = next($items13);
            $item14 = next($items14);
            $item15 = next($items15);
            $item16 = next($items16);
         
            
            // Check terminator
            if($item1 === false && $item2 === false && $item3 === false && $item4 === false && $item5 === false && $item6 === false && $item7 === false && $item8 === false && $item9 === false && $item10 === false && $item11 === false && $item12 === false && $item13 === false && $item14 === false && $item15 === false  && $item16 === false) break; 


}
}
else
  //ESTE ELSE ES LO QUE VALIDO SI NO ENCUENTRO STOCK DE PRODUCTOS
{



   echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='¡Eliminación exitosa!' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>Sin disponibilidad suficiente.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><p ng-message='product_not_available' class='ng-scope '></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat='error in errors.product_not_available' class='ng-binding  ng-scope '><strong class='ng-binding '>".$row_datosbebiditas['beb_nombre'].": </strong>".((isset($row_datosbebiditas['beb_stocktotal']))?(''.$row_datosbebiditas['beb_stocktotal'].''):(''.((isset($row_datosingredientesproductomenorcal['ing_codigo']))?(''.intval(@($row_datosingredientesproductomenorcal['ing_stocktotal']/$row_datosingredientesproductomenorcal['ipr_cantidad'])).''):(''.intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])).'')).''))." unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>";
   // formateo el carrito temporal
           unset($_SESSION["shopping_cart"]);
           // formateo el carrito temporal

                      // Up! Next Value
            $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
            $item5 = next( $items5 );
            $item6 = next( $items6 );
            $item7 = next( $items7 );
            $item8 = next( $items8 );
            $item9 = next( $items9 );
            $item10 = next( $items10 ); 
            $item11 = next($items11);
            $item12 = next($items12);
            $item13 = next($items13);
            $item14 = next($items14);
            $item16 = next($items15);
            $item15 = next($items16);
         
            
            // Check terminator
            if($item1 === false && $item2 === false && $item3 === false && $item4 === false && $item5 === false && $item6 === false && $item7 === false && $item8 === false && $item9 === false && $item10 === false && $item11 === false && $item12 === false && $item13 === false && $item14 === false && $item15 === false && $item16 === false) break; 


}

    }    

    }  
//VALIDA SI EL USUARIO INGRESADO TIENE PIN

}
 }
      }





//////agregar multiples ingredientes
include('Connections/conexion.php');
  //////////////////////// PRESIONAR EL BOTÓN //////////////////////////
        if(isset($_POST['forminsertadic']))

        {

        $items1 = ($_POST['orp_codigo']);
        $items2 = ($_POST['adi_cantidad']);
        $items3 = ($_POST['ing_codigo']);
        $items4 = ($_POST['adi_costo']);


        while(true) {

            //// RECUPERAR LOS VALORES DE LOS ARREGLOS ////////
    ///////////// SEPARAR VALORES DE ARRAYS////////////////////)
            $item1 = current($items1);
            $item2 = current($items2);
            $item3 = current($items3);
            $item4 = current($items4);
         


if (empty($item1) && empty($item3) ) {


    unset($_SESSION["shopping_cartadic"]);
           // formateo el carrito temporal

                      // Up! Next Value
            $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
          
         
            
            // Check terminator
            if($item1 === false && $item2 === false && $item3 === false) break; 
  echo "<link href='css/app.css' rel='stylesheet'><ert-alert-dialog caption='' icon-class='icon-check' ng-show='successDialog' on-accept='successDialog = false' class='ng-isolate-scope   ''><div id='removerform'  class='overlay'><div class='dialog dialog-alert'><div class='dialog-title'><strong class='ng-binding'>ERROR AL ADICIONAR</strong></div><form style='margin-block-end: 0;' name='form'   class='ng-pristine  ng-valid '><div class='dialog-content' style='min-height: 9rem;'><div class='icon icon-x ' ></div><div class='ng-transclude'><p class='error ng-scope '><strong class='ng-binding '>No se pudo agregar la adición ingrediente. Por favor, revise su conexión a internet o póngase en contacto con el departamento de soporte.</strong></p><ng-messages  class='ng-scope   ng-active  ''><!-- ngMessage: product_not_available --><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class='button-container' style='min-height: 5rem;'><a style='
    margin: 13px;' class='button button-action ng-isolate-scope '  href='generar-orden.php?recordID=".$_GET['recordID']."'>Aceptar</a></div></form></div></div></ert-alert-dialog>"; 
            
  }else{
 //////// PRIMERO VALIDO SI EXISTEN PRODUCTOS BEBIDAS CON STOCK DISPONIBLE////////////////



            ////// ASIGNARLOS A VARIABLES ///////////////////
            $orp_codigo=(( $item1 !== false) ? $item1 : ", &nbsp;");
            $adi_cantidad=(( $item2 !== false) ? $item2 : ", &nbsp;");
            $ing_codigo=(( $item3 !== false) ? $item3 : ", &nbsp;");
            $adi_costo=(( $item4 !== false) ? $item4 : ", &nbsp;");
          

//print_r($item3);



         


 if($item1==="")

        {  
        //// CONCATENAR LOS VALORES EN ORDEN PARA SU FUTURA INSERCIÓN ////////
            $valores='('.$orp_codigo.',"'.$adi_cantidad.'","'.$ing_codigo.'","'.$adi_costo.'"),';

            //////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
            $valoresQ= substr($valores, 0, -1);
            
            ///////// 1 QUERY DE INSERCIÓN ////////////////////////////
            $sql = "INSERT INTO adiciones  (orp_codigo, adi_cantidad, ing_codigo,adi_costo) 
          VALUES $valoresQ";
            $sqlRes=$con->query($sql) or mysql_error();
      }else if($item1!==""){
    //// CONCATENAR LOS VALORES EN ORDEN PARA SU FUTURA INSERCIÓN ////////
            $valores='('.$orp_codigo.',"'.$adi_cantidad.'","'.$ing_codigo.'","'.$adi_costo.'"),';

            //////// YA QUE TERMINA CON COMA CADA FILA, SE RESTA CON LA FUNCIÓN SUBSTR EN LA ULTIMA FILA /////////////////////
            $valoresQ= substr($valores, 0, -1);
            
            ///////// 1 QUERY DE INSERCIÓN ////////////////////////////
            $sql = "INSERT INTO adiciones  (orp_codigo, adi_cantidad, ing_codigo, adi_costo) 
          VALUES $valoresQ";
            $sqlRes=$con->query($sql) or mysql_error();
            


        

}


 /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA 11/04/2021*/
   $updateGoTo = "generar-orden.php?recordID=".$_GET['recordID']."";
 
  header(sprintf("Location: %s", $updateGoTo));
   /*SE AGREGA UNA ACTUALIZACION PARA QUE RECARGUE PAGINA*/

          // formateo el carrito temporal
           unset($_SESSION["shopping_cartadic"]);
           // formateo el carrito temporal

                      // Up! Next Value
            $item1 = next( $items1 );
            $item2 = next( $items2 );
            $item3 = next( $items3 );
            $item4 = next( $items4 );
           
         
            
            // Check terminator
            if($item1 === false && $item2 === false && $item3 === false && $item4 === false) break;

             
  
}
 }
      }      


      
?>
<?php


 if($_SESSION['MM_IdRol'] == "4") 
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
 <meta content="width=device-width,minimum-scale=1,maximum-scale=1" name="viewport">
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
<!--  echo $row_datosmesas['mes_codigo'];-->
<script>
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip(); 
});
</script>
    <script>
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar?");
return rc;
}
$(document).ready(function(){
  $("#desaparecer").click(function(){
     $('#removerform').remove(); //oculto mediante id
window.location.href = 'generar-orden.php?recordID=<?php echo $_GET['recordID']; ?>';
  });
  });
</script>
<?php
if ($row_datosorden['ord_delivery']>0) 
{
?>


 
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ui-sref-active="active" class=""><a ui-sref="tables" href="./"><span>Mesas</span></a></li>
  <li ui-sref-active="active" class=""><a href="mostrador.php" id="recargadodeliveryonlinemostrador">
 <?php include("includes/backend_filenotiredmostrador.php"); ?></a>
 </li> 
<li ui-sref-active="active" class="active" >
  <a href="delivery.php" id="recargadodeliveryonline">
    <?php include("includes/backend_filenotired.php"); ?>
  </a>
</li>


 </ul></div></div>
<?php
  }
  elseif ($row_datosorden['ord_mostrador']>0)  
 { ?>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ui-sref-active="active" class=""><a ui-sref="tables" href="./"><span>Mesas</span></a></li>
<li ui-sref-active="active" class="active"><a href="mostrador.php" id="recargadodeliveryonlinemostrador">
 <?php include("includes/backend_filenotiredmostrador.php"); ?></a>
 </li> 
<li ui-sref-active="active" class="" >
  <a href="delivery.php" id="recargadodeliveryonline">
    <?php include("includes/backend_filenotired.php"); ?>
  </a>
</li>


 </ul></div></div>
<?php
  }
  else 
 { ?>
  <div class="subtop"><div class="subtop-wrapper"><ul class="subtop-tabs" style="height: 4rem;">

  <li ui-sref-active="active" class="active"><a ui-sref="tables" href="./"><span>Mesas</span></a></li>
<li ui-sref-active="active" class=""><a href="mostrador.php" id="recargadodeliveryonlinemostrador">
 <?php include("includes/backend_filenotiredmostrador.php"); ?></a>
 </li> 
<li ui-sref-active="active" class="" >
  <a href="delivery.php" id="recargadodeliveryonline">
    <?php include("includes/backend_filenotired.php"); ?>
  </a>
</li>

 </ul></div></div>

<?php }?>

  <div id="body">
  
  <?php 
if (isset($_REQUEST['recordID'])) {
$_GET['recordID']; 
} else {
$_GET['recordID']= "";
}
?>
 <?php
 if ($_GET["recordID"]!="")
{
?>
<?php if ($totalRows_datosorden > 0) { // Show if recordset not empty ?>

<?php
if ($row_datosorden['ord_delivery']>0) 
{
?>
<main ><?php include("delivery-subtop.php"); ?>
<script type="text/javascript">
$(document).ready(function () {
    ajax_call = function() {
url = "<?php echo $url;?>";
hos = "<?php echo $host;?>";
fullUrl = "<?php echo $fullUrl;?>";
    //Obtenemos el valor de la la url y el host
    var urlnew = url;
    var hostnew = hos;
     var fullUrlnew = fullUrl;
  var dataString = 'urlnew=' + urlnew + '&hostnew=' + hostnew + '&fullUrlnew=' + fullUrlnew;
        $.ajax({ //create an ajax request to load_page.php
            type: "GET",
            url: "delivery-main.php",
             data: dataString,
              
            success: function (data) {
                $("#responsecontainer").html(data);

            }
        });
    };
    var interval = 10000;
    setInterval(ajax_call, interval);
});
</script>
<div id="responsecontainer"><?php include("delivery-main.php"); ?></div></main> 

<?php
  }
  elseif ($row_datosorden['ord_mostrador']>0)  
 { ?>
<main ><?php include("mostrador-subtop.php"); ?>
<script type="text/javascript">
$(document).ready(function () {
    ajax_call = function() {
url = "<?php echo $url;?>";
hos = "<?php echo $host;?>";
fullUrl = "<?php echo $fullUrl;?>";
    //Obtenemos el valor de la la url y el host
    var urlnew = url;
    var hostnew = hos;
        var fullUrlnew = fullUrl;
  var dataString = 'urlnew=' + urlnew + '&hostnew=' + hostnew + '&fullUrlnew=' + fullUrlnew;
        $.ajax({ //create an ajax request to load_page.php
            type: "GET",
            url: "mostrador-main.php",
             data: dataString,
              
            success: function (data) {
                $("#responsecontainer").html(data);

            }
        });
    };
    var interval = 10000;
    setInterval(ajax_call, interval);
});
</script>
<div id="responsecontainer"><?php include("mostrador-main.php"); ?></div></main> 

<?php
  }
  else 
 { ?>

  <main><div class="wrapper-title"><div class="content">
  <h1 class="azulito"><ert-tables-tabs class="title-tabs-wrapper ng-isolate-scope " current-room-id="currentRoomId">
    <ul class="title-tabs "><!-- ngRepeat: room in rooms -->
      <li  class="ng-scope  active ">
        <a ng-click="setCurrentRoomId(room.id)" data-toggle="tab" href="#home" data-placement="right" title="Total de categoria Platos"><span class="room-label ng-binding "><span class="comanda-icon icon-linecons-food"></span> Platos</span> <!--<span class="room-count status-payment ng-binding  ng-hide " ng-show="statusCount[room.id].payment">0</span>--> <span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].occupied" ><?php echo $totalRows_datoscategoriaplato; ?></span></a></li>

        <li >
        <a ng-click="setCurrentRoomId(room.id)" data-toggle="tab" href="#menu1" data-placement="right" title="Total de categoria Bebidas"><span class="room-label ng-binding "><span class="comanda-icon icon-linecons-cup"></span> Bebidas</span> <!--<span class="room-count status-payment ng-binding  ng-hide " ng-show="statusCount[room.id].payment">0</span>--> <span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].occupied" ><?php echo $totalRows_datoscategoriabebidas; ?></span></a></li>
        
        </ul></ert-tables-tabs></h1>
        

</div></div>
<div class="wrapper table-grid-wrapper" id="div-btncantidadpersonas">
<div class="content" ng-style="{ fontSize: getFullZoom() }" style="font-size: calc(0.5em);display: initial!important;grid-template-columns: initial!important;gap: initial!important;justify-items: initial!important;">




<div class="tab-content">
  <div id="home" class="tab-pane fade in active">
   <div id="home" class="tab-pane fade in active">
 <div class="" ng-style="{ fontSize: getFullZoom() }" style="font-size: calc(0.5em);margin: 20px;"">
  <div class="quick-add quick-add-icons " ng-class="{ &quot;quick-add-icons&quot;: icons }"><!-- ngRepeat: product in ::getFavouriteProducts() -->
    
  <?php do { ?>
    
   <button onClick=" window.location.href='ver-categoria.php?cat=<?php echo $row_datoscategoriaplato['cat_codigo']; ?>&ord_codigo=<?php echo $row_datosorden['ord_codigo']; ?>&mes_codigo=<?php echo $row_datosorden['mes_codigo']; ?>'" class="button ng-scope " ert-add-pending-addition="" ng-click="afterClick()" ng-repeat="product in ::getFavouriteProducts()" title="<?php echo $row_datoscategoriaplato['cat_nombre']; ?>"><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 " ng-class="iconClass()"><?php
if (isset($row_datoscategoriaplato['cat_imagen']) )
{
?>
  <img class="img-rounded" src="imagenes/categoriaplatos/<?php echo $row_datoscategoriaplato['cat_imagen']; ?>" style="display: inline;width: 100%;    border-radius: 50%;    height: 1em;
    margin-bottom: 1.2rem;    opacity: .9;">
<?php
  }
  else 
 { ?>

<svg style="
    margin-bottom: 1.7rem;
" id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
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
          c1.662,0,3.206-0.511,4.485-1.382c0.035,0.261,0.075,0.521,0.075,0.787C53.506,50.138,50.821,52.823,47.52,52.823z"></path></g></svg>
<?php }?></span></ert-product-icon><!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " ng-if="codes"><?php echo $row_datoscategoriaplato['cat_nombre']; ?></span><!-- end ngIf: codes --> <span class="product-label ng-binding "><?php echo $row_datoscategoriaplato['cat_nombre']; ?></span></button>


      
      <?php } while ($row_datoscategoriaplato = mysql_fetch_assoc($datoscategoriaplato)); ?>
    <!-- end ngRepeat: product in ::getFavouriteProducts() --></div>
    </div>
  </div>

  </div>
  <div id="menu1" class="tab-pane fade">
   <div class="tab-content">
  <div id="menu1" class="tab-pane fade in active">
   <div id="menu1" class="tab-pane fade in active">
 <div class="" ng-style="{ fontSize: getFullZoom() }" style="font-size: calc(0.5em);margin: 20px;"">
  <div class="quick-add quick-add-icons " ng-class="{ &quot;quick-add-icons&quot;: icons }"><!-- ngRepeat: product in ::getFavouriteProducts() -->
    <?php do { ?>





      <button  onClick=" window.location.href='ver-categoriabebida.php?cat=<?php echo $row_datoscategoriabebidas['cbe_codigo']; ?>&ord_codigo=<?php echo $row_datosorden['ord_codigo'];?>&mes_codigo=<?php echo $row_datosorden['mes_codigo']; ?>' " class="button ng-scope " title="<?php echo $row_datoscategoriabebidas['cbe_nombre']; ?>"><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 " ng-class="iconClass()"><?php
if (isset($row_datoscategoriabebidas['cbe_imagen']) )
{
?>
  <img class="img-rounded" src="imagenes/categoriabebidas/<?php echo $row_datoscategoriabebidas['cbe_imagen']; ?>" style="display: inline;width: 100%;    border-radius: 50%;    height: 1em;
    margin-bottom: 1.2rem;    opacity: .9;">
<?php
  }
  else 
 { ?>
<svg style="
    margin-bottom: 1.7rem;
" id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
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
          c1.662,0,3.206-0.511,4.485-1.382c0.035,0.261,0.075,0.521,0.075,0.787C53.506,50.138,50.821,52.823,47.52,52.823z"></path></g></svg>

<?php }?></span></ert-product-icon><!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " ng-if="codes"><?php echo $row_datoscategoriabebidas['cbe_nombre']; ?></span><!-- end ngIf: codes --> <span class="product-label ng-binding "><?php echo $row_datoscategoriabebidas['cbe_codigo']; ?></span></button>
      <?php } while ($row_datoscategoriabebidas = mysql_fetch_assoc($datoscategoriabebidas)); ?>
    <!-- end ngRepeat: product in ::getFavouriteProducts() --></div>
    </div>
  </div>
  </div>
 
</div>



</div></main>

<?php }?><div class="registros" id="div-resultsdeliveryMostrar"></div><div class="registros" id="div-resultsmostradorMostrar"></div>
<div id="ocultaventanaventas">
  <?php include("registrar-orden.php"); ?></div>

  <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo" style="
    padding: 20px!important;
    height: 100%;
    width: 40%;
">La mesa que solicitaste no existe o se desactivó desde administración. Por favor verifique nuevamente mas tarde.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
        <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><div class="_1TdE0"><div class="_4tfvo" style="
    padding: 20px!important;
    height: 100%;
    width: 40%;
">Usted debió seleccionar la mesa anteriormente para tener acceso a esta página.</div><img src="imagenes/nothing_to_show.svg" alt="No More"></div><!-- end ngIf: !showStats() --></div></div>
  <?php }?>
  
  <?php include("includes/prepie.php"); ?>
  <script src="js/jquery.js"></script>
  <script src="bootstrap/js/jquery-1.11.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js"></script>
  <script src="js/myjava.js"></script>
   <script src="js/app.js"></script>
     <script src="js/Impresora.js"></script>
        <script src="js/scriptcocinas.js"></script>
         <script src="js/scriptcomandas.js"></script>
        <script src="js/moment.min.js"></script>
        <script src="js/addmultiprods.js"></script>
        <script src="js/addmultiingreprods.js"></script>
        <script src="js/scriptcocinasall.js"></script>
<script src="//ajax.googleapis.com/ajax/libs/angularjs/1.0.4/angular.min.js"></script>
  <?php include("includes/pie.php"); ?>
  <!-- InstanceEndEditable -->
  </body>
<!-- InstanceEnd --></html>
<?php
/*mysql_free_result($datosmesas);*/

mysql_free_result($datosmesasestado);

mysql_free_result($datoscategoriaplato);
/*mysql_free_result($datosdoc);*/
mysql_free_result($datoscategoriabebidas);
?>
