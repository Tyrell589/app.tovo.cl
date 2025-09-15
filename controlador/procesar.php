<?php
	include('../php/conexion.php');
	
	$año = $_POST['año'];
	
	$enero = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=1 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$febrero = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=2 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$marzo = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=3 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$abril = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=4 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$mayo = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=5 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$junio = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=6 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$julio = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=7 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$agosto = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=8 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$septiembre = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=9 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$octubre = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=10 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$noviembre = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=11 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	$diciembre = mysql_fetch_array(mysql_query("SELECT SUM(ord_total) AS r FROM orden WHERE MONTH(ord_fecha)=12 AND YEAR(ord_fecha)='$año' AND flg_del=1"));
	
	$data = array(0 => round($enero['r'],1),
				  1 => round($febrero['r'],1),
				  2 => round($marzo['r'],1),
				  3 => round($abril['r'],1),
				  4 => round($mayo['r'],1),
				  5 => round($junio['r'],1),
				  6 => round($julio['r'],1),
				  7 => round($agosto['r'],1),
				  8 => round($septiembre['r'],1),
				  9 => round($octubre['r'],1),
				  10 => round($noviembre['r'],1),
				  11 => round($diciembre['r'],1)
				  );			 
	echo json_encode($data);
?>