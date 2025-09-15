<?php
include('conexion.php');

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

$registro = mysql_query("SELECT * FROM orden WHERE ord_fecha BETWEEN '$desde' AND '$hasta' ORDER BY ord_fecha DESC limit 150");
$registro3 = mysql_query("SELECT * FROM orden WHERE cli_codigo=".$registro['cli_codigo']."");

//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX

echo ' <table class="data stated"><thead><tr><th>Hora Inicio</th>
      <th>Hora Cierre</th>
      <th>Estado</th>
      <th>Mesa</th>
      <th>Mozo</th>
      <th>Cliente</th>
      <th class="col-numeric">Total</th><th class="col-icon"></th></tr></thead>
      <tbody><!-- ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true --> 
            </tr>';
if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){
		echo '<tr onclick="location.href=\'ventas.php?recordID='.$registro2['ord_codigo'].'\'" >
		<th>
  <ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope ">
  '.$registro2['ord_fecha'].'</ert-datetime></th>
				
				<td><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope ">'.$registro2['ord_fechacierre'].'</ert-datetime></td>
				      <td class="ng-binding ">estado</td>
			<td class="ng-binding ">'.$registro2['mes_codigo'].'</td>
				<td class="ng-binding ">'.ObtenerNombreUsuario($registro2['usu_codigo']).'</td>
				<td>'.$registro2['cli_codigo'].'</td>
				<td class="col-numeric"><strong class="ng-binding ">S/. '.number_format($registro2['ord_total'], 2, ',', '.').'</strong></td>
        <td class="col-icon"></td>
		
				</tr>';
	}
}else{
	echo '<tr>
				<td colspan="6">No se encontraron resultados</td>
			</tr>';
}
echo '</table>';
?>