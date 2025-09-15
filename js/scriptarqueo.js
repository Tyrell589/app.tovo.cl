$(document).ready(function(){
    //getdeails será nuestra función para enviar la solicitud ajax
    var getdetails = function(id){
        return $.getJSON( "getDataArqueoFinal.php", { "id" : id });
    }
    var getdetailsproductos = function(id){
        return $.getJSON( "getDataTicketArqueo.php", { "id" : id });
    }

               
        
    //al hacer click sobre cualquier elemento que tenga el atributo data-user.....
    $('#btnImprimirarqueo').click(function(e){

        //Detenemos el comportamiento normal del evento click sobre el elemento clicado
        e.preventDefault();
        //Mostramos texto de que la solicitud está en curso
        $("#response-container").html("<p>Buscando...</p>");



        //this hace referencia al elemento que ha lanzado el evento click
        //con el método .data('user') obtenemos el valor del atributo data-user de dicho elemento y lo pasamos a la función getdetails definida anteriormente
        getdetails($(this).data('orden'))   

        .done( function( response ) {
            //done() es ejecutada cuándo se recibe la respuesta del servidor. response es el objeto JSON recibido

            if( response.success ) {


                var output = "<h1>" + response.data.message + "</h1>";
                //recorremos cada usuario
                $.each(response.data.users, function( key, value ) {
                    output += "<h2>Numero de la orden " + value['arq_codigo'] + "</h2>";
                    //recorremos los valores de cada usuario
                    $.each( value, function ( userkey, uservalue) {
                        output += '<ul>';
                        output += '<li>' + userkey + ': ' + uservalue + "</li>";
                        output += '</ul>';
                    });




//console.log(JSON.stringify(response));


   //Empieza a imprimir    
const RUTA_API = "http://localhost:8000";
const $estado = document.querySelector("#estado"),
    $nombreImpresora = document.querySelector("#nombre"),
        $nombremesas = document.querySelector("#nombremesas"),
        $nombreusucre = document.querySelector("#nombreusucre"),
        $nombreusucie = document.querySelector("#nombreusucie"),
     $mensajearqueo = document.querySelector("#mensajearqueo"),
    //$mensajecomanda = document.querySelector("#mensajecomanda"),
//$mensajetotal = document.querySelector("#mensajetotal"),
    $btnLimpiarLog = document.querySelector("#btnLimpiarLog"),
    $btnImprimircomanda = document.querySelector("#btnImprimircomanda");



const loguear = texto => $estado.textContent += (new Date()).toLocaleString() + " " + texto + "\n";
const limpiarLog = () => $estado.textContent = "";

$btnLimpiarLog.addEventListener("click", limpiarLog);



  //var  newDatev = date("d/m/Y H:i:s", strtotime(value['ord_fecha']));
  //  let nombreImpresora =  "" +value['imp_nombre']+  "";
     nombreImpresora = $nombreImpresora.value
     nombremesas = $nombremesas.value;
     mensajearqueo = $mensajearqueo.value;
  nombreusucre = $nombreusucre.value;
   nombreusucie = $nombreusucie.value;
    if(!nombreImpresora || !mensajearqueo) return;

    let impresora = new Impresora(RUTA_API);
     impresora.setAlign("left");
    impresora.write("Arqueo de Caja: # "+value['arq_codigo']+  "\n");
      //formatea fecha de la orden
var dateString = "" +value['arq_fechaapertura']+  "";
var dateStringhora = "" +value['arq_hora']+  "";
console.log(moment(dateStringhora).format('HH:mm:ss'));
console.log(moment(dateString).format('DD/MM/YYYY'));
impresora.write("Hora de Apertura: "+moment(dateString).format('DD/MM/YYYY')+" "+dateStringhora+"\n");
  impresora.write("Creado por: "+nombreusucre+"\n");
   //formatea fecha de la orden
var dateStrings = "" +value['arq_fechacierre']+  "";
console.log(moment(dateStrings).format('DD/MM/YYYY HH:mm:ss'));
impresora.write("Hora de Cierre: "+moment(dateStrings).format('DD/MM/YYYY HH:mm:ss')+"\n");
  impresora.write("Cerrado por: "+nombreusucie+"\n");
      impresora.write("\n");
     if(typeof(value['arq_comentario']) != "undefined" && value['arq_comentario'] !== null) {
            impresora.write("Comentario: "+value['arq_comentario']+"\n");
  impresora.write("\n");
}
       
         impresora.setAlign("left");
  impresora.write("Monto Inicial: "+number_format(value['arq_montoinicial'], 2, ",", ".")+"\n");
         impresora.write("\n");
    impresora.write(mensajearqueo);
  impresora.write("Estimado en Caja: "+number_format(value['arq_monto'], 2, ",", ".")+"\n");
    impresora.write("Real en Caja: "+number_format(value['arq_real'], 2, ",", ".")+"\n");
        impresora.write("Diferencia: "+number_format(value['arq_diferencia'], 2, ",", ".")+"\n");
 impresora.write("\n");
  //  impresora.cut();
    impresora.cutPartial(); // Pongo este y también cut porque en ocasiones no funciona con cut, solo con cutPartial
    impresora.imprimirEnImpresora(nombreImpresora)
        .then(valor => {
            loguear("Al imprimir: " + valor);
        });

    });
                
                //Actualizamos el HTML del elemento con id="#response-container"
                $("#response-container").html(output);


                //valido si exiten impresoras registradas sino muestro error
                          if(nombreImpresora){
                     //console.log(response);
          console.log("Se imprimió en "+nombreImpresora+"");          
var href = $(this).attr('href');

        if (!$('#dataConfirmModalok').length) {
            $('body').append('<ert-toast close="true" show="showUpdatedStatusToast" type=""success"" undo-action="undoUpdateItemToNextStatus" class="ng-isolate-scope "><div class="toast ng-scope   " id="toast"><div class="toast-content success " ><p class="toast-text ng-binding ">Se imprimió correctamente en la impresora</p><div class="toast-actions"><a class="link ng-binding " ng-show="showUndoButton">' + nombreImpresora + '.</a></div></div></div></ert-toast>');

$(document).ready(function() {
    setTimeout(function() {
        $(".toast").fadeOut(1500);
    },3000);
 
});


        } 
        $('#dataConfirmModalok').find('.modal-body').text($(this).attr('data-confirme'));
        $('#dataConfirmOKok').attr('href', href);
        $('#dataConfirmModalok').modal({show:true});
        return false;    
//$('#impresion').addClass(("hidden"), 3000);


                   }else{
                       var href = $(this).attr('href');
console.log("No se ha podido obtener la información de la impresora");
        if (!$('#dataConfirmModalerror').length) {
            $('body').append('<div class="modal " id="dataConfirmModalerror" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay " role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="error ng-scope ">Verifique que haya compartido la impresora desde el panel de control en Windows  en Dispositivos e Impresoras/Compartir o la misma se encuentre encendida y conectada correctamente. Tambien verique que el Plugin se encuentre corriendo en su sistema o haya elegido la impresora por defecto.</p></div></div><div class="button-container"> <button class="button button-action" data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></div></div>');
        } 
        $('#dataConfirmModalerror').find('.modal-body').text($(this).attr('data-confirme'));
        $('#dataConfirmOKerror').attr('href', href);
        $('#dataConfirmModalerror').modal({show:true});
        return false;


                   }
//valido si exiten registros sino muestro error
   //Empieza a imprimir 
    
                } else {
                //response.success no es true
                $("#response-container").html('No ha habido suerte: ' + response.data.message);
            }
        })
        .fail(function( jqXHR, textStatus, errorThrown ) {
            $("#response-container").html("Algo ha fallado: " +  textStatus);
        });


//empieza
        e.preventDefault();
        //Mostramos texto de que la solicitud está en curso
        $("#response-container").html("<p>Buscando...</p>");
        //this hace referencia al elemento que ha lanzado el evento click
        //con el método .data('user') obtenemos el valor del atributo data-user de dicho elemento y lo pasamos a la función getdetails definida anteriormente
        getdetailsproductos($(this).data('orden'))   

        .done( function( response2 ) {
            //done() es ejecutada cuándo se recibe la respuesta del servidor. response es el objeto JSON recibido

            if( response2.success ) {

                var output = "<h1>" + response2.data.message + "</h1>";
                //recorremos cada usuario
                $.each(response2.data.users, function( key, value ) {
                    output += "<h2>Numero de la orden " + value['arq_codigo'] + "</h2>";
                    //recorremos los valores de cada usuario
                    $.each( value, function ( userkey, uservalue) {
                        output += '<ul>';
                        output += '<li>' + userkey + ': ' + uservalue + "</li>";
                        output += '</ul>';
                    });






    });
         console.log(JSON.stringify(response2));       
                //Actualizamos el HTML del elemento con id="#response-container"
                $("#response-container").html(output);
          
   //Empieza a imprimir 



                
                } else {
                //response.success no es true
                $("#response-container").html('No ha habido suerte: ' + response.data.message);
            }
        })
        .fail(function( jqXHR, textStatus, errorThrown ) {
            $("#response-container").html("Algo ha fallado: " +  textStatus);
        });
//termina







    });
});        