<?php
include('conexion.php');
if(strlen($_POST['desde'])>0 and strlen($_POST['hasta'])>0){
$dato = $_POST['dato'];
$datos = $_POST['datos'];
$desde = $_POST['desde'];
$hasta = $_POST['hasta'];
  $turnos = $_POST['turnos'];
  $newDate = date("d/m/Y", strtotime($desde));    
$newDate2 = date("d/m/Y", strtotime($hasta));
$inicio = '00:00:00'; 
$fin = '23:59:59';
}else{
  $desde = '1111-01-01';
  $hasta = '9999-12-30';
$inicio = '00:00:00'; 
$fin = '23:59:59';
  $verDesde = '__/__/____';
  $verHasta = '__/__/____';
  $newDate = date("d/m/Y", strtotime($desde));    
$newDate2 = date("d/m/Y", strtotime($hasta));
}
//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
    $desde = $hasta;
}

if(isset($hasta)==false){
    $hasta = $desde;
}
//CONSULTA
$turno = mysql_query("SELECT * FROM turno WHERE turno.tur_codigo='$turnos'");
if(mysql_num_rows($turno)>0){
while($turnito = mysql_fetch_array($turno)){
//OBTENGO LOS DATOS 
if ( isset($_POST['turnos'] ) ){
 if (isset( $turnito['tur_inicio'])) {  $inicio=$turnito['tur_inicio']; }else {   $inicio='00:01:00';}
  if (isset( $turnito['tur_fin'])) {   $fin=$turnito['tur_fin']; }else {   $fin='23:59:00';}

} else {
$inicio = '00:00:00'; 
$fin = '23:59:59';


}

}
}else{
$inicio = '00:00:00'; 
$fin = '23:59:59';
}
//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT DISTINCT   ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo INNER JOIN plato ON ordenproducto.pla_codigo=plato.pla_codigo INNER JOIN categoriaplato ON plato.cat_codigo=categoriaplato.cat_codigo  where   ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin'  and plato.pla_nombre LIKE '%$dato%'  and '$dato'!=''  and categoriaplato.cat_nombre LIKE '%$datos%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and plato.pla_nombre LIKE '%$dato%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 and categoriaplato.cat_nombre LIKE '%$datos%'     GROUP BY plato.pla_nombre,  plato.cat_codigo
union
SELECT DISTINCT  ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo  INNER JOIN bebida ON ordenproducto.beb_codigo=bebida.beb_codigo INNER JOIN categoriabebida  ON bebida.cbe_codigo=categoriabebida.cbe_codigo  where   ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin'  and bebida.beb_nombre LIKE '%$dato%'  and '$dato'!='' and categoriabebida.cbe_nombre LIKE '%$datos%' and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and bebida.beb_nombre LIKE '%$dato%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 and categoriabebida.cbe_nombre LIKE '%$datos%'  GROUP BY bebida.beb_nombre, bebida.cbe_codigo ORDER BY suma DESC");
$num_rows = mysql_num_rows($registro);

$moneda = mysql_query("SELECT var_moneda FROM variable");
//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX

echo '<div class="stats-wrapper" style="
    background: #fff;
    border: 1px solid #ddd;
    margin-bottom: 18px;
    font-size: 1.1rem;
    border-radius: 5px;  "><div class="stats-nav" style="
    border-bottom: none!important;
"><ert-stats-products-summary date-filter="dateFilter" options="options.stats" time-filter="timeFilter" class="ng-isolate-scope "><h3>PRODUCTOS</h3><p class="ng-binding ">'.$num_rows.' productos más vendidos entre el  '.$newDate.' y el '.$newDate2.'.</p></ert-stats-products-summary></div>

  <ert-stats-products-options class="ng-isolate-scope "></ert-stats-products-options></div>

  <div class="data-wrapper"><ert-stats-products-table ng-if="showStats()"  stats-values="statsValuesByGroup()" class="ng-scope  ng-isolate-scope "><table class="data"><thead>
<tr>
  <th class="col-stats-index"></th>
  <th style="
    padding-left: 0;
">Cód.</th>
 <th>Producto</th>
  <th class="col-highlight ng-binding  ng-isolate-scope  " ert-can="view_products_cost">Ventas</th>
  <th class="col-numeric ng-isolate-scope  " ert-can="view_products_cost">Precio</th>

  </tr></thead><tbody>';
     
if(mysql_num_rows($registro)>0){
    while($registro2 = mysql_fetch_array($registro)){
echo '<tr class="no-clickable ng-scope status-notification-stock" ng-class="{ inactive: !product(productId).active }" ng-repeat="(productId, value) in valuesByProduct()">
      <th class="col-icon"><span class="notification-icon icon"></span></th>

 <th class="ng-binding ">'.$registro2['beb_codigo'].''.$registro2['pla_codigo'].'</th>

<td><p class="ng-binding ">
'.((($registro2['pla_codigo']!="" && $registro2['beb_codigo']=="")?(''.ObtenerNombreProducto($registro2['pla_codigo']).''):(''))).'
'.((($registro2['beb_codigo']!="" && $registro2['pla_codigo']=="")?(''.ObtenerNombreBebida($registro2['beb_codigo']).''):(''))).'</p></td>

        


      
      <td class="col-highlight"><strong class="ng-binding " >'.((($registro2['pla_codigo']!="" && $registro2['beb_codigo']=="")?(''.$registro2['suma'].''):(''))).'
'.((($registro2['beb_codigo']!="" && $registro2['pla_codigo']=="")?(''.$registro2['suma'].''):(''))).'
    </strong></td>


 <td class="col-numeric"><strong class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).''.number_format(($registro2['pla_codigo']!='' && $registro2['beb_codigo']=='' )?(''.Obtenerprecioplato($registro2['pla_codigo']).''):((''.Obtenerpreciobebida($registro2['beb_codigo'])).''), 2, ',', '.').'</strong></td>';
       
    }
     echo         '</tr></tbody></table>';
}else{
    echo '<tr>
                <td colspan="6">No se encontraron resultados</td>
            </tr>';
}

?>