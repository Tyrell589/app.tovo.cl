<?php

//fetch_cart.php

session_start();

$total_costo = 0;
$total_item = 0;
include('php/conexion.php');

$ord_codigo = $_POST['ord_codigo'];
$usu_codigo= $_POST['usu_codigo'];
$mes_codigo= $_POST['mes_codigo'];
$roleditprecios= ObtenerRolEditarPrecios($_SESSION['MM_IdRol']);
$roleditcostos= ObtenerRolEditarCostos($_SESSION['MM_IdRol']);

$monedas = mysql_query("SELECT * FROM variable where var_codigo =1");
date_default_timezone_set(''.ObtenerZonah($monedas['var_timezone']).'');
                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

$output = '
<ul class="list show items stated additions"  style="margin: 0;">
';
if(!empty($_SESSION["shopping_cartadic"]))
{
	foreach($_SESSION["shopping_cartadic"] as $keys => $values)
	{

//$resultadoorden = mysql_query("SELECT * FROM orden WHERE orden.ord_codigo=".$ord_codigo."");
   //     $resultado = mysql_query("SELECT * FROM orden INNER JOIN mesa ON orden.mes_codigo=mesa.mes_codigo WHERE orden.ord_estado!=1  AND orden.mes_codigo = '$codigo' AND orden.ord_codigo='$ord_codigo' ");
$moneda = mysql_query("SELECT * FROM variable where var_codigo =1");





		$output .= '
		<li class="status-new ng-scope "><ert-pending-addition addition="addition" class="ng-isolate-scope "><div class="item"><div class="incrementer">
<button   class="decrece_to_cartadic" name="decrece_to_cartadic" id="'.$values["ingre_id"].'" type="button"><div class="icon icon-minus "  ></div></button>
 <input    name="adi_cantidad[]"  id="adi_cantidad'.$values["ingre_id"].'"  value="'.$values["ingre_quantity"].'" data-ingre_id="'.$values["ingre_id"].'" onblur="if(this.value == ""){this.value="0"}" size="4" class="shy ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-max ng-valid-required validanumericos quantityadic" max="99" min="1" required type="number">
  <button  class="add_to_cartadic"  name="add_to_cartadic" id="'.$values["ingre_id"].'" type="button"><div class="icon icon-plus " ></div></button></div><strong class="item-label ng-binding " title="">'.$values["ingre_name"].'</strong> 
  <div ng-if="!inputPriceDisabled()" class="ng-scope ">
 <span class="symbol"><ert-currency-symbol class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).'<input id="totalcosto'.$values["ingre_id"].'" name="adi_costo[]" step="any" class="input  shy ng-pristine   ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required  ng-touched  price" max="9999999.99" min="0"  value="'.(((isset($values['ingre_costo']) && $values['ingre_costo']!=NULL)?(''.number_format($values["ingre_quantity"] * $values["ingre_costo"], 2, '.', '').''):(''))).'"  data-ingre_id="'.$values["ingre_id"].'" onblur="if(this.value == ""){this.value="0"}"  type="number" '.((($roleditcostos==0)?('readonly'):(''))).'></ert-currency-symbol> </span>



</div><button name="deleteadic" class="button-icon button-simple deleteadic" title="Cancelar" type="button"  id="'. $values["ingre_id"].'"><span class="icon icon-x"></span></button></div></ert-pending-addition></li>


<input type="hidden" name="orp_codigoadic" id="orp_codigoadic'.$values['ingre_id'].'" class="form-control" value="'. $values["orp_codigoadic"].'" />

<input type="hidden" name="hidden_nameadic" id="nameadic'.$values['ingre_id'].'" value="'.$values['ingre_name'].'" />


   <input type="hidden" name="orp_codigo[]"  value="'. $values["orp_codigoadic"].'">

   <input type="hidden" name="ing_codigo[]"  value="'. $values["ingre_id"].'">

';

 $output .= '
  <script type="text/javascript">

$(document).ready(function(){
  $("#myButtoningre").click(function(){
    $("#myButtoningre").addClass("loading");
  });

});
</script>';


		$total_costo = $total_costo + ($values["ingre_quantity"] * $values["ingre_costo"]);
		$total_item = $total_item + 1;
	}
	$output .= '<li class="stated " style="border-left-width: 5px;
    border-left-style: solid;
    border-left-color: rgba(60,60,60,0.1);border-top-color: #83c7f5;"><span class="ng-binding">Total a confirmar: '.Obtenermonedas($moneda['var_moneda']).''.number_format($total_costo, 2, ',', '.').'</span></li>
</ul>
<div class="button-container status-new    "  style="margin: 0;"><ert-button class="button-action ng-isolate-scope "  ><button id="myButtoningre"  class="button ng-isolate-scope" type="submit" name="forminsertadic"  id="check_out_cartadic"><ng-transclude>Confirmar</ng-transclude></button></ert-button><ert-button class="button-light ng-isolate-scope "><button   id="clear_cartadic" class="button ng-isolate-scope " type="button"><ng-transclude>Cancelar</ng-transclude></button></ert-button></div>

	';
}
else
{
	$output .= '
   
    ';
}

$data = array(
	'cart_detailsadic'		=>	$output,
    'total_costo'		=>	'' . number_format($total_costo, 2),
	'total_item'		=>	$total_item
);	

echo json_encode($data);


?>
