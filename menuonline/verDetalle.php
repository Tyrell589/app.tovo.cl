<?php

if (isset($_POST['codigo'])){
include('../php/conexion.php');


$cod = $_POST['codigo'];
$_POST['opm_cantidad']=0;
$codigo = substr($cod,1,-1);
$resultado = mysql_query("SELECT * FROM bebida INNER JOIN variable WHERE beb_menu=1 and beb_codigo = '$codigo' ");

                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

if(mysql_num_rows($resultado)>0){
while($mostrar = mysql_fetch_array($resultado)){
    echo '<div class="addition"><div class="quantity"> <input onKeyUp="sumatetodo();"   name="opm_cantidad"  id="opm_cantidad"  value="1" size="4" class="shy ng-pristine  ng-untouched  ng-valid  ng-valid-min ng-valid-max ng-valid-required " max="99" min="1" readonly="readonly" ng-model="addition.count" required type="number" style="
    border: 0px solid #fff;
    background-color: #fff;
    font-size: 17px;
    color: #37394f;
    line-height: 1.45rem;
        font-weight: 700;
"></div><div class="details"><span>'.$mostrar['beb_nombre'].'</span><span class="description"></span></div><div class="buttons"><a  id="min" class="btn btn--minus btn--minus--sm"></a><a id="plus" class="btn btn--plus btn--plus--sm"></a></div><div class="pricing"><span class="precios">'.$mostrar['var_moneda'].'</span>&nbsp;<span><input style="
    
    border: 0px solid #fff;
    background-color: #fff;
    font-size: 15px;
    font-weight: 700;
    color: #37394f;
    " id="totalprecio"  readonly="readonly" name="opm_precio"  step="any"class="input price shy ng-pristine   ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required  ng-touched  " max="9999999.99" min="0"  value="'.$mostrar['beb_precio'].'" required="" type="number"></span></div><!----><textarea name="opm_descripcion" id="opm_descripcion" rows="1" placeholder="Comentario" maxlength="255" class="ng-untouched ng-pristine ng-valid"></textarea><app-sub-items-select><!----></app-sub-items-select></div>
<div class="navigation">
<button  id="myButton" class="btn" ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></button>
<button class="btncancel" title="Cancelar" type="button" onclick="verDetalle(/cancel/)" id="cierras">Cancelar</button>
</div>


<input name="preciazo"  id="preciazo" value="'.$mostrar['beb_precio'].'"  type="hidden">

   <input type="hidden" name="beb_codigo" id="beb_codigo" value="'.$mostrar['beb_codigo'].'">
              <input type="hidden" name="MM_insert" value="form1">
';
}
}else{
  echo '<p>Cuando agregues productos se verán aquí.</p>';
}
echo '';

}
?>

        <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});

</script>
<script type="text/javascript">



function sumatetodo(){


var opm_cantidad = document.getElementById("opm_cantidad");
var preciazo = document.getElementById("preciazo");

totalprecio =   parseFloat(opm_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));



}



$(document).ready(function(){




    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
        if ($('#opm_cantidad').val() != 1)
            //Decrementamos su valor
            $('#opm_cantidad').val(parseInt($('#opm_cantidad').val()) - 1);
          



totalprecio =   parseFloat(opm_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));


    });

    $('#plus').click(function(){
        //Aumentamos el valor del campo
        $('#opm_cantidad').val(parseInt($('#opm_cantidad').val()) + 1);





totalprecio =   parseFloat(opm_cantidad.value) * parseFloat(preciazo.value);
div= parseFloat(totalprecio).toFixed(2);
var div = document.getElementById("totalprecio").setAttribute('value', parseFloat(totalprecio).toFixed(2));





    });

    $('#enviar').click(function(){    

        var quantity = $('#opm_cantidad').val();        
        var dataString = 'opm_cantidad='+quantity;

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