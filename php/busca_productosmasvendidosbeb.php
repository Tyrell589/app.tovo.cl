<?php
include('conexion.php');

$dato = $_POST['dato'];

//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT * FROM bebida WHERE  beb_estado!=0 and beb_nombre LIKE '%$dato%' ORDER BY beb_nombre ASC LIMIT 4");


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX
//echo $dato;


if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){
		echo '<li  onClick="verDetalle7(/'.$registro2['beb_codigo'].'/)"  class="ng-scope  active"><span class="ng-binding " >'.$registro2['beb_nombre'].'</span></li>';
	}
}else{
	echo '';
}

?>