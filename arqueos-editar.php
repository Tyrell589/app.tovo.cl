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


$varDato_datosmovimientos = "0";
if (isset($_GET["editarID"])) {
  $varDato_datosmovimientos = $_GET["editarID"];
}
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmovimientos = sprintf("SELECT * FROM arqueodinero WHERE arqueodinero.arq_codigo = %s and  arqueodinero.arq_estado=1", GetSQLValueString($varDato_datosmovimientos, "int"));
$datosmovimientos = mysql_query($query_datosmovimientos, $conexion_restaurant) or die(mysql_error());
$row_datosmovimientos = mysql_fetch_assoc($datosmovimientos);
$totalRows_datosvmovimientos = mysql_num_rows($datosmovimientos);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas = "SELECT *,sum(ord_total) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 ";
$datosventas = mysql_query($query_datosventas, $conexion_restaurant) or die(mysql_error());
$row_datosventas = mysql_fetch_assoc($datosventas);
$totalRows_datosventas = mysql_num_rows($datosventas);

//AGREGAMOS LOS TIPOS DE VENTAS 28/01
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasM = "SELECT *,sum(ord_total) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventasM = mysql_query($query_datosventasM, $conexion_restaurant) or die(mysql_error());
$row_datosventasM = mysql_fetch_assoc($datosventasM);
$totalRows_datosventasM = mysql_num_rows($datosventasM);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasMOST = "SELECT *,sum(ord_total) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1";
$datosventasMOST = mysql_query($query_datosventasMOST, $conexion_restaurant) or die(mysql_error());
$row_datosventasMOST = mysql_fetch_assoc($datosventasMOST);
$totalRows_datosventasMOST = mysql_num_rows($datosventasMOST);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventasDEL = "SELECT *,sum(ord_total) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=1";
$datosventasDEL = mysql_query($query_datosventasDEL, $conexion_restaurant) or die(mysql_error());
$row_datosventasDEL = mysql_fetch_assoc($datosventasDEL);
$totalRows_datosventasDEL = mysql_num_rows($datosventasDEL);
//AGREGAMOS LOS TIPOS DE VENTAS 28/01


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventaspro = "SELECT *,sum(ord_propina) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1";
$datosventaspro = mysql_query($query_datosventaspro, $conexion_restaurant) or die(mysql_error());
$row_datosventaspro = mysql_fetch_assoc($datosventaspro);
$totalRows_datosventaspro = mysql_num_rows($datosventaspro);






mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas2 = "SELECT *,sum(mov_monto) as suma  FROM movimientodinero where  mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and mov_tipo=1 and flg_del=1";
$datosventas2 = mysql_query($query_datosventas2, $conexion_restaurant) or die(mysql_error());
$row_datosventas2 = mysql_fetch_assoc($datosventas2);
$totalRows_datosventas2 = mysql_num_rows($datosventas2);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventas3 = "SELECT *,sum(mov_monto) as suma  FROM movimientodinero where  mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and mov_tipo=0 and flg_del=1";
$datosventas3 = mysql_query($query_datosventas3, $conexion_restaurant) or die(mysql_error());
$row_datosventas3 = mysql_fetch_assoc($datosventas3);
$totalRows_datosventas3 = mysql_num_rows($datosventas3);



?>


        <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
           $hoy = date("Y/m/d H:i:s");      
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$originalDate = $row_datosmovimientos['arq_fechaapertura'];
$originalDate2 = $row_datosmovimientos['arq_fechacierre'];
$newDatev = date("d/m/Y", strtotime($originalDate));
$newDatev2 = date("d/m/Y H:i:s", strtotime($originalDate2));
?>



<script type="text/javascript" language="javascript">
$(document).ready(function(){

function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;
              
           $("#codigo").removeClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");
     $('#input-error').find('span').remove(); 
    }
    else {
        myButton.disabled=true;
       
   
               
    }
}

function verificar() {

      if( arq_real.value==="" )    
        return false;
       

    return true;
}

var myButton = document.getElementById("myButton");
myButton.disabled = true;
var arq_real = document.form1.arq_real;

//arq_real.onkeyup =  activarBoton;
//document.form1.arq_real.focus();



});


//VALIDACION DE NEGATIVOS
// Select your input element.
$(function(){

  $('.validanumericos').keypress(function(e) {
  if(isNaN(this.value + String.fromCharCode(e.charCode))) 

     return false;
  })
  .on("cut copy paste",function(e){
  e.preventDefault();
  });

});
</script>


<aside ui-view="" class="ng-scope "><ert-cash-counts-show cash-count="CashCountsShowCtrl.currentCashCount()" class="ng-scope  ng-isolate-scope "><!-- uiView: undefined --><ui-view class="ng-scope "><ert-cash-counts-edit cash-count="CashCountsEditCtrl.currentCashCount()" class="ng-scope  ng-isolate-scope "><div class="content"><h2><span>Arqueo de Caja</span><ert-icon-button class="icon-reload ng-isolate-scope " on-click="reload()" title="Refrescar Datos"></ert-icon-button><ert-icon-button class="icon-drawer ng-isolate-scope  ng-hide " ng-show="openDrawerAvailable" on-click="openDrawer()" title="Abrir Cajón de Dinero"></ert-icon-button><div ert-can="cancel_cash_counts" class="ng-isolate-scope  "><ert-icon-button class="icon-trash ng-isolate-scope " disabled="cashCount.canceled" on-click="cancelCashCount()" title="Eliminar Arqueo"></ert-icon-button></div></h2>

  <?php if ($totalRows_datosvmovimientos > 0) { // Show if recordset not empty ?>

<form action="<?php echo $editFormAction; ?>" name="form1" class="form-horizontal" id="form1" method="post"><section><ul class="list show">
<li><label><span>Hora de Apertura</span> <strong><ert-datetime date="cashCount.openedAt" class="ng-binding  ng-isolate-scope "><?php echo $newDatev; ?> <?php echo $row_datosmovimientos['arq_hora']; ?></ert-datetime></strong></label></li>

<li><label><span>Creado por </span><strong class="ng-binding "><?php if (isset($row_datosmovimientos['usu_codigo']) ) { echo ObtenerNombresUsuarios($row_datosmovimientos['usu_codigo']); }else {}?></strong></label></li>


<li><label><span>Estado </span><strong class="ng-binding "><?php 
if ($row_datosmovimientos['arq_estado']==0 and $row_datosmovimientos['flg_del']==0)
   echo "Eliminado"; 
  else if ($row_datosmovimientos['arq_real']==NULL)
  echo "Abierto"; 
else if ($row_datosmovimientos['arq_real']!=NULL)
  echo "Cerrado"; 

  
  ?></strong></label></li>


</ul></section>


<h3 class="margined"><span>Resumen</span></h3><section><ul class="list show items simple"><li><div class="item sublist-header"><span class="item-label">Monto Inicial</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosmovimientos['arq_montoinicial'], 2, ',', '.'); ?></span></div></li>
 <?php   $preciototal = 0;?>

<?php   $preciototal =   $row_datosventas2['suma'] + $row_datosventas['suma'];?>

<li><div class="item sublist-header"><span class="item-label">Ingresos</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($preciototal, 2, ',', '.'); ?></span></div>

<ul class="sublist" ng-show="cashCount.incomeDetail">



<li ng-repeat="(paymentTypeId, concepts) in cashCount.incomeDetail" ng-show="paymentTypeTotals.income[paymentTypeId]" class="ng-scope "><div class="item"><a class="link item-label ng-binding " ng-click="toggleExpand(expandedPaymentMethods.income, paymentTypeId)"> Ventas Mesas </a><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventasM['suma'], 2, ',', '.'); ?></span></div><ul class="sublist    " ><!-- ngRepeat: (concept, amount) in concepts -->

 <?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT sum( (ord_totalpago1) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'   and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1  and ord_delivery=0 and ord_mostrador=0";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>




  <li ng-show="cashCount.incomeDetail.cash"><div class="item"><span class="item-label"><?php echo $row_consultatipopagosv['tpa_nombre']?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotale['suma']+$row_datosventastotalex['suma']+$row_datosventastotalex3['suma']+$row_datosventastotalex4['suma']+$row_datosventastotalex5['suma']+$row_datosventastotalex6['suma']+$row_datosventastotalex7['suma']+$row_datosventastotalex8['suma']+$row_datosventastotalex9['suma']+$row_datosventastotalex10['suma']+$row_datosventastotalex11['suma']+$row_datosventastotalex12['suma']+$row_datosventastotalex13['suma']+$row_datosventastotalex14['suma']+$row_datosventastotalex15['suma'], 2, ',', '.'); ?></span></div></li>

  <?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>
</ul></li>



<!-- MUESTRO VENTAS DE MOSTRADOR-->
<li ng-repeat="(paymentTypeId, concepts) in cashCount.incomeDetail" ng-show="paymentTypeTotals.income[paymentTypeId]" class="ng-scope "><div class="item"><a class="link item-label ng-binding " ng-click="toggleExpand(expandedPaymentMethods.income, paymentTypeId)"> Ventas Mostrador</a><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventasMOST['suma'], 2, ',', '.'); ?></span></div><ul class="sublist    " ><!-- ngRepeat: (concept, amount) in concepts -->

 <?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_mostrador=1)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT sum( (ord_totalpago1) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'   and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1 ";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>




  <li ng-show="cashCount.incomeDetail.cash"><div class="item"><span class="item-label"><?php echo $row_consultatipopagosv['tpa_nombre']?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotale['suma']+$row_datosventastotalex['suma']+$row_datosventastotalex3['suma']+$row_datosventastotalex4['suma']+$row_datosventastotalex5['suma']+$row_datosventastotalex6['suma']+$row_datosventastotalex7['suma']+$row_datosventastotalex8['suma']+$row_datosventastotalex9['suma']+$row_datosventastotalex10['suma']+$row_datosventastotalex11['suma']+$row_datosventastotalex12['suma']+$row_datosventastotalex13['suma']+$row_datosventastotalex14['suma']+$row_datosventastotalex15['suma'], 2, ',', '.'); ?></span></div></li>

  <?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>
</ul></li>
<!-- TERMINA MUESTRA DE MOSTRADOR -->
<!-- MUESTRO VENTAS DE DELIVERY-->
<li ng-repeat="(paymentTypeId, concepts) in cashCount.incomeDetail" ng-show="paymentTypeTotals.income[paymentTypeId]" class="ng-scope "><div class="item"><a class="link item-label ng-binding " ng-click="toggleExpand(expandedPaymentMethods.income, paymentTypeId)"> Ventas Delivery</a><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventasDEL['suma'], 2, ',', '.'); ?></span></div><ul class="sublist    " ><!-- ngRepeat: (concept, amount) in concepts -->

 <?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1  and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and flg_del=1 and ord_delivery=1)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT sum( (ord_totalpago1) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'   and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>




  <li ng-show="cashCount.incomeDetail.cash"><div class="item"><span class="item-label"><?php echo $row_consultatipopagosv['tpa_nombre']?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotale['suma']+$row_datosventastotalex['suma']+$row_datosventastotalex3['suma']+$row_datosventastotalex4['suma']+$row_datosventastotalex5['suma']+$row_datosventastotalex6['suma']+$row_datosventastotalex7['suma']+$row_datosventastotalex8['suma']+$row_datosventastotalex9['suma']+$row_datosventastotalex10['suma']+$row_datosventastotalex11['suma']+$row_datosventastotalex12['suma']+$row_datosventastotalex13['suma']+$row_datosventastotalex14['suma']+$row_datosventastotalex15['suma'], 2, ',', '.'); ?></span></div></li>

  <?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>
</ul></li>
<!-- TERMINA MUESTRA DE DELIVERY -->









<li class="ng-scope "><div class="item"><a class="link item-label ng-binding " > Movimientos de Caja </a><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda'];?><?php echo number_format($row_datosventas2['suma'], 2, ',', '.');?></span></div>


  <ul class="sublist    " >


<?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvping = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM movimientodinero  WHERE   movimientodinero.tpa_codigo=tipopago.tpa_codigo and mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and mov_tipo=1 and flg_del=1)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvping = mysql_query($query_consultatipopagosvping, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvping = mysql_fetch_assoc($consultatipopagosvping);
$totalRows_consultatipopagosvping = mysql_num_rows($consultatipopagosvping);


    if($row_consultatipopagosvping) { do { 


//aqui viene el calculo de movmientos


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleproing = "SELECT sum(mov_monto) as suma1 FROM movimientodinero where  mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and tpa_codigo='".$row_consultatipopagosvping['tpa_codigo']."'  and mov_tipo=1 and flg_del=1";
$datosventastotaleproing = mysql_query($query_datosventastotaleproing, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleproing = mysql_fetch_assoc($datosventastotaleproing);
$totalRows_datosventastotaleproing = mysql_num_rows($datosventastotaleproing);



//termina calculo de propinas
   ?>

    <li class="ng-hide "><div class="item"><span class="item-label"><?php echo $row_consultatipopagosvping['tpa_nombre']?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotaleproing['suma1'], 2, ',', '.'); ?></span></div></li>





  <?php } while ($row_consultatipopagosvping = mysql_fetch_assoc($consultatipopagosvping)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>

<!-- end ngRepeat: (concept, amount) in concepts --></ul></li>




</ul></li>


<li><div class="item sublist-header"><span class="item-label">Egresos</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?> -<?php echo number_format($row_datosventas3['suma'], 2, ',', '.');?></span></div>


  <ul class="sublist" ng-show="cashCount.outcomeDetail">



<li class="ng-scope "><div class="item"><a class="link item-label ng-binding " > Movimientos de Caja </a><span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?> -<?php echo number_format($row_datosventas3['suma'], 2, ',', '.');?></span></div>


  <ul class="sublist    " >


<?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvpegre = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM movimientodinero  WHERE   movimientodinero.tpa_codigo=tipopago.tpa_codigo and mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and mov_tipo=0 and flg_del=1 )
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvpegre = mysql_query($query_consultatipopagosvpegre, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvpegre = mysql_fetch_assoc($consultatipopagosvpegre);
$totalRows_consultatipopagosvpegre = mysql_num_rows($consultatipopagosvpegre);


    if($row_consultatipopagosvpegre) { do { 


//aqui viene el calculo de movmientos


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleproegre = "SELECT sum(mov_monto) as suma1 FROM movimientodinero where  mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and tpa_codigo='".$row_consultatipopagosvpegre['tpa_codigo']."'  and mov_tipo=0 and flg_del=1";
$datosventastotaleproegre = mysql_query($query_datosventastotaleproegre, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleproegre = mysql_fetch_assoc($datosventastotaleproegre);
$totalRows_datosventastotaleproegre = mysql_num_rows($datosventastotaleproegre);



//termina calculo de propinas
   ?>

    <li class="ng-hide "><div class="item"><span class="item-label"><?php echo $row_consultatipopagosvpegre['tpa_nombre']?></span> <span class="price ng-binding "><?php   echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventastotaleproegre['suma1'], 2, ',', '.'); ?></span></div></li>





  <?php } while ($row_consultatipopagosvpegre = mysql_fetch_assoc($consultatipopagosvpegre)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>

<!-- end ngRepeat: (concept, amount) in concepts --></ul></li></li></ul>



<li><div class="item sublist-header"><span class="item-label">Propinas</span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?><?php echo number_format($row_datosventaspro['suma'], 2, ',', '.'); ?></span></div>


<ul class="sublist    " >


<?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvp = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopagoprop=tipopago.tpa_codigo and  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."')
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvp = mysql_query($query_consultatipopagosvp, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvp = mysql_fetch_assoc($consultatipopagosvp);
$totalRows_consultatipopagosvp = mysql_num_rows($consultatipopagosvp);


    if($row_consultatipopagosvp) { do { 


//aqui viene el calculo de propina


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalepro = "SELECT sum(ord_propina) as suma1 FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_tipopagoprop='".$row_consultatipopagosvp['tpa_codigo']."' and flg_del=1";
$datosventastotalepro = mysql_query($query_datosventastotalepro, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalepro = mysql_fetch_assoc($datosventastotalepro);
$totalRows_datosventastotalepro = mysql_num_rows($datosventastotalepro);



//termina calculo de propinas
   ?>

    <li class="ng-hide "><div class="item"><span class="item-label"><?php echo $row_consultatipopagosvp['tpa_nombre']?></span> <span class="price ng-binding "><?php echo $row_obtenervariable['var_moneda'];?><?php echo number_format($row_datosventastotalepro['suma1'], 2, ',', '.'); ?></span></div></li>





  <?php } while ($row_consultatipopagosvp = mysql_fetch_assoc($consultatipopagosvp)); }
    else  echo  "<p  class='ng-scope'><em>No hay datos para mostrar</em></p>" ?>

<!-- end ngRepeat: (concept, amount) in concepts --></ul></li>








</li>

</ul>

</section>



<?php   $estimados = 0;?>

<?php   $estimados =   ($preciototal + $row_datosmovimientos['arq_monto']+ $row_datosventaspro['suma']) - $row_datosventas3['suma'];?>
<section><div class="subtotal"><span>Total con propina</span> <strong class="ng-binding "><?php if (isset($estimados) ) { echo $row_obtenervariable['var_moneda']; }else {}?><?php echo number_format($estimados, 2, ',', '.'); ?></strong></div></section>

 <?php   $estimado = 0;?>

<?php   $estimado =   ($preciototal + $row_datosmovimientos['arq_monto']) - $row_datosventas3['suma'];?>
<section><div class="subtotal"><span>Total Real</span> <strong class="ng-binding "><?php if (isset($estimado) ) { echo $row_obtenervariable['var_moneda']; }else {}?><?php echo number_format($estimado, 2, ',', '.'); ?></strong></div></section>

<h3 class="margined"><span>Según Usuario</span></h3>

<div ert-can="update_cash_counts" class="ng-isolate-scope  "><section><ul class="list edit items simple">

  <li><div class="item "><label class="item-label required"><span class="ng-binding ">Real en Caja</span></label><ert-help-tooltip class="ng-isolate-scope "><a class="help-tooltip ng-hide " ng-show="$root.displayHelp"><ng-transclude><span class="ng-scope ">Este valor surge del conteo de efectivo y tarjeta y demás que existen en la caja en este momento. En condiciones ideales debe coincidir con el valor "Estimado en Caja" que se muestra más arriba. No realiza el cálculo de Propinas.</span></ng-transclude></a></ert-help-tooltip><span class="symbol"><ert-currency-symbol class="ng-binding "><?php echo $row_obtenervariable['var_moneda']; ?></ert-currency-symbol></span> <input name="arq_real" required="" id="arq_real" onblur="if(this.value == ''){this.value='0'}" onKeyUp="suma();"   class="price ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-invalid ng-invalid-required   ng-touched  validanumericos"  min="0" step="any"   required="" type="number"></div><!-- ngIf: form.leftover.$dirty --></li>
<li>

  <div class="item"><label class="item-label">Comentario</label>
<textarea name="arq_comentario" id="arq_comentario" ng-maxlength="255" ng-model="cashCount.comment" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-maxlength " style="
    -webkit-flex: 2 1 0;
    flex: 2 1 0;
    width: auto;
"></textarea></div><!-- ngIf: form.comment.$dirty --></li></ul></section><section><div class="total " ng-class="{&quot;status-positive&quot; : cashDifference()>0, &quot;status-negative&quot; : cashDifference()<0 }"><span>Diferencia</span>  <strong><ert-sale-cashback ng-attr-tip="tip" partial-close="partialClose" payments="payments" sale="sale" class="ng-binding  ng-isolate-scope " ><?php echo $row_obtenervariable['var_moneda']; ?><ert-sale-cashback ng-attr-tip="tip" partial-close="partialClose" payments="payments" sale="sale" class="ng-binding  ng-isolate-scope " id="resultado" >0,00</ert-sale-cashback></ert-sale-cashback></strong></div><div class="button-container"><ert-button class="button-action ng-isolate-scope " disabled="acceptDisabled()" on-click="onAccept()"><button type="submit" id="myButton"  class="button ng-isolate-scope " ert-focus="focus" ng-class="{ loading: inProgress }" ng-click="onButtonClick()" ng-disabled="buttonDisabled()" ><ng-transclude><span class="ng-scope ">Finalizar Arqueo</span></ng-transclude></button></ert-button></div></section></div>
 <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
$hoy = date("Y/m/d H:i:s");                   // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
?>
  <input type="hidden" name="arq_fechacierre"  value="<?php echo $hoy; ?>" />
 <input type="hidden" name="arq_estado"  value="0" />



  <input type="hidden" name="arq_monto"  value="<?php echo $estimado; ?>" />


<input onblur="if(this.value == ''){this.value='0'}"   type="hidden"  onKeyUp="suma();" type="text" id="sum1" value="<?php echo $estimado; ?>">

   <input type="hidden" name="arq_codigo" value="<?php echo $row_datosmovimientos['arq_codigo']; ?>" />
           <input type="hidden" name="MM_update" value="form1" />
</form></div></ert-cash-counts-edit></ui-view></ert-cash-counts-show>


 <?php }
else{
?> 
<div class="stats-wrapper" style="margin: 20px;"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><p ng-if="!showStats()" class="ng-scope "><span>Oops!</span> <em>Al parecer no existe el arqueo o se eliminó definitivamente.</em></p><!-- end ngIf: !showStats() --></div></div>


        <?php }?>
</aside>

        <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
$('#myButton').removeClass(("loading"), 3000);
  });

});

</script>
<script>
 
function suma(){
var sum1 = document.getElementById("sum1");
var sum2 = document.getElementById("arq_real");

var div = document.getElementById("resultado");
resultado = parseFloat(sum2.value) - parseFloat(sum1.value);
div.innerHTML= resultado.toFixed(2) ;
$('.total').css("background-color",(resultado< 0) ? "#f55": (resultado> 0) ? "#8c6" : "#666");
var myButton = document.getElementById("myButton");
myButton.disabled = false;



if (sum2.value ==="") { // si, se ejecuta

   myButton.disabled=true;


}  else {
    myButton.disabled=false;

}
}




</script>




<?php
// mysql_free_result($datosventas);

// mysql_free_result($datosdetalleventas);

// mysql_free_result($datosdocumento);
?>
