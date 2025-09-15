<?php
include('conexion.php');

$cod = $_POST['codigo'];
$codigo = $cod;
//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT * FROM iconos WHERE  ico_estado=1 and ico_codigo = '$codigo'");


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX
//echo $dato;

if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){
		echo '<span class="product-icon product-color-0" id="columnaicon">
                        '.$registro2['ico_text'].'
                     </span>';

                        


	}
}else{
	echo '';
}

?>
