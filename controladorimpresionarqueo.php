<button  id="btnImprimirarqueo" class="button-icon"  data-orden="<?php echo $row_datosmovimientos['arq_codigo']; ?>"><span class="icon"></span></button>
<script src="js/jquery-3.1.1.min.js"></script> 
<!--  <div id="response-container" style="display: none"></div> -->
        <input id="nombre" type="text" autocomplete="on" class="form-control"
                            placeholder="Nombre de impresora" value="<?php if (isset($row_datosimpisdefaults['imp_isdefault'])) {?><?php echo $row_datosimpisdefaults['imp_nombre']; ?> <?php } else { ?><?php echo $row_datosimpisdefaultsi['imp_nombre']; ?><?php }?>"  style="display: none">
<input id="nombremesas" type="text" autocomplete="on" class="form-control"
                             value="<?php echo $row_datosmovimientos['arq_codigo']; ?>"  style="display: none">
<input id="nombreusucre" type="text" autocomplete="on" class="form-control"
                             value="<?php echo quitar_tildes(ObtenerNombresUsuarios($row_datosmovimientos['usu_codigo'])); ?>"  style="display: none">
<input id="nombreusucie" type="text" autocomplete="on" class="form-control"
                             value="<?php echo quitar_tildes(ObtenerNombresUsuarios($row_datosmovimientos['usu_cierre'])); ?>"  style="display: none">
           <textarea placeholder="Mensaje" id="mensajearqueo" cols="30"  style="display: none"
                            rows="5" class="form-control"><?php   $preciototal = 0;?><?php   $preciototal =   $row_datosventas2['suma'] + $row_datosventas['suma'];?>Ingresos: <?php echo number_format($preciototal, 2, ',', '.'); ?>  
  Ventas Mesas <?php echo number_format($row_datosventasM['suma'], 2, ',', '.'); ?><?php








//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0)
  ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT sum(ord_totalpago1) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."'  and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=0 and ord_mostrador=0";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>

    <?php echo quitar_tildes($row_consultatipopagosv['tpa_nombre'])?> <?php echo number_format($row_datosventastotale['suma']+$row_datosventastotalex['suma']+$row_datosventastotalex3['suma']+$row_datosventastotalex4['suma']+$row_datosventastotalex5['suma']+$row_datosventastotalex6['suma']+$row_datosventastotalex7['suma']+$row_datosventastotalex8['suma']+$row_datosventastotalex9['suma']+$row_datosventastotalex10['suma']+$row_datosventastotalex11['suma']+$row_datosventastotalex12['suma']+$row_datosventastotalex13['suma']+$row_datosventastotalex14['suma']+$row_datosventastotalex15['suma'], 2, ',', '.'); ?>
<?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "" ?>

  Ventas Mostrador <?php echo number_format($row_datosventasMOST['suma'], 2, ',', '.'); ?><?php


//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=10) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_mostrador=1)
  ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT sum(ord_totalpago1) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."'  and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_mostrador=1";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>

    <?php echo quitar_tildes($row_consultatipopagosv['tpa_nombre'])?> <?php echo number_format($row_datosventastotale['suma']+$row_datosventastotalex['suma']+$row_datosventastotalex3['suma']+$row_datosventastotalex4['suma']+$row_datosventastotalex5['suma']+$row_datosventastotalex6['suma']+$row_datosventastotalex7['suma']+$row_datosventastotalex8['suma']+$row_datosventastotalex9['suma']+$row_datosventastotalex10['suma']+$row_datosventastotalex11['suma']+$row_datosventastotalex12['suma']+$row_datosventastotalex13['suma']+$row_datosventastotalex14['suma']+$row_datosventastotalex15['suma'], 2, ',', '.'); ?>
<?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "" ?>

  Ventas Delivery <?php echo number_format($row_datosventasDEL['suma'], 2, ',', '.'); ?><?php



//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosv = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago2=tipopago.tpa_codigo  and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago3=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago4=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago5=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago6=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago7=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago8=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago9=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago10=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago11=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago12=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago13=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago14=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1) OR
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopago15=tipopago.tpa_codigo and ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 and ord_delivery=1)
  ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosv = mysql_query($query_consultatipopagosv, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv);
$totalRows_consultatipopagosv = mysql_num_rows($consultatipopagosv);


    if($row_consultatipopagosv) { do { 





mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotale = "SELECT sum(ord_totalpago1) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotale = mysql_query($query_datosventastotale, $conexion_restaurant) or die(mysql_error());
$row_datosventastotale = mysql_fetch_assoc($datosventastotale);
$totalRows_datosventastotale = mysql_num_rows($datosventastotale);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex = "SELECT  sum( (ord_totalpago2) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago2='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex = mysql_query($query_datosventastotalex, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex = mysql_fetch_assoc($datosventastotalex);
$totalRows_datosventastotalex = mysql_num_rows($datosventastotalex);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex3 = "SELECT  sum( (ord_totalpago3) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."'  and ord_tipopago3='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex3 = mysql_query($query_datosventastotalex3, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex3 = mysql_fetch_assoc($datosventastotalex3);
$totalRows_datosventastotalex3 = mysql_num_rows($datosventastotalex3);

//PAGO 4
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex4 = "SELECT  sum( (ord_totalpago4) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago4='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex4 = mysql_query($query_datosventastotalex4, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex4 = mysql_fetch_assoc($datosventastotalex4);
$totalRows_datosventastotalex4 = mysql_num_rows($datosventastotalex4);

//PAGO 5
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex5 = "SELECT  sum( (ord_totalpago5) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago5='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1  and ord_delivery=1";
$datosventastotalex5 = mysql_query($query_datosventastotalex5, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex5 = mysql_fetch_assoc($datosventastotalex5);
$totalRows_datosventastotalex5 = mysql_num_rows($datosventastotalex5);

//PAGO 6
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex6 = "SELECT  sum( (ord_totalpago6) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago6='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex6 = mysql_query($query_datosventastotalex6, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex6 = mysql_fetch_assoc($datosventastotalex6);
$totalRows_datosventastotalex6 = mysql_num_rows($datosventastotalex6); 

//PAGO 7
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex7 = "SELECT  sum( (ord_totalpago7) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago7='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex7 = mysql_query($query_datosventastotalex7, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex7 = mysql_fetch_assoc($datosventastotalex7);
$totalRows_datosventastotalex7 = mysql_num_rows($datosventastotalex7); 

//PAGO 8
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex8 = "SELECT  sum( (ord_totalpago8) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago8='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex8 = mysql_query($query_datosventastotalex8, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex8 = mysql_fetch_assoc($datosventastotalex8);
$totalRows_datosventastotalex8 = mysql_num_rows($datosventastotalex8);


//PAGO 9
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex9 = "SELECT  sum( (ord_totalpago9) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago9='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex9 = mysql_query($query_datosventastotalex9, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex9= mysql_fetch_assoc($datosventastotalex9);
$totalRows_datosventastotalex9 = mysql_num_rows($datosventastotalex9);

//PAGO 3
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex10 = "SELECT  sum( (ord_totalpago10) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago10='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex10 = mysql_query($query_datosventastotalex10, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex10 = mysql_fetch_assoc($datosventastotalex10);
$totalRows_datosventastotalex10 = mysql_num_rows($datosventastotalex10);


//PAGO 11
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex11 = "SELECT  sum( (ord_totalpago11) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago11='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex11 = mysql_query($query_datosventastotalex11, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex11 = mysql_fetch_assoc($datosventastotalex11);
$totalRows_datosventastotalex11= mysql_num_rows($datosventastotalex11);


//PAGO 12
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex12 = "SELECT  sum( (ord_totalpago12) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago12='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex12 = mysql_query($query_datosventastotalex12, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex12 = mysql_fetch_assoc($datosventastotalex12);
$totalRows_datosventastotalex12 = mysql_num_rows($datosventastotalex12);


//PAGO 13
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex13 = "SELECT  sum( (ord_totalpago13) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago13='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex13 = mysql_query($query_datosventastotalex13, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex13 = mysql_fetch_assoc($datosventastotalex13);
$totalRows_datosventastotalex13 = mysql_num_rows($datosventastotalex13); 

//PAGO 14
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex14 = "SELECT  sum( (ord_totalpago14) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago14='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex14 = mysql_query($query_datosventastotalex14, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex14 = mysql_fetch_assoc($datosventastotalex14);
$totalRows_datosventastotalex14 = mysql_num_rows($datosventastotalex14);

//PAGO 15
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalex15 = "SELECT  sum( (ord_totalpago15) ) as suma FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and ord_tipopago15='".$row_consultatipopagosv['tpa_codigo']."' and flg_del=1 and ord_delivery=1";
$datosventastotalex15 = mysql_query($query_datosventastotalex15, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalex15 = mysql_fetch_assoc($datosventastotalex15);
$totalRows_datosventastotalex15 = mysql_num_rows($datosventastotalex15);
   ?>

    <?php echo quitar_tildes($row_consultatipopagosv['tpa_nombre'])?> <?php echo number_format($row_datosventastotale['suma']+$row_datosventastotalex['suma']+$row_datosventastotalex3['suma']+$row_datosventastotalex4['suma']+$row_datosventastotalex5['suma']+$row_datosventastotalex6['suma']+$row_datosventastotalex7['suma']+$row_datosventastotalex8['suma']+$row_datosventastotalex9['suma']+$row_datosventastotalex10['suma']+$row_datosventastotalex11['suma']+$row_datosventastotalex12['suma']+$row_datosventastotalex13['suma']+$row_datosventastotalex14['suma']+$row_datosventastotalex15['suma'], 2, ',', '.'); ?>
<?php } while ($row_consultatipopagosv = mysql_fetch_assoc($consultatipopagosv)); }
    else  echo  "" ?>

  Movimientos de Caja <?php echo number_format($row_datosventas2['suma'], 2, ',', '.');?><?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvping = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM movimientodinero  WHERE   movimientodinero.tpa_codigo=tipopago.tpa_codigo and mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'   and mov_fecha<='".$row_datosmovimientos['arq_fechacierre']."' and mov_tipo=1 and flg_del=1)
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvping = mysql_query($query_consultatipopagosvping, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvping = mysql_fetch_assoc($consultatipopagosvping);
$totalRows_consultatipopagosvping = mysql_num_rows($consultatipopagosvping);


    if($row_consultatipopagosvping) { do { 


//aqui viene el calculo de movmientos


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleproing = "SELECT sum(mov_monto) as suma1 FROM movimientodinero where  mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."'  and mov_fecha<='".$row_datosmovimientos['arq_fechacierre']."' and tpa_codigo='".$row_consultatipopagosvping['tpa_codigo']."'  and mov_tipo=1 and flg_del=1";
$datosventastotaleproing = mysql_query($query_datosventastotaleproing, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleproing = mysql_fetch_assoc($datosventastotaleproing);
$totalRows_datosventastotaleproing = mysql_num_rows($datosventastotaleproing);



//termina calculo de propinas
   ?>

    <?php echo quitar_tildes($row_consultatipopagosvping['tpa_nombre']);?> <?php echo number_format($row_datosventastotaleproing['suma1'], 2, ',', '.'); ?>
<?php } while ($row_consultatipopagosvping = mysql_fetch_assoc($consultatipopagosvping)); }
    else  echo  "" ?>


Egresos: -<?php echo number_format($row_datosventas3['suma'], 2, ',', '.');?>  
  Movimientos de Caja  -<?php echo number_format($row_datosventas3['suma'], 2, ',', '.');?><?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvpegre = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM movimientodinero  WHERE   movimientodinero.tpa_codigo=tipopago.tpa_codigo and mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and mov_fecha<='".$row_datosmovimientos['arq_fechacierre']."' and mov_tipo=0 and flg_del=1 )
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvpegre = mysql_query($query_consultatipopagosvpegre, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvpegre = mysql_fetch_assoc($consultatipopagosvpegre);
$totalRows_consultatipopagosvpegre = mysql_num_rows($consultatipopagosvpegre);


    if($row_consultatipopagosvpegre) { do { 


//aqui viene el calculo de movmientos


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotaleproegre = "SELECT sum(mov_monto) as suma1 FROM movimientodinero where  mov_fecha>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and mov_fecha<='".$row_datosmovimientos['arq_fechacierre']."' and tpa_codigo='".$row_consultatipopagosvpegre['tpa_codigo']."'  and mov_tipo=0 and flg_del=1";
$datosventastotaleproegre = mysql_query($query_datosventastotaleproegre, $conexion_restaurant) or die(mysql_error());
$row_datosventastotaleproegre = mysql_fetch_assoc($datosventastotaleproegre);
$totalRows_datosventastotaleproegre = mysql_num_rows($datosventastotaleproegre);



//termina calculo de propinas
   ?>

    <?php echo quitar_tildes($row_consultatipopagosvpegre['tpa_nombre']);?> <?php echo number_format($row_datosventastotaleproegre['suma1'], 2, ',', '.'); ?>
<?php } while ($row_consultatipopagosvpegre = mysql_fetch_assoc($consultatipopagosvpegre)); }
    else  echo  "" ?>


Propinas: <?php echo number_format($row_datosventaspro['suma'], 2, ',', '.'); ?>  
  Propinas <?php echo number_format($row_datosventaspro['suma'], 2, ',', '.'); ?><?php
//MUESTRA MEDIOS DE PAGO QUE SOLO EXISTEN EN VENTAS
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_consultatipopagosvp = "SELECT * FROM tipopago WHERE 
EXISTS( SELECT * FROM orden  WHERE   orden.ord_tipopagoprop=tipopago.tpa_codigo and  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."' and flg_del=1 )
 ORDER BY tipopago.tpa_codigo ASC";
$consultatipopagosvp = mysql_query($query_consultatipopagosvp, $conexion_restaurant) or die(mysql_error());
$row_consultatipopagosvp = mysql_fetch_assoc($consultatipopagosvp);
$totalRows_consultatipopagosvp = mysql_num_rows($consultatipopagosvp);


    if($row_consultatipopagosvp) { do { 


//aqui viene el calculo de propina


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosventastotalepro = "SELECT sum(ord_propina) as suma1 FROM orden where  ord_fechacierre>='".$row_datosmovimientos['arq_fechaapertura']." ".$row_datosmovimientos['arq_hora']."' and ord_fechacierre<='".$row_datosmovimientos['arq_fechacierre']."'  and ord_tipopagoprop='".$row_consultatipopagosvp['tpa_codigo']."' and flg_del=1";
$datosventastotalepro = mysql_query($query_datosventastotalepro, $conexion_restaurant) or die(mysql_error());
$row_datosventastotalepro = mysql_fetch_assoc($datosventastotalepro);
$totalRows_datosventastotalepro = mysql_num_rows($datosventastotalepro);



//termina calculo de propinas
   ?>

    <?php echo quitar_tildes($row_consultatipopagosvp['tpa_nombre']);?> <?php echo number_format($row_datosventastotalepro['suma1'], 2, ',', '.'); ?>
<?php } while ($row_consultatipopagosvp = mysql_fetch_assoc($consultatipopagosvp)); }
    else  echo  "" ?>

<?php   $estimados = 0;?>
<?php   $estimados =   ($preciototal + $row_datosmovimientos['arq_montoinicial']+ $row_datosventaspro['suma']) - $row_datosventas3['suma'];?>
<?php   $estimado = 0;?>
<?php   $estimado =   ($preciototal + $row_datosmovimientos['arq_montoinicial']) - $row_datosventas3['suma'];?>

Estimado en Caja c/prop.: <?php echo number_format($estimados, 2, ',', '.'); ?>

</textarea>
         
   <button class="btn btn-warning btn-sm" id="btnLimpiarLog"  style="display: none">Limpiar
                        log</button>
                    <pre id="estado"  style="display: none"></pre>