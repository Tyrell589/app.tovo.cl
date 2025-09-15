$(document).ready(function(){
    //getdeails será nuestra función para enviar la solicitud ajax
    var getdetailsall = function(id){
        return $.getJSON( "getDataCocinasall.php", { "id" : id });
    }
    var getdetailsallproductosall = function(id){
        return $.getJSON( "getDataProdCocinasall.php", { "id" : id });
    }

  
        
    //al hacer click sobre cualquier elemento que tenga el atributo data-user.....
    $('#btnImprimircocall').click(function(e){

        //Detenemos el comportamiento normal del evento click sobre el elemento clicado
        e.preventDefault();
        //Mostramos texto de que la solicitud está en curso
        $("#response-container").html("<p>Buscando...</p>");



        //this hace referencia al elemento que ha lanzado el evento click
        //con el método .data('user') obtenemos el valor del atributo data-user de dicho elemento y lo pasamos a la función getdetailsall definida anteriormente
        getdetailsall($(this).data('orden'))   

        .done( function( response ) {
            //done() es ejecutada cuándo se recibe la respuesta del servidor. response es el objeto JSON recibido

            if( response.success ) {


                var output = "<h1>" + response.data.message + "</h1>";
                //recorremos cada usuario
                $.each(response.data.users, function( key, value ) {
                    output += "<h2>Numero de la orden " + value['ord_codigo'] + "</h2>";
                    //recorremos los valores de cada usuario
                    $.each( value, function ( userkey, uservalue) {
                        output += '<ul>';
                        output += '<li>' + userkey + ': ' + uservalue + "</li>";
                        output += '</ul>';
                    });


let result = '';
let i = 0;

do {
  i = i + 1;
  result = result + i;


//console.log(JSON.stringify(response));
var str = value['imp_nombre'];
var res = str.replace(/[&\/\\#,+()$~%.'":*?<>{}\s+]/g, "");
//ANTIGUO 30/01/2021 var res = str.replace(/[ ]+/g, "");

   //Empieza a imprimir    
const RUTA_API = "http://localhost:8000";
const $estado = document.querySelector("#estadoall"+res+""),
    $nombreImpresora = document.querySelector("#nombreall"+res+""),
            $nombremesas = document.querySelector("#nombremesasall"+res+""),
    $mensaje = document.querySelector("#mensajeall"+res+""),
    $mensajecocinas = document.querySelector("#mensajecocinasall"+res+""),
    $btnLimpiarLog = document.querySelector("#btnLimpiarLogall"+res+""),
    $btnImprimircoc = document.querySelector("#btnImprimircocall");



const loguear = texto => $estado.textContent += (new Date()).toLocaleString() + " " + texto + "\n";
const limpiarLog = () => $estado.textContent = "";

$btnLimpiarLog.addEventListener("click", limpiarLog);



  //var  newDatev = date("d/m/Y H:i:s", strtotime(value['ord_fecha']));
  //  let nombreImpresora =  "" +value['imp_nombre']+  "";
     nombreImpresora = $nombreImpresora.value
     mensaje = $mensaje.value;
    nombremesas = $nombremesas.value;
    mensajecocinas = $mensajecocinas.value;
    if(!nombreImpresora || !mensaje) return;

    let impresora = new Impresora(RUTA_API);
    impresora.setFontSize(1, 1);
   // impresora.write(`Tratando de imprimir en ${nombreImpresora}`);

     impresora.setAlign("left");
    impresora.write("Venta: # "+value['ord_codigo']+  "\n");
//formatea fecha de la orden
var dateString = "" +value['ord_fecha']+  "";
console.log(moment(dateString).format('DD/MM/YYYY HH:mm:ss'));
impresora.write(""+moment(dateString).format('DD/MM/YYYY HH:mm:ss')+"\n");
 impresora.write("Mesa: "+nombremesas+  "\n");
  impresora.write("Personas: "+value['ord_personas']+"\n");
  impresora.write("Camar/Repar: "+value['usu_login']+"\n");
  //  impresora.write(output);
   impresora.write(mensajecocinas);
   // impresora.feed(1); no funciona con impresoras de 8mm asi que usaremos un salto de linea mejor
      impresora.write("\n");
    impresora.setFontSize(2, 2);
       impresora.setFont("B");
    impresora.write(mensaje);
    impresora.setFontSize(1, 1);
         impresora.write("\n");
   impresora.write("\n");
   // impresora.cut();
    impresora.cutPartial(); // Pongo este y también cut porque en ocasiones no funciona con cut, solo con cutPartial
    impresora.imprimirEnImpresora(nombreImpresora)
        .then(valor => {
            loguear("Al imprimir: " + valor);
        });


        
} while (i < 1);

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
            $('body').append('<div class="modal " id="dataConfirmModalerror" tabindex="-1" role="dialog" aria-labelledby="dataConfirmLabel" aria-hidden="true" style="padding-left: 0!important;"><div class="confirm  overlay " role="document" style="padding-left: 0!important;"><div class="overlay" ><div class="dialog dialog-alert"><div class="dialog-title"><strong class="ng-binding ">Error </strong><button class="button-icon button-simple" ng-click="onCancel()"><span class="icon icon-x"></span></button></div><form name="form" novalidate="" class="ng-pristine  ng-valid  ng-submitted "><div class="dialog-content"><div class="ng-transclude"><p class="error ng-scope ">Verifique que haya compartido la impresora desde el panel de control en Windows  en Dispositivos e Impresoras/Compartir o la misma se encuentre encendida y conectada correctamente. Tambien verique que el Plugin se encuentre corriendo en su sistema.</p></div></div><div class="button-container"> <button class="button button-action" data-dismiss="modal" aria-hidden="true">Aceptar</button></div></form></div></div></div></div>');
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
        //con el método .data('user') obtenemos el valor del atributo data-user de dicho elemento y lo pasamos a la función getdetailsall definida anteriormente
        getdetailsallproductosall($(this).data('orden'))   

        .done( function( response2 ) {
            //done() es ejecutada cuándo se recibe la respuesta del servidor. response es el objeto JSON recibido

            if( response2.success ) {

                var output = "<h1>" + response2.data.message + "</h1>";
                //recorremos cada usuario
                $.each(response2.data.users, function( key, value ) {
                    output += "<h2>Numero de la orden " + value['ord_codigo'] + "</h2>";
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
//location.assign("generar-orden.php?recordID="+value['mes_codigo']+"");
//window.location.reload(true);
      


    });
});        