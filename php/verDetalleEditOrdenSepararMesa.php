<?php
session_start();
include('conexion.php');


$cod = $_POST['codigo'];
$ord_codigo = $_POST['ord_codigo'];
$usu_codigo= $_POST['usu_codigo'];
$personas= $_POST['mes_personas'];
$sesionid=$_SESSION['MM_IdUsuario'];

$codigo = substr($cod,1,-1);


$resultado = mysql_query("SELECT * FROM orden INNER JOIN mesa ON orden.mes_codigo=mesa.mes_codigo WHERE orden.ord_estado!=1  AND orden.mes_codigo = '$codigo' AND orden.ord_codigo='$ord_codigo' and mesa.cme_codigo!=99");
 $numberOfRowsw=mysql_num_rows($resultado);

 $resultados = mysql_query("SELECT * FROM orden INNER JOIN mesa ON orden.mes_codigo=mesa.mes_codigo WHERE orden.ord_descuento!=''  and  orden.ord_estado=0 OR orden.ord_descuento!=''  and orden.ord_estado=2");
 $numberOfRowsws=mysql_num_rows($resultados);


$datosusuarios = mysql_query("SELECT usu_codigo FROM usuario where usu_estado=1   and rol_codigo!=4 and  usu_codigo!='$usu_codigo' ORDER BY usuario.usu_login ASC");

$datosclientes = mysql_query("SELECT cli_codigo FROM cliente where  cli_estado=1  ORDER BY cliente.cli_nombre ASC");

$datosmesas = mysql_query("SELECT * FROM mesa where cme_codigo!=99 and cme_codigo!=120  ORDER BY mesa.mes_numero ASC");

$datosmesasocupados = mysql_query("SELECT * FROM mesa WHERE mes_estado=0 OR mes_estado=2 and cme_codigo!=99  and cme_codigo!=120");
 $numberOfRows=mysql_num_rows($datosmesasocupados);

  $datosusuariospin = mysql_query("SELECT * FROM mesa INNER JOIN usuario ON mesa.usu_codigo=usuario.usu_codigo WHERE usuario.usu_estado=1 and usuario.rol_codigo!=4 and usuario.usu_pin!='' and usuario.usu_codigo!='$sesionid' and mesa.mes_estado=0 OR mesa.mes_estado=2 and mesa.cme_codigo!=99  and mesa.cme_codigo!=120");
 $numberOfRows3=mysql_num_rows($datosusuariospin);

//EJECUTAMOS LA CONSULTA DE BUSQUEDA DE PRODUCTOS
// $registro = mysql_query("SELECT * FROM ordenproducto WHERE ordenproducto.ord_codigo='$ord_codigo' and ordenproducto.orp_eliminadoporusuario=0");


// $registro = mysql_query("SELECT * FROM ordenproducto INNER JOIN orden ON ordenproducto.ord_codigo='$ord_codigo' INNER JOIN plato ON ordenproducto.pla_codigo=plato.pla_codigo  and ordenproducto.orp_eliminadoporusuario=0 
// union
// SELECT * FROM ordenproducto INNER JOIN orden ON ordenproducto.ord_codigo='$ord_codigo' INNER JOIN bebida ON ordenproducto.beb_codigo=bebida.beb_codigo  and ordenproducto.orp_eliminadoporusuario=0");

$registro = mysql_query("SELECT   *
    FROM ordenproducto 
    LEFT JOIN bebida 
            ON ordenproducto.beb_codigo = bebida.beb_codigo  LEFT JOIN plato 
            ON ordenproducto.pla_codigo = plato.pla_codigo
            
 WHERE ordenproducto.ord_codigo =  '".$ord_codigo."' and ordenproducto.orp_eliminadoporusuario=0");
$num_rows = mysql_num_rows($registro);


//MUESTRO ERROR CUANDO HAY 2 PRODUCTOS IGUALES EN EL CARRITO DE COMPRAS
$registrototal = mysql_query("SELECT pla_codigo, beb_codigo, COUNT(*) as Total
FROM ordenproducto 
WHERE ord_codigo =  '".$ord_codigo."' and orp_eliminadoporusuario=0 

GROUP BY beb_codigo,pla_codigo HAVING COUNT(*) > 1");

$num_rowss = mysql_num_rows($registrototal);

//echo $num_rowss;
//MUESTRO ERROR CUANDO HAY 2 PRODUCTOS IGUALES EN EL CARRITO DE COMPRAS

$moneda = mysql_query("SELECT var_moneda FROM variable");
//EJECUTAMOS LA CONSULTA DE BUSQUEDA DE PRODUCTOS

date_default_timezone_set(''.ObtenerZonah($moneda['var_timezone']).'');
                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

if(mysql_num_rows($registrototal)==0){

if(mysql_num_rows($resultado)>0){
while($mostrar = mysql_fetch_array($resultado)){
  echo '<div class="ng-scope " id="editamesitamovsep"><ert-table-header table="table" class="ng-isolate-scope "><h2 class="'.(($mostrar['mes_estado']==0)?('status-occupied'):('status-payment')).' "><span class="ng-binding ">Separar Mesa</span><ng-transclude></ng-transclude>
</h2></ert-table-header><ert-edit-sale after-cancel="setEditingSale(false)" after-update="setEditingSale(false)" sale="table.sale" class="ng-isolate-scope ">
<section><ul class="list edit">
<li><label class="required"><span>Mesa</span>';
echo '<select name="mes_codigo" id="mes_codigo"  onChange="cambiarmesa()"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ">';

 $mesacod = $mostrar['mes_codigo'];
  $descuento = $mostrar['ord_descuento'];

while($mostrarmesas= mysql_fetch_array($datosmesas)){
     $mescod = $mostrarmesas['mes_codigo'];
   if ($mescod == $mesacod) {

 echo '<option '.(($mescod==$mesacod)?('disabled'):('')).' value="'.$mescod.'"  class="ng-binding   " selected="selected">'.ObtenerNumeritoMesa($mescod).'</option>';

      } else {
            echo    '<option value="' . $mescod . '">' . ObtenerNumeritoMesa($mescod) . '</option>';
      }
  }

echo '</select></label><!-- ngIf: merge && cannotFullyMerge() -->
<div class="input-error ng-inactive " id="input-error"></div><div class="input-error ng-scope " id="input-errordes"></div>

</li><li><div class="label required"><span>Personas</span>
<div class="incrementer"><button  id="min" type="button"><div class="icon icon-minus"></div></button> 
<input name="ord_personas" id="ord_personas"  autofocus ert-focus="focus.onPeople" max="500" min="1"  ng-model="sale.people" required="" type="number" readonly="readonly" class="ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-valid-max ng-invalid ng-invalid-required   ng-touched  " value="1"> 
<button id="plus" type="button"><div class="icon icon-plus"></div></button></div></div><div class="input-error ng-scope  " id="input-error"></div>

</li>';
echo '<li><div class="label required"><span>Camarero</span><ert-select-items  items="::waiters" label="" class="ng-isolate-scope ">';
echo '<select name="usu_codigo" id="usu_codigo" class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " required="required">';

echo '<option value="'.$mostrar['usu_codigo'].'" class="ng-binding   " selected="selected">'.ObtenerNombreUsuario($mostrar['usu_codigo']).'</option>';

    // if (ObtenerNombreRol($usu_codigo) == "1" or ObtenerNombreRol($usu_codigo) == "2") {
while($mostrarusuarios = mysql_fetch_array($datosusuarios)){
   

          echo'<option value="'.$mostrarusuarios['usu_codigo'].'" class="ng-binding   ">'.ObtenerNombreUsuario($mostrarusuarios['usu_codigo']).'</option>';
      
  // }
 } 

echo '</select>';
echo '</ert-select-items></label></li>';
echo '<li><label><span>Cliente</span><ert-select-items items="::guests" model="sale.guestId" class="ng-isolate-scope ">';
echo '<select class="input ng-pristine  ng-untouched  ng-valid  ng-empty ng-valid-required " name="cli_codigo" id="cli_codigo" "><option ng-show="model" value="" class="ng-binding"  ></option>';
 $clientecod = $mostrar['cli_codigo'];


while($mostrarclientes = mysql_fetch_array($datosclientes)){
     $clicod = $mostrarclientes['cli_codigo'];
   if ($clicod == $clientecod) {

 echo '<option value="'.$clicod.'"  class="ng-binding   " selected="selected">'.ObtenerNombresClient($clicod).'</option>';

      } else {
            echo    '<option value="' . $clicod . '">' . ObtenerNombresClient($clicod) . '</option>';
      }
  }

echo '</select>';



echo '</ul><section></section>';


echo '<div class="dialog-content">
   <h3><span class="ng-binding ">Adiciones</span></h3><ul class="list edit items stated additions">';
if(mysql_num_rows($registro)>0){
    while($registro2 = mysql_fetch_array($registro)){
 echo '
      <li class="addition ng-scope " ng-class="{ active: addition.selected, &quot;status-paid&quot;: addition.paid, &quot;no-clickable&quot;: addition.paid }" ng-repeat="addition in sale.additions | filter: { canceled: &quot;!true&quot; }">
         <div class="item">
           
            <ert-number-select max="addition.count" min="0" model="addition.selected" ng-hide="addition.paid" class="ng-isolate-scope ">
               <div class="incrementer">
                  <button id="minus'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'"  type="button">
                     <div class="icon icon-minus"></div>
                  </button>
                  <input readonly="readonly"  class="shy ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-min ng-valid-max ng-valid-required " name="orp_cantidad[]"  id="cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'"   size="4"   value="0" type="number" > 
                  <button id="plusti'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'"  type="button">
                     <div class="icon icon-plus"></div>
                  </button>
               </div>
            </ert-number-select>
            <strong class="item-label ng-binding ">'.((($registro2['pla_codigo']!="" && $registro2['beb_codigo']=="")?(''.ObtenerNombreProducto($registro2['pla_codigo']).''):(''))).'
'.((($registro2['beb_codigo']!="" && $registro2['pla_codigo']=="")?(''.ObtenerNombreBebida($registro2['beb_codigo']).''):(''))).'</strong><span class="price ng-binding ">'.Obtenermonedas($moneda['var_moneda']).''.number_format(($registro2['pla_codigo']!='' && $registro2['beb_codigo']=='' )?(''.$registro2['orp_precio'].''):((''.$registro2['orp_precio']).''), 2, ',', '.').'</span>
         </div>
      </li>';

echo '<input type="hidden" name="beb_codigo[]" value="'.(((isset($registro2['beb_codigo']))?(''. $registro2["beb_codigo"].''):(''))).'">
   <input type="hidden" name="pla_codigo[]"  value="'.(((!isset($registro2['beb_codigo']))?(''. $registro2["pla_codigo"].''):(''))).'">

<input type="hidden" name="beb_vender[]"  value="'.(((isset($registro2['beb_codigo']))?(''.$registro2['beb_vender'].''):(''))).'">
<input type="hidden" name="pla_vender[]"  value="'.(((!isset($registro2['beb_codigo']))?(''.$registro2['pla_vender'].''):(''))).'">
<input type="hidden" name="mos_stockanterior[]" value="'.(((isset($registro2['beb_codigo']))?(''.$registro2['beb_stocktotal'].''):(''.$registro2['pla_stocktotal'].''))).'">
<input type="hidden" name="mos_control[]" value="'.(((isset($registro2['beb_codigo']))?(''.$registro2['beb_control'].''):(''.$registro2['pla_control'].''))).'">
<input type="hidden" name="orp_fechaagregado[]" value="'.$hoy.'">

<input type="hidden" name="ord_codigo[]" value="'.$ord_codigo.'">
<input type="hidden" name="orp_precio[]" value="'.number_format(($registro2['pla_codigo']!='' && $registro2['beb_codigo']=='' )?(''.$registro2['pla_precio'].''):((''.$registro2['beb_precio']).''), 2, ',', '.').'">
<input type="hidden" name="orp_estado[]" value="0">
<input type="hidden" name="mos_tipo[]" value="1">
<input type="hidden" name="mos_fecha[]" value="'.$hoy.'">
<input type="hidden" name="descuento" value="'.$descuento.'">
';
      

  echo '<script type="text/javascript">
//OBTIENE TODOS LOS DATOS DE LOS PRODUCTOS BEBIDAS Y PLATOS
$(document).ready(function(){
    //Obtenemos el valor del campo nombre
  
         //get value

    $("#minus'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").click(function(){
        //Solo si el valor del campo es diferente de 0
         
        if ($("#cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").val() != 0)
            //Decrementamos su valor
            $("#cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").val(Number($("#cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").val()) - 1);
        var myButton = document.getElementById("myButton");
//myButton.disabled = false;
$("#input-error").find("span").remove();

    });

    $("#plusti'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").click(function(){
      //Validacion de cantoidad de personas



  cantper =  "'.(((isset($registro2['beb_codigo']))?(''):(''))).''. $registro2["orp_cantidad"].'";
if ($("#cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").val() < cantper  )

        //Aumentamos el valor del campo
        $("#cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").val(Number($("#cantidad'.(((isset($registro2['beb_codigo']))?('b'):(''))).''. $registro2["beb_codigo"].''.(((isset($registro2['pla_codigo']))?('p'):(''))).''. $registro2["pla_codigo"].'").val()) + 1);
        var myButton = document.getElementById("myButton");
//myButton.disabled = false;
$("#input-error").find("span").remove();

    });
});
</script>';

}
 }
else{
    echo '<input type="hidden" name="nada_item" value="'.$ord_codigo.'">';
}


echo '</ul></div><div class="button-container outdent"><ert-button class="button-action ng-isolate-scope ">';





echo '

 '.(($mostrar['mes_estado']==1)?(''):('<button style="display:none" id="myButtonmesamostrarMoSep" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Aceptar</span></ng-transclude></button><button style="display:none" id="myButtonmesamostrarMoOMSep" data-confirmSep="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Aceptar</span></ng-transclude></button><button class="button ng-isolate-scope "  type="submit" name="formeditordensepararmesa" id="myButton" disabled="disabled"><ng-transclude>Aceptar</ng-transclude></button>')).'




';



echo '</ert-button><ert-button class="button-light ng-isolate-scope " ng-click="onCancel()"><button class="button ng-isolate-scope "  id="cancelmostrarordensep"><ng-transclude>Cancelar</ng-transclude></button>

</ert-button></div></section></ert-edit-sale>
 <input type="hidden" name="usu_pin" id="usu_pin" value="" /></div>
  

';


}
}else{
  echo '<div class="_1duaS _3TxTf _3vLIt clearfix"><div class="_2dCI0" title="Mi nombre es Hector"></div><div><div class="_35OVU">Error desconocido. Verifica tu conexión de internet o ponte en contacto con el administrador del sistema.</div></div></div>';
}
}else{
  echo '<div class="ng-scope " id="editamesitamovsep"><ert-table-header table="table" class="ng-isolate-scope "><h2 class=""><span class="ng-binding ">Error</span><ng-transclude></ng-transclude>
</h2></ert-table-header><ert-edit-sale after-cancel="setEditingSale(false)" after-update="setEditingSale(false)" sale="table.sale" class="ng-isolate-scope ">
<section><div class="ng-scope " id="editamesitamovsep"><ert-table-header table="table" class="ng-isolate-scope "><div class="_1duaS _3TxTf _3vLIt clearfix"><div class="_2dCI0" title="Mi nombre es Hector"></div><div><div class="_35OVU">Tienes uno o más productos duplicados en el carrito de pedidos. Elimina los registros duplicados y vuelve a internarlo.</div></div></div> </ert-button><ert-button class="button-light ng-isolate-scope " ng-click="onCancel()"><button class="button ng-isolate-scope "><ng-transclude>Volver</ng-transclude></button>

</ert-button></div></section></ert-edit-sale></div>';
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
  $("#myButtonmesamostrarMoOMSep").click(function(){
    $("#myButtonmesamostrarMoOMSep").addClass("loading");
  });

});




$(document).ready(function() {
    $('button[data-confirmSep]').click(function(ev) {
        var href = $(this).attr('href');


        if (!$('#dataConfirmModalSep').length) {
            $('body').append('<ert-dialog caption="Unir mesas" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModalSep" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Unir mesas</strong></div><form name="formeditordensepararmesa" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">La mesa de destino está ocupada, las adiciones seleccionadas se agregarán a las presentes en esa mesa.<p class="error ng-scope ">ADVERTENCIA: Esta operación no se puede deshacer.</p></div></div><div class="button-container"><button  name="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal">Aceptar</button><button name="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModalSep').find('.modal-body').text($(this).attr('data-confirmSep'));
        $('#dataConfirmOKSep').attr('href', href);
         $("button[name=aceptas]").click(function(){
        $( "#myButton" ).click();
      $(".button").removeClass('loading');
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
            $('.modal').remove();
$('.modal-backdrop').remove();
$('body').removeClass( "modal-open" );
        
    });

        $('#dataConfirmModalSep').modal({show:true});

        return false;
    });
});

///

$(document).ready(function() {
    $('button[data-confirmMO]').click(function(ev) {
        var href = $(this).attr('href');
        if (!$('#dataConfirmModalMO').length) {
            $('body').append('<ert-dialog caption="PIN de Autorización" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" ><div class="modal " id="dataConfirmModalMO" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Unir mesas con PIN de Autorización </strong></div><form name="formeditordensepararmesa" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">La mesa de destino está ocupada. ¿Desea unir las adiciones y personas a la mesa de destino?<p class="error ng-scope ">ADVERTENCIA: Esta operación no se puede deshacer.</p></div><div class="ng-transclude"><p class="ng-binding  ng-scope ">Ingrese PIN:</p><ul class="list edit ng-scope "><li><input autofocus class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "  required="" type="number" name="usu_pin2" id="usu_pin2" onInput="validarInput()"  pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==8) return false;"></li></ul></div></div><div class="button-container"><button  name="aceptas" id="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal" disabled>Aceptar</button><button name="cancel" id="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModalMO').find('.modal-body').text($(this).attr('data-confirmMO'));
        $('#dataConfirmOKMO').attr('href', href);
          $('#usu_pin').val('');
      $('#usu_pin2').val('');
         $("button[name=aceptas]").click(function(){
        $( "#myButton" ).click();
      $(".button").removeClass('loading');
   
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
      
        
    });

        $('#dataConfirmModalMO').modal({show:true});

        return false;
    });
});

function validarInput() {
  document.getElementById("aceptas").disabled = !document.getElementById("usu_pin2").value.length;
// valida texto de pin y lo coloca en el texto pin original
  var txtAltura = document.getElementById('usu_pin2');
txtAltura.addEventListener('keyup', () =>{
    var txtValor = txtAltura.value;
    document.getElementById('usu_pin').value = txtValor;
// valida texto de pin y lo coloca en el texto pin original
});

}

</script>


<script type="text/javascript">
// jQuery mostrar nuevamente la orden lista
$(document).ready(function(){ 

       $("#cancelmostrarordensep").click(function() {
            $('#editamesitamovsep').remove(); //oculto mediante id
             $('#div-resultseditaordensepararmesa').empty(); //oculto mediante id
  $('#div_resultcarro').toggle();

   });
});
</script>

        <script>
$(document).ready(function(){
  $("#myButton").click(function(){
    $("#myButton").addClass("loading");
  });

});
</script>
<script type="text/javascript">
$(document).ready(function(){
    //Obtenemos el valor del campo nombre
  
         //get value

    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
         
        if ($('#ord_personas').val() != 1)
            //Decrementamos su valor
            $('#ord_personas').val(Number($('#ord_personas').val()) - 1);
        var myButton = document.getElementById("myButton");
//myButton.disabled = false;
$('#input-error').find('span').remove();

    });

    $('#plus').click(function(){
      //Validacion de cantoidad de personas



  cantper =  "<?php echo $personas; ?>";
if ($('#ord_personas').val() < cantper -1 )

        //Aumentamos el valor del campo
        $('#ord_personas').val(Number($('#ord_personas').val()) + 1);
        var myButton = document.getElementById("myButton");
//myButton.disabled = false;
$('#input-error').find('span').remove();




    });

    
});
</script>
<script type="text/javascript" language="javascript">
$(document).ready(function(){
function activarBoton() {
    if(verificar()) {
        myButton.disabled=false;

        $('#input-error').find('span').remove();
       
    }
    else {
        myButton.disabled=true;
          $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
    }
}

function verificar() {
   mes = "<?php echo $codigo; ?>";
    //Obtenemos el valor del campo nombre
    var mes_codigo2 = mes;

    if( mes_codigo.value==="" )
        return false;
    if( mes_codigo.value===mes_codigo2 )
        return false;
       if( usu_codigo.value==="" )
        return false;
    if( ord_personas.value==="" )
          
        return false;
 if( ord_personas.value==="0" )
          
        return false;
    return true;



}

var myButton = document.getElementById("myButton");
myButton.disabled = true;

var mes_codigo = document.formeditordensepararmesa.mes_codigo;
var ord_personas = document.formeditordensepararmesa.ord_personas;
var usu_codigo = document.formeditordensepararmesa.usu_codigo;
var cli_codigo = document.formeditordensepararmesa.cli_codigo;


mes_codigo.onchange = ord_personas.onchange  = activarBoton;
//mes_codigo.onchange = ord_personas.onkeyup  = activarBoton;

//usu_codigo.onchange = activarBoton;
//cli_codigo.onchange     = activarBoton;



});
</script>
<script type="text/javascript"> 




//OBTENGO LAS MESAS CUYO USUARIO TIENEN PIN
$(function() {
 var piii = <?php 
echo '[';
    for ($ia=0; $ia<$numberOfRows3; $ia++){
        $mesaocupadita3=mysql_fetch_assoc($datosusuariospin);
   $mesaocupadita3['mes_codigo'];
        $aa = (($ia!=0)?',':'') . json_encode($mesaocupadita3['mes_codigo']);
        echo $aa;
    }
    echo '];';

?>
//MUESTRO ID PARA MODAL EL USUARIO DE LA MESA ORIGEN
    $('#mes_codigo').change(function(){
               if( piii.includes($('#mes_codigo').val())) {
             $('#myButtonmesamostrarMoOMSep').hide();
          $('#myButtonmesamostrarMoSep').show();
           //   $('#myButtonMove').hide();  
              // $('#usu_codigo').val($('#mes_codigo').val());
        } else {
         $('#myButtonmesamostrarMoOMSep').show();
        $('#myButtonmesamostrarMoSep').hide();
         // $('#myButtonMove').hide();  
           // $('#usu_codigo').val('');

        } 
    });
});
//OBTENGO LAS MESAS CUYO USUARIO TIENEN PIN

//OBTENGO TODAS LAS MESAS CUYO ESTADO ESTA OCUPADO
////VALIDA PINES


$(function() {

 var p = <?php 


//OBTENGO LOS DATOS DE LAS MESAS OCUPADAS

echo '[';
    for ($i=0; $i<$numberOfRows; $i++){
        $mesaocupadita=mysql_fetch_assoc($datosmesasocupados);
   $mesaocupadita['mes_codigo'];
        $a = (($i!=0)?',':'') . json_encode($mesaocupadita['mes_codigo']);
        echo $a;
    }
    echo '];';

?>

//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA
    $('#mes_codigo').change(function(){
               if( p.includes($('#mes_codigo').val())) {
           // $('#myButtonmesamostrarMoOM').show();
              $('#myButton').hide();  
             //  $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarMoOMSep').hide();
        $('#myButtonmesamostrarMoSep').hide(); 
           $('#myButton').show(); 
          // $('#usu_pin').val('');
        } 
    });
});

//CODIGO PARA DESACTIVAR BOTON CUANDO LA MESA A CAMBIAR ES IGUAL AL DE LA ORDEN
   codmes = "<?php echo $codigo; ?>";//Obtenemos el valor de la mesa
    
    var mes_cod = codmes;
       $('#mes_codigo').change(function(){ 
if( mes_codigo.value===mes_cod ){

myButtonmesamostrarMoOMSep.disabled = true;

}
else {
        myButtonmesamostrarMoOMSep.disabled=false;
         
    }
});



$(function() {

 var pii = <?php 


//OBTENGO LOS DATOS DE LAS MESAS que tienen descuentos

echo '[';
    for ($ia=0; $ia<$numberOfRowsws; $ia++){
        $mesaocupaditades=mysql_fetch_assoc($resultados);
   $mesaocupaditades['mes_codigo'];
        $aa = (($ia!=0)?',':'') . json_encode($mesaocupaditades['mes_codigo']);
        echo $aa;
    }
    echo '];';

?>

//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA
    $('#mes_codigo').change(function(){
               if( pii.includes($('#mes_codigo').val())) {
            // $('#myButtonmesamostrar').show();
            //   $('#myButton').hide();  
              myButtonmesamostrarMoOMSep.disabled=true;
               myButtonmesamostrarMoSep.disabled=true;
              myButton.disabled=true; 
              $( "#input-errordes" ).append( "<span ng-message='required' class='ng-scope'>No se puede unir esta mesa a una ya ocupada porque alguna de las dos tiene descuentos activos. Debe eliminarlos primero.</span>" );
        } else {
          // $('#myButtonmesamostrar').hide();
          //  $('#myButton').show();  
           myButtonmesamostrarMoOMSep.disabled=false;
            myButtonmesamostrarMoSep.disabled=false;
              myButton.disabled=false;
          $('#input-errordes').find('span').remove();
        } 

});
});



</script>
