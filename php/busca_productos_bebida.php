<?php
include('conexion.php');

$dato = $_POST['dato'];

//EJECUTAMOS LA CONSULTA DE BUSQUEDA

$registro = mysql_query("SELECT * FROM bebida WHERE beb_estado!=0 and beb_nombre LIKE '%$dato%' OR beb_codigo LIKE '%$dato%' ORDER BY beb_nombre ASC LIMIT 10");


//CREAMOS NUESTRA VISTA Y LA DEVOLVEMOS AL AJAX
//echo $dato;
echo '<div class="quick-add" ng-class="{ &quot;quick-add-icons&quot;: icons }"><!-- ngRepeat: product in ::getFavouriteProducts() -->';
if(mysql_num_rows($registro)>0){
	while($registro2 = mysql_fetch_array($registro)){
		echo '<button onClick="verDetalle2(/'.$registro2['beb_codigo'].'/)" style="
    width: 49%;
" class="button ng-scope " ert-add-pending-addition="" ng-click="afterClick()" ng-repeat="product in ::getFavouriteProducts()" title="'.$registro2['beb_nombre'].'" type="button"><ert-product-icon icon-name="product.iconName" class="ng-isolate-scope "><span class="product-icon product-color-0 " ng-class="iconClass()"><svg><use ng-attr-xlink:href="{{ iconId() }}" xmlns:xlink="http://www.w3.org/1999/xlink" xlink:href="#product-icon-00-00"></use></svg></span></ert-product-icon><!-- ngIf: codes --><span class="product-code ng-binding  ng-scope " ng-if="codes">'.$registro2['beb_codigo'].'</span><!-- end ngIf: codes --> <span class="product-label ng-binding ">'.$registro2['beb_nombre'].'</span></button><!-- end ngRepeat: product in ::getFavouriteProducts() -->';
	}
}else{
	echo '<tr>
				<td colspan="6">No se encontraron resultados</td> <td class="col-icon"></td> <td class="col-icon"></td>
			</tr>';
}
echo '';
?>