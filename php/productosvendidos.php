<?php

if(strlen($_GET['desde'])>0 and strlen($_GET['hasta'])>0){
	$desde = $_GET['desde'];
	$hasta = $_GET['hasta'];
	$turnos = $_GET['turnos'];
	$producto = $_GET['producto'];
	$categorias = $_GET['categorias'];
	//$productos = $_GET['productos'];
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
 if (isset( $turnito['tur_inicio'])) {  $inicio=$turnito['tur_inicio']; }else {   $inicio='00:00:00';}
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
$pdf->Cell(50, 10, 'Hoy: '.date('d/m/Y').'', 0);
$pdf->Ln(15);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(50, 8, '', 0);
$pdf->Cell(50, 8, utf8_decode('LISTADO DE PRODUCTOS MÁS VENDIDOS'), 0);
$pdf->Ln(10);
$pdf->Cell(60, 8, '', 0);
$pdf->Cell(100, 8, 'Desde: '.$verDesde.' Hasta: '.$verHasta, 0);
$pdf->Ln(7);
$pdf->Cell(74, 8, '', 0);
$pdf->Cell(60, 8,'Turno: '.((($_GET['turnos'])!=NULL?(''.ObtenerNombreTurno($turnos).''):('Todos'))), 0);
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(10, 8, 'Id', 0);
$pdf->Cell(80, 8, 'Producto', 0);
$pdf->Cell(80, 8, 'Ventas', 0);
$pdf->Cell(20, 8, 'Precio', 0);
$pdf->Ln(8);
$pdf->SetFont('Arial', '', 8);
//CONSULTA
$productos = mysql_query("SELECT DISTINCT ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN plato ON ordenproducto.pla_codigo=plato.pla_codigo INNER JOIN categoriaplato ON plato.cat_codigo=categoriaplato.cat_codigo INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo where ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and plato.pla_nombre LIKE '%$producto%'  and categoriaplato.cat_nombre  LIKE '%$categorias%'  and '$categorias'!=''  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and plato.pla_nombre LIKE '%$producto%' and categoriaplato.cat_nombre LIKE '%$categorias%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 and categoriaplato.cat_nombre  LIKE '%$categorias%'  GROUP BY ordenproducto.beb_codigo,ordenproducto.pla_codigo 
union
SELECT DISTINCT ordenproducto.beb_codigo,ordenproducto.pla_codigo,ordenproducto.orp_precio,sum(ordenproducto.orp_cantidad) as suma FROM ordenproducto INNER JOIN bebida ON ordenproducto.beb_codigo=bebida.beb_codigo INNER JOIN categoriabebida ON bebida.cbe_codigo=categoriabebida.cbe_codigo INNER JOIN orden ON ordenproducto.ord_codigo=orden.ord_codigo where ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin' and bebida.beb_nombre LIKE '%$producto%'  and categoriabebida.cbe_nombre  LIKE '%$categorias%'  and '$categorias'!='' and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 or ordenproducto.orp_fechaagregado  BETWEEN '$desde' AND '$hasta' and  orden.ord_hora BETWEEN '$inicio' AND '$fin'   and bebida.beb_nombre LIKE '%$producto%' and categoriabebida.cbe_nombre LIKE '%$categorias%'  and ordenproducto.orp_eliminadoporusuario=0 and orden.flg_del=1 and categoriabebida.cbe_nombre  LIKE '%$categorias%'  GROUP BY ordenproducto.beb_codigo,ordenproducto.beb_codigo
ORDER BY suma DESC");



$item = 0;
$totaluni = 0;
$totaldis = 0;
while($productos2 = mysql_fetch_array($productos)){
	$item = $item+1;

	$pdf->Cell(10, 8,(($productos2['pla_codigo']!='' && $productos2['beb_codigo']=='' )?(''.($productos2['pla_codigo']).''):($productos2['beb_codigo'])), 0);
	$pdf->Cell(80, 8, ''.(($productos2['pla_codigo']!='' && $productos2['beb_codigo']=='' )?(''.utf8_decode(ObtenerNombreProducto($productos2['pla_codigo'])).''):((''.utf8_decode(ObtenerNombreBebida($productos2['beb_codigo'])).''))), 0);

$pdf->Cell(80, 8, ''.(($productos2['pla_codigo']!='' && $productos2['beb_codigo']=='' )?(''.($productos2['suma']).''):(($productos2['suma']))), 0);
		

	$pdf->Cell(20, 8, ''.Obtenermonedas($moneda['var_moneda']).''.number_format((($productos2['pla_codigo']!='' && $productos2['beb_codigo']=='' )?(''.Obtenerprecioplato($productos2['pla_codigo']).''):((''.Obtenerpreciobebida($productos2['beb_codigo'])).'')), 2, ',', '.'), 0);
	$pdf->Ln(8);
}
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(104,8,'',0);
$pdf->Cell(31,8, utf8_decode('Total de Productos más vendidos ').$item,0);

$pdf->Output('reporte_productos-'.$hoydia.'.pdf','D');
?>