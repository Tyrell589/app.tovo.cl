<?php
session_start();
include('conexion.php');


$cod = $_POST['codigo'];
$ord_codigo = $_POST['ord_codigo'];
$usu_codigo= $_POST['usu_codigo'];
$sesionid=$_SESSION['MM_IdUsuario'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM orden INNER JOIN mesa ON orden.mes_codigo=mesa.mes_codigo WHERE orden.ord_estado!=1  AND orden.mes_codigo = '$codigo' AND orden.ord_codigo='$ord_codigo' ");

$datosusuarios = mysql_query("SELECT usu_codigo FROM usuario where usu_estado=1   and rol_codigo!=4 and  usu_codigo!='$usu_codigo' ORDER BY usuario.usu_login ASC");

$datosclientes = mysql_query("SELECT cli_codigo FROM cliente where  cli_estado=1  ORDER BY cliente.cli_nombre ASC");

$datosusuariospin = mysql_query("SELECT * FROM usuario WHERE usu_estado=1 and rol_codigo!=4 and usu_pin!='' and usu_codigo!='$sesionid'");
 $numberOfRows=mysql_num_rows($datosusuariospin);

                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

if(mysql_num_rows($resultado)>0){
while($mostrar = mysql_fetch_array($resultado)){
	echo '<div class="ng-scope " id="editamesita"><ert-table-header table="table" class="ng-isolate-scope "><h2 ng-class="css()" class="'.(($mostrar['mes_estado']==0)?('status-occupied'):('status-payment')).' "><span class="ng-binding ">Mesa '.ObtenerNumeritoMesa($mostrar['mes_codigo']).'</span><ng-transclude></ng-transclude>
</h2></ert-table-header><ert-edit-sale after-cancel="setEditingSale(false)" after-update="setEditingSale(false)" sale="table.sale" class="ng-isolate-scope "><section>

<ul class="list edit">
<li><div class="label required"><span>Personas</span>
<div class="incrementer"><button  id="min" type="button"><div class="icon icon-minus"></div></button> 
<input name="ord_personas" id="ord_personas"  autofocus ert-focus="focus.onPeople" max="500" min="1"  ng-model="sale.people" required="" type="number" class="ng-pristine    ng-isolate-scope  ng-empty ng-valid-min ng-valid-max ng-invalid ng-invalid-required   ng-touched  " value="'.$mostrar['ord_personas'].'"> 
<button id="plus" type="button"><div class="icon icon-plus"></div></button></div></div><div class="input-error ng-inactive " id="input-error"></div>

</li>';

echo '<li><label><span>Mozo</span><ert-select-items disabled="!canAssignWaiter()" items="::waiters" label="" model="sale.userId" class="ng-isolate-scope ">';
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

echo '</ert-select-items></label></li>

<li><label><span>Comentario</span>

<textarea  name="ord_comentario" id="ord_comentario" ng-maxlength="100" ng-model="sale.comment" class="ng-pristine  ng-untouched  ng-valid  ng-valid-maxlength ">'.$mostrar['ord_comentario'].'</textarea></label><!-- ngIf: editSaleForm.comment.$dirty --></li></ul><div class="button-container outdent"><ert-button class="button-action ng-isolate-scope " disabled="acceptDisabled()" on-click="onAccept()">
     <button style="display:none" id="myButtonmesamostrarO" data-confirm="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Guardar</span></ng-transclude></button>
      <button type="submit" id="myButtonEditaO"   class="button button-action" autocomplete="on" disabled="disabled">
        Guardar
        </button></ert-button><ert-button class="button-light ng-isolate-scope " ><button class="button ng-isolate-scope "  id="cancelmostrarorden" title="Cancelar" type="button"><ng-transclude>Cancelar</ng-transclude></button></ert-button></div></section></ert-edit-sale>

  <input type="hidden" name="ord_codigo" value="'.$mostrar['ord_codigo'].'" />
  <input type="hidden" name="usu_pin" id="usu_pin" value="" />
  <input type="hidden" name="MM_update" id="MM_update" value="formeditorden" /></div>
';

}
}else{
  echo '<div class="_1duaS _3TxTf _3vLIt clearfix"><div class="_2dCI0" title="Mi nombre es Hector"></div><div><div class="_35OVU">La mesa a modificar no está vinculada a la orden. Verifica tu conexión de internet o ponte en contacto con el administrador del sistema.</div></div></div>';
}
echo '';
?>

<script type="text/javascript">
// jQuery mostrar nuevamente la orden lista
$(document).ready(function(){ 

       $("#cancelmostrarorden").click(function() {
            $('#editamesita').empty(); //oculto mediante id
             $('#div-resultseditaorden').empty(); //oculto mediante id
           
  $('#div_resultcarro').toggle();

   });
});
</script>


        <script>
$(document).ready(function(){
  $("#myButtonEditaO").click(function(){
    $("#myButtonEditaO").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButtonmesamostrarO").click(function(){
    $("#myButtonmesamostrarO").addClass("loading");
  });

});



$(document).ready(function() {
    $('button[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');
        if (!$('#dataConfirmModal').length) {
            $('body').append('<ert-dialog caption="PIN de Autorización" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" ><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">PIN de Autorización </strong></div><form name="formeditorden" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="ng-binding  ng-scope ">Ingrese PIN:</p><ul class="list edit ng-scope "><li><input autofocus class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "  required="" type="number" name="usu_pin2" id="usu_pin2" onInput="validarInput()"  pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==8) return false;"></li></ul></div></div><div class="button-container"><button  name="aceptas" id="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal" disabled>Aceptar</button><button name="cancel" id="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
          $('#usu_pin').val('');
      $('#usu_pin2').val('');
         $("button[name=aceptas]").click(function(){
        $( "#myButtonEditaO" ).click();
      $(".button").removeClass('loading');
   
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
            $('.modal').remove();
$('.modal-backdrop').remove();
$('body').removeClass( "modal-open" );
        
    });

        $('#dataConfirmModal').modal({show:true});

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
$(document).ready(function(){
    //Obtenemos el valor del campo nombre
  
         //get value

    $('#min').click(function(){
        //Solo si el valor del campo es diferente de 0
         
        if ($('#ord_personas').val() != 1)
            //Decrementamos su valor
            $('#ord_personas').val(Number($('#ord_personas').val()) - 1);
        var myButtonEditaO = document.getElementById("myButtonEditaO");
myButtonEditaO.disabled = false;
$('#input-error').find('span').remove();

    });

    $('#plus').click(function(){

        //Aumentamos el valor del campo
        $('#ord_personas').val(Number($('#ord_personas').val()) + 1)
        var myButtonEditaO = document.getElementById("myButtonEditaO");
myButtonEditaO.disabled = false;
$('#input-error').find('span').remove();
    });

    
});
</script>
<script type="text/javascript" language="javascript">
$(document).ready(function(){
function activarBoton() {
    if(verificar()) {
        myButtonEditaO.disabled=false;

        $('#input-error').find('span').remove();
       
    }
    else {
        myButtonEditaO.disabled=true;
          $( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
    }
}

function verificar() {
    if( usu_codigo.value==="" )
        return false;
    if( ord_personas.value==="" )
          
        return false;
 if( ord_personas.value==="0" )
          
        return false;
    return true;



}

var myButtonEditaO = document.getElementById("myButtonEditaO");
myButtonEditaO.disabled = true;
var usu_codigo = document.formeditorden.usu_codigo;
var cli_codigo = document.formeditorden.cli_codigo;
var ord_comentario = document.formeditorden.ord_comentario;
var ord_personas = document.formeditorden.ord_personas;
ord_personas.onkeyup = activarBoton;
usu_codigo.onchange = activarBoton;
cli_codigo.onchange     = activarBoton;
ord_comentario.onkeyup  = activarBoton;


});

$(function() {
 var p = <?php 
//OBTENGO LOS DATOS DE LAS USUARIOS CON PIN
//echo ObtenerNombreUsuarioPin(3);
echo '[';
    for ($i=0; $i<$numberOfRows; $i++){
        $mesaocupadita=mysql_fetch_assoc($datosusuariospin);
   $mesaocupadita['usu_codigo'];
        $a = (($i!=0)?',':'') . json_encode($mesaocupadita['usu_codigo']);
        echo $a;
    }
    echo '];';

?>
//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA
    $('#usu_codigo').change(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrarO').show();
              $('#myButtonEditaO').hide();  
             
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarO').hide();
           $('#myButtonEditaO').show();  
            $('#usu_pin').val('');

        } 
    });
    //MUESTRO VALIDA PERSONAS
    $('#ord_personas').keyup(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrarO').show();
              $('#myButtonEditaO').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarO').hide();
           $('#myButtonEditaO').show();  
            $('#usu_pin').val('');

        } 
    });
        //MUESTRO VALIDA CLICK MIN Y PLUS
    $('#min').click(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrarO').show();
              $('#myButtonEditaO').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarO').hide();
           $('#myButtonEditaO').show();  
            $('#usu_pin').val('');

        } 
    });
    $('#plus').click(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrarO').show();
              $('#myButtonEditaO').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarO').hide();
           $('#myButtonEditaO').show();  
            $('#usu_pin').val('');

        } 
    });
      //MUESTRO VALIDA CLICK MIN Y PLUS
    $('#cli_codigo').change(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrarO').show();
              $('#myButtonEditaO').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarO').hide();
           $('#myButtonEditaO').show();  
            $('#usu_pin').val('');

        } 
    });
    $('#ord_comentario').keyup(function(){
               if( p.includes($('#usu_codigo').val())) {
            $('#myButtonmesamostrarO').show();
              $('#myButtonEditaO').hide();  
              //$('#usu_pin').val(this.checked ? 1 : 'puto');
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarO').hide();
           $('#myButtonEditaO').show();  
            $('#usu_pin').val('');

        } 
    });
//MUESTRO ID PARA MODAL CUANDO LA MESA ESTA OCUPADA


});

</script>