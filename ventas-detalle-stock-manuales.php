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







$varDato_datosmstock = "0";
if (isset($_GET["recordIDs"])) {
  $varDato_datosmstock = $_GET["recordIDs"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmstock = sprintf("SELECT * FROM movimientostock WHERE movimientostock.mos_codigo = %s ORDER BY mos_fecha DESC", GetSQLValueString($varDato_datosmstock, "int"));
$datosmstock = mysql_query($query_datosmstock, $conexion_restaurant) or die(mysql_error());
$row_datosmstock = mysql_fetch_assoc($datosmstock);
$totalRows_datosmstock = mysql_num_rows($datosmstock);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosingredientes = "SELECT * FROM ingrediente WHERE ingrediente.ing_codigo='".$row_datosmstock['ing_codigo']."' and ing_control=1";
$datosingredientes = mysql_query($query_datosingredientes, $conexion_restaurant) or die(mysql_error());
$row_datosingredientes = mysql_fetch_assoc($datosingredientes);
$totalRows_datosingredientes = mysql_num_rows($datosingredientes);


?>

<aside ui-view="" class="ng-scope "><ert-sales-show sale="SalesShowCtrl.currentSale()" class="ng-scope  ng-isolate-scope ">

<div class="content">
<h2><span>Movimiento de stock</span></h2>
          <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosmstock['mos_fecha'];

$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

?>
<section><ul class="list show"><li><label><span>Evento </span><strong class="ng-binding "><?php 

  if($row_datosmstock['mos_tipo']==1 )
  echo "Adición Creada"; 
  else if ($row_datosmstock['mos_tipo']==2 )
  echo "Ajuste Manual"; 
  else if ($row_datosmstock['mos_tipo']==0)
  echo "Ajuste Manual"; ; 
  ?></strong></label></li><li><label><span>Producto </span><strong class="ng-binding "><?php if (isset($row_datosmstock['beb_codigo'])) {  echo ObtenerNombreBebida($row_datosmstock['beb_codigo']); } elseif (isset($row_datosmstock['pla_codigo'])) {  echo ObtenerNombreProducto($row_datosmstock['pla_codigo']); }elseif  (isset($row_datosmstock['ing_codigo'])) {echo ObtenerNombreIngrediente($row_datosmstock['ing_codigo']);}?></strong></label></li><li><label><span>Stock Anterior </span><strong class="ng-binding "><?php if (isset($row_datosmstock["ing_codigo"]) ) { ?>
<?php echo number_format($row_datosmstock['mos_stockanterior'], 2, ',', '.'); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo number_format($row_datosmstock['mos_stockanterior'], 2, ',', '.'); ?> unid.
 <?php }?></strong></label></li><li><label><span>Stock Actual </span><strong class="ng-binding "><?php if (isset($row_datosmstock["ing_codigo"]) ) { ?>
<?php echo number_format($row_datosmstock['mos_stockactual'], 2, ',', '.'); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo number_format($row_datosmstock['mos_stockactual'], 2, ',', '.'); ?> unid.
 <?php }?></strong></label></li><li><label><span>Diferencia </span><strong class="ng-binding "><?php if (isset($row_datosmstock["ing_codigo"]) ) { ?>
<?php echo number_format($row_datosmstock['mos_diferencia'], 2, ',', '.'); ?> <?php echo ObtenerNombreUnidad($row_datosingredientes['uni_codigo']); ?>
<?php }
else{
?>
<?php echo number_format($row_datosmstock['mos_diferencia'], 2, ',', '.'); ?> unid.
 <?php }?></strong></label></li><li><label><span>Fecha </span><strong><ert-datetime date="stockMovement.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></strong></label></li><li><label><span>Usuario </span><strong class="ng-binding "><?php echo ObtenerNombreUsuario($row_datosmstock['usu_codigo']); ?></strong></label></li><li style="display:none"><label><span>Comentario </span><em class="ng-binding "></em></label></li></ul></section></ui-view></section>

   
    
    
    
    
    </div></ert-sales-show></aside>

<?php
mysql_free_result($datosventas);

mysql_free_result($datosdetalleventas);

mysql_free_result($datosdocumento);
?>
