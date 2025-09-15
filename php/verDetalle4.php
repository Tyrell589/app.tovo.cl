<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM ingrediente INNER JOIN variable WHERE ing_estado!=0 and ing_codigo = '$codigo' ");

echo '';
while($mostrar = mysql_fetch_array($resultado)){
	echo '<ul class="list edit items ingredients"><li class="ng-scope "><div class="item"><strong class="item-label ng-binding ">'.$mostrar['ing_nombre'].' </strong><span class="ng-binding "> </span><input class="measure shy ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-step ng-valid-required " min="0.001" id="ipr_cantidad" name="ipr_cantidad" autofocus required="" step="0.001" type="number"> <span class="symbol ng-binding ">'.ObtenerNombreUnidad($mostrar['uni_codigo']).' </span><button onClick="verDetalle4(/cancel/)" class="button-icon button-simple" ng-click="delProportion(proportion)" tabindex="-1"><span class="icon icon-x"></span></button></div></li>

    </ul>




    <div class="button-container status-new        " ng-show="additions[sale.id].length"><ert-button class="button-action ng-isolate-scope " on-click="onConfirm()"><button id="myButton" class="button ng-isolate-scope     " ert-focus="focus" ng-class="{ loading: inProgress }" ng-click="onButtonClick()" ng-disabled="buttonDisabled()"><ng-transclude><span class="ng-scope ">Guardar</span></ng-transclude></button></ert-button>

  <input type="hidden" name="ing_codigo" id="ing_codigo" value="'.$mostrar['ing_codigo'].'">
';
}
echo '';
?>
        <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});
</script>
<script type="text/javascript">
$(document).ready(function(){
    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
        if ($('#orp_cantidad').val() != 0)
            //Decrementamos su valor
            $('#orp_cantidad').val(parseInt($('#orp_cantidad').val()) - 1);
    });

    $('#plus').click(function(){
        //Aumentamos el valor del campo
        $('#orp_cantidad').val(parseInt($('#orp_cantidad').val()) + 1);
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
   $('#alternar-respuesta-ej1').on('click',function(){
      $('#respuesta-ej1').toggle();
   });
});
</script>