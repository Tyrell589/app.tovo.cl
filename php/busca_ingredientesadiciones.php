<?php
include('conexion.php');

$dato = $_POST['dato'];
$codigo = $_POST['codigo'];
//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT * FROM ingrediente WHERE  ing_estado!=0 and ing_adicion=1 and ing_nombre LIKE '%$dato%' and '$dato'!='' ORDER BY ing_nombre ASC LIMIT 5");


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX
//echo $dato;


if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){
		echo '<input type="hidden" name="orp_codigoadic" id="orp_codigoadic'.$registro2['ing_codigo'].'" class="form-control" value="'.$codigo.'" /><input type="hidden" name="quantityadic" id="quantityadic'.$registro2['ing_codigo'].'" class="form-control" value="1" /><input type="hidden" name="hidden_nameadic" id="nameadic'.$registro2['ing_codigo'].'" value="'.$registro2['ing_nombre'].'" /><input type="hidden" name="hidden_costoadic" id="costoadic'.$registro2['ing_codigo'].'" value="'.((( $registro2['ing_mostrarcosto']==1  && isset($registro2['ing_costo']) && $registro2['ing_costo']!=NULL)?(''.number_format($registro2['ing_costo'], 2, ',', '').''):(''))).'" /><li  name="add_to_cartadic" id="'.$registro2['ing_codigo'].'"  class="ng-scope  add_to_cartadic"><span class="ng-binding " >'.$registro2['ing_nombre'].'</span></li>';
	}
}else{
	echo '';
}


