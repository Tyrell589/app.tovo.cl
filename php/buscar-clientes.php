<?php
if (isset($_GET['term'])){
	# conectare la base de datos
include ("../Connections/conexion.php");
	
$return_arr = array();
/* Si la conexión a la base de datos , ejecuta instrucción SQL. */
if ($con)
{
	$fetch = mysqli_query($con,"SELECT * FROM cliente where flg_del=1 and cli_estado=1 and cli_telefono like '%" . mysqli_real_escape_string($con,($_GET['term'])) . "%' LIMIT 0 ,10"); 
	
	/* Recuperar y almacenar en conjunto los resultados de la consulta.*/
	while ($row = mysqli_fetch_array($fetch)) {
		$id_cliente=$row['cli_codigo'];
		$nombre_cliente=$row['cli_nombre'];
		$id_muestracampito=$row['cli_telefono'];
		$row_array['value'] = $row['cli_nombre'];
		$row_array['value'] = $row['cli_direccion'];
		$row_array['value'] = $row['cli_numero'];
		$row_array['value'] = $row['cli_piso'];
		$row_array['value'] = $row['cli_barrio'];
		$row_array['value'] = $row['cli_nombre'] .' - '. $row_array['value'] = $row['cli_telefono'];
		$row_array['cli_codigo']=$row['cli_codigo'];
		$row_array['codigo']=$row['cli_telefono'];
		$row_array['cli_nombre']=$row['cli_nombre'];
		$row_array['cli_direccion']=$row['cli_direccion'];
		$row_array['cli_numero']=$row['cli_numero'];
		$row_array['cli_piso']=$row['cli_piso'];
		$row_array['cli_barrio']=$row['cli_barrio'];
	$row_array['muestracampito']=$row['cli_telefono'];
		array_push($return_arr,$row_array);

    }
}

/* Cierra la conexión. */
mysqli_close($con);

/* Codifica el resultado del array en JSON. */
echo json_encode($return_arr);

}
?>