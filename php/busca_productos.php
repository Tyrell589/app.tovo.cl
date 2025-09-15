<?php
include('conexion.php');

$dato = $_POST['dato'];

//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$categoriaproductosbx = mysql_query("SELECT * FROM categoriabebida INNER JOIN bebida ON categoriabebida.cbe_codigo=bebida.cbe_codigo WHERE beb_estado!=0  and beb_nombre LIKE '%$dato%' and '$dato'!='' OR beb_codigo LIKE '%$dato%' and '$dato'!='' and  beb_estado!=0  GROUP BY bebida.cbe_codigo ORDER BY beb_nombre ASC LIMIT 5");

$categoriaproductosbxp = mysql_query("SELECT * FROM categoriaplato INNER JOIN plato ON categoriaplato.cat_codigo=plato.cat_codigo WHERE pla_estado!=0 and pla_nombre LIKE '%$dato%' and '$dato'!='' OR pla_codigo LIKE '%$dato%' and '$dato'!='' and  pla_estado!=0  GROUP BY plato.cat_codigo ORDER BY pla_nombre ASC LIMIT 5");

$moneda = mysql_query("SELECT var_moneda FROM variable");


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX
//echo $dato;
echo '<div class="quick-add" ng-class="{ &quot;quick-add-icons&quot;: icons }"><!-- ngRepeat: product in ::getFavouriteProducts() -->';

//EMPIEZA A  MOSTRAR LAS BEBIDAS
if(mysql_num_rows($categoriaproductosbx)>0){
	while($categoriaproductosbx2 = mysql_fetch_array($categoriaproductosbx)){
		echo '';
$registropla = mysql_query("SELECT * FROM bebida WHERE   beb_estado!=0 and cbe_codigo='".$categoriaproductosbx2['cbe_codigo']."'  and beb_nombre LIKE '%$dato%' and '$dato'!='' OR beb_codigo LIKE '%$dato%' and '$dato'!='' and  beb_estado!=0 and cbe_codigo='".$categoriaproductosbx2['cbe_codigo']."'  ORDER BY beb_nombre ASC LIMIT 5");
if(mysql_num_rows($registropla)>0){
	while($registro2plato = mysql_fetch_array($registropla)){
		echo '<input type="hidden" name="quantity" id="quantityb'.$registro2plato['beb_codigo'].'" class="form-control" value="1" />
<input type="hidden" name="hidden_name" id="nameb'.$registro2plato['beb_codigo'].'" value="'.$registro2plato['beb_nombre'].'" />
<input type="hidden" name="hidden_price" id="priceb'.$registro2plato['beb_codigo'].'" value="'.$registro2plato['beb_precio'].'" />
<input type="hidden" name="hidden_beb" id="bebidasb'.$registro2plato['beb_codigo'].'" value="'.$registro2plato['beb_codigo'].'" />
 <input type="hidden" name="hidden_vender" id="venderb'.$registro2plato['beb_codigo'].'" value="'.$registro2plato['beb_vender'].'" />
       <input type="hidden" name="hidden_stock" id="stockb'.$registro2plato['beb_codigo'].'" value="'.$registro2plato['beb_stocktotal'].'" />
       <input type="hidden" name="hidden_control" id="controlb'.$registro2plato['beb_codigo'].'" value="'.$registro2plato['beb_control'].'" /><button name="add_to_carts" id="'.$registro2plato['beb_codigo'].'" style="
    width: 49%;
" class="button ng-scope add_to_carts" ert-add-pending-addition="" ng-click="afterClick()" ng-repeat="product in ::getFavouriteProducts()" title="'.$registro2plato['beb_nombre'].'" type="button"><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 " ng-class="iconClass()"><svg><use ng-attr-xlink:href="{{ iconId() }}" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#product-icon-00-00"></use></svg></span></ert-product-icon><!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " ng-if="codes">'.$registro2plato['beb_codigo'].'</span><!-- end ngIf: codes --> <span class="product-label ng-binding ">'.$registro2plato['beb_nombre'].'</span></button><!-- end ngRepeat: product in ::getFavouriteProducts() -->';
	}
}else{
	echo '<tr>
				<td colspan="6">No se encontraron resultados</td> <td class="col-icon"></td> <td class="col-icon"></td>
			</tr>';
}

	echo '';


}
}else{
	echo '';
}
//TERMINAR DE MOSTRAR LAS BEBIDAS

//EMPIEZA A  MOSTRAR LOS PLATOS
if(mysql_num_rows($categoriaproductosbxp)>0){
	while($categoriaproductosbx2p = mysql_fetch_array($categoriaproductosbxp)){
		echo '';
$registroplap = mysql_query("SELECT * FROM plato WHERE   pla_estado!=0 and cat_codigo='".$categoriaproductosbx2p['cat_codigo']."'  and pla_nombre LIKE '%$dato%' and '$dato'!='' OR pla_codigo LIKE '%$dato%' and '$dato'!='' and  pla_estado!=0   and cat_codigo='".$categoriaproductosbx2p['cat_codigo']."'  ORDER BY pla_nombre ASC LIMIT 5");
if(mysql_num_rows($registroplap)>0){
	while($registro2platop = mysql_fetch_array($registroplap)){
		echo '<input type="hidden" name="quantity" id="quantity'.$registro2platop['pla_codigo'].'" class="form-control" value="1" />
<input type="hidden" name="hidden_name" id="name'.$registro2platop['pla_codigo'].'" value="'.$registro2platop['pla_nombre'].'" />
<input type="hidden" name="hidden_price" id="price'.$registro2platop['pla_codigo'].'" value="'.$registro2platop['pla_precio'].'" />
<input type="hidden" name="hidden_pla" id="platos'.$registro2platop['pla_codigo'].'" value="'.$registro2platop['pla_codigo'].'" />
 <input type="hidden" name="hidden_vender" id="vender'.$registro2platop['pla_codigo'].'" value="'.$registro2platop['pla_vender'].'" />
       <input type="hidden" name="hidden_stock" id="stock'.$registro2platop['pla_codigo'].'" value="'.$registro2platop['pla_stocktotal'].'" />
       <input type="hidden" name="hidden_control" id="control'.$registro2platop['pla_codigo'].'" value="'.$registro2platop['pla_control'].'" />
<button  name="add_to_cart" id="'.$registro2platop['pla_codigo'].'" style="
    width: 49%;
" class="button ng-scope add_to_cart" ert-add-pending-addition=""  title="'.$registro2platop['pla_nombre'].'" type="button"><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 "><svg><use ng-attr-xlink:href="{{ iconId() }}" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#product-icon-00-00"></use></svg></span></ert-product-icon><!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " ng-if="codes">'.$registro2platop['pla_codigo'].'</span><!-- end ngIf: codes --> <span class="product-label ng-binding ">'.$registro2platop['pla_nombre'].'</span></button>';
	}
}else{
	echo '<tr>
				<td colspan="6">No se encontraron resultados</td> <td class="col-icon"></td> <td class="col-icon"></td>
			</tr>';
}

	echo '';


}
}else{
	echo '';
}

//TERMINAR DE MOSTRAR LAS PLATOS
?>