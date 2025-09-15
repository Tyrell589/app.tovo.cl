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

$varDato_datosmensajes  = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosmensajes  = $_GET["recordID"];
}


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmensajes = sprintf("SELECT * FROM mensaje WHERE flg_del=1 and  mensaje.men_codigo = %s", GetSQLValueString($varDato_datosmensajes, "int"));
$datosmensajes = mysql_query($query_datosmensajes, $conexion_restaurant) or die(mysql_error());
$row_datosmensajes = mysql_fetch_assoc($datosmensajes);
$datosmensajes = mysql_num_rows($datosmensajes);



?>

<?php
  if (  $row_datosmensajes['men_codigo']!=NULL)
{
?>
        <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18

$originalDate2 = $row_datosmensajes['men_fecha'];
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>
<aside ui-view="" class="ng-scope "><ert-notifications-show notification="NotificationsShowCtrl.notification" class="ng-scope  ng-isolate-scope "><div class="content"><h2 ng-class="&quot;status-notification-&quot; + notification.type" class="status-notification-stock "><span class="ng-binding "><?php echo $row_datosmensajes['men_asunto']; ?></span></h2><section><div class="text"><span ng-bind-html="notification.body" class="ng-binding ">
<p>
  ¡Hola!
</p>
<p>
 <?php 
$code = preg_replace( "/\n([^\[$])/", "<p/>\\1", $row_datosmensajes['men_texto']); 
        echo $code; ?>
</p>


<?php 
if (isset($row_datosmensajes['cod_ingre'])) { 
    $url = "control-stock.php?recordIDIs=" . $row_datosmensajes['cod_ingre'];
    if (strpos($_SERVER['PHP_SELF'], 'control-stock.php') !== false) {
        // Si estamos en la página 'control-stock.php', entonces usamos esa URL
        $url = "control-stock.php?recordIDIs=" . $row_datosmensajes['cod_ingre'];
    }
    echo "<p><a href='" . $url . "'>Ir a Control de Stock</a></p>";
} 
?>

</span><p class="text-date ng-binding ">Mensaje recibido el <?php if (isset($row_datosmensajes['men_fecha']) ) { echo $newDatev2; }else {}?></p></div></section></div></ert-notifications-show></aside>

                                <?php 
# Avisamos que ya lo leimos
if($row_datosmensajes['men_leido'] != "si")
{
  mysql_query("UPDATE mensaje SET men_leido='si' WHERE men_codigo='".$_GET['recordID']."'",$conexion_restaurant) or die(mysql_error());
}
?>
<?php
}
?>  
