<?php
$fecha1=$_POST['fecha1'];
$fecha2=$_POST['fecha2'];
$cod_cocina=$_POST['cod_cocina'];
if (PHP_SAPI == 'cli')
	die('Este ejemplo sólo se puede ejecutar desde un navegador Web');
	
	/** Incluye PHPExcel */
require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
// Crear nuevo objeto PHPExcel
$objPHPExcel = new PHPExcel();


// Propiedades del documento
$objPHPExcel->getProperties()->setCreator("Tovo")
							 ->setLastModifiedBy("tOVO")
							 ->setTitle("Office 2010 XLSX Documento de prueba")
							 ->setSubject("Office 2010 XLSX Documento de prueba")
							 ->setDescription("Documento de prueba para Office 2010 XLSX, generado usando clases de PHP.")
							 ->setKeywords("office 2010 openxml php")
							 ->setCategory("Archivo con resultado de prueba");
							 
							 
							 // Combino las celdas desde A1 hasta E1
$objPHPExcel->setActiveSheetIndex(0)->mergeCells('A1:E1');

$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'REPORTE DE COCINA')
            ->setCellValue('A2', 'NOMBRE COCINA')
            ->setCellValue('B2', 'CODIGO ORDEN')
            ->setCellValue('C2', 'FECHA ORDEN')
			->setCellValue('D2', 'NOMBRE PLATO')
			->setCellValue('E2', 'PRECIO PLATO')
			->setCellValue('F2', 'CANTIDAD DE PLATOS')
			->setCellValue('G2', 'TOTAL CONSUMO')
			->setCellValue('H2', 'TIPO PAGO 1')
			->setCellValue('I2', 'MONTO PAGO 1')
			->setCellValue('J2', 'TIPO PAGO 2')
			->setCellValue('K2', 'MONTO PAGO 2')
			->setCellValue('L2', 'TIPO PAGO 3')
			->setCellValue('M2', 'MONTO PAGO 3')
			->setCellValue('N2', 'TIPO PAGO 4')
			->setCellValue('O2', 'MONTO PAGO 4')
			->setCellValue('P2', 'TIPO PAGO 5')
			->setCellValue('Q2', 'MONTO PAGO 5');
			
// Fuente de la primera fila en negrita
$boldArray = array('font' => array('bold' => true,),'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER));

$objPHPExcel->getActiveSheet()->getStyle('A1:E2')->applyFromArray($boldArray);


//Ancho de las columnas
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(8);	
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);	
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);	
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(20);	
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth(15);
$objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth(15);



/*Extraer datos de MYSQL*/
	# conectare la base de datos
    $con=@mysqli_connect('localhost', 'tovocl_appu', '22018924', 'tovocl_app');
    if(!$con){
        die("imposible conectarse: ".mysqli_error($con));
    }
    if (@mysqli_connect_errno()) {
        die("Connect failed: ".mysqli_connect_errno()." : ". mysqli_connect_error());
    }
	$sql="select 
		c.coc_nombre as nombre_cocina,
	o.ord_codigo as codigo_orden,
	o.ord_fecha as fecha_orden,
	p.pla_nombre as nombre_plato,
	p.pla_precio as precio_plato,
	op.orp_cantidad as cantidad_platos,
	op.orp_precio as total_consumo,
	o.ord_tipopago as tipo_pago1,
	o.ord_totalpago1 as monto_pago1,
	o.ord_tipopago2 as tipo_pago2,
	o.ord_totalpago2 as monto_pago2,
	o.ord_tipopago3 as tipo_pago3,
	o.ord_totalpago3 as monto_pago3,
	o.ord_tipopago4 as tipo_pago4,
	o.ord_totalpago4 as monto_pago4,
	o.ord_tipopago5 as tipo_pago5,	
	o.ord_totalpago5 as monto_pago5

	from orden o 
	INNER JOIN ordenproducto op on o.ord_codigo = op.ord_codigo 
	INNER JOIN plato p on op.pla_codigo = p.pla_codigo
	INNER JOIN cocinas c on p.coc_codigo = c.coc_codigo
    
    where
	Date(o.ord_fecha) BETWEEN '$fecha1' and '$fecha2'	
    and c.coc_codigo='$cod_cocina'
    and o.ord_total <> 0
	and op.orp_eliminadoporusuario=0";
	$query=mysqli_query($con,$sql);
	$cel=3;//Numero de fila donde empezara a crear  el reporte
	while ($row=mysqli_fetch_array($query)){
		$nombre_cocina=$row['nombre_cocina'];
		$codigo_orden=$row['codigo_orden'];
		$fecha_orden=$row['fecha_orden'];
		$nombre_plato=$row['nombre_plato'];
		$precio_plato=$row['precio_plato'];
		$cantidad_platos=$row['cantidad_platos'];
		$total_consumo=$row['total_consumo'];
		$tipo_pago1=$row['tipo_pago1'];
		$monto_pago1=$row['monto_pago1'];
		$tipo_pago2=$row['tipo_pago2'];
		$monto_pago2=$row['monto_pago2'];
		$tipo_pago3=$row['tipo_pago3'];
		$monto_pago3=$row['monto_pago3'];
		$tipo_pago4=$row['tipo_pago4'];
		$monto_pago4=$row['monto_pago4'];
		$tipo_pago5=$row['tipo_pago5'];
		$monto_pago5=$row['monto_pago5'];

			$a="A".$cel;
			$b="B".$cel;
			$c="C".$cel;
			$d="D".$cel;
			$e="E".$cel;
			$f="F".$cel;
			$g="G".$cel;
			$h="H".$cel;
			$i="I".$cel;
			$j="J".$cel;
			$k="K".$cel;
			$l="L".$cel;
			$m="M".$cel;
			$n="N".$cel;
			$o="O".$cel;
			$p="P".$cel;
			// Agregar datos
			$objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue($a, $nombre_cocina)
            ->setCellValue($b, $codigo_orden)
            ->setCellValue($c, $fecha_orden)
            ->setCellValue($d, $nombre_plato)
			->setCellValue($e, $precio_plato)
			->setCellValue($f, $cantidad_platos)
            ->setCellValue($g, $total_consumo)
            ->setCellValue($h, $tipo_pago1)
            ->setCellValue($i, $monto_pago1)
			->setCellValue($j, $tipo_pago2)
			->setCellValue($k, $monto_pago2)
            ->setCellValue($l, $tipo_pago3)
            ->setCellValue($m, $monto_pago3)
            ->setCellValue($n, $tipo_pago4)
			->setCellValue($o, $monto_pago4)
			->setCellValue($p, $tipo_pago5)
			->setCellValue($o, $monto_pago5);
			
	$cel+=1;
	}

/*Fin extracion de datos MYSQL*/


$rango="A2:$e";
$styleArray = array('font' => array( 'name' => 'Arial','size' => 10),
'borders'=>array('allborders'=>array('style'=> PHPExcel_Style_Border::BORDER_THIN,'color'=>array('argb' => 'FFF')))
);
$objPHPExcel->getActiveSheet()->getStyle($rango)->applyFromArray($styleArray);

// Cambiar el nombre de hoja de cálculo
$objPHPExcel->getActiveSheet()->setTitle('Reporte Cocina');


// Establecer índice de hoja activa a la primera hoja , por lo que Excel abre esto como la primera hoja
$objPHPExcel->setActiveSheetIndex(0);

// Redirigir la salida al navegador web de un cliente ( Excel5 )
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="reporteCocina.xls"');
header('Cache-Control: max-age=0');
// Si usted está sirviendo a IE 9 , a continuación, puede ser necesaria la siguiente
header('Cache-Control: max-age=1');

// Si usted está sirviendo a IE a través de SSL , a continuación, puede ser necesaria la siguiente
header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
	
?>