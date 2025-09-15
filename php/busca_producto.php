<?php
include('conexion.php');

$dato = $_POST['dato'];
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

$registro = mysql_query("SELECT * FROM orden WHERE usu_codigo LIKE '$dato' and ord_fecha BETWEEN '$desde' AND '$hasta' ORDER BY ord_fecha DESC limit 150");
$moneda = mysql_query("SELECT var_moneda FROM variable");
//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX

echo '<table class="data stated"><thead><tr><th>Hora Inicio</th>
      <th>Hora Cierre</th>
      <th>Estado</th>
      <th>Mesa</th>
      <th>Camar / Repar</th>
      <th>Cliente</th>
      <th class="col-numeric">Total</th><th class="col-icon"></th></tr></thead>
      <tbody><!-- ngRepeat: sale in sales | object2Array | orderBy:"createdAt":true --> 
            </tr>';
if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){

$originalDateusu = $registro2['ord_fecha'];
$originalDateusu2 = $registro2['ord_fechacierre'];
$newDatevusu = date("d/m/Y H:i:s", strtotime($originalDateusu));
$newDatevusu2 = date("d/m/Y H:i:s", strtotime($originalDateusu2));


		$encurso = (($registro2['ord_estado']==1 && $registro2['flg_del']==0)?('status-canceled  canceled'):(($registro2['ord_estado']==2)?('status-payment_process'):(($registro2['ord_estado']==1 && $registro2['flg_del']==0)?('status-canceled canceled'):(($registro2['ord_estado']==1)?('status-closed'):(($registro2['ord_estado']==0)?('status-in_course'):(''))))));
		echo '<tr onclick="location.href=\'ventas.php?recordID='.$registro2['ord_codigo'].'\'" class="'.$encurso.' ">
		<th >
  <ert-datetime date="sale.createdAt" class="ng-binding  ng-isolate-scope ">
  '.$newDatevusu.'</ert-datetime></th>
				
				<td><ert-datetime date="sale.closedAt" class="ng-binding  ng-isolate-scope ">'.((isset($registro2['ord_fechacierre'])?(''.$newDatevusu2.''):(''))).'</ert-datetime></td>
				      <td class="ng-binding "><span class="status-label ng-binding ">'.(($registro2['ord_estado']==0 )?('En Curso'):(($registro2['ord_estado']==2)?('Pagando'):(($registro2['ord_estado']==1 and $registro2['flg_del']==0)?('Eliminada'):(($registro2['ord_estado']==1)?('cerrada'):(''))))).'</span></td>
			<td class="ng-binding ">'.ObtenerNumeritoMesa($registro2['mes_codigo']).'</td>
				<td class="ng-binding ">'.ObtenerNombreUsuario($registro2['usu_codigo']).'</td>
				<td>'.((isset($registro2['cli_codigo'])?(''.ObtenerNombresClient($registro2['cli_codigo']).''):(''))).'</td>
				<td class="col-numeric"><strong class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2['ord_total'], 2, ',', '.').'</strong></td>
        <td class="col-icon"></td>
		
				</tr>';
	}
}else{
	echo '<tr>
				<td colspan="6">No se encontraron resultados</td> <td class="col-icon"></td> <td class="col-icon"></td>
			</tr>';
}
echo '</table> <center>
        <ul class="pagination" id="pagination"></ul>
    </center>';
?>