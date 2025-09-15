<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM orden WHERE orden.ord_codigo='$codigo' and orden.ord_mostradormenuonline=1");



while($mostrar = mysql_fetch_array($resultado)){
	echo '<a style="display:none" id="myButtonstock" data-confirmacepta="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></a>';
}

?>


<script>

$(document).ready(function() {

    $('a[data-confirmacepta]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModalacepta').length) {
            $('body').append('<div class="modal " id="dataConfirmModalacepta" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="  overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding">Confirmar Pedido   </strong><button class="button-icon button-simple" data-dismiss="modal""><span class="icon icon-x"></span></button></div><form  action="<?php
$cod = $_POST['codigo'];
$_POST['orp_cantidad']=0;
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM orden WHERE orden.ord_codigo='$codigo' and orden.ord_mostradormenuonline=1");
while($mostrare = mysql_fetch_array($resultados)){
    echo 'menu-acepta-mostrador.php?recordID='.$mostrare['ord_codigo'].'&mes_codigo='.$mostrare['mes_codigo'].'';}?>" name="formadicionacepta" id="formadicionacepta" method="POST" novalidate="" class="ng-pristine ng-invalid ng-invalid-required ng-valid-maxlength"><div class="dialog-content"><div class="ng-transclude"><label class="ng-scope ">¿Confirmar pedido?</label><br><br><ul class="list wide edit"><!-- ngIf: sendDeliveryTimeId(sale) --><li ng-if="sendDeliveryTimeId(sale)" class="ng-scope "><label><span>Tiempo de entrega </span><select name="ord_timedelivery" id="ord_timedelivery" class="ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " ><option value=""  class="" selected="selected"></option><option label="10 minutos" value="10">10 minutos</option><option label="20 minutos" value="20">20 minutos</option><option label="30 minutos" value="30">30 minutos</option><option label="40 minutos" value="40">40 minutos</option><option label="50 minutos" value="50">50 minutos</option><option label="1 hora" value="60">1 hora</option><option label="1 hora y media" value="90">1 hora y media</option><option label="2 horas" value="120">2 horas</option><option label="2 horas y media" value="150">2 horas y media</option><option label="3 horas" value="180">3 horas</option><option label="3 horas y media" value="210">3 horas y media</option><option label="4 horas" value="240">4 horas</option><option label="6 horas" value="360">6 horas</option><option label="12 horas" value="720">12 horas</option><option label="24 horas" value="1440">24 horas</option><option label="48 horas" value="2880">48 horas</option></select></label></li><!-- end ngIf: sendDeliveryTimeId(sale) --></ul></div></div><div class="button-container"><button class="button button-action ng-isolate-scope" id="dataConfirmOKacepta" type="submit"  >Aceptar</button> <button name="cancelare" class="button button-light ng-isolate-scope"  data-dismiss="modal">Cancelar</button></div><input type="hidden" name="MM_update" value="formadicionacepta"></div></form></div></div>');
        } 


        $('#dataConfirmModalacepta').find('.modal-body').text($(this).attr('data-confirmacepta'));
        $('#dataConfirmOKacepta').attr('href', href);
        //EMPIEZA VALIDACION DE TEXTO EN BLANCO
         $("button[name=cancelare]").click(function(){
      $('#dataConfirmModalacepta').remove();
       $("div").removeClass("modal-backdrop");
    });
                    $("#dataConfirmOKacepta").click(function(){
    $("#dataConfirmOKacepta").addClass("loading");
    $("button[name=cancelare]").prop( "disabled", true );
  });
        function activarBoton() {
    if(verificar()) {
        dataConfirmOKacepta.disabled=false;

   
    }
    else {
        dataConfirmOKacepta.disabled=true;
              

    }
}
function verificar() {
    if( ord_timedelivery.value==="" )
        return true;
    return true;
}
var dataConfirmOKacepta = document.getElementById("dataConfirmOKacepta");
dataConfirmOKacepta.disabled = false;
var ord_timedelivery = document.formadicionacepta.ord_timedelivery;
ord_timedelivery.onchange  = activarBoton;
//TERMINA VALIDACION DE TEXTO EN BLANCO
        $('#dataConfirmModalacepta').modal({show:true});
        return false;

    });

});
</script>