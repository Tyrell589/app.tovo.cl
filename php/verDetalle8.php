<?php
include('conexion.php');

$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$desde = $_POST['desde'];
$hasta = $_POST['hasta'];

//COMPROBAMOS QUE LAS FECHAS EXISTAN
if(isset($desde)==false){
    $desde = $hasta;
}

if(isset($hasta)==false){
    $hasta = $desde;
}
//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT DISTINCT ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo where orden.flg_del=1  and ordenproducto.orp_fechaagregado  like '%$desde%'  and ordenproducto.beb_codigo= '$codigo'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta'  and ordenproducto.beb_codigo= '$codigo' and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 GROUP BY ordenproducto.beb_codigo ORDER BY suma DESC LIMIT 1");
$moneda = mysql_query("SELECT var_moneda FROM variable");
//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX

echo '<table class="data"><thead>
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


 <td class="col-numeric"><strong class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2['orp_precio'], 2, ',', '.').'</strong></td>
      

                </tr></tbody></table>';
    }
}else{
    echo '<tr>
                <td colspan="6">No se encontraron resultados</td>
            </tr>';
}

?>