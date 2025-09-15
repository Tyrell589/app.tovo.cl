<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM bebida  WHERE beb_estado!=0 and beb_codigo = '$codigo' ");

echo '';
while($mostrar = mysql_fetch_array($resultado)){
	echo '<div class="tag  "  ng-show="selectedItem"><span class="ng-binding " onClick="verDetalle8(/'.$mostrar['beb_codigo'].'/)">'.$mostrar['beb_nombre'].' </span><button class="button-icon button-simple" type="button" onClick="verDetalle7(/cancel/)" ><span class="icon icon-x" ></span></button></div>

  <input type="hidden" name="productobeb" id="productobeb" value="'.$mostrar['beb_codigo'].'">
';
}
echo '';
?>
    