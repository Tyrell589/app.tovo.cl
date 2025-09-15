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
$query_datosmesas = "SELECT *,SUM(ordenproducto.flg_del) as flg FROM mesa INNER JOIN ordenproducto 
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  WHERE mesa.mes_estado!=1 and bebida.beb_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0 group by mesa.mes_codigo ORDER BY flg desc,mesa.mes_fechamodificacion ASC";
$datosmesas = mysql_query($query_datosmesas, $conexion_restaurant) or die(mysql_error());
$row_datosmesas = mysql_fetch_assoc($datosmesas);
$totalRows_datosmesas = mysql_num_rows($datosmesas);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosorden = "SELECT * FROM orden WHERE  orden.ord_estado!=1 and  orden.mes_codigo='".$row_datosmesas['mes_codigo']."'";
$datosorden = mysql_query($query_datosorden, $conexion_restaurant) or die(mysql_error());
$row_datosorden = mysql_fetch_assoc($datosorden);
$totalRows_datosorden = mysql_num_rows($datosorden);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosplatos = "SELECT * FROM bebida WHERE  bebida.beb_estado=1 and  bebida.beb_cocina=1";
$datosplatos = mysql_query($query_datosplatos, $conexion_restaurant) or die(mysql_error());
$row_datosplatos = mysql_fetch_assoc($datosplatos);
$totalRows_datosplatos = mysql_num_rows($datosplatos);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestado = "SELECT * FROM mesa INNER JOIN ordenproducto 
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  WHERE mesa.mes_estado!=1 and bebida.beb_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0 group by mesa.mes_codigo ORDER BY mesa.mes_fechamodificacion ASC";
$datosmesasestado = mysql_query($query_datosmesasestado, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestado = mysql_fetch_assoc($datosmesasestado);
$totalRows_datosmesasestado = mysql_num_rows($datosmesasestado);


mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosmesasestadob = "SELECT * FROM mesa INNER JOIN ordenproducto 
            ON mesa.mes_codigo = ordenproducto.mes_codigo INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  WHERE mesa.mes_estado!=1 and bebida.beb_cocina=1 and orp_eliminadoporusuario=0 and ordenproducto.orp_estado=0  group by mesa.mes_codigo ORDER BY mesa.mes_fechamodificacion ASC";
$datosmesasestadob = mysql_query($query_datosmesasestadob, $conexion_restaurant) or die(mysql_error());
$row_datosmesasestadob = mysql_fetch_assoc($datosmesasestadob);
$totalRows_datosmesasestadob = mysql_num_rows($datosmesasestadob);



//AGREGAR O QUITAR PARA NO MOSTRR LISTA 04/02/2021

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritos = sprintf("SELECT *,ordenproducto.flg_del as flg FROM mesa INNER JOIN ordenproducto ON mesa.mes_codigo = ordenproducto.mes_codigo  INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE  mesa.mes_estado!=1 and ordenproducto.beb_codigo != '' and ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1  ORDER BY mesa.mes_fechamodificacion ASC");
$datoscarritos = mysql_query($query_datoscarritos, $conexion_restaurant) or die(mysql_error());
$row_datoscarritos = mysql_fetch_assoc($datoscarritos);
$totalRows_datoscarritos = mysql_num_rows($datoscarritos);


//AGREGAR O QUITAR PARA NO MOSTRR LISTA 04/02/2021

//MOSTRAR LA VARIABLE DE PEDIDOS RETRASADOS 07/01/2024
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datosvariabless = sprintf("SELECT * FROM variable WHERE var_codigo = 1");
$datosvariabless = mysql_query($query_datosvariabless, $conexion_restaurant) or die(mysql_error());
$row_datosvariabless = mysql_fetch_assoc($datosvariabless);
$totalRows_datosvariabless = mysql_num_rows($datosvariabless);
///MOSTRAR LA VARIABLE DE PEDIDOS RETRASADOS 07/01/2024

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
$urlnew = strip_tags(mysqli_real_escape_string($con,$_GET['urlnew']));
$hostnew = strip_tags(mysqli_real_escape_string($con,$_GET['hostnew']));


function get_format($df) {

    $str = '';
    $str .= ($df->invert == 1) ? ' - ' : '';
    if ($df->y > 0) {
        // years
        $str .= ($df->y > 1) ? $df->y . ' Años ' : $df->y . ' Año ';
    } if ($df->m > 0) {
        // month
        $str .= ($df->m > 1) ? $df->m . ' Meses ' : $df->m . ' Mes ';
    } if ($df->d > 0) {
        // days
        $str .= ($df->d > 1) ? $df->d . ' Dias ' : $df->d . ' Dia ';
    } if ($df->h > 0) {
        // hours
        $str .= ($df->h > 1) ? $df->h . ' Horas ' : $df->h . ' Hora ';
    } if ($df->i > 0) {
        // minutes
        $str .= ($df->i > 1) ? $df->i . ' Minutos ' : $df->i . ' Minuto ';
    } if ($df->s > 0) {
        // seconds
        // $str .= ($df->s > 1) ? $df->s . ' Seconds ' : $df->s . ' Second ';
    }

    echo $str;
}
?>
   <link
    rel="stylesheet"
    href="css/animate.min.css"
  />

   
         <div id="recargadodev">







<div class="" >
<?php
if ($row_datosvariabless['var_listatablaprodcocina']==1)
{
?>
<!-- AGREGAR O QUITAR PARA NO MOSTRR LISTA 04/02/2021-->
<ert-sales-table sales="sales" class="ng-isolate-scope "><div class="data-wrapper" style="
    min-height: 20rem;
    overflow: auto;
    margin: 18px 0 0 0;
    padding: 0 18px 16px;
">


<table class="data stated">
<thead>
<tr><th class="col-id">Mesa</th>
<th>Producto</th>
<th>Hora de Pedido</th>
<th>Hora de Envio</th>
<td>Estado</td>
<th>Mozo</th>

<th class="col-id"></th>

</tr></thead>
<tbody>
  <?php if ($row_datoscarritos) {  do { ?>
        <?php    




$originalDatesw =  $row_datoscarritos["orp_fechaagregado"];

//$date1 = new DateTime("2015-02-14 15:29:00");
$date6 = new DateTime($originalDatesw);

$date7 = new DateTime("now");
$diff = $date6->diff($date7);

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritop = sprintf("SELECT *,ordenproducto.flg_del as flg FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE  ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1 and mes_codigo='".$row_datoscarritos['mes_codigo']."' and bebida.beb_codigo!=''  ORDER BY '".$row_datoscarritos['mes_fechamodificacion']."', orp_fechadespachado desc");
$datoscarritop = mysql_query($query_datoscarritop, $conexion_restaurant) or die(mysql_error());
$row_datoscarritop = mysql_fetch_assoc($datoscarritop);
$totalRows_datoscarritop = mysql_num_rows($datoscarritop);

//OBTENER TOTAL DE PLATOS ATENDIDOS 13/04/2024
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritosyx = sprintf("SELECT *,SUM(ordenproducto.flg_del) as flg FROM mesa INNER JOIN ordenproducto ON mesa.mes_codigo = ordenproducto.mes_codigo  INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE mesa.mes_estado!=1 and  ordenproducto.beb_codigo != '' and ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1 and ordenproducto.flg_del=1  and ordenproducto.mes_codigo='".$row_datoscarritos['mes_codigo']."'ORDER BY mesa.mes_fechamodificacion ASC");
$datoscarritosyx = mysql_query($query_datoscarritosyx, $conexion_restaurant) or die(mysql_error());
$row_datoscarritosyx = mysql_fetch_assoc($datoscarritosyx);
$totalRows_datoscarritosyx = mysql_num_rows($datoscarritosyx);
//OBTENER TOTAL DE PLATOS ATENDIDOS 13/04/2024

 ?>
  <?php if ($row_datoscarritosyx) {
?>
<tr style="
    display: <?php 
//VALIDAMOS SI CUMPLE CON LAS CONDICIONES PARA MOSTRAR PENDIENTES, EN PREPARACION Y TERMINADOS
    //EN PREPARACION 
  if ($row_datosvariabless['var_listarestadococpend']>=0  && $row_datosvariabless['var_listarestadococfin']>=0 && $row_datosvariabless['var_listarestadococprepa']>=1 && $row_datoscarritosyx['flg']>=1 && $row_datoscarritop['flg']==0){ 
echo '';

}
//PENDIENTES 
else {   if (  $row_datosvariabless['var_listarestadococpend']>=1 && $row_datosvariabless['var_listarestadococfin']>=0 && $row_datosvariabless['var_listarestadococprepa']>=0 && $row_datoscarritosyx['flg']>=1 && $row_datoscarritop['flg']==1){ 
echo '';

}
//TERMINADOS
else {  if (  $row_datosvariabless['var_listarestadococpend']>=1 && $row_datosvariabless['var_listarestadococfin']>=0 && $row_datosvariabless['var_listarestadococprepa']>=0 && $row_datoscarritosyx['flg']>=1  && $row_datoscarritop['flg']==1){ 
echo '';

}
else  {  if (   $row_datosvariabless['var_listarestadococfin']>=1 && $row_datosvariabless['var_listarestadococpend']>=0  && $row_datosvariabless['var_listarestadococprepa']>=0 &&  $row_datoscarritosyx['flg']==0 && $row_datoscarritop['flg']==0 ){ 
echo '';
}
else {echo  'none';}}}}?>"   class="<?php 
  if ($row_datoscarritos['flg']==0 )
  echo "status-closed canceled"; 
else 
  if ($row_datoscarritos['flg']==1 && (($diff->days * 24 ) * 60 ) + ($diff->h  * 60 ) + ( $diff->i )<$row_datosvariabless['var_retrasapedidos'] ||  $row_datosvariabless['var_retrasapedidos']==0 )
  echo "status-in_course"; 
  else 
      if ($row_datoscarritos['flg']==1 && (($diff->days * 24 ) * 60 ) + ($diff->h  * 60 ) + ( $diff->i )>=$row_datosvariabless['var_retrasapedidos']||  $row_datosvariabless['var_retrasapedidos']!=0)
// 38 minutes to go [number is variable]
echo 'status-alert';
else 
  echo " "; ?> <?php


if($url=="http://$host/cocina-ver-productos-barra.php?recordID=".$row_datoscarritos['mes_codigo'].""  || $urlnew=="http://$hostnew/cocina-ver-productos-barra.php?recordID=".$row_datoscarritos['mes_codigo']."")
{
  echo "active"; 
}else{
  echo ""; 
}
?>" ><th class="col-id ng-binding " onClick=" window.location.href='cocina-ver-productos-barra.php?recordID=<?php echo $row_datoscarritos['mes_codigo']; ?>'"  title="Ver pedidos de la mesa <?php echo ObtenerNumeroMesa( $row_datoscarritos['mes_codigo']); ?>"><?php echo ObtenerNumeroMesa( $row_datoscarritos['mes_codigo']); ?></th><td><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "> <strong class="item-label">
     <span title="<?php  if ($row_datoscarritos['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarritos['pla_codigo']);} else{ echo ObtenerNombreBebida ($row_datoscarritos['beb_codigo']);}?>" class="ng-binding "><span class="count ng-binding "><?php echo $row_datoscarritos['orp_cantidad']; ?>&nbsp;</span>
     <?php  if ($row_datoscarritos['pla_codigo']!="") { echo ObtenerNombreProducto ($row_datoscarritos['pla_codigo']);} else{echo ObtenerNombreBebida ($row_datoscarritos['beb_codigo']);}?></span></strong>
     <span class="price ng-binding "><em class="ng-binding "></em></span> 
     </ert-datetime><div class="addition-comment ng-hide " ng-show="addition.comment"><p class="ng-binding " style="
    margin: 0;
    padding-left: 1.25rem;
    margin: -5px 0 0;
    line-height: 1.5rem;
    max-height: 7rem;
    color: #777;
    /* margin: 0 0 6px; */
"><?php  if ($row_datoscarritos['beb_codigo']!="") { echo $row_datoscarritos['orp_descripcion'];} else{ }?></p></div><?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic2 = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarritos['orp_codigo']."' and flg_del=1";
$datoscarritoadic2 = mysql_query($query_datoscarritoadic2, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2);
$totalRows_datoscarritoadic2 = mysql_num_rows($datoscarritoadic2);

?>

  <?php if ($row_datoscarritoadic2) {  do { ?>
    <li class="ng-scope " style="display: block;"><div class="item" style="

    padding-left: 1.25rem;
    margin: 2px 0 0;
    line-height: 1.5rem;
    max-height: 7rem;
    color: #777;
    font-weight: normal;
    /* margin: 0 0 6px; */
"><span class="count ng-binding "><?php echo $row_datoscarritoadic2['adi_cantidad']; ?> </span><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic2['ing_codigo']); ?></span></div></li>
    <?php } while ($row_datoscarritoadic2 = mysql_fetch_assoc($datoscarritoadic2));}
    else  echo  "" ?></td>

 <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$newDate2 = "";
$originalDate = $row_datoscarritos['orp_fechaagregado'];
$originalDate2 = $row_datoscarritos['orp_fechadespachado'];
$newDate = date("d/m/y H:i", strtotime($originalDate));
$newDate2 = date("d/m/y H:i", strtotime($originalDate2));
?>
<td ><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php echo $newDate; ?></ert-datetime></td>
<td><ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope "><?php if (isset($row_datoscarritos['orp_fechadespachado']) ) { echo $newDate2; }else {}?></ert-datetime></td>
     <td><span class="status-label ng-binding "><?php 
  if ($row_datoscarritos['flg']==0 )
  echo "Enviado"; 
else 
  if ($row_datoscarritos['flg']==1 && (($diff->days * 24 ) * 60 ) + ($diff->h  * 60 ) + ( $diff->i )<$row_datosvariabless['var_retrasapedidos'] || $row_datosvariabless['var_retrasapedidos']==0)
  echo "En espera"; 
  else 
      if ($row_datoscarritos['flg']==1 && (($diff->days * 24 ) * 60 ) + ($diff->h  * 60 ) + ( $diff->i )>=$row_datosvariabless['var_retrasapedidos'] || $row_datosvariabless['var_retrasapedidos']!=0)
// 38 minutes to go [number is variable]
echo 'En retraso';
else 
  echo " "; ?></span></td><td class="ng-binding "><?php  echo ObtenerNombreUsuario($row_datoscarritos['usu_codigo']); ?></td>
     

     <td > <button  <?php 
  if ( $row_datoscarritos['flg']==0) 
  echo "disabled"; 
else 
 
  echo ""; ?>  class="button-icon button-simple ng-scope  ng-isolate-scope  " onClick=" window.location.href='cocina-carrito-deletebebidas.php?recordID=<?php echo $row_datoscarritos['orp_codigo']; ?>&mes_codigo=<?php echo $row_datoscarritos["mes_codigo"]; ?>' " ert-can="cancel_additions" ng-class="{ loading: isAdditionInProgress(addition) }"  ><span  onclick="<?php 
  if ( $row_datoscarritos['flg_del']==1) 
  echo ""; 
else 
 
  echo ""; ?> " class="icon icon-check"></span></button></td>
    </tr><!-- end ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true -->
    <?php
  }
  else 
 { ?> 
<!--Si los productos fueron enviados. Esto queda vacio -->
  <?php }?>
      <?php } while ($row_datoscarritos = mysql_fetch_assoc($datoscarritos));}
    else  echo  "" ?>
</tbody>

</table>
  
</div></ert-sales-table>

<?php }
else{
?>

<?php }?>
<!-- AGREGAR O QUITAR PARA NO MOSTRR LISTA 04/02/2021-->
<div class="containergrid">

  <?php do  { ?>
   <?php if ($totalRows_datosmesas > 0) { // Show if recordset not empty

mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarrito = sprintf("SELECT *,ordenproducto.flg_del as flg FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE  ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1 and mes_codigo='".$row_datosmesas['mes_codigo']."' and bebida.beb_codigo!=''  ORDER BY '".$row_datosmesas['mes_fechamodificacion']."', orp_fechadespachado desc");
$datoscarrito = mysql_query($query_datoscarrito, $conexion_restaurant) or die(mysql_error());
$row_datoscarrito = mysql_fetch_assoc($datoscarrito);
$totalRows_datoscarrito = mysql_num_rows($datoscarrito);

//OBTENER TOTAL DE PLATOS ATENDIDOS 07/01/2024
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoy = sprintf("SELECT *,ordenproducto.flg_del as flg FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE  ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1 and mes_codigo='".$row_datosmesas['mes_codigo']."' and ordenproducto.flg_del=1 ORDER BY '".$row_datosmesas['mes_fechamodificacion']."', orp_fechadespachado desc");
$datoscarritoy = mysql_query($query_datoscarritoy, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoy = mysql_fetch_assoc($datoscarritoy);
$totalRows_datoscarritoy = mysql_num_rows($datoscarritoy);
//OBTENER TOTAL DE PLATOS ATENDIDOS 07/01/2024

//OBTENER TOTAL DE PLATOS ATENDIDOS 13/04/2024
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoyx = sprintf("SELECT *,ordenproducto.flg_del as flg  FROM ordenproducto INNER JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo WHERE  ordenproducto.orp_estado=0 and ordenproducto.orp_eliminadoporusuario=0 and beb_cocina=1 and mes_codigo='".$row_datosmesas['mes_codigo']."' and bebida.beb_codigo!='' and ordenproducto.flg_del=1 ORDER BY '".$row_datosmesas['mes_fechamodificacion']."', orp_fechadespachado desc");
$datoscarritoyx = mysql_query($query_datoscarritoyx, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoyx = mysql_fetch_assoc($datoscarritoyx);
$totalRows_datoscarritoyx = mysql_num_rows($datoscarritoyx);
//OBTENER TOTAL DE PLATOS ATENDIDOS 13/04/2024
    ?>

<?
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
error_reporting(E_ERROR | E_WARNING | E_PARSE);
include('Connections/conexion.php');
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$urlnew = strip_tags(mysqli_real_escape_string($con,$_GET['urlnew']));
$hostnew = strip_tags(mysqli_real_escape_string($con,$_GET['hostnew']));
?>

      <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$newDate2 = "";
$originalDate = $row_datoscarrito['orp_fechaagregado'];
$originalDate2 = $row_datoscarrito['orp_fechadespachado'];
$newDate = date("d/m/y H:i", strtotime($originalDate));
$newDate2 = date("d/m/y H:i", strtotime($originalDate2));

$originalDates =  $row_datoscarrito["orp_fechaagregado"];

//$date1 = new DateTime("2015-02-14 15:29:00");
$date1 = new DateTime($originalDates);

$date2 = new DateTime("now");
$diffe = $date1->diff($date2);

?>

<div style="
    display: 

    <?php 
//VALIDAMOS SI CUMPLE CON LAS CONDICIONES PARA MOSTRAR PENDIENTES, EN PREPARACION Y TERMINADOS
  if ($totalRows_datoscarritoy>0 && $totalRows_datoscarritoyx>0 && $row_datosvariabless['var_listarestadococpend']>=0 && $row_datosvariabless['var_listarestadococfin']>=0 && $row_datosvariabless['var_listarestadococprepa']>=1 && $row_datoscarrito['flg']==0){ 



echo 'block';

}
else { if ($totalRows_datoscarritoy>0 && $totalRows_datoscarritoyx>0 && $row_datosvariabless['var_listarestadococpend']>=1 && $row_datosvariabless['var_listarestadococfin']>=0 && $row_datosvariabless['var_listarestadococprepa']>=1 && $row_datoscarrito['flg']==1){ 



echo 'block';

}
else {if ($totalRows_datoscarritoy>0 && $totalRows_datoscarritoyx>0 && $row_datosvariabless['var_listarestadococpend']>=1 && $row_datosvariabless['var_listarestadococfin']>=0 && $row_datosvariabless['var_listarestadococprepa']>=0 && $row_datoscarrito['flg']==1){ 



echo 'block';

}
else {echo 'none';}}}
//TERMINA VALIDACION: VALIDAMOS SI CUMPLE CON LAS CONDICIONES PARA MOSTRAR PENDIENTES, EN PREPARACION Y TERMINADOS
?> <?php 
  if (  $totalRows_datoscarritoy==0 && $totalRows_datoscarritoyx==0 && $row_datosvariabless['var_listarestadococfin']>=1 && $row_datosvariabless['var_listarestadococpend']>=0){ 

echo 'none';
 

}
else {echo  "";}?>;"  class="main-frame <?php 
  if ((($diffe->days * 24 ) * 60 ) + ($diffe->h  * 60 ) + ( $diffe->i )>=$row_datosvariabless['var_retrasapedidos'] && $row_datosvariabless['var_retrasapedidos']>0 && $totalRows_datoscarritoy!=0){ 
// 38 minutes to go [number is variable]
echo 'animate__animated animate__headShake';


}
else {}?>  ">
  <div class="top <?php 

  if ((($diffe->days * 24 ) * 60 ) + ($diffe->h  * 60 ) + ( $diffe->i )>=$row_datosvariabless['var_retrasapedidos'] && $row_datosvariabless['var_retrasapedidos']>0 ){ 
// 38 minutes to go [number is variable]


echo 'coloralert';
//echo  ( ($diffe->days * 24 ) * 60 ) + ($diffe->h  * 60 ) + ( $diffe->i ) . ' minutos';


}
else {echo '';}?> <?php 
  if (  $totalRows_datoscarritoy==0 ){ 

echo 'colorclosed';
 

}
else {echo  "";}?>">
    <div class="sticky-note__tape">
    <svg width="76" height="23" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"><use xlink:href="#path0_fill" transform="translate(3)" fill="#008934"></use><use xlink:href="#path1_fill" transform="matrix(0 -1 -1 0 76 36)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 -1 0 76 33)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 -1 0 76 27)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 -1 0 76 21)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 -1 0 76 15)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 -1 0 76 9)" fill="#008934"></use><use xlink:href="#path3_fill" transform="matrix(0 -1 -1 0 76 3)" fill="#008934"></use><use xlink:href="#path0_fill" transform="translate(3)" fill="#008934"></use><use xlink:href="#path1_fill" transform="matrix(0 -1 1 0 0 36)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 1 0 0 33)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 1 0 0 27)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 1 0 0 21)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 1 0 0 15)" fill="#008934"></use><use xlink:href="#path2_fill" transform="matrix(0 -1 1 0 0 9)" fill="#008934"></use><use xlink:href="#path3_fill" transform="matrix(0 -1 1 0 0 3)" fill="#008934"></use><defs><path id="path0_fill" d="M0 0h70v36H0V0z"></path><path id="path1_fill" d="M0 0l3 3H0V0z"></path><path id="path2_fill" d="M3 0l3 3H0l3-3z"></path><path id="path3_fill" d="M3 0v3H0l3-3z"></path></defs></svg>
  </div>
    <div class="logo">
      <?php
// Se asume que hoy es March 10th, 2001, 5:16:18 pm, y que estamos en la
// zona horaria Mountain Standard Time (MST)

                  // 17:16:18
          
             // 2001-03-10 17:16:18 (el formato DATETIME de MySQL)
$newDate2 = "";
$originalDate = $row_datoscarrito['orp_fechaagregado'];
$originalDate2 = $row_datoscarrito['orp_fechadespachado'];
$newDate = date("d/m/y H:i", strtotime($originalDate));
$newDate2 = date("d/m/y H:i", strtotime($originalDate2));


$originalDates =  $row_datoscarrito["orp_fechaagregado"];

//$date1 = new DateTime("2015-02-14 15:29:00");
$date1 = new DateTime($originalDates);

$date2 = new DateTime("now");
$diff = $date1->diff($date2);

?>
<a title="Ver Detalle de Mesa" href="<?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
  echo "cocina-ver-productos-barra.php?recordID=".$row_datosmesas["mes_codigo"].""; 
  else 
  echo "seleccionarmesa.php?recordID=".$row_datosmesas["mes_codigo"].""; ?>"><i class="add fa fa-eye fa-2x" aria-hidden="true" <?php


if(  $url=="http://$host/cocina-ver-productos-barra.php?recordID=".$row_datosmesas['mes_codigo']."" || $urlnew=="http://$hostnew/cocina-ver-productos-barra.php?recordID=".$row_datosmesas['mes_codigo']."")
{
  echo "style='color: #fc0;'"; 
}else{
  echo ""; 
}
?>></i></a>
      <p class="logo-text">Mesa: <?php echo $row_datosmesas['mes_numero']; ?></p>
        <p class="logo-text">Camar /Repar: <?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
  echo ObtenerNombreUsuario( $row_datosmesas['usu_codigo']);
  else 
  ?></p>
          <p class="logo-text">Personas: <?php 
  if ($row_datosmesas['mes_estado']==0 || $row_datosmesas['mes_estado']==2)
echo $row_datosmesas['mes_personas']; 
  else 
  ?></p>
      <p class="logo-text">Fecha/Hora Pedido: <?php if (isset($row_datoscarrito['orp_fechaagregado']) ) { echo $newDate; }else {}?></p>
            <p class="logo-text">Fecha/Hora Envío: <?php if (isset($row_datoscarrito['orp_fechadespachado']) ) { echo $newDate2; }else {}?></p>
<p class="logo-text animate__animated animate__flash animate__delay-2s"> <?php 
  if ((($diffe->days * 24 ) * 60 ) + ($diffe->h  * 60 ) + ( $diffe->i )>=$row_datosvariabless['var_retrasapedidos'] && $row_datosvariabless['var_retrasapedidos']>0 && $totalRows_datoscarritoy!=0 ){ 
// 38 minutes to go [number is variable]



    



// echo '<span title="" class="fa fa-clock-o "> </span>Hace ';
//echo ( ($diffe->days * 24 ) * 60 ) + ($diffe->h  * 60 ) + ( $diffe->i ) . ' minutos';

//echo ($diff->invert == 1 ) ? ' passed ' : ' to go ';

echo '<span title="" class="fa fa-clock-o "> </span>Hace ';
echo get_format($diffe);
}
else {}?></p>

    </div>
      
    
  </div>

   <?php if ($row_datoscarritoyx) {
?>
  <div class="contente">
    <div class="blocker" style="display: none;"></div>
    <div class="place-holder" style="display: none;">
      <i class="place-holder-icon fa fa-frown-o fa-2x" aria-hidden="true"></i>
      <p class="place-holder-text">NO ITEMS TO DISPLAY</p>
    </div>
    <ul class="liste">
 <?php if ($row_datoscarrito) {  do { ?>
      <li class="card">
        <table>
          <tbody><tr class="<?php 
  if ($row_datoscarrito['flg']==0 )
  echo "canceled"; 
else 
  if ($row_datoscarrito['flg']==1 )
  echo ""; 
  else 
  echo " "; ?>"><td class="text <?php 
  if ($row_datoscarrito['flg']==0 )
  echo "canceled"; 
else 
  if ($row_datoscarrito['flg']==1 )
  echo ""; 
  else 
  echo " "; ?>"><span class="count ng-binding " style="
    font-weight: bold;
"><?php echo $row_datoscarrito['orp_cantidad']; ?>&nbsp;</span>
     <?php  if ($row_datoscarrito['beb_codigo']!="") { echo  ObtenerNombreBebida($row_datoscarrito['beb_codigo']);} else{  echo ObtenerNombreProducto ($row_datoscarrito['beb_codigo']); }?></span>
<p class="ng-binding " style="
    margin: 0;
    padding-left: 1.25rem;
    margin: -12px 0 0;
    line-height: 1.5rem;
    max-height: 7rem;
    color: #777;
   font-weight: normal;
"><?php   echo $row_datoscarrito['orp_descripcion'];?></p><?php 
mysql_select_db($database_conexion_restaurant, $conexion_restaurant);
$query_datoscarritoadic2l = "SELECT * FROM adiciones WHERE adiciones.orp_codigo='".$row_datoscarrito['orp_codigo']."' and flg_del=1";
$datoscarritoadic2l = mysql_query($query_datoscarritoadic2l, $conexion_restaurant) or die(mysql_error());
$row_datoscarritoadic2l = mysql_fetch_assoc($datoscarritoadic2l);
$totalRows_datoscarritoadic2l = mysql_num_rows($datoscarritoadic2l);

?>

  <?php if ($row_datoscarritoadic2l) {  do { ?>
    <li class="ng-scope " style="display: block;"><div class="item" style="

    padding-left: 1.25rem;
    margin: 2px 0 0;
    line-height: 1.8rem;
    max-height: 7rem;
    color: #777;
    font-weight: normal;
    /* margin: 0 0 6px; */
"><span class="count ng-binding "><?php echo $row_datoscarritoadic2l['adi_cantidad']; ?> </span><span class="ng-binding "><?php echo ObtenerNombreIngrediente($row_datoscarritoadic2l['ing_codigo']); ?></span></div></li>
    <?php } while ($row_datoscarritoadic2l = mysql_fetch_assoc($datoscarritoadic2l));}
    else  echo  "" ?>
   </td>
          <td class="col-icon">
      <ert-icon-button class="icon-delivery-sent button-simple button-stated status-delivery-sent ng-isolate-scope " title="Marcar como Enviado">
     
      <button class="button-icon" <?php 
  if ( $row_datoscarrito['flg']==0) 
  echo "disabled"; 
else 
 
  echo ""; ?> onClick=" window.location.href='cocina-carrito-deletebebidas.php?recordID=<?php echo $row_datoscarrito['orp_codigo']; ?>&mes_codigo=<?php echo $row_datoscarrito["mes_codigo"]; ?>' "><span class="icon"></span></button>
   
</ert-icon-button>
   </td>


        </tr></tbody></table>
      </li>
         <?php } while ($row_datoscarrito = mysql_fetch_assoc($datoscarrito));}
    else  echo  "    <div class='place-holder' style='display:block'>
      <i class='place-holder-icon fa fa-frown-o fa-2x' aria-hidden='true'></i>
      <p class='place-holder-text'>NO HAY PRODUCTOS</p>" ?>
    </ul>
  </div>
    <?php
  }
  else 
 { ?> 
<!--Si los productos fueron enviados. Esto queda vacio -->
  <?php }?>
</div>


<?php }
else{
?> 
<div class="stats-wrapper" style="
    margin: 15px;
"><div class="stats-content"><!-- ngIf: showStats() --><!-- ngIf: !showStats() --><!--<p ng-if="!showStats()" class="ng-scope "><span>En estos momentos no hay mesas ocupadas.</span> <em>Espere que los mozos atiendan.</em></p>--><!-- end ngIf: !showStats() --></div></div>
</div>


        <?php }?>
    <?php } while ($row_datosmesas = mysql_fetch_assoc($datosmesas)); ?>
</div>

   </div> 


