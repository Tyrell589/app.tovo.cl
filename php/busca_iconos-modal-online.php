<?php
include('conexion.php');

$cod = $_POST['codigo'];
$codigo = $cod;
//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT * FROM iconosonline WHERE  imo_estado=1 and imo_codigo = '$codigo'");


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX
//echo $dato;

if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){
		echo '
                        '.$registro2['imo_text'].'
                     ';

                        


	}
}else{
	echo '';
}

?>
