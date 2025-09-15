<?php

if (isset($_POST['dato'])){
include('../php/conexion.php');

$dato = $_POST['dato'];


$row_datoscaja = mysql_query("SELECT  var_nombre,var_moneda,var_correodel,var_telefonodel,var_direcciondel,var_costoenviomenu,var_enviodomicilio,var_estadomenuonline,var_listarproductosmenuonline,var_horario,var_logomenuonline FROM variable where var_codigo=1");


$categoriaproductosbx = mysql_query("SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE beb_estado!=0 and  beb_menu=1 and beb_nombre LIKE '%$dato%' OR beb_nombre LIKE '%$dato%' and '$dato'!='' and  beb_estado!=0 and  beb_menu=1 GROUP BY bebida.cbe_codigo ORDER BY cbe_nombre ASC");

$categoriaproductosbxp = mysql_query("SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE pla_estado!=0 and  pla_menu=1 and pla_nombre LIKE '%$dato%' OR pla_nombre LIKE '%$dato%' and '$dato'!='' and  pla_estado!=0 and  pla_menu=1 GROUP BY plato.cat_codigo ORDER BY cat_nombre ASC");

$moneda = mysql_query("SELECT var_moneda FROM variable");


echo '<div class="products ng-star-inserted">';
//EMPIEZA A  MOSTRAR LOS PLATOS
if(mysql_num_rows($categoriaproductosbxp)>0){
	while($categoriaproductosbx2p = mysql_fetch_array($categoriaproductosbxp)){
		echo '<h3 id="'.$categoriaproductosbx2p['cat_codigo'].'-'.$categoriaproductosbx2p['cat_nombre'].'" class="ng-star-inserted">'.$categoriaproductosbx2p['cat_nombre'].'</h3><div class="items orderingDisabled ng-star-inserted" >';
$registroplap = mysql_query("SELECT * FROM plato WHERE   pla_estado!=0 and cat_codigo='".$categoriaproductosbx2p['cat_codigo']."'  and  pla_menu=1 and pla_nombre LIKE '%$dato%' OR pla_nombre LIKE '%$dato%' and '$dato'!='' and  pla_estado!=0 and  pla_menu=1  and cat_codigo='".$categoriaproductosbx2p['cat_codigo']."'  ORDER BY pla_nombre ASC");
if(mysql_num_rows($registroplap)>0){
	while($registro2platop = mysql_fetch_array($registroplap)){
		echo '<div class="product ng-star-inserted" onclick="verDetalle2(/'.$registro2platop['pla_codigo'].'/)" >
                              <div>
                                 <span class="badge badge--noStock">Sin Stock</span>
                                 <h4>'.$registro2platop['pla_nombre'].'</h4>
                                 <p>'.$registro2platop['pla_descripcion'].'</p>
                                 <app-product-price>
                                    <div class="product-price">
                                       <span class="ng-star-inserted">'.Obtenermonedas($moneda['var_moneda']).'&nbsp;'.number_format($registro2platop['pla_precio'], 2, ',', '.').'</span><!----><!----><!---->
                                    </div>
                                 </app-product-price>
                              </div>
'.((isset($registro2platop['pla_imagen']) && $registro2platop['pla_imagen']!=NULL && Obtenerlistarproductosonline($row_datoscaja['var_listarproductosmenuonline'])==1)?('<img src="imagenes/platos/'.$registro2platop['pla_imagen'].'" class="ng-star-inserted" alt="'.$registro2platop['pla_nombre'].'"/>'):((isset($registro2platop['ico_codigo']) && $registro2platop['ico_codigo']!=NULL)?('<img src="imagenes/assets/img/icons/product-default.svg" class="ng-star-inserted"  alt="'.$registro2platop['pla_nombre'].'"/>'):('<img src="imagenes/assets/img/icons/product-default.svg" class="ng-star-inserted" alt="'.$registro2platop['pla_nombre'].'"/>'))).'
     </div>';
	}
}else{
	echo '</div>';
}

	echo '</div>';


}
}else{
	echo '';
}
}
//TERMINAR DE MOSTRAR LAS PLATOS

//EMPIEZA A  MOSTRAR LAS BEBIDAS
if(mysql_num_rows($categoriaproductosbx)>0){
	while($categoriaproductosbx2 = mysql_fetch_array($categoriaproductosbx)){
		echo '<h3 id="'.$categoriaproductosbx2['cbe_codigo'].'-'.$categoriaproductosbx2['cbe_nombre'].'" class="ng-star-inserted">'.$categoriaproductosbx2['cbe_nombre'].'</h3><div class="items orderingDisabled ng-star-inserted" >';
$registropla = mysql_query("SELECT * FROM bebida WHERE   beb_estado!=0 and cbe_codigo='".$categoriaproductosbx2['cbe_codigo']."'  and  beb_menu=1 and beb_nombre LIKE '%$dato%' OR beb_nombre LIKE '%$dato%' and '$dato'!='' and  beb_estado!=0 and  beb_menu=1  and cbe_codigo='".$categoriaproductosbx2['cbe_codigo']."'  ORDER BY beb_nombre ASC");
if(mysql_num_rows($registropla)>0){
	while($registro2plato = mysql_fetch_array($registropla)){
		echo '<div class="product ng-star-inserted"   onclick="verDetalle(/'.$registro2plato['beb_codigo'].'/)">
                              <div>
                                 <span class="badge badge--noStock">Sin Stock</span>
                                 <h4>'.$registro2plato['beb_nombre'].'</h4>
                                 <p>'.$registro2plato['beb_descripcion'].'</p>
                                 <app-product-price>
                                    <div class="product-price">
                                       <span class="ng-star-inserted">'.Obtenermonedas($moneda['var_moneda']).'&nbsp;'.number_format($registro2plato['beb_precio'], 2, ',', '.').'</span><!----><!----><!---->
                                    </div>
                                 </app-product-price>
                              </div>
'.((isset($registro2plato['beb_imagen']) && $registro2plato['beb_imagen']!=NULL && Obtenerlistarproductosonline($row_datoscaja['var_listarproductosmenuonline'])==1)?('<img src="imagenes/bebidas/'.$registro2plato['beb_imagen'].'" class="ng-star-inserted" alt="'.$registro2plato['beb_nombre'].'"/>'):((isset($registro2plato['ico_codigo']) && $registro2plato['ico_codigo']!=NULL)?('<img src="imagenes/assets/img/icons/product-default.svg" class="ng-star-inserted" alt="'.$registro2plato['beb_nombre'].'"/>'):('<img src="imagenes/assets/img/icons/product-default.svg" class="ng-star-inserted"  alt="'.$registro2plato['beb_nombre'].'"/>'))).'
</div>';
	}
}else{
	echo '</div>';
}

	echo '</div>';


}
}else{
	echo '<div class="no-products"><img src="imagenes/assets/img/icons/not-found.svg" alt="No encontramos ningún producto"><p>No encontramos ningún producto</p></div>';
}
//TERMINAR DE MOSTRAR LAS BEBIDAS
echo '</div>';
?>