<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM orden WHERE orden.ord_codigo='$codigo' and orden.ord_mostradormenuonline=1");



while($mostrar = mysql_fetch_array($resultado)){
	echo '<a style="display:none" id="myButtonstock" data-confirmdelete="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></a>';
}

?>


<script>

$(document).ready(function() {

    $('a[data-confirmdelete]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModaldelete').length) {
            $('body').append('<div class="modal " id="dataConfirmModaldelete" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="  overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding">Rechazar Pedido  </strong><button class="button-icon button-simple" data-dismiss="modal""><span class="icon icon-x"></span></button></div><form  action="<?php
$cod = $_POST['codigo'];
$_POST['orp_cantidad']=0;
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM orden WHERE orden.ord_codigo='$codigo' and orden.ord_mostradormenuonline=1");
while($mostrare = mysql_fetch_array($resultados)){
    echo 'menu-delete-mostrador.php?recordID='.$mostrare['ord_codigo'].'&mes_codigo='.$mostrare['mes_codigo'].'';}?>" name="formadiciondelete" id="formadiciondelete" method="POST" novalidate="" class="ng-pristine ng-invalid ng-invalid-required ng-valid-maxlength"><div class="dialog-content"><div class="ng-transclude"><label class="ng-scope ">¿Seguro desea rechazar este pedido?</label><br><br><ul class="list wide edit"><li class="ng-scope "><label><span>Motivo del rechazo </span><select id="ord_textrechazo"  name="ord_textrechazo" class="ng-pristine  ng-untouched  ng-valid  ng-empty "  required="required"><option value="" class="" selected="selected"></option><option label="El local no entrega en la dirección" value="El local no entrega en la dirección">El local no entrega en la dirección</option><option label="Falta de productos para el pedido" value="Falta de productos para el pedido">Falta de productos para el pedido</option><option label="Faltan datos de la dirección" value="Faltan datos de la dirección">Faltan datos de la dirección</option><option label="Hay mucha demanda en el local" value="Hay mucha demanda en el local">Hay mucha demanda en el local</option><option label="Local cerrado" value="Local cerrado">Local cerrado</option><option label="Local próximo a cerrar" value="Local próximo a cerrar">Local próximo a cerrar</option><option label="No hay cadete disponible" value="No hay cadete disponible">No hay cadete disponible</option></select></label></li></ul></div></div><div class="button-container"><button class="button button-action ng-isolate-scope" id="dataConfirmOKdelete" type="submit"  >Aceptar</button> <button name="cancelar" class="button button-light ng-isolate-scope"  data-dismiss="modal">Cancelar</button></div><input type="hidden" name="MM_update" value="formadiciondelete"></div></form></div></div>');
        } 


        $('#dataConfirmModaldelete').find('.modal-body').text($(this).attr('data-confirmdelete'));
        $('#dataConfirmOKdelete').attr('href', href);
        //EMPIEZA VALIDACION DE TEXTO EN BLANCO
         $("button[name=cancelar]").click(function(){
      $('#dataConfirmModaldelete').remove();
       $("div").removeClass("modal-backdrop");
    });
           $("#dataConfirmOKdelete").click(function(){
    $("#dataConfirmOKdelete").addClass("loading");
    $("button[name=cancelar]").prop( "disabled", true );
  });
        function activarBoton() {
    if(verificar()) {
        dataConfirmOKdelete.disabled=false;

   
    }
    else {
        dataConfirmOKdelete.disabled=true;
              

    }
}
function verificar() {
    if( ord_textrechazo.value==="" )
        return true;
    return true;
}
var dataConfirmOKdelete = document.getElementById("dataConfirmOKdelete");
dataConfirmOKdelete.disabled = false;
var ord_textrechazo = document.formadiciondelete.ord_textrechazo;
ord_textrechazo.onchange  = activarBoton;
//TERMINA VALIDACION DE TEXTO EN BLANCO
        $('#dataConfirmModaldelete').modal({show:true});
        return false;

    });

});
</script>
        <script>
$(document).ready(function(){


});

</script>