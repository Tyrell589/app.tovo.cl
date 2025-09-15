<?php include_once('../Connections/conexion.php'); 
include('../Classes/PHPExcel.php');

include('../php/conexion.php');

$objPHPExcel	=	new	PHPExcel();
$result			=	$con->query("SELECT * FROM plato") or die(mysql_error());

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->setTitle("Productos");

$objPHPExcel->getActiveSheet()->getStyle("A1:K1")->getFont()->setBold()->setSize(12);
$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFont()->setName('Arial');
$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'ID 
	(Uso Interno - No modificable)');
$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'CATEGORIA *');
$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'NOMBRE *');
$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'DESCRIPCIÓN');
$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PRECIO *');
$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'COSTO');
$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'ACTIVO
	(SI / NO)');
$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'MENÚ ONLINE
	(SI / NO)');
$objPHPExcel->getActiveSheet()->SetCellValue('I1', 'FAVORITO
	(SI / NO)');
$objPHPExcel->getActiveSheet()->SetCellValue('J1', 'CONTROL STOCK
	(SI / NO)');
$objPHPExcel->getActiveSheet()->SetCellValue('K1', 'PERMITIR VENDER SOLO
	(SI / NO)');



$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFill()->getStartColor()->setARGB('C9C9C9');
$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
// Set alignments
$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getAlignment()->setWrapText(true);
$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
// $objPHPExcel->getActiveSheet()->getStyle('A1:K1')->getBorders()->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_DASHDOT);


// Set column widths
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth(30);
// $objPHPExcel->getActiveSheet()->getColumnDimension('A1:K1')->setWidth(30);
//$objPHPExcel->getDefaultStyle()->getFont()->setName('Arial')->setSize(15);





$rowCount	=	2;
while($row	=	$result->fetch_assoc()){
	$objPHPExcel->getActiveSheet()->getStyle("A:K")->getFont()->setBold()->setSize(10);
	$objPHPExcel->getActiveSheet()->getStyle('A:K')->getFont()->setName('Arial');
	$objPHPExcel->getActiveSheet()->SetCellValue('A'.$rowCount, $row['pla_codigo'],'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('B'.$rowCount, utf8_encode(ObtenerNombreCatPlato($row['cat_codigo'])),'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('C'.$rowCount, utf8_encode($row['pla_nombre']),'');
	$objPHPExcel->getActiveSheet()->SetCellValue('D'.$rowCount, $row['pla_descripcion'],'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('E'.$rowCount, $row['pla_precio'],'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('F'.$rowCount, $row['pla_costo'],'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('G'.$rowCount, (($row['pla_estado']==1)?('Si'):('No')),'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('H'.$rowCount, (($row['pla_menu']==1)?('Si'):('No')),'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('I'.$rowCount, (($row['pla_favorito']==1)?('Si'):('No')),'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('J'.$rowCount, (($row['pla_control']==1)?('Si'):('No')),'UTF-8');
	$objPHPExcel->getActiveSheet()->SetCellValue('K'.$rowCount, (($row['pla_vender']==1)?('Si'):('No')),'UTF-8');
	$rowCount++;
}


$objWriter	=	new PHPExcel_Writer_Excel2007($objPHPExcel);


    $i=0;
    while ($i < 1) {
 //$objPHPExcel->setActiveSheetIndex(1);
      // Add new sheet
$objWorkSheet=$objPHPExcel->createSheet(1);
// Combino las celdas desde A1 hasta E1
$objPHPExcel->setActiveSheetIndex(1);
//$objPHPExcel->getActiveSheet()->mergeCells('A1:A29');
 $objPHPExcel->getActiveSheet()->setTitle('Instrucciones');
$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(150);
	$objPHPExcel->getActiveSheet()->getStyle("A1")->getFont()->setBold(true)->setSize(14);
		$objPHPExcel->getActiveSheet()->getStyle("A2")->getFont()->setBold(true)->setSize(13);
			$objPHPExcel->getActiveSheet()->getStyle("A4")->getFont()->setBold(true)->setSize(13);
					$objPHPExcel->getActiveSheet()->getStyle("A6")->getFont()->setBold(true)->setSize(13);
	//$objPHPExcel->getActiveSheet()->getStyle('A')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
	$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

	$objPHPExcel->getActiveSheet()->getStyle('A1:A29')->getFont()->setName('Arial');
	$objPHPExcel->getActiveSheet()->getStyle('A1:A29')->getAlignment()->setWrapText(true);
$objPHPExcel->getActiveSheet()->getStyle('A2:A29')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_JUSTIFY);
$objPHPExcel->getActiveSheet()->getStyle('A1:A29')->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_TOP);
      //Write cells
      $objWorkSheet->setCellValue('A1', 'Archivo para importar Productos y categorias','UTF-8');
 $objWorkSheet->setCellValue('A2', 'Para crear nuevos productos o categorias:','UTF-8');
$objWorkSheet->setCellValue('A3', '
- Agregue las filas nuevas al final de todo en la hoja de productos o categorias, según corresponda.
- El campo “ID (uso interno - Solo es de referencia)” debe permanecer o dejarlo en blanco.
- No agregue nombres de productos o categorias que ya existan (De lo cobtrario se reemplazará el último).
- Los campos "Activo", "Favorito" y "Controlar Stock" admiten solo los valores: Si, No (de lo contrario se tomara el valor "No" por defecto).
- El campo "Activo" indica que el producto estará habilitado para ser usado. Si se coloca "No", el producto quedará oculto.
- El campo "Favorito" indica que el producto estará presente en la botonera de adición rápida.
- El campo "Precio" indica el valor del producto si deja vacio por defecto sera 0.
- El campo "Costo" determina un costo fijo al producto. Dejar en blanco si se desea calcular automáticamente en base a su composición.','UTF-8');
$objWorkSheet->setCellValue('A4', 'Para modificar productos o categorias ya existentes:','UTF-8');
$objWorkSheet->setCellValue('A5', '
- Modifique los datos en la fila correspondiente de la hoja de los productos o categorias según corresponda.
- No modifique ni borre el campo "ID (Uso interno)". Este campo ya estará presente y debe permanecer intacto.
- No intercambie filas ni repita nombres.','UTF-8');
$objWorkSheet->setCellValue('A6', 'Consideraciones generales:','UTF-8');
$objWorkSheet->setCellValue('A7', '
- No agregue ni quite hojas al archivo. Las hojas de Instrucciones, Productos deben estar presentes.
- Este archivo no permite el borrado de productos o categorias. El mismo debe hacerse manualmente a través del sistema.
- Los campos marcados con * son obligatorios.
- Si desea modificar y además agregar nuevos productos o categorias, recomendamos hacerlo en dos pasos:
  1. Subir el archivo con los nuevos productos o categorias.
  2. Descargar el archivo nuevamente y luego volver a subirlo con los datos modificados.
','UTF-8');
      $i++;

    }
      $objPHPExcel->setActiveSheetIndex(0);

header('Content-Type: application/vnd.ms-excel'); //mime type
header('Content-Disposition: attachment;filename="importar-productos-platos.xlsx"'); //tell browser what's the file name
header('Cache-Control: max-age=0'); //no cache
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');  
$objWriter->save('php://output');
?>