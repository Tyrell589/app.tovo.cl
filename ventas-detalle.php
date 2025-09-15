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

$varDato_datosorden = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosorden = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = sprintf("SELECT * FROM orden WHERE orden.ord_codigo = %s", GetSQLValueString($varDato_datosorden, "int"));
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

//OBETENER CLIENTES SIN IMPORTAR ESTADO
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasclientest = sprintf("SELECT * FROM cliente WHERE cli_codigo = '".$row_datosorden['cli_codigo']."'");
$datosventasclientest = mysql_query($query_datosventasclientest, $conexion_restaurant) or die(mysql_error());
$row_datosventasclientest = mysql_fetch_assoc($datosventasclientest);
$totalRows_datosventasclientest = mysql_num_rows($datosventasclientest);

//MOSTRAR TODOS LOS PRODUCTOS DE LA ORDEN PARA LA IMPRESION 28122020

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosimpisdefault = sprintf("SELECT * FROM impresoras WHERE  impresoras.imp_isdefault=1");
$datosimpisdefault = mysql_query($query_datosimpisdefault, $conexion_restaurant) or die(mysql_error());
$row_datosimpisdefaults = mysql_fetch_assoc($datosimpisdefault);
$totalRows_datosimpisdefault = mysql_num_rows($datosimpisdefault);

$varDato_datoscarritoI = "0";
if (isset($row_datosorden["ord_codigo"])) {
  $varDato_datoscarritoI = $row_datosorden["ord_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoI = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo=%s and ordenproducto.orp_eliminadoporusuario=0 and orp_impresion=0",GetSQLValueString($varDato_datoscarritoI, "int"));
$datoscarritoI = mysql_query($query_datoscarritoI, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoI = mysql_fetch_assoc($datoscarritoI);
$totalRows_datoscarritoI = mysql_num_rows($datoscarritoI);


$varDato_datoscarritoIC = "0";
if (isset($row_datosorden["ord_codigo"])) {
  $varDato_datoscarritoIC = $row_datosorden["ord_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoIC = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo=%s and ordenproducto.orp_eliminadoporusuario=0 and orp_impresion=0",GetSQLValueString($varDato_datoscarritoIC, "int"));
$datoscarritoIC = mysql_query($query_datoscarritoIC, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoIC = mysql_fetch_assoc($datoscarritoIC);
$totalRows_datoscarritoIC = mysql_num_rows($datoscarritoIC);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoS = sprintf("SELECT   *
    FROM ordenproducto 
    LEFT JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  LEFT JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON (plato.coc_codigo = cocinas.coc_codigo or bebida.coc_codigo = cocinas.coc_codigo)
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."'  and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
 GROUP BY impresoras.imp_nombre",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoS = mysql_query($query_datoscarritoS, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoS = mysql_fetch_assoc($datoscarritoS);
$totalRows_datoscarritoS = mysql_num_rows($datoscarritoS);

//IMPRESION DE TICKET COMPLETO

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoSC = sprintf("SELECT   *
    FROM ordenproducto 
    LEFT JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  LEFT JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON (plato.coc_codigo = cocinas.coc_codigo or bebida.coc_codigo = cocinas.coc_codigo)
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."'  and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0 
 GROUP BY impresoras.imp_nombre ",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoSC = mysql_query($query_datoscarritoSC, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoSC = mysql_fetch_assoc($datoscarritoSC);
$totalRows_datoscarritoSC = mysql_num_rows($datoscarritoSC);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoSpla = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON plato.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY plato.coc_codigo,impresoras.imp_codigo, cocinas.coc_codigo",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoSpla = mysql_query($query_datoscarritoSpla, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoSpla = mysql_fetch_assoc($datoscarritoSpla);
$totalRows_datoscarritoSpla = mysql_num_rows($datoscarritoSpla);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoSbeb = sprintf("SELECT   *
    FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo
            INNER JOIN cocinas 
            ON bebida.coc_codigo = cocinas.coc_codigo
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
    
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."' and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0
         GROUP BY bebida.coc_codigo,impresoras.imp_codigo, cocinas.coc_codigo",GetSQLValueString($varDato_datosorden, "int"));
$datoscarritoSbeb = mysql_query($query_datoscarritoSbeb, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoSbeb = mysql_fetch_assoc($datoscarritoSbeb);
$totalRows_datoscarritoSbeb = mysql_num_rows($datoscarritoSbeb);


 //TERMINAR MOSTRAR TODOS LOS PRODUCTOS DE LA ORDEN PARA LA IMPRESION 28122020


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenclientes = sprintf("SELECT * FROM cliente WHERE cli_codigo = '".$row_datosorden['cli_codigo']."'");
$datosordenclientes = mysql_query($query_datosordenclientes, $conexion_restaurant) or die(mysql_error());
$row_datosordenclientes = mysql_fetch_assoc($datosordenclientes);
$totalRows_datosordenclientes = mysql_num_rows($datosordenclientes);

$varDato_datosdetalleventas = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosdetalleventas = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdetalleventas = sprintf("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo = %s and ordenproducto.orp_eliminadoporusuario=0", GetSQLValueString($varDato_datosdetalleventas, "int"));
$datosdetalleventas = mysql_query($query_datosdetalleventas, $conexion_restaurant) or die(mysql_error());
$row_datosdetalleventas = mysql_fetch_assoc($datosdetalleventas);
$totalRows_datosdetalleventas = mysql_num_rows($datosdetalleventas);

 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2 = "SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."' and ordenproducto.orp_eliminadoporusuario=1";
$datoscarrito2 = mysql_query($query_datoscarrito2, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2);
$totalRows_datoscarrito2 = mysql_num_rows($datoscarrito2);

$varDato_datosdocumento = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosdocumento = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdocumento = sprintf("SELECT * FROM documento WHERE documento.ord_codigo = %s", GetSQLValueString($varDato_datosdocumento, "int"));
$datosdocumento = mysql_query($query_datosdocumento, $conexion_restaurant) or die(mysql_error());
$row_datosdocumento = mysql_fetch_assoc($datosdocumento);
$totalRows_datosdocumento = mysql_num_rows($datosdocumento);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultaventas = "SELECT ord_codigo FROM orden where ord_codigo='".$_GET['recordID']."'";
$consultaventas = mysql_query($query_consultaventas, $conexion_restaurant) or die(mysql_error());
$row_consultaventas = mysql_fetch_assoc($consultaventas);
$totalRows_consultaventas = mysql_num_rows($consultaventas);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2c = "SELECT * FROM ordenproducto WHERE   ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."' ";
$datoscarrito2c = mysql_query($query_datoscarrito2c, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2c = mysql_fetch_assoc($datoscarrito2c);
$totalRows_datoscarrito2c = mysql_num_rows($datoscarrito2c);

//CONSULTA DETALLE DE M PAGOS
$varDato_datosdetallempagos = "0";
if (isset($_GET["recordID"])) {
  $varDato_datosdetallempagos = $_GET["recordID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosdetallempagos = sprintf("SELECT sum((ord_totalpago1 IS NOT NULL) + (ord_totalpago2 IS NOT NULL) + (ord_totalpago3 IS NOT NULL) + (ord_totalpago4 IS NOT NULL) + (ord_totalpago5 IS NOT NULL) + (ord_totalpago6 IS NOT NULL) + (ord_totalpago7 IS NOT NULL) + (ord_totalpago8 IS NOT NULL)  + (ord_totalpago9 IS NOT NULL) + (ord_totalpago10 IS NOT NULL) + (ord_totalpago11 IS NOT NULL) + (ord_totalpago12 IS NOT NULL) + (ord_totalpago13 IS NOT NULL) + (ord_totalpago14 IS NOT NULL) + (ord_totalpago15 IS NOT NULL) ) as totalmpagos FROM orden WHERE orden.ord_codigo = %s", GetSQLValueString($varDato_datosdetallempagos, "int"));
$datosdetallempagos = mysql_query($query_datosdetallempagos, $conexion_restaurant) or die(mysql_error());
$row_datosdetallempagos = mysql_fetch_assoc($datosdetallempagos);
$totalRows_datosdetallempagos = mysql_num_rows($datosdetallempagos);



                  // 17:16:18
$hoyd = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosorden['ord_fecha'];
$originalDatetimedelivery = $row_datosorden['ord_timedelivery'];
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
$minutosTotaless= ($v_HorasPartess[0] * 60) + $v_HorasPartess[1];

//devolverá 600 que serán los minutos totales.
$Obtenerdiferenciahora = $minutosTotaless-$originalDatetimedelivery;
$hoydia = date("H:i"); 
//hora a convertir a minutos
$horaEntradasss= ''.$hoydia.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartesss = explode(":", $horaEntradasss);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotalesss= ($v_HorasPartesss[0] * 60) + $v_HorasPartesss[1];
$Obtenerdiferenciahorafinal = $minutosTotalesss-$minutosTotaless-$originalDatetimedelivery ;
?>
    <script>
function asegurar()
{
rc=confirm("¿Seguro que desea eliminar esta venta?");
return rc;
}
</script>
<script>
$(document).ready(function() {
    $('a[data-confirmee]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro que desea eliminar esta venta?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirmee'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
<!-- MUESTRA EL MODAL PARA MOSTRAR CLIENTES -->
  <div id="div-resultsclientes"></div>


<aside ui-view="" class="ng-scope "><ert-sales-show sale="SalesShowCtrl.currentSale()" class="ng-scope  ng-isolate-scope ">

<div class="content"><h2 class="ng-scope <?php if ($row_datosorden['ord_delivery']==1) { ?>
<?php
$statusClass = '';

if (strpos($fullUrl, "delivery.php") !== false) {
  switch ($row_datosorden['ord_estadodelivery']) {
    case 1:
      $statusClass = "status-delivery-preparing";
      break;
    case 2:
      $statusClass = "status-delivery-sent";
      break;
    case 3:
      $statusClass = "status-delivery-returned";
      break;
  }
}

echo $statusClass;
?>

<?php }else{?>
<?php echo ""; ?><?php }?>"><span>Venta <?php echo $row_datosorden['ord_codigo']; ?></span>
<div ng-show="fiscalPrinterAvailable" class="ng-hide ">
<div ng-show="fiscalPrinterAvailable" class="ng-hide "><ert-icon-button class="icon-print-ticket ng-isolate-scope "  title="Imprimir Ticket Fiscal">


<!-- empieza a validar si existen impresoras para realizar la impresion / IMPRIME TODOS LOS DATOS PRECIOS, MONTOS, ETC-->
<?php
if ($totalRows_datoscarritoSC>=3) 
{
?>
<?php include('controladorimpresion.php'); ?>

<?php
  }
  else 
 { ?>


<?php
if ($totalRows_datoscarritoSC==2) 
{
?>

<?php
if (isset($row_datoscarritoSpla['imp_nombre']) || isset($row_datoscarritoSbeb['imp_nombre']))
{
?>
<?php
if ($row_datoscarritoSpla['imp_nombre']==$row_datoscarritoSbeb['imp_nombre'] || $row_datoscarritoSpla['imp_nombre']==$row_datoscarritoSpla['imp_nombre'] || $row_datoscarritoSbeb['imp_nombre']==$row_datoscarritoSbeb['imp_nombre']) 
{
?>

<?php include('controladorimpresion.php'); ?>
<?php
  }
  else 
 { ?>
  <!-- si no son iguales las impresoras -->
<?php include('controladorimpresion.php'); ?>
<?php }?>
<?php
  }
  else 
 { ?>
<?php }?>

<?php
  }
  else 
 { ?>
<!-- si no hay 2 registros muestro este div -->
<?php
if ($totalRows_datoscarritoSC==1) 
{
?>
<!-- si no hay 1 registros con la misma impresora muestro este div -->

<?php include('controladorimpresion.php'); ?>
<?php
  }
  else 
 { ?>
    <!-- muestro sin no hay data -->
<button <?php 
  if  ($row_datosorden['ord_codigo']==$row_datosdocumento['ord_codigo'])
  echo ""; 
else 
 
  echo "disabled"; ?>  onClick=" window.open('generar-impresion-comanda.php?&recordID=<?php echo $row_datosorden['ord_codigo']; ?>','_blank');"   class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="icon"></span></button>

<?php }?>

<?php }?>



<?php }?>
<!-- termina a validar si existen impresoras para realizar la impresion-->


</ert-icon-button></div>
</div>

<ert-icon-button class="icon-print-order ng-isolate-scope " disabled="iconPrintOrderDisabled(sale)" on-click="onIconPrintOrderClick(sale)" title="Ver Documentos">
<button <?php 
  if ($row_datosorden['ord_codigo']== $row_datosdocumento['ord_codigo']) 
  echo ""; 
else 
 
  echo "disabled"; ?>  onClick=" window.location.href='documentos.php?recordID=<?php echo $row_datosdocumento['doc_codigo']; ?>'" class="button-icon"><span class="icon"></span></button></ert-icon-button>
<div ert-can="update_sales" class="ng-isolate-scope  "><ert-icon-button class="icon-edit ng-isolate-scope " disabled="iconEditSaleDisabled(sale)"  title="Editar Venta">

<button disabled class="button-icon" ><span class="icon"></span></button></ert-icon-button></div>
<div ert-can="cancel_sales" class="ng-isolate-scope  "><ert-icon-button class="icon-trash ng-isolate-scope " disabled="iconCancelSaleDisabled(sale)"  title="Eliminar Venta">
<a  <?php 
  if ($row_datosorden['ord_estado']!=1 or $row_datosorden['flg_del']==0) 
  echo ""; 
else 
 
  echo "href='ventas-eliminar.php?recordID=".$row_datosorden['ord_codigo']."'"; ?>  data-confirmee="Are you sure you want to delete?"><button <?php 
  if ($row_datosorden['ord_estado']!=1 or $row_datosorden['flg_del']==0) 
  echo "disabled"; 
else 
 
  echo ""; ?>  class="button-icon" ><span class="icon"></span></button></a></ert-icon-button></div></h2>


  <?php if ($totalRows_consultaventas > 0) { // Show if recordset not empty ?>

            <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosorden['ord_fecha'];
$originalDate2 = $row_datosorden['ord_fechacierre'];
$newDatev = date("d/m/Y H:i:s", strtotime($originalDate));
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>
<section><ert-show-sale-info-large sale="sale" class="ng-isolate-scope ">
<ul class="list show">
<input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">
<li><label><span>Hora Inicio</span> <strong><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></strong></label></li><li><label><span>Hora Cierre</span> <strong><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datosorden['ord_fechacierre']) ) { echo $newDatev2; }else {}?></ert-datetime></strong></label></li>


<?php
if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1) 
{
?>
<li><label><span>Origen </span><strong class="ng-binding "><?php
if ($row_datosorden['ord_delivery']==1) 
{
?><?php if ($row_datosorden['ord_deliverymenuonline']==1 ) { echo 'Tienda Online'; }else {}?><?php
  }
  else 
 { ?>Tienda Online<?php }?> <?php
if (!empty($row_datosorden['ord_fechaprogramaonline']) && !empty($row_datosorden['ord_horaprogramaonline'])) {
    echo "Programado";
}
?></strong></label></li>
<li><label><span>Tipo </span><strong class="ng-binding "><?php
if ($row_datosorden['ord_delivery']==1) 
{
?>Delivery <?php
  }
  else if ($row_datosorden['ord_mostrador']==1) 
 { ?>Mostrador
 <?php
  }
  else 
 { ?>Local <?php }?>
</strong></label></li>
<?php
  }
  else 
 { ?>
<li><label><span>Tipo </span><strong class="ng-binding "><?php 
  if ($row_datosorden['ord_delivery']==0 )
  echo "Local"; 
  else 
  echo "Delivery"; 
  
  ?></strong></label></li>


  <?php }?>


<li><label><span>Estado</span> <strong class="ng-binding ">
<?php 

  if($row_datosorden['ord_estado']==0 )
  echo "En Curso"; 
  else if ($row_datosorden['ord_estado']==2 )
  echo "Pagando"; 
  else if ($row_datosorden['ord_estado']==1 and $row_datosorden['flg_del']==0)
  echo "Eliminada"; 
else if ($row_datosorden['ord_estado']==1 )
  echo "cerrada"; 
  ?></strong></label></li>


<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>
  

<?php
  }
  else 
 { ?>
    <li ng-show="sale.tableId"><label><span>Mesa</span> <strong class="ng-binding "><?php echo ObtenerNumeroMesa( $row_datosorden['mes_codigo']); ?></strong></label></li>

  <li ng-show="sale.people"><label><span>Personas</span> <strong class="ng-binding "><?php echo $row_datosorden['ord_personas']; ?></strong></label></li>

    
<?php }?>
<?php
if ($row_datosorden['usu_codigo']!=0) 
{
?>

  <li ng-show="sale.userId"><label><span><?php if ( $row_datosorden['ord_delivery']==1 ) {?>Repartidor<?php } else { ?>Camarero<?php }?></span> <strong class="ng-binding "><?php echo ObtenerNombreUsuario($row_datosorden['usu_codigo']); ?></strong></label></li>

<?php
  }
  else 
 { ?>
<?php }?>



<?php
if ( isset($row_datosorden['cli_codigo']))
{
?>
  <li ng-show="sale.guestId"><label><span>Cliente</span> <strong class="ng-binding "><?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerNombresClient($row_datosorden['cli_codigo']); }else {}?></strong> <?php
if ( isset($row_datosordenclientes['cli_codigo']))
{
?><a  onclick="verDetalleClientes(/<?php echo $row_datosorden['cli_codigo']; ?>/)"> - Ver datos del cliente</a><?php
  }
  else 
 { ?>
<?php }?></label></li>

<?php
  }
  else 
 { ?>
<?php }?>

   <?php
if ( isset($row_datosorden['ord_timedelivery']) && $row_datosorden['ord_estadodelivery']==2 && $row_datosorden['flg_del']==1 || isset($row_datosorden['ord_timedelivery']) && $row_datosorden['ord_estadodelivery']==1 && $row_datosorden['flg_del']==1 || isset($row_datosorden['ord_timedelivery']) && $row_datosorden['ord_estadodelivery']==3 && $row_datosorden['flg_del']==1) 
{
?>
<?php
if ($row_datosorden['ord_estado']==0 && $row_datosorden['ord_delivery']==1) 
{
?>


  <li ng-show="sale.deliveryData.estimatedTime"><label><span>Tiempo estimado </span><strong class="ng-binding "><?php echo $row_datosorden['ord_timedelivery']; ?> minutos <span class="span-muted ng-binding  ng-hide "><?php
if ( $Obtenerdiferenciahorafinal>0 && $row_datosorden['ord_estadodelivery']==1 ) 
{
?>(Retraso de <?php echo $Obtenerdiferenciahorafinal; ?> minutos)<?php
  }
  else 
 { ?>
<?php }?></span></strong></label></li>
<?php
  }
  else 
 { ?>
<?php }?>



<?php
  }
  else 
 { ?>


  <?php }?>



<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>
  
<li><label><span>Teléfono </span><strong class="ng-binding "><?php echo ObtenerNumeroTelefono($row_datosorden["cli_codigo"]); ?></strong></label></li>
      <li><label><span>Dirección </span><strong class="ng-binding "><?php echo ObtenerDireccion($row_datosorden["cli_codigo"]); ?> <?php echo ObtenerNumero($row_datosorden["cli_codigo"]); ?> <?php echo ObtenerPiso($row_datosorden["cli_codigo"]); ?> <?php echo ObtenerBarrio($row_datosorden["cli_codigo"]); ?></strong></label></li>
<?php
  }
  else 
 { ?>
   

<?php }?>

  <li ng-show="sale.comment" class="ng-hide "><label><span>Comentario</span> <em class="ng-binding "><?php if (isset($row_datosorden['ord_comentario']) ) { echo $row_datosorden['ord_comentario']; }else {}?></em></label></li>

<?php if (!empty($row_datosorden['ord_fechaprogramaonline']) && !empty($row_datosorden['ord_horaprogramaonline'])): ?>
  <li class="ng-scope">
    <label>
      <span class="ng-binding">Fecha y hora programada</span>
      <strong>
        <ert-datetime class="ng-binding ng-isolate-scope">
          <?= date("d/m/y", strtotime($row_datosorden['ord_fechaprogramaonline'])) . ' ' . $row_datosorden['ord_horaprogramaonline']; ?>
        </ert-datetime>
      </strong>
    </label>
  </li>
<?php endif; ?>

<?php
if ($row_datosorden['ord_delivery']==1 && $row_obtenervariable['var_seguimientoonline'] == 1 || $row_datosorden['ord_mostrador']==1 && $row_obtenervariable['var_seguimientoonline'] == 1) 
{
?>


    <ert-sale-tracking-link class="ng-isolate-scope">
        <li class="ng-scope">
            <label>
                <span class="ng-binding">Seguimiento</span>
                <strong>
                    <a class="link-portal ng-binding"  target="_blank" href="tracking.php?tracking=<?php echo $row_datosorden['ord_codigo']; ?>">Ver pedido</a>
                    <ert-copy-to-clipboard class="ng-isolate-scope">
                        <button title="Copiar enlace"><span class="icon icon-clipboard"></span></button>
                        <ert-toast class="ng-isolate-scope"></ert-toast>
                    </ert-copy-to-clipboard>
                </strong>
            </label>
        </li>
    </ert-sale-tracking-link>
<?php
function obtenerTextoEstado($row) {
    // Pedido cancelado
    if ($row['flg_del'] == 0) {
        return "CANCELADO";
    }

    // Pedido entregado
    if ($row['ord_estadodelivery'] == 3 || $row['ord_estadomostrador'] == 3) {
        return "ENTREGADO";
    }

    // Pedido en camino
    if ($row['ord_estadodelivery'] == 2 || $row['ord_estadomostrador'] == 2) {
        return "EN CAMINO";
    }

    // Pedido en preparación
    if ($row['ord_estadodelivery'] == 1 || $row['ord_estadomostrador'] == 1 ) {
        return "EN PREPARACIÓN";
    }

    // Pedido en verificación
    if ($row['ord_estadodelivery'] == 5 || $row['ord_estadomostrador'] == 5) {
        return "EN VERIFICACIÓN";
    }

    // Pedido pendiente (por defecto)
    return "EN PREPARACIÓN";
}
?>

<li>

    <label>
        <span class="ng-binding">Estado </span>
        <strong class="ng-binding">
            <?php echo obtenerTextoEstado($row_datosorden); ?>
        </strong>
    </label>
</li>

<?php } ?>





  </ul></ert-show-sale-info-large></section>




    <?php
if ($row_datosorden['ord_total']==0 and $row_datosdetalleventas['orp_eliminadoporusuario']==0 and $row_datoscarrito2['orp_eliminadoporusuario']==0 and $row_datosorden['ord_estado']==1)
{
?>
    

    

<?php }
else{
?> 


       <?php
if (isset($row_datosdetalleventas['orp_codigo']) )
{
?>
     
    
    
<?php
}
?>
    <section ng-show="sale.additions.length"><h3>Adiciones</h3><section>

    <ert-show-sale-items class="sales-view ng-isolate-scope " disable-cancellation="" sale="sale"><ul class="list show items stated additions"><!-- ngRepeat: addition in sale.additions --><!-- end ngRepeat: addition in sale.additions -->
        <?php   $preciototal = 0;?>
         <?php   $preciocarro = 0;?>
     <?php   $precioadiciones = 0;?>
<!-- carrito lista activo -->
  <?php if ($row_datosdetalleventas) {  do { ?>
    
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope <?php 
  if ($row_datosorden['ord_estado']==1 )
  echo " status-paid "; 
  else 
  echo ""; 
  
  ?>"><div class="item"><span class="count ng-binding "><?php echo $row_datosdetalleventas['orp_cantidad']; ?></span> <strong class="item-label"><span title="" class="ng-binding ">
     <?php  if ($row_datosdetalleventas['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datosdetalleventas['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datosdetalleventas['beb_codigo']);}?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdetalleventas['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datosdetalleventas['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datosdetalleventas['beb_codigo']), 2, ',', '.');}?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datosdetalleventas['pla_codigo']!="") {  $preciocarro =$row_datosdetalleventas['orp_precio'];} else  $preciocarro = $row_datosdetalleventas['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datosdetalleventas['orp_descripcion']; ?> <?php

if (isset($row_datosdetalleventas['orp_textodelete']))
{
?><span ng-show="addition.cancellationComment" class="ng-binding   ">- CANCELADO: <?php echo $row_datosdetalleventas['orp_textodelete']; ?> </span><?php }
else{
?>  <?php }?></p></div>

<?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datosdetalleventas['orp_codigo']."' and flg_del=1";
$datoscarritoadic = mysql_query($query_datoscarritoadic, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic);
$totalRows_datoscarritoadic = mysql_num_rows($datoscarritoadic);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadicsuma = "SELECT sum(adiciones.adi_costo) as suma  FROM adiciones WHERE adiciones.orp_codigo='".$row_datosdetalleventas['orp_codigo']."' and flg_del=1";
$datoscarritoadicsuma = mysql_query($query_datoscarritoadicsuma, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadicsuma = mysql_fetch_assoc($datoscarritoadicsuma);
$totalRows_datoscarritoadicsuma = mysql_num_rows($datoscarritoadicsuma);
//SUMA ADICIONES DEL PRODUCTO EN CARRITO

?>
<ul  class="ng-scope ">
  <?php if ($row_datoscarritoadic) {  do { ?>
    <li ng-repeat="comboAddition in addition.comboAdditions" class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic['ing_codigo']); ?></span></strong> <span class="price ng-binding "><?php if (isset($row_datoscarritoadic['adi_costo']) && $row_datoscarritoadic['adi_costo']!=NULL && $row_datoscarritoadic['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic = mysql_fetch_assoc($datoscarritoadic));}
    else  echo  "" ?>
    </ul></li>
      <?php  if  ($row_datosdetalleventas['pla_codigo']!="") { $preciototal =  $preciototal + $precioadiciones + $row_datosdetalleventas['orp_precio'];} else{$preciototal =  $preciototal + $precioadiciones +  $row_datosdetalleventas['orp_precio']; }?>
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  -->      
<?php if  ($row_datosdetalleventas['pla_codigo']!="") {  $precioadiciones =  $row_datoscarritoadicsuma['suma'];} else   $precioadiciones =   $row_datoscarritoadicsuma['suma'];?>
<!-- echo number_format($precioadiciones, 2, ',', '.'); --> 
<!-- VALIDO EL COSTO DE TODAS LAS ADICIONES PARA EL CARRITO ACTIVO  --> 

    <?php } while ($row_datosdetalleventas = mysql_fetch_assoc($datosdetalleventas));}
    else  echo  "" ?>
<!-- carrito lista activo -->

<!-- carrito lista eliminados -->
 <?php if ($row_datoscarrito2) {  do { ?>
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope canceled">
   <div class="item"><span class="count ng-binding "><?php echo $row_datoscarrito2['orp_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding ">
     <?php  if ($row_datoscarrito2['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarrito2['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarrito2['beb_codigo']);}?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datoscarrito2['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datoscarrito2['beb_codigo']), 2, ',', '.');}?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarrito2['pla_codigo']!="") {  $preciocarro =$row_datoscarrito2['orp_precio'];} else  $preciocarro = $row_datoscarrito2['orp_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarrito2['orp_descripcion']; ?> <?php

if (isset($row_datoscarrito2['orp_textodelete']))
{
?><span  class="ng-binding   ">- CANCELADO: <?php echo $row_datoscarrito2['orp_textodelete']; ?> </span><?php }
else{
?>  <?php }?></p><?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic2 = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito2['orp_codigo']."' and flg_del=1";
$datoscarritoadic2 = mysql_query($query_datoscarritoadic2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2);
$totalRows_datoscarritoadic2 = mysql_num_rows($datoscarritoadic2);

?>
<ul  class="ng-scope ">
  <?php if ($row_datoscarritoadic2) {  do { ?>
    <li ng-repeat="comboAddition in addition.comboAdditions" class="ng-scope "><div class="item"><span class="count ng-binding "><?php echo $row_datoscarritoadic2['adi_cantidad']; ?> </span><strong class="item-label"><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic2['ing_codigo']); ?></span></strong><span class="price ng-binding "><?php if (isset($row_datoscarritoadic2['adi_costo']) && $row_datoscarritoadic2['adi_costo']!=NULL && $row_datoscarritoadic2['adi_costo']!=0) {?><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datoscarritoadic2['adi_costo'], 2, ',', '.'); ?> <?php } else { ?> - <?php }?></span></div></li>
    <?php } while ($row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2));}
    else  echo  "" ?>   </ul></li>

    <?php } while ($row_datoscarrito2 = mysql_fetch_assoc($datoscarrito2));}
    else  echo  "" ?>
<!-- carrito lista eliminados -->


 <?php
if (isset($row_datosorden['ord_descuento']) )
{
?>
<li class="bill-subtotal  " ng-show="sale.discounts.length"><div class="item"><span class="item-label">Subtotal</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>
<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Descuento  <?php
if (isset($row_datosorden['ord_porcentaje']) )
{
?><?php echo number_format($row_datosorden['ord_porcentaje'], 2, ',', '.'); ?> %<?php
}

?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?>-<?php echo number_format($row_datosorden['ord_descuento'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>

<?php
if (isset($row_datosorden['ord_costoenvio']) )
{
?>


<li class="bill-modifier ng-scope " ng-class="{ 'canceled': shippingCost.canceled }" ng-repeat="shippingCost in sale.shippingCosts"><div class="item"><span class="item-label">Costo de envío </span><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_costoenvio'], 2, ',', '.'); ?></span><!-- ngIf: !disableCancellation --></div></li>


  <?php
}

?>

    <!-- end ngRepeat: addition in sale.additions --><!-- ngRepeat: discount in sale.discounts --></ul></ert-show-sale-items>
    
    
    <ert-sale-total sale="sale" class="ng-isolate-scope ">
    <div class="total"><span>Total:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_total'], 2, ',', '.'); ?></strong></div></ert-sale-total>
    
    </section></section>
    
   



 <?php
if ($row_datosorden['ord_totalpago1']!=NULL)
{
?>
  <section ng-show="sale.payments.length"><!-- uiView: undefined --><ui-view class="ng-scope "><h3><span>Pagos</span><div ert-can="update_sales" class="ng-isolate-scope  "></div></h3><section><ert-show-payments payments="sale.payments" class="ng-isolate-scope "><ul class="list show items payment"><!-- ngRepeat: payment in payments -->

<!-- PAGO 1 -->
 <?php
if (isset($row_datosorden['ord_totalpago1']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago1'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>

<!-- PAGO 2 -->
 <?php
if (isset($row_datosorden['ord_totalpago2']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago2']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago2'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 3 -->
 <?php
if (isset($row_datosorden['ord_totalpago3']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago3']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago3'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 4 -->
 <?php
if (isset($row_datosorden['ord_totalpago4']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago4']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago4'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 5 -->
 <?php
if (isset($row_datosorden['ord_totalpago5']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago5']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago5'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 6 -->
 <?php
if (isset($row_datosorden['ord_totalpago6']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago6']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago6'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 7 -->
 <?php
if (isset($row_datosorden['ord_totalpago7']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago7']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago7'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 8 -->
 <?php
if (isset($row_datosorden['ord_totalpago8']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago8']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago8'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 9 -->
 <?php
if (isset($row_datosorden['ord_totalpago9']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago9']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago9'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 10 -->
 <?php
if (isset($row_datosorden['ord_totalpago10']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago10']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago10'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 11 -->
 <?php
if (isset($row_datosorden['ord_totalpago11']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago11']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago11'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 12 -->
 <?php
if (isset($row_datosorden['ord_totalpago12']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago12']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago12'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 13 -->
 <?php
if (isset($row_datosorden['ord_totalpago13']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago13']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago13'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 14 -->
 <?php
if (isset($row_datosorden['ord_totalpago14']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago14']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago14'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    

<!-- PAGO 15 -->
 <?php
if (isset($row_datosorden['ord_totalpago15']) )
{
?>
 <li ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosdocumento['doc_tipopago15']); ?></strong> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_totalpago15'], 2, ',', '.'); ?></span></div></li>
<?php }
else{
?><?php }?>    




  
  <!-- end ngRepeat: payment in payments --></ul></ert-show-payments></section></ui-view></section>

<?php }
else{
?> 

 





 <?php }?>









    
    <!-- Empieza propina -->
 <?php
if (isset($row_datosorden['ord_propina']) )
{
?>
   <section ng-show="sale.tips.length">
   <!-- uiView: -->
   <ui-view class="ng-scope ">
      <h3 class="ng-scope "><span>Propinas</span></h3>
      <section class="ng-scope ">
         <ert-show-tips tips="sale.tips" class="ng-isolate-scope ">
            <ul class="list show items payment">
               <!-- ngRepeat: tip in tips -->
               <li ng-repeat="tip in tips" class="ng-scope ">
                  <div class="item"><strong class="item-label ng-binding "><?php echo ObtenerNombreMpago($row_datosorden['ord_tipopagoprop']);?> </strong><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_propina'], 2, ',', '.'); ?></span></div>
               </li>
               <!-- end ngRepeat: tip in tips -->
            </ul>
         </ert-show-tips>
      </section>
   </ui-view>
</section>


     <?php }?>
      <?php
}

?>
     

<?php
// Mostrar el botón "Enviados" solo si el pedido no está cancelado ni entregado
if (
   //||$row_datosorden['ord_estadomostrador'] == 1
    $row_datosorden['ord_estadodelivery'] == 1 
) {
?>
    <div class="button-container ng-scope">
        <ert-button class="button-stated status-delivery-sent ng-isolate-scope">
            <a href="enviar-delivery.php?recordID=<?php echo $row_datosorden['ord_codigo']; ?>">
                <button class="button ng-isolate-scope">
                    <ng-transclude>Enviados</ng-transclude>
                </button>
            </a>
        </ert-button>
    </div>
<?php } ?>

<?php
// Mostrar el botón "Enviados" solo si el pedido no está cancelado ni entregado
if (
   //|| $row_datosorden['ord_estadomostrador'] == 2
    $row_datosorden['ord_estadodelivery'] == 2 
) {
?>
    <div class="button-container ng-scope">
        <ert-button class="button-stated status-delivery-returned ng-isolate-scope ">
          <a href="enviar-entregado.php?recordID=<?php echo $row_datosorden['ord_codigo']; ?>" >
                <button class="button ng-isolate-scope" >
                    <ng-transclude>Entregados</ng-transclude>
                </button>
            </a>
        </ert-button>
    </div>
<?php } ?>

<?php
// Mostrar el botón "Enviados" solo si el pedido no está cancelado ni entregado
if (
   //||$row_datosorden['ord_estadomostrador'] == 1
    $row_datosorden['ord_estadomostrador'] == 1 
) {
?>
    <div class="button-container ng-scope">
        <ert-button class="button-stated status-delivery-sent ng-isolate-scope">
            <a href="enviar-delivery-mostrador.php?recordID=<?php echo $row_datosorden['ord_codigo']; ?>">
                <button class="button ng-isolate-scope">
                    <ng-transclude>Enviados</ng-transclude>
                </button>
            </a>
        </ert-button>
    </div>
<?php } ?>

<?php
// Mostrar el botón "Enviados" solo si el pedido no está cancelado ni entregado
if (
   //|| $row_datosorden['ord_estadomostrador'] == 2
    $row_datosorden['ord_estadomostrador'] == 2 
) {
?>
    <div class="button-container ng-scope">
        <ert-button class="button-stated status-delivery-returned ng-isolate-scope ">
          <a href="enviar-entregado-mostrador.php?recordID=<?php echo $row_datosorden['ord_codigo']; ?>" >
                <button class="button ng-isolate-scope" >
                    <ng-transclude>Entregados</ng-transclude>
                </button>
            </a>
        </ert-button>
    </div>
<?php } ?>
    
    </div></ert-sales-show>




     <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>Al parecer no existe la venta o se eliminó definitivamente.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?></aside>
          <script src="js/jquery-2.1.0.min.js"></script>
        <script src="js/Impresora.js"></script>
        <script src="js/scriptcocinas.js"></script>
         <script src="js/scriptcomandas.js"></script>
        <script src="js/moment.min.js"></script>

<?php
mysql_free_result($datosorden);

mysql_free_result($datosdetalleventas);

mysql_free_result($datosdocumento);
?>
