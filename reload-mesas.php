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
$numeromesa="";
if(isset($_POST["mes_numero"])){
    $numeromesa=$_POST["textfield"];
}

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesas = "SELECT * FROM mesa  where mesa.mes_numero   like '%$numeromesa%' and mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120 ORDER BY mesa.mes_numero ASC";
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasm = "SELECT * FROM mesa  where mesa.mes_numero   like '%$numeromesa%' and mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120 ORDER BY mesa.mes_numero ASC ";
$datosmesasm = mysql_query($query_datosmesasm, $conexion_restaurant) or die(mysql_error());
$row_datosmesasm = mysql_fetch_assoc($datosmesasm);
$totalRows_datosmesasm = mysql_num_rows($datosmesasm);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestadom = "SELECT * FROM mesa WHERE mesa.mes_estado =0 and mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120 or mesa.mes_estado =2 and mesa.cme_codigo=2  and cme_codigo!=99 and cme_codigo!=120";
$datosmesasestadom = mysql_query($query_datosmesasestadom, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestadom = mysql_fetch_assoc($datosmesasestadom);
$totalRows_datosmesasestadom = mysql_num_rows($datosmesasestadom);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscaja = "SELECT * FROM arqueodinero where arq_estado=0";
$datoscaja = mysql_query($query_datoscaja, $conexion_restaurant) or die(mysql_error());
$row_datoscaja = mysql_fetch_assoc($datoscaja);
$totalRows_datoscaja = mysql_num_rows($datoscaja);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_categoriamesa = "SELECT * FROM categoriamesa where cme_codigo!=99 and cme_codigo!=120";
$categoriamesa = mysql_query($query_categoriamesa, $conexion_restaurant) or die(mysql_error());
$row_categoriamesa = mysql_fetch_assoc($categoriamesa);
$totalRows_categoriamesa = mysql_num_rows($categoriamesa);



mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_categoriamesa3 = "SELECT * FROM categoriamesa  where cme_codigo!=99 and cme_codigo!=120";
$categoriamesa3 = mysql_query($query_categoriamesa, $conexion_restaurant) or die(mysql_error());
$row_categoriamesa3 = mysql_fetch_assoc($categoriamesa3);
$totalRows_categoriamesa3 = mysql_num_rows($categoriamesa3);

             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
error_reporting(E_ERROR | E_WARNING | E_PARSE);
include('Connections/conexion.php');
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$urlnew = strip_tags(mysqli_real_escape_string($con,$_GET['urlnew']));
$hostnew = strip_tags(mysqli_real_escape_string($con,$_GET['hostnew']));
$fullUrlnew = strip_tags(mysqli_real_escape_string($con,$_GET['fullUrlnew']));
?>


 <main id="recargado">   


<div class="wrapper-title"><div class="content"><h1 class="azulito"><ert-tables-tabs class="title-tabs-wrapper ng-isolate-scope " current-room-id="currentRoomId"><ul class="title-tabs"><!-- ngRepeat: room in rooms -->
  <?php if($row_categoriamesa) { do { 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestado = "SELECT * FROM mesa WHERE mesa.mes_estado =0  and mesa.cme_codigo='".$row_categoriamesa['cme_codigo']."' OR mesa.mes_estado =2  and mesa.cme_codigo='".$row_categoriamesa['cme_codigo']."'";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);
    ?>
<li ng-class="{ active: isRoomActive(room.id) }" ng-repeat="room in rooms" class="ng-scope  <?php 
  if ($row_categoriamesa['cme_codigo']==1 )
  echo "active"; ?> "><a data-toggle="tab" href="#<?php echo  $row_categoriamesa['cme_nombre']; ?>"><span class="room-label ng-binding "><?php echo $row_categoriamesa['cme_nombre']; ?> </span><?php
if ($totalRows_datosmesasestado!=0 )
{
?><span class="room-count status-occupied ng-binding " ng-show="statusCount[room.id].payment"><?php echo $totalRows_datosmesasestado; ?> </span><?php
  }
  else 
 { ?>


<?php }?></a></li><!-- end ngRepeat: room in rooms -->

<?php } while ($row_categoriamesa = mysql_fetch_assoc($categoriamesa));

     } else {
?>  
   <?php }?> 




<!-- end ngRepeat: room in rooms --></ul></ert-tables-tabs><div ert-can-state="admin.rooms" class="ng-isolate-scope "><ert-icon-menu class="ng-isolate-scope "><div class="button-dropdown-wrapper" ng-class="{ open: active }" ng-click="toggleActive()"><button class="button-icon dropdown-toggle" data-toggle="dropdown"><span class="icon"></span></button><ul class="opposite"><ng-transclude><li class="ng-scope "><a ui-sref="admin.rooms.show({ roomId: currentRoomId })" href="mesas.php">Configurar salas y mesas</a></li></ng-transclude></ul></div></ert-icon-menu></div></h1></div></div>

<div class="tab-content">

  <?php if($row_categoriamesa3) { do { 
    mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_categoriamesa2 = "SELECT * FROM categoriamesa INNER JOIN mesa ON categoriamesa.cme_codigo=mesa.cme_codigo WHERE mesa.mes_numero   like '%$numeromesa%' and mesa.cme_codigo='".$row_categoriamesa3['cme_codigo']."' ORDER BY mesa.mes_numero ASC";
$categoriamesa2 = mysql_query($query_categoriamesa2, $conexion_restaurant) or die(mysql_error());
$row_categoriamesa2 = mysql_fetch_assoc($categoriamesa2);
$totalRows_categoriamesa2 = mysql_num_rows($categoriamesa2);



?>




   <div  class="tab-pane fade in <?php 
  if ($row_categoriamesa3['cme_codigo']==1 )
  echo "active"; ?>" id="<?php echo  $row_categoriamesa3['cme_nombre']; ?>">

    <div class="box-acciones box-acciones--bits">
<div class="wrapper table-grid-wrapper" id="div-btncantidadpersonas">
<div class="content" ng-style="{ fontSize: getFullZoom() }" >
  <?php if($row_categoriamesa2) { do { ?>
<?php
$mostrar_ready_items = false;
$mesa_codigo_actual = $row_categoriamesa2['mes_codigo'];

if ($row_categoriamesa2['mes_estado'] != 1 && $row_categoriamesa2['flg_del'] == 1) {

  $query_orden_mesa = sprintf("
    SELECT ord_codigo 
    FROM orden 
    WHERE mes_codigo = %s 
      AND ord_estado = 0 
      AND flg_del = 1 
    ORDER BY ord_codigo DESC 
    LIMIT 1",
    GetSQLValueString($mesa_codigo_actual, "int")
  );

  $orden_mesa = mysql_query($query_orden_mesa, $conexion_restaurant) or die(mysql_error());
  $row_orden_mesa = mysql_fetch_assoc($orden_mesa);

  if ($row_orden_mesa) {
    $orden_codigo_actual = $row_orden_mesa['ord_codigo'];

    // Contar productos que están en preparación (2) y que no han sido eliminados
    $query_total = sprintf("
      SELECT COUNT(*) AS total 
      FROM ordenproducto 
      WHERE ord_codigo = %s 
        AND orp_preparacion = 2 
        AND orp_eliminadoporusuario = 0",
      GetSQLValueString($orden_codigo_actual, "int")
    );
    $res_total = mysql_query($query_total, $conexion_restaurant) or die(mysql_error());
    $row_total = mysql_fetch_assoc($res_total);
    $total_preparando = $row_total['total'];

    // De esos, cuántos ya fueron entregados
    $query_entregados = sprintf("
      SELECT COUNT(*) AS total 
      FROM ordenproducto 
      WHERE ord_codigo = %s 
        AND orp_preparacion = 2 
        AND orp_entregado = 1 
        AND orp_eliminadoporusuario = 0",
      GetSQLValueString($orden_codigo_actual, "int")
    );
    $res_entregados = mysql_query($query_entregados, $conexion_restaurant) or die(mysql_error());
    $row_entregados = mysql_fetch_assoc($res_entregados);
    $total_entregados = $row_entregados['total'];

    // Mostrar div solo si hay productos pendientes por entregar
    if ($total_preparando > 0 && $total_entregados < $total_preparando) {
      $mostrar_ready_items = true;
    }
  }
}
?>





    <div  class="table-grid" ><!-- ngRepeat: table in tables | object2Array | filter: { roomId: currentRoomId } : true -->
      <ert-table  table="table" class="ng-scope  ng-isolate-scope ">
        <div class="table-placeholder  <?php 
  if ($row_categoriamesa2['mes_estado']==1 )
  echo "status-free"; 
else 
  if ($row_categoriamesa2['mes_estado']==2 )
  echo "status-payment"; 
  else 
  echo " status-occupied"; ?> <?php 
  if ($row_categoriamesa2['mes_diseno']==1 )
  echo ""; 
else 
  echo "table-large table-round"; ?> <?php
$expectedUrls = array(
  "seleccionarmesa.php?recordID={$row_categoriamesa2['mes_codigo']}"
);

// Validación con ambos fullUrl y fullUrlnew
if (in_array($fullUrl, $expectedUrls) || in_array($fullUrlnew, $expectedUrls)) {
  echo 'active';
}
?>
" ng-class="css()" ng-style="{ top: top(), left: left() }" ui-sref-active="active" style="top: 0em; left: 0em;">
          <a class="table"  href="<?php 
  if ($row_categoriamesa2['mes_estado']==0 || $row_categoriamesa2['mes_estado']==2)
  echo "generar-orden.php?recordID=".$row_categoriamesa2["mes_codigo"].""; 
  else 
  echo "seleccionarmesa.php?recordID=".$row_categoriamesa2["mes_codigo"].""; ?>" >

<?php if ($row_obtenervariable['var_estadoscocinakds'] == 1): ?>
<?php if ($mostrar_ready_items) { ?>
  <div class="table-ready-items-container ng-scope"><div class="table-ready-items"></div></div>
<?php } ?>
<?php endif; ?>

<div class="table-indicators"><div class="table-number"><span class="ng-binding "><?php echo $row_categoriamesa2['mes_numero']; ?></span></div>
<div class="table-waiter"><span ng-hide="!table.sale" class="ng-binding  ng-hide "><?php 
  if ($row_categoriamesa2['mes_estado']==0 || $row_categoriamesa2['mes_estado']==2)
  echo ObtenerNombreUsuario( $row_categoriamesa2['usu_codigo']);
  else 
  ?></span></div>
            <div class="table-count"><span  class="ng-binding  ng-hide "><?php 
  if ($row_categoriamesa2['mes_estado']==0 || $row_categoriamesa2['mes_estado']==2)
echo $row_categoriamesa2['mes_personas']; 
  else 
  ?></span> 
            <span class="table-count-reservation ng-binding  ng-hide "></span></div></div></a></div></ert-table>
      </div>
    <?php } while ($row_categoriamesa2 = mysql_fetch_assoc($categoriamesa2));

     } else {
?>  
   <?php }?> 
</div></div>    </div></div>




<?php } while ($row_categoriamesa3 = mysql_fetch_assoc($categoriamesa3));

     } else {
?>  
   <?php }?> 






</main>

