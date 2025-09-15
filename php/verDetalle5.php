<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM plato  WHERE pla_estado!=0 and pla_codigo = '$codigo' ");

echo '';
while($mostrar = mysql_fetch_array($resultado)){
	echo '<div class="tag  "  ng-show="selectedItem"><span class="ng-binding " onClick="verDetalle6(/'.$mostrar['pla_codigo'].'/)">'.$mostrar['pla_nombre'].' </span><button class="button-icon button-simple" type="button" onClick="verDetalle5(/cancel/)" ><span class="icon icon-x" ></span></button></div>

  <input type="hidden" name="producto" id="producto" value="'.$mostrar['pla_codigo'].'">
';
}
echo '';
?>
    