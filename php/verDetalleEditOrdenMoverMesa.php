<?php
session_start();
include('conexion.php');


$cod = $_POST['codigo'];
$ord_codigo = $_POST['ord_codigo'];
$sesionid=$_SESSION['MM_IdUsuario'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM orden INNER JOIN mesa ON orden.mes_codigo=mesa.mes_codigo WHERE orden.ord_estado!=1  AND orden.mes_codigo = '$codigo' AND orden.ord_codigo='$ord_codigo' and mesa.cme_codigo!=99");

$datosmesas = mysql_query("SELECT * FROM mesa where cme_codigo!=99 and cme_codigo!=120  ORDER BY mesa.mes_numero ASC");

$datosmesasocupados = mysql_query("SELECT * FROM mesa WHERE mes_estado=0 OR mes_estado=2 and cme_codigo!=99  and cme_codigo!=120");
 $numberOfRows=mysql_num_rows($datosmesasocupados);

 $datosusuariospin = mysql_query("SELECT * FROM mesa INNER JOIN usuario ON mesa.usu_codigo=usuario.usu_codigo WHERE usuario.usu_estado=1 and usuario.rol_codigo!=4 and usuario.usu_pin!='' and usuario.usu_codigo!='$sesionid' and mesa.mes_estado=0 OR mesa.mes_estado=2 and mesa.cme_codigo!=99  and mesa.cme_codigo!=120");
 $numberOfRows3=mysql_num_rows($datosusuariospin);



                  // 17:16:18
$hoy = date("Y/m/d H:i:s"); 

if(mysql_num_rows($resultado)>0){
while($mostrar = mysql_fetch_array($resultado)){
	echo '<div class="ng-scope " id="editamesitaMov"><ert-table-header table="table" class="ng-isolate-scope "><h2 class="'.(($mostrar['mes_estado']==0)?('status-occupied'):('status-payment')).' "><span class="ng-binding ">Mesa '.ObtenerNumeritoMesa($mostrar['mes_codigo']).'</span><ng-transclude></ng-transclude>
</h2></ert-table-header><ert-edit-sale after-cancel="setEditingSale(false)" after-update="setEditingSale(false)" sale="table.sale" class="ng-isolate-scope ">
<section><ul class="list edit">
<li><label class="required"><span>Mover a mesa</span>';
echo '<select name="mes_codigo" id="mes_codigo"  onChange="cambiarmesa()"  required="" class="ng-pristine  ng-untouched  ng-valid  ng-not-empty ng-valid-required ">';

 $mesacod = $mostrar['mes_codigo'];


while($mostrarmesas= mysql_fetch_array($datosmesas)){
     $mescod = $mostrarmesas['mes_codigo'];
   if ($mescod == $mesacod) {

 echo '<option value="'.$mescod.'"  class="ng-binding   " selected="selected">'.ObtenerNumeritoMesa($mescod).'</option>';

      } else {
            echo    '<option value="' . $mescod . '">' . ObtenerNumeritoMesa($mescod) . '</option>';
      }
  }

echo '</select></label><!-- ngIf: merge && cannotFullyMerge() -->
<div class="input-error ng-inactive " id="input-error"></div>

</li></ul><div class="button-container outdent"><ert-button class="button-action ng-isolate-scope ">';



echo '

 '.(($mostrar['mes_estado']==1)?(''):('<button style="display:none" id="myButtonmesamostrarMo" data-confirmMO="Are you sure you want to delete?" class="button button-action" ><ng-transclude><span class="ng-scope ">Mover Venta</span></ng-transclude></button><button style="display:none" id="myButtonmesamostrarMoOM" data-confirm="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Mover Venta</span></ng-transclude></button><button class="button ng-isolate-scope "  type="submit" id="myButtonMove" disabled="disabled"><ng-transclude>Mover Venta</ng-transclude></button>')).'';



echo '</ert-button><ert-button class="button-light ng-isolate-scope " ng-click="onCancel()"><button class="button ng-isolate-scope "  id="cancelmostrarordenmov"><ng-transclude>Cancelar</ng-transclude></button>

</ert-button></div></section></ert-edit-sale>

  <input type="hidden" name="ord_codigo" value="'.$mostrar['ord_codigo'].'" />
   <input type="hidden" name="usu_pin" id="usu_pin" value="" />
     <input type="hidden"  id="usu_codigo" value="" />
  <input type="hidden" name="MM_update" value="formeditordenmovermesa" /></div>
';

}
}else{
  echo '<div class="_1duaS _3TxTf _3vLIt clearfix"><div class="_2dCI0" title="Mi nombre es Hector"></div><div><div class="_35OVU">La mesa a modificar no está vinculada a la orden. Verifica tu conexión de internet o ponte en contacto con el administrador del sistema.</div></div></div>';
}
echo '';
?>

<script>
$(document).ready(function(){
  $("#myButtonMove").click(function(){
    $("#myButtonMove").addClass("loading");
  });

});
$(document).ready(function(){
  $("#myButtonmesamostrarMo").click(function(){
    $("#myButtonmesamostrarMo").addClass("loading");
  });

});




$(document).ready(function() {
    $('button[data-confirm]').click(function(ev) {
        var href = $(this).attr('href');


        if (!$('#dataConfirmModal').length) {
            $('body').append('<ert-dialog caption="Unir mesas" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" on-cancel="onCancelConfirmDialog()"><div class="modal " id="dataConfirmModal" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Unir mesas</strong></div><form name="formeditordenmovermesa" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">La mesa de destino está ocupada. ¿Desea unir las adiciones y personas a la mesa de destino?<p class="error ng-scope ">ADVERTENCIA: Esta operación no se puede deshacer.</p></div></div><div class="button-container"><button  name="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal">Aceptar</button><button name="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModal').find('.modal-body').text($(this).attr('data-confirm'));
        $('#dataConfirmOK').attr('href', href);
         $("button[name=aceptas]").click(function(){
        $( "#myButtonMove" ).click();
      $(".button").removeClass('loading');
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
      
        
    });

        $('#dataConfirmModal').modal({show:true});

        return false;
    });
});

///

$(document).ready(function() {
    $('button[data-confirmMO]').click(function(ev) {
        var href = $(this).attr('href');
        if (!$('#dataConfirmModalMO').length) {
            $('body').append('<ert-dialog caption="PIN de Autorización" class="confirm ng-isolate-scope   " focus="confirmDialogFocus" ng-show="" ><div class="modal " id="dataConfirmModalMO" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding ">Unir mesas con PIN de Autorización </strong></div><form name="formeditordenmovermesa" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude">La mesa de destino está ocupada. ¿Desea unir las adiciones y personas a la mesa de destino?<p class="error ng-scope ">ADVERTENCIA: Esta operación no se puede deshacer.</p></div><div class="ng-transclude"><p class="ng-binding  ng-scope ">Ingrese PIN:</p><ul class="list edit ng-scope "><li><input autofocus class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required   ng-touched  "  required="" type="number" name="usu_pin2" id="usu_pin2" onInput="validarInput()"  pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==8) return false;"></li></ul></div></div><div class="button-container"><button  name="aceptas" id="aceptas" class="button button-action ng-isolate-scope "  data-dismiss="modal" disabled>Aceptar</button><button name="cancel" id="cancel" class="button  button-light" data-dismiss="modal" aria-hidden="true" >Cancelar</button></div></form></div></div></div></div></ert-dialog>');
        } 
        $('#dataConfirmModalMO').find('.modal-body').text($(this).attr('data-confirmMO'));
        $('#dataConfirmOKMO').attr('href', href);
          $('#usu_pin').val('');
      $('#usu_pin2').val('');
         $("button[name=aceptas]").click(function(){
        $( "#myButtonMove" ).click();
      $(".button").removeClass('loading');
  
        
    });
          $("button[name=cancel]").click(function(){
       
      $(".button").removeClass('loading');
      $('.modal').remove();
$('.modal-backdrop').remove();
$('body').removeClass( "modal-open" );
        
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

       $("#cancelmostrarordenmov").click(function() {
            $('#editamesitaMov').remove(); //oculto mediante id
             $('#div-resultseditaordenmovermesa').empty(); //oculto mediante id
  $('#div_resultcarro').toggle();

   });
});
</script>

        <script>
$(document).ready(function(){
  $("#myButtonMove").click(function(){
    $("#myButtonMove").addClass("loading");
  });

});
</script>

<script type="text/javascript" language="javascript">
$(document).ready(function(){
function activarBoton() {
    if(verificar()) {
        myButtonMove.disabled=false;

        $('#input-error').find('span').remove();
       
    }
    else {
        myButtonMove.disabled=true;
          //$( "#input-error" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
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
   
    return true;



}

var myButtonMove = document.getElementById("myButtonMove");
myButtonMove.disabled = true;

var mes_codigo = document.formeditordenmovermesa.mes_codigo;

mes_codigo.onchange = activarBoton;



});
</script>
<script type="text/javascript"> 

//OBTENGO LAS MESAS CUYO USUARIO TIENEN PIN
$(function() {
 var pi = <?php 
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
               if( pi.includes($('#mes_codigo').val())) {
             $('#myButtonmesamostrarMoOM').hide();
          $('#myButtonmesamostrarMo').show();
           //   $('#myButtonMove').hide();  
       
               $('#usu_codigo').val($('#mes_codigo').val());
        } else {
         $('#myButtonmesamostrarMoOM').show();
        $('#myButtonmesamostrarMo').hide();
         // $('#myButtonMove').hide();  
            $('#usu_codigo').val('');

        } 
    });
});
//OBTENGO LAS MESAS CUYO USUARIO TIENEN PIN

//OBTENGO TODAS LAS MESAS CUYO ESTADO ESTA OCUPADO
////VALIDA PINES
$(function() {
 var p = <?php 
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
              $('#myButtonMove').hide();  
               $('#usu_pin').val($('#usu_codigo').val());
        } else {
          $('#myButtonmesamostrarMoOM').hide();
        $('#myButtonmesamostrarMo').hide(); 
           $('#myButtonMove').show(); 
           $('#usu_pin').val('');
        } 
    });
});

//CODIGO PARA DESACTIVAR BOTON CUANDO LA MESA A CAMBIAR ES IGUAL AL DE LA ORDEN
   codmes = "<?php echo $codigo; ?>";//Obtenemos el valor de la mesa
    
    var mes_cod = codmes;
       $('#mes_codigo').change(function(){ 
if( mes_codigo.value===mes_cod ){

myButtonmesamostrarMoOM.disabled = true;
myButtonmesamostrarMo.disabled = true;
myButtonMove.disabled = true;

}
else {
        myButtonmesamostrarMoOM.disabled=false;
        myButtonmesamostrarMo.disabled=false;
        myButtonMove.disabled = false;
         
    }
});
////VALIDA PINES
//OBTENGO TODAS LAS MESAS CUYO ESTADO ESTA OCUPADO

</script>
