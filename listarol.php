<?php require_once('Connections/conexion_restaurant.php'); ?><?php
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

$colname_DetailRS1 = "-1";
if (isset($_GET['recordID'])) {
  $colname_DetailRS1 = $_GET['recordID'];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_DetailRS1 = sprintf("SELECT * FROM rol WHERE rol_codigo = %s ORDER BY rol.rol_nombre ASC", GetSQLValueString($colname_DetailRS1, "int"));
$DetailRS1 = mysql_query($query_DetailRS1, $conexion_restaurant) or die(mysql_error());
$row_DetailRS1 = mysql_fetch_assoc($DetailRS1);
$totalRows_DetailRS1 = mysql_num_rows($DetailRS1);
?>
<aside ui-view="" class="ng-scope "><ert-guests-new class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Nuevo Rol</span></h2>

<table border="1" align="center">
  <tr>
    <td>rol_codigo</td>
    <td><?php echo $row_DetailRS1['rol_codigo']; ?></td>
  </tr>
  <tr>
    <td>rol_nombre</td>
    <td><?php echo $row_DetailRS1['rol_nombre']; ?></td>
  </tr>
  <tr>
    <td>flg_del</td>
    <td><?php echo $row_DetailRS1['flg_del']; ?></td>
  </tr>
</table>
</section></div></ert-guests-new></aside>


<?php
mysql_free_result($DetailRS1);
?>