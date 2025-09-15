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

$varDato_datosrol = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosrol = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosrol = sprintf("SELECT * FROM rol WHERE rol.rol_codigo = %s", GetSQLValueString($varDato_datosrol, "int"));
$datosrol = mysql_query($query_datosrol, $conexion_restaurant) or die(mysql_error());
$row_datosrol = mysql_fetch_assoc($datosrol);
$totalRows_datosrol = mysql_num_rows($datosrol);
?>





<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Plato</span></h2>

<?php echo $row_datosrol['rol_codigo']; ?><?php echo $row_datosrol['rol_nombre']; ?>


     
<ul class="list show"><li><label><span>Nombre</span> <strong class="ng-binding ">Jesus</strong></label></li><li><label><span>Email</span> <strong class="ng-binding ">sajkdjahskj@hotmail.com</strong></label></li><li><label><span>Teléfono</span> <strong class="ng-binding ">324234sadas</strong></label></li><li><label><span>Dirección</span> <strong class="ng-binding ">asdasd 32 2 dsfsf</strong></label></li><li><label><span>Nro. Tributario</span> <strong class="ng-binding "></strong></label></li><li><label><span>Tiene Cta. Cte.</span> <strong class="ng-binding ">No</strong></label></li><li><label><span>Activo</span> <strong class="ng-binding ">Si</strong></label></li></ul>
</section></div></ert-guests-new></aside>

<?php
mysql_free_result($datosrol);
?>
