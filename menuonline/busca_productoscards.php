<?php
if (isset($_POST['dato'])){
include('../php/conexion.php');

$dato = $_POST['dato'];


$categoriaproductosbx = mysql_query("SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE beb_estado!=0 and  beb_menu=1 and categoriabebida.cbe_nombre LIKE '%$dato%' OR categoriabebida.cbe_nombre LIKE '%$dato%'  and '$dato'!='' and  beb_estado!=0 and  beb_menu=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC");

$categoriaproductosbxp = mysql_query("SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE pla_estado!=0 and  pla_menu=1 and categoriaplato.cat_nombre LIKE '%$dato%'  OR categoriaplato.cat_nombre LIKE '%$dato%'  and '$dato'!='' and  pla_estado!=0 and  pla_menu=1 GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC");

$moneda = mysql_query("SELECT var_moneda FROM variable");

//EMPIEZA A  MOSTRAR LAS BEBIDAS
if(mysql_num_rows($categoriaproductosbx)>0){
	while($categoriaproductosbx2 = mysql_fetch_array($categoriaproductosbx)){
		echo '<ul class="cards-view">
		
		<div class="bradcrumb"><!---->
		<a class="category"> '.$categoriaproductosbx2['cbe_nombre'].' </a>
		<!----></div>';
$registropla = mysql_query("SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE   beb_estado!=0 and bebida.cbe_codigo='".$categoriaproductosbx2['cbe_codigo']."'  and  beb_menu=1 and categoriabebida.cbe_nombre LIKE '%$dato%'  OR categoriabebida.cbe_nombre LIKE '%$dato%'  and '$dato'!='' and  beb_estado!=0 and  beb_menu=1  and bebida.cbe_codigo='".$categoriaproductosbx2['cbe_codigo']."'  ORDER BY beb_nombre ASC");
if(mysql_num_rows($registropla)>0){
	while($registro2plato = mysql_fetch_array($registropla)){
		echo '<!----><li><div class="item"><div class="card__body"><div class="image-wrapper">'.((isset($registro2plato['beb_imagen']) && $registro2plato['beb_imagen']!=NULL)?('<img loading="lazy" src="imagenes/bebidas/'.$registro2plato['beb_imagen'].'"  alt="'.$registro2plato['beb_nombre'].'"/>'):((isset($registro2plato['ico_codigo']) && $registro2plato['ico_codigo']!=NULL)?('<img loading="lazy" src="imagenes/no-image.png"  alt="'.$registro2plato['beb_nombre'].'"/>'):('<img loading="lazy" src="imagenes/no-image.png"  alt="'.$registro2plato['beb_nombre'].'"/>'))).'</div><div class="name"> '.$registro2plato['beb_nombre'].' <!----><p class="description">'.$registro2plato['beb_descripcion'].'</p></div></div><div class="card__footer"><div class="pricing">'.Obtenermonedas($moneda['var_moneda']).'&nbsp;'.number_format($registro2plato['beb_precio'], 2, ',', '.').'</div><button class="btn btn--plus" onclick="verDetalle(/'.$registro2plato['beb_codigo'].'/)"></button><!----></div></div>';
	}
}else{
	echo '';
}

	echo '</li>
		</ul>';


}
}else{
	echo '';
}
//TERMINAR DE MOSTRAR LAS BEBIDAS

//EMPIEZA A  MOSTRAR LOS PLATOS
if(mysql_num_rows($categoriaproductosbxp)>0){
	while($categoriaproductosbx2p = mysql_fetch_array($categoriaproductosbxp)){
		echo '<ul class="cards-view">
		
		<div class="bradcrumb"><!---->
		<a class="category"> '.$categoriaproductosbx2p['cat_nombre'].' </a>
		<!----></div>';
$registroplap = mysql_query("SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE   pla_estado!=0 and plato.cat_codigo='".$categoriaproductosbx2p['cat_codigo']."'  and  pla_menu=1 and categoriaplato.cat_nombre LIKE '%$dato%'  OR categoriaplato.cat_nombre LIKE '%$dato%' and '$dato'!='' and  pla_estado!=0 and  pla_menu=1  and plato.cat_codigo='".$categoriaproductosbx2p['cat_codigo']."'  ORDER BY pla_nombre ASC");
if(mysql_num_rows($registroplap)>0){
	while($registro2platop = mysql_fetch_array($registroplap)){
		echo '<!----><li><div class="item"><div class="card__body"><div class="image-wrapper">'.((isset($registro2platop['pla_imagen']) && $registro2platop['pla_imagen']!=NULL)?('<img loading="lazy" src="imagenes/platos/'.$registro2platop['pla_imagen'].'"  alt="'.$registro2platop['pla_nombre'].'"/>'):((isset($registro2platop['ico_codigo']) && $registro2platop['ico_codigo']!=NULL)?('<img loading="lazy" src="imagenes/no-image.png"  alt="'.$registro2platop['pla_nombre'].'"/>'):('<img loading="lazy" src="imagenes/no-image.png"  alt="'.$registro2platop['pla_nombre'].'"/>'))).'</div><div class="name"> '.$registro2platop['pla_nombre'].' <!----><p class="description">'.$registro2platop['pla_descripcion'].'</p></div></div><div class="card__footer"><div class="pricing">'.Obtenermonedas($moneda['var_moneda']).'&nbsp;'.number_format($registro2platop['pla_precio'], 2, ',', '.').'</div><button class="btn btn--plus" onclick="verDetalle2(/'.$registro2platop['pla_codigo'].'/)" "></button><!----></div></div>';
	}
}else{
	echo '';
}

	echo '</li>
		</ul>';


}
}else{
	echo '';
}
}
//TERMINAR DE MOSTRAR LAS PLATOS
?>