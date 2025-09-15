<?php
include('conexion.php');


$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);

$resultado = mysql_query("SELECT * FROM usuario WHERE usuario.usu_codigo='$codigo'");



while($mostrar = mysql_fetch_array($resultado)){
	echo '<a style="display:none" id="myButtonstock2" data-confirmdeletep="Are you sure you want to delete?" class="button ng-isolate-scope     " ><ng-transclude><span class="ng-scope ">Confirmar</span></ng-transclude></a>';
}

?>


<script>

$(document).ready(function() {

    $('a[data-confirmdeletep]').click(function(ev) {
        var href = $(this).attr('href');

        if (!$('#dataConfirmModaldeletep').length) {
            $('body').append('<div class="modal " id="dataConfirmModaldeletep" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="overlay" role="document" style="padding-left: 0!important;"><div class="dialog"><div class="dialog-title"><strong class="ng-binding">Establecer PIN </strong><button class="button-icon button-simple"  data-dismiss="modal"><span class="icon icon-x"></span></button></div><form  action="<?php
$cod = $_POST['codigo'];
$codigo = substr($cod,1,-1);
$resultados = mysql_query("SELECT * FROM usuario WHERE usuario.usu_codigo='$codigo'");
while($mostrare = mysql_fetch_array($resultados)){
    echo 'usuario-crearpin.php?recordID='.$mostrare['usu_codigo'].'';}?>" name="formadiciondeletep" id="formadiciondeletep" method="POST" novalidate="" class="ng-pristine ng-invalid ng-invalid-required ng-valid-maxlength"><div class="dialog-content"><ul class="list edit"><li><label class="required"><span>PIN </span><input class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-pattern   ng-touched  " autofocus  name="usu_pin" id="usu_pin" required="" autocomplete="off" type="text" maxlength="8" ></label><div class="input-error ng-inactive " id="input-errore"></div></li><li><label class="required"><span class="ng-binding ">Reingresar PIN </span><input autocomplete="off" class="secure-text ng-pristine    ng-isolate-scope  ng-empty ng-invalid ng-invalid-required ng-valid-pattern   ng-touched  " name="usu_pin2" id="usu_pin2" required="" type="text" maxlength="8"></label><div class="input-error ng-inactive " id="input-errorep"></div><div class="input-error ng-scope  ng-active " id="mensaje_error" ><span   style="display: block;" class="input-error ng-inactive ">Los valores ingresados no coinciden</span></div></li></ul></div><div class="button-container"><button class="button button-action ng-isolate-scope" id="dataConfirmOKdeletep" type="submit"  >Aceptar</button> <button name="cancelarp"  class="button button-light ng-isolate-scope"  data-dismiss="modal">Cancelar</button></div><input type="hidden" name="MM_update" value="formadiciondeletep"></div></form></div></div>');
        } 

        $('#dataConfirmModaldeletep').find('.modal-body').text($(this).attr('data-confirmdeletep'));
        $('#dataConfirmOKdeletep').attr('href', href);
        //EMPIEZA VALIDACION DE TEXTO EN BLANCO
         $("button[name=cancelarp]").click(function(){
      $('#dataConfirmModaldeletep').remove();
       $("div").removeClass("modal-backdrop");
});


//VALIDACION DE PIN COINCIDEN
$(document).ready(function () {
    $('#mensaje_error').hide();  
});

var cambioDePass = function() {
        var cont = $('#usu_pin').val();
    var cont2 = $('#usu_pin2').val();
    if (cont == cont2) {
        $('#mensaje_error').hide();
        $('#mensaje_error').attr("class", "input-error ng-inactive");

        // $('#usu_pin2').attr("class", "secure-text ng-isolate-scope ng-invalid ng-not-empty ng-dirty ng-valid-parse ng-valid-required ng-invalid-pattern ng-invalid-compare-to   ng-touched  ");
        $('#mensaje_error').show();
        $('#mensaje_error').html("");
         $("#usu_pin2").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
            dataConfirmOKdeletep.disabled = false;
    } else {
         $('#mensaje_error').html("Los valores ingresados no coinciden");
         $("#usu_pin2").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required");  
        $('#mensaje_error').show();

        dataConfirmOKdeletep.disabled = true;
    }
}

$("#usu_pin").on('keyup', cambioDePass);
$("#usu_pin2").on('keyup', cambioDePass);

//fisrt function setInputFilter
function setInputFilter(textbox, inputFilter) {
  ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
    textbox.addEventListener(event, function() {
      if (inputFilter(this.value)) {
        this.oldValue = this.value;
        this.oldSelectionStart = this.selectionStart;
        this.oldSelectionEnd = this.selectionEnd;


      } else if (this.hasOwnProperty("oldValue")) {
        this.value = this.oldValue;
        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);

           $('#input-errore').find('span').remove(); 
               $("#usu_pin").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
          $( "#input-errore" ).append( "<span ng-message='required' class='ng-scope'>Formato inválido</span>" );
            $("#usu_pin").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required"); 
      }
    });
  });
}

//aplicando el filtro
setInputFilter(document.getElementById("usu_pin"), function(value) {
  return /^\d*$/.test(value);

});
//end function setInputFilter
//fisrt function setInputFilter
function setInputFilterr(textbox, inputFilter) {
  ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
    textbox.addEventListener(event, function() {
      if (inputFilter(this.value)) {
        this.oldValue = this.value;
        this.oldSelectionStart = this.selectionStart;
        this.oldSelectionEnd = this.selectionEnd;

            
      } else if (this.hasOwnProperty("oldValue")) {
        this.value = this.oldValue;
        this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
       $('#input-errorep').find('span').remove(); 
               $("#usu_pin2").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
          $( "#input-errorep" ).append( "<span ng-message='required' class='ng-scope'>Formato inválido</span>" );
            $("#usu_pin2").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required"); 
      }
    });
  });
}

//aplicando el filtro
setInputFilterr(document.getElementById("usu_pin2"), function(value) {
  return /^\d*$/.test(value);

});
//end function setInputFilter


//VALIDACION DE PIN COINCIDEN


        function activarBoton() {
    if(verificar()) {
        //dataConfirmOKdeletep.disabled=false;
   $('#input-errore').find('span').remove(); 
               $("#usu_pin").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
   
    }
    else {
        dataConfirmOKdeletep.disabled=true;
                    $( "#input-errore" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
            $("#usu_pin").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required"); 


    }
}

var dataConfirmOKdeletep = document.getElementById("dataConfirmOKdeletep");
dataConfirmOKdeletep.disabled = true;
var usu_pin = document.formadiciondeletep.usu_pin;
usu_pin.onkeyup  = activarBoton;


function verificar() {
    if( usu_pin.value==="" )
        return false;
    return true;
}
        function activarBotone() {
    if(verificare()) {
        //dataConfirmOKdeletep.disabled=false;
   $('#input-errorep').find('span').remove(); 
               $("#usu_pin2").removeClass("ng-dirty ng-valid-parse ng-not-empty ng-valid ng-valid-required");
   
    }
    else {
        dataConfirmOKdeletep.disabled=true;
                    $( "#input-errorep" ).append( "<span ng-message='required' class='ng-scope'>Este campo es obligatorio</span>" );
            $("#usu_pin2").addClass("ng-dirty ng-valid-parse ng-empty ng-invalid ng-invalid-required"); 


    }
}
function verificare() {
    if( usu_pin2.value==="" )
        return false;
    return true;
}


var dataConfirmOKdeletep = document.getElementById("dataConfirmOKdeletep");
dataConfirmOKdeletep.disabled = true;
var usu_pin2 = document.formadiciondeletep.usu_pin2;
usu_pin2.onkeyup  = activarBotone;

//TERMINA DE PIN COINCIDEN




        $('#dataConfirmModaldeletep').modal({show:true});
        return false;

    });

});


</script>

