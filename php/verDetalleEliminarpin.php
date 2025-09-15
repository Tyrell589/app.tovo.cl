<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM usuario WHERE usuario.usu_codigo='$codigo'");



while($mostrar = mysql_fetch_array($resultado)){
	echo '<a style="display:none" id="myButtonstock" data-confirmdelete="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></a>';
}

?>


<script>

$(document).ready(function() {

    $('a[data-confirmdelete]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModaldelete').length) {
            $('body').append('<div class="modal " id="dataConfirmModaldelete" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding">Eliminar PIN </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form  action="<?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM usuario WHERE usuario.usu_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo 'usuario-deletepin.php?recordID='.$mostrare['usu_codigo'].'';}?>" name="formadiciondelete" id="formadiciondelete" method="POST" novalidate="" class="ng-pristine ng-invalid ng-invalid-required ng-valid-maxlength"><div class="dialog-content"><div class="ng-transclude"><p>Se eliminará el PIN de <?php $cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultadosq = mysql_query("SELECT * FROM usuario WHERE usuario.usu_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultadosq)){ echo ''.$mostrare['usu_nombre'].'';}?></p><p class="ng-binding  ng-scope ">¿Eliminar?</p></div></div><div class="button-container"><button class="button button-action ng-isolate-scope" id="dataConfirmOKdelete" type="submit"  >Aceptar</button> <button name="cancelar" class="button button-light ng-isolate-scope"  data-dismiss="modal">Cancelar</button></div><input type="hidden" name="MM_update" value="formadiciondelete"></div></form></div></div>');
        } 

        $('#dataConfirmModaldelete').find('.modal-body').text($(this).attr('data-confirmdelete'));
        $('#dataConfirmOKdelete').attr('href', href);
        //EMPIEZA VALIDACION DE TEXTO EN BLANCO
         $("button[name=cancelar]").click(function(){
      $('#dataConfirmModaldelete').remove();
       $("div").removeClass("modal-backdrop");
    });
      
var dataConfirmOKdelete = document.getElementById("dataConfirmOKdelete");
dataConfirmOKdelete.disabled = false;

//TERMINA VALIDACION DE TEXTO EN BLANCO
        $('#dataConfirmModaldelete').modal({show:true});
        return false;

    });

});
</script>