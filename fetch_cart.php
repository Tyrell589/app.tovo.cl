<?php

//fetch_cart.php

session_start();

$total_price = 0;
$total_item = 0;
include('php/conexion.php');

$ord_codigo = $_POST['ord_codigo'];
$usu_codigo= $_POST['usu_codigo'];
$mes_codigo= $_POST['mes_codigo'];
$sesionid=$_SESSION['MM_IdUsuario'];
$roleditprecios= ObtenerRolEditarPrecios($_SESSION['MM_IdRol']);
$roleditcostos= ObtenerRolEditarCostos($_SESSION['MM_IdRol']);


$moneda = mysql_query("SELECT * FROM variable where var_codigo =1");
date_default_timezone_set(''.ObtenerZonah($moneda['var_timezone']).'');

//Valida que no pida pin a usuario de la misma mesa
 $datosusuariospin = mysql_query("SELECT * FROM usuario WHERE usu_estado=1 and rol_codigo!=4 and usu_pin!='' and usu_codigo='$usu_codigo' and usu_codigo!='$sesionid'");
 $numberOfRows3=mysql_num_rows($datosusuariospin);

  $datosusuariospin2 = mysql_query("SELECT * FROM usuario WHERE usu_estado=1 and rol_codigo!=4 and usu_pin!='' and usu_codigo='$usu_codigo' and usu_codigo!='$sesionid'");
 $numberOfRows4=mysql_num_rows($datosusuariospin2);

                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

$output = '
<ul class="list show items stated additions">
';
if(!empty($_SESSION["shopping_cart"]))
{
	foreach($_SESSION["shopping_cart"] as $keys => $values)
	{

//$resultadoorden = mysql_query("SELECT * FROM orden WHERE orden.ord_codigo=".$ord_codigo."");
   //     $resultado = mysql_query("SELECT * FROM orden INNER JOIN mesa ON orden.mes_codigo=mesa.mes_codigo WHERE orden.ord_estado!=1  AND orden.mes_codigo = '$codigo' AND orden.ord_codigo='$ord_codigo' ");






		$output .= '
		<li class="status-new ng-scope "><ert-pending-addition addition="addition" class="ng-isolate-scope "><div class="item"><div class="incrementer">
<button   class="decrece_to_cart'.(((isset($values['beb_codigo']))?('s'):(''))).'" name="decrece_to_cart'.(((isset($values['beb_codigo']))?('s'):(''))).'" id="'.$values["product_id"].'" type="button"><div class="icon icon-minus "  ></div></button>
 <input    name="orp_cantidad[]"  id="orp_cantidad'.(((isset($values['beb_codigo']))?('b'):(''))).''.$values["product_id"].'"  value="'.$values["product_quantity"].'" data-product_id="'.$values["product_id"].'" onblur="if(this.value == ""){this.value="0"}" size="4" class="shy ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-max ng-valid-required validanumericos quantity'.(((isset($values['beb_codigo']))?('s'):(''))).'" max="99" min="1" required type="number">
  <button  class="add_to_cart'.(((isset($values['beb_codigo']))?('s'):(''))).'"  name="add_to_cart'.(((isset($values['beb_codigo']))?('s'):(''))).'" id="'.$values["product_id"].'" type="button"><div class="icon icon-plus " ></div></button></div><strong class="item-label ng-binding " title="">'.$values["product_name"].'</strong><!-- ngIf: !inputPriceDisabled() --><div ng-if="!inputPriceDisabled()" class="ng-scope " ><span class="symbol"><ert-currency-symbol class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).'<input id="totalprecio'.$values["product_id"].'" name="orp_precio[]" step="any" class="input  shy ng-pristine   ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required  ng-touched  price" max="9999999.99" min="0"  value="'.number_format($values["product_quantity"] * $values["product_price"], 2, '.', '').'"  data-product_id="'.$values["product_id"].'" onblur="if(this.value == ""){this.value="0"}" required="" type="number" '.((($roleditprecios==0)?('readonly'):(''))).'></ert-currency-symbol> </span></div><!-- end ngIf: !inputPriceDisabled() --><!-- ngIf: inputPriceDisabled() --><button href="javascript:void(0);" id="alternar-respuesta-ej1'.(((isset($values['beb_codigo']))?('b'):(''))).''. $values["product_id"].'" class="button-icon button-simple"  title="Activar/Desactivar comentario"  type="button"><span class="icon icon-comment"></span></button> <button name="delete'.(((isset($values['beb_codigo']))?('s'):(''))).'" class="button-icon button-simple delete'.(((isset($values['beb_codigo']))?('s'):(''))).'" title="Cancelar" type="button"  id="'. $values["product_id"].'"><span class="icon icon-x"></span></button></div><div id="respuesta-ej1'.(((isset($values['beb_codigo']))?('b'):(''))).''. $values["product_id"].'" style="display:none" class="addition-comment ng-hide " ng-show="showComment"><input name="orp_descripcion[]" class="shy ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-empty " autocomplete="off" placeholder="Agrega un comentario aquí...">
 
</div></ert-pending-addition></li>





 <input type="hidden" name="beb_codigo[]" value="'.(((isset($values['beb_codigo']))?(''. $values["beb_codigo"].''):(''))).'">
   <input type="hidden" name="pla_codigo[]"  value="'.(((!isset($values['beb_codigo']))?(''. $values["product_id"].''):(''))).'">

<input type="hidden" name="beb_vender[]"  value="'.(((isset($values['beb_codigo']))?(''.$values['beb_vender'].''):(''))).'">
<input type="hidden" name="pla_vender[]"  value="'.(((!isset($values['beb_codigo']))?(''.$values['pla_vender'].''):(''))).'">
<input type="hidden" name="mos_stockanterior[]" value="'.(((isset($values['beb_codigo']))?(''.$values['beb_stocktotal'].''):(''.$values['pla_stocktotal'].''))).'">
<input type="hidden" name="mos_control[]" value="'.(((isset($values['beb_codigo']))?(''.$values['beb_control'].''):(''.$values['pla_control'].''))).'">
<input type="hidden" name="orp_fechaagregado[]" value="'.$hoy.'">
<input type="hidden" name="usu_codigo[]" value="'.$usu_codigo.'">
<input type="hidden" name="ord_codigo[]" value="'.$ord_codigo.'">
<input type="hidden" name="mes_codigo[]" value="'.$mes_codigo.'">
<input type="hidden" name="orp_estado[]" value="0">
<input type="hidden" name="mos_tipo[]" value="1">
<input type="hidden" name="mos_fecha[]" value="'.$hoy.'">
';


//script de todo
        $output .= '
  <script type="text/javascript">
$(document).ready(function(){ 
   $("#alternar-respuesta-ej1'.(((isset($values['beb_codigo']))?('b'):(''))).''. $values["product_id"].'").on("click",function(){
      $("#respuesta-ej1'.(((isset($values['beb_codigo']))?('b'):(''))).''. $values["product_id"].'").toggle();
   });
});
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});

$(document).ready(function() {
    $("button[data-confirmMO]").click(function(ev) {
        var href = $(this).attr("href");
        if (!$("#dataConfirmModalMO").length) {
            $("body").append(`
  <<ert-dialog caption="PIN de Autorización" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" ><div class="modal " id="dataConfirmModalMO" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">PIN de Autorización</strong></div><form name="forminsert" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="ng-binding  ng-scope ">Ingrese PIN:</p><ul class="list edit ng-scope "><li><input autofocus class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "  required="" type="number" name="usu_pin2" id="usu_pin2" onInput="validarInput()"  pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==8) return false;"></li></ul></div></div><div class="button-container"><button  name="aceptas" id="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal" disabled>Aceptar</button><button name="cancel" id="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>
`);
           // alert("Alert Content");      
        } 

        $("#dataConfirmModalMO").find(".modal-body").text($(this).attr("data-confirmMO"));
        $("#dataConfirmOKMO").attr("href", href);
          $("#usu_pin").val("");
      $("#usu_pin2").val("");
         $("button[name=aceptas]").click(function(){
        $( "#myButton" ).click();
      $(".button").removeClass("loading");
     

        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass("loading");
                  $(".modal").remove();
$(".modal-backdrop").remove();
$("body").removeClass( "modal-open" );
        
    });

        $("#dataConfirmModalMO").modal({show:true});

        return false;
    });
});

function validarInput() {
  document.getElementById("aceptas").disabled = !document.getElementById("usu_pin2").value.length;
// valida texto de pin y lo coloca en el texto pin original
  var txtAltura = document.getElementById("usu_pin2");
txtAltura.addEventListener("keyup", () =>{
    var txtValor = txtAltura.value;
    document.getElementById("usu_pin").value = txtValor;
// valida texto de pin y lo coloca en el texto pin original
});

}
</script>';


		$total_price = $total_price + ($values["product_quantity"] * $values["product_price"]);
		$total_item = $total_item + 1;
	}
	$output .= '
	<li ng-show="total()" class="stated " style="border-left-width: 5px;
    border-left-style: solid;
    border-left-color: rgba(60,60,60,0.1);border-top-color: #83c7f5;"><span class="ng-binding">Total a confirmar: '.Obtenermonedas($moneda['var_moneda']).''.number_format($total_price, 2, ',', '.').'</span></li></ul>
<div class="button-container status-new    "><ert-button class="button-action ng-isolate-scope "  >';

//VALIDO SI EL USUARIO TIENE PIN
  if(mysql_num_rows($datosusuariospin)>0){
      

while($mostrarusuarios = mysql_fetch_array($datosusuariospin)){
$output .= '<button  id="myButtonmesamostrarMo" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button><button id="myButton"  class="button ng-isolate-scope" type="submit" name="forminsert"  id="check_out_cart" style="display:none"><ng-transclude>Confirmar</ng-transclude></button>';
 } 
    
}else{
 $output .= '<button id="myButton"  class="button ng-isolate-scope" type="submit" name="forminsert"  id="check_out_cart"><ng-transclude>Confirmar</ng-transclude></button>';
     
}
//VALIDO SI EL USUARIO TIENE PIN

   $output .= '</ert-button><ert-button class="button-light ng-isolate-scope "><button   id="clear_cart" class="button ng-isolate-scope " type="button"><ng-transclude>Cancelar</ng-transclude></button></ert-button></div><input type="hidden" name="usu_pin" id="usu_pin" value="" />';


//VALIDO SI EL USUARIO TIENE PIN
  if(mysql_num_rows($datosusuariospin2)>0){
      

while($mostrarusuarios2 = mysql_fetch_array($datosusuariospin2)){
   $output .= '<input type="hidden" name="usu_codigos"  id="usu_codigo" value="'.$mostrarusuarios2['usu_codigo'].'" />';
 } 
    
}else{
  $output .= '<input type="hidden" name="usu_codigos"    id="usu_codigo" value="" />';
     
}
//VALIDO SI EL USUARIO TIENE PIN

}
else
{
	$output .= '
   
    ';
}

$data = array(
	'cart_details'		=>	$output,
	'total_price'		=>	'' . number_format($total_price, 2),
	'total_item'		=>	$total_item
);	

echo json_encode($data);


?>
