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
unset($_SESSION["shopping_cartadic"]);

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
$query_datosorden = sprintf("SELECT * FROM orden WHERE orden.ord_estado!=1  AND orden.mes_codigo= %s",GetSQLValueString($varDato_datosorden, "int"));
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
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."'  and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0 and ordenproducto.orp_impresionall=0
 GROUP BY impresoras.imp_nombre ",GetSQLValueString($varDato_datosorden, "int"));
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
$query_datoscarritoSA = sprintf("SELECT   *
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
$datoscarritoSA = mysql_query($query_datoscarritoSA, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoSA = mysql_fetch_assoc($datoscarritoSA);
$totalRows_datoscarritoSA = mysql_num_rows($datoscarritoSA);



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


///PARA NO REEIMRPMIR
$varDato_datoscarritoICR = "0";
if (isset($row_datosorden["ord_codigo"])) {
  $varDato_datoscarritoICR = $row_datosorden["ord_codigo"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoICR = sprintf("SELECT   *
    FROM ordenproducto 
    LEFT JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  LEFT JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            INNER JOIN cocinas 
            ON (plato.coc_codigo = cocinas.coc_codigo or bebida.coc_codigo = cocinas.coc_codigo)
            INNER JOIN impresoras 
            ON impresoras.coc_codigo = cocinas.coc_codigo
 WHERE ordenproducto.ord_codigo = '".$row_datosorden["ord_codigo"]."'  and ordenproducto.orp_eliminadoporusuario=0 and ordenproducto.orp_impresion=0 and ordenproducto.orp_impresionall=0
 GROUP BY impresoras.imp_nombre",GetSQLValueString($varDato_datoscarritoICR, "int"));
$datoscarritoICR = mysql_query($query_datoscarritoICR, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoICR = mysql_fetch_assoc($datoscarritoICR);
$totalRows_datoscarritoICR = mysql_num_rows($datoscarritoICR);


 //TERMINAR MOSTRAR TODOS LOS PRODUCTOS DE LA ORDEN PARA LA IMPRESION 28122020


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasclientes = sprintf("SELECT * FROM cliente WHERE cli_codigo = '".$row_datosorden['cli_codigo']."'");
$datosventasclientes = mysql_query($query_datosventasclientes, $conexion_restaurant) or die(mysql_error());
$row_datosventasclientes = mysql_fetch_assoc($datosventasclientes);
$totalRows_datosventasclientes = mysql_num_rows($datosventasclientes);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosvariabless = sprintf("SELECT * FROM variable WHERE var_codigo = 1");
$datosvariabless = mysql_query($query_datosvariabless, $conexion_restaurant) or die(mysql_error());
$row_datosvariabless = mysql_fetch_assoc($datosvariabless);
$totalRows_datosvariabless = mysql_num_rows($datosvariabless);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosfavoritosp = sprintf("SELECT * FROM plato WHERE pla_favorito = 1 and pla_estado=1 ORDER BY pla_nombre ASC");
$datosfavoritosp = mysql_query($query_datosfavoritosp, $conexion_restaurant) or die(mysql_error());
$row_datosfavoritosp = mysql_fetch_assoc($datosfavoritosp);
$totalRows_datosfavoritosp = mysql_num_rows($datosfavoritosp);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosfavoritosb = sprintf("SELECT * FROM bebida WHERE beb_favorito = 1 and beb_estado=1 ORDER BY beb_nombre ASC");
$datosfavoritosb = mysql_query($query_datosfavoritosb, $conexion_restaurant) or die(mysql_error());
$row_datosfavoritosb = mysql_fetch_assoc($datosfavoritosb);
$totalRows_datosfavoritosb = mysql_num_rows($datosfavoritosb);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritodeliveryon = "SELECT * FROM ordenproductomenu WHERE ordenproductomenu.ord_codigo='".$row_datosorden['ord_codigo']."' and ordenproductomenu.flg_del=0";
$datoscarritodeliveryon = mysql_query($query_datoscarritodeliveryon, $conexion_restaurant) or die(mysql_error());
$row_datoscarritodeliveryon = mysql_fetch_assoc($datoscarritodeliveryon);
$totalRows_datoscarritodeliveryon = mysql_num_rows($datoscarritodeliveryon);


 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritodeliveryon2 = "SELECT * FROM ordenproductomenu WHERE   ordenproductomenu.ord_codigo='".$row_datosorden['ord_codigo']."'  and ordenproductomenu.flg_del=1";
$datoscarritodeliveryon2 = mysql_query($query_datoscarritodeliveryon2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritodeliveryon2 = mysql_fetch_assoc($datoscarritodeliveryon2);
$totalRows_datoscarritodeliveryon2 = mysql_num_rows($datoscarritodeliveryon2);

 mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito2cA = "SELECT * FROM ordenproducto WHERE   ordenproducto.ord_codigo='".$row_datosorden['ord_codigo']."' ";
$datoscarrito2cA = mysql_query($query_datoscarrito2cA, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito2cA = mysql_fetch_assoc($datoscarrito2cA);
$totalRows_datoscarrito2cA = mysql_num_rows($datoscarrito2cA);


?>
<script type="text/javascript" language="javascript">


function imprimir(){
  if (parseInt(navigator.appVersion)>4)
    window.print();
}

</script>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("d/m/Y H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?> <?php
 if ($_GET["recordID"]!="")
{
?>
<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)


$diactual = date("Y/m/d");
$fechadeventa = $row_datosorden['ord_fecha'];
$fechaventafinal = date("d/m/Y H:i:s", strtotime($fechadeventa));

$fechaActual = date("Y-m-d H:i:s"); 
$fechaRegistro = date("d-m-Y H:i:s", strtotime($fechadeventa));
$segundosFechaActual = strtotime($fechaActual);
$segundosFechaRegistro = strtotime($fechaRegistro);
$segundosTranscurridos = $segundosFechaActual - $segundosFechaRegistro;
$diasTranscurridos = $segundosTranscurridos / 86400;
$diastranscurridosf = round($diasTranscurridos+1);
  $minutostranscurridos = round(($segundosTranscurridos / 60));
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
//$minutosTotales=  (($v_HorasPartes[0] * 60))*$diastranscurridos + $v_HorasPartes[1];


//hora a convertir a minutos
$horaEntradass= ''.$newDatevdeliverya.''; 
 
//realizamos una partición que separe la parte de la hora y la parte de los minutos
$v_HorasPartess = explode(":", $horaEntradass);
 
//la parte de la hora la multiplicamos por 60 para pasarla a minutos y así realizar la suma de los minutos totales
$minutosTotaless=(($v_HorasPartess[0] * 60))*$diastranscurridosf + $v_HorasPartess[1];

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
$Obtenerdiferenciahorafinal2 = $minutosTotalesss-$minutosTotaless-$originalDatetimedelivery ;
$Obtenerdiferenciahorafinalef =  $minutostranscurridos;
?>
<script>
$(document).ready(function() {
    $('a[data-confirme]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModal').length) {
            $('body').append('<div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Confirmación </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">¿Seguro desea eliminar este pedido?</div></div><div class="button-container"><a class="button button-action" id="dataConfirmOK">Aceptar</a> <button class="button button-light" data-dismiss="modal" aria-hidden="true">Cancelar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirme'));
        $('#dataConfirmOK').attr('href', href);
        $('#dataConfirmModal').modal({show:true});
        return false;
    });
});
</script>
        <script>
$(document).ready(function(){
  $("#myButton3").click(function(){
    $("#myButton3").addClass("loading");
  });
  $("#myButton2").click(function(){
    $("#myButton2").addClass("loading");
  });
  $("#myButtoneditventa").click(function(){
    $("#myButtonedit").addClass("loading");
  });
    $("#myButtoneditmover").click(function(){
    $("#myButtonedit").addClass("loading");
  });
});
</script>
<aside ui-view="" class="ng-scope " ><!-- ngIf: TablesShowCtrl.currentTable() -->
<ert-tables-show ng-if="TablesShowCtrl.currentTable()" table="TablesShowCtrl.currentTable()" class="ng-scope  ng-isolate-scope ">

<div class="content" >
<!-- MUESTRA EL MODAL PARA MOSTRAR CLIENTES -->
  <div id="div-resultsclientes"></div>
<form method="post" name="formeditorden" id="formeditorden"  action="<?php echo $editFormAction; ?>">
 <div class="registros" id="div-resultseditaorden"></div>
 </form>
<form method="post" name="formeditordenmovermesa" id="formeditordenmovermesa"  action="<?php echo $editFormAction; ?>">
 <div class="registros" id="div-resultseditaordenmovermesa"></div>
 </form>

 <form method="post" name="formeditordensepararmesa" id="formeditordensepararmesa"  action="<?php echo $editFormAction; ?>">
 <div class="registros" id="div-resultseditaordensepararmesa"></div>
 </form>


<div class="ng-scope " id="div_resultcarro">
<ert-table-header table="table" class="ng-isolate-scope ">
<!-- empieza delivery cabecera-->
<?php
if ($row_datosorden['ord_delivery']==0 && $row_datosorden['ord_mostrador']==0) 
{
?>
<h2 class="<?php 
  if ($row_datosmesas['mes_estado']==0 )
  echo "status-occupied "; 
else 
  if ($row_datosmesas['mes_estado']==2 )
  echo "status-payment "; 
  else 
  echo " "; ?>">
<span class="ng-binding ">Mesa <?php echo ObtenerNumeroMesa( $row_datosorden['mes_codigo']); ?></span>

<ng-transclude><div ert-can="print_control" class="ng-scope  ng-isolate-scope  ">
<div ng-show="fiscalPrinterAvailable" class="ng-hide "><ert-icon-button class="icon-print-ticket   ng-isolate-scope "  title="Imprimir Comanda Completa">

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
<button  onClick=" window.open('generar-impresion-comanda.php?&recordID=<?php echo $row_datosorden['ord_codigo']; ?>','_blank');"  class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="icon"></span></button>

<?php }?>

<?php }?>



<?php }?>
<!-- termina a validar si existen impresoras para realizar la impresion-->

</ert-icon-button>

<ert-icon-button class="icon-print-order ng-isolate-scope "  title="Imprimir Control de Mesa">

<!-- empieza a validar si existen impresoras para realizar la impresion / IMPRIME SOLO DATOS DEL PRODUCTO PARA COCINA-->
<?php
if ($totalRows_datoscarritoS>=3) 
{
?>
<?php include('controladorimpresioncocinas.php'); ?>

<?php
  }
  else 
 { ?>


<?php
if ($totalRows_datoscarritoS==2) 
{
?>

<?php
if (isset($row_datoscarritoSpla['imp_nombre']) || isset($row_datoscarritoSbeb['imp_nombre']))
{
?>
<?php
if ($row_datoscarritoSpla['imp_nombre']==$row_datoscarritoSbeb['imp_nombre']) 
{
?>

<?php include('controladorimpresioncocinas.php'); ?>
<?php
  }
  else 
 { ?>
  <!-- si no son iguales las impresoras -->

<?php include('controladorimpresioncocinas.php'); ?>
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
if ($totalRows_datoscarritoS==1) 
{
?>
<!-- si no hay 1 registros con la misma impresora muestro este div -->

<?php include('controladorimpresioncocinas.php'); ?>
<?php
  }
  else 
 { ?>
    <!-- muestro sin no hay data -->
<button  class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="icon"></span></button>

<?php }?>

<?php }?>



<?php }?>
<?php
if ($row_datosvariabless['var_reimpresioncontrolmesa']==1)
{
?>
<?php include('controladorimpresioncocinasall.php'); ?>
<?php }
else{
?>

<?php }?>
<!-- termina a validar si existen impresoras para realizar la impresion-->


</ert-icon-button>


</div>
<ert-icon-button class="icon-print-control ng-isolate-scope" title="Pedir Cuenta">
<button id="myButton3"  onClick="window.location.href='<?php 
  if ($row_datosmesas['mes_estado']==0)
  echo "pedir-cuenta.php?recordID=".$row_datosorden["mes_codigo"].""; 
  else 
    if ($row_datosmesas['mes_estado']==2 )
  echo "cancelar-pedir-cuenta.php?recordID=".$row_datosorden["mes_codigo"].""; ?>'" class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="h1-icon icon-linecons-thumbs-up" ng-class="iconClass"></span>
</button>
</ert-icon-button></div>
<div ert-can="update_sales" class="ng-scope  ng-isolate-scope  "><ert-icon-edit ng-click="setEditingSale(true)" title="Agregar Cliente" class="ng-isolate-scope ">
<button class="_1yife _5U-zz button-icon" onClick=" window.location.href='clientes.php?&ord_codigo=<?php echo $row_datosorden['ord_codigo']; ?>&mes_codigo=<?php echo $row_datosorden["mes_codigo"]; ?>'" ng-disabled="disabled"><span class=""><svg viewBox="0 0 24 24" style="width: 21px;height: 21px;"><path d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z"></path></svg></span></button></ert-icon-edit>
<?php if($_SESSION['MM_IdRol'] == "1" or $_SESSION['MM_IdRol'] == "2" or $row_datosorden['usu_codigo']==  $_SESSION['MM_IdUsuario']){ 
?>
<div ert-can="update_sales" class="ng-scope  ng-isolate-scope "><ert-icon-menu class="edit ng-isolate-scope " ><div class="button-dropdown-wrapper" ng-class="{ open: active }" ng-click="toggleActive()"><button class="button-icon dropdown-toggle" data-toggle="dropdown" id="myButtonedit"><span class="icon"></span></button><ul class="opposite"><ng-transclude><li class="ng-scope "><a title="Editar Venta" onclick="verDetalleEditOrden(/<?php echo $row_datosorden["mes_codigo"]; ?>/)" id="myButtoneditventa">Editar venta</a></li><li class="ng-scope "><a class="ng-binding  <?php if ($row_datosorden['ord_personas']==1)  { echo 'disabled'; }else {}?> " title="Separar Mesa"  onclick="verDetalleEditOrdenSepararMesa(/<?php echo $row_datosorden["mes_codigo"]; ?>/)" id="myButtoneditseparar">Separar mesa</a></li><li class="ng-scope "><a title="Mover Mesa" onclick="verDetalleEditOrdenMoverMesa(/<?php echo $row_datosorden["mes_codigo"]; ?>/)" id="myButtoneditmover">Mover a otra mesa</a></li></ng-transclude></ul></div></ert-icon-menu></div>
<?php
} 
?>

</div></ng-transclude>
</h2>
<?php
  }
  else 
 { ?>
<h2 class="<?php
if ($row_datosorden['ord_delivery']==1) 
{
?>status-delivery-preparing <?php
  }
  else 
 { ?><?php 
  if ($row_datosmesas['mes_estado']==0 )
  echo "status-delivery-preparing"; 
else 
  if ($row_datosmesas['mes_estado']==2 )
  echo "status-payment "; 
  else 
  echo "status-delivery-preparing "; ?> <?php }?>"><span class="ng-binding "><?php
if ($row_datosorden['ord_delivery']==1) 
{
?>Pedido <?php
  }
  else 
 { ?>ID <?php }?>#<?php echo  $row_datosorden['ord_codigo']; ?></span> </span>


<?php
if ($row_datosorden['ord_estadodelivery']==5 && $row_datosorden['ord_delivery']==1 || $row_datosorden['ord_estadomostrador']==5 && $row_datosorden['ord_mostrador']==1) 
{
?>

<?php
  }
  else 
 { ?>

<ng-transclude><div ert-can="print_control" class="ng-scope  ng-isolate-scope  ">
<div><ert-icon-button class="icon-print-ticket ng-isolate-scope "  title="Imprimir Comanda Completa">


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
<button  onClick=" window.open('generar-impresion-comanda.php?&recordID=<?php echo $row_datosorden['ord_codigo']; ?>','_blank');"  class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="icon"></span></button>

<?php }?>

<?php }?>



<?php }?>
<!-- termina a validar si existen impresoras para realizar la impresion-->

</ert-icon-button>

<ert-icon-button class="icon-print-order ng-isolate-scope "  title="Imprimir Control de Mesa">

<!-- empieza a validar si existen impresoras para realizar la impresion / IMPRIME SOLO DATOS DEL PRODUCTO PARA COCINA-->
<?php
if ($totalRows_datoscarritoS>=3) 
{
?>
<?php include('controladorimpresioncocinas.php'); ?>

<?php
  }
  else 
 { ?>


<?php
if ($totalRows_datoscarritoS==2) 
{
?>

<?php
if (isset($row_datoscarritoSpla['imp_nombre']) || isset($row_datoscarritoSbeb['imp_nombre']))
{
?>
<?php
if ($row_datoscarritoSpla['imp_nombre']==$row_datoscarritoSbeb['imp_nombre']) 
{
?>

<?php include('controladorimpresioncocinas.php'); ?>
<?php
  }
  else 
 { ?>
  <!-- si no son iguales las impresoras -->

<?php include('controladorimpresioncocinas.php'); ?>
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
if ($totalRows_datoscarritoS==1) 
{
?>
<!-- si no hay 1 registros con la misma impresora muestro este div -->

<?php include('controladorimpresioncocinas.php'); ?>
<?php
  }
  else 
 { ?>
    <!-- muestro sin no hay data -->
<button  class="button-icon" ng-class="{ loading: inProgress }" ng-click="onIconClick()" ng-disabled="iconDisabled()"><span class="icon"></span></button>

<?php }?>

<?php }?>



<?php }?>
<!-- termina a validar si existen impresoras para realizar la impresion-->
<?php
if ($row_datosvariabless['var_reimpresioncontrolmesa']==1)
{
?>
<?php include('controladorimpresioncocinasall.php'); ?>
<?php }
else{
?>

<?php }?>


</ert-icon-button>


</div>



<?php
if ($row_datosorden['ord_mostrador']==1) 
{
?>
<div ert-can="update_sales" class="ng-scope  ng-isolate-scope "><ert-icon-menu class="edit ng-isolate-scope " title="Editar Venta"><div class="button-dropdown-wrapper" ng-class="{ open: active }" ng-click="toggleActive()"><button class="button-icon dropdown-toggle" data-toggle="dropdown" id="myButtonedit"><span class="icon"></span></button><ul class="opposite"><ng-transclude><li class="ng-scope "><a onclick="verDetalleEditOrden(/<?php echo $row_datosorden["mes_codigo"]; ?>/)" id="myButtoneditventa">Editar venta</a></li><!--<li class="ng-scope "><a ng-class="{ disabled: table.sale.people < 2 }" ng-click="goToSplitSale(table)" title="No se puede separar mesa si hay una sola persona" class="disabled ">Separar mesa</a></li>--><li class="ng-scope "><a onclick="verDetalleEditOrdenMoverMesa(/<?php echo $row_datosorden["mes_codigo"]; ?>/)" id="myButtoneditmover">Mover a otra mesa</a></li></ng-transclude></ul></div></ert-icon-menu></div>
<?php
  }
  else 
 { ?> <?php }?>
</div>
  <?php }?>

<div ert-can="cancel_sales" class="ng-isolate-scope  "><ert-icon-button class="icon-trash ng-isolate-scope "   title="Eliminar Venta">

<?php
if ($row_datosorden['ord_delivery']==1) 
{
?><a  href='ventas-eliminar-delivery.php?recordID=<?php  echo $row_datosorden['ord_codigo']; ?>' data-confirme="Are you sure you want to delete?"><button   class="button-icon"><span class="icon icon-trash"></span></button></a> <?php
  }
  else 
 { ?><a  href='ventas-eliminar-mostrador.php?recordID=<?php  echo $row_datosorden['ord_codigo']; ?>' data-confirme="Are you sure you want to delete?"><button   class="button-icon"><span class="icon icon-trash"></span></button></a> <?php }?>

</ert-icon-button>
</h2>
<?php }?>

<!-- termina delivery cabecera-->
</ert-table-header><ert-show-sale sale="table.sale" class="ng-isolate-scope ">
<section><ert-show-sale-info-small sale="sale" class="ng-isolate-scope ">


<?php
if ($row_datosorden['ord_delivery']>0 || $row_datosorden['ord_mostrador']>0) 
{
?>

<ul class="list show">
  
   <div ng-show="!sale.order.origin">
<?php
if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1) 
{
?>

<li><label><span>Recibido </span><strong><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></strong></label></li>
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
?>
</strong></label></li>

<li><label><span>Tipo </span><strong class="ng-binding "><?php
if ($row_datosorden['ord_delivery']==1) 
{
?>A DOMICILIO <?php
  }
  else 
 { ?>Retiro en el local <?php }?>
</strong></label></li>
<?php
  }
  else 
 { ?>


  <?php }?>

<?php if ($row_datosorden['ord_mostrador']==1){?><li><label><span>Hora Inicio</span> <strong><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?></ert-datetime></strong></label></li> 
<?php
if ( $row_datosorden['usu_codigo']!=0) 
{
?>


     <li ng-show="sale.userId"><label><span>Camarero </span><strong class="ng-binding "><?php  echo ObtenerNombreUsuario($row_datosorden['usu_codigo']); ?></strong></label></li>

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
if ( isset($row_datosorden['cli_codigo']))
{
?>
  <li ng-show="sale.guestId"><label><span>Cliente</span> <strong class="ng-binding "><?php if (isset($row_datosorden['cli_codigo']) ) { echo ObtenerNombresClient($row_datosorden['cli_codigo']); }else {}?></strong> <?php
if ( isset($row_datosventasclientes['cli_codigo']))
{
?><a  onclick="verDetalleClientes(/<?php echo $row_datosorden['cli_codigo']; ?>/)"> - Ver datos del cliente</a><?php
  }
  else 
 { ?>
<?php }?></label></li>

      <li><label><span>Teléfono </span><strong class="ng-binding "><?php echo ObtenerNumeroTelefono($row_datosorden["cli_codigo"]); ?></strong></label></li>
      <li><label><span>Dirección </span><strong class="ng-binding "><?php echo ObtenerDireccion($row_datosorden["cli_codigo"]); ?> <?php echo ObtenerNumero($row_datosorden["cli_codigo"]); ?> <?php echo ObtenerPiso($row_datosorden["cli_codigo"]); ?> <?php echo ObtenerBarrio($row_datosorden["cli_codigo"]); ?></strong></label></li>

<?php
  }
  else 
 { ?>
<?php }?>


 

      <?php
if ( isset($row_datosorden['ord_timedelivery']) && $row_datosorden['ord_estadodelivery']!=5) 
{
?>
      <?php
if ( $row_datosorden['usu_codigo']!=0) 
{
?>


     <li ng-show="sale.userId"><label><span>Repartidor </span><strong class="ng-binding "><?php  echo ObtenerNombreUsuario($row_datosorden['usu_codigo']); ?></strong></label></li>

<?php
  }
  else 
 { ?>

<?php }?>

     
      <?php
if ( isset($row_datosorden['ord_timedelivery']) && $Obtenerdiferenciahorafinalef-$row_datosorden['ord_timedelivery']>0) 
{
?>
  <li ng-show="sale.deliveryData.estimatedTime"><label><span>Tiempo estimado </span><strong class="ng-binding "><?php echo $row_datosorden['ord_timedelivery']; ?> min. <span class="span-muted ng-binding  ng-hide "><?php
if ( isset($row_datosorden['ord_timedelivery']) && $Obtenerdiferenciahorafinal>0  ) 
{
?>(Retraso de <?php echo $Obtenerdiferenciahorafinal; ?> minutos)<?php
  }
elseif (  isset($row_datosorden['ord_timedelivery']) &&  $row_datosorden['ord_timedelivery']<$Obtenerdiferenciahorafinalef)
 { ?>
  (Retraso de <?php echo $Obtenerdiferenciahorafinalef-$row_datosorden['ord_timedelivery']; ?> minutos)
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


   </div>
   
      
   <li ng-show="sale.comment"><label><span>Comentario </span><em class="ng-binding "><?php echo $row_datosorden['ord_comentario']; ?></em></label></li>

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



                    <a class="link-portal ng-binding <?php if ($row_datosorden['ord_codigo']==$row_datoscarrito2cA['ord_codigo']){?>  <?php }else{?> disabled-link <?php }?>"  target="_blank" href="tracking.php?tracking=<?php echo $row_datosorden['ord_codigo']; ?>">Ver pedido</a>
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



</ul>
<?php
  }
  else 
 { ?>



<ul class="list show">
<li class="sale-info">
<strong ng-show="sale.people" class="ng-binding tags"  title="Personas en mesa"><span class="fa fa-users"></span>  <?php echo $row_datosorden['ord_personas']; ?> personas</strong>
<a ng-show="sale.guestId" class="ng-binding tags" onClick=" window.location.href='clientes.php?&ord_codigo=<?php echo $row_datosorden['ord_codigo']; ?>&mes_codigo=<?php echo $row_datosorden["mes_codigo"]; ?>'"><span title="Cliente" class="fa fa-id-card"> </span><?php
if ( isset($row_datosorden['cli_codigo']) ) {
  // Utilizamos la variable
  echo ObtenerNombresClient($row_datosorden['cli_codigo']);
 
}else {
  // La variable no existe, si la usamos PHP devuelve un error

 
}
 ?></a>
 <strong ng-show="sale.deliveryData.guestName" class="ng-binding  ng-hide tags"  title="Usuario"><span class="comanda-icon-top icon-linecons-user"> </span> <?php  echo ObtenerNombreUsuario($row_datosorden['usu_codigo']); ?></a></strong>
  <span><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope tags" title="Fecha y hora de Pedido"><span title="Fecha de Pedido" class="comanda-icon-top icon-linecons-calendar"> </span><?php echo $newDatev; ?></ert-datetime></span></li><li ng-show="sale.comment"><em class="ng-binding "><?php echo $row_datosorden['ord_comentario']; ?></em></li></ul>

<?php }?>
  </ert-show-sale-info-small></section><h3><span><?php 
 if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estadodelivery']==5 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estadomostrador']==5)
  echo "Adiciones"; 
else 
  echo "Adicionar"; ?></span>

<?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estadodelivery']==5 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estadomostrador']==5) {?>  

  <?php } else { ?>
  <!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolCrearAdiciones($_SESSION['MM_IdRol']) == "1"){ 
?>

<ert-additions-options-config ert-can="create_additions" class="ng-isolate-scope ">
   <ert-icon-menu class="config ng-isolate-scope ">
      <div class="button-dropdown-wrapper  " id="mantenermenu">
         <button class="button-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false" id="myButtonfav" ><span class="icon"></span></button>
         <ul class="opposite" >
            <ng-transclude>
               <li class="ng-scope "><label class="checkbox"><input onclick="verDetalleMostrarFav(/1/)" <?php 
  if ($row_datosvariabless['var_mostrarfav']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " id="opcionfav"> <span>Mostrar favoritos</span></label></li>
               <li  class="ng-scope <?php 
  if ($row_datosvariabless['var_mostrarfav']==0 )
  echo "hide"; 
else 
  echo ""; ?>" id="opcioniconfav"><label class="checkbox"><input onclick="verDetalleMostrarFavIcon(/1/)" <?php 
  if ($row_datosvariabless['var_mostraiconfav']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " > <span>Mostrar íconos</span></label></li>
               <li  class="ng-scope <?php 
  if ($row_datosvariabless['var_mostrarfav']==0 )
  echo "hide"; 
else 
  echo ""; ?>" id="opcioncodfav"><label class="checkbox"><input onclick="verDetalleMostrarFavCod(/1/)" <?php 
  if ($row_datosvariabless['var_mostrarcodfav']==1 )
  echo "checked"; 
else 
  echo ""; ?> type="checkbox" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty " > <span>Mostrar códigos</span></label></li>
            </ng-transclude>
         </ul>
      </div>
   </ert-icon-menu>
</ert-additions-options-config>
<?php
} 
?>
<!-- PERMISOS DE ROLES  -->
    <?php }?>
  </h3><section>
<?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estadodelivery']==5 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estadomostrador']==5) {?>  

  <?php } else { ?> 
  <ert-product-autocomplete after-click="focusOnAdder()" focus="focus.onAdder" sale="sale" class="ng-isolate-scope "></ert-product-autocomplete>

  <!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolCrearAdiciones($_SESSION['MM_IdRol']) == "1"){ 
?>
  <div class="adder">

  <button class="button-icon button-action" data-loading-text="Cargando..." data-toggle="modal" data-target="#myModal2" ><span class="icon icon-plus"></span></button>



  <div class="adder-product autocomplete"><input type="text" autofocus id="bs-prods" class="input ng-pristine   ng-valid  ng-isolate-scope  ng-empty  ng-touched  " autocomplete="off"   autofocus placeholder="Buscar producto..." title="Ej: coca"><ul><!-- ngRepeat: product in filteredProducts --></ul></div></div>
<?php
} 
?>
<!-- PERMISOS DE ROLES  -->


      <?php }?>
  <!-- MUESTRA EN AJAX LA BUSQUEDA DE PLATOS -->

 <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
  <!-- /* Aqui empieza el formulario para platos control stock 28/05/2019*/-->
  <div class="registros" id="agrega-registros"></div>

<?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estadodelivery']==5 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estadomostrador']==5) {?>  

<section>
<ert-show-sale-items class="sales-view ng-isolate-scope " sale="sale"><ul class="list show items stated additions"><!-- ngRepeat: addition in sale.additions -->
 
<!-- MUESTRA EL MODAL PARA ELIMINAR MENU -->

  <div id="div-resultseliminarmenu"></div>
<!-- MUESTRA EL MODAL PARA ACEPTAR MENU -->
  <div id="div-resultsaceptarmenu"></div>

<?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
 <?php   $preciototal = 0;?>
 <?php   $preciocarro = 0;?>
  <?php if ($row_datoscarritodeliveryon) {  do { ?>
    <li ng-class="{ 'canceled': addition.canceled, 'status-paid': addition.paid }" ng-repeat="addition in sale.additions" class="ng-scope ">

 
  
 

    <div class="item">
    <span class="count ng-binding "><?php echo $row_datoscarritodeliveryon['opm_cantidad']; ?></span>
     <strong class="item-label">

     <span title="" class="ng-binding " ><?php  if ($row_datoscarritodeliveryon['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarritodeliveryon['pla_codigo']);} else{ echo  ObtenerNombreBebida($row_datoscarritodeliveryon['beb_codigo']);}?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarritodeliveryon['pla_codigo']!="") {  echo number_format(ObtenerNombrePrecio ($row_datoscarritodeliveryon['pla_codigo']), 2, ',', '.'); } else{ echo number_format(ObtenerNombrePrecioBebida ($row_datoscarritodeliveryon['beb_codigo']), 2, ',', '.');}?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarritodeliveryon['pla_codigo']!="") {  $preciocarro =$row_datoscarritodeliveryon['opm_precio'];} else  $preciocarro = $row_datoscarritodeliveryon['opm_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?>
     </span>



<?php
$index = 0;

$codigo = $row_datoscarritodeliveryon['opm_codigo'];
$codigoUnico = $codigo . '_' . $index;

// Determina si se debe usar 'verDetallePedidosOnlinep' o 'verDetallePedidosOnline'
$funcion = ($row_datoscarritodeliveryon['pla_codigo'] != "") ? "verDetallePedidosOnlinep" : "verDetallePedidosOnline";

// Ahora imprime todo correctamente
echo "<button class='button-icon button-light ng-binding  ng-isolate-scope ' id='boton03' onclick=\"{$funcion}('$codigoUnico')\">+ Recepcionar</button>";

$index++;
?>


         <input type="hidden" name="ord_codigo" id="ord_codigo" value="<?php echo $row_datoscarritodeliveryon['ord_codigo']; ?>">
</label>

<!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarritodeliveryon['opm_descripcion']; ?></p></div></li>

    <?php } while ($row_datoscarritodeliveryon = mysql_fetch_assoc($datoscarritodeliveryon));}
    else  echo  "" ?>



<?php if ($row_datoscarritodeliveryon2) {  do { ?>
    <li class="addition ng-scope ">
    <div class="item"><span class="count ng-binding "><?php echo $row_datoscarritodeliveryon2['opm_cantidad']; ?></span>
     <strong class="item-label">
     <span title="" class="ng-binding ">
     <?php  if ($row_datoscarritodeliveryon2['pla_codigo']!="" && $row_datoscarritodeliveryon2['beb_codigo']=="") echo ObtenerNombreProducto ($row_datoscarritodeliveryon2['pla_codigo']);?>
    <?php   if ($row_datoscarritodeliveryon2['beb_codigo']!="" && $row_datoscarritodeliveryon2['pla_codigo']=="") echo  ObtenerNombreBebida($row_datoscarritodeliveryon2['beb_codigo']);?></span></strong>
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if   ($row_datoscarritodeliveryon2['pla_codigo']!="" && $row_datoscarritodeliveryon2['beb_codigo']=="")  echo number_format(ObtenerNombrePrecio ($row_datoscarritodeliveryon2['pla_codigo']), 2, ',', '.');?>
     <?php  if ($row_datoscarritodeliveryon2['beb_codigo']!="" && $row_datoscarritodeliveryon2['pla_codigo']=="")  echo number_format(ObtenerNombrePrecioBebida ($row_datoscarritodeliveryon2['beb_codigo']), 2, ',', '.');?></span> 
     <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php if  ($row_datoscarritodeliveryon2['pla_codigo']!="") {  $preciocarro =$row_datoscarritodeliveryon2['opm_precio'];} else  $preciocarro = $row_datoscarritodeliveryon2['opm_precio'];?>
<?php echo number_format($preciocarro, 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding "><?php echo $row_datoscarritodeliveryon2['opm_descripcion']; ?><span ng-show="addition.cancellationComment" class="ng-binding   "></p></div></li>
   
    <?php } while ($row_datoscarritodeliveryon2 = mysql_fetch_assoc($datoscarritodeliveryon2));}
    else  echo  "" ?>

<?php
if (isset($row_datosorden['ord_descuento']) )
{
?>


<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Descuento Cupón <?php echo ObtenerDescuentoOnlineNombre($row_datosorden['cup_codigo']); ?> - <?php if (ObtenerDescuentoOnlineTipo($row_datosorden['cup_codigo'])==0){ ?><?php echo $row_obtenervariable['var_moneda']; ?><?php } else{
?> <?php }?><?php echo ObtenerDescuentoOnlineValor($row_datosorden['cup_codigo']); ?><?php if (ObtenerDescuentoOnlineTipo($row_datosorden['cup_codigo'])==1)  { ?>%<?php } else{
?> <?php }?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?>-<?php echo number_format($row_datosorden['ord_descuento'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>

 <?php
if (isset($row_datosorden['ord_costoenvio']) )
{
?>


<li class="bill-modifier ng-scope " ng-class="{ 'canceled': discount.canceled }" ng-repeat="discount in sale.discounts"><div class="item"><span class="item-label ng-binding ">Costo de envío </span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosorden['ord_costoenvio'], 2, ',', '.'); ?></span> <!-- ngIf: !disableCancellation --><!-- end ngIf: !disableCancellation --></div></li>

  <?php
}

?>

  <!-- end ngRepeat: addition in sale.additions --><!-- end ngRepeat: addition in sale.additions --><!-- ngRepeat: discount in sale.discounts --></ul></ert-show-sale-items>


 <form method="post" name="form2" action="<?php echo $editFormAction; ?>">
 <div class="registros" id="agrega-registros2"></div>

 <input type="hidden" name="usu_codigo" value="<?php echo $row_datosorden['usu_codigo']; ?>">
  <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">
 
  <input type="hidden" name="beb_codigo" value="">
     <input type="hidden" name="orp_fechaagregado" id="orp_fechaagregado" value="<?php echo $hoyd; ?>">
   <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesas['mes_codigo']; ?>">

  <input type="hidden" name="orp_estado" value="0">
  <input type="hidden" name="MM_insert" value="form2">

<input type="hidden" name="mos_tipo" value="1">
 


   <input type="hidden" name="mos_diferencia" value="<?php echo $_POST['orp_cantidad']; ?>">
  <input type="hidden" name="usu_codigo" value="<?php echo $row_datosorden['usu_codigo']; ?>">
    <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">
  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">



 </form>
  <!-- /* Aqui empieza el formulario para bebidas control stock*/-->

 <form method="post" name="form3" action="<?php echo $editFormAction; ?>">
 <div class="registros" id="agrega-registros3"></div>

 <input type="hidden" name="usu_codigo" value="<?php echo $row_datosorden['usu_codigo']; ?>">
  <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">
  <input type="hidden" name="pla_codigo" value="">

     <input type="hidden" name="orp_fechaagregado" id="orp_fechaagregado" value="<?php echo $hoyd; ?>">
   <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesas['mes_codigo']; ?>">

  <input type="hidden" name="orp_estado" value="0">
  <input type="hidden" name="MM_insert" value="form3">

<input type="hidden" name="mos_tipo" value="1">
 


   <input type="hidden" name="mos_diferencia" value="<?php echo $_POST['orp_cantidad']; ?>">
  <input type="hidden" name="usu_codigo" value="<?php echo $row_datosorden['usu_codigo']; ?>">

    <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">
  <input type="hidden" name="mos_fecha" value="<?php echo $hoy; ?>">





  <input type="hidden" name="MM_insert" value="form3">

 </form>

<ert-sale-total sale="sale" class="ng-isolate-scope "><div class="total"><span>Total:</span> <strong class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php 

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosordenjsuma  = "SELECT  sum(ordenproductomenu.opm_precio) as suma FROM ordenproductomenu  where  ordenproductomenu.ord_codigo='".$row_datosorden['ord_codigo']."'";
$datosordenjsuma  = mysql_query($query_datosordenjsuma , $conexion_restaurant) or die(mysql_error());
$row_datosordenjsuma  = mysql_fetch_assoc($datosordenjsuma);
$totalRows_datosordenjsuma  = mysql_num_rows($datosordenjsuma );

$totalsuma=$row_datosordenjsuma['suma']-$row_datosorden['ord_descuento']+$row_datosorden['ord_costoenvio'];
$mensaje .= utf8_decode('

'.$rows['var_moneda'].' '.number_format($totalsuma, 2, ',', '.').'');

 echo number_format($totalsuma, 2, ',', '.'); ?></strong></div></ert-sale-total></section>

<h3><span>Paga con</span></h3>
<ul class="list show items payment"><!-- ngRepeat: payment in payments --><li ng-class="{ 'canceled': payment.canceled }" ng-repeat="payment in payments" class="ng-scope "><div class="item"><strong class="item-label ng-binding "> <?php
if ( isset($row_datosorden['opm_tipopagoonline']))
{
?><?php echo ObtenerNombreMpago($row_datosorden['opm_tipopagoonline']); ?><?php
  }
  else 
 { ?>Efectivo<?php }?></strong><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($totalsuma, 2, ',', '.'); ?></span></div></li><!-- end ngRepeat: payment in payments --></ul>

 <form method="post" name="formproductosmenu" action="<?php echo $editFormAction; ?>">


<div class="button-container ng-isolate-scope" ert-can="update_sales">
   <!-- ngIf: sale.order.status !== "CANCELED" -->
   <div class="order-actions ng-scope" ng-if="sale.order.status !== &quot;CANCELED&quot;">
      <ert-button class="button-light ng-isolate-scope" >
         <button class="button ng-isolate-scope" onclick="verDetalleEliminar<?php if ($row_datosorden['ord_delivery']==1) {?>Deliver<?php } else { ?>Mostra<?php }?>Menu(/<?php echo $row_datosorden['ord_codigo']; ?>/)" data-toggle="tab" id="myButtonRechazo">
            <ng-transclude>Rechazar</ng-transclude>
         </button>
      </ert-button>
      <div class="right">
         <ert-delivery-create-shipping-button sale="sale" shipping="shipping" class="ng-isolate-scope">
            <!-- ngIf: showCreate() --><!-- ngIf: showUnavailableDialog --><!-- ngIf: showErrorDialog -->
         </ert-delivery-create-shipping-button>
         <ert-button class="button-action ng-isolate-scope" on-click="onConfirmButton()">
            <button class="button ng-isolate-scope" id="myButtonConfirm"  data-toggle="tab" <?php if ($totalRows_datoscarritodeliveryon==0){?>  <?php }else{?> disabled="disabled" <?php }?> <?php if ($totalRows_datoscarritodeliveryon!=0){?>  <?php }else{?> onclick="verDetalleAcepta<?php if ($row_datosorden['ord_delivery']==1) {?>Deliver<?php } else { ?>Mostra<?php }?>Menu(/<?php echo $row_datosorden['ord_codigo']; ?>/)" <?php }?>>
               <ng-transclude>Confirmar</ng-transclude>
            </button>
         </ert-button>
      </div>
   </div>
   <!-- end ngIf: sale.order.status !== "CANCELED" -->
</div>





  <input type="hidden" name="MM_insert" value="formproductosmenu">


 </form>
  <?php } else { ?> 
<!-- PERMISOS DE ROLES  -->
<?php if(ObtenerRolCrearAdiciones($_SESSION['MM_IdRol']) == "1"){ 
?>
  <div class="registros" id="agrega-registros4">

<?php
if ($row_datosvariabless['var_mostrarfav']==1)
{
?>
<script type="text/javascript">

$("#opcionfav").click(function() {

$("#opcioniconfav").addClass("hide");  
$("#opcioncodfav").addClass("hide");
});

</script>
<?php }
else{
?>
<script type="text/javascript">

$("#opcionfav").click(function() {

$("#opcioniconfav").removeClass("hide");  
$("#opcioncodfav").removeClass("hide");
});

</script>
<?php }?>
  
  <?php
if ($row_datosvariabless['var_mostrarfav']==1)
{
?>

<ert-quick-adder after-click="focusOnAdder()" codes="options.showCodes" icons="options.showIcons" ng-if="options.showFavourites" price-list-ids="activePriceListIds" sale="sale" class="ng-scope  ng-isolate-scope ">
   <div class="quick-add <?php 
  if ($row_datosvariabless['var_mostraiconfav']==1 )
  echo "quick-add-icons"; 
else 
  echo ""; ?>" >
      <?php do  { ?>
   <?php if ($totalRows_datosfavoritosp > 0) { // Show if recordset not empty ?>
      <!-- ngRepeat: product in ::getFavouriteProducts() -->
      <input type="hidden" name="quantity" id="quantity<?php echo $row_datosfavoritosp['pla_codigo']; ?>" class="form-control" value="1" />
       <input type="hidden" name="hidden_name" id="name<?php echo $row_datosfavoritosp['pla_codigo']; ?>" value="<?php echo $row_datosfavoritosp['pla_nombre']; ?>" />
       <input type="hidden" name="hidden_price" id="price<?php echo $row_datosfavoritosp['pla_codigo']; ?>" value="<?php echo $row_datosfavoritosp['pla_precio']; ?>" />
        <input type="hidden" name="hidden_pla" id="bebidasb<?php echo $row_datosfavoritosp['pla_codigo']; ?>" value="<?php echo $row_datosfavoritosp['pla_codigo']; ?>" />
       <input type="hidden" name="hidden_vender" id="vender<?php echo $row_datosfavoritosp['pla_codigo']; ?>" value="<?php echo $row_datosfavoritosp['pla_vender']; ?>" />
       <input type="hidden" name="hidden_stock" id="stock<?php echo $row_datosfavoritosp['pla_codigo']; ?>" value="<?php echo $row_datosfavoritosp['pla_stocktotal']; ?>" />
       <input type="hidden" name="hidden_control" id="control<?php echo $row_datosfavoritosp['pla_codigo']; ?>" value="<?php echo $row_datosfavoritosp['pla_control']; ?>" />
      <button  name="add_to_cart" id="<?php echo $row_datosfavoritosp['pla_codigo']; ?>" class="button ng-scope add_to_cart"  title="<?php echo $row_datosfavoritosp['pla_nombre']; ?>" type="button">
         <ert-product-icon icon-name="product.iconName" class="ng-isolate-scope ">
            <span class="product-icon product-color-<?php if (isset($row_datosfavoritosp['col_codigo']) ){?><?php echo ObtenertextColor($row_datosfavoritosp['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>">
               <?php if ((isset ($row_datosfavoritosp['pla_imagen'])) && ($row_datosfavoritosp['pla_imagen']!=""))
{   ?>
 <img class="img-rounded" src="imagenes/platos/<?php echo $row_datosfavoritosp['pla_imagen']; ?>"  style="
    display: inline;
    width: 1em;
    border-radius: 50%;
    height: 1em;
    margin-top: -0.6rem;
    opacity: .9;">
  <?php
  }
  else if ((isset ($row_datosfavoritosp['ico_codigo'])) && ($row_datosfavoritosp['ico_codigo']!=""))
 { ?>

     <?php echo ObtenertextIcono($row_datosfavoritosp['ico_codigo']); ?>


          <?php
  }
  else 
 { ?>
<svg id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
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
<?php }?>
            </span>
         </ert-product-icon>
         <!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " style="
<?php 
  if ($row_datosvariabless['var_mostrarcodfav']==1 )
  echo ""; 
else 
  echo "display:none;"; ?>
"><?php echo $row_datosfavoritosp['pla_codigo']; ?> </span><!-- end ngIf: codes --><span class="product-label ng-binding "><?php echo $row_datosfavoritosp['pla_nombre']; ?></span>
      </button>
      <!-- end ngRepeat: product in ::getFavouriteProducts() -->
<?php }
else{
?><?php }?>
    <?php } while ($row_datosfavoritosp = mysql_fetch_assoc($datosfavoritosp)); ?>

  <?php do  { ?>
   <?php if ($totalRows_datosfavoritosb > 0) { // Show if recordset not empty ?>
      <!-- ngRepeat: product in ::getFavouriteProducts() -->
      <input type="hidden" name="quantity" id="quantityb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" class="form-control" value="1" />
       <input type="hidden" name="hidden_name" id="nameb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" value="<?php echo $row_datosfavoritosb['beb_nombre']; ?>" />
       <input type="hidden" name="hidden_price" id="priceb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" value="<?php echo $row_datosfavoritosb['beb_precio']; ?>" />
       <input type="hidden" name="hidden_beb" id="bebidasb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" value="<?php echo $row_datosfavoritosb['beb_codigo']; ?>" />
       <input type="hidden" name="hidden_vender" id="venderb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" value="<?php echo $row_datosfavoritosb['beb_vender']; ?>" />
       <input type="hidden" name="hidden_stock" id="stockb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" value="<?php echo $row_datosfavoritosb['beb_stocktotal']; ?>" />
       <input type="hidden" name="hidden_control" id="controlb<?php echo $row_datosfavoritosb['beb_codigo']; ?>" value="<?php echo $row_datosfavoritosb['beb_control']; ?>" />

      <button name="add_to_carts" id="<?php echo $row_datosfavoritosb['beb_codigo']; ?>" class="button ng-scope add_to_carts"  title="<?php echo $row_datosfavoritosb['beb_nombre']; ?>" type="button">
         <ert-product-icon icon-name="product.iconName" class="ng-isolate-scope ">
            <span class="product-icon product-color-<?php if (isset($row_datosfavoritosb['col_codigo']) ){?><?php echo ObtenertextColor($row_datosfavoritosb['col_codigo']); ?><?php } else { ?><?php echo "0"; ?><?php }?>" ng-class="iconClass()">
               <?php if ((isset ($row_datosfavoritosb['beb_imagen'])) && ($row_datosfavoritosb['beb_imagen']!=""))
{   ?>
 <img class="img-rounded" src="imagenes/bebidas/<?php echo $row_datosfavoritosb['beb_imagen']; ?>"  style="
    display: inline;
    width: 1em;
    border-radius: 50%;
    height: 1em;
    margin-top: -0.6rem;
    opacity: .9;">
  <?php
  }
  else if ((isset ($row_datosfavoritosb['ico_codigo'])) && ($row_datosfavoritosb['ico_codigo']!=""))
 { ?>

     <?php echo ObtenertextIcono($row_datosfavoritosb['ico_codigo']); ?>


          <?php
  }
  else 
 { ?>
<svg id="product-icon-00-00" viewBox="0 0 80 80"><g opacity="0.3"><path fill="#2F2F2F" d="M40,17.832c-12.224,0-22.168,9.946-22.168,22.17c0,12.222,9.945,22.166,22.168,22.166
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
<?php }?>
            </span>
         </ert-product-icon>
         <!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " style="
 <?php 
  if ($row_datosvariabless['var_mostrarcodfav']==1 )
  echo ""; 
else 
  echo "display:none;"; ?>
"><?php echo $row_datosfavoritosb['beb_codigo']; ?> </span><!-- end ngIf: codes --><span class="product-label ng-binding "><?php echo $row_datosfavoritosb['beb_nombre']; ?></span>
      </button>
      <!-- end ngRepeat: product in ::getFavouriteProducts() -->
<?php }
else{
?><?php }?>
    <?php } while ($row_datosfavoritosb = mysql_fetch_assoc($datosfavoritosb)); ?>

   </div>
</ert-quick-adder>
<?php
  }
  else 
 { ?><?php }?>
</div>
<?php
} 
?>
<!-- PERMISOS DE ROLES  -->


<?php }?>
<?php if ($row_datosorden['ord_deliverymenuonline']==1 && $row_datosorden['ord_delivery']==1 && $row_datosorden['ord_estadodelivery']==5 || $row_datosorden['ord_mostradormenuonline']==1 && $row_datosorden['ord_mostrador']==1 && $row_datosorden['ord_estadomostrador']==5) {?>  

<?php
  }
  else 
 { ?>





 <form method="post" name="forminsert" action="<?php echo $editFormAction; ?>">

        <div id="popover_content_wrapper" style="display: block;">
        <span id="cart_details"></span>

      </div>
 <div class="registros" id="agrega-registros2"></div>

 </form>




  <!-- /* agregar productos masivamente*/-->

 <form method="post" name="formprod" action="<?php echo $editFormAction; ?>">
 <div class="registros" id="agrega-registros3"></div>

 <input type="hidden" name="usu_codigo" value="<?php echo $row_datosorden['usu_codigo']; ?>">
  <input type="hidden" name="ord_codigo" value="<?php echo $row_datosorden['ord_codigo']; ?>">
  <input type="hidden" name="mes_codigo" value="<?php echo $row_datosmesas['mes_codigo']; ?>">
 <input type="hidden" name="mes_personas" value="<?php echo $row_datosmesas['mes_personas']; ?>">
 </form>


  <?php include("carrito-lista.php"); ?>


  <?php }?>

  </section></ert-show-sale></div><!-- end ngIf: table.sale && !editingSale --><!-- ngIf: table.sale && editingSale --><!-- ngIf: !table.sale --></div></ert-tables-show><!-- end ngIf: TablesShowCtrl.currentTable() --></aside>

  <script src="js/jquery-2.1.0.min.js"></script>
      
  <?php
}
?>

<?php
/*mysql_free_result($datosorden);*/
?>
