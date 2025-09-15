<?php

include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM ordenproducto WHERE ordenproducto.orp_codigo='$codigo' and ordenproducto.orp_eliminadoporusuario=0");
$moneda = mysql_query("SELECT * FROM variable where var_codigo =1");



while($mostrar = mysql_fetch_array($resultado)){
	echo '<a style="display:none" id="myButtonstock" data-confirmdeletepadic="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></a>';
}

?>


<script>

$(document).ready(function() {



    $('a[data-confirmdeletepadic]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModaldeletepadic').length) {
            $('body').append('<div class="modal " id="dataConfirmModaldeletepadic" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog dialog-guest-details"><div class="dialog-title"><strong class="ng-binding">Agregar Ingredientes </strong></div><div class="adder" style="margin: 0;" style="margin: -16px -36px;" ><ert-autocomplete class="adder-product autocomplete ng-isolate-scope " focus="focus" placeholder="Buscar ingrediente..." ><input class="input   ng-valid  ng-isolate-scope   ng-dirty   ng-touched           ng-empty   " autofocus id="bsprodsingredientes" name="ingredientes" placeholder="Buscar ingrediente..." autocomplete="off" ><ul ><div class="registros" id="agregaregistrosingredientes"></div>   </ul></ert-autocomplete></div><form method="post" name="forminsertadic" action="<?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM ordenproducto WHERE ordenproducto.orp_codigo='$codigo' and ordenproducto.orp_eliminadoporusuario=0");
while($mostrare = mysql_fetch_array($resultados)){
    echo 'generar-orden.php?recordID='.$mostrare['mes_codigo'].'';}?>"><div id="popover_content_wrapperadic" style="display: block;"><span id="cart_detailsadic"></span></div><div class="registros" id="agrega-registrosadic"></div></form><div class="dialog-content"     style="padding: 16px 18px 0px 18px;"><div class="ng-transclude"><ert-show-sale-items class="sales-view ng-isolate-scope " disable-cancellation="" sale="sale"><ul class="list show items stated additions"><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$registroi = mysql_query("SELECT * FROM adiciones WHERE  orp_codigo='$codigo' and flg_del=1");

if(mysql_num_rows($registroi)>0){
    while($registro2i = mysql_fetch_array($registroi)){
        echo '<li class="ng-scope status-paid"><div class="item"><span class="count ng-binding ">'.$registro2i['adi_cantidad'].'</span><strong class="item-label">'.ObtenerNombreIngrediente($registro2i['ing_codigo']).'</strong> <span class="price ng-binding ">'.(((isset($registro2i['adi_costo']) && $registro2i['adi_costo']!=NULL && (isset($registro2i['adi_costo']) && $registro2i['adi_costo']!=0))?(''.Obtenermonedas($moneda['var_moneda']).''.number_format($registro2i["adi_costo"] , 2, ',', '').''):('-'))).'</span><a href="ingredientesadiciones-eliminar.php?recordID='.$registro2i['adi_codigo'].'&mes_codigo='.ObtenerMesCod($registro2i['orp_codigo']).'"><button class="button-icon button-simple ng-scope  ng-isolate-scope  " ert-can="cancel_additions" ><span class="icon icon-x"></span></button></a></div></li>';
    }
}else{
    echo '';
}?></ul></ert-show-sale-items></div></div><div class="button-container"> <button name="cancelar" id="clear_cartadic" class="button ng-isolate-scope"  data-dismiss="modal">Cancelar</button></div></div></div></div>');
        } 

        $('#dataConfirmModaldeletepadic').find('.modal-body').text($(this).attr('data-confirmdeletepadic'));
        $('#dataConfirmOKdeletepadic').attr('href', href);
     
        //EMPIEZA VALIDACION DE TEXTO EN BLANCO
         $("button[name=cancelar]").click(function(){
      $('#dataConfirmModaldeletepadic').remove();
       $("div").removeClass("modal-backdrop");
    });
          
  $('#bsprodsingredientes').on('keyup',function(){
        var dato = $('#bsprodsingredientes').val();
        var url = 'php/busca_ingredientesadiciones.php';
           var codigo = '<?php echo $codigo;?>';
        $.ajax({
        type:'POST',
        url:url,
        data:'dato='+dato+'&codigo='+codigo,
        success: function(datos){
            $('#agregaregistrosingredientes').html(datos);
            $('#agregaregistrosingredientes').show();
        }
    });
        return false;
    });
function verificar() {



    if( bsprodsingredientes.value==="" )
        return false;
    return true;
}



//TERMINA VALIDACION DE TEXTO EN BLANCO
        $('#dataConfirmModaldeletepadic').modal({show:true});
        return false;
    });
});
//empieza validacion multiprodingre


</script>