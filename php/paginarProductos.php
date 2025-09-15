<?php
  include('conexion.php');
  $paginaActual = $_POST['partida'];

    $nroProductos = mysql_num_rows(mysql_query("SELECT * FROM orden"));
    $nroLotes = 4;
    $nroPaginas = ceil($nroProductos/$nroLotes);
    $lista = '';
    $tabla = '';

    if($paginaActual > 1){
        $lista = $lista.'<li><a href="javascript:pagination('.($paginaActual-1).');">Anterior</a></li>';
    }
    for($i=1; $i<=$nroPaginas; $i++){
        if($i == $paginaActual){
            $lista = $lista.'<li class="active"><a href="javascript:pagination('.$i.');">'.$i.'</a></li>';
        }else{
            $lista = $lista.'<li><a href="javascript:pagination('.$i.');">'.$i.'</a></li>';
        }
    }
    if($paginaActual < $nroPaginas){
        $lista = $lista.'<li><a href="javascript:pagination('.($paginaActual+1).');">Siguiente</a></li>';
    }
  
    if($paginaActual <= 1){
      $limit = 0;
    }else{
      $limit = $nroLotes*($paginaActual-1);
    }

    $registro = mysql_query("SELECT * FROM orden LIMIT $limit, $nroLotes ");


    $tabla = $tabla.'<table class="data stated"><thead><tr><th>Hora Inicio</th>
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



    $array = array(0 => $tabla,
             1 => $lista);

    echo json_encode($array);
?>