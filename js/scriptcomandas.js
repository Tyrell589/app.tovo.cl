$(document).ready(function () {
    var getdetails = function (id) {
        return $.getJSON("getDataCocinasticketfinal.php", { "id": id });
    }

    var getdetailsproductos = function (id) {
        return $.getJSON("getDataProdCocinasComanda.php", { "id": id });
    }

    $('#btnImprimircomanda').click(function (e) {
        e.preventDefault();
        $("#response-container").html("<p>Buscando...</p>");

        getdetails($(this).data('orden')).done(function (response) {
            if (response.success) {
                var output = "<h1>" + response.data.message + "</h1>";

                $.each(response.data.users, function (key, value) {
                    output += "<h2>Numero de la orden " + value['ord_codigo'] + "</h2>";
                    $.each(value, function (userkey, uservalue) {
                        output += '<ul><li>' + userkey + ': ' + uservalue + "</li></ul>";
                    });

                    // INICIO IMPRESIÓN
                    const RUTA_API = "http://localhost:8000";
                    const $estado = document.querySelector("#estado"),
                        $nombreImpresora = document.querySelector("#nombre"),
                        $nombremesas = document.querySelector("#nombremesas"),
                        $mensajeclientes = document.querySelector("#mensajeclientes"),
                        $mensajecomanda = document.querySelector("#mensajecomanda"),
                        $mensajetotal = document.querySelector("#mensajetotal");

                    const loguear = texto => $estado.textContent += (new Date()).toLocaleString() + " " + texto + "\n";

                    let nombreImpresora = $nombreImpresora.value;
                    let nombremesas = $nombremesas.value;
                    let mensajeclientes = $mensajeclientes.value;
                    let mensajecomanda = $mensajecomanda.value;
                    let mensajetotal = $mensajetotal.value;

                    if (!nombreImpresora || !mensajecomanda) return;

                    // Detectar ancho
                    let anchoCaracteres = 42;
                    if (nombreImpresora.toLowerCase().includes("58")) anchoCaracteres = 32;

                    let lineaSeparadora = "-".repeat(anchoCaracteres);

                    let encabezado = anchoCaracteres === 32
                        ? "CANT  DESC.         P.U  IMP."
                        : "CANT  DESCRIPCIÓN       P.U   IMP.";

                    let impresora = new Impresora(RUTA_API);
                    impresora.setAlign("center");
                    impresora.setFontSize(1, 1);

                    impresora.write("" + value['var_razon'] + "\n");
                    impresora.write("" + value['var_nombre'] + "\n");
                    impresora.write("" + value['var_direccion'] + "\n");
                    impresora.write("" + value['var_telefono'] + "\n");
                    impresora.write("" + (new Date()).toLocaleString() + "\n");

                    // Línea separadora de cabecera adaptada
                    impresora.write(lineaSeparadora + "\n");

                    impresora.setAlign("left");
                    impresora.write("Venta: # " + value['ord_codigo'] + "\n");
                    impresora.write("Mesa: " + nombremesas + "\n");
                    impresora.write("Personas: " + value['ord_personas'] + "\n");
                    impresora.write("Camar/Repar: " + value['usu_login'] + "\n");

                    let dateString = "" + value['ord_fecha'];
                    impresora.write("Fecha/Hora: " + moment(dateString).format('DD/MM/YYYY HH:mm:ss') + "\n");

                    if (typeof (value['cli_codigo']) != "undefined" && value['cli_codigo'] !== null) {
                        impresora.write(lineaSeparadora + "\n");
                    }

                    impresora.write(mensajeclientes);
                    impresora.write(lineaSeparadora + "\n");

                    // Encabezado de productos
                    impresora.write(encabezado + "\n");
                    impresora.write(lineaSeparadora + "\n");

                    // Productos
                    impresora.write(mensajecomanda + "\n");

                   // impresora.write(lineaSeparadora + "\n");

                    // Totales
                    impresora.setAlign("right");
                    impresora.write(mensajetotal + "\n");

                    impresora.write("DOCUMENTO NO VALIDO COMO FACTURA\n\n");
                    impresora.setAlign("center");
                    impresora.write("***Gracias por su compra***\n\n\n");

                    impresora.cutPartial();
                    impresora.imprimirEnImpresora(nombreImpresora)
                        .then(valor => {
                            loguear("Al imprimir: " + valor);
                        });
                });

                $("#response-container").html(output);

                if (nombreImpresora) {
                    if (!$('#dataConfirmModalok').length) {
                        $('body').append('<ert-toast close="true" show="showUpdatedStatusToast" type=""success"" undo-action="undoUpdateItemToNextStatus" class="ng-isolate-scope "><div class="toast ng-scope   " id="toast"><div class="toast-content success " ><p class="toast-text ng-binding ">Se imprimió correctamente en la impresora</p><div class="toast-actions"><a class="link ng-binding " ng-show="showUndoButton">' + nombreImpresora + '.</a></div></div></div></ert-toast>');
                        setTimeout(function () {
                            $(".toast").fadeOut(1500);
                        }, 3000);
                    }
                } else {
                    if (!$('#dataConfirmModalerror').length) {
                        $('body').append('<div class="modal" id="dataConfirmModalerror"><div class="dialog dialog-alert"><div class="dialog-title"><strong>Error</strong></div><div class="dialog-content"><p>Verifique que haya compartido la impresora desde el panel de control en Windows. También verifique que el Plugin esté corriendo.</p></div><div class="button-container"><button class="button button-action" data-dismiss="modal">Aceptar</button></div></div></div>');
                    }
                }
            } else {
                $("#response-container").html('No ha habido suerte: ' + response.data.message);
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
            $("#response-container").html("Algo ha fallado: " + textStatus);
        });

        // Segunda consulta
        getdetailsproductos($(this).data('orden')).done(function (response2) {
            if (response2.success) {
                var output = "<h1>" + response2.data.message + "</h1>";
                $.each(response2.data.users, function (key, value) {
                    output += "<h2>Numero de la orden " + value['ord_codigo'] + "</h2>";
                    $.each(value, function (userkey, uservalue) {
                        output += '<ul><li>' + userkey + ': ' + uservalue + "</li></ul>";
                    });
                });
                console.log(JSON.stringify(response2));
                $("#response-container").html(output);
            } else {
                $("#response-container").html('No ha habido suerte: ' + response2.data.message);
            }
        }).fail(function (jqXHR, textStatus, errorThrown) {
            $("#response-container").html("Algo ha fallado: " + textStatus);
        });
    });
});
