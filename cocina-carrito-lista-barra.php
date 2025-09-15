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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE orden SET ord_estado=%s, ord_total=%s WHERE ord_codigo=%s",
                       GetSQLValueString($_POST['ord_estado'], "text"),
                       GetSQLValueString($_POST['ord_total'], "double"),
                       GetSQLValueString($_POST['ord_codigo'], "int"));

  mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
  $Result1 = mysql_query($updateSQL, $conexion_restaurant) or die(mysql_error());
  


  $updateGoTo = "index.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT *,ordenproducto.flg_del as flg FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE  ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1 and    ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."'");
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);


 

$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE  orden.ord_estado!=1  AND orden.mes_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdoc = "SELECT * FROM documento WHERE documento.ord_codigo='".$row_datosorden['ord_codigo']."'";
$datosdoc = mysql_query($query_datosdoc, $conexion_restaurant) or die(mysql_error());
$row_datosdoc = mysql_fetch_assoc($datosdoc);
$totalRows_datosdoc = mysql_num_rows($datosdoc);
?>
<ert-show-sale-items class="sales-view ng-isolate-scope " sale="sale"><ul class="list show items stated additions"><!-- ngRepeat: addition in sale.additions -->
   <script>
function asegurar()
{
alert("Ha enviado el plato correctamente");
return rc;
}
      </script>
 <?php   $preciototal = 0;?>
  <?php if ($row_datoscarrito) {  do { ?>
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class=" <?php 
  if ($row_datoscarrito['flg']==1 )
  echo "ng-scope"; 
else 
  if ($row_datoscarrito['flg']==0 )
  echo "canceled "; 
  else 
  echo " "; ?>">
    <div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="<?php  if ($row_datoscarrito['beb_codigo']!="") { echo ObtenerNombreBebida ($row_datoscarrito['beb_codigo']);} else{ echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']); }?>" class="ng-binding ">
     <?php  if ($row_datoscarrito['beb_codigo']!="") { echo ObtenerNombreBebida ($row_datoscarrito['beb_codigo']);} else{  echo ObtenerNombreProducto ($row_datoscarrito['pla_codigo']); }?></span></strong>
     <span class="price ng-binding "><em class="ng-binding "></em></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito['beb_codigo']!="") {  echo $row_datoscarrito['orp_cantidad'] * ObtenerNombrePrecioBebida ($row_datoscarrito['beb_codigo']);} else {  echo $row_datoscarrito['orp_cantidad'] * ObtenerNombrePrecio ($row_datoscarrito['beb_codigo']);} ?></span> <!-- ngIf: !disableCancellation -->
     <td class="col-icon">
      <ert-icon-button class="icon-delivery-sent button-simple button-stated status-delivery-sent ng-isolate-scope " title="Marcar como Enviado">
     
      <button class="button-icon" <?php 
  if ( $row_datoscarrito['flg']==0) 
  echo "disabled"; 
else 
 
  echo ""; ?> onClick=" window.location.href='cocina-carrito-deletebebidas.php?recordID=<?php echo $row_datoscarrito['orp_codigo']; ?>&mes_codigo=<?php echo $row_datoscarrito["mes_codigo"]; ?>' "><span class="icon"></span></button>
   
</ert-icon-button>
   </td></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarrito['orp_descripcion']; ?></p></div></li>
      <?php  if  ($row_datoscarrito['beb_codigo']!="") { $preciototal =  $preciototal +  $row_datoscarrito['orp_cantidad'] * ObtenerNombrePrecioBebida ($row_datoscarrito['beb_codigo']);} else{  $preciototal =  $preciototal +  $row_datoscarrito['orp_cantidad'] *  ObtenerNombrePrecio ($row_datoscarrito['beb_codigo']); }?>
    <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));}
    else  echo  "" ?>
  <!-- end ngRepeat: addition in sale.additions --><!-- end ngRepeat: addition in sale.additions --><!-- ngRepeat: discount in sale.discounts --></ul></ert-show-sale-items>
<ert-sale-total sale="sale" class="ng-isolate-scope "><div class="total"><span>Total:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal, 2, ',', '.'); ?></strong></div></ert-sale-total>
<div class="button-container end"><div ert-can="create_discounts" class="ng-isolate-scope  "></div>


</div>


<!-- Modal -->

<?php
mysql_free_result($datoscarrito);

mysql_free_result($datosdoc);
mysql_free_result($datosorden);
?>
