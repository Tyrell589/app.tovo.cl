<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM cliente WHERE cliente.cli_codigo='$codigo'");



while($mostrar = mysql_fetch_array($resultado)){
	echo '<a style="display:none"  data-confirmclientes="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></a>';
}

?>


<script>

$(document).ready(function() {
    $('a[data-confirmclientes]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModalclientes').length) {
            $('body').append('<div class="modal " id="dataConfirmModalclientes" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog dialog-guest-details"><div class="dialog-title"><strong class="ng-binding "><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_nombre'].'';}?></strong><button data-dismiss="modal" class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><div class="dialog-content"><ul class="list show"><li><label><span>Nombre </span><strong class="ng-binding "><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_nombre'].'';}?></strong></label></li><li><label><span>Email </span><strong class="ng-binding "><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_email'].'';}?></strong></label></li><li><label><span>Teléfono </span><strong class="ng-binding "><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_telefono'].'';}?></strong></label></li><li><label><span>Dirección </span><strong class="ng-binding "><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_direccion'].' '.$mostrare['cli_numero'].' '.$mostrare['cli_piso'].' '.$mostrare['cli_barrio'].'';}?></strong></label></li><li><label><span>Comentario </span><em class="ng-binding "><?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_comentario'].'';}?></em></label></li></ul></div><div class="button-container"><div class="opposite"><a class="link-portal"  href="clientes.php?recordID=<?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM cliente where cliente.cli_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo ''.$mostrare['cli_codigo'].'';}?>">Ir a vista Clientes</a></div><button class="button ng-isolate-scope " data-dismiss="modal" aria-hidden="true" name="cancelar">Cerrar</button></div></div></div></div></div>');
        } 

        $('#dataConfirmModalclientes').find('.modal-body').text($(this).attr('data-confirmclientes'));
        $('#dataConfirmOKclientes').attr('href', href);
        $('#dataConfirmModalclientes').modal({show:true});
        $("button[name=cancelar]").click(function(){
      $('#dataConfirmModalclientes').remove();
       $("div").removeClass("modal-backdrop");
    });
        return false;
    });
});
</script>