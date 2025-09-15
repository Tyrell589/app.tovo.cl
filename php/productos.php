<?php

if(strlen($_GET['desde'])>0 and strlen($_GET['hasta'])>0){
	$desde = $_GET['desde'];
	$hasta = $_GET['hasta'];
	$usuario = $_GET['usuario'];
$turnos = $_GET['turnos'];

	$verDesde = date('d/m/Y', strtotime($desde));
	$verHasta = date('d/m/Y', strtotime($hasta));



                  // 17:16:18
$hoy = date("d/m/Y");     
$hoydia = date("d-m-Y");    
}else{
	$desde = '1111-01-01';
	$hasta = '9999-12-30';
$inicio = '00:00:00'; 
$fin = '23:59:59';
	$verDesde = '__/__/____';
	$verHasta = '__/__/____';
}
require('../fpdf/fpdf.php');
include('conexion.php');
$moneda = mysql_query("SELECT var_moneda,var_nombre,var_imagen FROM variable");
//CONSULTA
$turno = mysql_query("SELECT * FROM turno WHERE turno.tur_codigo='$turnos'");
if(mysql_num_rows($turno)>0){
while($turnito = mysql_fetch_array($turno)){
//OBTENGO LOS DATOS 
if ( isset($_GET['turnos'] ) ){
 if (isset( $turnito['tur_inicio'])) {  $inicio=$turnito['tur_inicio']; }else {   $inicio='00:01:00';}
  if (isset( $turnito['tur_fin'])) {   $fin=$turnito['tur_fin']; }else {   $fin='23:59:00';}

} else {
$inicio = '00:00:00'; 
$fin = '23:59:59';


}
}
}else{
$inicio = '00:00:00'; 
$fin = '23:59:59';
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);
$pdf->Image('../imagenes/turestobarlogo.png' , 10 ,8, 10 , 10,'png');
$pdf->Cell(18, 10, '', 0);
$pdf->Cell(150, 10, '"'.Obtenernombrevar($moneda['var_nombre']).'"', 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(50, 10, 'Fecha: '.$hoy.'', 0);
$pdf->Ln(15);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(74, 8, '', 0);
$pdf->Cell(100, 8, 'LISTADO DE VENTAS', 0);
$pdf->Ln(7);
$pdf->Cell(60, 8, '', 0);
$pdf->Cell(100, 8, 'Desde: '.$verDesde.' Hasta: '.$verHasta, 0);
$pdf->Ln(7);
$pdf->Cell(74, 8, '', 0);
$pdf->Cell(60, 8,'Camar / Repar: '.((($_GET['usuario'])!=NULL?(''.ObtenerNombreUsuario($usuario).''):('Todos'))), 0);
$pdf->Ln(7);
$pdf->Cell(74, 8, '', 0);
$pdf->Cell(60, 8,'Turno: '.((($_GET['turnos'])!=NULL?(''.ObtenerNombreTurno($turnos).''):('Todos'))), 0);
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(14, 8, 'Id', 0);
$pdf->Cell(25, 8, 'Fecha Creacion', 0);
$pdf->Cell(25, 8, 'Fecha Cierre', 0);
$pdf->Cell(15, 8, 'Estado', 0);
$pdf->Cell(10, 8, 'Mesa', 0);
$pdf->Cell(20, 8, 'Cliente', 0);
$pdf->Cell(20, 8, 'Cam / Rep', 0);
$pdf->Cell(15, 8, 'M. Pago', 0);
$pdf->Cell(18, 8, 'Total', 0);
$pdf->Cell(15, 8, 'Propina', 0);
$pdf->Cell(10, 8, 'Pago Prop.', 0);
$pdf->Ln(8);
$pdf->SetFont('Arial', '', 8);
//CONSULTA
if(($_GET['usuario'])!=NULL){
$productos = mysql_query("SELECT * FROM orden WHERE ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin' and usu_codigo= '$usuario' ORDER BY ord_fecha DESC");
}else{

$productos = mysql_query("SELECT * FROM orden WHERE ord_fecha BETWEEN '$desde' AND '$hasta' and  ord_hora BETWEEN '$inicio' AND '$fin'  ORDER BY ord_fecha DESC");
}

$item = 0;
$totaluni = 0;
$totaldis = 0;
while($productos2 = mysql_fetch_array($productos)){
	$item = $item+1;

	$pdf->Cell(14, 8,$productos2['ord_codigo'], 0);
	$pdf->Cell(25, 8,date('d/m/Y H:m', strtotime($productos2['ord_fecha'])), 0);

	$pdf->Cell(25, 8,''.((isset($productos2['ord_fechacierre'])?(''.date('d/m/Y H:m', strtotime($productos2['ord_fechacierre'])).''):('-'))), 0);
	$pdf->Cell(15, 8, ''.(($productos2['ord_estado']==0 )?('En Curso'):(($productos2['ord_estado']==2)?('Pagando'):(($productos2['ord_estado']==1 and $productos2['flg_del']==0)?('Eliminada'):(($productos2['ord_estado']==1)?('Cerrada'):(''))))), 0);
	$pdf->Cell(10, 8, ''.ObtenerNumeritoMesa($productos2['mes_codigo']), 0);
	$pdf->Cell(20, 8, ''.((isset($productos2['cli_codigo'])?(''.substr(utf8_decode(ObtenerNombresClient($productos2['cli_codigo'])), 0, 12).''):('-'))), 0);
	$pdf->Cell(20, 8, ''.substr(ObtenerNombreUsuario($productos2['usu_codigo']), 0, 8), 0);
		$pdf->Cell(15, 8, ''.(($productos2['ord_tipopago']!=NULL && $productos2['ord_tipopago2']==NULL && $productos2['ord_tipopago3']==NULL  && $productos2['ord_tipopago4']==NULL && $productos2['ord_tipopago5']==NULL && $productos2['ord_tipopago6']==NULL && $productos2['ord_tipopago7']==NULL && $productos2['ord_tipopago8']==NULL && $productos2['ord_tipopago9']==NULL && $productos2['ord_tipopago10']==NULL && $productos2['ord_tipopago11']==NULL && $productos2['ord_tipopago12']==NULL && $productos2['ord_tipopago13']==NULL && $productos2['ord_tipopago14']==NULL && $productos2['ord_tipopago15']==NULL  || $productos2['ord_tipopago']==$productos2['ord_tipopago2'])?((isset($productos2['ord_tipopago'])?(''.substr(utf8_decode(Obtenercodigompago($productos2['ord_tipopago'])), 0, 9).''):('-'))):(($productos2['ord_tipopago']!=NULL || $productos2['ord_tipopago2']!=NULL || $productos2['ord_tipopago3']!=NULL  || $productos2['ord_tipopago4']!=NULL || $productos2['ord_tipopago5']!=NULL || $productos2['ord_tipopago6']!=NULL || $productos2['ord_tipopago7']!=NULL || $productos2['ord_tipopago8']!=NULL || $productos2['ord_tipopago9']!=NULL || $productos2['ord_tipopago10']!=NULL || $productos2['ord_tipopago11']!=NULL || $productos2['ord_tipopago12']!=NULL || $productos2['ord_tipopago13']!=NULL || $productos2['ord_tipopago14']!=NULL|| $productos2['ord_tipopago15']!=NULL)?((isset($productos2['ord_tipopago'])?(''.utf8_decode('2 ó más...').''):('-'))):('Otro'))), 0);
	$pdf->Cell(18, 8, ''.Obtenermonedas($moneda['var_moneda']).''.number_format($productos2['ord_total'], 2, ',', '.'), 0);
		$pdf->Cell(15, 8, ((isset($productos2['ord_tipopagoprop'])?(''.Obtenermonedas($moneda['var_moneda']).''.number_format($productos2['ord_propina'], 2, ',', '.')):('-'))), 0);
				$pdf->Cell(10, 8, ''.(($productos2['ord_tipopagoprop']=='' )?('-'):(($productos2['ord_tipopagoprop']!=NULL)?(''.substr(utf8_decode(Obtenercodigompago($productos2['ord_tipopagoprop'])), 0, 9).''):(($productos2['ord_tipopagoprop']!=NULL)?(''.substr(utf8_decode(Obtenercodigompago($productos2['ord_tipopagoprop'])), 0, 9).''):('Otro')))), 0);
	$pdf->Ln(8);
}
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(150,8,'',0);
$pdf->Cell(50,20,'Total de Ventas '.$item,0);

$pdf->Output('reporte-'.$hoydia.'.pdf','D');
?>
