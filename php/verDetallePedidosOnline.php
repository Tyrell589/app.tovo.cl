<?php
include('conexion.php');


$cod = $_POST['codigo'];
$ord=$_POST['ord_codigo'];
$_POST['orp_cantidad']=0;
//$codigo = substr($cod,1,-1);

$codigoCompuesto = $_POST['codigo'];
$codigo = $_POST['ord_codigo'];

// Separamos opm_codigo e índice
$partes = explode('_', $codigoCompuesto);
$opm_codigo = $partes[0];
$indice = isset($partes[1]) ? $partes[1] : null;


$resultado = mysql_query("SELECT * FROM bebida INNER JOIN ordenproductomenu ON bebida.beb_codigo=ordenproductomenu.beb_codigo WHERE  ordenproductomenu.opm_codigo = '$opm_codigo' and ordenproductomenu.ord_codigo = '$ord' and bebida.beb_estado=1 and bebida.beb_menu = 1 ");
$moneda = mysql_query("SELECT * FROM variable where var_codigo =1");
$resul=Obtenercodigobebida($opm_codigo);
$datosingredientesproductomenor = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$resul' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1");
$datosingredientesproductomenor2 = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$resul' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1");


$query_datosingredientesproductomenor   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$resul' and ing_control=1 AND ing_stocktotal!='NULL'  ORDER BY ing_stocktotal/ipr_cantidad ASC
LIMIT 1";
$datosingredientesproductomenor  = mysql_query($query_datosingredientesproductomenor , $conexion) or die(mysql_error());
$row_datosingredientesproductomenor  = mysql_fetch_assoc($datosingredientesproductomenor );
$totalRows_datosingredientesproductomenor  = mysql_num_rows($datosingredientesproductomenor );


$query_datosingredientesproductomenorcal   = "SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$resul' and ing_control=1 and  ing_stocktotal<=0";
$datosingredientesproductomenorcal  = mysql_query($query_datosingredientesproductomenorcal , $conexion) or die(mysql_error());
$row_datosingredientesproductomenorcal  = mysql_fetch_assoc($datosingredientesproductomenorcal );
$totalRows_datosingredientesproductomenorcal  = mysql_num_rows($datosingredientesproductomenorcal );


$datosingredientesproductomenoringre = mysql_query("SELECT * FROM ingredienteproducto INNER JOIN ingrediente ON ingredienteproducto.ing_codigo=ingrediente.ing_codigo WHERE beb_codigo='$resul' and ing_control=1 AND ing_stocktotal!='NULL'");
                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 
if(mysql_num_rows($resultado)>0){
while($mostrar = mysql_fetch_array($resultado)){
    echo '<ul class="list show items stated additions"><!-- ngRepeat: addition in additions[sale.id] --><li class="status-new ng-scope " ng-repeat="addition in additions[sale.id]"><ert-pending-addition addition="addition" class="ng-isolate-scope "><div class="item"><div class="incrementer">

 <input onKeyUp="sumatetodo();"   name="orp_cantidad"  id="orp_cantidad"  value="'.$mostrar['opm_cantidad'].'" size="4" class="shy ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-max ng-valid-required " max="99" min="1" ng-model="addition.count" required type="number"  readonly style="
    border-color: #b3e5fc;
    background: #b3e5fc;
    cursor: default;
">
</div><strong class="item-label ng-binding " title="">'.$mostrar['beb_nombre'].'</strong><!-- ngIf: !inputPriceDisabled() --><div ng-if="!inputPriceDisabled()" class="ng-scope " ><span class="symbol"><ert-currency-symbol class="ng-binding ">'.Obtenermonedas($moneda['var_moneda']).'<input id="totalprecio" name="orp_precio"  step="any" class="input price shy ng-pristine   ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required  ng-touched  " max="9999999.99" min="0"  value="'.$mostrar['opm_cantidad']*$mostrar['beb_precio'].'" required="" type="number"  readonly style="
    border-color: #b3e5fc;
    background: #b3e5fc;
    cursor: default;
"><div id="totalstockbeb" style="
    display: none;
">'.$mostrar['beb_stocktotal'].'</div> </ert-currency-symbol> </span></div><!-- end ngIf: !inputPriceDisabled() --><!-- ngIf: inputPriceDisabled() --><a href="javascript:void(0);" id="alternar-respuesta-ej2" class="button-icon button-simple"  title="Activar/Desactivar comentario" ><span class="add-icon icon-linecons-comment" ng-class="{ full: addition.comment }"></span></a> <button class="button-icon button-simple" ert-remove-pending-addition="" title="Cancelar" type="button" onClick="verDetalle2(/cancel/)" id="cierra"><span class="icon icon-x"></span></button></div><div id="respuesta-ej2" style="display:none" class="addition-comment ng-hide " ng-show="showComment"><input name="orp_descripcion" id="orp_descripcion" class="shy ng-pristine  ng-untouched  ng-valid  ng-isolate-scope  ng-empty " autocomplete="off" placeholder="Agrega un comentario aquí...">
 
</div></ert-pending-addition></li></ul><div class="button-container status-new">
<ert-button class="button-action ng-isolate-scope ">


 '.(($mostrar['beb_control']!=0)?($mostrar['beb_stocktotal']!='NULL')?($mostrar['beb_vender']==0)?('<button style="display:none" id="myButtonstock" data-confirmm="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>'.(( ($mostrar['beb_stocktotal']<=0 && !isset ($row_datosingredientesproductomenor['ipr_codigo'])) || ($mostrar['beb_stocktotal']=='NULL' && !isset ($row_datosingredientesproductomenor['ipr_codigo'])))?('<button id="myButtonstock2" data-confirmm="Are you sure you want to delete?" class="button ng-isolate-scope     "><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>'):('<button id="myButton"  class="button ng-isolate-scope     "><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>')).''):('<button id="myButton2" class="button ng-isolate-scope     "><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>'):('<button id="myButton2" class="button ng-isolate-scope     "><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>'):('<button id="myButton2" class="button ng-isolate-scope     "><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>')).'
</ert-button>



<input name="preciazo"  id="preciazo" value="'.$mostrar['beb_precio'].'"  type="hidden">
 '.((isset($mostrar['beb_stocktotal']))?('<input  id="contarstock" name="contarstock" value="'.$mostrar['beb_stocktotal'].'" type="hidden">'):('')).'

 <input type="hidden" name="beb_codigo" id="beb_codigo" value="">
   <input type="hidden" name="beb_codigo" id="beb_codigo" value="'.$mostrar['beb_codigo'].'">
     <input type="hidden" name="opm_codigo" id="opm_codigo" value="'.$opm_codigo.'">
            <input type="hidden" name="beb_vender" id="beb_vender" value="'.$mostrar['beb_vender'].'">
  <input type="hidden" name="mos_tipo" value="1">
  <input type="hidden" name="mos_stockanterior" value="'.$mostrar['beb_stocktotal'].'">
  <input type="hidden" name="mos_diferencia" value="'.$_POST['orp_cantidad'].'">
<input type="hidden" name="mos_control" value="'.$mostrar['beb_control'].'">

    <input type="hidden" name="mos_stockactual" value="'.$mostrar['beb_stocktotal'].'-'.$_POST['orp_cantidad'].'">
';
}
while($mostrarmenoringre2 = mysql_fetch_array($datosingredientesproductomenor2)){
//OBTENGO LOS DATOS DE LOS INGREDIENTES RELACIONADOS A ESTE PRODUCTO
    echo '
  <input type="hidden" id="contarstock" name="contarstock" value="'.intval(@($mostrarmenoringre2['ing_stocktotal']/$mostrarmenoringre2['ipr_cantidad'])).'">
';
}
while($mostrarmenoringre = mysql_fetch_array($datosingredientesproductomenoringre)){
//OBTENGO LOS DATOS DE LOS INGREDIENTES RELACIONADOS A ESTE PRODUCTO
    echo '


    <input type="hidden" name="mos_tipoi" value="1">
  <input type="hidden" name="mos_stockanteriori" value="'.$mostrarmenoringre['ing_stocktotal'].'">
  <input type="hidden" name="ipr_cantidad" value="'.$mostrarmenoringre['ipr_cantidad'].'">
  <input type="hidden" name="ing_codigo" value="'.$mostrarmenoringre['ing_codigo'].'">
  <input type="hidden" name="mos_fecha" value="'.$hoy.'">';
}
}else{
  echo '<div class="_1duaS _3TxTf _3vLIt clearfix"><div class="_2dCI0" title="Mi nombre es Hector"></div><div><div class="_35OVU">Opss!. Hubo un error. Verifique que el producto esté activo o habilitado para Menú Online.</div></div></div>';
}
echo '';
?>

        <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButton2").click(function(){
    $("#myButton2").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButtonstock").click(function(){
    $("#myButtonstock").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButtonstock2").click(function(){
    $("#myButtonstock2").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButtonstock").click(function(){
    $("#myButtonstock").addClass("loading");
  });

});


$(document).ready(function() {
    $('button[data-confirmm]').click(function(ev) {
        var href = $(this).attr('href');


        if (!$('#dataConfirmModall').length) {
            $('body').append('<div class="modal " id="dataConfirmModall" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error al adicionar</strong></div><form name="form" id="forme" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="icon  icon-x  " ng-class="iconClass || &quot;icon-alert&quot;"></div><div class="ng-transclude"><p class="error ng-scope "><strong class="ng-binding ">Sin disponibilidad suficiente.</strong></p><ng-messages for="errors" class="ng-scope   ng-active  "><!-- ngMessage: product_not_available --><p ng-message="product_not_available" class="ng-scope "></p><!-- ngRepeat: error in errors.product_not_available --><div ng-repeat="error in errors.product_not_available" class="ng-binding  ng-scope "><strong class="ng-binding "><?php


$resultados = mysql_query("SELECT beb_nombre FROM bebida  WHERE  beb_codigo = '$resul' ");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['beb_nombre'].'';}?>: </strong><?php

$resultados = mysql_query("SELECT beb_stocktotal FROM bebida  WHERE  beb_codigo = '$resul' ");
while($mostrare = mysql_fetch_array($resultados)){
      echo ''.((isset($mostrare['beb_stocktotal']))?(''.$mostrare['beb_stocktotal'].''):(''.((isset($row_datosingredientesproductomenorcal['ing_codigo']))?(''.intval(@($row_datosingredientesproductomenorcal['ing_stocktotal']/$row_datosingredientesproductomenorcal['ipr_cantidad'])).''):(''.intval(@($row_datosingredientesproductomenor['ing_stocktotal']/$row_datosingredientesproductomenor['ipr_cantidad'])).'')).'')).'';}?> unid.</div><!-- end ngRepeat: error in errors.product_not_available --><p></p><!-- ngMessage: modify_stock_error --></ng-messages></div></div><div class="button-container"><button  name="acepta" class="button button-action ng-isolate-scope "  data-dismiss="modal">Aceptar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModall').find('.modal-body').text($(this).attr('data-confirmm'));
        $('#dataConfirmOKk').attr('href', href);
        $("button[name=acepta]").click(function(){
        $( "#cierra" ).click();

    });
        $('#dataConfirmModall').modal({show:true});
        return false;
    });
});
</script>
<script type="text/javascript">



function sumatetodo(){


var orp_cantidad = document.getElementById("orp_cantidad");
var preciazo = document.getElementById("preciazo");

totalprecio =   parseFloat(orp_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));

var div = document.getElementById("totalstockbeb");
totalstockbeb =  contarstock.value - orp_cantidad.value;
div.innerHTML= totalstockbeb;
if ((totalstockbeb<0)) {

      $('#myButton').remove(); //oculto mediante id
      $('#myButtonstock').show(); //oculto mediante id
      $('#myButtonstock2').remove(); //oculto mediante id

}  else {

      
}


}



$(document).ready(function(){



    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
        if ($('#orp_cantidad').val() != 0)
            //Decrementamos su valor
            $('#orp_cantidad').val(parseInt($('#orp_cantidad').val()) - 1);
          



totalprecio =   parseFloat(orp_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));

var div = document.getElementById("totalstockbeb");
totalstockbeb =  contarstock.value - orp_cantidad.value;
div.innerHTML= totalstockbeb;
if ((totalstockbeb<0)) {

      $('#myButton').remove(); //oculto mediante id
      $('#myButtonstock').show(); //oculto mediante id
   $('#myButtonstock2').remove(); //oculto mediante id
}  else {

      
}

    });

    $('#plus').click(function(){
        //Aumentamos el valor del campo
        $('#orp_cantidad').val(parseInt($('#orp_cantidad').val()) + 1);





totalprecio =   parseFloat(orp_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));




var div = document.getElementById("totalstockbeb");
totalstockbeb =  contarstock.value - orp_cantidad.value;
div.innerHTML= totalstockbeb;
if ((totalstockbeb<0)) {

      $('#myButton').remove(); //oculto mediante id
      $('#myButtonstock').show(); //oculto mediante id
   $('#myButtonstock2').remove(); //oculto mediante id
}  else {

      
}


    });

    $('#enviar').click(function(){    

        var quantity = $('#orp_cantidad').val();        
        var dataString = 'orp_cantidad='+quantity;

        $.ajax({
            type: "POST",
            url: "quantity.php",
            data: dataString,
            success: function(data) {
                $('#result').fadeIn(1000).html(data);
            }
        });
    });    
});


</script>
<script type="text/javascript">
// jQuery
$(document).ready(function(){ 
   $('#alternar-respuesta-ej2').on('click',function(){
      $('#respuesta-ej2').toggle();
   });
});
</script>