function verDetalle(codigo){
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'menuonline/verDetalle-v2.php',
				 success: function(datos){
      $('#vista-productos').html(datos);
  $( "#parrafodel" ).remove();
   document.body.style.overflowY = 'hidden';
				}
			});
		return false;
}
function verDetalle2(codigo){
		$.ajax({
				type: 'POST',
				data: 'codigo='+codigo,
				url: 'menuonline/verDetalle2-v2.php',
				 success: function(datos){
      $('#vista-productos').html(datos);
  $( "#parrafodel" ).remove();
   document.body.style.overflowY = 'hidden';
				}
			});
		return false;
}
function verDetalleUpdate(codigo){
   var session_id = $("input[name*='opm_session_id']").val();
    $.ajax({
        type: 'POST',
    data: 'codigo='+codigo + '&session_id=' + session_id,
        url: 'menuonline/verDetalleUpdate-v2.php',
         success: function(datos){
      $('#vista-productos').html(datos);
  $( "#parrafodel" ).remove();
   document.body.style.overflowY = 'hidden';
        }
      });
    return false;
}
function verDetalle2Update(codigo){
  var session_id = $("input[name*='opm_session_id']").val();
    $.ajax({
        type: 'POST',
        data: 'codigo='+codigo + '&session_id=' + session_id,
        url: 'menuonline/verDetalle2Update-v2.php',
         success: function(datos){
      $('#vista-productos').html(datos);
  $( "#parrafodel" ).remove();
   document.body.style.overflowY = 'hidden';
        }
      });
    return false;
    
}

//CODIGO PARA ACTUALIZAR UNA VEZ ELIMINADO. CUANDO SE ELIMINA TOMA LOS DATOS QUE EXISTE EN LOS INPUT Y LOS MUESTRA TAL CUAL
function verDetalleEliminarCupon(codigo){
    // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
   //  var view = $( "input[name*='view']" ).val();
        var session_id = $( "input[name*='opm_session_id']" ).val();
   $.ajax({
       type: 'POST',
       data: 'codigo='+codigo+'&session_id='+session_id,
     //  data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
       url: 'menuonline/verDetalleEliminarCupon-v2.php',
        success: function(datos){
    // $('#vista-productosElimina').html(datos);
    //$('#div_resultcarro').hide(); //oculto mediante id
 //window.location.reload(true);
 window.location.href = "menu.php";
//location.assign("menu.php?view="+view+"");
       }
     });
    
   return false;

}
//CODIGO PARA ACTUALIZAR UNA VEZ ELIMINADO. CUANDO SE ELIMINA TOMA LOS DATOS QUE EXISTE EN LOS INPUT Y LOS MUESTRA TAL CUAL


// Función para cambiar a Delivery o Mostrador
function setOrderType(type) {
    $.ajax({
        type: 'POST',
        url: 'set_order_type.php',
        data: { ord_mostrador: type },
        success: function(response) {
            console.log("Respuesta del servidor:", response);
            document.getElementById('mostrador').value = type;
        },
        error: function(xhr, status, error) {
            console.error("Error en la solicitud AJAX:", error);
        }
    });
}



//CODIGO PARA ACTUALIZAR UNA VEZ ELIMINADO. CUANDO SE ELIMINA TOMA LOS DATOS QUE EXISTE EN LOS INPUT Y LOS MUESTRA TAL CUAL
// function verDetalleEliminar(codigo){
// 	   // var ord_codigo = $( "input[name*='ord_codigo']" ).val();
// 	  //  var view = $( "input[name*='view']" ).val();
// 	  	   var session_id = $( "input[name*='opm_session_id']" ).val();
// 		$.ajax({
// 				type: 'POST',
// 				data: 'codigo='+codigo+'&session_id='+session_id,
// 			//	data: 'codigo='+codigo+'&ord_codigo='+ord_codigo+'&usu_codigo='+usu_codigo,
// 				url: 'menuonline/verDetalleEliminar.php',
// 				 success: function(datos){
//     // $('#vista-productosElimina').html(datos);
//     //$('#div_resultcarro').hide(); //oculto mediante id
//  window.location.reload(true);
// //location.assign("menu.php?view="+view+"");
// 				}
// 			});
		
// 		return false;

// }
//CODIGO PARA ACTUALIZAR UNA VEZ ELIMINADO. CUANDO SE ELIMINA TOMA LOS DATOS QUE EXISTE EN LOS INPUT Y LOS MUESTRA TAL CUAL
function asociarEventosBotonesProductos() {
    const botones = document.querySelectorAll('.miBoton');
    const cantidades = document.querySelectorAll('.quantity');
    const resultado = document.getElementById('valorBoton');
    const resultado2 = document.getElementById('valorBoton2');

    botones.forEach(function(boton, index) {
        boton.addEventListener('click', function() {
            document.body.style.overflowY = 'hidden';
            const valorBoton = boton.value;
            const cantidad = cantidades[index].textContent;
            resultado.textContent = `${valorBoton}`;
            resultado2.textContent = `${cantidad}`;
        });
    });
}

function verDetalleEliminar(codigo) {
    var session_id = $("input[name*='opm_session_id']").val();
    $.ajax({
        type: 'POST',
        data: 'codigo=' + codigo + '&session_id=' + session_id,
        url: 'menuonline/verDetalleEliminar-v2.php',
        success: function(datos) {
            // Recarga solo el contenido de los divs específicos
            $('#refrescadatoscarro').load(location.href + ' #refrescadatoscarro > *', function() {
                // Actualiza los valores después de recargar el contenido
                //actualizarCostos();	
                   validarMontominimo(); // <-- AÑADIDO
            });
            $('#muestra-productos').load(location.href + ' #muestra-productos > *', function() {
                // Actualiza los valores después de recargar el contenido
                //actualizarCostos();
                   validarMontominimo(); // <-- AÑADIDO
            });
                $('#mostrarConEnvio').load(location.href + ' #mostrarConEnvio > *', function() {
                // Actualiza los valores después de recargar el contenido
                actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
            });
                      $('#mostrarSinEnvio').load(location.href + ' #mostrarSinEnvio > *', function() {
                // Actualiza los valores después de recargar el contenido
                actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
            });
           $('#mostrarConEnvio0').load(location.href + ' #mostrarConEnvio0 > *', function() {
                // Actualiza los valores después de recargar el contenido
                actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
            });
                      $('#mostrarSinEnvio0').load(location.href + ' #mostrarSinEnvio0 > *', function() {
                // Actualiza los valores después de recargar el contenido
                actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
            });
            // Asegúrate de que el estilo de overflowY se cambie después
            document.body.style.overflowY = 'auto';
        }
    });
    return false;
}

function actualizarCostos() {
    // Comprobar la existencia de los elementos antes de intentar acceder a su contenido
    const costoConEnvElem = document.getElementById("costoconenv");
    const costoSinEnvElem = document.getElementById("costosinenv");

    let costoConEnv = "0"; // Valor predeterminado si el elemento no existe
    let costoSinEnv = "0"; // Valor predeterminado si el elemento no existe

    // Verificamos si los elementos existen y accedemos a su innerText
    if (costoConEnvElem) {
        costoConEnv = costoConEnvElem.innerText.trim();
    }
    if (costoSinEnvElem) {
        costoSinEnv = costoSinEnvElem.innerText.trim();
    }

    // Seleccionar todos los elementos que se deben actualizar (aunque tengan IDs duplicados)
    const conEnvioElems = document.querySelectorAll('#mostrarConEnvio');
    const sinEnvioElems = document.querySelectorAll('#mostrarSinEnvio');

    // Actualizar el contenido de los elementos con los valores obtenidos
    conEnvioElems.forEach(elem => {
        elem.innerText = `${costoConEnv}`;
    });

    sinEnvioElems.forEach(elem => {
        elem.innerText = `${costoSinEnv}`;
    });

    // Comprobar los elementos adicionales para los valores "0" (si existen)
    const costoConEnv0Elem = document.getElementById("costoconenv");
    const costoSinEnv0Elem = document.getElementById("costosinenv");

    let costoConEnv0 = "0"; // Valor predeterminado si el elemento no existe
    let costoSinEnv0 = "0"; // Valor predeterminado si el elemento no existe

    // Verificamos si los elementos existen y accedemos a su innerText
    if (costoConEnv0Elem) {
        costoConEnv0 = costoConEnv0Elem.innerText.trim();
    }
    if (costoSinEnv0Elem) {
        costoSinEnv0 = costoSinEnv0Elem.innerText.trim();
    }

    // Seleccionar todos los elementos que se deben actualizar (aunque tengan IDs duplicados)
    const conEnvioElems0 = document.querySelectorAll('#mostrarConEnvio0');
    const sinEnvioElems0 = document.querySelectorAll('#mostrarSinEnvio0');

    // Actualizar el contenido de los elementos con los valores obtenidos
    conEnvioElems0.forEach(elem => {
        elem.innerText = `${costoConEnv0}`;
    });

    sinEnvioElems0.forEach(elem => {
        elem.innerText = `${costoSinEnv0}`;
    });

    // Verificar si todos los costos son "0" y ocultar los divs correspondientes si es el caso
    if (costoConEnv === "0" && costoSinEnv === "0" && costoConEnv0 === "0" && costoSinEnv0 === "0") {
        console.log("Todos los costos son cero. Ocultando los divs relacionados y desactivando los botones.");

        // Ocultar los divs relacionados con los costos si son 0
        document.querySelectorAll('#mostrarConEnvio, #mostrarSinEnvio, #mostrarConEnvio0, #mostrarSinEnvio0, #refrescardatostotal').forEach(function(elem) {
            elem.style.display = 'none';
        });

        // Desactivar los botones si todos los costos son 0
        const botones = ['#div-btnregitrardelivery', '#obtenerDatosBoton'];
        botones.forEach(function(boton) {
            const btn = document.querySelector(boton);
            if (btn) {
                btn.disabled = true;
            }
        });
    } else {
        console.log("Al menos uno de los costos tiene un valor diferente de cero. Los divs permanecen visibles y los botones están habilitados.");

        // Habilitar los botones si al menos uno de los costos es diferente de 0
        const botones = ['#div-btnregitrardelivery', '#obtenerDatosBoton'];
        botones.forEach(function(boton) {
            const btn = document.querySelector(boton);
            if (btn) {
                btn.disabled = false;
            }
        });
    }
}


//CODIGO PARA ACTUALIZAR UNA VEZ ELIMINADO. CUANDO SE ELIMINA TOMA LOS DATOS QUE EXISTE EN LOS INPUT Y LOS MUESTRA TAL CUAL


	$('#bs-prods').on('keyup',function(){
		var dato = $('#bs-prods').val();
		var url = 'menuonline/busca_productos-v2.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscat').on('change',function(){
		var dato = $('#bs-prodscat').val();
		var url = 'menuonline/busca_productoscategorias.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscatcards').on('change',function(){
		var dato = $('#bs-prodscatcards').val();
		var url = 'menuonline/busca_productoscards.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscards').on('click',function(){
		var dato = $('#bs-prodscards').val();
		var url = 'menuonline/busca_productoscards.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodscards").addClass("selected");
			$("#bs-prodslist").removeClass("selected");
		}
	});
	return false;
	});

	$('#bs-prodscardssearch').on('keyup',function(){
		var dato = $('#bs-prodscardssearch').val();
		var url = 'menuonline/busca_productoscardssearch-v2.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});
  //BUSQUEDA QR MUESTRA HASTA 3 COLUMNAS
  $('#bs-prodscardssearchQROnline').on('keyup',function(){
    var dato = $('#bs-prodscardssearchQROnline').val();
    var url = 'menuonline/busca_productoscardssearchQROnline-v2.php';
    $.ajax({
    type:'POST',
    url:url,
    data:'dato='+dato,
    success: function(datos){
      $('#agrega-registros').html(datos);
    }
  });
  return false;
  });
  //BUSQUEDA QR MUESTRA HASTA 3 COLUMNAS


	$('#bs-prodslist').on('click',function(){
		var dato = $('#bs-prodslist').val();
		var url = 'menuonline/busca_productoscategorias.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodslist").addClass("selected");
				$("#bs-prodscards").removeClass("selected");
			//	$('#bs-prodscardssearch').attr('id','bs-prods');
		}
	});
	return false;
	});

///JS DE CARTA ONLINE QR
	$('#bs-prodsqr').on('keyup',function(){
		var dato = $('#bs-prodsqr').val();
		var url = 'menuonline/busca_productosqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscatqr').on('change',function(){
		var dato = $('#bs-prodscatqr').val();
		var url = 'menuonline/busca_productoscategoriasqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscatcardsqr').on('change',function(){
		var dato = $('#bs-prodscatcardsqr').val();
		var url = 'menuonline/busca_productoscardsqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});

	$('#bs-prodscardsqr').on('click',function(){
		var dato = $('#bs-prodscardsqr').val();
		var url = 'menuonline/busca_productoscardsqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodscardsqr").addClass("selected");
			$("#bs-prodslistqr").removeClass("selected");
		}
	});
	return false;
	});

	$('#bs-prodscardssearchqr').on('keyup',function(){
		var dato = $('#bs-prodscardssearchqr').val();
		var url = 'menuonline/busca_productoscardssearchqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
		}
	});
	return false;
	});


	$('#bs-prodslistqr').on('click',function(){
		var dato = $('#bs-prodslistqr').val();
		var url = 'menuonline/busca_productoscategoriasqr.php';
		$.ajax({
		type:'POST',
		url:url,
		data:'dato='+dato,
		success: function(datos){
			$('#agrega-registros').html(datos);
			$("#bs-prodslistqr").addClass("selected");
				$("#bs-prodscardsqr").removeClass("selected");
			//	$('#bs-prodscardssearch').attr('id','bs-prods');
		}
	});
	return false;
	});


///TERMINA JS DE CARTA ONLINE QR

$(document).ready(function() {
   $('#div-btnregitrardelivery').click(function(){
   	var ord_mostrador = $( "input[name*='ord_mostrador']" ).val();
      var ord_fechaprogramaonline = $( "input[name*='ord_fechaprogramaonline']" ).val();
        var ord_horaprogramaonline = $( "input[name*='ord_horaprogramaonline']" ).val();
  //$('#vista-productos').remove();
   $( "#vista-productos" ).empty();
 //$('<button class="btn" id="myButton" type="submit"  data-loading-text="Cargando..."  autocomplete="on">Confirmar</button>').appendTo('.navigation').prop( "disabled", true );
$('.btn--close').hide();
  $(".btn--outline").removeClass("ng-hide");
  $( "#div-btnregitrardelivery" ).remove();
   $( "#resultadoOculto" ).remove();
      $.ajax({
      type: "POST",
      	data: 'ord_mostrador='+ord_mostrador + '&ord_fechaprogramaonline=' + ord_fechaprogramaonline 
        + '&ord_horaprogramaonline=' + ord_horaprogramaonline,
      url: "registrar-delivery-online-v2.php",
      success: function(a) {
                $('#agrega-registros-cliente').html(a);

      }
       });
   });
});

$(document).ready(function() {
   $('#div-btnregitrardelivery2').click(function(){
   	var ord_mostrador = $( "input[name*='ord_mostrador']" ).val();
          var ord_fechaprogramaonline = $( "input[name*='ord_fechaprogramaonline']" ).val();
        var ord_horaprogramaonline = $( "input[name*='ord_horaprogramaonline']" ).val();
  //$('#vista-productos').remove();
   $( "#vista-productos" ).empty();
 //$('<button class="btn" id="myButton" type="submit"  data-loading-text="Cargando..."  autocomplete="on">Confirmar</button>').appendTo('.navigation').prop( "disabled", true );
$('.btn--close').hide();
  $(".btn--outline").removeClass("ng-hide");
  $( "#div-btnregitrardelivery2" ).remove();
   $( "#resultadoOculto" ).remove();
      $.ajax({
      type: "POST",
        data: 'ord_mostrador='+ord_mostrador + '&ord_fechaprogramaonline=' + ord_fechaprogramaonline 
        + '&ord_horaprogramaonline=' + ord_horaprogramaonline,
      url: "registrar-delivery-online-v2.php",
      success: function(a) {
                $('#agrega-registros-cliente').html(a);

      }
       });
   });
});



$(document).ready(function() {
   $('#div-volverpedir').click(function(){

 location.href = 'menu.php';
   });
});
$(document).ready(function() {
   $('#div-volverpedir2').click(function(){

 location.href = 'menu.php';
   });
});
//REGISTRAR DELIVERY ONLINE - VALIDACIONES FORM

function form2(){
    // Campos de texto
    if($("#cli_nombre").val() == ""){
        alert("El campo Nombre no puede estar vacío.");
        $("#cli_nombre").focus();       // Esta función coloca el foco de escritura del usuario en el campo Nombre directamente.
        return false;
    }
    if($("#cli_email").val() == ""){
        alert("El campo email no puede estar vacío.");
        $("#cli_email").focus();
        return false;
    }
    if($("#cli_telefono").val() == ""){
        alert("El campo Telefono no puede estar vacío.");
        $("#cli_telefono").focus();
        return false;
    }
  if($("#cli_direccion").val() == ""){
        alert("El campo Dirección no puede estar vacío.");
        $("#cli_direccion").focus();
        return false;
    }
    // Checkbox
    return true; // Si todo está correcto
}



function changeColor(newColor) {
  // var elem = document.getElementById('para');
  // elem.style.color = newColor;
 document.getElementById("para").classList.add("active");
  document.getElementById("para1").classList.remove("active");

   $("#mostrador").val("0");
     document.querySelectorAll('.mostr').forEach(el => el.style.display = 'none'); //ID
        document.querySelectorAll('.deli').forEach(el => el.style.display = 'inherit'); //ID
document.querySelectorAll('.mostr input[type="radio"]').forEach(radio => {
   radio.checked = false;
});


     document.querySelector('.detaildelivery').style.display = 'block'; //CSS
document.querySelector('.detailretiro').style.display = 'none'; //CSS
            $('#shippingCost').show();
              $('#costoconenv').show();
              $('#costosinenv').hide();
                  $('#shippingCost2').show();
              $('#costoconenv2').show();
              $('#costosinenv2').hide();
                $('#mostrarConEnvio').show();
                          $('#mostrarSinEnvio').hide();
                           $('#mostrarConEnvio0').show();
                          $('#mostrarSinEnvio0').hide();
               document.getElementById("cli_direccion").disabled = false;
                        document.getElementById( 'dire' ).style.display = 'grid';
                        $('input[name="ord_mostrador"]').prop('checked', false);
                         $('input[name="opm_tipopagoonline"]').prop('checked', false);
                       // ✅ Verificar si existe "myButton" antes de usar
  const myButton = document.getElementById("myButton");
  if (myButton) myButton.disabled = true;

     // $("#delivery").val("1");
     //   $("#deliverymenuonline").val("1");
      //   $("#estadodelivery").val("5");
     //      $("#mostradormenuonline").val("0");
    //     $("#estadomostrador").val("0");
}
function changeColor1(newColor) {
 //  var elem = document.getElementById('para1');
//   elem.style.color = newColor;
 document.getElementById("para1").classList.add("active");
  document.getElementById("para").classList.remove("active");
  // $( "#delivery" ).remove();
    $("#mostrador").val("1");
         document.querySelectorAll('.deli').forEach(el => el.style.display = 'none');//ID
             document.querySelectorAll('.mostr').forEach(el => el.style.display = 'inherit'); //ID

document.querySelectorAll('.deli input[type="radio"]').forEach(radio => {
 radio.checked = false;
});
           document.querySelector('.detaildelivery').style.display = 'none'; //CSS
document.querySelector('.detailretiro').style.display = 'block';//CSS
                      $('#shippingCost').hide();
                        $('#costoconenv').hide();
                          $('#costosinenv').show();
                          $('#shippingCost2').hide();
                        $('#costoconenv2').hide();
                          $('#costosinenv2').show();
                          $('#mostrarConEnvio').hide();
                          $('#mostrarSinEnvio').show();
                     $('#mostrarConEnvio0').hide();
                          $('#mostrarSinEnvio0').show();
                           document.getElementById("cli_direccion").disabled = true;
                              document.getElementById( 'dire' ).style.display = 'none';
                               $('input[name="ord_mostrador"]').prop('checked', false);
$('input[name="opm_tipopagoonline"]').prop('checked', false);
  // ✅ Verificar si existe "myButton" antes de usar
  const myButton = document.getElementById("myButton");
  if (myButton) myButton.disabled = true;
  const cli_direccion = document.getElementById("cli_direccion");
  if (cli_direccion) cli_direccion.value = "";
  const cli_numero = document.getElementById("cli_numero");
  if (cli_numero) cli_numero.value = "";
    const cli_piso = document.getElementById("cli_piso");
  if (cli_piso) cli_piso.value = "";

                          // document.getElementById("myButton").disabled = false;
 //     $("#delivery").val("0");
 //     $("#deliverymenuonline").val("0");
  //         $("#estadodelivery").val("0");
  //              $("#mostradormenuonline").val("1");
   //      $("#estadomostrador").val("5");
}
// Codigo de carrusel
        const wrapper = document.getElementById("categoryWrapper");
        const prevBtn = document.getElementById("prevBtn");
        const nextBtn = document.getElementById("nextBtn");
        let isDown = false;
        let startX;
        let scrollLeft;
        
        function updateButtons() {
            prevBtn.disabled = wrapper.scrollLeft <= 0;
            nextBtn.disabled = wrapper.scrollLeft + wrapper.clientWidth >= wrapper.scrollWidth;
        }
        
        prevBtn.addEventListener("click", () => {
            wrapper.scrollBy({ left: -150, behavior: "smooth" });
            setTimeout(updateButtons, 300);
        });
        
        nextBtn.addEventListener("click", () => {
            wrapper.scrollBy({ left: 150, behavior: "smooth" });
            setTimeout(updateButtons, 300);
        });
        
        wrapper.addEventListener("scroll", updateButtons);
        
        wrapper.addEventListener("mousedown", (e) => {
            isDown = true;
            wrapper.classList.add("active");
            startX = e.pageX - wrapper.offsetLeft;
            scrollLeft = wrapper.scrollLeft;
        });
        
        wrapper.addEventListener("mouseleave", () => {
            isDown = false;
            wrapper.classList.remove("active");
        });
        
        wrapper.addEventListener("mouseup", () => {
            isDown = false;
            wrapper.classList.remove("active");
        });
        
        wrapper.addEventListener("mousemove", (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - wrapper.offsetLeft;
            const walk = (x - startX) * 2; // Ajusta la velocidad del desplazamiento
            wrapper.scrollLeft = scrollLeft - walk;
        });
        
        function scrollToSection(id) {
            document.getElementById(id).scrollIntoView({ behavior: "smooth" });
        }
// Codigo de carrusel

// Clear boton busqueda
 function toggleClearButton() {
            const input = document.getElementById("bs-prodscardssearch");
            const clearButton = document.getElementById("clearButton");

            if (input.value.length > 0) {
                clearButton.style.display = "block";
            } else {
                clearButton.style.display = "none";
            }
        }

        function clearInput() {
            const input = document.getElementById("bs-prodscardssearch");
            
            // Simula un evento keyup
            input.value = "";
            const event = new Event('keyup');
            input.dispatchEvent(event);

            toggleClearButton();
        }

        function refreshDiv(content) {
            document.getElementById("agrega-registros").innerHTML = content !== null ? content : "";
        }
// Clear boton busqueda


// Clear boton busqueda
 function toggleClearButton2() {
            const input = document.getElementById("bs-prodscardssearchQROnline");
            const clearButton = document.getElementById("clearButton2");

            if (input.value.length > 0) {
                clearButton.style.display = "block";
            } else {
                clearButton.style.display = "none";
            }
        }

        function clearInput2() {
            const input = document.getElementById("bs-prodscardssearchQROnline");
            
            // Simula un evento keyup
            input.value = "";
            const event = new Event('keyup');
            input.dispatchEvent(event);

            toggleClearButton2();
        }

        function refreshDiv2(content) {
            document.getElementById("agrega-registros").innerHTML = content !== null ? content : "";
        }
// Clear boton busqueda
// Modal de descripcion de restaurante
 document.getElementById("openModal").addEventListener("click", function() {
            document.getElementById("footerModal").style.display = "block";
            // $('#mensaje').html('<div class="p-component-overlay p-sidebar-mask p-component-overlay-enter ng-tns-c4029148367-0" ></div>');
        });
        
        document.getElementById("closeModal").addEventListener("click", function() {
            document.getElementById("footerModal").style.display = "none";
             // $('#mensaje').html('<div class="p-component-overlay p-sidebar-mask p-component-overlay-enter ng-tns-c4029148367-0" ></div>').remove();
        });
// Modal de descripcion de restaurante

// OTRA FUNCION PARA EJECUTAR CUANDO EL USUARIO SE ENCUENTRA EN CELULAR. EJECUTA PARA PASAR A PAGAR
document.getElementById("muestra-productos")?.addEventListener('click', function(event) {
    const modalContent = document.querySelector('.modal__content');
    const muestraProductos = document.getElementById("muestra-productos");

    // Si fue clic en .accionbt
    if (event.target && event.target.classList.contains('accionbt')) {
        const divBtnRegitrarDelivery = document.getElementById('div-btnregitrardelivery2');
        if (divBtnRegitrarDelivery) {
            divBtnRegitrarDelivery.click();
        }

        // También cerrar el modal
        if (muestraProductos) {
            muestraProductos.style.display = "none";
            document.body.style.overflowY = 'auto';
        }
        return; // Salimos para que no siga revisando si fue fuera del modal
    }

    // Si fue clic fuera del modal
    if (!modalContent.contains(event.target)) {
        if (muestraProductos) {
            muestraProductos.style.display = "none";
            document.body.style.overflowY = 'auto';
        }
    }
});

// OTRA FUNCION PARA EJECUTAR CUANDO EL USUARIO SE ENCUENTRA EN CELULAR. EJCUTA PARA PASAR A PAGAR

// FUNCION PARA QUE EL HORARIO SE DESLICE 
  document.addEventListener("DOMContentLoaded", function () {
    const item = document.querySelector(".detaildelivery .day-schedule");
    const openingHours = document.querySelector(".detaildelivery .opening-hours");
    const caret = document.querySelector(".detaildelivery .caret");

    if (item && openingHours && caret) {
      item.addEventListener("click", function () {
        openingHours.classList.toggle("show");
        caret.classList.toggle("rotate");
      });
    }
  });

    document.addEventListener("DOMContentLoaded", function () {
    const item = document.querySelector(".detailretiro .day-schedule");
    const openingHours = document.querySelector(".detailretiro .opening-hours");
    const caret = document.querySelector(".detailretiro .caret");

    if (item && openingHours && caret) {
      item.addEventListener("click", function () {
        openingHours.classList.toggle("show");
        caret.classList.toggle("rotate");
      });
    }
  });
// FUNCION PARA QUE EL HORARIO SE DESLICE 

// FUNCION PARA DETECTE AUTOMATICAMENTE EL TEXTO CERRADO Y MUESTRE MENSAJE CERRADO LOCAL
// FUNCION PARA DETECTAR AUTOMATICAMENTE EL TEXTO CERRADO Y MUESTRA MENSAJE SI HAY MÁS DE UNO


// FUNCION PARA DETECTAR AUTOMATICAMENTE EL TEXTO CERRADO Y MUESTRA MENSAJE SI HAY MÁS DE UNO
// Función para mostrar de eliminar productos con el nombre del producto seleccionado

//captura el texto de la clase de los productos
// Obtener todos los botones con la clase 'miBoton'
   // Obtener todos los botones con la clase 'miBoton'
    const botones = document.querySelectorAll('.miBoton');
    
    // Obtener todos los elementos con la clase 'quantity'
    const cantidades = document.querySelectorAll('.quantity');
    
    // Obtener el span donde se mostrará el valor combinado
    const resultado = document.getElementById('valorBoton');
    const resultado2 = document.getElementById('valorBoton2');

    // Añadir el evento de clic a cada botón
    botones.forEach(function(boton, index) {
      boton.addEventListener('click', function() {
        // Capturar el valor del botón
         document.body.style.overflowY = 'hidden';
        const valorBoton = boton.value;
        const valorBoton2 = boton.value;
        // Capturar la cantidad asociada al botón (de acuerdo al índice)
        const cantidad = cantidades[index].textContent;
        // Mostrar el valor combinado en el span
        resultado.textContent = `${valorBoton}`;
          resultado2.textContent = `${cantidad}`;
      });
    });
//captura el texto de la clase de los productos

// Obtener los valores de innerText de los elementos y manejar los casos vacíos
const costoConEnv = document.getElementById("costoconenv")?.innerText || '0'; // Valor por defecto si está vacío
const costoSinEnv = document.getElementById("costosinenv")?.innerText || '0'; // Valor por defecto si está vacío

// Seleccionar todos los elementos (aunque tengan IDs duplicados)
const conEnvioElems = document.querySelectorAll('#mostrarConEnvio');
const sinEnvioElems = document.querySelectorAll('#mostrarSinEnvio');

// Actualizar el contenido de los elementos con los valores obtenidos
conEnvioElems.forEach(elem => {
  elem.innerText = `${costoConEnv}`;
});

sinEnvioElems.forEach(elem => {
  elem.innerText = `${costoSinEnv}`;
});

// Obtener los valores para los elementos adicionales (con los valores predeterminados si están vacíos)
const costoConEnv0 = document.getElementById("costoconenv")?.innerText || '0'; // Valor por defecto si está vacío
const costoSinEnv0 = document.getElementById("costosinenv")?.innerText || '0'; // Valor por defecto si está vacío

// Seleccionar todos los elementos (aunque tengan IDs duplicados)
const conEnvioElems0 = document.querySelectorAll('#mostrarConEnvio0');
const sinEnvioElems0 = document.querySelectorAll('#mostrarSinEnvio0');

// Actualizar el contenido de los elementos con los valores obtenidos
conEnvioElems0.forEach(elem => {
  elem.innerText = `${costoConEnv0}`;
});

sinEnvioElems0.forEach(elem => {
  elem.innerText = `${costoSinEnv0}`;
});

// CODIGO PARA MOSTRAR BACKGROUND PARA EL MODAL DE DESCRIPCION DEL RESTAURANTE

// Función para obtener los datos y moverlos al contenedor 'muestra-productos'
function obtenerDatosCarro() {
   document.body.style.overflowY = 'hidden';
    // Obtener el contenedor original del pedido
    var contenedor = document.getElementById("refrescadatoscarro");

    // Crear el bloque adicional que se debe insertar antes del contenido
    var nuevoBloque = `
        <div class="order-modal ng-star-inserted" id="orderModal">
            <div class="modal">
                <div class="modal__content">
                    <a id="closeModal2" class="back">
                        <img src="imagenes/assets/img/icons/chevron-left--black.svg" alt="Atrás">
                    </a>
                    <div class="content">
                        <app-order>
                            <div class="order ng-star-inserted">
    `;

    // Obtener el contenido original del contenedor #refrescadatoscarro
    var contenido = contenedor.innerHTML;

    // Insertar el bloque adicional antes del contenido actual
    var contenidoModificado = nuevoBloque + contenido;

    // Colocar el contenido modificado dentro del contenedor 'muestra-productos'
    document.getElementById("muestra-productos").innerHTML = contenidoModificado;

    // Mostrar el contenedor
    document.getElementById("muestra-productos").style.display = "block";

//captura el texto de la clase de los productos
// Obtener todos los botones con la clase 'miBoton'
   // Obtener todos los botones con la clase 'miBoton'
    const botones = document.querySelectorAll('.miBoton');
    
    // Obtener todos los elementos con la clase 'quantity'
    const cantidades = document.querySelectorAll('.quantity');
    
    // Obtener el span donde se mostrará el valor combinado
    const resultado = document.getElementById('valorBoton');
    const resultado2 = document.getElementById('valorBoton2');

    // Añadir el evento de clic a cada botón
    botones.forEach(function(boton, index) {
      boton.addEventListener('click', function() {
        // Capturar el valor del botón
         document.body.style.overflowY = 'hidden';
        const valorBoton = boton.value;
        const valorBoton2 = boton.value;
        // Capturar la cantidad asociada al botón (de acuerdo al índice)
        const cantidad = cantidades[index].textContent;
        // Mostrar el valor combinado en el span
        resultado.textContent = `${valorBoton}`;
          resultado2.textContent = `${cantidad}`;
      });
    });
//captura el texto de la clase de los productos

    // Asociar el evento para cerrar el modal y limpiar el contenido de 'muestra-productos'
    document.getElementById("closeModal2").addEventListener("click", function(event) {
        event.preventDefault(); // Evitar el comportamiento por defecto del enlace
        limpiarYOcultarContenedor(); // Llamar a la función para limpiar y ocultar el contenedor
           document.body.style.overflowY = 'auto';
    });
}

// Función para limpiar el contenido de 'muestra-productos' y ocultarlo
function limpiarYOcultarContenedor() {
    var contenedor = document.getElementById("muestra-productos");

    if (contenedor) {
        // Limpiar el contenido de #muestra-productos
        contenedor.innerHTML = ""; 

        // Ocultar el contenedor
        contenedor.style.display = "none";
    }
}

// Asociamos la acción del botón para obtener los datos
document.getElementById("obtenerDatosBoton")?.addEventListener("click", obtenerDatosCarro);

// Función para obtener los datos y moverlos al contenedor 'muestra-productos'

function mostrarModal(opmCodigo) {
    document.getElementById('confirmModal').style.display = 'block';

    // Capturamos los botones de confirmar y cancelar
    const confirmarBtn = document.getElementById('confirmarBtn');
    const cancelarBtn = document.getElementById('cancelarBtn');

    // Establecer la acción de confirmar
    confirmarBtn.onclick = function() {
        // Llamar a la función verDetalleEliminar con el opmCodigo
        verDetalleEliminar(opmCodigo);
        // Cerrar el modal
        document.getElementById('confirmModal').style.display = 'none';
    };

    // Establecer la acción de cancelar
    cancelarBtn.onclick = function() {
        // Solo cerramos el modal, no hacemos nada más
        document.body.style.overflowY = 'auto';
        document.getElementById('confirmModal').style.display = 'none';
    };
}


// CODIGO PARA MOSTRAR BACKGROUND PARA EL MODAL DE DESCRIPCION DEL RESTAURANTE
      // Función que agrega el div específico dentro del contenedor
 document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('openModal').onclick = function() {
        var nuevoDiv = document.createElement('div');
        nuevoDiv.className = 'p-component-overlay p-sidebar-mask p-component-overlay-enter ng-tns-c4029148367-0';
        nuevoDiv.style.zIndex = '1101';

        document.getElementById('contenedorModalbackground').appendChild(nuevoDiv);
    };

    document.getElementById('closeModal').onclick = function() {
        var contenedorModalbackground = document.getElementById('contenedorModalbackground');
        contenedorModalbackground.innerHTML = '';
    };
});

// CODIGO PARA MOSTRAR BACKGROUND PARA EL MODAL DE DESCRIPCION DEL RESTAURANTE

///CODIGO PARA PROGRAMAR PEDIDOS

///CODIGO PARA PROGRAMAR PEDIDOS

function toggleDateTime(value) {
  const section = document.getElementById("dateTimeSection");
  const inputFecha = document.getElementById("fechaprogramada");
  const inputHora = document.getElementById("horaprogramaonline");
  const daySelect = document.getElementById("day");
  const timeSelect = document.getElementById("time");

  if (value === "schedule") {
    section.classList.add("show");
  } else {
    section.classList.remove("show");

    if (inputFecha) inputFecha.value = "";
    if (inputHora) inputHora.value = "";

    if (daySelect) daySelect.selectedIndex = 0;
    if (timeSelect) {
      timeSelect.innerHTML = '<option value="" disabled selected>Elegir hora</option>';
      timeSelect.disabled = true;
    }
  // Limpiar la sesión de fecha y hora
    updateProgrammedTime("", "");
    // ✅ Revalida "Cerrado" y desactiva productos
    const scheduleTimes = document.querySelectorAll('.day-schedule__times .closed');
    let cerradoCount = 0;
    scheduleTimes.forEach(el => {
      if (el.textContent.trim().toLowerCase() === 'cerrado') cerradoCount++;
    });

    if (cerradoCount > 1) {
      document.querySelectorAll('.products').forEach(p => p.classList.add('disabled'));
      toggleBotonesProgramados(false);
    }
  }
}

function toggleBotonesProgramados(activo) {
  const botones = [
    document.getElementById("div-btnregitrardelivery"),
    document.getElementById("div-btnregitrardelivery2"),
    document.getElementById("obtenerDatosBoton")
  ];

  botones.forEach(boton => {
    if (!boton) return;
    if (activo) {
      boton.classList.remove("disabled-btn");
      boton.disabled = false;
    } else {
      boton.classList.add("disabled-btn");
      boton.disabled = true;
    }
  });
}

function ensureHiddenInput(id, name) {
  let input = document.getElementById(id);
  if (!input) {
    input = document.createElement("input");
    input.type = "hidden";
    input.id = id;
    input.name = name;
    document.body.appendChild(input);
  }
  return input;
}

document.addEventListener("DOMContentLoaded", function () {
  toggleDateTime(document.getElementById("schedule").value);

  const now = new Date();
  now.setSeconds(0);
  now.setMilliseconds(0);
  now.setHours(now.getHours() + 2); // 2 horas después

  const roundedMinutes = now.getMinutes() < 30 ? 30 : 0;
  if (roundedMinutes === 0) now.setHours(now.getHours() + 1);
  now.setMinutes(roundedMinutes);

  const horaMinima = now.toTimeString().slice(0, 5); // HH:MM
  const horaMinNum = parseInt(horaMinima.replace(':', ''));

  const daySelect = document.getElementById("day");
  const timeSelect = document.getElementById("time");

  timeSelect.disabled = true;

  const placeholderDay = document.createElement("option");
  placeholderDay.textContent = "Elegir día";
  placeholderDay.disabled = true;
  placeholderDay.selected = true;
  placeholderDay.value = "";
  daySelect.appendChild(placeholderDay);

  // ✅ Recuperar fecha y hora de la sesión (si existen)
  const inputFecha = document.getElementById("fechaprogramada");
  const inputHora = document.getElementById("horaprogramaonline");
  const savedDate = inputFecha.value || "";
  const savedTime = inputHora.value || "";

  for (let i = 0; i < 7; i++) {
    const date = new Date();
    date.setDate(now.getDate() + i);
    const dia = date.toLocaleDateString(undefined, { weekday: 'short' }).toUpperCase();
    const fecha = date.toISOString().split('T')[0];

    const option = document.createElement("option");
    option.value = fecha;
    option.textContent = `${dia}-${date.toLocaleDateString(undefined, { day: '2-digit', month: '2-digit' })}`;
    if (fecha === savedDate) option.selected = true;
    daySelect.appendChild(option);
  }

  // ✅ Activar selección de hora si hay fecha guardada
  if (savedDate) {
    timeSelect.disabled = false;
    generateTimeOptions(timeSelect, savedTime, horaMinNum);
  }

  // ✅ Evento para seleccionar fecha
  daySelect.addEventListener("change", function () {
    inputFecha.value = this.value;
    inputHora.value = "";
    updateProgrammedTime(inputFecha.value, "");

    timeSelect.disabled = false;
    timeSelect.innerHTML = '<option value="" disabled selected>Elegir hora</option>';
    generateTimeOptions(timeSelect, "", horaMinNum);
  });

  // ✅ Evento para seleccionar hora
  timeSelect.addEventListener("change", function () {
    inputHora.value = this.value;
    updateProgrammedTime(inputFecha.value, inputHora.value);
    console.log("Hora seleccionada y guardada:", inputHora.value);

       document.querySelectorAll('.products.disabled').forEach(p => p.classList.remove('disabled'));
    toggleBotonesProgramados(true);
      actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
  });

  // ✅ Validación inicial al cargar si hay 2 cerrado se desabilitan los productos
//   const scheduleTimes = document.querySelectorAll('.day-schedule__times .closed');
//   let cerradoCount = 0;
//   scheduleTimes.forEach(el => {
//     if (el.textContent.trim().toLowerCase() === 'cerrado') cerradoCount++;
//   });

//   if (cerradoCount > 1) {
//     const modal = document.getElementById('confirmModal2');
//     if (modal) modal.style.display = 'block';
//     document.querySelectorAll('.products').forEach(p => p.classList.add('disabled'));
//     toggleBotonesProgramados(false);
//       actualizarCostos();
//                    asociarEventosBotonesProductos(); // <-- nuevo
//                       validarMontominimo(); // <-- AÑADIDO
//   }

//   ['cancelarBtn2', 'cancelarBtn3'].forEach(id => {
//     const btn = document.getElementById(id);
//     if (btn) {
//       btn.addEventListener('click', function () {
//         const modal = document.getElementById('confirmModal2');
//         if (modal) modal.style.display = 'none';
//       });
//     }
//   });
// });



// ✅ Verificar si ya hay fecha y hora programadas
if (!(inputFecha.value && inputHora.value)) {
  const scheduleTimes = document.querySelectorAll('.day-schedule__times .closed');
  let cerradoCount = 0;
  scheduleTimes.forEach(el => {
    if (el.textContent.trim().toLowerCase() === 'cerrado') cerradoCount++;
  });

  if (cerradoCount > 1) {
    const modal = document.getElementById('confirmModal2');
    if (modal) modal.style.display = 'block';
    document.querySelectorAll('.products').forEach(p => p.classList.add('disabled'));
    toggleBotonesProgramados(false);
    actualizarCostos();
    asociarEventosBotonesProductos();
    validarMontominimo();
  }
}

// ✅ Configurar botones para cerrar el modal
['cancelarBtn2', 'cancelarBtn3'].forEach(id => {
  const btn = document.getElementById(id);
  if (btn) {
    btn.addEventListener('click', function () {
      const modal = document.getElementById('confirmModal2');
      if (modal) modal.style.display = 'none';
    });
  }
});
});


// ✅ Generar opciones de hora (Con formato correcto y validación de horas pasadas)
function generateTimeOptions(timeSelect, savedTime, horaMinNum) {
  timeSelect.innerHTML = '<option value="" disabled selected>Elegir hora</option>';
  
  // ✅ Detectar la fecha seleccionada
  const selectedDate = document.getElementById("fechaprogramada").value;
  const today = new Date();
  const todayDate = today.toISOString().split('T')[0]; // Fecha de hoy en formato YYYY-MM-DD

  for (let h = 0; h < 24; h++) {
    ["00", "30"].forEach(min => {
      const horaStr = `${String(h).padStart(2, "0")}:${min}`;
      const siguienteHora = (min === "00") ? `${String(h).padStart(2, "0")}:30` : `${String(h + 1).padStart(2, "0")}:00`;
      const horaNum = parseInt(horaStr.replace(':', ''));

      // ✅ Validar hora solo para la fecha actual (hoy)
      let option = document.createElement("option");
      option.value = horaStr;
      option.textContent = `${horaStr} - ${siguienteHora}`;

      if (selectedDate === todayDate) {
        // ✅ Si es la fecha actual, solo permitir horas desde 2 horas después de la actual
        if (horaNum < horaMinNum) {
          option.disabled = true;
          option.textContent += " (No disponible)";
        }
      }

      // ✅ Seleccionar la hora guardada si existe
      if (horaStr === savedTime) {
        option.selected = true;
        console.log("Hora guardada seleccionada:", horaStr);
      }

      timeSelect.appendChild(option);
    });
  }
}


// ✅ Guardar fecha y hora en la sesión (AJAX)
function updateProgrammedTime(fecha, hora) {
  $.ajax({
    type: 'POST',
    url: 'set_order_programmed.php',
    data: { fecha: fecha, hora: hora },
    success: function(response) {
      console.log("Horario programado guardado en sesión:", response);
    },
    error: function(xhr, status, error) {
      console.error("Error al guardar horario:", error);
    }
  });
}

///SE ADICIONA CODIGO PARA QUE DETECTE Y QUITE LA DESABILITACIONDE SELECCION DE PRODUCTOS EN CASO YA SE HAYA SELECCIONADO FECHA Y HORA
// ✅ Verificar y habilitar productos si la fecha y hora ya están guardadas
document.addEventListener("DOMContentLoaded", function () {
  toggleDateTime(document.getElementById("schedule").value);

  const inputFecha = document.getElementById("fechaprogramada");
  const inputHora = document.getElementById("horaprogramaonline");

  // ✅ Verificar si ya hay fecha y hora guardadas
  if (inputFecha.value && inputHora.value) {
    // ✅ Activar productos si ya hay fecha y hora guardadas
    document.querySelectorAll('.products.disabled').forEach(p => p.classList.remove('disabled'));
    toggleBotonesProgramados(true);
      actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
    console.log("Productos habilitados automáticamente por fecha y hora guardadas.");
  }
});

// ✅ Evento para seleccionar fecha
document.getElementById("day").addEventListener("change", function () {
  const inputFecha = document.getElementById("fechaprogramada");
  const inputHora = document.getElementById("horaprogramaonline");

  if (inputFecha.value && inputHora.value) {
    document.querySelectorAll('.products.disabled').forEach(p => p.classList.remove('disabled'));
    toggleBotonesProgramados(true);
      actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
    console.log("Productos habilitados automáticamente después de seleccionar fecha y hora.");
  }
});

// ✅ Evento para seleccionar hora
document.getElementById("time").addEventListener("change", function () {
  const inputFecha = document.getElementById("fechaprogramada");
  const inputHora = document.getElementById("horaprogramaonline");

  if (inputFecha.value && inputHora.value) {
    document.querySelectorAll('.products.disabled').forEach(p => p.classList.remove('disabled'));
    toggleBotonesProgramados(true);
      actualizarCostos();
                   asociarEventosBotonesProductos(); // <-- nuevo
                      validarMontominimo(); // <-- AÑADIDO
    console.log("Productos habilitados automáticamente después de seleccionar hora.");
  }
});
///SE ADICIONA CODIGO PARA QUE DETECTE Y QUITE LA DESABILITACIONDE SELECCION DE PRODUCTOS EN CASO YA SE HAYA SELECCIONADO FECHA Y HORA

  ///CODIGO PARA PROGRAMAR PEDIDOS
          function validarMontominimo() {
    var montominimo = parseFloat(document.getElementById("var_montominimo_valor")?.value || 0);
    var totalpedido = parseFloat(document.getElementById("var_totalpedido_valor")?.value || 0);

    const botones = [
        document.getElementById("div-btnregitrardelivery"),
        document.getElementById("div-btnregitrardelivery2"),
        document.getElementById("obtenerDatosBoton")
    ];

    if (totalpedido < montominimo) {
        botones.forEach(boton => {
            if (boton) {
                boton.classList.add("disabled-btn");
                boton.disabled = true;
            }
        });
    } else {
        botones.forEach(boton => {
            if (boton) {
                boton.classList.remove("disabled-btn");
                boton.disabled = false;
            }
        });
    }
}