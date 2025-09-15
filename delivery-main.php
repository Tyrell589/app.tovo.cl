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


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);





$desde=date("Y-m-d");
$fecha = date('Y-m-j');
$hasta = strtotime ( '+1 day' , strtotime ( $fecha ) ) ;
$hasta = date ( 'Y-m-d' , $hasta );
$fechaorden="";
$hoydia = "";
$hoyd = date("Y/m/d H:i:s");   
$hoydia = date("Y-m-d"); 
$nuevafecha = strtotime ( '+1 day' , strtotime ( $hasta ) ) ;
$nuevafecha = date ( 'd/m/y 00:00:00' , $nuevafecha );



if(isset($_GET["f"])){
    
    $desde = $_GET['desde'];
$hasta = $_GET['hasta'];
}


if (isset($_REQUEST['desde'])) {
$_GET['desde']; 
} else {
$_GET['desde']= "";
}
if (isset($_REQUEST['hasta'])) {
$_GET['hasta']; 
} else {
$_GET['hasta']= "";
}

//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
  $desde = $hasta;
}

if(isset($hasta)==false){
  $hasta = $desde;
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas = "SELECT * FROM orden where    orden.ord_delivery=1 and orden.ord_estadodelivery=0 or orden.ord_estadodelivery=1  and flg_del=1 and  orden.ord_delivery=1 and orden.ord_estadodelivery=0 or orden.ord_estadodelivery=1 and flg_del=1 ORDER BY orden.ord_fecha DESC";
$datosventas = mysql_query($query_datosventas, $conexion_restaurant) or die(mysql_error());
$row_datosventas = mysql_fetch_assoc($datosventas);
$totalRows_datosventas = mysql_num_rows($datosventas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasregistros = "SELECT * FROM orden where orden.ord_fecha  like '%$desde%' and flg_del=1 or ord_fecha BETWEEN '$desde' AND '$hasta' and  flg_del=1 ORDER BY orden.ord_fecha DESC";
$datosventasregistros = mysql_query($query_datosventasregistros, $conexion_restaurant) or die(mysql_error());
$row_datosventasregistros = mysql_fetch_assoc($datosventasregistros);
$totalRows_datosventasregistros = mysql_num_rows($datosventasregistros);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas2 = "SELECT * FROM orden where  orden.ord_delivery=1 and  orden.ord_estadodelivery=2  and flg_del=1  and orden.ord_delivery=1  and orden.ord_estadodelivery=2 and flg_del=1 ORDER BY orden.ord_fecha DESC";
$datosventas2 = mysql_query($query_datosventas2, $conexion_restaurant) or die(mysql_error());
$row_datosventas2 = mysql_fetch_assoc($datosventas2);
$totalRows_datosventas2 = mysql_num_rows($datosventas2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas3 = "SELECT * FROM orden where  orden.ord_fecha  like '%$desde%' and orden.ord_delivery=1 and  orden.ord_estadodelivery=3  and flg_del=1 or ord_fecha BETWEEN '$desde' AND '$hasta' and orden.ord_delivery=1  and orden.ord_estadodelivery=3 and flg_del=1 ORDER BY orden.ord_fecha DESC";
$datosventas3 = mysql_query($query_datosventas3, $conexion_restaurant) or die(mysql_error());
$row_datosventas3 = mysql_fetch_assoc($datosventas3);
$totalRows_datosventas3 = mysql_num_rows($datosventas3);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas4 = "SELECT * FROM orden where    orden.ord_delivery=1 and orden.ord_estadodelivery=5 and orden.ord_deliverymenuonline=1  or orden.ord_estadodelivery=5  and flg_del=1 and  orden.ord_delivery=1 and orden.ord_estadodelivery=5 and orden.ord_deliverymenuonline=1 or orden.ord_estadodelivery=5 and flg_del=1 and orden.ord_deliverymenuonline=1 ORDER BY orden.ord_fecha DESC";
$datosventas4 = mysql_query($query_datosventas4, $conexion_restaurant) or die(mysql_error());
$row_datosventas4 = mysql_fetch_assoc($datosventas4);
$totalRows_datosventas4 = mysql_num_rows($datosventas4);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosestadomesas = "SELECT * FROM mesa";
$datosestadomesas = mysql_query($query_datosestadomesas, $conexion_restaurant) or die(mysql_error());
$row_datosestadomesas = mysql_fetch_assoc($datosestadomesas);
$totalRows_datosestadomesas = mysql_num_rows($datosestadomesas);




mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscaja = "SELECT  var_nombre,var_moneda,var_correodel,var_telefonodel,var_direcciondel,var_costoenviomenu,var_enviodomicilio,var_estadomenuonline FROM variable where var_codigo=1";
$datoscaja = mysql_query($query_datoscaja, $conexion_restaurant) or die(mysql_error());
$row_datoscaja = mysql_fetch_assoc($datoscaja);
$totalRows_datoscaja = mysql_num_rows($datoscaja);

  function dias_transcurridos($fecha_i,$fecha_f)
{
  $dias = (strtotime($fecha_i)-strtotime($fecha_f))/86400;
  $dias   = abs($dias); $dias = floor($dias);   
  return $dias;
}
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
error_reporting(E_ERROR | E_WARNING | E_PARSE);
include('Connections/conexion.php');
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$urlnew = isset($_GET['urlnew']) ? strip_tags(mysqli_real_escape_string($con,$_GET['urlnew'])) : '';
$hostnew = isset($_GET['hostnew']) ? strip_tags(mysqli_real_escape_string($con,$_GET['hostnew'])) : '';
$fullUrlnew = isset($_GET['fullUrlnew']) ? strip_tags(mysqli_real_escape_string($con,$_GET['fullUrlnew'])) : '';
?>


   
         <div id="recargadodev">

<?php
if ($row_datoscaja['var_estadomenuonline']==1 or $totalRows_datosventas4>0) 
{
?>

<ert-delivery-table-0 guests="guests" sales="sales" class="ng-isolate-scope ">
   <div ng-show="salesInPendingCount || deliveryIntegration">
      <h3 class="tint-delivery-pending"><span class="icon icon-delivery-pending"></span> <span><span class="ng-binding ">Pendientes ( <?php echo $totalRows_datosventas4;?> )</span></span></h3>
      <div class="data-wrapper">
         <table class="data stated tint-delivery-pending">
            <thead>
               <tr>
                  <th class="col-id">ID</th>
                  <th>Recibido</th>
                  <th>Origen</th>
                  <th class="ng-binding ">Estado</th>
                  <th>Tipo</th>
                  <th>Cliente</th>
                  <th class="col-numeric">Total</th>
                  <th class="col-icon"></th>
               </tr>
            </thead>
            <tbody>
               <!-- ngRepeat: sale in salesInPendingState() | orderBy:"createdAt":true -->
                       <?php if($row_datosventas4) { do { ?>
<?php 
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate4 = $row_datosventas4['ord_fecha'];
$newDatev4 = date("d/m/Y H:i:s", strtotime($originalDate4));

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritodeliveryon = "SELECT * FROM ordenproductomenu WHERE ordenproductomenu.ord_codigo='".$row_datosventas4['ord_codigo']."' and ordenproductomenu.flg_del=0";
$datoscarritodeliveryon = mysql_query($query_datoscarritodeliveryon, $conexion_restaurant) or die(mysql_error());
$row_datoscarritodeliveryon = mysql_fetch_assoc($datoscarritodeliveryon);
$totalRows_datoscarritodeliveryon = mysql_num_rows($datoscarritodeliveryon);


 ?>
                 <tr onClick=" window.location.href='<?php
if ($row_datosventas4['ord_estado']>0) 
{
?><?php echo 'delivery.php?recordID='.$row_datosventas4['ord_codigo'].''; ?>
<?php
  }
  else 
 { ?>
<?php echo 'generar-orden.php?recordID='.$row_datosventas4['mes_codigo'].''; ?><?php }?>'" class="status-delivery-<?php if ($totalRows_datoscarritodeliveryon==0){?>accepted<?php }else{?>pending<?php }?> ng-scope <?php
$expectedUrls = array(
  "generar-orden.php?recordID={$row_datosventas4['mes_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "generar-orden.php?recordID={$row_datosventas4['mes_codigo']}",
  "generar-orden.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas4['mes_codigo']}",
  "delivery.php?recordID={$row_datosventas4['ord_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "delivery.php?recordID={$row_datosventas4['ord_codigo']}",
  "delivery.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas4['ord_codigo']}"
);

// Validación con ambos fullUrl y fullUrlnew
if (in_array($fullUrl, $expectedUrls) || in_array($fullUrlnew, $expectedUrls)) {
  echo 'active';
}
?>">
                  <th class="col-id ng-binding "><?php echo $row_datosventas4['ord_codigo']; ?></th>
                  <td>
                     <ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev4; ?></ert-datetime>
                  </td>
                  <td class="ng-binding "><?php if ($row_datosventas4['ord_deliverymenuonline']==1 ) { echo 'Tienda Online'; }else {}?>
<?php if (!empty($row_datosventas4['ord_fechaprogramaonline']) && !empty($row_datosventas4['ord_horaprogramaonline'])): ?>
  <p class="schedule-order ng-binding ng-scope">Programado</p>
<?php endif; ?>
                  </td>
<td><span class="status-label ng-binding "><?php if ($totalRows_datoscarritodeliveryon==0){?>Aceptado<?php }else{?>Pendiente<?php }?></span></td>
                  <td class="ng-binding ">A DOMICILIO</td>
                  <td>
                     <p class="ng-binding "><?php
if ( isset($row_datosventas4['cli_codigo']) ) {
  // Utilizamos la variable
  echo ObtenerNombresClient($row_datosventas4['cli_codigo']);
 
}else {
  // La variable no existe, si la usamos PHP devuelve un error

 
}
 ?></p>
                  </td>
                  <td class="col-numeric ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritodeliveryon = "SELECT ord_codigo,SUM(opm_precio) FROM ordenproductomenu WHERE ordenproductomenu.ord_codigo='".$row_datosventas4['ord_codigo']."' Group By ord_codigo ";
$datoscarritodeliveryon = mysql_query($query_datoscarritodeliveryon, $conexion_restaurant) or die(mysql_error());
$row_datoscarritodeliveryon = mysql_fetch_assoc($datoscarritodeliveryon);
$totalRows_datoscarritodeliveryon = mysql_num_rows($datoscarritodeliveryon);



                  echo number_format($row_datoscarritodeliveryon['SUM(opm_precio)']-$row_datosventas4['ord_descuento']+$row_datosventas4['ord_costoenvio'], 2, ',', '.'); ?></td>
                  <td class="col-icon"></td>
               </tr>
               <!-- end ngRepeat: sale in salesInPendingState() | orderBy:"createdAt":true -->
          <?php } while ($row_datosventas4 = mysql_fetch_assoc($datosventas4));
     } else {
?> <tr class="empty" >
            <td colspan="99">No hay pedidos.</td>
         </tr>
   <?php }?>
            </tbody>
         </table>
      </div>
      <div class="show-more-results">
         <ert-button class="button-light ng-isolate-scope " disabled="disableLoadMoreResults()" on-click="loadMoreResults()">
            <button class="button ng-isolate-scope " id="idmenuonline" onclick="javascript:recargardevmenuon();">
               <ng-transclude>Mostrar más resultados</ng-transclude>
            </button>
         </ert-button>
      </div>
   </div>
</ert-delivery-table-0>

<?php
  }
  else 
 { ?>

<?php }?>


      <ert-delivery-table-1 guests="guests" sales="sales" class="ng-isolate-scope ">
     <h3 class="tint-delivery-preparing"><span class="icon icon-delivery-preparing"></span> <span><span>En preparación </span> <!-- ngIf: salesDelayedCount --> <!-- ngIf: salesDelayedCount --> <span class="ng-binding ">( <?php echo $totalRows_datosventas;?> )</span></span></h3>
<div class="data-wrapper">
   <table class="data stated tint-delivery-preparing">
      <thead>
         <tr>
            <th class="col-id">ID</th>
            <th>Hora Inicio</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Cliente</th>
            <th>Repartidor</th>
            <th class="col-icon">Tiempo</th>
            <th class="col-numeric">Total</th>
            <th class="col-icon"></th>
         </tr>
      </thead>
      <tbody>
        <?php if($row_datosventas) { do { ?>
         <!-- ngRepeat: sale in salesInProgress() | orderBy:"createdAt":true -->
         <tr onClick=" window.location.href='<?php
if ($row_datosventas['ord_estado']>0) 
{
?><?php echo 'delivery.php?recordID='.$row_datosventas['ord_codigo'].''; ?>
<?php
  }
  else 
 { ?>
<?php echo 'generar-orden.php?recordID='.$row_datosventas['mes_codigo'].''; ?><?php }?>'" class="status-delivery-preparing ng-scope <?php
$expectedUrls = array(
  "generar-orden.php?recordID={$row_datosventas['mes_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "generar-orden.php?recordID={$row_datosventas['mes_codigo']}",
  "generar-orden.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas['mes_codigo']}",
  "delivery.php?recordID={$row_datosventas['ord_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "delivery.php?recordID={$row_datosventas['ord_codigo']}",
  "delivery.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas['ord_codigo']}"
);

// Validación con ambos fullUrl y fullUrlnew
if (in_array($fullUrl, $expectedUrls) || in_array($fullUrlnew, $expectedUrls)) {
  echo 'active';
}
?>">
  <?php 




$diactual = date("Y/m/d");
$fechadeventa = $row_datosventas['ord_fecha'];
$fechaventafinal = date("d/m/Y H:i:s", strtotime($fechadeventa));

$fechaActual = date("Y-m-d H:i:s"); 
$fechaRegistro = date("d-m-Y H:i:s", strtotime($fechadeventa));
$segundosFechaActual = strtotime($fechaActual);
$segundosFechaRegistro = strtotime($fechaRegistro);
$segundosTranscurridos = $segundosFechaActual - $segundosFechaRegistro;
$diasTranscurridos = $segundosTranscurridos / 86400;
$diastranscurridosf = round($diasTranscurridos+1);
  $minutostranscurridos = round(($segundosTranscurridos / 60));

// Ejemplo de uso:
//echo dias_transcurridos(''.$fechaventafinal.'',''.$diactual.'');
// Salida : 17
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosventas['ord_fecha'];
$originalDatetimedelivery = $row_datosventas['ord_timedelivery'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));

//obtener horas de delivery
$newDatevdeliverya = date("H:i", strtotime($originalDate));
$newDatevdelivery = date("H:i", strtotime($originalDatetimedelivery));
// hora para enviar 
$newDatevdeliveryenvio = date("i", strtotime($originalDate))-$originalDatetimedelivery;
//hora a convertir a minutos
$horaEntrada = ''.$newDatevdelivery.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartes = explode(":", $horaEntrada);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotales= ($v_HorasPartes[0] / 60) + $v_HorasPartes[1];


//hora a convertir a minutos
$horaEntradass= ''.$newDatevdeliverya.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartess = explode(":", $horaEntradass);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotaless= (($v_HorasPartess[0] * 60))*$diastranscurridosf + $v_HorasPartess[1];

//devolverá 600 que serán los minutos totales.
$Obtenerdiferenciahora = $minutosTotaless-$originalDatetimedelivery;
$hoydia = date("H:i"); 
//hora a convertir a minutos
$horaEntradasss= ''.$hoydia.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartesss = explode(":", $horaEntradasss);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotalesss= ($v_HorasPartesss[0] * 60) + $v_HorasPartesss[1];
$Obtenerdiferenciahorafinal = $minutosTotalesss-$minutosTotaless ;
$Obtenerdiferenciahorafinales = $minutosTotalesss-$minutosTotaless-$originalDatetimedelivery ;
$Obtenerdiferenciahorafinalef =  $minutostranscurridos;
?>

   <th class="col-id ng-binding <?php
if ( isset($row_datosventas['ord_timedelivery']) && $Obtenerdiferenciahorafinales>0 )
{
?><?php echo "status-delivery-preparing-error"; ?><?php
  }
elseif ( isset($row_datosventas['ord_timedelivery']) && $row_datosventas['ord_timedelivery']<$Obtenerdiferenciahorafinalef)
 { ?>
  <?php echo "status-delivery-preparing-error"; ?><?php
  }
  else 
 { ?><?php }?>"><?php echo $row_datosventas['ord_codigo']; ?></th>
   <td>
      <ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime>
   </td>
   <td>
      <!-- ngIf: !googlePlaceIdByUber(sale) -->
      <p  class="ng-binding  ng-scope "><?php echo ObtenerDireccion($row_datosventas["cli_codigo"]); ?> <?php echo ObtenerNumero($row_datosventas["cli_codigo"]); ?> <?php echo ObtenerPiso($row_datosventas["cli_codigo"]); ?> <?php echo ObtenerBarrio($row_datosventas["cli_codigo"]); ?></p>
      <!-- end ngIf: !googlePlaceIdByUber(sale) --><!-- ngIf: googlePlaceIdByUber(sale) -->
   </td>
   <td>
      <p class="ng-binding "><?php echo ObtenerNumero($row_datosventas["cli_codigo"]); ?></p>
   </td>
   <td>
      <p class="ng-binding "><?php
if ( isset($row_datosventas['cli_codigo']) ) {
  // Utilizamos la variable
  echo ObtenerNombresClient($row_datosventas['cli_codigo']);
 
}else {
  // La variable no existe, si la usamos PHP devuelve un error

 
}
 ?></p>
   </td>
   <td>
      <p class="ng-binding "><?php  echo ObtenerNombreUsuario($row_datosventas['usu_codigo']); ?></p>
   </td>
   <td><span ng-class="{ 'span-error': isDeliveryDelayed(sale)}" class="ng-binding <?php
if ( isset($row_datosventas['ord_timedelivery']) && $Obtenerdiferenciahorafinales>0 )
{
?><?php echo "span-error"; ?><?php
  }
elseif ( isset($row_datosventas['ord_timedelivery']) && $row_datosventas['ord_timedelivery']<$Obtenerdiferenciahorafinalef)
 { ?>
  <?php echo "span-error"; ?><?php
  }
  else 
 { ?><?php }?>">hace <?php
if ( $Obtenerdiferenciahorafinales>0 ) 
{
?><?php echo $Obtenerdiferenciahorafinalef; ?><?php
  }
  else 
 { ?>
<?php echo $Obtenerdiferenciahorafinalef; ?>
<?php }?> min.</span></td>
   <td class="col-numeric ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas['ord_total'], 2, ',', '.'); ?></td>
   <td class="col-icon">
      <ert-icon-button class="icon-delivery-sent button-simple button-stated status-delivery-sent ng-isolate-scope "  title="Marcar como Enviado">
      <?php
if ($row_datosventas['ord_estadodelivery']==0)
{
?>
  <button class="button-icon" <?php if ($row_datosventas['ord_estadodelivery']==0 ) { echo 'disabled="disabled"'; }else {}?>><span class="icon"></span></button></a></ert-icon-button>
<?php
  }
  else 
 { ?>
<a href="enviar-delivery.php?recordID=<?php echo $row_datosventas['ord_codigo']; ?>" >
      <button class="button-icon" <?php if ($row_datosventas['ord_estadodelivery']==0 ) { echo 'disabled="disabled"'; }else {}?>><span class="icon"></span></button></a>
  <?php }?> 
</ert-icon-button>
   </td>

</tr>

 <?php } while ($row_datosventas = mysql_fetch_assoc($datosventas));
     } else {
?> <tr class="empty" ng-show="(sales | object2Array | filter: inProgressState).length === 0">
            <td colspan="99">No hay pedidos.</td>
         </tr>
   <?php }?>


      </tbody>
   </table>
</div>
         <div class="show-more-results tint-delivery-preparing">
            <ert-button class="button-light ng-isolate-scope " disabled="disableLoadMoreResults()" on-click="loadMoreResults()">
               <button id="idpreparados" onclick="javascript:recargardevpre();" class="button ng-isolate-scope " >
                  <ng-transclude>Mostrar más resultados</ng-transclude>
               </button>
            </ert-button>
         </div>
      </ert-delivery-table-1>
      <ert-delivery-table-2 guests="guests" sales="sales" class="ng-isolate-scope ">
        <h3 class="tint-delivery-sent"><span class="icon icon-delivery-sent"></span> <span class="ng-binding ">Enviados ( <?php echo $totalRows_datosventas2; ?> )</span></h3>
         <div class="data-wrapper">
            <table class="data stated tint-delivery-sent">
               <thead>
                  <tr>
                     <th class="col-id">ID</th>
                     <th>Hora Inicio</th>
                     <th>Dirección</th>
                     <th>Teléfono</th>
                     <th>Cliente</th>
                     <th>Repartidor</th>
                     <th class="col-numeric">Total</th>
                     <th class="col-icon"></th>
                  </tr>
               </thead>
               <tbody>
                  <?php if($row_datosventas2) { do { ?>
                                    <?php 
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosventas2['ord_fecha'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate)); ?>
              <tr onClick=" window.location.href='<?php
if ($row_datosventas2['ord_estado']>0) 
{
?><?php echo 'delivery.php?recordID='.$row_datosventas2['ord_codigo'].''; ?>
<?php
  }
  else 
 { ?>
<?php echo 'ventas.php?recordID='.$row_datosventas2['ord_codigo'].''; ?><?php }?>'" class="status-delivery-sent ng-scope <?php
$expectedUrls = array(
  "generar-orden.php?recordID={$row_datosventas2['mes_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "generar-orden.php?recordID={$row_datosventas2['mes_codigo']}",
  "generar-orden.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas2['mes_codigo']}",
  "delivery.php?recordID={$row_datosventas2['ord_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "delivery.php?recordID={$row_datosventas2['ord_codigo']}",
  "delivery.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas2['ord_codigo']}"
);

// Validación con ambos fullUrl y fullUrlnew
if (in_array($fullUrl, $expectedUrls) || in_array($fullUrlnew, $expectedUrls)) {
  echo 'active';
}
?>" ><th class="col-id ng-binding "><?php echo $row_datosventas2['ord_codigo']; ?></th><td><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></td><td><!-- ngIf: !googlePlaceIdByUber(sale) --><p ng-if="!googlePlaceIdByUber(sale)" class="ng-binding  ng-scope "><?php echo ObtenerDireccion($row_datosventas2["cli_codigo"]); ?> <?php echo ObtenerNumero($row_datosventas2["cli_codigo"]); ?> <?php echo ObtenerPiso($row_datosventas2["cli_codigo"]); ?> <?php echo ObtenerBarrio($row_datosventas2["cli_codigo"]); ?></p><!-- end ngIf: !googlePlaceIdByUber(sale) --><!-- ngIf: googlePlaceIdByUber(sale) --></td><td><p class="ng-binding "><?php echo ObtenerNumero($row_datosventas2["cli_codigo"]); ?></p></td><td><p class="ng-binding "><?php
if ( isset($row_datosventas2['cli_codigo']) ) {
  // Utilizamos la variable
  echo ObtenerNombresClient($row_datosventas2['cli_codigo']);
 
}else {
  // La variable no existe, si la usamos PHP devuelve un error

 
}
 ?></p></td><td><p class="ng-binding "><?php  echo ObtenerNombreUsuario($row_datosventas2['usu_codigo']); ?></p></td><td class="col-numeric ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas2['ord_total'], 2, ',', '.'); ?></td>

 <td class="col-icon"><ert-icon-button class="icon-delivery-returned button-simple button-stated status-delivery-returned ng-isolate-scope " disabled="closeSaleDisabled(sale)" on-click="closeSale(sale)" title="Marcar como Entregado">
<a href="enviar-entregado.php?recordID=<?php echo $row_datosventas2['ord_codigo']; ?>" >
 <button class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="icon"></span></button></a></ert-icon-button></td>

 </tr>
 <?php } while ($row_datosventas2 = mysql_fetch_assoc($datosventas2));
     } else {
?> <tr class="empty" ng-show="(sales | object2Array | filter: inProgressState).length === 0">
            <td colspan="99">No hay pedidos enviados.</td>
         </tr>
   <?php }?>
               </tbody>
            </table>
         </div>
         <div class="show-more-results tint-delivery-sent">
            <ert-button class="button-light ng-isolate-scope " disabled="disableLoadMoreResults()" on-click="loadMoreResults()">
               <button class="button ng-isolate-scope " id="idenviados" onclick="javascript:recargardevenv();">
                  <ng-transclude>Mostrar más resultados</ng-transclude>
               </button>
            </ert-button>
         </div>


      </ert-delivery-table-2>
      <ert-delivery-table-3 guests="guests" sales="sales" class="ng-isolate-scope ">
        <h3 class="tint-delivery-returned"><span class="icon icon-delivery-returned"></span> <span>Entregados ( <?php echo $totalRows_datosventas3;?> )</span></h3>
         <div class="data-wrapper">
            <table class="data stated tint-delivery-returned">
               <thead>
                  <tr>
                     <th class="col-id">ID</th>
                     <th>Hora Inicio</th>
                     <th>Dirección</th>
                     <th>Teléfono</th>
                     <th>Cliente</th>
                     <th>Repartidor</th>
                     <th class="col-numeric">Total</th>
                     <th class="col-icon"></th>
                  </tr>
               </thead>
               <tbody>
                   <?php if($row_datosventas3) { do { ?>
                                       <?php 
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
                  // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosventas3['ord_fecha'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate)); ?>
              <tr onClick=" window.location.href='<?php
if ($row_datosventas3['ord_estado']>0) 
{
?><?php echo 'delivery.php?recordID='.$row_datosventas3['ord_codigo'].''; ?>
<?php
  }
  else 
 { ?>
<?php echo 'ventas.php?recordID='.$row_datosventas3['ord_codigo'].''; ?><?php }?>'" class="status-delivery-returned ng-scope <?php
$expectedUrls = array(
  "generar-orden.php?recordID={$row_datosventas3['mes_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "generar-orden.php?recordID={$row_datosventas3['mes_codigo']}",
  "generar-orden.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas3['mes_codigo']}",
  "delivery.php?recordID={$row_datosventas3['ord_codigo']}&desde={$desde}&hasta={$hasta}&f=",
  "delivery.php?recordID={$row_datosventas3['ord_codigo']}",
  "delivery.php?desde={$desde}&f=&hasta={$hasta}&recordID={$row_datosventas3['ord_codigo']}"
);

// Validación con ambos fullUrl y fullUrlnew
if (in_array($fullUrl, $expectedUrls) || in_array($fullUrlnew, $expectedUrls)) {
  echo 'active';
}
?>"><th class="col-id ng-binding "><?php echo $row_datosventas3['ord_codigo']; ?></th><td><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></td><td><!-- ngIf: !googlePlaceIdByUber(sale) --><p ng-if="!googlePlaceIdByUber(sale)" class="ng-binding  ng-scope "><?php echo ObtenerDireccion($row_datosventas3["cli_codigo"]); ?> <?php echo ObtenerNumero($row_datosventas3["cli_codigo"]); ?> <?php echo ObtenerPiso($row_datosventas3["cli_codigo"]); ?> <?php echo ObtenerBarrio($row_datosventas3["cli_codigo"]); ?></p><!-- end ngIf: !googlePlaceIdByUber(sale) --><!-- ngIf: googlePlaceIdByUber(sale) --></td><td><p class="ng-binding "><?php echo ObtenerNumero($row_datosventas3["cli_codigo"]); ?></p></td><td><p class="ng-binding "><?php
if ( isset($row_datosventas3['cli_codigo']) ) {
  // Utilizamos la variable
  echo ObtenerNombresClient($row_datosventas3['cli_codigo']);
 
}else {
  // La variable no existe, si la usamos PHP devuelve un error

 
}
 ?></p></td><td><p class="ng-binding "><?php  echo ObtenerNombreUsuario($row_datosventas3['usu_codigo']); ?></p></td><td class="col-numeric ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventas3['ord_total'], 2, ',', '.'); ?></td><td class="col-icon"></td></tr>
 <?php } while ($row_datosventas3 = mysql_fetch_assoc($datosventas3));
     } else {
?> <tr class="empty" ng-show="(sales | object2Array | filter: inProgressState).length === 0">
            <td colspan="99">No hay pedidos entregados.</td>
         </tr>
   <?php }?>
               </tbody>
            </table>
         </div>
         <div class="show-more-results tint-delivery-returned">
            <ert-button class="button-light ng-isolate-scope " disabled="disableLoadMoreResults()" on-click="loadMoreResults()">
               <button id="identregados" onclick="javascript:recargardevent();" class="button ng-isolate-scope " >
                  <ng-transclude>Mostrar más resultados</ng-transclude>
               </button>
            </ert-button>
         </div>
      </ert-delivery-table-3>
   </div> 


