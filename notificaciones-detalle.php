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

$varDato_datosstocknoti2  = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosstocknoti2  = $_GET["recordID"];
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti2 = sprintf("SELECT * FROM bebida WHERE bebida.beb_stocktotal<= bebida.beb_stockminimo and  bebida.beb_codigo = %s", GetSQLValueString($varDato_datosstocknoti2, "int"));
$datosstocknoti2 = mysql_query($query_datosstocknoti2, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti2 = mysql_fetch_assoc($datosstocknoti2);
$datosstocknoti2 = mysql_num_rows($datosstocknoti2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti3 = "SELECT * FROM bebida WHERE bebida.beb_stocktotal> 0";
$datosstocknoti3 = mysql_query($query_datosstocknoti3, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti3 = mysql_fetch_assoc($datosstocknoti3);
$totalRows_datosstocknoti3 = mysql_num_rows($datosstocknoti3);




$varDato_datosstocknoti4  = "0";
if (isset($_GET["recordIDs"])) {
  $varDato_datosstocknoti4  = $_GET["recordIDs"];
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti4 = sprintf("SELECT * FROM plato WHERE plato.pla_stocktotal<= plato.pla_stockminimo and  plato.pla_codigo = %s", GetSQLValueString($varDato_datosstocknoti4, "int"));
$datosstocknoti4 = mysql_query($query_datosstocknoti4, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti4 = mysql_fetch_assoc($datosstocknoti4);
$datosstocknoti4 = mysql_num_rows($datosstocknoti4);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosstocknoti5 = "SELECT * FROM plato WHERE plato.pla_stocktotal> 0";
$datosstocknoti5 = mysql_query($query_datosstocknoti5, $conexion_restaurant) or die(mysql_error());
$row_datosstocknoti5 = mysql_fetch_assoc($datosstocknoti5);
$totalRows_datosstocknoti5 = mysql_num_rows($datosstocknoti5);

?>

<?php
  if (  $row_datosstocknoti2['beb_stocktotal']!=NULL or $row_datosstocknoti4['pla_stocktotal']!=NULL)
{
?>

<aside ui-view="" class="ng-scope "><ert-notifications-show notification="NotificationsShowCtrl.notification" class="ng-scope  ng-isolate-scope "><div class="content"><h2 ng-class="&quot;status-notification-&quot; + notification.type" class="status-notification-stock "><span class="ng-binding ">Se está agotando "<?php if (isset($row_datosstocknoti2['beb_codigo']) ) { echo $row_datosstocknoti2['beb_nombre'];}else {echo $row_datosstocknoti4['pla_nombre'];} ?>"</span></h2><section><div class="text"><span ng-bind-html="notification.body" class="ng-binding "><p>
  ¡Hola!
</p>
<p>
  Queremos comunicarte que el producto <strong><?php if (isset($row_datosstocknoti2['beb_codigo']) ) { echo $row_datosstocknoti2['beb_nombre'];}else {echo $row_datosstocknoti4['pla_nombre'];} ?></strong> está próximo a agotarse,
  solo quedan <strong><?php if (isset($row_datosstocknoti2['beb_codigo']) ) { echo $row_datosstocknoti2['beb_stocktotal'];}else {echo $row_datosstocknoti4['pla_stocktotal'];} ?> unid.</strong>.
</p>
<p>
  <a href="control-stock.php?recordID<?php if (isset($row_datosstocknoti2['beb_codigo']) ) { echo "";}else {echo "s";} ?>=<?php if (isset($row_datosstocknoti2['beb_codigo']) ) { echo $row_datosstocknoti2['beb_codigo'];}else {echo $row_datosstocknoti4['pla_codigo'];} ?>">
    Ir a Control de Stock
  </a>
</p>
</span><p class="text-date ng-binding ">Mensaje recibido el <script type="text/javascript"> var meses = new Array ("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"); var f=new Date(); document.write(f.getDate() + " de " + meses[f.getMonth()] + " de " + f.getFullYear()); </script></p></div></section></div></ert-notifications-show></aside>

<?php
}
?>  
